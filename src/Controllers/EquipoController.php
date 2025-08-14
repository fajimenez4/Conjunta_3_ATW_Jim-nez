<?php declare(strict_types=1);

namespace App\Controllers;

use App\Entities\Equipo;
use App\Repositories\EquipoRepository;

class EquipoController
{
    private EquipoRepository $repo;

    public function __construct()
    {
        $this->repo = new EquipoRepository();
    }

    public function handle(): void
    {
        header('Content-Type: application/json');
        $method = $_SERVER['REQUEST_METHOD'];
        $payload = json_decode(file_get_contents('php://input'), true);

        if ($method === 'GET') {
            if(isset($_GET['id'])){
                $entity = $this->repo->findById((int)$_GET['id']);
                echo json_encode($entity ? $this->toArray($entity) : null);
                return;
            }
            echo json_encode(array_map([$this,'toArray'],$this->repo->findAll()));
            return;
        }

        if ($method==='POST') {
            $entity = new Equipo(
                null,
                $payload['nombre'] ?? '',
                $payload['hackathonId'] ?? '',
                $payload['participanteIds'] ?? [],
                $payload['retoIds'] ?? []
            );
            echo json_encode(['success'=>$this->repo->create($entity)]);
            return;
        }

        if ($method==='PUT') {
            $id = (int)($payload['id']??0);
            $existing = $this->repo->findById($id);
            if(!$existing){
                http_response_code(404);
                echo json_encode(['error'=>'Equipo not found']);
                return;
            }
            if(isset($payload['nombre'])) $existing->setNombre($payload['nombre']);
            if(isset($payload['hackathonId'])) $existing->setHackathonId($payload['hackathonId']);
            if(isset($payload['participanteIds'])) $existing->setParticipanteIds($payload['participanteIds']);
            if(isset($payload['retoIds'])) $existing->setRetoIds($payload['retoIds']);
            echo json_encode(['success'=>$this->repo->update($existing)]);
            return;
        }

        if ($method==='DELETE'){
            echo json_encode(['success'=>$this->repo->delete((int)($payload['id']??0))]);
            return;
        }

        http_response_code(405);
        echo json_encode(['error'=>'Method Not Allowed']);
    }

    public function toArray(Equipo $e): array
    {
        return [
            'id'=>$e->getId(),
            'nombre'=>$e->getNombre(),
            'hackathonId'=>$e->getHackathonId(),
            'participanteIds'=>$e->getParticipanteIds(),
            'retoIds'=>$e->getRetoIds()
        ];
    }
}
