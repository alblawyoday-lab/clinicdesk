<?php

class Auth {
    
    private static function initSession() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function login($user) {
        self::initSession();
        $_SESSION['user'] = $user;
    }

    public static function check() {
        self::initSession();
        return isset($_SESSION['user']);
    }

    public static function user($key = null) {
        self::initSession();
        if (!self::check()) return null;
        
        if ($key) {
            return $_SESSION['user'][$key] ?? null;
        }
        return $_SESSION['user'];
    }

    public static function requireRole($role) {
        self::initSession();
        if (!self::check() || self::user('role') !== $role) {
            header("Location: index.php?page=auth&action=login&error=unauthorized");
            exit();
        }
    }

    public static function logout() {
        self::initSession();
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
    }
}