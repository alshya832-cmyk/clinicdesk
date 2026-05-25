<?php

class Auth {

    public static function init() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function login($email, $password) {
        self::init();
        $userModel = new UserModel();
        $user = $userModel->getUserByEmail($email);

        if ($user && $password === $user['password']) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];
            return true;
        }
        return false;
    }

    public static function check() {
        self::init();
        return isset($_SESSION['user_id']);
    }

    public static function role() {
        self::init();
        return isset($_SESSION['user_role']) ? $_SESSION['user_role'] : null;
    }

    public static function requireRole($role) {
        self::init();
        if (!self::check() || $_SESSION['user_role'] !== $role) {
            header("Location: index.php?page=login");
            exit();
        }
    }

    public static function logout() {
        self::init();
        session_destroy();
        header("Location: index.php?page=login");
        exit();
    }
}