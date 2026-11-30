<?php
require_once __DIR__ . '/../db/conexion.php';

class UsuarioModel
{
    private $db;
    public function __construct() { $this->db = Conexion::get(); }

    private function existe($campo, $valor, $exceptoId = 0)
    {
        $s = $this->db->prepare("SELECT 1 FROM usuarios WHERE $campo = ? AND id <> ?");   // $campo viene de código, no del usuario
        $s->execute([$valor, $exceptoId]);
        return (bool)$s->fetch();
    }
    public function telefonoExiste($t)               { return $this->existe('telefono', $t); }
    public function correoExiste($c, $exceptoId = 0) { return $this->existe('correo', $c, $exceptoId); }

    public function findByUsuario($u) {
        $s = $this->db->prepare("SELECT * FROM usuarios WHERE usuario = ?"); $s->execute([$u]); return $s->fetch();
    }
    public function findById($id) {
        $s = $this->db->prepare("SELECT * FROM usuarios WHERE id = ?"); $s->execute([$id]); return $s->fetch();
    }

    // Usuario = últimos 4 dígitos del celular. Si ya los usa alguien, se alargan (5, 6...) para no repetir.
    public function generarUsuario($telefono)
    {
        for ($n = 4; $n <= 10; $n++) {
            $c = substr($telefono, -$n);
            if (!$this->existe('usuario', $c)) return $c;
        }
        return $telefono;
    }

    public function crear($d)
    {
        $usuario = $this->generarUsuario($d['telefono']);
        $s = $this->db->prepare("INSERT INTO usuarios (telefono,nombre,apellido_paterno,apellido_materno,genero,usuario,correo,password,level) VALUES (?,?,?,?,?,?,?,?,?)");
        $s->execute([$d['telefono'], trim($d['nombre']), trim($d['apellido_paterno']), trim($d['apellido_materno']),
            $d['genero'], $usuario, $d['correo'], $d['password_hash'], $d['level']]);
        return $usuario;
    }

    // listar(): $levels = null -> todos | ['student'] | ['teacher','student'] -> solo esos niveles
    public function listar($levels = null, $paraAdmin = false)
    {
        $cols = "telefono, nombre, apellido_paterno, apellido_materno, genero, usuario, level";
        if ($paraAdmin) $cols = "id, correo, " . $cols;

        if (is_string($levels)) $levels = [$levels];          // compatibilidad: acepta un solo nivel como texto
        if (is_array($levels) && count($levels) > 0) {
            $marcas = implode(',', array_fill(0, count($levels), '?'));
            $s = $this->db->prepare("SELECT $cols FROM usuarios WHERE level IN ($marcas) ORDER BY id DESC");
            $s->execute(array_values($levels));
        } else {
            $s = $this->db->query("SELECT $cols FROM usuarios ORDER BY id DESC");
        }
        return $s->fetchAll();
    }

    public function actualizar($id, $d)
    {
        $this->db->prepare("UPDATE usuarios SET nombre=?, apellido_paterno=?, apellido_materno=?, genero=?, correo=?, level=? WHERE id=?")
            ->execute([trim($d['nombre']), trim($d['apellido_paterno']), trim($d['apellido_materno']), $d['genero'], $d['correo'], $d['level'], $id]);
        if (!empty($d['password_hash']))
            $this->db->prepare("UPDATE usuarios SET password=? WHERE id=?")->execute([$d['password_hash'], $id]);
        return true;
    }
    public function eliminar($id) { return $this->db->prepare("DELETE FROM usuarios WHERE id=?")->execute([$id]); }
}