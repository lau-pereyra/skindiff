<?php

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFixtures extends Fixture
{
    private UserPasswordHasherInterface $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public function load(ObjectManager $manager): void
    {
        $user = new User();
        $user->setEmail("user@user.com");
        $user->setUsername("user");
        $user->setRoles(["ROLE_USER"]);
        $user->setBalance("100.00");
        $hashedPassword = $this->passwordHasher->hashPassword($user, "password");
        $user->setPassword($hashedPassword);
        $manager->persist($user);

        $user2 = new User();
        $user2->setEmail("admin@admin.com");
        $user2->setUsername("admin");
        $user2->setRoles(["ROLE_ADMIN"]);
        $user2->setBalance("500.00");
        $hashedPassword2 = $this->passwordHasher->hashPassword($user2, "password");
        $user2->setPassword($hashedPassword2);
        $manager->persist($user2);
        $manager->flush();
    }
}
