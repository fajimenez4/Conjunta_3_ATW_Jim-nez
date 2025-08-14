<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Config\Database;
use App\Entities\Equipo;
use App\Interfaces\RepositoryInterface;
use PDO;

class EquipoRepository implements RepositoryInterface
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function create(object $entity): bool
    {
        if (!$entity instanceof Equipo) {
            throw new \InvalidArgumentException('Equipo expected');
        }

        $stmt = $this->db->prepare("CALL sp_create_equipo(:nombre,:hack)");
        $ok = $stmt->execute([
            ':nombre' => $entity->getNombre(),
            ':hack' => $entity->getHackathonId()
        ]);
        $stmt->closeCursor();
        return $ok;
    }

    public function findById(int $id): ?object
    {
        $stmt = $this->db->prepare("CALL sp_equipo_by_id(:id)");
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
        if (!$entity instanceof Equipo) {
            throw new \InvalidArgumentException('Equipo expected');
        }

        // No proc update included; simple SQL call via prepared statement
        $stmt = $this->db->prepare("UPDATE equipo SET nombre = :n, hackathon_id = :h WHERE id = :id");
        $ok = $stmt->execute([
            ':n' => $entity->getNombre(),
            ':h' => $entity->getHackathonId(),
            ':id' => $entity->getId()
        ]);
        $stmt->closeCursor();
        return $ok;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM equipo WHERE id = :id");
        $ok = $stmt->execute([':id' => $id]);
        $stmt->closeCursor();
        return $ok;
    }

    public function findAll(): array
    {
        $stmt = $this->db->query("CALL sp_equipo_list();");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $stmt->closeCursor();

        $out = [];
        foreach ($rows as $r) {
            $out[] = $this->hydrate($r);
        }
        return $out;
    }

    public function addParticipant(int $equipoId, string $tipo, int $participanteId): bool
    {
        $stmt = $this->db->prepare("CALL sp_equipo_add_participante(:eq,:tipo,:pid)");
        $ok = $stmt->execute([
            ':eq' => $equipoId,
            ':tipo' => $tipo,
            ':pid' => $participanteId
        ]);
        $stmt->closeCursor();
        return $ok;
    }

    /**
     * Asigna varios retos (usa sp_assign_reto_to_equipo por cada reto)
     * @param int $equipoId
     * @param int[] $retoIds
     * @return bool
     */
    public function assignRetos(int $equipoId, array $retoIds): bool
    {
        foreach ($retoIds as $rid) {
            $stmt = $this->db->prepare("CALL sp_assign_reto_to_equipo(:eq,:reto)");
            $ok = $stmt->execute([':eq' => $equipoId, ':reto' => $rid]);
            $stmt->closeCursor();
            if (!$ok) {
                return false;
            }
        }
        return true;
    }

    public function getRetosByEquipo(int $equipoId): array
    {
        $stmt = $this->db->prepare("CALL sp_get_retos_by_equipo(:eq)");
        $stmt->execute([':eq' => $equipoId]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $stmt->closeCursor();

        $out = [];
        foreach ($rows as $r) {
            $out[] = [
                'id' => (int)$r['id'],
                'titulo' => $r['titulo'],
                'tipo' => $r['tipo'],
                'complejidad' => $r['complejidad'],
                'estado' => $r['estado'],
                'progreso' => isset($r['progreso']) ? json_decode($r['progreso'], true) : []
            ];
        }
        return $out;
    }

    public function getEquiposByReto(int $retoId): array
    {
        $stmt = $this->db->prepare("CALL sp_get_equipos_by_reto(:reto)");
        $stmt->execute([':reto' => $retoId]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $stmt->closeCursor();
        return $rows;
    }

    private function hydrate(array $row): Equipo
    {
        return new Equipo(
            isset($row['id']) ? (int)$row['id'] : null,
            $row['nombre'] ?? '',
            $row['hackathon_id'] ?? null,
            $row['campo4'] ?? null, // Replace 'campo4' with the actual field name for argument 4
            $row['campo5'] ?? null  // Replace 'campo5' with the actual field name for argument 5, or remove if only 4 args needed
        );
    }
}
