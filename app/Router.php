<?php

class Router
{
    private array $Routes = [];

    public function get(string $Path, string $Controller, string $Method) : void
    {
        $this->Routes['GET'][$Path] = [$Controller, $Method];
    }

    public function post(string $Path, string $Controller, string $Method) : void
    {
        $this->Routes['POST'][$Path] = [$Controller, $Method];
    }

    public function dispatch(): void
    {
        $httpMethod = $_SERVER['REQUEST_METHOD'];
        $uri  = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $uri = rtrim($uri, '/') ?: '/';

        if (isset($this->Routes[$httpMethod][$uri])) {
            [$controller, $method] = $this->Routes[$httpMethod][$uri];
            $controller::$method();
            return;
        }

        http_response_code(404);
        echo '<!DOCTYPE html><html lang="fr"><head><meta charset="utf-8"><link rel="stylesheet" href="/css/style.css"><title>404</title></head>';
        echo '<body style="display:flex;align-items:center;justify-content:center;min-height:100vh">';
        echo '<div style="text-align:center"><h1>404 – Page introuvable</h1><a href="/">Retour à l\'accueil</a></div>';
        echo '</body></html>';
    }
}
