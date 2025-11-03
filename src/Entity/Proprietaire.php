<?php

namespace App\Entity;

use ApiPlatform\Core\Annotation\ApiResource;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: 'App\Repository\ProprietaireRepository')]
#[ApiResource(
    normalizationContext: ['groups' => ['proprietaire:read']],
    denormalizationContext: ['groups' => ['proprietaire:write']]
)]
class Proprietaire
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    #[Groups(['proprietaire:read', 'bien:read'])]
    private ?int $id = null;

    #[ORM\OneToOne(targetEntity: Personne::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull]
    #[Groups(['proprietaire:read', 'proprietaire:write', 'bien:read'])]
    private Personne $personne;

    #[ORM\Column(type: 'string', length: 20, nullable: true)]
    #[Groups(['proprietaire:read', 'proprietaire:write', 'bien:read'])]
    private ?string $typePropriete = null; // 'individuel', 'indivision', 'sci', 'scp'

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2, nullable: true)]
    #[Groups(['proprietaire:read', 'proprietaire:write'])]
    private ?string $pourcentagePossession = null;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    #[Groups(['proprietaire:read', 'proprietaire:write'])]
    private ?string $nomSociete = null;

    #[ORM\Column(type: 'string', length: 50, nullable: true)]
    #[Groups(['proprietaire:read', 'proprietaire:write'])]
    private ?string $siret = null;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    #[Groups(['proprietaire:read', 'proprietaire:write'])]
    private ?string $adresseSociete = null;

    #[ORM\ManyToMany(targetEntity: Bien::class, mappedBy: 'proprietaires')]
    #[Groups(['proprietaire:read'])]
    private Collection $biens;

    #[ORM\Column(type: 'datetime')]
    #[Groups(['proprietaire:read'])]
    private \DateTimeInterface $createdAt;

    #[ORM\Column(type: 'datetime', nullable: true)]
    #[Groups(['proprietaire:read'])]
    private ?\DateTimeInterface $updatedAt = null;

    public function __construct()
    {
        $this->biens = new ArrayCollection();
        $this->createdAt = new \DateTime();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPersonne(): Personne
    {
        return $this->personne;
    }

    public function setPersonne(Personne $personne): self
    {
        $this->personne = $personne;
        return $this;
    }

    public function getTypePropriete(): ?string
    {
        return $this->typePropriete;
    }

    public function setTypePropriete(?string $typePropriete): self
    {
        $this->typePropriete = $typePropriete;
        return $this;
    }

    public function getPourcentagePossession(): ?string
    {
        return $this->pourcentagePossession;
    }

    public function setPourcentagePossession(?string $pourcentagePossession): self
    {
        $this->pourcentagePossession = $pourcentagePossession;
        return $this;
    }

    public function getNomSociete(): ?string
    {
        return $this->nomSociete;
    }

    public function setNomSociete(?string $nomSociete): self
    {
        $this->nomSociete = $nomSociete;
        return $this;
    }

    public function getSiret(): ?string
    {
        return $this->siret;
    }

    public function setSiret(?string $siret): self
    {
        $this->siret = $siret;
        return $this;
    }

    public function getAdresseSociete(): ?string
    {
        return $this->adresseSociete;
    }

    public function setAdresseSociete(?string $adresseSociete): self
    {
        $this->adresseSociete = $adresseSociete;
        return $this;
    }

    public function getCreatedAt(): \DateTimeInterface
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeInterface $createdAt): self
    {
        $this->createdAt = $createdAt;
        return $this;
    }

    public function getUpdatedAt(): ?\DateTimeInterface
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(?\DateTimeInterface $updatedAt): self
    {
        $this->updatedAt = $updatedAt;
        return $this;
    }

    #[ORM\PreUpdate]
    public function preUpdate(): void
    {
        $this->updatedAt = new \DateTime();
    }

    public function getNomComplet(): string
    {
        if ($this->nomSociete) {
            return $this->nomSociete;
        }
        return $this->personne->getNomComplet();
    }

    /**
     * @return Collection|Bien[]
     */
    public function getBiens(): Collection
    {
        return $this->biens;
    }

    public function addBien(Bien $bien): self
    {
        if (!$this->biens->contains($bien)) {
            $this->biens[] = $bien;
            $bien->addProprietaire($this);
        }
        return $this;
    }

    public function removeBien(Bien $bien): self
    {
        if ($this->biens->removeElement($bien)) {
            $bien->removeProprietaire($this);
        }
        return $this;
    }
}
