<?php declare(strict_types=1);

namespace App\Controllers;

use App\Entities\MentorTecnico;
use App\Repositories\MentorTecnicoRepository;

class MentorTecnicoController
{
    private MentorTecnicoRepository $repo;

    public function __construct()
    {
        $this->repo = new MentorTecnicoRepository();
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
            echo json_encode(array_map([$this, 'toArray'], $this->repo->findAll()));
            return;
        }

        if ($method === 'POST') {
            $entity = new MentorTecnico(
                null,
                $payload['nombre'] ?? '',
                $payload['email'] ?? '',
                $payload['nivelHabilidad'] ?? '',
                $payload['habilidades'] ?? [],
                $payload['especialidad'] ?? '',
                $payload['experiencia'] ?? 0,
                $payload['disponibilidadHoraria'] ?? ''
            );
            echo json_encode(['success'=>$this->repo->create($entity)]);
            return;
        }

        if ($method === 'PUT') {
            $id = (int)($payload['id'] ?? 0);
            $existing = $this->repo->findById($id);
            if(!$existing){
                http_response_code(404);
                echo json_encode(['error'=>'MentorTecnico not found']);
                return;
            }
            foreach(['nombre','email','nivelHabilidad','especialidad','experiencia','disponibilidadHoraria'] as $prop){
                if(isset($payload[$prop])) $existing->{'set'.ucfirst($prop)}($payload[$prop]);
            }
            if(isset($payload['habilidades'])) $existing->setHabilidades($payload['habilidades']);
            echo json_encode(['success'=>$this->repo->update($existing)]);
            return;
        }

        if($method==='DELETE'){
            echo json_encode(['success'=>$this->repo->delete((int)($payload['id']??0))]);
            return;
        }

        http_response_code(405);
        echo json_encode(['error'=>'Method Not Allowed']);
    }

    public function toArray(MentorTecnico $m): array
    {
        return [
            'id'=>$m->getId(),
            'nombre'=>$m->getNombre(),
            'email'=>$m->getEmail(),
            'nivelHabilidad'=>$m->getNivelHabilidad(),
            'habilidades'=>$m->getHabilidades(),
            'especialidad'=>$m->getEspecialidad(),
            'experiencia'=>$m->getExperiencia(),
            'disponibilidadHoraria'=>$m->getDisponibilidadHoraria()
        ];
    }
}
