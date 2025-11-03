<?php

namespace App\Entity;

use ApiPlatform\Core\Annotation\ApiResource;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: 'App\Repository\AgentRepository')]
#[ApiResource(
    normalizationContext: ['groups' => ['agent:read']],
    denormalizationContext: ['groups' => ['agent:write']]
)]
class Agent
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    #[Groups(['agent:read'])]
    private ?int $id = null;

    #[ORM\Column(type: 'string', length: 255)]
    #[Groups(['agent:read', 'agent:write'])]
    private string $nom;

    #[ORM\Column(type: 'string', length: 255)]
    #[Groups(['agent:read', 'agent:write'])]
    private string $prenom;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    #[Groups(['agent:read', 'agent:write'])]
    private ?string $email = null;

    #[ORM\Column(type: 'string', length: 20, nullable: true)]
    #[Groups(['agent:read', 'agent:write'])]
    private ?string $telephone = null;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    #[Groups(['agent:read', 'agent:write'])]
    private ?string $adresse = null;

    #[ORM\Column(type: 'string', length: 10, nullable: true)]
    #[Groups(['agent:read', 'agent:write'])]
    private ?string $codePostal = null;

    #[ORM\Column(type: 'string', length: 100, nullable: true)]
    #[Groups(['agent:read', 'agent:write'])]
    private ?string $ville = null;

    #[ORM\Column(type: 'string', length: 100, nullable: true)]
    #[Groups(['agent:read', 'agent:write'])]
    private ?string $pays = null;

    #[ORM\Column(type: 'string', length: 20, nullable: true)]
    #[Groups(['agent:read', 'agent:write'])]
    private ?string $numeroLicence = null;

    #[ORM\Column(type: 'text', nullable: true)]
    #[Groups(['agent:read', 'agent:write'])]
    private ?string $notes = null;

    #[ORM\Column(type: 'datetime')]
    #[Groups(['agent:read'])]
    private \DateTime $dateEmbauche;

    #[ORM\Column(type: 'string', length: 20, nullable: true)]
    #[Groups(['agent:read', 'agent:write'])]
    private ?string $statut = null; // 'actif', 'inactif', 'suspendu'

    #[ORM\OneToMany(mappedBy: 'agent', targetEntity: Bien::class)]
    #[Groups(['agent:read'])]
    private Collection $biens;

    #[ORM\Column(type: 'datetime')]
    #[Groups(['agent:read'])]
    private \DateTime $createdAt;

    #[ORM\Column(type: 'datetime')]
    #[Groups(['agent:read'])]
    private \DateTime $updatedAt;

    public function __construct()
    {
        $this->biens = new ArrayCollection();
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

    public function getNumeroLicence(): ?string
    {
        return $this->numeroLicence;
    }

    public function setNumeroLicence(?string $numeroLicence): self
    {
        $this->numeroLicence = $numeroLicence;
        return $this;
    }

    public function getNotes(): ?string
    {
        return $this->notes;
    }

    public function setNotes(?string $notes): self
    {
        $this->notes = $notes;
        return $this;
    }

    public function getDateEmbauche(): \DateTime
    {
        return $this->dateEmbauche;
    }

    public function setDateEmbauche(\DateTime $dateEmbauche): self
    {
        $this->dateEmbauche = $dateEmbauche;
        return $this;
    }

    public function getStatut(): ?string
    {
        return $this->statut;
    }

    public function setStatut(?string $statut): self
    {
        $this->statut = $statut;
        return $this;
    }

    public function getCreatedAt(): \DateTime
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTime $createdAt): self
    {
        $this->createdAt = $createdAt;
        return $this;
    }

    public function getUpdatedAt(): \DateTime
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(\DateTime $updatedAt): self
    {
        $this->updatedAt = $updatedAt;
        return $this;
    }

    public function getBiens(): Collection
    {
        return $this->biens;
    }

    public function addBien(Bien $bien): self
    {
        if (!$this->biens->contains($bien)) {
            $this->biens[] = $bien;
            $bien->setAgent($this);
        }
        return $this;
    }

    public function removeBien(Bien $bien): self
    {
        $this->biens->removeElement($bien);
        $bien->setAgent(null);
        return $this;
    }

    public function getNomComplet(): string
    {
        return trim($this->prenom . ' ' . $this->nom);
    }

    public function __toString(): string
    {
        return $this->getNomComplet();
    }
}
