<?php

namespace App\Controllers;

use App\Core\Connection;
use App\Core\Controller;

class WebController extends Controller
{
    public function __construct()
    {
        parent::__construct("SigetiWeb");
    }

    public function home()
    {
        echo $this->view->render("home", [
            "title" => "Home | SIGETI - Sistema de Chamados"
        ]);
    }

    public function error(array $data)
    {
        $errorCode = $data['errcode'] ?? 500;

        echo $this->view->render("error/{$errorCode}", [
            "title" => "Error {$errorCode} | SIGETI - Sistema de Chamados",
            "error" => $errorCode
        ]);
    }
}