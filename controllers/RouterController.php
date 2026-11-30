<?php
class RouterController
{
    private $controllers = ['user', 'usuarios'];
    private $aliases = [
        'login.php'    => ['user', 'auth'],
        'register.php' => ['user', 'create'],
        'logout.php'   => ['user', 'logout'],
    ];

    public function handle()
    {
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        if (BASE_PATH !== '' && strpos($path, BASE_PATH) === 0) $path = substr($path, strlen(BASE_PATH));
        $parts = array_values(array_filter(explode('/', trim($path, '/')), 'strlen'));

        $first = $parts[0] ?? '';
        if (isset($this->aliases[$first]))                { list($c, $m) = $this->aliases[$first]; }
        elseif ($first === '' || $first === 'index.php')  { $c = Auth::check() ? 'usuarios' : 'user'; $m = Auth::check() ? 'index' : 'auth'; }
        else { $c = strtolower($first); $m = $parts[1] ?? 'index'; }

        if (in_array($c, $this->controllers, true) && preg_match('/^[a-zA-Z]\w*$/', $m)) {
            $file = __DIR__ . '/' . ucfirst($c) . 'Controller.php';
            if (file_exists($file)) {
                require_once $file;
                $class = ucfirst($c) . 'Controller';
                $obj = new $class();
                if (is_callable([$obj, $m])) { $obj->$m(); return; }
            }
        }
        http_response_code(404);
        View::page('errors/404View');
    }
}
