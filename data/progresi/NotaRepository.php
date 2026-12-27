<?php

require_once __DIR__ . '/INotaRepository.php';

class NotaRepository implements INotaRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function ruaj(array $nota): int
    {
        $sql = "INSERT INTO notat (nxenesi_id, kujdestari_id, lenda, vlera, data)
                VALUES (:nxenesi_id, :kujdestari_id, :lenda, :vlera, CURDATE())";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'nxenesi_id' => $nota['nxenesi_id'],
            'kujdestari_id' => $nota['kujdestari_id'],
            'lenda' => $nota['lenda'],
            'vlera' => $nota['vlera']
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function perditeso(int $id, int $vlera): void
    {
        $sql = "UPDATE notat SET vlera = :vlera WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'vlera' => $vlera,
            'id' => $id
        ]);
    }

    public function gjejSipasId(int $id): ?array
    {
        $sql = "SELECT * FROM notat WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);

        $nota = $stmt->fetch(PDO::FETCH_ASSOC);

        return $nota ?: null;
    }

    public function gjejSipasNxenesit(int $nxenesiId): array
    {
        $sql = "SELECT * FROM notat
                WHERE nxenesi_id = :nxenesi_id
               ORDER BY data DESC, id DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['nxenesi_id' => $nxenesiId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}