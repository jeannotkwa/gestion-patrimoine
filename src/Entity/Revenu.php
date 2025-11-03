<?php

namespace App\Entity;

use ApiPlatform\Core\Annotation\ApiResource;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: 'App\Repository\RevenuRepository')]
#[ApiResource(
    normalizationContext: ['groups' => ['revenu:read']],
    denormalizationContext: ['groups' => ['revenu:write']]
)]
class Revenu
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    #[Groups(['revenu:read', 'bien:read'])]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Bien::class, inversedBy: 'revenus')]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull]
    #[Groups(['revenu:read', 'revenu:write'])]
    private Bien $bien;

    #[ORM\ManyToOne(targetEntity: Contrat::class)]
    #[Groups(['revenu:read', 'revenu:write'])]
    private ?Contrat $contrat = null;

    #[ORM\Column(type: 'string', length: 255)]
    #[Assert\NotBlank]
    #[Groups(['revenu:read', 'revenu:write'])]
    private string $libelle;

    #[ORM\Column(type: 'text', nullable: true)]
    #[Groups(['revenu:read', 'revenu:write'])]
    private ?string $description = null;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2)]
    #[Assert\NotBlank]
    #[Assert\Positive]
    #[Groups(['revenu:read', 'revenu:write'])]
    private string $montant;

    #[ORM\Column(type: 'date')]
    #[Assert\NotBlank]
    #[Groups(['revenu:read', 'revenu:write'])]
    private \DateTimeInterface $dateRevenu;

    #[ORM\Column(type: 'string', length: 50)]
    #[Assert\NotBlank]
    #[Groups(['revenu:read', 'revenu:write'])]
    private string $categorie; // 'loyer', 'charges', 'depot_garantie', 'penalites', 'autres'

    #[ORM\Column(type: 'string', length: 50, nullable: true)]
    #[Groups(['revenu:read', 'revenu:write'])]
    private ?string $sousCategorie = null;

    #[ORM\Column(type: 'string', length: 20, nullable: true)]
    #[Groups(['revenu:read', 'revenu:write'])]
    private ?string $typeRevenu = null; // 'ponctuel', 'recurrent', 'exceptionnel'

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    #[Groups(['revenu:read', 'revenu:write'])]
    private ?string $source = null; // 'locataire', 'proprietaire', 'tiers'

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    #[Groups(['revenu:read', 'revenu:write'])]
    private ?string $referencePaiement = null;

    #[ORM\Column(type: 'string', length: 20, nullable: true)]
    #[Groups(['revenu:read', 'revenu:write'])]
    private ?string $modePaiement = null; // 'virement', 'cheque', 'especes', 'carte'

    #[ORM\Column(type: 'date', nullable: true)]
    #[Groups(['revenu:read', 'revenu:write'])]
    private ?\DateTimeInterface $dateEncaissement = null;

    #[ORM\Column(type: 'boolean')]
    #[Groups(['revenu:read', 'revenu:write'])]
    private bool $encaisse = false;

    #[ORM\Column(type: 'boolean')]
    #[Groups(['revenu:read', 'revenu:write'])]
    private bool $imposable = true;

    #[ORM\Column(type: 'decimal', precision: 5, scale: 2, nullable: true)]
    #[Groups(['revenu:read', 'revenu:write'])]
    private ?string $tva = null;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    #[Groups(['revenu:read', 'revenu:write'])]
    private ?string $justificatif = null; // chemin vers le fichier

    #[ORM\Column(type: 'text', nullable: true)]
    #[Groups(['revenu:read', 'revenu:write'])]
    private ?string $notes = null;

    #[ORM\Column(type: 'datetime')]
    #[Groups(['revenu:read'])]
    private \DateTimeInterface $createdAt;

    #[ORM\Column(type: 'datetime', nullable: true)]
    #[Groups(['revenu:read'])]
    private ?\DateTimeInterface $updatedAt = null;

    public function __construct()
    {
        $this->createdAt = new \DateTime();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getBien(): Bien
    {
        return $this->bien;
    }

    public function setBien(Bien $bien): self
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

    public function getLibelle(): string
    {
        return $this->libelle;
    }

    public function setLibelle(string $libelle): self
    {
        $this->libelle = $libelle;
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

    public function getMontant(): string
    {
        return $this->montant;
    }

    public function setMontant(string $montant): self
    {
        $this->montant = $montant;
        return $this;
    }

    public function getDateRevenu(): \DateTimeInterface
    {
        return $this->dateRevenu;
    }

    public function setDateRevenu(\DateTimeInterface $dateRevenu): self
    {
        $this->dateRevenu = $dateRevenu;
        return $this;
    }

    public function getCategorie(): string
    {
        return $this->categorie;
    }

    public function setCategorie(string $categorie): self
    {
        $this->categorie = $categorie;
        return $this;
    }

    public function getSousCategorie(): ?string
    {
        return $this->sousCategorie;
    }

    public function setSousCategorie(?string $sousCategorie): self
    {
        $this->sousCategorie = $sousCategorie;
        return $this;
    }

    public function getTypeRevenu(): ?string
    {
        return $this->typeRevenu;
    }

    public function setTypeRevenu(?string $typeRevenu): self
    {
        $this->typeRevenu = $typeRevenu;
        return $this;
    }

    public function getSource(): ?string
    {
        return $this->source;
    }

    public function setSource(?string $source): self
    {
        $this->source = $source;
        return $this;
    }

    public function getReferencePaiement(): ?string
    {
        return $this->referencePaiement;
    }

    public function setReferencePaiement(?string $referencePaiement): self
    {
        $this->referencePaiement = $referencePaiement;
        return $this;
    }

    public function getModePaiement(): ?string
    {
        return $this->modePaiement;
    }

    public function setModePaiement(?string $modePaiement): self
    {
        $this->modePaiement = $modePaiement;
        return $this;
    }

    public function getDateEncaissement(): ?\DateTimeInterface
    {
        return $this->dateEncaissement;
    }

    public function setDateEncaissement(?\DateTimeInterface $dateEncaissement): self
    {
        $this->dateEncaissement = $dateEncaissement;
        return $this;
    }

    public function isEncaisse(): bool
    {
        return $this->encaisse;
    }

    public function setEncaisse(bool $encaisse): self
    {
        $this->encaisse = $encaisse;
        return $this;
    }

    public function isImposable(): bool
    {
        return $this->imposable;
    }

    public function setImposable(bool $imposable): self
    {
        $this->imposable = $imposable;
        return $this;
    }

    public function getTva(): ?string
    {
        return $this->tva;
    }

    public function setTva(?string $tva): self
    {
        $this->tva = $tva;
        return $this;
    }

    public function getJustificatif(): ?string
    {
        return $this->justificatif;
    }

    public function setJustificatif(?string $justificatif): self
    {
        $this->justificatif = $justificatif;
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

    public function getMontantTTC(): ?string
    {
        if ($this->tva) {
            $montantHT = $this->montant;
            $tauxTVA = bcdiv($this->tva, '100', 4);
            $montantTVA = bcmul($montantHT, $tauxTVA, 2);
            return bcadd($montantHT, $montantTVA, 2);
        }
        return $this->montant;
    }
}
