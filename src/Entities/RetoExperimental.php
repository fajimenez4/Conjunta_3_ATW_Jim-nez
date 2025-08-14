<?php
declare(strict_types=1);

namespace App\Entities;

class RetoExperimental extends RetoSolucionable
{
    private string $enfoquePedagogico;

    public function __construct(
        ?int $id,
        string $titulo,
        string $descripcion,
        string $complejidad,
        array $areasConocimiento,
        string $enfoquePedagogico
    ) {
        parent::__construct($id, $titulo, $descripcion, $complejidad, $areasConocimiento);
        $this->enfoquePedagogico = $enfoquePedagogico;
    }

    public function getEnfoquePedagogico(): string { return $this->enfoquePedagogico; }
    public function setEnfoquePedagogico(string $enfoquePedagogico): void { $this->enfoquePedagogico = $enfoquePedagogico; }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'enfoquePedagogico' => $this->enfoquePedagogico
        ]);
    }

    public static function fromArray(array $data): self
    {
        return new self(
            $data['id'],
            $data['titulo'],
            $data['descripcion'],
            $data['complejidad'],
            $data['areasConocimiento'] ?? [],
            $data['enfoquePedagogico']
        );
    }
}
