<?php

namespace App\Entity;

use App\Repository\SkinRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SkinRepository::class)]
class Skin
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column(length: 255)]
    private ?string $weapon = null;

    #[ORM\Column(length: 512)]
    private ?string $image = null;

    /**
     * @var Collection<int, SkinVariant>
     */
    #[ORM\OneToMany(targetEntity: SkinVariant::class, mappedBy: 'skin')]
    private Collection $skinVariants;

    #[ORM\Column(length: 50)]
    private ?string $rarity = null;

    public function __construct()
    {
        $this->skinVariants = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getWeapon(): ?string
    {
        return $this->weapon;
    }

    public function setWeapon(string $weapon): static
    {
        $this->weapon = $weapon;

        return $this;
    }

    public function getImage(): ?string
    {
        return $this->image;
    }

    public function setImage(string $image): static
    {
        $this->image = $image;

        return $this;
    }

    /**
     * @return Collection<int, SkinVariant>
     */
    public function getSkinVariants(): Collection
    {
        return $this->skinVariants;
    }

    public function addSkinVariant(SkinVariant $skinVariant): static
    {
        if (!$this->skinVariants->contains($skinVariant)) {
            $this->skinVariants->add($skinVariant);
            $skinVariant->setSkin($this);
        }

        return $this;
    }

    public function removeSkinVariant(SkinVariant $skinVariant): static
    {
        if ($this->skinVariants->removeElement($skinVariant)) {
            // set the owning side to null (unless already changed)
            if ($skinVariant->getSkin() === $this) {
                $skinVariant->setSkin(null);
            }
        }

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
}
