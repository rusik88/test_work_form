<?php

namespace App\Services;

class TelegramLogService
{
    private $token;
    private $chat_id;

    public function __construct() {
        $this->token = TELEGRAM_TOKEN;
        $this->chat_id = TELEGRAM_CHAT_ID;
    }

    public function send($log_mess) {
        $message = '';
        if(is_array($log_mess) && !empty($log_mess)) {
            foreach($log_mess as $log_key => $log) {
                $message .= "{$log_key}: {$log}\n";
            }
        } else {
            $message = $log_mess;
        }

        $curl = curl_init();

        $url = "https://api.telegram.org/bot{$this->token}/sendMessage";
        $data = [
            'chat_id' => $this->chat_id,
            'text' => $message
        ];

        $headers = [
            "Content-type: application/x-www-form-urlencoded"
        ];

        $options = [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_POSTFIELDS => http_build_query($data),
        ];

        curl_setopt_array($curl, $options);
        curl_setopt($curl, CURLOPT_VERBOSE, true);

        $response = curl_exec($curl);
        curl_close($curl);
    }
}