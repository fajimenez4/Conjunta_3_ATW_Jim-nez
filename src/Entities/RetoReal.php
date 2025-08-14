<?php
declare(strict_types=1);

namespace App\Entities;

class RetoReal extends RetoSolucionable
{
    private string $entidadColaboradora;

    public function __construct(
        ?int $id,
        string $titulo,
        string $descripcion,
        string $complejidad,
        array $areasConocimiento,
        string $entidadColaboradora
    ) {
        parent::__construct($id, $titulo, $descripcion, $complejidad, $areasConocimiento);
        $this->entidadColaboradora = $entidadColaboradora;
    }

    public function getEntidadColaboradora(): string { return $this->entidadColaboradora; }
    public function setEntidadColaboradora(string $entidadColaboradora): void { $this->entidadColaboradora = $entidadColaboradora; }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'entidadColaboradora' => $this->entidadColaboradora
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
            $data['entidadColaboradora']
        );
    }
}
