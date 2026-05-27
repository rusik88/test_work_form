<?php

namespace App\Traits;

trait CheckRouteMethodsTrait
{
    public function chekOnCsrfToken() {
        if (isset($this->post['csrf_token']) && isset($_SESSION['csrf_token'])) {
            if(
                empty($this->post['csrf_token']) ||
                empty($_SESSION['csrf_token']) ||
                !hash_equals($_SESSION['csrf_token'], $this->post['csrf_token'])
            ) {
                $this->json([
                    "error" => true,
                    "message" => "CSRF token has expired",
                    "data" => []
                ], 403);
                die();
            }
        } else {
            $this->json([
                "error" => true,
                "message" => "CSRF token has expired",
                "data" => []
            ], 403);
            die();
        }
    }

    public function checkOnCountRequest() {

        $duration_seconds = 10;
        $max_count_reuqest = 20;
        $ban_minutes = 5;

        $ip = $_SERVER['REMOTE_ADDR'];

        $dir = sys_get_temp_dir();

        $visits_file = $dir . '/visits_' . md5($ip);
        $ban_file = $dir . '/ban_' . md5($ip);

        $now = time();

        if (file_exists($ban_file)) {
            $banTime = (int)file_get_contents($ban_file);

            if (($now - $banTime) < $ban_minutes * 60) {
                $this->json([
                    "error" => true,
                    "message" => "Forbidden request",
                    "data" => []
                ], 403);
                http_response_code(429);
            }

            unlink($ban_file);
        }

        $visits = [];

        if (file_exists($visits_file)) {

            $visits = json_decode(
                file_get_contents($visits_file),
                true
            ) ?? [];
        }

        if (empty($visits)) {

            file_put_contents(
                $visits_file,
                json_encode([$now])
            );

            return;
        }

        $first_visit = $visits[0];

        if (($now - $first_visit) > $duration_seconds) {
            $visits = [];
        }

        $visits[] = $now;

        if (count($visits) >= $max_count_reuqest) {
            if (($now - $first_visit) <= $duration_seconds) {
                file_put_contents($ban_file, $now);
                if (file_exists($visits_file)) {
                    unlink($visits_file);
                }

                $this->json([
                    "error" => true,
                    "message" => "'Too many requests'",
                    "data" => []
                ], 429);
            }
        }

        file_put_contents(
            $visits_file,
            json_encode($visits)
        );

    }
}