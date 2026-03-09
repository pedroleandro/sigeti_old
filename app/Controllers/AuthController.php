<?php

namespace App\Controllers;

use App\Core\Controller;

class AuthController extends Controller
{
    public function __construct()
    {
        parent::__construct("SigetiWeb");
    }

    public function login()
    {
        echo $this->view->render("auth/login", [
            "title" => "Login | SIGETI - Sistema de Chamados"
        ]);
    }

    public function authenticate()
    {
        $csrf = $_POST['_csrf'] ?? null;

        if (!csrf_verify($csrf)) {

            flash("error", "Token de segurança inválido.");
            redirect("/login");
            exit;
        }

        $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
        $password = $_POST['password'] ?? null;

        if (!$email || !$password) {

            flash("error", "Informe um email e senha válidos.");
            redirect("/login");
            exit;
        }

        $_SESSION['user'] = $email;
        redirect("/admin/dashboard");
        exit;
    }
}