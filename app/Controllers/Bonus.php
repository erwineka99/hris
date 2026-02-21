<?php

namespace App\Controllers;

use App\Models\BonusCeilingModel;
use App\Models\EmployeePositionModel;
use App\Models\BonusServiceRuleModel;
use App\Models\BonusCalculationModel;
use App\Models\EmployeeModel;
use App\Models\KpiScoreModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Dompdf\Dompdf;
use Dompdf\Options;

class Bonus extends BaseController
{
    public function index()
    {
        if (!auth()->user()->inGroup('owner')) {
            return redirect()->to('/admin/dashboard');
        }

        $ceilingModel = new BonusCeilingModel();
        $positionModel = new EmployeePositionModel();

        $ruleModel = new BonusServiceRuleModel();

        $year = $this->request->getGet('year') ?? date('Y');

        $data = [
            'title'        => 'Bonus Settings',
            'ceilings'     => $ceilingModel->getCeilingsWithPositions($year),
            'positions'    => $positionModel->findAll(),
            'service_rules' => $ruleModel->orderBy('min_years', 'ASC')->findAll(),
            'year'         => $year
        ];

        return view('bonus/index', $data);
    }

    public function store()
    {
        if (!auth()->user()->inGroup('owner')) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Unauthorized'])->setStatusCode(403);
        }

        $ceilingModel = new BonusCeilingModel();

        $data = [
            'position_id' => $this->request->getPost('position_id'),
            'period_year' => $this->request->getPost('period_year'),
            'amount'      => $this->request->getPost('amount'),
        ];

        // Check for existing record
        $existing = $ceilingModel->where([
            'position_id' => $data['position_id'],
            'period_year' => $data['period_year']
        ])->first();

        if ($existing) {
            $ceilingModel->update($existing['id'], $data);
            $this->recordLog('UPDATE_BONUS_CEILING', 'bonus_ceilings', $existing['id'], "Updated ceiling for Position ID {$data['position_id']} in {$data['period_year']}");
            $msg = 'Bonus ceiling updated successfully!';
        } else {
            $ceilingModel->save($data);
            $this->recordLog('CREATE_BONUS_CEILING', 'bonus_ceilings', $ceilingModel->getInsertID(), "Created new ceiling for Position ID {$data['position_id']} in {$data['period_year']}");
            $msg = 'Bonus ceiling saved successfully!';
        }

