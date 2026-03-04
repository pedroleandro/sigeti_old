<?php

namespace App\Controllers;

use App\Core\Controller;

class WebController extends Controller
{
    public function home()
    {
        echo $this->view->render("home", [
            "title" => "Home | SIGETI - Sistema de Chamados"
        ]);
    }
}