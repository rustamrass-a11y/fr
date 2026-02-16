<?php

namespace Landing;

class B24LeadSender
{
    private string $webhookUrl;

    public function __construct(string $webhookUrl)
    {
        $this->webhookUrl = rtrim($webhookUrl, '/');
    }

    public function isConfigured(): bool
    {
        return $this->webhookUrl !== '';
    }

    public function sendLead(array $fields): array
    {
        $endpoint = $this->webhookUrl . '/crm.lead.add.json';
        $payload = http_build_query(['fields' => $fields]);

        $ch = curl_init($endpoint);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_HTTPHEADER => ['Content-Type: application/x-www-form-urlencoded'],
        ]);

        $response = curl_exec($ch);
        $error = curl_error($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($response === false || $error !== '') {
            return ['success' => false, 'error' => 'Ошибка curl: ' . $error];
        }

        $decoded = json_decode((string) $response, true);
        if (!is_array($decoded)) {
            return ['success' => false, 'error' => 'Некорректный ответ CRM'];
        }

        if ($status >= 400 || isset($decoded['error'])) {
            return [
                'success' => false,
                'error' => (string)($decoded['error_description'] ?? $decoded['error'] ?? 'Ошибка API Bitrix24'),
            ];
        }

        return ['success' => true, 'result' => $decoded['result'] ?? null];
    }
}
