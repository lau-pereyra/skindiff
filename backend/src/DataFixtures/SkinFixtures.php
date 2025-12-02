<?php

namespace App\DataFixtures;

use App\Entity\Skin;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class SkinFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        ## RED
        $skin = new Skin();
        $skin->setName("Motorcycle Gloves | Triangle Blue");
        $skin->setWeapon("Gloves");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/motorcycle_gloves_motorcycle_triangle_blue_light_large.0fd19089bab85024b9458d7865e215d7d017fd84.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        ## RED
        $skin = new Skin();
        $skin->setName("Motorcycle Gloves | Checker Flag");
        $skin->setWeapon("Gloves");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/motorcycle_gloves_motorcycle_checker_flag_blue_green_light_large.d0a65fd2decfb2b5d4f8da4dfcd440771152d9fb.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        ## RED
        $skin = new Skin();
        $skin->setName("Specialist Gloves | Fade");
        $skin->setWeapon("Gloves");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/specialist_gloves_specialist_fade_light_large.93080c3004ae36aa520d87fd0ceb04463298453c.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        ## RED
        $skin = new Skin();
        $skin->setName("Specialist Gloves | Orange White");
        $skin->setWeapon("Gloves");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/specialist_gloves_specialist_orange_white_light_large.7eeb02d84b30e312f32d56add0dc6263e5f027c2.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        ## RED
        $skin = new Skin();
        $skin->setName("Sporty Gloves | Slingshot");
        $skin->setWeapon("Gloves");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/sporty_gloves_sporty_slingshot_light_large.31d32b99c02474d3c39dff0999d53bdc1249586d.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        ## RED
        $skin = new Skin();
        $skin->setName("Sporty Gloves | Poison Frog Blue White");
        $skin->setWeapon("Gloves");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/sporty_gloves_sporty_poison_frog_blue_white_light_large.cc4489cbac59f82ddb18c9a331a98bfd40627ee2.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        ## RED
        $skin = new Skin();
        $skin->setName("Sporty Gloves | Blue Pink");
        $skin->setWeapon("Gloves");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/sporty_gloves_sporty_blue_pink_light_large.0da7dccfde04268a4289ad4b6c00a23a124a624e.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        ## RED
        $skin = new Skin();
        $skin->setName("Sporty Gloves | Green");
        $skin->setWeapon("Gloves");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/sporty_gloves_sporty_green_light_large.356ff62954a4dc34cd1fe2e39e70fbb3a3468063.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        ## RED
        $skin = new Skin();
        $skin->setName("Sporty Gloves | Purple");
        $skin->setWeapon("Gloves");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/sporty_gloves_sporty_purple_light_large.56ae5ad710e069f040d86caa5fac952fd35dbe48.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        ## RED
        $skin = new Skin();
        $skin->setName("Sporty Gloves | Black Webbing Yellow");
        $skin->setWeapon("Gloves");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/sporty_gloves_sporty_black_webbing_yellow_light_large.5d7b101eb7875c41cff58e0fa0c08a49f7303b50.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        ## RED
        $skin = new Skin();
        $skin->setName("Bayonet | Autotronic Fade");
        $skin->setWeapon("Knife");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_knife_widowmaker_am_marble_fade_widow_light_large.122c3dd61683bf749d2e7d4b759d3409a3293822.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        ## RED
        $skin = new Skin();
        $skin->setName("Bayonet | Autotronic Oiled");
        $skin->setWeapon("Knife");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_knife_widowmaker_aq_oiled_light_large.795e56b68c0c7319470b7103b093dc48f9c47311.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        ## RED
        $skin = new Skin();
        $skin->setName("Bayonet | Autotronic Purple");
        $skin->setWeapon("Knife");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_knife_widowmaker_so_purple_light_large.8338e07caf8f6c129754b605709612b5e3d1679d.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        ## RED
        $skin = new Skin();
        $skin->setName("Karambit | Autotronic GS");
        $skin->setWeapon("Knife");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_knife_karambit_gs_karam_autotronic_light_large.5af6c108ce38f71f0964f1bbd06bc48c1d3e5462.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        ## RED
        $skin = new Skin();
        $skin->setName("Karambit | Lore");
        $skin->setWeapon("Knife");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_knife_karambit_cu_karam_lore_light_large.7090aea57b3a2abd82e09f0cdb840ac72f41df73.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        ## RED
        $skin = new Skin();
        $skin->setName("Karambit | Oiled");
        $skin->setWeapon("Knife");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_knife_karambit_aq_oiled_light_large.52f9229d2960f5557a893a99cc679f1181b48d98.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        ## RED
        $skin = new Skin();
        $skin->setName("Karambit | Gamma Doppler Phase 1");
        $skin->setWeapon("Knife");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_knife_karambit_am_gamma_doppler_phase1_light_large.769cf2ab676ea2a7d7322c258f57bac8dca00336.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        ## RED
        $skin = new Skin();
        $skin->setName("Butterfly | Lore");
        $skin->setWeapon("Knife");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_knife_butterfly_cu_butterfly_lore_light_large.7de06f8ef2e44dc3a0a6b759140a35aefe59045e.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        ## RED
        $skin = new Skin();
        $skin->setName("Butterfly | Emerald Marbleized");
        $skin->setWeapon("Knife");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_knife_butterfly_am_emerald_marbleized_light_large.92ea85ebc4ef4af38ea480c332353a31ec8947fd.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        ## RED
        $skin = new Skin();
        $skin->setName("Butterfly | Fade");
        $skin->setWeapon("Knife");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_knife_butterfly_aa_fade_light_large.b1ab5fb3ed08185a266334b6488a364bb3f220f8.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        ## RED
        $skin = new Skin();
        $skin->setName("AWP | Printstream");
        $skin->setWeapon("Sniper");
        $skin->setImage("https://steamcommunity-a.akamaihd.net/economy/image/i0CoZ81Ui0m-9KwlBY1L_18myuGuq1wfhWSaZgMttyVfPaERSR0Wqmu7LAocGIGz3UqlXOLrxM-vMGmW8VNxu5Dx60noTyLwiYbf_DVL0OK8Yap5M-SBC2ad_uJ_t-l9AX_qlk4k5GyAzo6ocC-QZgZxX8AjEbZY5xnrxtPjM7vnsgGIj9oTmXngznQeg3pfcPs/512fx384f");
        $skin->setRarity("Red");
        $manager->persist($skin);

        ## RED
        $skin = new Skin();
        $skin->setName("AK-47 | Inheritance");
        $skin->setWeapon("Rifle");
        $skin->setImage("https://steamcommunity-a.akamaihd.net/economy/image/i0CoZ81Ui0m-9KwlBY1L_18myuGuq1wfhWSaZgMttyVfPaERSR0Wqmu7LAocGIGz3UqlXOLrxM-vMGmW8VNxu5Dx60noTyLwlcK3wiNQ0OKheqdoLPGaAFicyOl-pK8xGH_nwUt1sGrSz9ivcHKQOAcjXMYkRu5Yuxe4lYCyZOq25VSM2oMT02yg2UxBSEgA/512fx384f");
        $skin->setRarity("Red");
        $manager->persist($skin);

        ## RED
        $skin = new Skin();
        $skin->setName("AK-47 | Bloodsport");
        $skin->setWeapon("Rifle");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_ak47_gs_ak47_bloodsport_light_large.40f076f6b92e08acc37860923533aa9768795b2b.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        ## RED
        $skin = new Skin();
        $skin->setName("AK-47 | Fuel Injector");
        $skin->setWeapon("Rifle");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_ak47_gs_ak47_supercharged_light_large.8a0d53e84b7049366a3e3dbb25d29f473d76dceb.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        ## RED
        $skin = new Skin();
        $skin->setName("USP-S | Kill Confirmed");
        $skin->setWeapon("Pistol");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_usp_silencer_cu_usp_kill_confirmed_light_large.a3a7b8f19c9fb931b18c1edd7dd21d44e2c3c2e0.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        ## RED
        $skin = new Skin();
        $skin->setName("AK-47 | Aquamarine Revenge");
        $skin->setWeapon("Rifle");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_ak47_cu_ak47_courage_alt_light_large.27e4e7d38dc2ce36ffe86bd6ec65d6f525751eaa.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        ## RED
        $skin = new Skin();
        $skin->setName("AWP | Hyper Beast");
        $skin->setWeapon("Sniper");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_awp_cu_awp_hyper_beast_light_large.55efa5e3094af71ca6a56b6eac96cb022f7ecd8b.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        ## RED
        $skin = new Skin();
        $skin->setName("AK-47 | Vulcan");
        $skin->setWeapon("Rifle");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_ak47_cu_ak47_rubber_light_large.5836c38d3037a5a1f90ffdc8c9d0b94367ca8efd.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        ## RED
        $skin = new Skin();
        $skin->setName("AWP | Asiimov");
        $skin->setWeapon("Sniper");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_awp_cu_awp_asimov_light_large.32d9045f8a2bcd13ca18390cc9fd82026e7195ab.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        ## RED
        $skin = new Skin();
        $skin->setName("AWP | Dragon Lore");
        $skin->setWeapon("Sniper");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_awp_cu_medieval_dragon_awp_light_large.cb3b8168e59e96fd33efa9578206a2aaed036fc0.png");
        $skin->setRarity("Red");
        $manager->persist($skin);

        ## PINK 1
        $skin = new Skin();
        $skin->setName("Glock-18 | Shinobu");
        $skin->setWeapon("Pistol");
        $skin->setImage("https://steamcommunity-a.akamaihd.net/economy/image/i0CoZ81Ui0m-9KwlBY1L_18myuGuq1wfhWSaZgMttyVfPaERSR0Wqmu7LAocGIGz3UqlXOLrxM-vMGmW8VNxu5Dx60noTyL2kpnj9h1c4_2tY5t-KPmdAWWF_uJ_t-l9AX6ylh5w4mTcwtahdS2VOgRzWJsjEOQL5EWxwNblZeK2tVPXitlDmyvgznQeC7fvQL8/512fx384f");
        $skin->setRarity("Pink");
        $manager->persist($skin);

