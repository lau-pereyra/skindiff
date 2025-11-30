<?php

namespace App\DataFixtures;

use App\Entity\Skin;
use App\Entity\SkinVariant;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class SkinVariantFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $skins = $manager->getRepository(Skin::class)->findAll();

        foreach ($skins as $skin) {
            $variant = new SkinVariant();
            $variant->setSkin($skin);
            $variant->setQuality($skin->getRarity());
            $variant->setPrice(match($skin->getRarity()) {
                'Red' => '10.00',
                'Pink' => '5.00',
                'Purple' => '2.50',
                'Blue' => '1.00',
                default => '0.50'
            });
            $variant->setStock(10);
            $variant->setDropRate(match($skin->getRarity()) {
                'Red' => '0.0100',
                'Pink' => '0.0500',
                'Purple' => '0.1500',
                'Blue' => '0.5000',
                default => '0.1000'
            });
            $variant->setIsOwned(false);
            $manager->persist($variant);
        }

        $manager->flush();
    }
}
