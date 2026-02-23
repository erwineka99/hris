<?php

namespace App\Services;

use CodeIgniter\HTTP\CURLRequest;

class WhatsAppService
{
    protected string $token;
    protected string $apiUrl = 'https://api.fonnte.com/send';

    public function __construct()
    {
        $this->token = env('FONNTE_TOKEN', '');
    }

    /**
     * Send a WhatsApp message to a phone number.
     *
     * @param string $phone   Target phone number (e.g. 081234567890)
     * @param string $message Message text (supports WhatsApp markdown: *bold*, _italic_)
     * @return array ['success' => bool, 'message' => string]
     */
    public function send(string $phone, string $message): array
    {
        if (empty($this->token)) {
            return ['success' => false, 'message' => 'FONNTE_TOKEN not configured.'];
        }

        // Normalize phone: remove spaces, dashes; ensure starts with country code
        $phone = $this->normalizePhone($phone);

        if (!$phone) {
            return ['success' => false, 'message' => 'Invalid phone number.'];
        }

        try {
            /** @var CURLRequest $client */
            $client   = \Config\Services::curlrequest();
            $response = $client->post($this->apiUrl, [
                'headers'     => ['Authorization' => $this->token],
                'form_params' => [
                    'target'  => $phone,
                    'message' => $message,
                    'countryCode' => '62', // Indonesia
                ],
            ]);

            $body   = json_decode($response->getBody(), true);
            $status = $response->getStatusCode();

            if ($status === 200 && isset($body['status']) && $body['status'] === true) {
                return ['success' => true, 'message' => 'Pesan berhasil dikirim.'];
            }

            return ['success' => false, 'message' => $body['reason'] ?? 'Gagal mengirim pesan.'];
        } catch (\Throwable $e) {
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }

    /**
     * Send KPI report as a WhatsApp message.
     */
    public function sendKpiReport(string $phone, string $employeeName, string $period, float $totalScore): array
    {
        $scoreEmoji = $totalScore >= 85 ? '🏆' : ($totalScore >= 70 ? '✅' : '⚠️');

        $message = "📊 *Laporan KPI HRIS*\n";
        $message .= "━━━━━━━━━━━━━━\n";
        $message .= "👤 *Karyawan*: {$employeeName}\n";
        $message .= "📅 *Periode*: {$period}\n";
        $message .= "━━━━━━━━━━━━━━\n";
        $message .= "{$scoreEmoji} *Skor Total*: " . number_format($totalScore, 2) . "/100\n";
        $message .= "━━━━━━━━━━━━━━\n";
        $message .= "_Pesan ini dikirim otomatis oleh sistem HRIS._";

        return $this->send($phone, $message);
    }

    /**
     * Normalize phone number to Indonesian format (62xxxxxxxxxx)
     */
    protected function normalizePhone(string $phone): string|false
    {
        // Remove non-numeric characters
        $phone = preg_replace('/[^0-9]/', '', $phone);

        if (empty($phone)) {
            return false;
        }

        // Convert 0xxx → 62xxx
        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        }

        // Already starts with 62
        if (!str_starts_with($phone, '62')) {
            $phone = '62' . $phone;
        }

        return $phone;
    }
}
