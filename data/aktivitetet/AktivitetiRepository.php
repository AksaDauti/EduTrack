<?php

class AktivitetiRepository implements IAktivitetiRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function ruaj(array $aktiviteti): int
    {
        $sql = "INSERT INTO aktivitetet (klasa_id, data, tema, pershkrimi)
                VALUES (:klasa_id, :data, :tema, :pershkrimi)";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ':klasa_id' => $aktiviteti['klasa_id'],
            ':data' => $aktiviteti['data'],
            ':tema' => $aktiviteti['tema'],
            ':pershkrimi' => $aktiviteti['pershkrimi']
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function gjejSipasId(int $id): ?array
    {
        $sql = "SELECT * FROM aktivitetet WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);

        $aktiviteti = $stmt->fetch(PDO::FETCH_ASSOC);

        return $aktiviteti ?: null;
    }

    public function merrTeGjitha(): array
    {
        $sql = "SELECT * FROM aktivitetet ORDER BY data DESC";

        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function merrSipasKlases(int $klasaId): array
    {
        $sql = "SELECT * FROM aktivitetet
                WHERE klasa_id = :klasa_id
                ORDER BY data DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':klasa_id' => $klasaId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
