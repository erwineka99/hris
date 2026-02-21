<?php

namespace App\Controllers;

use App\Models\BonusCeilingModel;
use App\Models\EmployeePositionModel;
use App\Models\BonusServiceRuleModel;

class Bonus extends BaseController
{
    public function index()
    {
        if (session()->get('role') !== 'owner') {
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
        if (session()->get('role') !== 'owner') {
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
            $msg = 'Bonus ceiling updated successfully!';
        } else {
            $ceilingModel->save($data);
            $msg = 'Bonus ceiling saved successfully!';
        }

        return $this->response->setJSON(['status' => 'success', 'message' => $msg]);
    }

    public function storeRule()
    {
        if (session()->get('role') !== 'owner') {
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
            $msg = 'Service rule updated successfully!';
        } else {
            $ruleModel->save($data);
            $msg = 'Service rule added successfully!';
        }

        return $this->response->setJSON(['status' => 'success', 'message' => $msg]);
    }

    public function deleteRule($id)
    {
        if (session()->get('role') !== 'owner') {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Unauthorized'])->setStatusCode(403);
        }

        $ruleModel = new BonusServiceRuleModel();
        $ruleModel->delete($id);

        return $this->response->setJSON(['status' => 'success', 'message' => 'Rule deleted!']);
    }
}
