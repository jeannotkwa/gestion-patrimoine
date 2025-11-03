<?php

namespace App\Entity;

use ApiPlatform\Core\Annotation\ApiResource;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: 'App\Repository\DocumentRepository')]
#[ApiResource(
    normalizationContext: ['groups' => ['document:read']],
    denormalizationContext: ['groups' => ['document:write']]
)]
class Document
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    #[Groups(['document:read', 'bien:read'])]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Bien::class, inversedBy: 'documents')]
    #[Groups(['document:read', 'document:write'])]
    private ?Bien $bien = null;

    #[ORM\ManyToOne(targetEntity: Contrat::class)]
    #[Groups(['document:read', 'document:write'])]
    private ?Contrat $contrat = null;

    #[ORM\ManyToOne(targetEntity: Proprietaire::class)]
    #[Groups(['document:read', 'document:write'])]
    private ?Proprietaire $proprietaire = null;

    #[ORM\ManyToOne(targetEntity: Locataire::class)]
    #[Groups(['document:read', 'document:write'])]
    private ?Locataire $locataire = null;

    #[ORM\Column(type: 'string', length: 255)]
    #[Assert\NotBlank]
    #[Groups(['document:read', 'document:write'])]
    private string $titre;

    #[ORM\Column(type: 'text', nullable: true)]
    #[Groups(['document:read', 'document:write'])]
    private ?string $description = null;

    #[ORM\Column(type: 'string', length: 255)]
    #[Assert\NotBlank]
    #[Groups(['document:read', 'document:write'])]
    private string $nomFichier;

    #[ORM\Column(type: 'string', length: 255)]
    #[Assert\NotBlank]
    #[Groups(['document:read', 'document:write'])]
    private string $cheminFichier;

    #[ORM\Column(type: 'string', length: 50)]
    #[Assert\NotBlank]
    #[Groups(['document:read', 'document:write'])]
    private string $typeDocument; // 'contrat', 'facture', 'devis', 'plan', 'photo', 'permis', 'taxe', 'assurance', 'autre'

    #[ORM\Column(type: 'string', length: 100, nullable: true)]
    #[Groups(['document:read', 'document:write'])]
    private ?string $sousType = null;

    #[ORM\Column(type: 'string', length: 10)]
    #[Assert\NotBlank]
    #[Groups(['document:read', 'document:write'])]
    private string $extension;

    #[ORM\Column(type: 'integer')]
    #[Assert\NotBlank]
    #[Assert\Positive]
    #[Groups(['document:read', 'document:write'])]
    private int $taille; // en octets

    #[ORM\Column(type: 'string', length: 255)]
    #[Assert\NotBlank]
    #[Groups(['document:read', 'document:write'])]
    private string $mimeType;

    #[ORM\Column(type: 'date', nullable: true)]
    #[Groups(['document:read', 'document:write'])]
    private ?\DateTimeInterface $dateDocument = null;

    #[ORM\Column(type: 'date', nullable: true)]
    #[Groups(['document:read', 'document:write'])]
    private ?\DateTimeInterface $dateExpiration = null;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    #[Groups(['document:read', 'document:write'])]
    private ?string $reference = null;

    #[ORM\Column(type: 'string', length: 20, nullable: true)]
    #[Groups(['document:read', 'document:write'])]
    private ?string $statut = null; // 'valide', 'expire', 'en_attente', 'archive'

    #[ORM\Column(type: 'boolean')]
    #[Groups(['document:read', 'document:write'])]
    private bool $public = false;

    #[ORM\Column(type: 'boolean')]
    #[Groups(['document:read', 'document:write'])]
    private bool $obligatoire = false;

    #[ORM\Column(type: 'text', nullable: true)]
    #[Groups(['document:read', 'document:write'])]
    private ?string $tags = null; // tags séparés par des virgules

    #[ORM\Column(type: 'text', nullable: true)]
    #[Groups(['document:read', 'document:write'])]
    private ?string $notes = null;

    #[ORM\Column(type: 'datetime')]
    #[Groups(['document:read'])]
    private \DateTimeInterface $createdAt;

    #[ORM\Column(type: 'datetime', nullable: true)]
    #[Groups(['document:read'])]
    private ?\DateTimeInterface $updatedAt = null;

    public function __construct()
    {
        $this->createdAt = new \DateTime();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getBien(): ?Bien
    {
        return $this->bien;
    }

    public function setBien(?Bien $bien): self
    {
        $this->bien = $bien;
        return $this;
    }

    public function getContrat(): ?Contrat
    {
        return $this->contrat;
    }

    public function setContrat(?Contrat $contrat): self
    {
        $this->contrat = $contrat;
        return $this;
    }

    public function getProprietaire(): ?Proprietaire
    {
        return $this->proprietaire;
    }

    public function setProprietaire(?Proprietaire $proprietaire): self
    {
        $this->proprietaire = $proprietaire;
        return $this;
    }

    public function getLocataire(): ?Locataire
    {
        return $this->locataire;
    }

    public function setLocataire(?Locataire $locataire): self
    {
        $this->locataire = $locataire;
        return $this;
    }

    public function getTitre(): string
    {
        return $this->titre;
    }

    public function setTitre(string $titre): self
    {
        $this->titre = $titre;
        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): self
    {
        $this->description = $description;
        return $this;
    }

    public function getNomFichier(): string
    {
        return $this->nomFichier;
    }

    public function setNomFichier(string $nomFichier): self
    {
        $this->nomFichier = $nomFichier;
        return $this;
    }

    public function getCheminFichier(): string
    {
        return $this->cheminFichier;
    }

    public function setCheminFichier(string $cheminFichier): self
    {
        $this->cheminFichier = $cheminFichier;
        return $this;
    }

    public function getTypeDocument(): string
    {
        return $this->typeDocument;
    }

    public function setTypeDocument(string $typeDocument): self
    {
        $this->typeDocument = $typeDocument;
        return $this;
    }

    public function getSousType(): ?string
    {
        return $this->sousType;
    }

    public function setSousType(?string $sousType): self
    {
        $this->sousType = $sousType;
        return $this;
    }

    public function getExtension(): string
    {
        return $this->extension;
    }

    public function setExtension(string $extension): self
    {
        $this->extension = $extension;
        return $this;
    }

    public function getTaille(): int
    {
        return $this->taille;
    }

    public function setTaille(int $taille): self
    {
        $this->taille = $taille;
        return $this;
    }

    public function getMimeType(): string
    {
        return $this->mimeType;
    }

    public function setMimeType(string $mimeType): self
    {
        $this->mimeType = $mimeType;
        return $this;
    }

    public function getDateDocument(): ?\DateTimeInterface
    {
        return $this->dateDocument;
    }

    public function setDateDocument(?\DateTimeInterface $dateDocument): self
    {
        $this->dateDocument = $dateDocument;
        return $this;
    }

    public function getDateExpiration(): ?\DateTimeInterface
    {
        return $this->dateExpiration;
    }

    public function setDateExpiration(?\DateTimeInterface $dateExpiration): self
    {
        $this->dateExpiration = $dateExpiration;
        return $this;
    }

    public function getReference(): ?string
    {
        return $this->reference;
    }

    public function setReference(?string $reference): self
    {
        $this->reference = $reference;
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

    public function isPublic(): bool
    {
        return $this->public;
    }

    public function setPublic(bool $public): self
    {
        $this->public = $public;
        return $this;
    }

    public function isObligatoire(): bool
    {
        return $this->obligatoire;
    }

    public function setObligatoire(bool $obligatoire): self
    {
        $this->obligatoire = $obligatoire;
        return $this;
    }

    public function getTags(): ?string
    {
        return $this->tags;
    }

    public function setTags(?string $tags): self
    {
        $this->tags = $tags;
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

    public function getTailleFormatee(): string
    {
        $taille = $this->taille;
        $unites = ['o', 'Ko', 'Mo', 'Go', 'To'];
        $unite = 0;

        while ($taille >= 1024 && $unite < count($unites) - 1) {
            $taille /= 1024;
            $unite++;
        }

        return round($taille, 2) . ' ' . $unites[$unite];
    }

    public function getTagsArray(): array
    {
        return $this->tags ? array_map('trim', explode(',', $this->tags)) : [];
    }

    public function setTagsArray(array $tags): self
    {
        $this->tags = implode(', ', $tags);
        return $this;
    }

    public function isExpire(): bool
    {
        if (!$this->dateExpiration) {
            return false;
        }
        return $this->dateExpiration < new \DateTime();
    }

    public function getStatutActuel(): string
    {
        if ($this->isExpire()) {
            return 'expire';
        }
        return $this->statut ?: 'valide';
    }
}