## PINK 2
        $skin = new Skin();
        $skin->setName("AK-47 | Searing Rage");
        $skin->setWeapon("Rifle");
        $skin->setImage("https://steamcommunity-a.akamaihd.net/economy/image/i0CoZ81Ui0m-9KwlBY1L_18myuGuq1wfhWSaZgMttyVfPaERSR0Wqmu7LAocGIGz3UqlXOLrxM-vMGmW8VNxu5Dx60noTyLwlcK3wiNQu6WRbbx9LP-AB3GV_uJ_t-l9AXu2lk1xsD-EnI3_JHmeaAV1CZB1RbEJtxfuxNHuMuq251PY3o4UxXjgznQeg4Qz-rg/512fx384f");
        $skin->setRarity("Pink");
        $manager->persist($skin);

## PINK 3
        $skin = new Skin();
        $skin->setName("USP-S | Jawbreaker");
        $skin->setWeapon("Pistol");
        $skin->setImage("https://steamcommunity-a.akamaihd.net/economy/image/i0CoZ81Ui0m-9KwlBY1L_18myuGuq1wfhWSaZgMttyVfPaERSR0Wqmu7LAocGIGz3UqlXOLrxM-vMGmW8VNxu5Dx60noTyLkjYbf7itX6vytbbZSNeODHViUzulxqd5lRi67gVMl62nUyd2scnOVPAcgA5J2TOFY5xLrlN22YbzgsQaI2IlHyiWojnwa8G81tErOD-_J/512fx384f");
        $skin->setRarity("Pink");
        $manager->persist($skin);

## PINK 4
        $skin = new Skin();
        $skin->setName("Zeus x27 | Olympus");
        $skin->setWeapon("Pistol");
        $skin->setImage("https://steamcommunity-a.akamaihd.net/economy/image/i0CoZ81Ui0m-9KwlBY1L_18myuGuq1wfhWSaZgMttyVfPaERSR0Wqmu7LAocGIGz3UqlXOLrxM-vMGmW8VNxu5Dx60noTyLln4Xl7x1B6ue9V7BlNf6XC3WvxuFyj-1gSCGn2xl2sm7XnI6hdC-XPAcmXsF2RLIP4xbslty2NLvqswePjYlEySn33S9XrnE8cYTqlUY/512fx384f");
        $skin->setRarity("Pink");
        $manager->persist($skin);

