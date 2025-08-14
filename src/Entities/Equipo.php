<?php
declare(strict_types=1);

namespace App\Entities;

class Equipo
{
    private int $id;
    private string $nombre;
    private string $hackathonId;
    private array $participanteIds; // IDs de Estudiantes y Mentores
    private array $retoIds; // IDs de retos asignados

    public function __construct(
        ?int $id,
        string $nombre,
        string $hackathonId,
        array $participanteIds,
        array $retoIds
    ) {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->hackathonId = $hackathonId;
        $this->participanteIds = $participanteIds;
        $this->retoIds = $retoIds;
    }

    public function getId(): int { return $this->id; }
    public function getNombre(): string { return $this->nombre; }
    public function getHackathonId(): string { return $this->hackathonId; }
    public function getParticipanteIds(): array { return $this->participanteIds; }
    public function getRetoIds(): array { return $this->retoIds; }

    public function setNombre(string $nombre): void { $this->nombre = $nombre; }
    public function setHackathonId(string $hackathonId): void { $this->hackathonId = $hackathonId; }
    public function setParticipanteIds(array $participanteIds): void { $this->participanteIds = $participanteIds; }
    public function setRetoIds(array $retoIds): void { $this->retoIds = $retoIds; }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'nombre' => $this->nombre,
            'hackathonId' => $this->hackathonId,
            'participanteIds' => $this->participanteIds,
            'retoIds' => $this->retoIds
        ];
    }

    public static function fromArray(array $data): self
    {
        return new self(
            $data['id'],
            $data['nombre'],
            $data['hackathonId'],
            $data['participanteIds'] ?? [],
            $data['retoIds'] ?? []
        );
    }
}
