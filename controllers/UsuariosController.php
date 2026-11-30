<?php
require_once __DIR__ . '/../models/UsuarioModel.php';

// Directorio de usuarios.
//  student -> solo ve students
//  teacher -> ve teachers y students
//  admin   -> ve todo y es el único que escribe (editar / eliminar)
class UsuariosController
{
    private $modelo;
    public function __construct() { $this->modelo = new UsuarioModel(); }

    // Niveles que puede consultar el rol actual (null = todos)
    private function nivelesVisibles()
    {
        switch (Auth::role()) {
            case 'admin':   return null;
            case 'teacher': return ['teacher', 'student'];
            default:        return ['student'];
        }
    }

    public function index()
    {
        Auth::need(Auth::TODOS);
        View::page('usuarios/indexView', ['yo' => $this->modelo->findById($_SESSION['id'])]);
    }

    // Alimenta el Data_table (JSON). El filtro por rol se aplica AQUÍ, en el servidor.
    public function listar()
    {
        Auth::need(Auth::TODOS, true);
        $filas = $this->modelo->listar($this->nivelesVisibles(), Auth::role() === 'admin');
        Auth::jsonExit(['data' => $filas]);
    }

    // ---- Solo administrador: guardar, editar, eliminar ----
    public function guardar()
    {
        Auth::need(['admin'], true); Auth::csrfCheck();
        $d = $_POST;
        $err = Validator::usuario($d, true, true);
        if (!$err && !in_array($d['level'] ?? '', Validator::LEVELS, true)) $err = 'Nivel inválido';
        if (!$err && $this->modelo->telefonoExiste($d['telefono'])) $err = 'Ese teléfono ya está registrado';
        if (!$err && $this->modelo->correoExiste($d['correo']))     $err = 'Ese correo ya está registrado';
        if ($err) Auth::jsonExit(['ok' => false, 'msg' => $err]);
        $d['password_hash'] = password_hash($d['password'], PASSWORD_DEFAULT);
        try { $usuario = $this->modelo->crear($d); }
        catch (Exception $e) { Auth::jsonExit(['ok' => false, 'msg' => 'No se pudo guardar']); }
        Auth::jsonExit(['ok' => true, 'msg' => 'Usuario creado. Usuario de acceso: ' . $usuario]);
    }

    public function actualizar()
    {
        Auth::need(['admin'], true); Auth::csrfCheck();
        $d = $_POST;
        $u = $this->modelo->findById((int)($d['id'] ?? 0));
        if (!$u) Auth::jsonExit(['ok' => false, 'msg' => 'Usuario no encontrado']);
        $err = Validator::usuario($d, false, false);
        if (!$err && !in_array($d['level'] ?? '', Validator::LEVELS, true)) $err = 'Nivel inválido';
        if (!$err && $u['id'] == $_SESSION['id'] && $d['level'] !== 'admin') $err = 'No puedes quitarte tu propio nivel de administrador';
        if (!$err && $this->modelo->correoExiste($d['correo'], (int)$u['id'])) $err = 'Ese correo ya está registrado';
        if ($err) Auth::jsonExit(['ok' => false, 'msg' => $err]);
        if (!empty($d['password'])) $d['password_hash'] = password_hash($d['password'], PASSWORD_DEFAULT);
        $this->modelo->actualizar($u['id'], $d);
        Auth::jsonExit(['ok' => true, 'msg' => 'Usuario actualizado']);
    }

    public function eliminar()
    {
        Auth::need(['admin'], true); Auth::csrfCheck();
        $u = $this->modelo->findById((int)($_POST['id'] ?? 0));
        if (!$u) Auth::jsonExit(['ok' => false, 'msg' => 'Usuario no encontrado']);
        if ($u['id'] == $_SESSION['id']) Auth::jsonExit(['ok' => false, 'msg' => 'No puedes eliminar tu propia cuenta']);
        $this->modelo->eliminar($u['id']);
        Auth::jsonExit(['ok' => true, 'msg' => 'Usuario eliminado']);
    }
}