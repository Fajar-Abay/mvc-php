<?php

class UsersController extends Controller
{

    public function __construct()
    {
        (new AuthMiddleware())->handle();
    }

    public function index()
    {
        $users = (new Users())->getAll();
        $this->view('user/index', ['users' => $users]);
    }

    public function store()
    {
        // Get data from form (POST)
        $data = $_POST;
        // Create user
        (new Users())->create($data);
        // Redirect back to index
        header('Location: ' . BASE_URL . 'users');
        exit;
    }

    public function update($id)
    {
        (new AuthMiddleware())->isAdmin();
        // Get data from form (POST)
        $data = $_POST;
        // Update user
        (new Users())->update($id, $data);
        // Redirect back to index
        header('Location: ' . BASE_URL . 'users');
        exit;
    }

    public function delete($id)
    {
        (new AuthMiddleware())->isAdmin();
        // Delete user
        (new Users())->delete($id);
        // Redirect back to index
        header('Location: ' . BASE_URL . 'users');
        exit;
    }
}