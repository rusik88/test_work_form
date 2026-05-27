<?php

namespace App\Controllers;

use App\Interfaces\RouteInterface;

class HomeController extends AbstractController implements RouteInterface {
    public function index() {
        $this->view('Pages/home', [
            'CSRFToken' => $this->generateCSRFToken()
        ]);
    }
}