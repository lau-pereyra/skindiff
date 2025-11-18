<?php

namespace App\DataFixtures;

use App\Entity\Skin;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class SkinFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {

        ## GLOVESS
        $skin1 = new Skin();
        $skin1->setName("Broken Fang | Unhinged");
        $skin1->setWeapon("Gloves");
        $skin1->setImage("uploads/skins/gloves/gloves-broken-fang.png");
        $skin1->setRarity("Red");
        $manager->persist($skin1);

        $skin = new Skin();
        $skin->setName("Moto | Smoke Out");
        $skin->setWeapon("Gloves");
        $skin->setImage("uploads/skins/gloves/gloves-moto-smoke_out.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("Specialist | Fade");
        $skin->setWeapon("Gloves");
        $skin->setImage("uploads/skins/gloves/gloves-specialist-fade.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("Specialist | Mogul");
        $skin->setWeapon("Gloves");
        $skin->setImage("uploads/skins/gloves/gloves-specialist-mogul.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("Sport | Amphibious");
        $skin->setWeapon("Gloves");
        $skin->setImage("uploads/skins/gloves/gloves-sport-amphibious.png");
        $skin->setRarity("Red");
        $manager->persist($skin);


        ## KNIFE
        $skin = new Skin();
        $skin->setName("Bayonet | Autotronic");
        $skin->setWeapon("Knife");
        $skin->setImage("uploads/skins/knife/knife-bayonet-autotronic.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("Bayonet | Gamma Doppler");
        $skin->setWeapon("Knife");
        $skin->setImage("uploads/skins/knife/knife-bayonet-gamma_doppler.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("Butterfly | Lore");
        $skin->setWeapon("Knife");
        $skin->setImage("uploads/skins/knife/knife-butterfly-lore.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("Butterfly | Stained");
        $skin->setWeapon("Knife");
        $skin->setImage("uploads/skins/knife/knife-butterfly-stained.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("Falchion | Gamma Doppler");
        $skin->setWeapon("Knife");
        $skin->setImage("uploads/skins/knife/knife-falchion-gamma_doppler.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("Flip | Gamma Doppler");
        $skin->setWeapon("Knife");
        $skin->setImage("uploads/skins/knife/knife-flip-gamma_doppler.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("Karambit | Lore");
        $skin->setWeapon("Knife");
        $skin->setImage("uploads/skins/knife/knife-karambit-lore.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("Karambit | Tiger Tooth");
        $skin->setWeapon("Knife");
        $skin->setImage("uploads/skins/knife/knife-karambit-tiger_tooth.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("Talon | Fade");
        $skin->setWeapon("Knife");
        $skin->setImage("uploads/skins/knife/knife-talon-fade.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("Talon | Marble Fade");
        $skin->setWeapon("Knife");
        $skin->setImage("uploads/skins/knife/knife-talon-marble_fade.png");
        $skin->setRarity("Red");
        $manager->persist($skin);


        ##MACHINEGUN
        $skin = new Skin();
        $skin->setName("M249 | Emerald Poison Dart");
        $skin->setWeapon("Machinegun");
        $skin->setImage("uploads/skins/machinegun/m249-emerald_poison_dart-purple.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("M249 | Humidor");
        $skin->setWeapon("Machinegun");
        $skin->setImage("uploads/skins/machinegun/m249-humidor-blue.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("M249 | Nebula Crusader");
        $skin->setWeapon("Machinegun");
        $skin->setImage("uploads/skins/machinegun/m249-nebula_crusader-purple.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("M249 | Warbird");
        $skin->setWeapon("Machinegun");
        $skin->setImage("uploads/skins/machinegun/m249-warbird-blue.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("Negev | Anodized Navy");
        $skin->setWeapon("Machinegun");
        $skin->setImage("uploads/skins/machinegun/negev-anodized_navy-blue.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("Negev | Lionfish");
        $skin->setWeapon("Machinegun");
        $skin->setImage("uploads/skins/machinegun/negev-lionfish-purple.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("Negev | Phoenix Stencil");
        $skin->setWeapon("Machinegun");
        $skin->setImage("uploads/skins/machinegun/negev-phoenix_stencil-blue.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("Negev | Power Loader");
        $skin->setWeapon("Machinegun");
        $skin->setImage("uploads/skins/machinegun/negev-power_loader-purple.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);


        ##PISTOL
        $skin = new Skin();
        $skin->setName("CZ75-Auto | Imprint");
        $skin->setWeapon("Pistol");
        $skin->setImage("uploads/skins/pistol/cz75-auto/cz75-auto-imprint-blue.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("CZ75-Auto | Pole Position");
        $skin->setWeapon("Pistol");
        $skin->setImage("uploads/skins/pistol/cz75-auto/cz75-auto-pole-position-purple.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("CZ75-Auto | Victoria");
        $skin->setWeapon("Pistol");
        $skin->setImage("uploads/skins/pistol/cz75-auto/cz75-auto-victoria-red.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("CZ75-Auto | Xiangliu");
        $skin->setWeapon("Pistol");
        $skin->setImage("uploads/skins/pistol/cz75-auto/cz75-auto-xiangliu-pink.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("Desert Eagle | Mecha Industries");
        $skin->setWeapon("Pistol");
        $skin->setImage("uploads/skins/pistol/desert-eagle/desert-eagle-mecha_industries-pink.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("Desert Eagle | Oxide Blade");
        $skin->setWeapon("Pistol");
        $skin->setImage("uploads/skins/pistol/desert-eagle/desert-eagle-oxide_blade-blue.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("Desert Eagle | Printstream");
        $skin->setWeapon("Pistol");
        $skin->setImage("uploads/skins/pistol/desert-eagle/desert-eagle-prinstream-red.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("Desert Eagle | Trigger Discipline");
        $skin->setWeapon("Pistol");
        $skin->setImage("uploads/skins/pistol/desert-eagle/desert-eagle-trigger_discipline-purple.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("Five Seven | Angry Mob");
        $skin->setWeapon("Pistol");
        $skin->setImage("uploads/skins/pistol/five-seven/five-seven-angry_mob-red.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("Five Seven | Boost Protocol");
        $skin->setWeapon("Pistol");
        $skin->setImage("uploads/skins/pistol/five-seven/five-seven-boost_protocol-purple.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("Five Seven | Fairy Tale");
        $skin->setWeapon("Pistol");
        $skin->setImage("uploads/skins/pistol/five-seven/five-seven-fairy_tale-pink.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("Five Seven | Flame Test");
        $skin->setWeapon("Pistol");
        $skin->setImage("uploads/skins/pistol/five-seven/five-seven-flame_test-blue.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("Glock-18 | Block-18");
        $skin->setWeapon("Pistol");
        $skin->setImage("uploads/skins/pistol/glock-18/glock-18-block_18-purple.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("Glock-18 | Gamma Doppler");
        $skin->setWeapon("Pistol");
        $skin->setImage("uploads/skins/pistol/glock-18/glock-18-gamma_doppler-red.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("Glock-18 | Off World");
        $skin->setWeapon("Pistol");
        $skin->setImage("uploads/skins/pistol/glock-18/glock-18-off_world-blue.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("Glock-18 | Water Elemental");
        $skin->setWeapon("Pistol");
        $skin->setImage("uploads/skins/pistol/glock-18/glock-18-water_elemental-pink.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("P250 | Franklin");
        $skin->setWeapon("Pistol");
        $skin->setImage("uploads/skins/pistol/p250/p250-franklin-pink.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("P250 | Re.built");
        $skin->setWeapon("Pistol");
        $skin->setImage("uploads/skins/pistol/p250/p250-re.built-blue.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("P250 | See Ya Later");
        $skin->setWeapon("Pistol");
        $skin->setImage("uploads/skins/pistol/p250/p250-see_ya_later-red.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("P250 | Supernova");
        $skin->setWeapon("Pistol");
        $skin->setImage("uploads/skins/pistol/p250/p250-supernova-purple.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("USP-S | Cyrex");
        $skin->setWeapon("Pistol");
        $skin->setImage("uploads/skins/pistol/usp-s/usp-s-cyrex-purple.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("USP-S | Jawbreaker");
        $skin->setWeapon("Pistol");
        $skin->setImage("uploads/skins/pistol/usp-s/usp-s-jawbreaker-pink.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("USP-S | Kill Confirmed");
        $skin->setWeapon("Pistol");
        $skin->setImage("uploads/skins/pistol/usp-s/usp-s-kill_confirmed-red.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("USP-S | Night Ops");
        $skin->setWeapon("Pistol");
        $skin->setImage("uploads/skins/pistol/usp-s/usp-s-night_ops-blue.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

        ##RIFLE
        $skin = new Skin();
        $skin->setName("AK-47 | Aquamarine Revenge");
        $skin->setWeapon("Rifle");
        $skin->setImage("uploads/skins/rifle/ak-47/ak-47-aquamarine_revenge-red.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("AK-47 | Bloodsport");
        $skin->setWeapon("Rifle");
        $skin->setImage("uploads/skins/rifle/ak-47/ak-47-bloodsport-red.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("AK-47 | Case Hardened");
        $skin->setWeapon("Rifle");
        $skin->setImage("uploads/skins/rifle/ak-47/ak-47-case_hardened-pink.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("AK-47 | Elite Build");
        $skin->setWeapon("Rifle");
        $skin->setImage("uploads/skins/rifle/ak-47/ak-47-elite_build-blue.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("AK-47 | Frontside Misty");
        $skin->setWeapon("Rifle");
        $skin->setImage("uploads/skins/rifle/ak-47/ak-47-frontside_misty-pink.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("AK-47 | Fuel Injector");
        $skin->setWeapon("Rifle");
        $skin->setImage("uploads/skins/rifle/ak-47/ak-47-fuel_injector-red.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("AK-47 | Jungle Spray");
        $skin->setWeapon("Rifle");
        $skin->setImage("uploads/skins/rifle/ak-47/ak-47-jungle_spray-blue.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("AK-47 | Inheritance");
        $skin->setWeapon("Rifle");
        $skin->setImage("uploads/skins/rifle/ak-47/ak-47-inheritance-red.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("AK-47 | Legion of Anubis");
        $skin->setWeapon("Rifle");
        $skin->setImage("uploads/skins/rifle/ak-47/ak-47-legion_of_anubis-red.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("AK-47 | Neon Rider");
        $skin->setWeapon("Rifle");
        $skin->setImage("uploads/skins/rifle/ak-47/ak-47-neon_rider-red.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("AK-47 | Orbit Mk01");
        $skin->setWeapon("Rifle");
        $skin->setImage("uploads/skins/rifle/ak-47/ak-47-orbit_mk01-purple.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("AK-47 | Phantom Disruptor");
        $skin->setWeapon("Rifle");
        $skin->setImage("uploads/skins/rifle/ak-47/ak-47-phantom_disruptor-pink.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("AK-47 | Slate");
        $skin->setWeapon("Rifle");
        $skin->setImage("uploads/skins/rifle/ak-47/ak-47-slate-purple.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("AK-47 | VariCamo Grey");
        $skin->setWeapon("Rifle");
        $skin->setImage("uploads/skins/rifle/ak-47/ak-47-varicamo_grey-blue.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("AUG | Anodized Navy");
        $skin->setWeapon("Rifle");
        $skin->setImage("uploads/skins/rifle/aug/aug-anodized_navy-purple.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("AUG | Aristocrat");
        $skin->setWeapon("Rifle");
        $skin->setImage("uploads/skins/rifle/aug/aug-aristocrat-purple.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("AUG | Chameleon");
        $skin->setWeapon("Rifle");
        $skin->setImage("uploads/skins/rifle/aug/aug-chameleon-red.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("AUG | Hot Rod");
        $skin->setWeapon("Rifle");
        $skin->setImage("uploads/skins/rifle/aug/aug-hot_rod-blue.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("AUG | Sand Storm");
        $skin->setWeapon("Rifle");
        $skin->setImage("uploads/skins/rifle/aug/aug-sand_storm-purple.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("AUG | Syd Mead");
        $skin->setWeapon("Rifle");
        $skin->setImage("uploads/skins/rifle/aug/aug-syd_mead-pink.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("FAMAS | 2A2F");
        $skin->setWeapon("Rifle");
        $skin->setImage("uploads/skins/rifle/famas/famas-2a2f-blue.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("FAMAS | Neural Net");
        $skin->setWeapon("Rifle");
        $skin->setImage("uploads/skins/rifle/famas/famas-neural_net-purple.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("FAMAS | Bad Trip");
        $skin->setWeapon("Rifle");
        $skin->setImage("uploads/skins/rifle/famas/famas-bad_trip-red.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("FAMAS | Mecha Industries");
        $skin->setWeapon("Rifle");
        $skin->setImage("uploads/skins/rifle/famas/famas-mecha_industries-pink.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("FAMAS | Roll Cage");
        $skin->setWeapon("Rifle");
        $skin->setImage("uploads/skins/rifle/famas/famas-roll_cage-red.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("FAMAS | Survivorz");
        $skin->setWeapon("Rifle");
        $skin->setImage("uploads/skins/rifle/famas/famas-survivorz-blue.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("Galil AR | Cerberus");
        $skin->setWeapon("Rifle");
        $skin->setImage("uploads/skins/rifle/galil-ar/galil-ar-cerberus-purple.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("Galil AR | Destroyer");
        $skin->setWeapon("Rifle");
        $skin->setImage("uploads/skins/rifle/galil-ar/galil-ar-destroyer-blue.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("Galil AR | Metallic Squeezer");
        $skin->setWeapon("Rifle");
        $skin->setImage("uploads/skins/rifle/galil-ar/galil-ar-metallic_squeezer-blue.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("Galil AR | Sugar Rush");
        $skin->setWeapon("Rifle");
        $skin->setImage("uploads/skins/rifle/galil-ar/galil-ar-sugar_rush-pink.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("M4A1-S | Atomic Allow");
        $skin->setWeapon("Rifle");
        $skin->setImage("uploads/skins/rifle/m4a1-s/m4a1-s-atomic_alloy-pink.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("M4A1-S | Briefing");
        $skin->setWeapon("Rifle");
        $skin->setImage("uploads/skins/rifle/m4a1-s/m4a1-s-briefing-blue.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("M4A1-S | Glitched Paint");
        $skin->setWeapon("Rifle");
        $skin->setImage("uploads/skins/rifle/m4a1-s/m4a1-s-glitched_paint-purple.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("M4A1-S | Mecha Industries");
        $skin->setWeapon("Rifle");
        $skin->setImage("uploads/skins/rifle/m4a1-s/m4a1-s-mecha_industries-red.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("M4A1-S | Prinstream");
        $skin->setWeapon("Rifle");
        $skin->setImage("uploads/skins/rifle/m4a1-s/m4a1-s-printstream-red.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("M4A1-S | Stratosphere");
        $skin->setWeapon("Rifle");
        $skin->setImage("uploads/skins/rifle/m4a1-s/m4a1-s-stratosphere-pink.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("M4A1-S | Basilisk");
        $skin->setWeapon("Rifle");
        $skin->setImage("uploads/skins/rifle/m4a1-s/m4a1-s-basilisk-purple.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("M4A1-S | Cyrex");
        $skin->setWeapon("Rifle");
        $skin->setImage("uploads/skins/rifle/m4a1-s/m4a1-s-cyrex-red.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("M4A1-S | Hyper Beast");
        $skin->setWeapon("Rifle");
        $skin->setImage("uploads/skins/rifle/m4a1-s/m4a1-s-hyperbeast-red.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("M4A1-S | Nightmare");
        $skin->setWeapon("Rifle");
        $skin->setImage("uploads/skins/rifle/m4a1-s/m4a1-s-nightmare-pink.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("M4A1-S | Rose Hex");
        $skin->setWeapon("Rifle");
        $skin->setImage("uploads/skins/rifle/m4a1-s/m4a1-s-rose_hex-blue.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("M4A1-S | Vaporwave");
        $skin->setWeapon("Rifle");
        $skin->setImage("uploads/skins/rifle/m4a1-s/m4a1-s-vaporwave-red.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("M4A4 | Buzz Kill");
        $skin->setWeapon("Rifle");
        $skin->setImage("uploads/skins/rifle/m4a4/m4a4-buzz_kill-red.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("M4A4 | Converter");
        $skin->setWeapon("Rifle");
        $skin->setImage("uploads/skins/rifle/m4a4/m4a4-converter-blue.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("M4A4 | Cyber Security");
        $skin->setWeapon("Rifle");
        $skin->setImage("uploads/skins/rifle/m4a4/m4a4-cyber_security-pink.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("M4A4 | Daybreak");
        $skin->setWeapon("Rifle");
        $skin->setImage("uploads/skins/rifle/m4a4/m4a4-daybreak-purple.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("M4A4 | Hellfire");
        $skin->setWeapon("Rifle");
        $skin->setImage("uploads/skins/rifle/m4a4/m4a4-hellfire-pink.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("M4A4 | Magnesium");
        $skin->setWeapon("Rifle");
        $skin->setImage("uploads/skins/rifle/m4a4/m4a4-magnesium-blue.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("M4A4 | Neo Noir");
        $skin->setWeapon("Rifle");
        $skin->setImage("uploads/skins/rifle/m4a4/m4a4-neo_noir-red.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("M4A4 | Temakau");
        $skin->setWeapon("Rifle");
        $skin->setImage("uploads/skins/rifle/m4a4/m4a4-temakau-red.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("M4A4 | Turbine");
        $skin->setWeapon("Rifle");
        $skin->setImage("uploads/skins/rifle/m4a4/m4a4-turbine-purple.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("SG 553 | Aloha");
        $skin->setWeapon("Rifle");
        $skin->setImage("uploads/skins/rifle/sg-553/sg-553-aloha-blue.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("SG 553 | Cyberforce");
        $skin->setWeapon("Rifle");
        $skin->setImage("uploads/skins/rifle/sg-553/sg-553-cyberforce-blue.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("SG 553 | Cyrex");
        $skin->setWeapon("Rifle");
        $skin->setImage("uploads/skins/rifle/sg-553/sg-553-cyrex-pink.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("SG 553 | Phantom");
        $skin->setWeapon("Rifle");
        $skin->setImage("uploads/skins/rifle/sg-553/sg-553-phantom-purple.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

        ##SHOTGUN
        $skin = new Skin();
        $skin->setName("MAG-7 | Bulldozer");
        $skin->setWeapon("Shotgun");
        $skin->setImage("uploads/skins/shotgun/mag-7/mag-7-bulldozer-purple.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("MAG-7 | Heaven Guard");
        $skin->setWeapon("Shotgun");
        $skin->setImage("uploads/skins/shotgun/mag-7/mag-7-heaven_guard-blue.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("MAG-7 | Justice");
        $skin->setWeapon("Shotgun");
        $skin->setImage("uploads/skins/shotgun/mag-7/mag-7-justice-pink.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("NOVA | Clear Polymer");
        $skin->setWeapon("Shotgun");
        $skin->setImage("uploads/skins/shotgun/nova/nova-clear_polymer-purple.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("NOVA | Exo");
        $skin->setWeapon("Shotgun");
        $skin->setImage("uploads/skins/shotgun/nova/nova-exo-blue.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("NOVA | Hyper Beast");
        $skin->setWeapon("Shotgun");
        $skin->setImage("uploads/skins/shotgun/nova/nova-hyper_beast-pink.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("Sawed-Off | Analog Input");
        $skin->setWeapon("Shotgun");
        $skin->setImage("uploads/skins/shotgun/sawed-off/sawed-off-analog_input-purple.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("Sawed-Off | Origami");
        $skin->setWeapon("Shotgun");
        $skin->setImage("uploads/skins/shotgun/sawed-off/sawed-off-origami-blue.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("Sawed-Off | The Kraken");
        $skin->setWeapon("Shotgun");
        $skin->setImage("uploads/skins/shotgun/sawed-off/sawed-off-the_kraken-red.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("Sawed-Off | Wasteland Princess");
        $skin->setWeapon("Shotgun");
        $skin->setImage("uploads/skins/shotgun/sawed-off/sawed-off-wasteland_princess-pink.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("XM1014 | Ancient Lore");
        $skin->setWeapon("Shotgun");
        $skin->setImage("uploads/skins/shotgun/xm1014/xm1014-ancient_lore-purple.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("XM1014 | Entombed");
        $skin->setWeapon("Shotgun");
        $skin->setImage("uploads/skins/shotgun/xm1014/xm1014-entombed-pink.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("XM1014 | Red Leather");
        $skin->setWeapon("Shotgun");
        $skin->setImage("uploads/skins/shotgun/xm1014/xm1014-red_leather-blue.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);


        ##SMG
        $skin = new Skin();
        $skin->setName("MAC-10 | Allure");
        $skin->setWeapon("SMG");
        $skin->setImage("uploads/skins/smg/mac-10/mac-10-allure-purple.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("MAC-10 | Ensnared");
        $skin->setWeapon("SMG");
        $skin->setImage("uploads/skins/smg/mac-10/mac-10-ensnared-blue.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("MAC-10 | Neon Rider");
        $skin->setWeapon("SMG");
        $skin->setImage("uploads/skins/smg/mac-10/mac-10-neon_rider-red.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("MAC-10 | Propaganda");
        $skin->setWeapon("SMG");
        $skin->setImage("uploads/skins/smg/mac-10/mac-10-propaganda-pink.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("MP7 | Bloodsport");
        $skin->setWeapon("SMG");
        $skin->setImage("uploads/skins/smg/mp7/mp7-bloodsport-red.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("MP7 | Cirrus");
        $skin->setWeapon("SMG");
        $skin->setImage("uploads/skins/smg/mp7/mp7-cirrus-blue.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("MP7 | Fade");
        $skin->setWeapon("SMG");
        $skin->setImage("uploads/skins/smg/mp7/mp7-fade-purple.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("MP7 | Nemesis");
        $skin->setWeapon("SMG");
        $skin->setImage("uploads/skins/smg/mp7/mp7-nemesis-pink.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("MP9 | Goo");
        $skin->setWeapon("SMG");
        $skin->setImage("uploads/skins/smg/mp9/mp9-goo-purple.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("MP9 | Latte Rush");
        $skin->setWeapon("SMG");
        $skin->setImage("uploads/skins/smg/mp9/mp9-latte_rush-pink.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("MP9 | Shredded");
        $skin->setWeapon("SMG");
        $skin->setImage("uploads/skins/smg/mp9/mp9-shredded-blue.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("MP9 | Starlight Protector");
        $skin->setWeapon("SMG");
        $skin->setImage("uploads/skins/smg/mp9/mp9-starlight_protector-red.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("P90 | Asiimov");
        $skin->setWeapon("SMG");
        $skin->setImage("uploads/skins/smg/p90/p90-asiimov-red.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("P90 | Death Grip");
        $skin->setWeapon("SMG");
        $skin->setImage("uploads/skins/smg/p90/p90-death_grip-purple.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("P90 | Shallow Grave");
        $skin->setWeapon("SMG");
        $skin->setImage("uploads/skins/smg/p90/p90-shallow_grave-pink.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("P90 | Tiger Pit");
        $skin->setWeapon("SMG");
        $skin->setImage("uploads/skins/smg/p90/p90-tiger_pit-blue.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("PP-Bizon | High Roller");
        $skin->setWeapon("SMG");
        $skin->setImage("uploads/skins/smg/pp-bizon/pp-bizon-high_roller-pink.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("PP-Bizon | Judgement of Anubis");
        $skin->setWeapon("SMG");
        $skin->setImage("uploads/skins/smg/pp-bizon/pp-bizon-judgement_of_anubis-red.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("PP-Bizon | Osiris");
        $skin->setWeapon("SMG");
        $skin->setImage("uploads/skins/smg/pp-bizon/pp-bizon-osiris-purple.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("PP-Bizon | Rust Coat");
        $skin->setWeapon("SMG");
        $skin->setImage("uploads/skins/smg/pp-bizon/pp-bizon-rust_coat-blue.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

        ##SNIPER RIFLE
        $skin = new Skin();
        $skin->setName("AWP | Acheron");
        $skin->setWeapon("Sniper Rifle");
        $skin->setImage("uploads/skins/sniper-rifle/awp/awp-acheron-blue.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("AWP | Atheris");
        $skin->setWeapon("Sniper Rifle");
        $skin->setImage("uploads/skins/sniper-rifle/awp/awp-atheris-purple.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("AWP | Black Nile");
        $skin->setWeapon("Sniper Rifle");
        $skin->setImage("uploads/skins/sniper-rifle/awp/awp-black_nile-blue.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("AWP | Corticera");
        $skin->setWeapon("Sniper Rifle");
        $skin->setImage("uploads/skins/sniper-rifle/awp/awp-corticera-pink.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("AWP | Electric Hive");
        $skin->setWeapon("Sniper Rifle");
        $skin->setImage("uploads/skins/sniper-rifle/awp/awp-electric_hive-pink.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("AWP | Exoskeleton");
        $skin->setWeapon("Sniper Rifle");
        $skin->setImage("uploads/skins/sniper-rifle/awp/awp-exoskeleton-purple.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("AWP | Hyper Beast");
        $skin->setWeapon("Sniper Rifle");
        $skin->setImage("uploads/skins/sniper-rifle/awp/awp-hyper_beast-red.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("AWP | Printstream");
        $skin->setWeapon("Sniper Rifle");
        $skin->setImage("uploads/skins/sniper-rifle/awp/awp-printstream-red.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("G3SG1 | Chronos");
        $skin->setWeapon("Sniper Rifle");
        $skin->setImage("uploads/skins/sniper-rifle/g3sg1/g3sg1-chronos-purple.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("G3SG1 | Flux");
        $skin->setWeapon("Sniper Rifle");
        $skin->setImage("uploads/skins/sniper-rifle/g3sg1/g3sg1-flux-pink.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("G3SG1 | Violet Murano");
        $skin->setWeapon("Sniper Rifle");
        $skin->setImage("uploads/skins/sniper-rifle/g3sg1/g3sg1-violet_murano-blue.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("SSG-08 | Blood in the Water");
        $skin->setWeapon("Sniper Rifle");
        $skin->setImage("uploads/skins/sniper-rifle/ssg-08/ssg-08-blood_in_the_water-red.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("SSG-08 | Death Strike");
        $skin->setWeapon("Sniper Rifle");
        $skin->setImage("uploads/skins/sniper-rifle/ssg-08/ssg-08-death_strike-pink.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("SSG-08 | Dragonfire");
        $skin->setWeapon("Sniper Rifle");
        $skin->setImage("uploads/skins/sniper-rifle/ssg-08/ssg-08-dragonfire-red.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("SSG-08 | Ghost Crusader");
        $skin->setWeapon("Sniper Rifle");
        $skin->setImage("uploads/skins/sniper-rifle/ssg-08/ssg-08-ghost_crusader-purple.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

        $skin = new Skin();
        $skin->setName("SSG-08 | Memorial");
        $skin->setWeapon("Sniper Rifle");
        $skin->setImage("uploads/skins/sniper-rifle/ssg-08/ssg-08-memorial-blue.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

        $manager->flush();
    }
}
