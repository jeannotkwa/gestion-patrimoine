<?php

namespace App\Entity;

use ApiPlatform\Core\Annotation\ApiResource;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: 'App\Repository\SiteRepository')]
#[ApiResource(
    normalizationContext: ['groups' => ['site:read']],
    denormalizationContext: ['groups' => ['site:write']]
)]
class Site
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    #[Groups(['site:read'])]
    private ?int $id = null;

    #[ORM\Column(type: 'string', length: 255)]
    #[Groups(['site:read', 'site:write'])]
    private string $nom;

    #[ORM\Column(type: 'text', nullable: true)]
    #[Groups(['site:read', 'site:write'])]
    private ?string $description = null;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    #[Groups(['site:read', 'site:write'])]
    private ?string $adresse = null;

    #[ORM\Column(type: 'string', length: 10, nullable: true)]
    #[Groups(['site:read', 'site:write'])]
    private ?string $codePostal = null;

    #[ORM\Column(type: 'string', length: 100, nullable: true)]
    #[Groups(['site:read', 'site:write'])]
    private ?string $ville = null;

    #[ORM\Column(type: 'string', length: 100, nullable: true)]
    #[Groups(['site:read', 'site:write'])]
    private ?string $pays = null;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 8, nullable: true)]
    #[Groups(['site:read', 'site:write'])]
    private ?float $latitude = null;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 8, nullable: true)]
    #[Groups(['site:read', 'site:write'])]
    private ?float $longitude = null;

    #[ORM\Column(type: 'decimal', precision: 12, scale: 2, nullable: true)]
    #[Groups(['site:read', 'site:write'])]
    private ?float $surfaceTotale = null;

    #[ORM\Column(type: 'integer', nullable: true)]
    #[Groups(['site:read', 'site:write'])]
    private ?int $nombreBiens = 0;

    #[ORM\Column(type: 'string', length: 20, nullable: true)]
    #[Groups(['site:read', 'site:write'])]
    private ?string $typeSite = null;

    #[ORM\Column(type: 'datetime')]
    #[Groups(['site:read'])]
    private \DateTime $createdAt;

    #[ORM\Column(type: 'datetime')]
    #[Groups(['site:read'])]
    private \DateTime $updatedAt;

    #[ORM\OneToMany(mappedBy: 'site', targetEntity: Bien::class)]
    #[Groups(['site:read'])]
    private Collection $biens;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['site:read', 'site:write'])]
    private ?string $code = null;

    public function __construct()
    {
        $this->biens = new ArrayCollection();
        $this->createdAt = new \DateTime();
        $this->updatedAt = new \DateTime();
    }

    // --- Getters & Setters principaux ---

    public function getId(): ?int { return $this->id; }

    public function getNom(): string { return $this->nom; }
    public function setNom(string $nom): self { $this->nom = $nom; return $this; }

    public function getDescription(): ?string { return $this->description; }
    public function setDescription(?string $description): self { $this->description = $description; return $this; }

    public function getAdresse(): ?string { return $this->adresse; }
    public function setAdresse(?string $adresse): self { $this->adresse = $adresse; return $this; }

    public function getCodePostal(): ?string { return $this->codePostal; }
    public function setCodePostal(?string $codePostal): self { $this->codePostal = $codePostal; return $this; }

    public function getVille(): ?string { return $this->ville; }
    public function setVille(?string $ville): self { $this->ville = $ville; return $this; }

    public function getPays(): ?string { return $this->pays; }
    public function setPays(?string $pays): self { $this->pays = $pays; return $this; }

    public function getLatitude(): ?float { return $this->latitude; }
    public function setLatitude(?float $latitude): self { $this->latitude = $latitude; return $this; }

    public function getLongitude(): ?float { return $this->longitude; }
    public function setLongitude(?float $longitude): self { $this->longitude = $longitude; return $this; }

    public function getSurfaceTotale(): ?float { return $this->surfaceTotale; }
    public function setSurfaceTotale(?float $surfaceTotale): self { $this->surfaceTotale = $surfaceTotale; return $this; }

    public function getNombreBiens(): int { return $this->nombreBiens; }
    public function setNombreBiens(int $nombreBiens): self { $this->nombreBiens = $nombreBiens; return $this; }

    public function getTypeSite(): ?string { return $this->typeSite; }
    public function setTypeSite(?string $typeSite): self { $this->typeSite = $typeSite; return $this; }

    public function getCode(): ?string { return $this->code; }
    public function setCode(?string $code): self { $this->code = $code; return $this; }

    public function getCreatedAt(): \DateTime { return $this->createdAt; }
    public function setCreatedAt(\DateTime $createdAt): self { $this->createdAt = $createdAt; return $this; }

    public function getUpdatedAt(): \DateTime { return $this->updatedAt; }
    public function setUpdatedAt(\DateTime $updatedAt): self { $this->updatedAt = $updatedAt; return $this; }

    public function getBiens(): Collection { return $this->biens; }

    public function addBien(Bien $bien): self
    {
        if (!$this->biens->contains($bien)) {
            $this->biens[] = $bien;
            $bien->setSite($this);
        }
        return $this;
    }

    public function removeBien(Bien $bien): self
    {
        if ($this->biens->removeElement($bien)) {
            if ($bien->getSite() === $this) {
                $bien->setSite(null);
            }
        }
        return $this;
    }

    // --- Adresse complète pour affichage ---
    public function getAdresseComplete(): string
    {
        return trim(sprintf(
            '%s, %s (%s)',
            $this->adresse ?? '',
            $this->nom ?? '',
            $this->code ?? ''
        )) ?: 'Non renseignée';
    }

    public function __toString(): string
    {
        return $this->nom ?: 'Site sans nom';
    }
}
