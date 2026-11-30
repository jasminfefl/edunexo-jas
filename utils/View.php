<?php
if (!function_exists('e')) {
    function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
}

class View
{
    // Vista dentro del layout común (navbar, footer, scripts)
    public static function page($view, $data = [])
    {
        extract($data);
        $viewFile = __DIR__ . "/../views/" . $view . ".php";
        if (!file_exists($viewFile)) die("Error: The view <b>$view</b> not found.");
        ob_start();
        include $viewFile;            // la vista puede definir $titulo, $styles y $scripts
        $content = ob_get_clean();
        include ROOT_PATH . '/resources/template/layout.php';
    }
}
