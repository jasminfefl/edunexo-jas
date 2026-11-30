<?php
define('ROOT_PATH', __DIR__);
$https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
      || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

// Errores: visibles solo en local (XAMPP); en el hosting se ocultan y se guardan en el log
$local = in_array(explode(':', $_SERVER['HTTP_HOST'] ?? '')[0], ['localhost', '127.0.0.1'], true);
ini_set('display_errors', $local ? '1' : '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

define('BASE_PATH', rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/'));
define('BASE_URL', ($https ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . BASE_PATH);

require_once ROOT_PATH . '/db/config.php';
require_once ROOT_PATH . '/utils/View.php';
require_once ROOT_PATH . '/utils/Auth.php';
require_once ROOT_PATH . '/utils/Validator.php';

session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'httponly' => true, 'secure' => $https, 'samesite' => 'Lax']);
session_start();

require_once ROOT_PATH . '/controllers/RouterController.php';
(new RouterController())->handle();