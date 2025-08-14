<?php declare(strict_types=1);

namespace App\Controllers;

use App\Entities\Estudiante;
use App\Repositories\EstudianteRepository;

class EstudianteController
{
    private EstudianteRepository $repo;

    public function __construct()
    {
        $this->repo = new EstudianteRepository();
    }

    public function handle(): void
    {
        header('Content-Type: application/json');
        $method = $_SERVER['REQUEST_METHOD'];
        $payload = json_decode(file_get_contents('php://input'), true);

        if ($method === 'GET') {
            if (isset($_GET['id'])) {
                $entity = $this->repo->findById((int) $_GET['id']);
                echo json_encode($entity ? $this->toArray($entity) : null);
                return;
            }
            $list = array_map([$this, 'toArray'], $this->repo->findAll());
            echo json_encode($list);
            return;
        }

        if ($method === 'POST') {
            $entity = new Estudiante(
                null,
                $payload['nombre'] ?? '',
                $payload['email'] ?? '',
                $payload['nivelHabilidad'] ?? '',
                $payload['habilidades'] ?? [],
                $payload['grado'] ?? '',
                $payload['institucion'] ?? '',
                $payload['tiempoDisponibleSemanal'] ?? 0
            );
            echo json_encode(['success' => $this->repo->create($entity)]);
            return;
        }

        if ($method === 'PUT') {
            $id = (int)($payload['id'] ?? 0);
            $existing = $this->repo->findById($id);
            if (!$existing) {
                http_response_code(404);
                echo json_encode(['error' => 'Estudiante not found']);
                return;
            }
            foreach (['nombre','email','nivelHabilidad','grado','institucion','tiempoDisponibleSemanal'] as $prop) {
                if(isset($payload[$prop])) $existing->{'set'.ucfirst($prop)}($payload[$prop]);
            }
            if(isset($payload['habilidades'])) $existing->setHabilidades($payload['habilidades']);
            echo json_encode(['success' => $this->repo->update($existing)]);
            return;
        }

        if ($method === 'DELETE') {
            echo json_encode(['success' => $this->repo->delete((int)($payload['id'] ?? 0))]);
            return;
        }

        http_response_code(405);
        echo json_encode(['error'=>'Method Not Allowed']);
    }

    public function toArray(Estudiante $e): array
    {
        return [
            'id' => $e->getId(),
            'nombre' => $e->getNombre(),
            'email' => $e->getEmail(),
            'nivelHabilidad' => $e->getNivelHabilidad(),
            'habilidades' => $e->getHabilidades(),
            'grado' => $e->getGrado(),
            'institucion' => $e->getInstitucion(),
            'tiempoDisponibleSemanal' => $e->getTiempoDisponibleSemanal(),
        ];
    }
}
