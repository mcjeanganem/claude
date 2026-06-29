<?php
/**
 * Authentication & Session management
 */
class Auth {
    const MAX_LOGIN_ATTEMPTS = 5;
    const ATTEMPT_TIMEOUT = 900; // 15 minutes

    public static function init() {
        Config::load();
        session_name(Config::get('SESSION_NAME', 'dashboard_session'));
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'secure' => true,
            'httponly' => true,
            'samesite' => 'Strict'
        ]);
        session_start();

        // Check session timeout
        $timeout = Config::get('SESSION_TIMEOUT', 14400);
        if (isset($_SESSION['last_activity']) && time() - $_SESSION['last_activity'] > $timeout) {
            session_destroy();
            http_response_code(401);
            die("Session expirée");
        }
        $_SESSION['last_activity'] = time();
    }

    public static function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    public static function getCurrentUser() {
        if (!self::isLoggedIn()) return null;
        $db = Database::getInstance();
        return $db->fetchOne(
            "SELECT id, email, role FROM utilisateurs WHERE id = ?",
            [$_SESSION['user_id']]
        );
    }

    public static function requireLogin() {
        if (!self::isLoggedIn()) {
            header('Location: /login.php');
            exit;
        }
    }

    public static function requireAdmin() {
        self::requireLogin();
        $user = self::getCurrentUser();
        if ($user['role'] !== 'admin') {
            http_response_code(403);
            die("Accès refusé: permissions insuffisantes");
        }
    }

    public static function login($email, $password) {
        // Check rate limiting
        self::checkRateLimit($email);

        $db = Database::getInstance();
        $user = $db->fetchOne(
            "SELECT id, email, password_hash, role FROM utilisateurs WHERE email = ? AND (role = 'admin' OR role = 'viewer')",
            [$email]
        );

        if (!$user || !password_verify($password, $user['password_hash'])) {
            self::recordAttempt($email);
            return false;
        }

        // Clear attempts
        self::clearAttempts($email);

        // Update last login
        $db->update('utilisateurs', ['derniere_connexion' => date('Y-m-d H:i:s')], ['id' => $user['id']]);

        // Set session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];

        return true;
    }

    public static function logout() {
        session_destroy();
    }

    private static function checkRateLimit($email) {
        $key = 'login_attempt_' . md5($email);
        if (!isset($_SESSION[$key])) {
            $_SESSION[$key] = [];
        }

        $attempts = array_filter($_SESSION[$key], fn($t) => time() - $t < self::ATTEMPT_TIMEOUT);
        $_SESSION[$key] = $attempts;

        if (count($attempts) >= self::MAX_LOGIN_ATTEMPTS) {
            http_response_code(429);
            die("Trop de tentatives. Réessayez dans 15 minutes.");
        }
    }

    private static function recordAttempt($email) {
        $key = 'login_attempt_' . md5($email);
        if (!isset($_SESSION[$key])) {
            $_SESSION[$key] = [];
        }
        $_SESSION[$key][] = time();
    }

    private static function clearAttempts($email) {
        $key = 'login_attempt_' . md5($email);
        unset($_SESSION[$key]);
    }
}
