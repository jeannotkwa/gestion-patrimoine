<?php

namespace App\Entity;

use ApiPlatform\Core\Annotation\ApiResource;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: 'App\Repository\LocataireRepository')]
#[ApiResource(
    normalizationContext: ['groups' => ['locataire:read']],
    denormalizationContext: ['groups' => ['locataire:write']]
)]
class Locataire
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    #[Groups(['locataire:read', 'contrat:read'])]
    private ?int $id = null;

    #[ORM\OneToOne(targetEntity: Personne::class, cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull]
    #[Groups(['locataire:read', 'locataire:write', 'contrat:read'])]
    private Personne $personne;

    #[ORM\Column(type: 'string', length: 20, nullable: true)]
    #[Groups(['locataire:read', 'locataire:write', 'contrat:read'])]
    private ?string $typeLocataire = null; // 'particulier', 'professionnel', 'colocataire'

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    #[Groups(['locataire:read', 'locataire:write'])]
    private ?string $nomEmployeur = null;

    #[ORM\Column(type: 'string', length: 50, nullable: true)]
    #[Groups(['locataire:read', 'locataire:write'])]
    private ?string $siretEmployeur = null;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2, nullable: true)]
    #[Groups(['locataire:read', 'locataire:write'])]
    private ?string $salaireMensuel = null;

    #[ORM\Column(type: 'string', length: 20, nullable: true)]
    #[Groups(['locataire:read', 'locataire:write'])]
    private ?string $situationFamiliale = null; // 'celibataire', 'marie', 'divorce', 'veuf', 'pacs'

    #[ORM\Column(type: 'integer', nullable: true)]
    #[Groups(['locataire:read', 'locataire:write'])]
    private ?int $nombreEnfants = null;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    #[Groups(['locataire:read', 'locataire:write'])]
    private ?string $garantNom = null;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    #[Groups(['locataire:read', 'locataire:write'])]
    private ?string $garantTelephone = null;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    #[Groups(['locataire:read', 'locataire:write'])]
    private ?string $garantEmail = null;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2, nullable: true)]
    #[Groups(['locataire:read', 'locataire:write'])]
    private ?string $garantRevenuMensuel = null;

    #[ORM\Column(type: 'datetime')]
    #[Groups(['locataire:read'])]
    private \DateTimeInterface $createdAt;

    #[ORM\Column(type: 'datetime', nullable: true)]
    #[Groups(['locataire:read'])]
    private ?\DateTimeInterface $updatedAt = null;

    public function __construct()
    {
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

    public function getTypeLocataire(): ?string
    {
        return $this->typeLocataire;
    }

    public function setTypeLocataire(?string $typeLocataire): self
    {
        $this->typeLocataire = $typeLocataire;
        return $this;
    }

    public function getNomEmployeur(): ?string
    {
        return $this->nomEmployeur;
    }

    public function setNomEmployeur(?string $nomEmployeur): self
    {
        $this->nomEmployeur = $nomEmployeur;
        return $this;
    }

    public function getSiretEmployeur(): ?string
    {
        return $this->siretEmployeur;
    }

    public function setSiretEmployeur(?string $siretEmployeur): self
    {
        $this->siretEmployeur = $siretEmployeur;
        return $this;
    }

    public function getSalaireMensuel(): ?string
    {
        return $this->salaireMensuel;
    }

    public function setSalaireMensuel(?string $salaireMensuel): self
    {
        $this->salaireMensuel = $salaireMensuel;
        return $this;
    }

    public function getSituationFamiliale(): ?string
    {
        return $this->situationFamiliale;
    }

    public function setSituationFamiliale(?string $situationFamiliale): self
    {
        $this->situationFamiliale = $situationFamiliale;
        return $this;
    }

    public function getNombreEnfants(): ?int
    {
        return $this->nombreEnfants;
    }

    public function setNombreEnfants(?int $nombreEnfants): self
    {
        $this->nombreEnfants = $nombreEnfants;
        return $this;
    }

    public function getGarantNom(): ?string
    {
        return $this->garantNom;
    }

    public function setGarantNom(?string $garantNom): self
    {
        $this->garantNom = $garantNom;
        return $this;
    }

    public function getGarantTelephone(): ?string
    {
        return $this->garantTelephone;
    }

    public function setGarantTelephone(?string $garantTelephone): self
    {
        $this->garantTelephone = $garantTelephone;
        return $this;
    }

    public function getGarantEmail(): ?string
    {
        return $this->garantEmail;
    }

    public function setGarantEmail(?string $garantEmail): self
    {
        $this->garantEmail = $garantEmail;
        return $this;
    }

    public function getGarantRevenuMensuel(): ?string
    {
        return $this->garantRevenuMensuel;
    }

    public function setGarantRevenuMensuel(?string $garantRevenuMensuel): self
    {
        $this->garantRevenuMensuel = $garantRevenuMensuel;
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
        return $this->personne->getNomComplet();
    }
}
