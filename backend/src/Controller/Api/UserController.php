<?php
namespace App\Controller\Api;

use App\Entity\SkinVariant;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/user')]
class UserController extends AbstractController
{
    private Security $security;
    private EntityManagerInterface $em;

    public function __construct(Security $security, EntityManagerInterface $em)
    {
        $this->security = $security;
        $this->em = $em;
    }

    #[Route('/{id}', name: 'api_user_get', methods: ['GET'])]
    public function getUserData(User $user): JsonResponse
    {
        $skins = $user->getSkinVariants()->map(fn($skinVariant) => [
            'id' => $skinVariant->getId(),
            'name' => $skinVariant->getSkin()->getName(),
            'weapon' => $skinVariant->getSkin()->getWeapon(),
            'quality' => $skinVariant->getQuality(),
            'image' => $skinVariant->getSkin()->getImage(),
        ])->toArray();

        return $this->json([
            'id' => $user->getId(),
            'username' => $user->getUsername(),
            'email' => $user->getEmail(),
            'balance' => (float)$user->getBalance(),
            'skins' => $skins,
        ]);
    }


    #[Route('/remove-balance', name: 'api_user_remove_balance', methods: ['POST'])]
    public function removeBalance(Request $request): JsonResponse{
        $user = $this->getUser();

        if (!$user) {
            return $this->json(['error' => 'No autenticado'], 401);
        }

        $data = json_decode($request->getContent(), true);
        $amount = (float)($data['amount'] ?? 0);

        if ($amount < 0) {
            return $this->json(['error' => 'Cantidad inválida'], 400);
        }

        $balance = (float)$user->getBalance();
        if ($balance < $amount) {
            return $this->json(['error' => 'Saldo insuficiente'], 403);
        }

        $user->setBalance($balance - $amount);
        $this->em->persist($user);
        $this->em->flush();

        return $this->json([
            'success' => true,
            'newBalance' => (float)$user->getBalance(),
        ]);
    }

    #[Route('/add-skin', name: 'api_user_add_skin', methods: ['POST'])]
    public function addSkin(Request $request): JsonResponse
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->json(['error' => 'No autenticado'], 401);
        }

        $data = json_decode($request->getContent(), true);
        $skinId = $data['skinVariantId'] ?? null;

        if (!$skinId) return $this->json(['error' => 'Datos inválidos'], 400);

        $skinVariant = $this->em->getRepository(SkinVariant::class)->find($skinId);
        if (!$skinVariant) return $this->json(['error' => 'Skin no encontrada'], 404);

        $skinVariant->setOwner($user);
        $skinVariant->setIsOwned(true);

        $this->em->persist($skinVariant);
        $this->em->flush();

        return $this->json([
            'success' => true,
            'skin' => [
                'id' => $skinVariant->getId(),
                'name' => $skinVariant->getSkin()->getName(),
                'weapon' => $skinVariant->getSkin()->getWeapon(),
                'quality' => $skinVariant->getQuality(),
                'image' => $skinVariant->getSkin()->getImage(),
            ]
        ]);
    }

}