## PINK 5
        $skin = new Skin();
        $skin->setName("AWP | Printstream");
        $skin->setWeapon("Sniper");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_mp9_cu_mp9_food_chain_light_large.5895f4cc864387a61a3783470037e6ed1953f7df.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

## PINK 6
        $skin = new Skin();
        $skin->setName("M4A4 | Cyber Security");
        $skin->setWeapon("Rifle");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_m4a1_cu_m4a4_cyberpunk_light_large.8ed70290de88498fcfdc0c89f23ba2ad60bd13a5.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

## PINK 7
        $skin = new Skin();
        $skin->setName("Glock-18 | Eye Contact");
        $skin->setWeapon("Pistol");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_glock_cu_glock_eyecontact_light_large.fb7988d1d3d9ff159f81d3c0d9a2eacb976e2842.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

## PINK 8
        $skin = new Skin();
        $skin->setName("AK-47 | Phantom Disruptor");
        $skin->setWeapon("Rifle");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_ak47_cu_ak-47_phantom_disruptor_light_large.c14fcebe17a4c1a509edc597b33dcb9b5dcda32b.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

## PINK 9
        $skin = new Skin();
        $skin->setName("MAC-10 | Nacre");
        $skin->setWeapon("SMG");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_mac10_cu_mac10_nacre_light_large.80fa2f0691e37e6e2a2755b8a7f6ccd6bfa83f3b.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

## PINK 10
        $skin = new Skin();
        $skin->setName("Desert Eagle | Mecha Industries");
        $skin->setWeapon("Pistol");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_deagle_gs_deagle_mecha_light_large.e08c1fd8709f6b368956c41c68b17c15ff635635.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

## PINK 11
        $skin = new Skin();
        $skin->setName("M4A1-S | Nightmare");
        $skin->setWeapon("Rifle");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_m4a1_silencer_cu_m4a1s_nightmare_light_large.68e892eb4dedad809205a5fd06f175297d1be1cb.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

## PINK 12
        $skin = new Skin();
        $skin->setName("USP-S | Cut");
        $skin->setWeapon("Pistol");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_usp_silencer_cu_usp_cut_light_large.573fc8c594667e378f3ed9890ce48bbb586e8de0.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

## PINK 13
        $skin = new Skin();
        $skin->setName("M4A1-S | Shatter");
        $skin->setWeapon("Rifle");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_m4a1_silencer_gs_m4a1_shatter_light_large.f4d487cbf956eb13a505b8926c8f0f63cb3604b3.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

## PINK 14
        $skin = new Skin();
        $skin->setName("Galil AR | Candy Chaos");
        $skin->setWeapon("Rifle");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_galilar_cu_galil_candychaos_light_large.70c1dba6c2de996ec666a260b604c760e01bb20d.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

## PINK 15
        $skin = new Skin();
        $skin->setName("M4A1-S | Decimator");
        $skin->setWeapon("Rifle");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_m4a1_silencer_gs_m4a1_decimator_light_large.5af82e99273fcc0a4ad35b2971b63787ee989d6a.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

## PINK 16
        $skin = new Skin();
        $skin->setName("AWP | Psychopath");
        $skin->setWeapon("Sniper");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_awp_cu_awp_psychopath_light_large.11e54a670b779e1757cce18ea252d70eb35c6a75.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

## PINK 17
        $skin = new Skin();
        $skin->setName("FAMAS | Mecha Industries");
        $skin->setWeapon("Rifle");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_famas_gs_famas_mecha_light_large.c26d3fccc156fe26ba3325ed73b29092b3e18093.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

## PINK 18
        $skin = new Skin();
        $skin->setName("Tec-9 | Fuel Injector");
        $skin->setWeapon("Pistol");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_tec9_gs_tec9_supercharged_light_large.e3ebc20f10eae02790fe95703b6099acca1d1809.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

## PINK 19
        $skin = new Skin();
        $skin->setName("M4A4 | Desolate Space");
        $skin->setWeapon("Rifle");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_m4a1_cu_m4a4_desolate_space_light_large.1fcbd5e124ae7c54cf12e6f76c431e6671a73845.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

## PINK 20
        $skin = new Skin();
        $skin->setName("UMP-45 | Primal Saber");
        $skin->setWeapon("SMG");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_ump45_cu_ump45_primalsaber_light_large.67bef91a43734d654516f65c4288711b257d2049.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

## PINK 21
        $skin = new Skin();
        $skin->setName("Nova | Hyper Beast");
        $skin->setWeapon("Shotgun");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_nova_cu_nova_hyperbeast_light_large.ec64e1aa22dc78fa692a2269a99669842b91cc6f.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

## PINK 22
        $skin = new Skin();
        $skin->setName("AK-47 | Point Disarray");
        $skin->setWeapon("Rifle");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_ak47_cu_ak47_point_disarray_light_large.ba0f6ccdcb917aa2bde2ef0312c57d763a61d341.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

## PINK 23
        $skin = new Skin();
        $skin->setName("AK-47 | Winter Sport");
        $skin->setWeapon("Rifle");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_ak47_cu_ak47_winter_sport_light_large.785a08aecd996dcffc6f38373fdc73697e601a6a.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

## PINK 24
        $skin = new Skin();
        $skin->setName("SG556 | Cyrex");
        $skin->setWeapon("Rifle");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_sg556_cu_sg553_cyrex_light_large.ef2fb1e4d88e8eb7c0efe12e231a773ca1792a4d.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

## PINK 25
        $skin = new Skin();
        $skin->setName("MP7 | Nemesis");
        $skin->setWeapon("SMG");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_mp7_cu_mp7_nemsis_light_large.72074e71a27827f41dc5d6f511d2f003c1b60d8a.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

## PINK 26
        $skin = new Skin();
        $skin->setName("CZ75-Auto | Chastizer");
        $skin->setWeapon("Pistol");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_cz75a_cu_cz75a_chastizer_light_large.d3234c712c3c068adbbfd5718c468c778f2351dd.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

