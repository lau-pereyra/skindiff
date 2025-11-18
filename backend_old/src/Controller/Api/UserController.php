<?php
// src/Controller/Api/UserController.php
namespace App\Controller\Api;

use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/users', name: 'api_users_')]
class UserController extends AbstractController
{
    #[Route('/', name: 'list', methods: ['GET'])]
    public function list(UserRepository $userRepository): JsonResponse
    {
        $users = $userRepository->findAll();

        $data = array_map(fn($user) => [
            'id' => $user->getId(),
            'username' => $user->getUsername(),
            'email' => $user->getEmail(),
            'balance' => $user->getBalance(),
            'skins' => array_map(fn($skin) => [
                'id' => $skin->getId(),
                'name' => $skin->getSkin()->getName(),
                'variant' => $skin->getVariantName(),
                'image' => $skin->getSkin()->getImage() ?? null,
            ], $user->getSkinVariants()->toArray()),
            'lootBoxes' => array_map(fn($box) => [
                'id' => $box->getId(),
                'name' => $box->getName(),
                'rarity' => $box->getRarity(),
            ], $user->getLootBoxes()->toArray() ?? [])
        ], $users);

        return $this->json($data);
    }
}
