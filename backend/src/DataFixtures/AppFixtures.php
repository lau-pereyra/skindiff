<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    private UserPasswordHasherInterface $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public function load(ObjectManager $manager): void
    {
        $userFixtures = new UserFixtures($this->passwordHasher);
        $userFixtures->load($manager);

        $skinFixtures = new SkinFixtures();
        $skinFixtures->load($manager);

        $skinVariantFixtures = new SkinVariantFixtures();
        $skinVariantFixtures->load($manager);

        $lootBoxFixtures = new LootBoxFixtures();
        $lootBoxFixtures->load($manager);
    }
}
