<?php

namespace App\DataFixtures;

use App\Entity\LootBox;
use App\Entity\User;
use App\Entity\SkinVariant;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;

class LootBoxFixtures extends Fixture implements DependentFixtureInterface
{

    public function getDependencies(): array
    {
        return [
            UserFixtures::class,          // primero usuarios
            SkinVariantFixtures::class,   // luego skin variants
        ];
    }
    public function load(ObjectManager $manager): void
    {
        $user = $manager->getRepository(User::class)->findOneBy([]);
        if (!$user) {
            throw new \Exception("No hay usuarios en la base de datos");
        }

        // Obtener todas las SkinVariant
        $variants = $manager->getRepository(SkinVariant::class)->findAll();

        $variantsByRarity = [
            'Red'    => [],
            'Pink'   => [],
            'Purple' => [],
            'Blue'   => [],
        ];

        foreach ($variants as $variant) {
            $rarity = $variant->getSkin()->getRarity(); // tomamos la rareza de la skin padre
            if (isset($variantsByRarity[$rarity])) {
                $variantsByRarity[$rarity][] = $variant;
            }
        }

        $lootBox = new LootBox();
        $lootBox->setName("Caja Legendaria");
        $lootBox->setPrice("5.00");
        $lootBox->setCreator($user);

        // Función para agregar N SkinVariant aleatorias
        $addVariants = function($rarity, $count) use ($variantsByRarity, $lootBox) {
            $available = $variantsByRarity[$rarity];
            shuffle($available);
            for ($i = 0; $i < $count && isset($available[$i]); $i++) {
                $lootBox->addSkin($available[$i]);
            }
        };

        $addVariants('Red', 3);
        $addVariants('Pink', 5);
        $addVariants('Purple', 7);
        $addVariants('Blue', 10);

        $manager->persist($lootBox);
        $manager->flush();
    }
}
