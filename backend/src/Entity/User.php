<?php

namespace App\Entity;

use App\Repository\UserRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\Table(name: '`user`')]
#[ORM\UniqueConstraint(name: 'UNIQ_IDENTIFIER_EMAIL', fields: ['email'])]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 180)]
    private ?string $email = null;

    /**
     * @var list<string> The user roles
     */
    #[ORM\Column]
    private array $roles = [];

    /**
     * @var string The hashed password
     */
    #[ORM\Column]
    private ?string $password = null;

    #[ORM\Column(length: 50)]
    private ?string $username = null;

    #[ORM\Column(type: Types::FLOAT)]
    private ?float $balance = null;

    /**
     * @var Collection<int, SkinVariant>
     */
    #[ORM\OneToMany(targetEntity: SkinVariant::class, mappedBy: 'owner')]
    private Collection $skinVariants;

    /**
     * @var Collection<int, LootBox>
     */
    #[ORM\OneToMany(targetEntity: LootBox::class, mappedBy: 'creator')]
    private Collection $lootBoxes;

    /**
     * @var Collection<int, Transaction>
     */
    #[ORM\OneToMany(targetEntity: Transaction::class, mappedBy: 'owner')]
    private Collection $transactions;

    /**
     * @var Collection<int, UserHistory>
     */
    #[ORM\OneToMany(targetEntity: UserHistory::class, mappedBy: 'owner')]
    private Collection $userHistories;

    public function __construct()
    {
        $this->skinVariants = new ArrayCollection();
        $this->lootBoxes = new ArrayCollection();
        $this->transactions = new ArrayCollection();
        $this->userHistories = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;
        return $this;
    }

    public function getUserIdentifier(): string
    {
        return (string) $this->email;
    }

    public function getRoles(): array
    {
        $roles = $this->roles;
        $roles[] = 'ROLE_USER';
        return array_unique($roles);
    }

    public function setRoles(array $roles): static
    {
        $this->roles = $roles;
        return $this;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;
        return $this;
    }

    public function __serialize(): array
    {
        $data = (array) $this;
        $data["\0".self::class."\0password"] = hash('crc32c', $this->password);
        return $data;
    }

    #[\Deprecated]
    public function eraseCredentials(): void
    {
        // @deprecated
    }

    public function getUsername(): ?string
    {
        return $this->username;
    }

    public function setUsername(string $username): static
    {
        $this->username = $username;
        return $this;
    }

    public function getBalance(): ?float
    {
        return $this->balance;
    }

    public function setBalance(float $balance): static
    {
        $this->balance = $balance;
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
            $skinVariant->setOwner($this);
        }
        return $this;
    }

    public function removeSkinVariant(SkinVariant $skinVariant): static
    {
        if ($this->skinVariants->removeElement($skinVariant)) {
            if ($skinVariant->getOwner() === $this) {
                $skinVariant->setOwner(null);
            }
        }
        return $this;
    }

    /**
     * @return Collection<int, LootBox>
     */
    public function getLootBoxes(): Collection
    {
        return $this->lootBoxes;
    }

    public function addLootBox(LootBox $lootBox): static
    {
        if (!$this->lootBoxes->contains($lootBox)) {
            $this->lootBoxes->add($lootBox);
            $lootBox->setCreator($this);
        }

        return $this;
    }

    public function removeLootBox(LootBox $lootBox): static
    {
        if ($this->lootBoxes->removeElement($lootBox)) {
            // set the owning side to null (unless already changed)
            if ($lootBox->getCreator() === $this) {
                $lootBox->setCreator(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Transaction>
     */
    public function getTransactions(): Collection
    {
        return $this->transactions;
    }

    public function addTransaction(Transaction $transaction): static
    {
        if (!$this->transactions->contains($transaction)) {
            $this->transactions->add($transaction);
            $transaction->setOwner($this);
        }

        return $this;
    }

    public function removeTransaction(Transaction $transaction): static
    {
        if ($this->transactions->removeElement($transaction)) {
            // set the owning side to null (unless already changed)
            if ($transaction->getOwner() === $this) {
                $transaction->setOwner(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, UserHistory>
     */
    public function getUserHistories(): Collection
    {
        return $this->userHistories;
    }

    public function addUserHistory(UserHistory $userHistory): static
    {
        if (!$this->userHistories->contains($userHistory)) {
            $this->userHistories->add($userHistory);
            $userHistory->setOwner($this);
        }

        return $this;
    }

    public function removeUserHistory(UserHistory $userHistory): static
    {
        if ($this->userHistories->removeElement($userHistory)) {
            // set the owning side to null (unless already changed)
            if ($userHistory->getOwner() === $this) {
                $userHistory->setOwner(null);
            }
        }

        return $this;
    }
}
