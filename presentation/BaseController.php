<?php
abstract class BaseController
{
    protected AuthService $auth;

    public function __construct(AuthService $auth)
    {
        $this->auth = $auth;
    }

    protected function render(string $view, array $data = []): void
    {
        $viewPath = __DIR__ . '/views/' . $view . '.php';

        if (!file_exists($viewPath)) {
            throw new RuntimeException("Pamja nuk u gjet: " . $view);
        }

        extract($data);
        require $viewPath;
    }

    protected function kerkoRolin(string $roli): void
    {
        $roliAktual = $this->auth->roliAktual() ?? '';

        if (strcasecmp($roliAktual, 'mesimdhenes') === 0) {
            $roliAktual = 'Kujdestar';
        }

        if (
            !$this->auth->eshteKycur() ||
            strcasecmp($roliAktual, $roli) !== 0
        ) {
            http_response_code(403);
            exit("Nuk keni autorizim per kete veprim.");
        }
    }

    protected function json(array $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');

        echo json_encode(
            $data,
            JSON_UNESCAPED_UNICODE
        );
    }
}