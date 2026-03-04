<?php

namespace App\Controllers;

use App\Core\Controller;

class WebController extends Controller
{
    public function home()
    {
        $this->render("home", [
            "title" => "Home | SIGETI"
        ]);
    }
}