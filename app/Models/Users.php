<?php

class Users
{
    public function getAll()
    {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        $result = $conn->prepare("SELECT * FROM users");
        $result->execute();
        return $result->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getOne($id)
    {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        $result = $conn->prepare("SELECT * FROM users WHERE id = ?");
        $result->bind_param("i", $id);
        $result->execute();
        return $result->get_result()->fetch_assoc();
    }

    public function create($data)
    {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        $passwordHashed = password_hash($data['password'], PASSWORD_DEFAULT);
        if($data['role'] == 'admin'){
            $data['role'] = 'admin';
        }else{
            $data['role'] = 'user';
        }
        $result = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
        $result->bind_param("ssss", $data['name'], $data['email'], $passwordHashed, $data['role']);
        $result->execute();
        return $result;
    }

    public function update($id, $data)
    {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        $passwordHashed = password_hash($data['password'], PASSWORD_DEFAULT);
        if($data['role'] == 'admin'){
            $data['role'] = 'admin';
        }else{
            $data['role'] = 'user';
        }
        $result = $conn->prepare("UPDATE users SET name = ?, email = ?, password = ?, role = ? WHERE id = ?");
        $result->bind_param("ssssi", $data['name'], $data['email'], $passwordHashed, $data['role'], $id);
        $result->execute();
        return $result;
    }

    public function delete($id)
    {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        $result = $conn->prepare("DELETE FROM users WHERE id = ?");
        $result->bind_param("i", $id);
        $result->execute();
        return $result;
    }

    public function getOneByEmail($email)
    {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        $result = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $result->bind_param("s", $email);
        $result->execute();
        return $result->get_result()->fetch_assoc();
    }
}   