<?php
namespace App;

use App\Controllers\CrmController;
use App\Controllers\HomeController;

class App {
    public function run() {
        $this->router();
    }

    private function router() {
        $route = $_GET['route'] ?? 'home';

        switch ($route) {
            case 'home':
                (new HomeController())->index();
                break;

            case 'crm':
                (new CrmController())->index();
                break;

            default:
                //$this->redirect('/');
                http_response_code(404);
                echo '404 Not Found';
                exit();
        }
    }

    private function redirect(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }
}