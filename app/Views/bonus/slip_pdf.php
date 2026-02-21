<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Bonus Slip - <?= $d['full_name'] ?></title>
    <style>
        body {
            font-family: 'Helvetica', sans-serif;
            color: #333;
            line-height: 1.6;
        }

        .container {
            width: 100%;
            padding: 20px;
            border: 2px solid #eee;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 0;
            text-transform: uppercase;
            color: #1a73e8;
        }

        .header p {
            margin: 5px 0 0;
            font-size: 12px;
            color: #666;
        }

        .info-section {
            margin-bottom: 20px;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
        }

        .info-table td {
            padding: 5px 0;
            font-size: 14px;
        }

        .info-table .label {
            width: 30%;
            color: #666;
        }

        .info-table .value {
            font-weight: bold;
        }

        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .details-table th {
            background-color: #f8f9fa;
            text-align: left;
            padding: 10px;
            border-bottom: 1px solid #ddd;
            font-size: 13px;
        }

        .details-table td {
            padding: 10px;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }

        .total-section {
            margin-top: 30px;
            text-align: right;
        }

        .total-box {
            display: inline-block;
            background-color: #1a73e8;
            color: white;
            padding: 15px 30px;
            border-radius: 5px;
        }

        .total-box span {
            display: block;
            font-size: 12px;
            text-transform: uppercase;
        }

        .total-box strong {
            font-size: 20px;
        }

        .footer {
            margin-top: 50px;
            font-size: 11px;
            text-align: center;
            color: #999;
        }

        .stamp {
            position: absolute;
            bottom: 80px;
            right: 50px;
            opacity: 0.1;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h2>PT. SOLUSI HRIS INDONESIA</h2>
            <p>Annual Bonus Performance Statement - Year <?= $d['period_year'] ?></p>
        </div>

        <div class="info-section">
            <table class="info-table">
                <tr>
                    <td class="label">Employee Name</td>
                    <td class="value">: <?= $d['full_name'] ?></td>
                    <td class="label">Date Generated</td>
                    <td class="value">: <?= date('d M Y') ?></td>
                </tr>
                <tr>
                    <td class="label">NIK</td>
                    <td class="value">: <?= $d['nik'] ?></td>
                    <td class="label">Status</td>
                    <td class="value">: CONFIDENTIAL</td>
                </tr>
                <tr>
                    <td class="label">Position / Dept</td>
                    <td class="value">: <?= $d['position_name'] ?> / <?= $d['department'] ?></td>
                    <td></td>
                    <td></td>
                </tr>
            </table>
        </div>

        <table class="details-table">
            <thead>
                <tr>
                    <th>Component Desciption</th>
                    <th style="text-align: right;">Value / Percentage</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Performance KPI Score (Annual Average)</td>
                    <td style="text-align: right;"><?= number_format($d['final_kpi_score'], 1) ?>%</td>
                </tr>
                <tr>
                    <td>Position Base Ceiling Amount</td>
                    <td style="text-align: right;">Rp <?= number_format($d['base_ceiling_amount'], 0, ',', '.') ?></td>
                </tr>
            </tbody>
        </table>

        <div class="total-section">
            <div class="total-box">
                <span>Total Bonus Gross Amount</span>
                <strong>Rp <?= number_format($d['amount_received'], 0, ',', '.') ?></strong>
            </div>
        </div>

        <div class="footer">
            <p>This is a computer-generated document. No signature is required. <br>
                Please keep this information confidential as per company policy.</p>
        </div>
    </div>
</body>

</html>