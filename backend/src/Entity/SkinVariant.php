<?php

namespace App\Entity;

use App\Repository\SkinVariantRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SkinVariantRepository::class)]
class SkinVariant
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'skinVariants')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Skin $skin = null;

    #[ORM\Column(length: 255)]
    private ?string $rarity = null;

    #[ORM\Column(length: 255)]
    private ?string $quality = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 5, scale: 2)]
    private ?string $price = null;

    #[ORM\Column]
    private ?int $stock = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 5, scale: 4)]
    private ?string $dropRate = null;

    #[ORM\ManyToOne(inversedBy: 'skinVariants')]
    private ?User $owner = null;

    #[ORM\Column]
    private ?bool $isOwned = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSkin(): ?Skin
    {
        return $this->skin;
    }

    public function setSkin(?Skin $skin): static
    {
        $this->skin = $skin;

        return $this;
    }

    public function getRarity(): ?string
    {
        return $this->rarity;
    }

    public function setRarity(string $rarity): static
    {
        $this->rarity = $rarity;

        return $this;
    }

    public function getQuality(): ?string
    {
        return $this->quality;
    }

    public function setQuality(string $quality): static
    {
        $this->quality = $quality;

        return $this;
    }

    public function getPrice(): ?string
    {
        return $this->price;
    }

    public function setPrice(string $price): static
    {
        $this->price = $price;

        return $this;
    }

    public function getStock(): ?int
    {
        return $this->stock;
    }

    public function setStock(int $stock): static
    {
        $this->stock = $stock;

        return $this;
    }

    public function getDropRate(): ?string
    {
        return $this->dropRate;
    }

    public function setDropRate(string $dropRate): static
    {
        $this->dropRate = $dropRate;

        return $this;
    }

    public function getOwner(): ?User
    {
        return $this->owner;
    }

    public function setOwner(?User $owner): static
    {
        $this->owner = $owner;

        return $this;
    }

    public function isOwned(): ?bool
    {
        return $this->isOwned;
    }

    public function setIsOwned(bool $isOwned): static
    {
        $this->isOwned = $isOwned;

        return $this;
    }
}