## PINK 27
        $skin = new Skin();
        $skin->setName("Five-SeveN | Banana");
        $skin->setWeapon("Pistol");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_fiveseven_cu_fiveseven_banana_light_large.2d78a6614cb329ada893c8d028eb5c2b485f26f0.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

## PINK 28
        $skin = new Skin();
        $skin->setName("AWP | Favela");
        $skin->setWeapon("Sniper");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_awp_cu_favela_awp_light_large.4329c047ea1899f3846a1a81539ba2a27665a54e.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

## PINK 29
        $skin = new Skin();
        $skin->setName("Glock-18 | Liquescent");
        $skin->setWeapon("Pistol");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_glock_cu_glock-liquescent_light_large.151e954ed4aef28ccc55d0ca4b43a7d9644f36ac.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

## PINK 30
        $skin = new Skin();
        $skin->setName("Five-SeveN | Feathers");
        $skin->setWeapon("Pistol");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_fiveseven_aq_57_feathers_light_large.aa942f28d5fd868643b54ba0c317703d8b615754.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

## PINK 31
        $skin = new Skin();
        $skin->setName("USP-S | Kaiman");
        $skin->setWeapon("Pistol");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_usp_silencer_cu_kaiman_light_large.8ed168478e306bd382a90afb1b71ad9f7551b342.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

## PINK 32
        $skin = new Skin();
        $skin->setName("USP-S | Spitfire");
        $skin->setWeapon("Pistol");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_usp_silencer_cu_usp_spitfire_light_large.883b877a8a57c9dd1128f2550ddd694d959f3150.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

## PINK 33
        $skin = new Skin();
        $skin->setName("M4A1-S | Alloy Orange");
        $skin->setWeapon("Rifle");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_m4a1_silencer_am_m4a1-s_alloy_orange_light_large.82bd272d0256f17eb86029a8d1411c4e5bf2bc9c.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

## PINK 34
        $skin = new Skin();
        $skin->setName("AK-47 | Cobra");
        $skin->setWeapon("Rifle");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_ak47_cu_ak47_cobra_light_large.7494bfdf4855fd4e6a2dbd983ed0a243c80ef830.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

## PINK 35
        $skin = new Skin();
        $skin->setName("P250 | Beaded Paint");
        $skin->setWeapon("Pistol");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_p250_am_p250_beaded_paint_light_large.2ddd1d4b6dd6fa2082001802a60acfa9daba722d.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

## PINK 36
        $skin = new Skin();
        $skin->setName("AWP | Redline");
        $skin->setWeapon("Sniper");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_awp_cu_awp_cobra_light_large.cf20ce6ac1151b4a30d8a84081ec4373cbfad4a4.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

## PINK 37
        $skin = new Skin();
        $skin->setName("AWP | Hive");
        $skin->setWeapon("Sniper");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_awp_hy_hive_light_large.2189958e2afa2c69cfcdd807124c279a0e645625.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

## PINK 38
        $skin = new Skin();
        $skin->setName("AK-47 | Case Hardened");
        $skin->setWeapon("Rifle");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_ak47_aq_oiled_light_large.92c8d125e4e54758d37e946496030e9a18833b58.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

## PINK 39
        $skin = new Skin();
        $skin->setName("FAMAS | Holo Ocean");
        $skin->setWeapon("Rifle");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_famas_cu_famas_holo_ocean_light_large.e9efee74629f50aab0110ae3fc6a07aabac679e0.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

## PINK 40
        $skin = new Skin();
        $skin->setName("Desert Eagle | Fennec");
        $skin->setWeapon("Pistol");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_deagle_gs_deagle_fennec_light_large.92dbda73edcc6eb6022f1f0248cb19063d7107aa.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

## PINK 41
        $skin = new Skin();
        $skin->setName("UMP-45 | Fade");
        $skin->setWeapon("SMG");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_ump45_aa_fade_ump_light_large.8f6cd56e5075505e9cbda97e72ba49837a17b8f7.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

## PINK 42
        $skin = new Skin();
        $skin->setName("MAC-10 | Propaganda");
        $skin->setWeapon("SMG");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_mac10_cu_mac10_propaganda_light_large.d8a065b191f3df86a7e2e25d4349790ed56e0593.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

## PINK 43
        $skin = new Skin();
        $skin->setName("M4A1-S | Blue Smoke");
        $skin->setWeapon("Rifle");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_m4a1_silencer_am_m4a1s_bluesmoke_light_large.20c39cd69587cfed699f1e1ebb05f4dc735e06d6.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

## PINK 44
        $skin = new Skin();
        $skin->setName("M4A1-S | Silence");
        $skin->setWeapon("Rifle");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_m4a1_silencer_cu_m4a1-s_silence_light_large.e48d06783e5c6c99b2f65d6c82891ce9739f0181.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

## PINK 45
        $skin = new Skin();
        $skin->setName("M4A1-S | Hot Rod");
        $skin->setWeapon("Rifle");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_m4a1_silencer_an_red_m4a1s_light_large.ec59e9b09e1e9f46af18dea65ee90e5bdfe9ebb1.png");
        $skin->setRarity("Pink");
        $manager->persist($skin);

        ## PURPLE 1
        $skin = new Skin();
        $skin->setName("Desert Eagle | Flames");
        $skin->setWeapon("Pistol");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_deagle_aa_flames_light_large.dd140c3b359c16ccd8e918ca6ad0b2628151fe1c.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

## PURPLE 2
        $skin = new Skin();
        $skin->setName("Glock-18 | Brass");
        $skin->setWeapon("Pistol");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_glock_aq_brass_light_large.c9fbb8483ca7b5859fafc3c8fe495b3d396205dd.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

## PURPLE 3
        $skin = new Skin();
        $skin->setName("Glock-18 | Fade");
        $skin->setWeapon("Pistol");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_glock_aa_fade_light_large.61edcc69ff252d537a4dd14b016cbe826c26ae5b.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

