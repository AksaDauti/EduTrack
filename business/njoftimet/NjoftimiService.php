<?php

class NjoftimiService implements INjoftimiService
{
    private INjoftimiRepository $repository;

    public function __construct(INjoftimiRepository $repository)
    {
        $this->repository = $repository;
    }

    public function krijoNjoftim(
        int $autoriId,
        string $titulli,
        string $permbajtja
    ): int {
        if ($titulli === '' || $permbajtja === '') {
            throw new InvalidArgumentException(
                "Titulli dhe përmbajtja janë të detyrueshme."
            );
        }
        $njoftimiId = $this->repository->ruaj([
        'autori_id' => $autoriId,
        'titulli' => $titulli,
        'permbajtja' => $permbajtja
]);

$prinderit = $this->repository->merrTeGjithePrinderit();

$this->repository->lidhMePrinderit($njoftimiId, $prinderit);

return $njoftimiId;
    }

    public function merrNjoftimet(): array
    {
        return $this->repository->merrTeGjitha();
    }

    public function merrNjoftimSipasId(int $id): ?array
    {
        if ($id <= 0) {
            throw new InvalidArgumentException("ID jo valide.");
        }

        return $this->repository->gjejSipasId($id);
    }
    public function lidhNjoftiminMePrinderit(
    int $njoftimiId,
    array $prinderit
): void {
    if ($njoftimiId <= 0) {
        throw new InvalidArgumentException("ID e njoftimit jo valide.");
    }

    if (empty($prinderit)) {
        return;
    }

    $this->repository->lidhMePrinderit($njoftimiId, $prinderit);
}
public function shenoSiTeLexuar(
    int $njoftimiId,
    int $prindiId
): void {
    if ($njoftimiId <= 0 || $prindiId <= 0) {
        throw new InvalidArgumentException("ID jo valide.");
    }

    $this->repository->shenoSiTeLexuar(
        $njoftimiId,
        $prindiId
    );
}
}