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
                'Red'    => '250',
                'Pink'   => '60',
                'Purple' => '15',
                'Blue'   => '2',
                default  => '1'
            });

            $variant->setStock(20);

            $variant->setDropRate(match($skin->getRarity()) {
                'Red'    => 0.05,
                'Pink'   => 0.15,
                'Purple' => 0.35,
                'Blue'   => 0.45,
                default  => 0.10
            });


            $variant->setIsOwned(false);
            $manager->persist($variant);
        }

        $manager->flush();
    }
}
