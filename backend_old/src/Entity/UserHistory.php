<?php

namespace App\Entity;

use App\Repository\UserHistoryRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: UserHistoryRepository::class)]
class UserHistory
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'userHistories')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $owner = null;

    #[ORM\ManyToOne(inversedBy: 'userHistories')]
    #[ORM\JoinColumn(nullable: false)]
    private ?SkinVariant $skinVariant = null;

    #[ORM\ManyToOne(inversedBy: 'userHistories')]
    private ?LootBox $lootBox = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    public function getId(): ?int
    {
        return $this->id;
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

    public function getSkinVariant(): ?SkinVariant
    {
        return $this->skinVariant;
    }

    public function setSkinVariant(?SkinVariant $skinVariant): static
    {
        $this->skinVariant = $skinVariant;

        return $this;
    }

    public function getLootBox(): ?LootBox
    {
        return $this->lootBox;
    }

    public function setLootBox(?LootBox $lootBox): static
    {
        $this->lootBox = $lootBox;

        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }
}
