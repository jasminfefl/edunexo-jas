<?php
class Validator
{
    // Política de contraseña: mínimo 8 caracteres, 1 mayúscula, 1 número y 1 carácter especial
    const PASS_MIN = 8;
    const PASS_RE  = '/^(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9]).{8,}$/u';
    const PASS_MSG = 'La contraseña debe tener mínimo 8 caracteres, una mayúscula, un número y un carácter especial';

    const NAME_RE  = "/^[\\p{L}][\\p{L}\\s'.-]{1,49}$/u";
    const LEVELS   = ['admin', 'teacher', 'student'];

    // Devuelve el mensaje de error o null si todo está bien
    public static function usuario(array $d, $passRequired = true, $checkPhone = true)
    {
        if ($checkPhone && !preg_match('/^\d{10}$/', $d['telefono'] ?? '')) return 'El teléfono debe tener 10 dígitos';
        foreach (['nombre' => 'nombre', 'apellido_paterno' => 'apellido paterno', 'apellido_materno' => 'apellido materno'] as $k => $l)
            if (!preg_match(self::NAME_RE, trim($d[$k] ?? ''))) return "El $l no tiene un formato válido";
        if (!in_array($d['genero'] ?? '', ['F', 'M', 'Otro'], true)) return 'Selecciona un género válido';
        if (!filter_var($d['correo'] ?? '', FILTER_VALIDATE_EMAIL)) return 'El correo no es válido';
        $p = $d['password'] ?? '';
        if ($passRequired || $p !== '') {
            if (!preg_match(self::PASS_RE, $p)) return self::PASS_MSG;
            if ($p !== ($d['password_confirm'] ?? '')) return 'Las contraseñas no coinciden';
        }
        return null;
    }
}