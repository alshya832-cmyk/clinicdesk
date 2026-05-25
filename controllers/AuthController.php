<?php

require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../core/Auth.php';

class AuthController {

    public function login() {
        if (isset($_POST['email']) && isset($_POST['password'])) {
            $email = $_POST['email'];
            $password = $_POST['password'];

            if (Auth::login($email, $password)) {
                header("Location: index.php?page=dashboard");
                exit();
            }
        }
        return false;
    }

    public function logout() {
        Auth::logout();
    }
}