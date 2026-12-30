<?php

class App
{
    private static $instance = null;
    private $router;
    private $request;
    private $response;
    private $config;

    private function __construct()
    {
        $this->loadEnvironment();
        $configPath = dirname(__DIR__, 2) . '/config/app.php';
        $this->config = file_exists($configPath) ? require $configPath : [];
        date_default_timezone_set($this->config['timezone'] ?? 'America/La_Paz');
        $this->request = new Request();
        $this->response = new Response();
        $this->router = new Router($this->request, $this->response);

        Session::start();
    }

    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function run()
    {
        try {
            $this->setupRoutes();
            $this->router->dispatch();
        } catch (Throwable $e) {
            error_log($e->getMessage() . ' en ' . $e->getFile() . ':' . $e->getLine());
            http_response_code(500);
            if ($this->config['debug'] ?? false) {
                echo '<pre>Error: ' . htmlspecialchars($e->getMessage()) . "\n" . htmlspecialchars($e->getTraceAsString()) . '</pre>';
            } else {
                echo (new View())->render('errors/500');
            }
        }
    }

    private function setupRoutes()
    {
        $rutas = require dirname(__DIR__) . '/config/routes.php';
        foreach ($rutas as $ruta) {
            list($metodo, $camino, $manejador) = $ruta;
            $this->router->{$metodo}($camino, $manejador, $ruta[3] ?? []);
        }
    }

    private function loadEnvironment()
    {
        Env::load();
        if (($_ENV['APP_ENV'] ?? '') === 'testing' || getenv('TIENDAFLEX_ENV') === 'testing') {
            Env::load(dirname(__DIR__, 2) . '/.env.testing');
        }
    }

    public function getRouter() { return $this->router; }
    public function getRequest() { return $this->request; }
    public function getResponse() { return $this->response; }
    public function getConfig() { return $this->config; }
}
