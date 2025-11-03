<?php

namespace App\Entity;

use ApiPlatform\Core\Annotation\ApiResource;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: 'App\Repository\PersonneRepository')]
#[ApiResource(
    normalizationContext: ['groups' => ['personne:read']],
    denormalizationContext: ['groups' => ['personne:write']]
)]
class Personne
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    #[Groups(['personne:read', 'bien:read', 'contrat:read', 'proprietaire:read', 'locataire:read'])]
    private ?int $id = null;

    #[ORM\Column(type: 'string', length: 255)]
    #[Assert\NotBlank]
    #[Groups(['personne:read', 'personne:write', 'bien:read', 'contrat:read', 'proprietaire:read', 'locataire:read'])]
    private string $nom;

    #[ORM\Column(type: 'string', length: 255)]
    #[Assert\NotBlank]
    #[Groups(['personne:read', 'personne:write', 'bien:read', 'contrat:read', 'proprietaire:read', 'locataire:read'])]
    private string $prenom;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    #[Assert\Email]
    #[Groups(['personne:read', 'personne:write', 'bien:read', 'contrat:read', 'proprietaire:read', 'locataire:read'])]
    private ?string $email = null;

    #[ORM\Column(type: 'string', length: 20, nullable: true)]
    #[Groups(['personne:read', 'personne:write', 'bien:read', 'contrat:read', 'proprietaire:read', 'locataire:read'])]
    private ?string $telephone = null;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    #[Groups(['personne:read', 'personne:write', 'bien:read', 'contrat:read', 'proprietaire:read', 'locataire:read'])]
    private ?string $adresse = null;

    #[ORM\Column(type: 'string', length: 10, nullable: true)]
    #[Groups(['personne:read', 'personne:write', 'bien:read', 'contrat:read', 'proprietaire:read', 'locataire:read'])]
    private ?string $codePostal = null;

    #[ORM\Column(type: 'string', length: 100, nullable: true)]
    #[Groups(['personne:read', 'personne:write', 'bien:read', 'contrat:read', 'proprietaire:read', 'locataire:read'])]
    private ?string $ville = null;

    #[ORM\Column(type: 'string', length: 100, nullable: true)]
    #[Groups(['personne:read', 'personne:write', 'bien:read', 'contrat:read', 'proprietaire:read', 'locataire:read'])]
    private ?string $pays = null;

    #[ORM\Column(type: 'date', nullable: true)]
    #[Groups(['personne:read', 'personne:write'])]
    private ?\DateTimeInterface $dateNaissance = null;

    #[ORM\Column(type: 'string', length: 20, nullable: true)]
    #[Groups(['personne:read', 'personne:write'])]
    private ?string $numeroIdentite = null;

    #[ORM\Column(type: 'datetime')]
    #[Groups(['personne:read'])]
    private \DateTimeInterface $createdAt;

    #[ORM\Column(type: 'datetime', nullable: true)]
    #[Groups(['personne:read'])]
    private ?\DateTimeInterface $updatedAt = null;

    public function __construct()
    {
        $this->createdAt = new \DateTime();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function setNom(string $nom): self
    {
        $this->nom = $nom;
        return $this;
    }

    public function getPrenom(): string
    {
        return $this->prenom;
    }

    public function setPrenom(string $prenom): self
    {
        $this->prenom = $prenom;
        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): self
    {
        $this->email = $email;
        return $this;
    }

    public function getTelephone(): ?string
    {
        return $this->telephone;
    }

    public function setTelephone(?string $telephone): self
    {
        $this->telephone = $telephone;
        return $this;
    }

    public function getAdresse(): ?string
    {
        return $this->adresse;
    }

    public function setAdresse(?string $adresse): self
    {
        $this->adresse = $adresse;
        return $this;
    }

    public function getCodePostal(): ?string
    {
        return $this->codePostal;
    }

    public function setCodePostal(?string $codePostal): self
    {
        $this->codePostal = $codePostal;
        return $this;
    }

    public function getVille(): ?string
    {
        return $this->ville;
    }

    public function setVille(?string $ville): self
    {
        $this->ville = $ville;
        return $this;
    }

    public function getPays(): ?string
    {
        return $this->pays;
    }

    public function setPays(?string $pays): self
    {
        $this->pays = $pays;
        return $this;
    }

    public function getDateNaissance(): ?\DateTimeInterface
    {
        return $this->dateNaissance;
    }

    public function setDateNaissance(?\DateTimeInterface $dateNaissance): self
    {
        $this->dateNaissance = $dateNaissance;
        return $this;
    }

    public function getNumeroIdentite(): ?string
    {
        return $this->numeroIdentite;
    }

    public function setNumeroIdentite(?string $numeroIdentite): self
    {
        $this->numeroIdentite = $numeroIdentite;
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
        return $this->prenom . ' ' . $this->nom;
    }
}
