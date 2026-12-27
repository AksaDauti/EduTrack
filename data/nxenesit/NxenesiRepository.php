<?php
require_once __DIR__ . '/INxenesiRepository.php';

class NxenesiRepository implements INxenesiRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function ruaj(array $nxenesi): int
    {
        $fushat = [
            'klasa_id',
            'emri',
            'mbiemri',
            'data_lindjes',
            'statusi'
        ];

        foreach ($fushat as $fusha) {
            if (!array_key_exists($fusha, $nxenesi)) {
                throw new InvalidArgumentException(
                    "Mungon fusha: " . $fusha
                );
            }
        }

        $kontrolli = $this->pdo->prepare(
            "SELECT id FROM klasat WHERE id = :klasa_id"
        );

        $kontrolli->execute([
            'klasa_id' => $nxenesi['klasa_id']
        ]);

        if ($kontrolli->fetchColumn() === false) {
            throw new InvalidArgumentException(
                "Klasa nuk ekziston."
            );
        }

        $sql = "INSERT INTO nxenesit
                (klasa_id, emri, mbiemri, data_lindjes, statusi)
                VALUES
                (:klasa_id, :emri, :mbiemri, :data_lindjes, :statusi)";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'klasa_id' => $nxenesi['klasa_id'],
            'emri' => $nxenesi['emri'],
            'mbiemri' => $nxenesi['mbiemri'],
            'data_lindjes' => $nxenesi['data_lindjes'],
            'statusi' => $nxenesi['statusi']
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function gjejSipasId(int $id): ?array
    {
        if ($id <= 0) {
            throw new InvalidArgumentException("ID jo valide.");
        }

        $sql = "SELECT *
                FROM nxenesit
                WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);

        $rezultati = $stmt->fetch(PDO::FETCH_ASSOC);

        return $rezultati ?: null;
    }

    public function gjejSipasKlases(int $klasaId): array
{
    if ($klasaId <= 0) {
        throw new InvalidArgumentException("ID e klases jo valide.");
    }

    $sql = "SELECT
                n.id,
                n.emri,
                n.mbiemri,
               CONCAT(k.niveli, COALESCE(k.paralelja, '')) AS klasa
            FROM nxenesit n
            INNER JOIN klasat k ON n.klasa_id = k.id
            WHERE n.klasa_id = :klasa_id
            AND n.statusi = 'Aktiv'";

    $stmt = $this->pdo->prepare($sql);
    $stmt->execute(['klasa_id' => $klasaId]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
    public function numeroNeKlase(int $klasaId): int
    {
        if ($klasaId <= 0) {
            throw new InvalidArgumentException("ID e klases jo valide.");
        }

        $kontrolli = $this->pdo->prepare(
            "SELECT id FROM klasat WHERE id = :klasa_id"
        );

        $kontrolli->execute([
            'klasa_id' => $klasaId
        ]);

        if ($kontrolli->fetchColumn() === false) {
            throw new InvalidArgumentException(
                "Klasa nuk ekziston."
            );
        }

        $sql = "SELECT COUNT(*)
                FROM nxenesit
                WHERE klasa_id = :klasa_id
                AND statusi = 'Aktiv'";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['klasa_id' => $klasaId]);

        return (int) $stmt->fetchColumn();
    }

    public function perditesoKlasen(
        int $id,
        int $klasaId
    ): void {
        if ($id <= 0 || $klasaId <= 0) {
            throw new InvalidArgumentException("ID jo valide.");
        }

        if ($this->gjejSipasId($id) === null) {
            throw new InvalidArgumentException(
                "Nxenesi nuk ekziston."
            );
        }

        $kontrolli = $this->pdo->prepare(
            "SELECT id FROM klasat WHERE id = :klasa_id"
        );

        $kontrolli->execute([
            'klasa_id' => $klasaId
        ]);

        if ($kontrolli->fetchColumn() === false) {
            throw new InvalidArgumentException(
                "Klasa nuk ekziston."
            );
        }

        $sql = "UPDATE nxenesit
                SET klasa_id = :klasa_id
                WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'id' => $id,
            'klasa_id' => $klasaId
        ]);
    }

    public function perditesoStatusin(
        int $id,
        string $statusi
    ): void {
        if ($id <= 0) {
            throw new InvalidArgumentException("ID jo valide.");
        }

        if ($this->gjejSipasId($id) === null) {
            throw new InvalidArgumentException(
                "Nxenesi nuk ekziston."
            );
        }

        $sql = "UPDATE nxenesit
                SET statusi = :statusi
                WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'id' => $id,
            'statusi' => $statusi
        ]);
    }

    public function ruajKujdestarin(
        int $klasaId,
        int $kujdestariId
    ): void {
        if ($klasaId <= 0 || $kujdestariId <= 0) {
            throw new InvalidArgumentException("ID jo valide.");
        }

        $kontrolli = $this->pdo->prepare(
            "SELECT id FROM klasat WHERE id = :klasa_id"
        );

        $kontrolli->execute([
            'klasa_id' => $klasaId
        ]);

        if ($kontrolli->fetchColumn() === false) {
            throw new InvalidArgumentException(
                "Klasa nuk ekziston."
            );
        }

        $kontrolli = $this->pdo->prepare(
            "SELECT id FROM perdoruesit
             WHERE id = :kujdestari_id
             AND roli = 'mesimdhenes'"
        );

        $kontrolli->execute([
            'kujdestari_id' => $kujdestariId
        ]);

        if ($kontrolli->fetchColumn() === false) {
            throw new InvalidArgumentException(
                "Mesimdhenesi nuk ekziston."
            );
        }

        $kontrolli = $this->pdo->prepare(
            "SELECT id FROM klasat
             WHERE kujdestari_id = :kujdestari_id
             AND id != :klasa_id"
        );

        $kontrolli->execute([
            'kujdestari_id' => $kujdestariId,
            'klasa_id' => $klasaId
        ]);

        if ($kontrolli->fetchColumn() !== false) {
            throw new InvalidArgumentException(
                "Mesimdhenesi eshte kujdestar i nje klase tjeter."
            );
        }

        $sql = "UPDATE klasat
                SET kujdestari_id = :kujdestari_id
                WHERE id = :klasa_id";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'klasa_id' => $klasaId,
            'kujdestari_id' => $kujdestariId
        ]);
    }

    public function lidhPrindin(
        int $prindiId,
        int $nxenesiId
    ): void {
        if ($prindiId <= 0 || $nxenesiId <= 0) {
            throw new InvalidArgumentException("ID jo valide.");
        }

        $kontrolli = $this->pdo->prepare(
            "SELECT id FROM perdoruesit
             WHERE id = :prindi_id
             AND roli = 'prind'"
        );

        $kontrolli->execute([
            'prindi_id' => $prindiId
        ]);

        if ($kontrolli->fetchColumn() === false) {
            throw new InvalidArgumentException(
                "Prindi nuk ekziston."
            );
        }

        if ($this->gjejSipasId($nxenesiId) === null) {
            throw new InvalidArgumentException(
                "Nxenesi nuk ekziston."
            );
        }

        $kontrolli = $this->pdo->prepare(
            "SELECT prindi_id
             FROM prindi_nxenesi
             WHERE prindi_id = :prindi_id
             AND nxenesi_id = :nxenesi_id"
        );

        $kontrolli->execute([
            'prindi_id' => $prindiId,
            'nxenesi_id' => $nxenesiId
        ]);

        if ($kontrolli->fetchColumn() !== false) {
            throw new InvalidArgumentException(
                "Prindi eshte i lidhur tashme me kete nxenes."
            );
        }

        $sql = "INSERT INTO prindi_nxenesi
                (prindi_id, nxenesi_id)
                VALUES
                (:prindi_id, :nxenesi_id)";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'prindi_id' => $prindiId,
            'nxenesi_id' => $nxenesiId
        ]);
    }

    public function gjejPrinderit(int $nxenesiId): array
    {
        if ($nxenesiId <= 0) {
            throw new InvalidArgumentException("ID jo valide.");
        }

        $sql = "SELECT p.id, p.email, p.roli, p.emri, p.mbiemri
                FROM perdoruesit p
                INNER JOIN prindi_nxenesi pn
                    ON p.id = pn.prindi_id
                WHERE pn.nxenesi_id = :nxenesi_id
                AND p.roli = 'prind'";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['nxenesi_id' => $nxenesiId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function gjejKujdestarin(int $nxenesiId): ?int
    {
        if ($nxenesiId <= 0) {
            throw new InvalidArgumentException("ID jo valide.");
        }

        $sql = "SELECT k.kujdestari_id
                FROM nxenesit n
                INNER JOIN klasat k
                    ON n.klasa_id = k.id
                WHERE n.id = :nxenesi_id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['nxenesi_id' => $nxenesiId]);

        $rezultati = $stmt->fetchColumn();

        return $rezultati !== false && $rezultati !== null
            ? (int) $rezultati
            : null;
    }
}