## PURPLE 4
        $skin = new Skin();
        $skin->setName("MAG-7 | Nuclear Hot Orange");
        $skin->setWeapon("Shotgun");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_mag7_hy_nuclear_hotorange_light_large.35367773b8501fa045ad8c58387c6f48fc848045.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

## PURPLE 5
        $skin = new Skin();
        $skin->setName("AUG | Circuit Board Orange");
        $skin->setWeapon("Rifle");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_aug_am_circuitboard_orange_light_large.da9f7304f48f9f02cdc452bf7761452f8fec6bc2.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

## PURPLE 6
        $skin = new Skin();
        $skin->setName("Desert Eagle | Seastorm Blood");
        $skin->setWeapon("Pistol");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_deagle_am_seastorm_blood_light_large.1e92a7e19fde014e5a70832a93b440e0c036d596.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

## PURPLE 7
        $skin = new Skin();
        $skin->setName("M4A1-S | Icarus");
        $skin->setWeapon("Rifle");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_m4a1_silencer_hy_icarus_light_large.4af0a9b1122471816242601013d478ade6a0697b.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

## PURPLE 8
        $skin = new Skin();
        $skin->setName("Galil AR | Cerberus");
        $skin->setWeapon("Rifle");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_galilar_cu_cerbrus_galil_light_large.761250f955c66cbb100400e2fc1459ce74320282.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

## PURPLE 9
        $skin = new Skin();
        $skin->setName("FAMAS | Nuclear Skulls");
        $skin->setWeapon("Rifle");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_famas_am_nuclear_skulls2_famas_light_large.ec9774f3b2a03f5411321dba792b05f19096547c.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

## PURPLE 10
        $skin = new Skin();
        $skin->setName("AK-47 | Green Leather");
        $skin->setWeapon("Rifle");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_ak47_cu_green_leather_ak47_light_large.9622f0d289d98aa50238c0c956631b73bc3171ed.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

## PURPLE 11
        $skin = new Skin();
        $skin->setName("Deagle | Pilot");
        $skin->setWeapon("Pistol");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_deagle_aq_pilot_deagle_light_large.60b0e755ef14311a82f5f35928ad18dbb6ae2a86.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

## PURPLE 12
        $skin = new Skin();
        $skin->setName("AWP | DDPAT Pink");
        $skin->setWeapon("Sniper");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_awp_hy_ddpat_pink_light_large.a00bebead467a7106062058982a1f8651cf663bc.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

## PURPLE 13
        $skin = new Skin();
        $skin->setName("AK-47 | Pinstripe");
        $skin->setWeapon("Rifle");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_ak47_cu_pinstripe_ak47_light_large.2123421a26fbe673eea7c0238c7441a83b97aa17.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

## PURPLE 14
        $skin = new Skin();
        $skin->setName("M4A1-S | Orange Accents");
        $skin->setWeapon("Rifle");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_m4a1_silencer_so_orange_accents_light_large.625f58cdc5641f440ccf2fe866c3152f5803d1f2.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

## PURPLE 15
        $skin = new Skin();
        $skin->setName("AWP | Snakeskin");
        $skin->setWeapon("Sniper");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_awp_hy_snakeskin_light_large.e6addbb49a7024f800a35c9e081402a2c8631028.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

## PURPLE 16
        $skin = new Skin();
        $skin->setName("Glock-18 | Money");
        $skin->setWeapon("Pistol");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_glock_cu_money_glock_light_large.9866d8ea7d9b5c569377aef5fb19bbc74ea4058d.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

## PURPLE 17
        $skin = new Skin();
        $skin->setName("UMP-45 | Crime Scene");
        $skin->setWeapon("SMG");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_ump45_cu_ump_crime_scene_light_large.db37d99efad4621d4b3232bfc0fa8d04b8a6b8e9.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

## PURPLE 18
        $skin = new Skin();
        $skin->setName("Galil AR | Phoenix Tags Purple");
        $skin->setWeapon("Rifle");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_galilar_sp_phoenix_tags_purple_light_large.6b71292ab21580860b1dd716c5ce956bc99132ec.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

## PURPLE 19
        $skin = new Skin();
        $skin->setName("MAC-10 | Gold Brick");
        $skin->setWeapon("SMG");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_mac10_am_gold_brick_light_large.3583c29af715c4700176149b3866c35dcc78d61e.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

## PURPLE 20
        $skin = new Skin();
        $skin->setName("USP-S | Ancient Bright");
        $skin->setWeapon("Pistol");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_usp_silencer_sp_ancient_bright_light_large.794efdc565345a758d9a6fd673db4a42e01d59c8.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

## PURPLE 21
        $skin = new Skin();
        $skin->setName("AUG | Bloom Blue");
        $skin->setWeapon("Rifle");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_aug_am_bloom_blue_light_large.02cb11a89ee5a7f3d39fbec15757eba34691e526.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

## PURPLE 22
        $skin = new Skin();
        $skin->setName("Glock-18 | Leaf Blue");
        $skin->setWeapon("Pistol");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_glock_hy_leaf_blue_light_large.1b017cc8d4594d924537f9928db4253ff628284c.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

## PURPLE 23
        $skin = new Skin();
        $skin->setName("MP9 | Stained Glass");
        $skin->setWeapon("SMG");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_mp9_am_stained_glass_light_large.24d1cb9e7a99e9b0e5663a245d65b56c42f36a0b.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

## PURPLE 24
        $skin = new Skin();
        $skin->setName("MAC-10 | Ren Red");
        $skin->setWeapon("SMG");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_mac10_am_ren_red_light_large.985e0a9b70dc43f90bfb6e9ce28398565396d633.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

## PURPLE 25
        $skin = new Skin();
        $skin->setName("AK-47 | Mesh Safety Orange");
        $skin->setWeapon("Rifle");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_ak47_hy_mesh_safetyorange_light_large.f4ee68bc3bbd972ded65ec36b66259199b7fafb7.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

## PURPLE 26
        $skin = new Skin();
        $skin->setName("P250 | Checker");
        $skin->setWeapon("Pistol");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_p250_gs_p250_checker_light_large.ed544cb647f7bf4e4ccc103a0b687b562d2fb297.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

