<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Config\Database;
use App\Entities\MentorTecnico;
use App\Interfaces\RepositoryInterface;
use PDO;

class MentorTecnicoRepository implements RepositoryInterface
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function create(object $entity): bool
    {
        if (!$entity instanceof MentorTecnico) {
            throw new \InvalidArgumentException('MentorTecnico expected');
        }

        $stmt = $this->db->prepare(
            "CALL sp_create_mentor(:n, :e, :niv, :hab, :esp, :exp, :disp)"
        );
        $ok = $stmt->execute([
            ':n'   => $entity->getNombre(),
            ':e'   => $entity->getEmail(),
            ':niv' => $entity->getNivelHabilidad(),
            ':hab' => json_encode($entity->getHabilidades(), JSON_UNESCAPED_UNICODE),
            ':esp' => $entity->getEspecialidad(),
            ':exp' => $entity->getExperiencia(),
            ':disp'=> $entity->getDisponibilidadHoraria()
        ]);

        $stmt->closeCursor();
        return $ok;
    }

    public function findById(int $id): ?object
    {
        $stmt = $this->db->prepare("CALL sp_mentor_by_id(:id)");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $stmt->closeCursor();

        if (!$row) {
            return null;
        }

        return $this->hydrate($row);
    }

    public function update(object $entity): bool
    {
        if (!$entity instanceof MentorTecnico) {
            throw new \InvalidArgumentException('MentorTecnico expected');
        }

        $stmt = $this->db->prepare(
            "CALL sp_update_mentor(:id, :n, :e, :niv, :hab, :esp, :exp, :disp)"
        );
        $ok = $stmt->execute([
            ':id'  => $entity->getId(),
            ':n'   => $entity->getNombre(),
            ':e'   => $entity->getEmail(),
            ':niv' => $entity->getNivelHabilidad(),
            ':hab' => json_encode($entity->getHabilidades(), JSON_UNESCAPED_UNICODE),
            ':esp' => $entity->getEspecialidad(),
            ':exp' => $entity->getExperiencia(),
            ':disp'=> $entity->getDisponibilidadHoraria()
        ]);

        $stmt->closeCursor();
        return $ok;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("CALL sp_delete_mentor(:id)");
        $ok = $stmt->execute([':id' => $id]);
        $stmt->closeCursor();
        return $ok;
    }

    public function findAll(): array
    {
        $stmt = $this->db->query("CALL sp_mentor_list();");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $stmt->closeCursor();

        $out = [];
        foreach ($rows as $r) {
            $out[] = $this->hydrate($r);
        }
        return $out;
    }

    private function hydrate(array $row): MentorTecnico
    {
        $habilidades = isset($row['habilidades'])
            ? (array) json_decode($row['habilidades'], true)
            : [];

        return new MentorTecnico(
            isset($row['id']) ? (int)$row['id'] : null,
            $row['nombre'] ?? '',
            $row['email'] ?? '',
            $row['nivel_habilidad'] ?? '',
            $habilidades,
            $row['especialidad'] ?? '',
            isset($row['experiencia']) ? (int)$row['experiencia'] : 0,
            $row['disponibilidad_horaria'] ?? ''
        );
    }
}
