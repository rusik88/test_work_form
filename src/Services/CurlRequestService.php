<?php

namespace App\Services;

class CurlRequestService {
    private $headers = [];
    private $timeout = 30;
    private $telegramLog;

    public function __construct() {
        $this->telegramLog = new TelegramLogService();
    }

    public function setHeaders($headers)
    {
        $this->headers = $headers;

        return $this;
    }

    public function setTimeout($timeout)
    {
        $this->timeout = $timeout;

        return $this;
    }

    public function get($url, $query = [])
    {
        if (!empty($query)) {
            $url .= '?' . http_build_query($query);
        }

        return $this->request($url, 'GET');
    }

    public function post($url, $data = [])
    {
        return $this->request($url, 'POST', $data);
    }

    public function put($url, $data = [])
    {
        return $this->request($url, 'PUT', $data);
    }

    public function delete($url, $data = [])
    {
        return $this->request($url, 'DELETE', $data);
    }

    private function request(
        $url,
        $method,
        $data = []
    ) {

        $curl = curl_init();

        $options = [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_HTTPHEADER => $this->headers,
        ];

        if (!empty($data)) {
            $options[CURLOPT_POSTFIELDS] = json_encode($data);
        }

        curl_setopt_array($curl, $options);

        curl_setopt($curl, CURLOPT_VERBOSE, true);

        $response = curl_exec($curl);

        $error = curl_error($curl);
        $errorCode = curl_errno($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

        curl_close($curl);

        if ($errorCode === CURLE_OPERATION_TIMEDOUT) {
            $this->telegramLog->send([
                "ERROR" => "CURL TIMEOUT",
                "URL" => $url
            ]);
        } elseif(!empty($error)) {
            $this->telegramLog->send([
                "ERROR" => "CURL ERROR",
                "URL" => $url
            ]);
        } elseif ($httpCode >= 500) {
            $this->telegramLog->send([
                "ERROR" => "SERVER ERROR",
                "URL" => $url
            ]);
        }

        return [
            'status' => $httpCode,
            'error' => $error,
            'response' => json_decode($response, true)
        ];
    }
}