## PURPLE 27
        $skin = new Skin();
        $skin->setName("Glock-18 | Nuclear Skulls");
        $skin->setWeapon("Pistol");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_glock_am_nuclear_skulls_green_light_large.37c3765f928a0a002d283c0fa7f4f409f4fa9e82.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

## PURPLE 28
        $skin = new Skin();
        $skin->setName("MP7 | Fade");
        $skin->setWeapon("SMG");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_mp7_aa_fade_mp7_light_large.ed53795666c445f3b00a4968062514b3bb5dd166.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

## PURPLE 29
        $skin = new Skin();
        $skin->setName("P90 | Attack Vector");
        $skin->setWeapon("SMG");
        $skin->setImage("https://steamcommunity-a.akamaihd.net/economy/image/i0CoZ81Ui0m-9KwlBY1L_18myuGuq1wfhWSaZgMttyVfPaERSR0Wqmu7LAocGIGz3UqlXOLrxM-vMGmW8VNxu5Dx60noTyLhx8bf_jdk__2icZt7Kf-fC3Ov0bcmj-1gSCGn20QhtW_Vm9r8InmVbFJyDJMkE-IJsEOwm9G1Mu3jswSP2t1Hyy-s3yJXrnE8K5R_WCY/512fx384f");
        $skin->setRarity("Purple");
        $manager->persist($skin);

## PURPLE 30
        $skin = new Skin();
        $skin->setName("UMP-45 | Crimson Foil");
        $skin->setWeapon("SMG");
        $skin->setImage("https://steamcommunity-a.akamaihd.net/economy/image/i0CoZ81Ui0m-9KwlBY1L_18myuGuq1wfhWSaZgMttyVfPaERSR0Wqmu7LAocGIGz3UqlXOLrxM-vMGmW8VNxu5Dx60noTyLkk4a0qB1c_PGmV7d9L-KHMXKd0bojj-1gSCGn20V2tm_Sn9irdX3EZwUkA5B1R-IL5Ebsk9O2MOni4AKIgogUmH333SlXrnE8E6oIYXY/512fx384f");
        $skin->setRarity("Purple");
        $manager->persist($skin);

## PURPLE 31
        $skin = new Skin();
        $skin->setName("P250 | Vertigo Geo");
        $skin->setWeapon("Pistol");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_p250_aa_vertigogeo_neon_light_large.e1e7730f0d6716a372cda4b973f71cdbb7a074cd.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

## PURPLE 32
        $skin = new Skin();
        $skin->setName("M4A1 | Urban DDPat Red");
        $skin->setWeapon("Rifle");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_m4a1_hy_ddpat_urban_red_light_large.ecde1360b79a9d925495a523ee95eb9f4b4b17eb.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

## PURPLE 33
        $skin = new Skin();
        $skin->setName("MAC-10 | Oiled");
        $skin->setWeapon("SMG");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_mac10_aq_oiled_light_large.9d9de18ba0a4dc915e495c05b0d1419bd2cd7a02.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

## PURPLE 34
        $skin = new Skin();
        $skin->setName("AWP | Technowar RWB");
        $skin->setWeapon("Sniper");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_awp_hy_technowar_rwb_light_large.227b359d409d564be7675d8334cad89636e3bdda.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

## PURPLE 35
        $skin = new Skin();
        $skin->setName("AK-47 | Laminate Blue");
        $skin->setWeapon("Rifle");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_ak47_hy_ak47lam_blue_light_large.9f8ec5103efa5b7a0b3919a13b4de78e1bd612a0.png");
        $skin->setRarity("Purple");
        $manager->persist($skin);

## PURPLE 36
        $skin = new Skin();
        $skin->setName("AK-47 | Midnight Laminate");
        $skin->setWeapon("Rifle");
        $skin->setImage("https://steamcommunity-a.akamaihd.net/economy/image/i0CoZ81Ui0m-9KwlBY1L_18myuGuq1wfhWSaZgMttyVfPaERSR0Wqmu7LAocGIGz3UqlXOLrxM-vMGmW8VNxu5Dx60noTyLwlcK3wjFU6s2neq1pJeOQC2mE_v5jovFlSha_nBovp3PRnt36d36UOlUmCcF2TOZfsRC_ldW1ML625AbZ2dhHyn_7jSgauCtp_a9cBpVVSdXG/512fx384f");
        $skin->setRarity("Purple");
        $manager->persist($skin);

## PURPLE 37
        $skin = new Skin();
        $skin->setName("M4A1-S | Glitched Paint");
        $skin->setWeapon("Rifle");
        $skin->setImage("https://steamcommunity-a.akamaihd.net/economy/image/i0CoZ81Ui0m-9KwlBY1L_18myuGuq1wfhWSaZgMttyVfPaERSR0Wqmu7LAocGIGz3UqlXOLrxM-vMGmW8VNxu5Dx60noTyL8ypexwjFS4_ega6F_H_iHMWaS0vpkseJ9cD66mxkYvzSCkpu3dSnCPFJxXJZ2RrEP4Ri8k4a1Yu_j7w3e3okTzXr92ytA5ilrsroDUr1lpPMn2xt0Zg/512fx384f");
        $skin->setRarity("Purple");
        $manager->persist($skin);

## PURPLE 38
        $skin = new Skin();
        $skin->setName("M4A4 | Sheet Lightning");
        $skin->setWeapon("Rifle");
        $skin->setImage("https://steamcommunity-a.akamaihd.net/economy/image/i0CoZ81Ui0m-9KwlBY1L_18myuGuq1wfhWSaZgMttyVfPaERSR0Wqmu7LAocGIGz3UqlXOLrxM-vMGmW8VNxu5Dx60noTyL8ypexwjFL6s2iYaNlNP6aAGCvzedxuPUnSiuxw0x06mjUzt2teX2QPQQkXMQmR7EK4EG9mtyzNr62tlbb2YpHzTK-0H1YrMl7BA/512fx384f");
        $skin->setRarity("Purple");
        $manager->persist($skin);

