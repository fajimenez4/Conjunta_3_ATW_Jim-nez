<?php
declare(strict_types=1);

namespace App\Entities;

class MentorTecnico extends Participante
{
    private string $especialidad;
    private int $experiencia;
    private string $disponibilidadHoraria;

    public function __construct(
        ?int $id,
        string $nombre,
        string $email,
        string $nivelHabilidad,
        array $habilidades,
        string $especialidad,
        int $experiencia,
        string $disponibilidadHoraria
    ) {
        parent::__construct($id, $nombre, $email, $nivelHabilidad, $habilidades);
        $this->especialidad = $especialidad;
        $this->experiencia = $experiencia;
        $this->disponibilidadHoraria = $disponibilidadHoraria;
    }

    public function getEspecialidad(): string { return $this->especialidad; }
    public function getExperiencia(): int { return $this->experiencia; }
    public function getDisponibilidadHoraria(): string { return $this->disponibilidadHoraria; }

    public function setEspecialidad(string $especialidad): void { $this->especialidad = $especialidad; }
    public function setExperiencia(int $experiencia): void { $this->experiencia = $experiencia; }
    public function setDisponibilidadHoraria(string $disponibilidadHoraria): void { $this->disponibilidadHoraria = $disponibilidadHoraria; }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'especialidad' => $this->especialidad,
            'experiencia' => $this->experiencia,
            'disponibilidadHoraria' => $this->disponibilidadHoraria
        ]);
    }

    public static function fromArray(array $data): self
    {
        return new self(
            $data['id'],
            $data['nombre'],
            $data['email'],
            $data['nivelHabilidad'],
            $data['habilidades'] ?? [],
            $data['especialidad'],
            $data['experiencia'],
            $data['disponibilidadHoraria']
        );
    }
}
