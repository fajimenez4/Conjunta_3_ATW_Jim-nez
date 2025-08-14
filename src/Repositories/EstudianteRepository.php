<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Interfaces\RepositoryInterface;
use App\Config\Database;
use App\Entities\Estudiante;
use PDO;
use PDOException;

class EstudianteRepository implements RepositoryInterface
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
        // Asegúrate que la conexión tenga el modo de errores en excepción:
        $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    public function findAll(): array
    {
        try {
            $stmt = $this->db->query("SELECT * FROM estudiantes");
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $list = [];
            foreach ($rows as $row) {
                $list[] = $this->hydrate($row);
            }
            return $list;
        } catch (PDOException $e) {
            // loguear $e->getMessage() según tu logger
            return [];
        }
    }

    public function findById(int $id): ?object
    {
        try {
            $sql = "SELECT * FROM estudiantes WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':id' => $id]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            return $row ? $this->hydrate($row) : null;
        } catch (PDOException $e) {
            // log
            return null;
        }
    }

    public function create(object $entity): bool
    {
        if (!$entity instanceof Estudiante) {
            throw new \InvalidArgumentException('Estudiante expected');
        }

        try {
            $sql = "INSERT INTO estudiantes
                    (nombre, email, nivel_habilidad, grado, institucion, tiempo_disponible_semanal, habilidades)
                    VALUES (:nombre, :email, :nivel, :grado, :institucion, :tiempo, :habilidades)";
            $stmt = $this->db->prepare($sql);

            $ok = $stmt->execute([
                ':nombre' => $entity->getNombre(),
                ':email' => $entity->getEmail(),
                ':nivel' => $entity->getNivelHabilidad(),
                ':grado' => $entity->getGrado(),
                ':institucion' => $entity->getInstitucion(),
                ':tiempo' => $entity->getTiempoDisponibleSemanal(),
                ':habilidades' => json_encode($entity->getHabilidades(), JSON_UNESCAPED_UNICODE)
            ]);

            if ($ok) {
                // si tu entidad tiene setId, puedes asignarlo:
                if (method_exists($entity, 'setId')) {
                    $lastId = (int)$this->db->lastInsertId();
                    $entity->setId($lastId);
                }
            }

            return $ok && $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            // log
            return false;
        }
    }

    public function update(object $entity): bool
    {
        if (!$entity instanceof Estudiante) {
            throw new \InvalidArgumentException('Estudiante expected');
        }

        try {
            $sql = "UPDATE estudiantes SET 
                        nombre = :nombre,
                        email = :email,
                        nivel_habilidad = :nivel,
                        grado = :grado,
                        institucion = :institucion,
                        tiempo_disponible_semanal = :tiempo,
                        habilidades = :habilidades
                    WHERE id = :id";
            $stmt = $this->db->prepare($sql);

            $stmt->execute([
                ':id' => $entity->getId(),
                ':nombre' => $entity->getNombre(),
                ':email' => $entity->getEmail(),
                ':nivel' => $entity->getNivelHabilidad(),
                ':grado' => $entity->getGrado(),
                ':institucion' => $entity->getInstitucion(),
                ':tiempo' => $entity->getTiempoDisponibleSemanal(),
                ':habilidades' => json_encode($entity->getHabilidades(), JSON_UNESCAPED_UNICODE)
            ]);

            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            // log
            return false;
        }
    }

    public function delete(int $id): bool
    {
        try {
            $sql = "DELETE FROM estudiantes WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':id' => $id]);
            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            // log
            return false;
        }
    }

    private function hydrate(array $row): Estudiante
    {
        return new Estudiante(
            isset($row['id']) ? (int)$row['id'] : null,
            $row['nombre'] ?? '',
            $row['email'] ?? '',
            $row['nivel_habilidad'] ?? null,
            isset($row['habilidades']) ? (array) json_decode($row['habilidades'], true) : [],
            $row['grado'] ?? null,
            $row['institucion'] ?? null,
            isset($row['tiempo_disponible_semanal']) ? (int)$row['tiempo_disponible_semanal'] : 0
        );
    }
}