## PURPLE 39
        $skin = new Skin();
        $skin->setName("M4A1-S | Liquidation");
        $skin->setWeapon("Rifle");
        $skin->setImage("https://steamcommunity-a.akamaihd.net/economy/image/i0CoZ81Ui0m-9KwlBY1L_18myuGuq1wfhWSaZgMttyVfPaERSR0Wqmu7LAocGIGz3UqlXOLrxM-vMGmW8VNxu5Dx60noTyL8ypexwjFS4_ega6F_H_3HDzaD_v9jueJicCW6hAgutzyRk4D3HifOOV5kFJtwQLQCshW4kYazNOngsQGMj4tAyXj8iy1N7CxqsulQVqt0-aaFhwrfcepqI4yC_kU/512fx384f");
        $skin->setRarity("Purple");
        $manager->persist($skin);

## PURPLE 40
        $skin = new Skin();
        $skin->setName("Glock-18 | Block-18");
        $skin->setWeapon("Pistol");
        $skin->setImage("https://steamcommunity-a.akamaihd.net/economy/image/i0CoZ81Ui0m-9KwlBY1L_18myuGuq1wfhWSaZgMttyVfPaERSR0Wqmu7LAocGIGz3UqlXOLrxM-vMGmW8VNxu5Dx60noTyL2kpnj9h1c4_2tY5tvMvmQBVidzuByouhoQRa_nBovp3PXzov9cyjDbwckXMMkF7IIthOwwNDmY-rq4AzfjItMyH_9iC0YuC04_a9cBk5_kH3q/512fx384f");
        $skin->setRarity("Purple");
        $manager->persist($skin);

        ## BLUE 1
        $skin = new Skin();
        $skin->setName("Bizon | Hunter Modern");
        $skin->setWeapon("SMG");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_bizon_hy_hunter_modern_light_large.04891176bf0284ba4f8002c2c32445cbde50a8c6.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

## BLUE 2
        $skin = new Skin();
        $skin->setName("P90 | Mesh Glacier");
        $skin->setWeapon("SMG");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_p90_sp_mesh_glacier_light_large.742539900d5186f68defb5fac7e6a82771c302dd.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

## BLUE 3
        $skin = new Skin();
        $skin->setName("Tec-9 | Ossify");
        $skin->setWeapon("Pistol");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_tec9_am_ossify_light_large.29b1e40ecb5781ee6f47b460d3372b5c6601d768.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

## BLUE 4
        $skin = new Skin();
        $skin->setName("FAMAS | Hot and Cold");
        $skin->setWeapon("Rifle");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_famas_sp_mesh_hot_and_cold_light_large.c93a700bb3cf4d14241d3c837569b571685b0b29.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

## BLUE 5
        $skin = new Skin();
        $skin->setName("MP7 | Navy");
        $skin->setWeapon("SMG");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_mp7_an_navy_light_large.7b705336c3ee472db933931597f0ab191217b3dc.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

## BLUE 6
        $skin = new Skin();
        $skin->setName("P90 | Mesh Hot and Cold");
        $skin->setWeapon("SMG");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_p90_sp_mesh_hot_and_cold_light_large.b1e759ec76815883bf3e293215e3858eaa0763b1.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

## BLUE 7
        $skin = new Skin();
        $skin->setName("MAC-10 | Fade Metallic");
        $skin->setWeapon("SMG");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_mac10_aa_fade_metallic_light_large.1af4a93ef5fee1f1510d364f54d1a730474860ef.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

## BLUE 8
        $skin = new Skin();
        $skin->setName("M4A1-S | Varicamo");
        $skin->setWeapon("Rifle");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_m4a1_silencer_hy_varicamo_light_large.794803daec1d6d6cd2c47d8e8520d9f5f0b1fc1b.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

## BLUE 9
        $skin = new Skin();
        $skin->setName("Desert Eagle | Varicamo Urban");
        $skin->setWeapon("Pistol");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_deagle_hy_varicamo_urban_light_large.a9791d0046206f88085f2d0850ec577c6f535a47.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

## BLUE 10
        $skin = new Skin();
        $skin->setName("AUG | Navy Bravo");
        $skin->setWeapon("Rifle");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_aug_an_navy_bravo_light_large.8057388b1d777096c036f1b2d8ba9ce15103678d.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

## BLUE 11
        $skin = new Skin();
        $skin->setName("AUG | Red");
        $skin->setWeapon("Rifle");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_aug_an_red_light_large.9adb894f02aff778fff9188a24eea1f0c8b66685.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

## BLUE 12
        $skin = new Skin();
        $skin->setName("AWP | Snake");
        $skin->setWeapon("Sniper");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_awp_sp_snake_light_large.c0b327d960af85c987bed944287935fb4b6a780a.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

## BLUE 13
        $skin = new Skin();
        $skin->setName("Nova | Hunter Blaze Orange");
        $skin->setWeapon("Shotgun");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_nova_hy_hunter_blaze_orange_light_large.3aa81203583739ae361787f625976dee6b7a1f25.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

## BLUE 14
        $skin = new Skin();
        $skin->setName("MP7 | Whiteout");
        $skin->setWeapon("SMG");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_mp7_so_whiteout_light_large.1f27273c189c19b42567bdd44ffc3e5be70ea3a4.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

## BLUE 15
        $skin = new Skin();
        $skin->setName("AK-47 | Laminate BW");
        $skin->setWeapon("Rifle");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_ak47_hy_ak47lam_bw_light_large.c504cab278a4955e92255ee2022340be2d0982a4.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

## BLUE 16
        $skin = new Skin();
        $skin->setName("M4A1 | Nuke Stripe Orange");
        $skin->setWeapon("Rifle");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_m4a1_sp_nukestripe_orange_light_large.deb3995ec0bd7021cf33ca089f1d889fb92aba94.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

## BLUE 17
        $skin = new Skin();
        $skin->setName("AUG | Copperhead");
        $skin->setWeapon("Rifle");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_aug_hy_copperhead_light_large.166fd555b0075feb698783999d906c4529d2d631.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

## BLUE 18
        $skin = new Skin();
        $skin->setName("MP7 | Varicamo Red");
        $skin->setWeapon("SMG");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_mp7_hy_varicamo_red_light_large.7110895d0ad1626929f361598b7f201a5ef3701a.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

