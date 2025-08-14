<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Config\Database;
use App\Entities\Participante;
use App\Interfaces\RepositoryInterface;
use PDO;

class ParticipanteRepository implements RepositoryInterface
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function create(object $entity): bool
    {
        if (!$entity instanceof Participante) {
            throw new \InvalidArgumentException('Participante expected');
        }

        $stmt = $this->db->prepare("CALL sp_create_participante(:nombre, :correo, :nivelHabilidad, :habilidades)");
        $ok = $stmt->execute([
            ':nombre' => $entity->getNombre(),
            ':correo' => $entity->getEmail(),
            ':nivelHabilidad' => $entity->getNivelHabilidad(),
            ':habilidades' => json_encode($entity->getHabilidades())
        ]);
        $stmt->closeCursor();
        return $ok;
    }

    public function findById(int $id): ?object
    {
        $stmt = $this->db->prepare("CALL sp_participante_by_id(:id)");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $stmt->closeCursor();

        return $row ? $this->hydrate($row) : null;
    }

    public function update(object $entity): bool
    {
        if (!$entity instanceof Participante) {
            throw new \InvalidArgumentException('Participante expected');
        }

        $stmt = $this->db->prepare("UPDATE participante SET nombre = :n, correo = :c, nivel_habilidad = :nh, habilidades = :h WHERE id = :id");
        $ok = $stmt->execute([
            ':n' => $entity->getNombre(),
            ':c' => $entity->getEmail(),
            ':nh' => $entity->getNivelHabilidad(),
            ':h' => json_encode($entity->getHabilidades()),
            ':id' => $entity->getId()
        ]);
        $stmt->closeCursor();
        return $ok;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM participante WHERE id = :id");
        $ok = $stmt->execute([':id' => $id]);
        $stmt->closeCursor();
        return $ok;
    }

    public function findAll(): array
    {
        $stmt = $this->db->query("CALL sp_participante_list()");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $stmt->closeCursor();

        return array_map([$this, 'hydrate'], $rows);
    }

    private function hydrate(array $row): Participante
    {
        // Replace 'ConcreteParticipante' with the actual concrete class name that extends Participante
        return new ConcreteParticipante(
            (int)$row['id'],
            $row['nombre'] ?? '',
            $row['correo'] ?? '',
            $row['nivel_habilidad'] ?? '',
            json_decode($row['habilidades'] ?? '[]', true)
        );
    }
}
