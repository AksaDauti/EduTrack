<?php
class AuthService
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function kycu(string $email, string $fjalekalimi): bool
    {
        if (empty($email) || empty($fjalekalimi)) {
            return false;
        }

        $sql = "SELECT * FROM perdoruesit WHERE email = :email";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['email' => $email]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user || !password_verify(
            $fjalekalimi,
            $user['fjalekalimi_hash']
        )) {
            return false;
        }

        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id' => $user['id'],
            'email' => $user['email'],
            'roli' => $user['roli'],
            'emri' => $user['emri'],
            'mbiemri' => $user['mbiemri']
        ];

        return true;
    }

    public function shkycu(): void
    {
        $_SESSION = [];

        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
    }

    public function roliAktual(): ?string
    {
        return $_SESSION['user']['roli'] ?? null;
    }

    public function eshteKycur(): bool
    {
        return isset($_SESSION['user']);
    }

    public function perdoruesiAktual(): ?array
    {
        return $_SESSION['user'] ?? null;
    }
}