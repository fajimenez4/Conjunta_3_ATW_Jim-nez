<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Config\Database;
use App\Entities\RetoReal;
use App\Interfaces\RepositoryInterface;
use PDO;

class RetoRealRepository implements RepositoryInterface
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function create(object $entity): bool
    {
        if (!$entity instanceof RetoReal) {
            throw new \InvalidArgumentException('RetoReal expected');
        }

        $stmt = $this->db->prepare("CALL sp_create_reto_real(:titulo,:descripcion,:complejidad,:areas,:entidadColaboradora)");
        $ok = $stmt->execute([
            ':titulo' => $entity->getTitulo(),
            ':descripcion' => $entity->getDescripcion(),
            ':complejidad' => $entity->getComplejidad(),
            ':areas' => json_encode($entity->getAreasConocimiento()),
            ':entidadColaboradora' => $entity->getEntidadColaboradora()
        ]);
        $stmt->closeCursor();
        return $ok;
    }

    public function findById(int $id): ?object
    {
        $stmt = $this->db->prepare("CALL sp_reto_real_by_id(:id)");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $stmt->closeCursor();
        return $row ? $this->hydrate($row) : null;
    }

    public function update(object $entity): bool
    {
        if (!$entity instanceof RetoReal) {
            throw new \InvalidArgumentException('RetoReal expected');
        }

        $stmt = $this->db->prepare("UPDATE reto_real SET titulo=:t,descripcion=:d,complejidad=:c,areas_conocimiento=:a,entidad_colaboradora=:ec WHERE id=:id");
        $ok = $stmt->execute([
            ':t' => $entity->getTitulo(),
            ':d' => $entity->getDescripcion(),
            ':c' => $entity->getComplejidad(),
            ':a' => json_encode($entity->getAreasConocimiento()),
            ':ec' => $entity->getEntidadColaboradora(),
            ':id' => $entity->getId()
        ]);
        $stmt->closeCursor();
        return $ok;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM reto_real WHERE id=:id");
        $ok = $stmt->execute([':id' => $id]);
        $stmt->closeCursor();
        return $ok;
    }

    public function findAll(): array
    {
        $stmt = $this->db->query("CALL sp_reto_real_list()");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $stmt->closeCursor();
        return array_map([$this, 'hydrate'], $rows);
    }

    private function hydrate(array $row): RetoReal
    {
        return new RetoReal(
            (int)$row['id'],
            $row['titulo'] ?? '',
            $row['descripcion'] ?? '',
            $row['complejidad'] ?? '',
            json_decode($row['areas_conocimiento'] ?? '[]', true),
            $row['entidad_colaboradora'] ?? ''
        );
    }
}