## BLUE 19
        $skin = new Skin();
        $skin->setName("Glock-18 | Nuclear Pattern1");
        $skin->setWeapon("Pistol");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_glock_am_nuclear_pattern1_glock_light_large.01e91d2930e04d43215becb90447b2ebec1cb8d9.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

## BLUE 20
        $skin = new Skin();
        $skin->setName("MP9 | Nuclear Pattern2");
        $skin->setWeapon("SMG");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_mp9_hy_nuclear_pattern2_mp9_light_large.d5f2b29c15286ea4c63cd60061d1073ec7e84087.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

## BLUE 21
        $skin = new Skin();
        $skin->setName("Tec-9 | Nuclear Skulls 5");
        $skin->setWeapon("Pistol");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_tec9_hy_nuclear_skulls5_tec9_light_large.d83d7de4c10dbc5fae925a4cb531ca7a8deef3d1.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

## BLUE 22
        $skin = new Skin();
        $skin->setName("MP9 | Metal Inlay");
        $skin->setWeapon("SMG");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_mp9_am_metal_inlay_light_large.a49681fb3a39bd378051dd22ff9f988fd831d41f.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

## BLUE 23
        $skin = new Skin();
        $skin->setName("USP-S | Luggage");
        $skin->setWeapon("Pistol");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_usp_silencer_cu_luggage_usp-s_light_large.3adca3c85f5ae2b083489a1059e1254417ff73c8.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

## BLUE 24
        $skin = new Skin();
        $skin->setName("SSG 08 | Marker");
        $skin->setWeapon("Sniper");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_ssg08_hy_ssg08_marker_light_large.318454c8676dc6d72ad1b6e343e661d9831645fb.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

## BLUE 25
        $skin = new Skin();
        $skin->setName("Desert Eagle | Crystallized Dark");
        $skin->setWeapon("Pistol");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_deagle_am_crystallized_dark_light_large.2d7d753a893ec3f0a470af9690aa64dcecd7146f.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

## BLUE 26
        $skin = new Skin();
        $skin->setName("MP9 | Red");
        $skin->setWeapon("SMG");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_mp9_an_red_light_large.051bb03c037d5218c15c2b9f9797b21b5d0744a8.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

## BLUE 27
        $skin = new Skin();
        $skin->setName("USP-S | Varicamo Night");
        $skin->setWeapon("Pistol");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_usp_silencer_hy_varicamo_night_light_large.df1cac3f27ea81237acbc9d56137f5e3ddf072d5.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

## BLUE 28
        $skin = new Skin();
        $skin->setName("Glock-18 | Red");
        $skin->setWeapon("Pistol");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_glock_so_red_light_large.17b18a34a4d840905587e918a8500576e91b0cb9.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

## BLUE 29
        $skin = new Skin();
        $skin->setName("SSG 08 | Fade Grassland");
        $skin->setWeapon("Sniper");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_ssg08_aa_fade_grassland_light_large.82950af31c177d14983665459ddee77f63379f4d.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

## BLUE 30
        $skin = new Skin();
        $skin->setName("UMP-45 | Flames");
        $skin->setWeapon("SMG");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_ump45_aa_flames_light_large.03387f4a0a4ac6fe60437ec998e93de0b39e9b8b.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

## BLUE 31
        $skin = new Skin();
        $skin->setName("MAC-10 | Knots Brown");
        $skin->setWeapon("SMG");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_mac10_am_knots_brown_light_large.c968468f0f9fc526f7a12dd8a7f5ebd7fcc24819.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

## BLUE 32
        $skin = new Skin();
        $skin->setName("FAMAS | Palm Sunset");
        $skin->setWeapon("Rifle");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_famas_sp_palm_sunset_light_large.924bca1ce6c9034d6963c81c59fa72a2a4b45a07.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

## BLUE 33
        $skin = new Skin();
        $skin->setName("MP7 | Bud Green");
        $skin->setWeapon("SMG");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_mp7_sp_bud_green_light_large.9b06527d579a047b676e49001fa16b39208f9149.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

## BLUE 34
        $skin = new Skin();
        $skin->setName("UMP-45 | Bloom Red");
        $skin->setWeapon("SMG");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_ump45_hy_bloom_red_light_large.c2f9856966873a344ab366cbf13a6fc6bf0081fc.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

## BLUE 35
        $skin = new Skin();
        $skin->setName("M4A1 | Red Hex");
        $skin->setWeapon("Rifle");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_m4a1_hy_red_hex_light_large.cd2153af94a302c0293620289716a29d9fbfbeca.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

## BLUE 36
        $skin = new Skin();
        $skin->setName("USP-S | Mesh Safety Red");
        $skin->setWeapon("Pistol");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_usp_silencer_sp_mesh_safetyred_light_large.2236c5b787e251c103ddf44209b4b7731b3d9a43.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

## BLUE 37
        $skin = new Skin();
        $skin->setName("P90 | Blueprint Aqua");
        $skin->setWeapon("SMG");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_p90_hy_blueprint_aqua_light_large.35f86b3da01a31539d5a592958c96356f63d1675.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

## BLUE 38
        $skin = new Skin();
        $skin->setName("Galil AR | Geometric Steps");
        $skin->setWeapon("Rifle");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_galilar_am_geometric_steps_light_large.fd64d3b26b97da3c03ab009e91d3f53c95e86cc0.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

## BLUE 39
        $skin = new Skin();
        $skin->setName("MP9 | Mirage Flowers Metallic");
        $skin->setWeapon("SMG");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_mp9_am_mirage_flowers_metalic_light_large.19bdfea08b854122c4e7e71852bddda9a59ed3cd.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

## BLUE 40
        $skin = new Skin();
        $skin->setName("UMP-45 | Bloom Blue");
        $skin->setWeapon("SMG");
        $skin->setImage("https://steamcdn-a.akamaihd.net/apps/730/icons/econ/default_generated/weapon_ump45_hy_bloom_blue_light_large.0dca4cee1f2a673e5e4a8b4b4f2a1cbb16677c6e.png");
        $skin->setRarity("Blue");
        $manager->persist($skin);

        $manager->flush();
    }
}
