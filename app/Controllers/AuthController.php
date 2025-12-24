<?php

class AuthController extends Controller
{
    public function login()
    {
        $this->view('auth/login', [], false);
    }

    public function store()
    {
        $data = $_POST;
        $user = (new Users())->getOneByEmail($data['email']);
        if ($user && password_verify($data['password'], $user['password'])) {
            $_SESSION["message"] = "Login berhasil";
            $_SESSION['user'] = $user;
            header('Location: ' . BASE_URL);
            exit;
        } else {
            $_SESSION["message"] = "Login gagal";
            header('Location: ' . BASE_URL . 'login');
            exit;
        }
    }

    public function register()
    {
        $this->view('auth/register', [], false);
    }
    public function storeRegister()
    {
        $data = $_POST;
        (new Users())->create($data);
        $_SESSION["message"] = "Register berhasil";
        header('Location: ' . BASE_URL . 'login');
        exit;
    }

    public function logout()
    {
        session_destroy();
        $_SESSION["message"] = "Logout berhasil";
        header('Location: ' . BASE_URL);
        exit;
    }
}