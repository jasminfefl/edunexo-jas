<?php
require_once __DIR__ . '/../models/UsuarioModel.php';

// Registro, login y logout
class UserController
{
    private $modelo;
    public function __construct() { $this->modelo = new UsuarioModel(); }

    public function index() { $this->auth(); }

    public function auth()
    {
        if (Auth::check()) { header('Location: ' . Auth::home()); exit; }
        View::page('users/authView');
    }

    public function create()
    {
        if (Auth::check()) { header('Location: ' . Auth::home()); exit; }
        View::page('users/createView');
    }

    // ---- LOGIN: usuario + contraseña ----
    public function login()
    {
        Auth::csrfCheck();
        $user = trim($_POST['usuario'] ?? '');
        $pass = $_POST['password'] ?? '';
        $u = $user !== '' ? $this->modelo->findByUsuario($user) : false;

        // si no existe se compara contra un hash falso: misma respuesta y mismo tiempo
        $hash = $u ? $u['password'] : password_hash('no-existe', PASSWORD_DEFAULT);
        if ($u && password_verify($pass, $hash)) {
            Auth::login($u);
            Auth::jsonExit(['ok' => true, 'redirect' => Auth::home()]);
        }
        Auth::jsonExit(['ok' => false, 'msg' => 'Credenciales inválidas']);
    }

    public function logout()
    {
        Auth::logout();
        header('Location: ' . BASE_URL . '/user/auth');
        exit;
    }

    // ---- REGISTRO PÚBLICO: siempre nivel student ----
    public function guardar()
    {
        Auth::csrfCheck();
        $d = $_POST;
        $err = Validator::usuario($d, true, true);
        if (!$err && $this->modelo->telefonoExiste($d['telefono'])) $err = 'Ese teléfono ya está registrado';
        if (!$err && $this->modelo->correoExiste($d['correo']))     $err = 'Ese correo ya está registrado';
        if ($err) Auth::jsonExit(['ok' => false, 'msg' => $err]);

        $d['level'] = 'student';                                   // aunque manden otro valor, se ignora
        $d['password_hash'] = password_hash($d['password'], PASSWORD_DEFAULT);   // nunca texto plano
        try { $usuario = $this->modelo->crear($d); }
        catch (Exception $e) { Auth::jsonExit(['ok' => false, 'msg' => 'No se pudo guardar. Revisa que los datos no estén repetidos']); }
        Auth::jsonExit(['ok' => true, 'msg' => '¡Registro guardado! Tu usuario para entrar es: ' . $usuario]);
    }
}
