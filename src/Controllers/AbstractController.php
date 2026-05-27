<?php

namespace App\Controllers;

use App\Traits\CheckRouteMethodsTrait;

abstract class AbstractController {

    use CheckRouteMethodsTrait;

    protected $csrfToken;

    public function __construct()
    {
        $this->get = $_GET ?? [];
        $this->post = $this->getPostData();
    }

    protected function json($data, $status = 200) {
        $response = [
            "status" => $status,
            "response" => $data
        ];
        http_response_code($status);
        ob_clean();
        echo json_encode($response);
        exit();
    }

    protected function view($template, $data = []) {
        extract($data);

        $file = PATH_APP . 'Views/' . $template . '.php';

        if (!file_exists($file)) {
            //Logs file
            exit('Template not found');
        }
        ob_clean();
        require $file;
        exit;
    }

    protected function redirect(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }

    private function getPostData() {
        $contentType = $_SERVER['CONTENT_TYPE'] ?? '';

        if (str_contains($contentType, 'application/json')) {
            $input = file_get_contents('php://input');
            return json_decode($input, true) ?? [];
        }

        return $_POST ?? [];
    }

    protected function generateCSRFToken() {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        return $_SESSION['csrf_token'];
    }

    protected function checkRoute() {
        $this->chekOnCsrfToken();
        $this->checkOnCountRequest();
    }
}