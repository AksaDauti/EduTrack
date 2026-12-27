<?php
class NjoftimiRepository implements INjoftimiRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function ruaj(array $njoftimi): int
    {
        $sql = "INSERT INTO njoftimet
                (autori_id, titulli, permbajtja, data)
                VALUES (:autori_id, :titulli, :permbajtja, NOW())";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ':autori_id' => $njoftimi['autori_id'],
            ':titulli' => $njoftimi['titulli'],
            ':permbajtja' => $njoftimi['permbajtja']
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function gjejSipasId(int $id): ?array
    {
        $sql = "SELECT * FROM njoftimet WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);

        $njoftimi = $stmt->fetch(PDO::FETCH_ASSOC);

        return $njoftimi ?: null;
    }

    public function merrTeGjitha(): array
    {
        $sql = "SELECT * FROM njoftimet ORDER BY data DESC";

        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function lidhMePrinderit(int $njoftimiId, array $prinderit): void
    {
        $sql = "INSERT INTO njoftimi_prindi
                (njoftimi_id, prindi_id)
                VALUES (:njoftimi_id, :prindi_id)";

        $stmt = $this->pdo->prepare($sql);

        foreach ($prinderit as $prindi) {
            $stmt->execute([
                ':njoftimi_id' => $njoftimiId,
                ':prindi_id' => (int) $prindi['id']
            ]);
        }
    }
    public function shenoSiTeLexuar(
    int $njoftimiId,
    int $prindiId
): void {
    $sql = "UPDATE njoftimi_prindi
            SET statusi = 'lexuar'
            WHERE njoftimi_id = :njoftimi_id
            AND prindi_id = :prindi_id";

    $stmt = $this->pdo->prepare($sql);

    $stmt->execute([
        ':njoftimi_id' => $njoftimiId,
        ':prindi_id' => $prindiId
    ]);
}
}
