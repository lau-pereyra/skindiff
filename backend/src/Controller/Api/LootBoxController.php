<?php

namespace App\Controller\Api;

use App\Repository\LootBoxRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/lootbox')]
class LootBoxController extends AbstractController
{
    /**
     * Devuelve todas las cajas (LootBoxes) sin sus skins
     */
    #[Route('/', name: 'api_lootbox_index', methods: ['GET'])]
    public function index(LootBoxRepository $lootBoxRepository): JsonResponse
    {
        $lootBoxes = $lootBoxRepository->findAll();

        $data = [];
        foreach ($lootBoxes as $lootBox) {
            $data[] = [
                'id' => $lootBox->getId(),
                'name' => $lootBox->getName(),
                'price' => $lootBox->getPrice(),
                'image' => $lootBox->getImage(),
            ];
        }

        return $this->json($data);
    }

    #[Route('/{id}', name: 'api_lootbox_show', methods: ['GET'])]
    public function show(int $id, LootBoxRepository $lootBoxRepository): JsonResponse
    {
        $lootBox = $lootBoxRepository->find($id);

        if (!$lootBox) {
            return $this->json(['error' => 'LootBox not found'], 404);
        }

        $skinsData = [];
        foreach ($lootBox->getSkins() as $skinVariant) {
            $skinsData[] = [
                'id' => $skinVariant->getId(),
                'name' => $skinVariant->getSkin()->getName(),
                'weapon' => $skinVariant->getSkin()->getWeapon(),
                'quality' => $skinVariant->getQuality(),
                'price' => $skinVariant->getPrice(),
                'image' => $skinVariant->getSkin()->getImage(),
                'dropRate' => (float) $skinVariant->getDropRate(),
            ];
        }

        return $this->json([
            'id' => $lootBox->getId(),
            'name' => $lootBox->getName(),
            'price' => $lootBox->getPrice(),
            'image' => $lootBox->getImage(),
            'creator' => $lootBox->getCreator()->getUsername(),
            'skins' => $skinsData,
        ]);
    }
}
