<?php
class Auth
{
    // RBAC: admin = Admin, teacher = Editor, student = Cliente
    const ROLES = ['admin' => 1, 'teacher' => 2, 'student' => 3];
    const TODOS = ['admin', 'teacher', 'student'];

    public static function check() { return !empty($_SESSION['usuario']); }
    public static function role()  { return $_SESSION['rol'] ?? null; }
    public static function home()  { return BASE_URL . '/usuarios'; }

    public static function login(array $u)
    {
        session_regenerate_id(true);               // evita Session Fixation
        $_SESSION['id']         = (int)$u['id'];
        $_SESSION['pk_usuario'] = (int)$u['id'];   // alias que pide la rúbrica
        $_SESSION['usuario']    = $u['usuario'];
        $_SESSION['nombre']     = $u['nombre'];
        $_SESSION['rol']        = $u['level'];
        $_SESSION['rol_id']     = self::ROLES[$u['level']] ?? 3;
    }

    public static function logout()
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
    }

    // Control de acceso: solo pasan los roles indicados
    public static function need(array $roles, $json = false)
    {
        if (!self::check()) {
            if ($json) self::jsonExit(['ok' => false, 'msg' => 'Sesión expirada', 'redirect' => BASE_URL . '/user/auth'], 401);
            header('Location: ' . BASE_URL . '/user/auth'); exit;
        }
        if (!in_array(self::role(), $roles, true)) {
            if ($json) self::jsonExit(['ok' => false, 'msg' => 'No tienes permiso para esta acción'], 403);
            http_response_code(403);
            View::page('errors/403View');
            exit;
        }
    }

    public static function csrf()
    {
        if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
        return $_SESSION['csrf'];
    }

    public static function csrfCheck()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? ''))
            self::jsonExit(['ok' => false, 'msg' => 'Solicitud inválida, recarga la página'], 419);
    }

    public static function jsonExit($d, $code = 200)
    {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($d);
        exit;
    }
}
