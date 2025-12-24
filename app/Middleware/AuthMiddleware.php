<?php

class AuthMiddleware
{
    public function handle()
    {
        if (!isset($_SESSION['user'])) {
            header('Location: ' . BASE_URL . 'login');
            exit;
        }
    }

    public function isAdmin(){
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            $_SESSION["message"] = "Anda tidak memiliki akses";
            header('Location: ' . BASE_URL);
            exit;
        }
    }
}