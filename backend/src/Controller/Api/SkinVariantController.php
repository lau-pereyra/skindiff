<?php

namespace App\Controller\Api;

use App\Repository\SkinVariantRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/skin-variants')]
class SkinVariantController extends AbstractController
{
    #[Route('/owned', name: 'api_skin_variants_owned', methods: ['GET'])]
    public function owned(SkinVariantRepository $skinVariantRepository): JsonResponse
    {
        $variants = $skinVariantRepository->findOwned();

        $data = [];
        foreach ($variants as $variant) {
            $owner = $variant->getOwner();
            $data[] = [
                'user' => $owner->getUsername(),
                'skin' => $variant->getSkin()->getName(),
                'skinImage' => $variant->getSkin()->getImage(),
                'rarity' => strtolower($variant->getSkin()->getRarity()),
                'price' => '$' . $variant->getPrice(),
            ];
        }

        return $this->json($data);
    }
}
