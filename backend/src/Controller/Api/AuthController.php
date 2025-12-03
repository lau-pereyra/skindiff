<?php
// src/Controller/Api/AuthController.php
namespace App\Controller\Api;

use App\Entity\User;
use App\Entity\RefreshToken;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Lexik\Bundle\JWTAuthenticationBundle\Services\JWTTokenManagerInterface;

class AuthController extends AbstractController
{
    #[Route('/register', name: 'api_register', methods: ['POST'])]
    public function register(
        Request $request,
        EntityManagerInterface $em,
        UserPasswordHasherInterface $hasher,
        JWTTokenManagerInterface $jwtManager
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);

        if (empty($data['name']) || empty($data['email']) || empty($data['password'])) {
            return $this->json(['message' => 'Faltan campos obligatorios'], 400);
        }

        $existing = $em->getRepository(User::class)->findOneBy(['email' => $data['email']]);
        if ($existing) return $this->json(['message' => 'Email ya registrado'], 409);

        $user = new User();
        $user->setEmail($data['email']);
        $user->setUsername($data['name']);
        $user->setRoles(['ROLE_USER']);
        $user->setBalance(100);
        $user->setPassword($hasher->hashPassword($user, $data['password']));

        $em->persist($user);
        $em->flush();

        $jwt = $jwtManager->create($user);

        $refreshToken = new RefreshToken();
        $refreshToken->setUsername($user->getUsername());
        $refreshToken->setRefreshToken(base64_encode(random_bytes(64)));
        $refreshToken->setValid((new \DateTime())->modify('+30 days'));

        $em->persist($refreshToken);
        $em->flush();

        return $this->json([
            'access_token' => $jwt,
            'refresh_token' => $refreshToken->getRefreshToken(),
            'user' => [
                'id' => $user->getId(),
                'email' => $user->getEmail(),
                'username' => $user->getUsername(),
                'balance' => $user->getBalance(),
                'roles' => $user->getRoles(),
            ]
        ], 201);
    }

    #[Route('/login', name: 'api_login', methods: ['POST'])]
    public function login(
        Request $request,
        EntityManagerInterface $em,
        UserPasswordHasherInterface $hasher,
        JWTTokenManagerInterface $jwtManager
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);

        if (empty($data['email']) || empty($data['password'])) {
            return $this->json(['message' => 'Email y contraseña obligatorios'], 400);
        }

        $user = $em->getRepository(User::class)->findOneBy(['email' => $data['email']]);
        if (!$user) return $this->json(['message' => 'Usuario no encontrado'], 404);

        if (!$hasher->isPasswordValid($user, $data['password'])) {
            return $this->json(['message' => 'Contraseña incorrecta'], 401);
        }

        $jwt = $jwtManager->create($user);

        $refreshToken = new RefreshToken();
        $refreshToken->setUsername($user->getUsername());
        $refreshToken->setRefreshToken(base64_encode(random_bytes(64)));
        $refreshToken->setValid((new \DateTime())->modify('+30 days'));

        $em->persist($refreshToken);
        $em->flush();

        return $this->json([
            'access_token' => $jwt,
            'refresh_token' => $refreshToken->getRefreshToken(),
            'user' => [
                'id' => $user->getId(),
                'email' => $user->getEmail(),
                'username' => $user->getUsername(),
                'balance' => $user->getBalance(),
                'roles' => $user->getRoles(),
            ]
        ]);
    }

    #[Route('/token/refresh', name: 'api_token_refresh', methods: ['POST'])]
    public function refreshToken(
        Request $request,
        EntityManagerInterface $em,
        JWTTokenManagerInterface $jwtManager
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);
        if (empty($data['refresh_token'])) {
            return $this->json(['message' => 'refresh_token requerido'], 400);
        }

        $refreshToken = $em->getRepository(RefreshToken::class)->findOneBy([
            'refreshToken' => $data['refresh_token']
        ]);

        if (!$refreshToken || $refreshToken->getValid() < new \DateTime()) {
            return $this->json(['message' => 'Refresh token inválido o expirado'], 401);
        }

        $user = $em->getRepository(User::class)->findOneBy(['username' => $refreshToken->getUsername()]);
        $jwt = $jwtManager->create($user);

        return $this->json([
            'access_token' => $jwt,
        ]);
    }
}
