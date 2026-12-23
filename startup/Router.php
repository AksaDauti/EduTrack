<?php

class Router
{
    private array $routes = [];

    public function register(
        string $metoda,
        string $rruga,
        callable $handler
    ): void {
        $this->routes[strtoupper($metoda)][$rruga] = $handler;
    }

    public function dispatch(
        string $metoda,
        string $rruga
    ): void {
        $metoda = strtoupper($metoda);

        if (isset($this->routes[$metoda][$rruga])) {
            call_user_func($this->routes[$metoda][$rruga]);
            return;
        }

        http_response_code(404);
        echo "404 - Faqja nuk u gjet.";
    }
}