        return $this->response->setJSON(['status' => 'success', 'message' => $msg]);
    }

    public function storeRule()
    {
        if (!auth()->user()->inGroup('owner')) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Unauthorized'])->setStatusCode(403);
        }

        $ruleModel = new BonusServiceRuleModel();

        $data = [
            'min_years'  => $this->request->getPost('min_years'),
            'max_years'  => $this->request->getPost('max_years') ?: null,
            'multiplier' => $this->request->getPost('multiplier'),
            'description' => $this->request->getPost('description'),
        ];

        $id = $this->request->getPost('rule_id');

        if ($id) {
            $ruleModel->update($id, $data);
            $this->recordLog('UPDATE_SERVICE_RULE', 'bonus_service_rules', $id, "Updated multiplier for {$data['min_years']} years to {$data['multiplier']}");
            $msg = 'Service rule updated successfully!';
        } else {
            $ruleModel->save($data);
            $this->recordLog('CREATE_SERVICE_RULE', 'bonus_service_rules', $ruleModel->getInsertID(), "Added service rule for {$data['min_years']} years");
            $msg = 'Service rule added successfully!';
        }

        return $this->response->setJSON(['status' => 'success', 'message' => $msg]);
    }

    public function deleteRule($id)
    {
        if (!auth()->user()->inGroup('owner')) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Unauthorized'])->setStatusCode(403);
        }

        $ruleModel = new BonusServiceRuleModel();
        $ruleModel->delete($id);

        return $this->response->setJSON(['status' => 'success', 'message' => 'Rule deleted!']);
    }

    public function calculate()
    {
        if (!auth()->user()->inGroup('owner')) {
            return redirect()->to('/admin/dashboard');
        }

        $calcModel = new BonusCalculationModel();
        $year = $this->request->getGet('year') ?? date('Y');

        $data = [
            'title'        => 'Bonus Calculation',
            'calculations' => $calcModel->getCalculationsWithDetails($year),
            'year'         => $year
        ];

        return view('bonus/calculate', $data);
    }

    public function runCalculation()
    {
        if (!auth()->user()->inGroup('owner')) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Unauthorized'])->setStatusCode(403);
        }

        $year = $this->request->getPost('year');
        $employeeModel = new EmployeeModel();
        $kpiModel = new KpiScoreModel();
        $ceilingModel = new BonusCeilingModel();
        $ruleModel = new BonusServiceRuleModel();
        $calcModel = new BonusCalculationModel();

        $employees = $employeeModel->getActiveEmployees();
        $ceilings = $ceilingModel->where('period_year', $year)->findAll();
        $rules = $ruleModel->orderBy('min_years', 'DESC')->findAll();

        // Convert ceilings to map for easy access
        $ceilingMap = [];
        foreach ($ceilings as $c) {
            $ceilingMap[$c['position_id']] = $c['amount'];
        }

        $count = 0;
        foreach ($employees as $emp) {
            // 1. Get average KPI for the year
            $kpiData = $kpiModel->where(['employee_id' => $emp['id'], 'period_year' => $year])->findAll();
            if (empty($kpiData)) continue;

            // Calculate average weighted score across all indicators/months for that year
            $finalKpi = $kpiModel->selectAvg('score * (kpi_indicators.weight_percentage / 100)', 'avg_score')
                ->join('kpi_indicators', 'kpi_indicators.id = kpi_scores.indicator_id')
                ->where(['employee_id' => $emp['id'], 'period_year' => $year])
                ->get()->getRow()->avg_score ?: 0;

            // 2. Get Ceiling for position
            $baseCeiling = $ceilingMap[$emp['position_id']] ?? 0;
            if ($baseCeiling == 0) continue;

            // 3. Calculate Tenure Multiplier
            $joinDate = new \DateTime($emp['joined_date']);
            $now = new \DateTime($year . '-12-31'); // Calculate as of end of target year
            $tenure = $joinDate->diff($now)->y + ($joinDate->diff($now)->m / 12);

            $multiplier = 1.0;
            foreach ($rules as $r) {
                if ($tenure >= $r['min_years']) {
                    $multiplier = $r['multiplier'];
                    break;
                }
            }

            // 4. Final Amount calculation
            // Formula: (KPI / 100) * Ceiling * Multiplier
            $amountReceived = ($finalKpi / 100) * $baseCeiling * $multiplier;

            // 5. Save/Update calculation
            $existing = $calcModel->where(['employee_id' => $emp['id'], 'period_year' => $year])->first();

            $saveData = [
                'employee_id'         => $emp['id'],
                'period_year'         => $year,
                'final_kpi_score'     => $finalKpi,
                'base_ceiling_amount' => $baseCeiling,
                'amount_received'     => $amountReceived,
                'status'              => 'pending'
            ];

            if ($existing) {
                $calcModel->update($existing['id'], $saveData);
            } else {
                $calcModel->save($saveData);
            }
            $count++;
        }

        $this->recordLog('CALCULATE_BONUS', 'bonus_calculations', null, "Calculated bonus for $count employees in year $year");

        return $this->response->setJSON(['status' => 'success', 'message' => "Successfully calculated bonus for $count employees!"]);
    }

    public function approveCalculation()
    {
        if (!auth()->user()->inGroup('owner')) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Unauthorized'])->setStatusCode(403);
        }

        $calcModel = new BonusCalculationModel();
        $year = $this->request->getPost('year');
        $id = $this->request->getPost('id');

        $query = $calcModel->where(['period_year' => $year, 'status' => 'pending']);

        if ($id) {
            $query->where('id', $id);
            $msg = "Bonus calculation has been approved!";
        } else {
            $msg = "All bonus calculations for year $year have been approved!";
        }

        $query->set(['status' => 'approved', 'approved_by' => auth()->id()])
            ->update();

        $logMsg = $id ? "Approved individual bonus ID $id for $year" : "Approved ALL bonuses for $year";
        $this->recordLog('APPROVE_BONUS', 'bonus_calculations', $id, $logMsg);

        return $this->response->setJSON(['status' => 'success', 'message' => $msg]);
    }

    public function exportExcel($year)
    {
        if (!auth()->user()->inGroup('owner')) {
            return redirect()->to('/admin/dashboard');
        }

        $calcModel = new BonusCalculationModel();
        $data = $calcModel->getCalculationsWithDetails($year);

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Header
        $sheet->setCellValue('A1', 'BONUS REPORT YEAR ' . $year);
        $sheet->mergeCells('A1:F1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);

        $sheet->setCellValue('A3', 'No');
        $sheet->setCellValue('B3', 'Employee Name');
        $sheet->setCellValue('C3', 'Position');
        $sheet->setCellValue('D3', 'Avg KPI');
        $sheet->setCellValue('E3', 'Base Ceiling');
        $sheet->setCellValue('F3', 'Bonus Amount Received');

        $sheet->getStyle('A3:F3')->getFont()->setBold(true);

        // Data
        $row = 4;
        $no = 1;
        foreach ($data as $d) {
            $sheet->setCellValue('A' . $row, $no++);
            $sheet->setCellValue('B' . $row, $d['full_name']);
            $sheet->setCellValue('C' . $row, $d['position_name']);
            $sheet->setCellValue('D' . $row, number_format($d['final_kpi_score'], 1) . '%');
            $sheet->setCellValue('E' . $row, (float)$d['base_ceiling_amount']);
            $sheet->setCellValue('F' . $row, (float)$d['amount_received']);

            // Format Rupiah
            $sheet->getStyle('E' . $row . ':F' . $row)->getNumberFormat()->setFormatCode('#,##0');

            $row++;
        }

        // Auto size columns
        foreach (range('A', 'F') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $filename = "Bonus_Report_{$year}.xlsx";

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    public function generateSlip($id)
    {
        $calcModel = new BonusCalculationModel();

        // Fetch specific calculation with employee and position details
        $data = $calcModel->select('bonus_calculations.*, employees.full_name, employees.nik, employee_positions.position_name, employee_positions.department')
            ->join('employees', 'employees.id = bonus_calculations.employee_id')
            ->join('employee_positions', 'employee_positions.id = employees.position_id')
            ->where('bonus_calculations.id', $id)
            ->first();

        if (!$data) {
            return redirect()->back()->with('error', 'Data not found');
        }

        // Setup Dompdf
        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'Arial');
        $dompdf = new Dompdf($options);

        // Load HTML view
        $html = view('bonus/slip_pdf', ['d' => $data]);

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A5', 'landscape');
        $dompdf->render();

        // Output PDF
        $dompdf->stream("Bonus_Slip_{$data['full_name']}_{$data['period_year']}.pdf", [
            "Attachment" => false // Set to false to view in browser
        ]);
        exit;
    }
}
