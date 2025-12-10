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
            UserFixtures::class,
            SkinVariantFixtures::class,
        ];
    }

    public function load(ObjectManager $manager): void
    {
        $user = $manager->getRepository(User::class)->findOneBy([]);
        if (!$user) {
            throw new \Exception("No hay usuarios en la base de datos");
        }

        $variants = $manager->getRepository(SkinVariant::class)->findAll();

        $variantsByRarity = [
            'Red'    => [],
            'Pink'   => [],
            'Purple' => [],
            'Blue'   => [],
        ];

        foreach ($variants as $variant) {
            $rarity = $variant->getSkin()->getRarity();
            if (isset($variantsByRarity[$rarity])) {
                $variantsByRarity[$rarity][] = $variant;
            }
        }

        $addVariants = function(LootBox $lootBox, $rarity, $count) use ($variantsByRarity) {
            $available = $variantsByRarity[$rarity];
            shuffle($available);
            for ($i = 0; $i < $count && isset($available[$i]); $i++) {
                $lootBox->addSkin($available[$i]);
            }
        };

        $allLootBoxes = [
            ['name' => 'Chroma Case', 'image' => 'https://steamcommunity-a.akamaihd.net/economy/image/i0CoZ81Ui0m-9KwlBY1L_18myuGuq1wfhWSaZgMttyVfPaERSR0Wqmu7LAocGJKz2lu_XsnXwtmkJjSU91dh8bj35VTqVBP4io_fq2wP7qr6bqI5cvHDCzfBlbcv57JqF3zrxRkj4W6Dwo34dy6QPQAoC5ZyW6dU5cxvklfG/256fx256f', 'price' => 8.70, 'skins' => ['Red'=>2,'Pink'=>3,'Purple'=>4,'Blue'=>6], 'free'=>false],
            ['name' => 'Chroma 2 Case', 'image' => 'https://steamcommunity-a.akamaihd.net/economy/image/i0CoZ81Ui0m-9KwlBY1L_18myuGuq1wfhWSaZgMttyVfPaERSR0Wqmu7LAocGJKz2lu_XsnXwtmkJjSU91dh8bj35VTqVBP4io_fqmwOuKD2PqI6caDBWDeUkO8uteM9SnDglklw6miEn9j6IHKfblNxA5pxW6dU5UH4LtBe/256fx256f', 'price' => 8.10, 'skins' => ['Red'=>2,'Pink'=>3,'Purple'=>4,'Blue'=>6], 'free'=>false],
            ['name' => 'Chroma 3 Case', 'image' => 'https://steamcommunity-a.akamaihd.net/economy/image/i0CoZ81Ui0m-9KwlBY1L_18myuGuq1wfhWSaZgMttyVfPaERSR0Wqmu7LAocGJKz2lu_XsnXwtmkJjSU91dh8bj35VTqVBP4io_frHAVuKf7PaJucPLHW2TExb9z4OdvHirixEomtW7cyduvci2VZ1AiCsR2Q_lK7EdW_VBhrw/256fx256f', 'price' => 9.50, 'skins' => ['Red'=>2,'Pink'=>3,'Purple'=>4,'Blue'=>6], 'free'=>false],
            ['name' => 'Gamma Case', 'image' => 'https://steamcommunity-a.akamaihd.net/economy/image/i0CoZ81Ui0m-9KwlBY1L_18myuGuq1wfhWSaZgMttyVfPaERSR0Wqmu7LAocGJKz2lu_XsnXwtmkJjSU91dh8bj35VTqVBP4io_frHEVtvP5bPZrd6XECmOSxe0v4bRoTnnjwBkitWrRm4yoeX3GagMnCZZ2FPlK7EcEv22BnQ/256fx256f', 'price' => 6.00, 'skins' => ['Red'=>2,'Pink'=>3,'Purple'=>4,'Blue'=>6], 'free'=>false],
            ['name' => 'Gamma 2 Case', 'image' => 'https://steamcommunity-a.akamaihd.net/economy/image/i0CoZ81Ui0m-9KwlBY1L_18myuGuq1wfhWSaZgMttyVfPaERSR0Wqmu7LAocGJKz2lu_XsnXwtmkJjSU91dh8bjz61TqQCKj0JfipHMN7aX2bfM9eaPDXT7Glbx1s7Y8HHHnw0sltWXSmYmqcH-UaAU-Sswn_16VNj0/256fx256f', 'price' => 7.00, 'skins' => ['Red'=>2,'Pink'=>3,'Purple'=>4,'Blue'=>6], 'free'=>false],
            ['name' => 'Falchion Case', 'image' => 'https://steamcommunity-a.akamaihd.net/economy/image/i0CoZ81Ui0m-9KwlBY1L_18myuGuq1wfhWSaZgMttyVfPaERSR0Wqmu7LAocGJKz2lu_XsnXwtmkJjSU91dh8bj35VTqVBP4io_fpWwI7Pb-P6Y5dvPEDGSSlrsh57U8HHHiwx5yt2-Dwo7_JSnCOw8oCJF0W6dU5dgrLNA1/256fx256f', 'price' => 9.80, 'skins' => ['Red'=>2,'Pink'=>3,'Purple'=>4,'Blue'=>6], 'free'=>false],
            ['name' => 'Revolution Case', 'image' => 'https://steamcommunity-a.akamaihd.net/economy/image/i0CoZ81Ui0m-9KwlBY1L_18myuGuq1wfhWSaZgMttyVfPaERSR0Wqmu7LAocGJKz2lu_XsnXwtmkJjSU91dh8bj35VTqVBP4io_frnAVvfb6aqduc_TFVjTCxbx05OU4S3jilE9w4DzRnImtIy2Sa1JzDJEhRPlK7EcO4U8gfA/256fx256f', 'price' => 8.50, 'skins' => ['Red'=>2,'Pink'=>3,'Purple'=>4,'Blue'=>6], 'free'=>false],
            ['name' => 'Fracture Case', 'image' => 'https://steamcommunity-a.akamaihd.net/economy/image/i0CoZ81Ui0m-9KwlBY1L_18myuGuq1wfhWSaZgMttyVfPaERSR0Wqmu7LAocGJKz2lu_XsnXwtmkJjSU91dh8bj35VTqVBP4io_fr3QV7aD7OP01IfbGDzPCmbsm4LU5GnvkzUsi4WvUmIqtci_CPQNyApsjE_lK7EfrhW545A/256fx256f', 'price' => 8.00, 'skins' => ['Red'=>2,'Pink'=>3,'Purple'=>4,'Blue'=>6], 'free'=>false],
            ['name' => 'Shadow Case', 'image' => 'https://steamcommunity-a.akamaihd.net/economy/image/i0CoZ81Ui0m-9KwlBY1L_18myuGuq1wfhWSaZgMttyVfPaERSR0Wqmu7LAocGJKz2lu_XsnXwtmkJjSU91dh8bj35VTqVBP4io_fpGxet6H-O_Q6dfXCDzfJl7ci6bZoG3zjx0xz4ziEztj8IiiRa1QkWZdwW6dU5RegDbP-/256fx256f', 'price' => 8.75, 'skins' => ['Red'=>2,'Pink'=>3,'Purple'=>4,'Blue'=>6], 'free'=>false],
            ['name' => 'Huntsman Case', 'image' => 'https://steamcommunity-a.akamaihd.net/economy/image/i0CoZ81Ui0m-9KwlBY1L_18myuGuq1wfhWSaZgMttyVfPaERSR0Wqmu7LAocGJKz2lu_XsnXwtmkJjSU91dh8bj35VTqVBP4io_frmxY6qr9OqU0cvbKCGTDk7dys7k-S36yzU114GrRmNaoeSmXaVV0WJp0W6dU5Q_KKWwm/256fx256f', 'price' => 9.00, 'skins' => ['Red'=>2,'Pink'=>3,'Purple'=>4,'Blue'=>6], 'free'=>false],
            ['name' => 'Phoenix Case', 'image' => 'https://steamcommunity-a.akamaihd.net/economy/image/i0CoZ81Ui0m-9KwlBY1L_18myuGuq1wfhWSaZgMttyVfPaERSR0Wqmu7LAocGJKz2lu_XsnXwtmkJjSU91dh8bj35VTqVBP4io_fr2wPtqP5PKVvJPSQDWSSl7sn6eMxHC3hwhl3sDuDztivJHrEagJzWZd3W6dU5fXcT7oM/256fx256f', 'price' => 5.00, 'skins' => ['Red'=>2,'Pink'=>3,'Purple'=>4,'Blue'=>6], 'free'=>false],
            ['name' => 'Spectrum Case', 'image' => 'https://steamcommunity-a.akamaihd.net/economy/image/i0CoZ81Ui0m-9KwlBY1L_18myuGuq1wfhWSaZgMttyVfPaERSR0Wqmu7LAocGJKz2lu_XsnXwtmkJjSU91dh8bj35VTqVBP4io_frHQV7qCra_JscqPGCzLCl78ktuAxHSzmzUh_sjvWzdqoI33CaQF2DscjR_lK7EeF3oM7TA/256fx256f', 'price' => 7.50, 'skins' => ['Red'=>2,'Pink'=>3,'Purple'=>4,'Blue'=>6], 'free'=>false],
            ['name' => 'Hydra Case', 'image' => 'https://steamcommunity-a.akamaihd.net/economy/image/i0CoZ81Ui0m-9KwlBY1L_18myuGuq1wfhWSaZgMttyVfPaERSR0Wqmu7LAocGJKz2lu_XsnXwtmkJjSU91dh8bj35VTqVBP4io_frHUVt_b6PfY1JfOSXDXJxbgjtLFqHnDqx0Qmtm_Vzdf4ICmUZlJ2C5F2TPlK7EdjN0FcPg/256fx256f', 'price' => 8.00, 'skins' => ['Red'=>2,'Pink'=>3,'Purple'=>4,'Blue'=>6], 'free'=>false],
            ['name' => 'Spider Case', 'image' => 'https://steamcommunity-a.akamaihd.net/economy/image/i0CoZ81Ui0m-9KwlBY1L_18myuGuq1wfhWSaZgMttyVfPaERSR0Wqmu7LAocGJKz2lu_XsnXwtmkJjSU91dh8bj35VTqVBP4io_fr3EVvKD6MKU_cKPKXWHFxLkls7FsSnDqwUl_sWTczoqheHifbwMmD5F1RvlK7Ec_KL6Q_A/256fx256f', 'price' => 7.00, 'skins' => ['Red'=>2,'Pink'=>3,'Purple'=>4,'Blue'=>6], 'free'=>false],
            ['name' => 'Clutch Case', 'image' => 'https://steamcommunity-a.akamaihd.net/economy/image/i0CoZ81Ui0m-9KwlBY1L_18myuGuq1wfhWSaZgMttyVfPaERSR0Wqmu7LAocGJKz2lu_XsnXwtmkJjSU91dh8bj35VTqVBP4io_frHsVtqr8a_dsdKTAWDWVxLgjsrAwHSvgwEQk4m-ByYuqIC2eO1VyD5QiR_lK7EcxQQPYQA/256fx256f', 'price' => 8.50, 'skins' => ['Red'=>2,'Pink'=>3,'Purple'=>4,'Blue'=>6], 'free'=>false],

            ['name'=>'⭐','image'=>'','price'=>0.0,'skins'=>['Blue'=>12,'Purple'=>1,'Pink'=>1],'free'=>true],
            ['name'=>'⭐⭐','image'=>'','price'=>0.0,'skins'=>['Blue'=>10,'Purple'=>3,'Pink'=>2],'free'=>true],
            ['name'=>'⭐⭐⭐','image'=>'','price'=>0.0,'skins'=>['Blue'=>8,'Purple'=>3,'Pink'=>3,'Red'=>1],'free'=>true],
        ];

        foreach ($allLootBoxes as $boxData) {
            $existing = $manager->getRepository(LootBox::class)->findOneBy(['name' => $boxData['name']]);
            if ($existing) {
                continue;
            }

            $lootBox = new LootBox();
            $lootBox->setName($boxData['name']);
            $lootBox->setPrice($boxData['price']);
            $lootBox->setCreator($user);
            $lootBox->setImage($boxData['image']);
            if($boxData['free']) $lootBox->setIsFree(true);

            foreach ($boxData['skins'] as $rarity => $count) {
                $addVariants($lootBox, $rarity, $count);
            }

            $manager->persist($lootBox);
        }

        $manager->flush();
    }
}
