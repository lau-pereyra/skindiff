<?php
namespace App\Controller\Api;

use App\Repository\SkinRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/skins')]
class SkinController extends AbstractController
{
    #[Route('/', name: 'api_skins_index', methods: ['GET'])]
    public function index(SkinRepository $skinRepository): JsonResponse
    {
        $skins = $skinRepository->findAll();

        $data = [];
        foreach ($skins as $skin) {
            $data[] = [
                'id' => $skin->getId(),
                'name' => $skin->getName(),
                'weapon' => $skin->getWeapon(),
                'category' => strtolower($skin->getRarity()),
                'src' => $skin->getImage(),
            ];
        }

        return $this->json($data);
    }
}
