<?php
class Auth
{
    public static function mulaiSession()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_set_cookie_params([
                'lifetime' => 0,
                'path'     => '/',
                'secure'   => false,
                'httponly' => true,
                'samesite' => 'Lax'
            ]);
            ini_set('session.use_strict_mode', '1');
            ini_set('session.use_only_cookies', '1');
            session_start();
        }
    }

    public static function wajibLogin()
    {
        self::mulaiSession();

        if (empty($_SESSION['login'])) {
            header("Location: login.php");
            exit();
        }

        // Idle timeout 15 menit (900 detik)
        $batasIdle = 900;
        if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $batasIdle) {
            self::logout();
            session_start();
            $_SESSION['flash'] = "Sesi Anda berakhir karena tidak ada aktivitas.";
            header("Location: login.php");
            exit();
        }
        $_SESSION['last_activity'] = time();
    }

    public static function wajibRole(array $boleh)
    {
        self::wajibLogin();
        if (!in_array($_SESSION['role'], $boleh, true)) {
            http_response_code(403);
            exit("403 - Akses ditolak! Role Anda (" . htmlspecialchars($_SESSION['role']) . ") tidak memiliki izin.");
        }
    }

    public static function logout()
    {
        self::mulaiSession();
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }

        session_destroy();
    }
}