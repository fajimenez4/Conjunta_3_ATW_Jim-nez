<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Config\Database;
use App\Entities\RetoSolucionable;
use App\Interfaces\RepositoryInterface;
use PDO;

class RetoSolucionableRepository implements RepositoryInterface
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function create(object $entity): bool
    {
        if (!$entity instanceof RetoSolucionable) {
            throw new \InvalidArgumentException('RetoSolucionable expected');
        }

        // Para la clase abstracta solo se delega a los hijos
        throw new \Exception('Cannot create abstract entity directly. Use RetoReal or RetoExperimental.');
    }

    public function findById(int $id): ?object
    {
        $stmt = $this->db->prepare("CALL sp_reto_by_id(:id)");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $stmt->closeCursor();

        if (!$row) return null;

        // Determina el tipo de reto y devuelve la clase correspondiente
        if ($row['tipo'] === 'real') {
            return (new RetoRealRepository())->findById($id);
        } else {
            return (new RetoExperimentalRepository())->findById($id);
        }
    }

    public function update(object $entity): bool
    {
        throw new \Exception('Use child repositories to update RetoSolucionable.');
    }

    public function delete(int $id): bool
    {
        throw new \Exception('Use child repositories to delete RetoSolucionable.');
    }

    public function findAll(): array
    {
        $stmt = $this->db->query("CALL sp_reto_list()");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $stmt->closeCursor();

        $out = [];
        foreach ($rows as $r) {
            if ($r['tipo'] === 'real') {
                $out[] = (new RetoRealRepository())->findById((int)$r['id']);
            } else {
                $out[] = (new RetoExperimentalRepository())->findById((int)$r['id']);
            }
        }
        return $out;
    }
}
