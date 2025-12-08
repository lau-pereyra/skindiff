<?php

namespace App\Controller\Api;

use App\Entity\LootBox;
use App\Entity\SkinVariant;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\LootBoxRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/lootbox')]
class LootBoxController extends AbstractController
{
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

    #[Route('/create', name: 'api_lootbox_create', methods: ['POST'])]
public function create(Request $request, EntityManagerInterface $em): JsonResponse
{
    $data = json_decode($request->getContent(), true);

    if (!$data || !isset($data['name']) || !isset($data['skins']) || !isset($data['userId'])) {
        return $this->json(['error' => 'Datos incompletos'], 400);
    }

    // Usamos el userId que envía el frontend
    $user = $em->getRepository(User::class)->find($data['userId']);
    if (!$user) {
        return $this->json(['error' => 'Usuario no encontrado'], 404);
    }

    $lootBoxPrice = 12.0;

    // if ($user->getBalance() < $lootBoxPrice) {
    //     return $this->json(['error' => 'Saldo insuficiente'], 400);
    // }

    $lootBox = new LootBox();
    $lootBox->setName($data['name']);
    $lootBox->setCreator($user);
    $lootBox->setPrice($lootBoxPrice);
    $lootBox->setImage('https://steamcommunity-a.akamaihd.net/economy/image/i0CoZ81Ui0m-9KwlBY1L_18myuGuq1wfhWSaZgMttyVfPaERSR0Wqmu7LAocGJKz2lu_XsnXwtmkJjSU91dh8bj35VTqVBP4io_fq2wP7qr6bqI5cvHDCzfBlbcv57JqF3zrxRkj4W6Dwo34dy6QPQAoC5ZyW6dU5cxvklfG/256fx256f');

    $skinVariantRepo = $em->getRepository(SkinVariant::class);

    foreach ($data['skins'] as $skin) {
        $variants = $skinVariantRepo->createQueryBuilder('v')
            ->join('v.skin', 's')
            ->where('s.id = :skinId')
            ->setParameter('skinId', $skin['id'])
            ->getQuery()
            ->getResult();

        if (!empty($variants)) {
            shuffle($variants);
            $lootBox->addSkin($variants[0]);
        }
    }

    // Descontamos el dinero del usuario correcto
    // $user->setBalance($user->getBalance() - $lootBoxPrice);

    $em->persist($lootBox);
    $em->persist($user);
    $em->flush();

    return $this->json(['message' => 'Caja creada correctamente', 'id' => $lootBox->getId()]);
}


}