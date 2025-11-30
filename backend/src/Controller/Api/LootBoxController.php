<?php

namespace App\Controller\Api;

use App\Repository\LootBoxRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/lootbox')]
class LootBoxController extends AbstractController
{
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
            ];
        }

        return $this->json([
            'id' => $lootBox->getId(),
            'name' => $lootBox->getName(),
            'price' => $lootBox->getPrice(),
            'creator' => $lootBox->getCreator()->getUsername(),
            'skins' => $skinsData,
        ]);
    }
}
