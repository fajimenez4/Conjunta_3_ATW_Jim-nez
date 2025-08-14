<?php declare(strict_types=1);

namespace App\Controllers;

use App\Entities\RetoExperimental;
use App\Repositories\RetoExperimentalRepository;

class RetoExperimentalController
{
    private RetoExperimentalRepository $repo;

    public function __construct()
    {
        $this->repo = new RetoExperimentalRepository();
    }

    public function handle(): void
    {
        header('Content-Type: application/json');
        $method = $_SERVER['REQUEST_METHOD'];
        $payload = json_decode(file_get_contents('php://input'), true);

        if ($method==='GET') {
            if(isset($_GET['id'])){
                $entity = $this->repo->findById((int)$_GET['id']);
                echo json_encode($entity ? $this->toArray($entity) : null);
                return;
            }
            echo json_encode(array_map([$this,'toArray'],$this->repo->findAll()));
            return;
        }

        if ($method==='POST') {
            $entity = new RetoExperimental(
                null,
                $payload['titulo'] ?? '',
                $payload['descripcion'] ?? '',
                $payload['complejidad'] ?? '',
                $payload['areasConocimiento'] ?? [],
                $payload['enfoquePedagogico'] ?? ''
            );
            echo json_encode(['success'=>$this->repo->create($entity)]);
            return;
        }

        if ($method==='PUT') {
            $id = (int)($payload['id']??0);
            $existing = $this->repo->findById($id);
            if(!$existing){
                http_response_code(404);
                echo json_encode(['error'=>'RetoExperimental not found']);
                return;
            }
            foreach(['titulo','descripcion','complejidad','enfoquePedagogico'] as $prop){
                if(isset($payload[$prop])) $existing->{'set'.ucfirst($prop)}($payload[$prop]);
            }
            if(isset($payload['areasConocimiento'])) $existing->setAreasConocimiento($payload['areasConocimiento']);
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

    public function toArray(RetoExperimental $r): array
    {
        return [
            'id'=>$r->getId(),
            'titulo'=>$r->getTitulo(),
            'descripcion'=>$r->getDescripcion(),
            'complejidad'=>$r->getComplejidad(),
            'areasConocimiento'=>$r->getAreasConocimiento(),
            'enfoquePedagogico'=>$r->getEnfoquePedagogico()
        ];
    }
}

