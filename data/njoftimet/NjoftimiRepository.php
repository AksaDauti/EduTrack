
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
        $stmt = $this->pdo->prepare(
            "SELECT * FROM njoftimet WHERE id = :id"
        );

        $stmt->execute([':id' => $id]);

        $rezultati = $stmt->fetch(PDO::FETCH_ASSOC);

        return $rezultati ?: null;
    }

    public function merrTeGjitha(): array
    {
        $stmt = $this->pdo->query(
            "SELECT * FROM njoftimet ORDER BY data DESC"
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function lidhMePrinderit(
        int $njoftimiId,
        array $prinderit
    ): void {
        $sql = "INSERT INTO njoftimi_prindi
                (njoftim_id, prindi_id, statusi)
                VALUES (:njoftim_id, :prindi_id, 'derguar')";

        $stmt = $this->pdo->prepare($sql);

        foreach ($prinderit as $prindi) {
            $prindiId = is_array($prindi)
                ? (int) $prindi['id']
                : (int) $prindi;

            $stmt->execute([
                ':njoftim_id' => $njoftimiId,
                ':prindi_id' => $prindiId
            ]);
        }
    }

    public function shenoSiTeLexuar(
        int $njoftimiId,
        int $prindiId
    ): void {
        $sql = "UPDATE njoftimi_prindi
                SET statusi = 'lexuar'
                WHERE njoftim_id = :njoftim_id
                AND prindi_id = :prindi_id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':njoftim_id' => $njoftimiId,
            ':prindi_id' => $prindiId
        ]);
    }

    public function merrTeGjithePrinderit(): array
    {
        $stmt = $this->pdo->query(
            "SELECT id FROM perdoruesit WHERE roli = 'prind'"
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function ruajAktivitet(array $aktiviteti): int
    {
        $sql = "INSERT INTO aktivitetet
                (klasa_id, data, tema, pershkrimi)
                VALUES (:klasa_id, CURDATE(), :tema, :pershkrimi)";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':klasa_id' => $aktiviteti['klasa_id'],
            ':tema' => $aktiviteti['tema'],
            ':pershkrimi' => $aktiviteti['pershkrimi']
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function merrAktivitetet(
        int $klasaId,
        string $data
    ): array {
        $sql = "SELECT * FROM aktivitetet
                WHERE klasa_id = :klasa_id
                AND DATE(data) = :data
                ORDER BY data DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':klasa_id' => $klasaId,
            ':data' => $data
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function merrPerPrind(int $prindiId): array
    {
        $sql = "SELECT n.*, np.statusi
                FROM njoftimet n
                INNER JOIN njoftimi_prindi np
                ON n.id = np.njoftim_id
                WHERE np.prindi_id = :prindi_id
                ORDER BY n.data DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':prindi_id' => $prindiId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
