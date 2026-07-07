<?php

namespace App\Libraries;

/**
 * Thin client for WAHA (WhatsApp HTTP API - https://waha.devlike.pro).
 *
 * Configure via .env: waha.url, waha.apiKey, waha.session. When waha.url is
 * empty (no server configured yet), every call is a safe no-op that only
 * logs the message it *would* have sent - the rest of the app never has to
 * check "is WAHA configured?" before calling this.
 */
class WahaService
{
    private string $url;
    private string $apiKey;
    private string $session;

    public function __construct()
    {
        $this->url     = rtrim((string) env('waha.url', ''), '/');
        $this->apiKey  = (string) env('waha.apiKey', '');
        $this->session = (string) env('waha.session', 'default');
    }

    public function isConfigured(): bool
    {
        return $this->url !== '';
    }

    /**
     * Sends a WhatsApp text message. Returns true only on a confirmed send;
     * never throws - callers can fire-and-forget this.
     */
    public function sendMessage(?string $phone, string $message): bool
    {
        $chatId = $this->toChatId($phone);

        if (!$chatId) {
            log_message('info', 'WAHA: skip send, no valid phone number. Message: {msg}', ['msg' => $message]);
            return false;
        }

        if (!$this->isConfigured()) {
            log_message('info', 'WAHA: not configured (waha.url kosong), simulasi kirim ke {to}: {msg}', ['to' => $chatId, 'msg' => $message]);
            return false;
        }

        try {
            $client = \Config\Services::curlrequest([
                'timeout' => 5,
            ]);

            $response = $client->request('POST', $this->url . '/api/sendText', [
                'headers' => array_filter([
                    'Content-Type' => 'application/json',
                    'X-Api-Key'    => $this->apiKey ?: null,
                ]),
                'json' => [
                    'session' => $this->session,
                    'chatId'  => $chatId,
                    'text'    => $message,
                ],
                'http_errors' => false,
            ]);

            $ok = $response->getStatusCode() >= 200 && $response->getStatusCode() < 300;

            if (!$ok) {
                log_message('warning', 'WAHA: gagal kirim ke {to}, HTTP {code}: {body}', [
                    'to'   => $chatId,
                    'code' => $response->getStatusCode(),
                    'body' => $response->getBody(),
                ]);
            }

            return $ok;
        } catch (\Throwable $e) {
            log_message('error', 'WAHA: exception saat kirim ke {to}: {msg}', ['to' => $chatId, 'msg' => $e->getMessage()]);

            return false;
        }
    }

    /**
     * Normalizes a local Indonesian phone number ("0812...", "+62812...",
     * "62812...") into WAHA's expected chatId format ("62812...@c.us").
     */
    private function toChatId(?string $phone): ?string
    {
        if (empty($phone)) {
            return null;
        }

        $digits = preg_replace('/\D/', '', $phone);

        if ($digits === '') {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        } elseif (!str_starts_with($digits, '62')) {
            $digits = '62' . $digits;
        }

        return $digits . '@c.us';
    }
}
