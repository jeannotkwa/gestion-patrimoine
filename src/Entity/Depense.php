<?php

namespace App\Entity;

use ApiPlatform\Core\Annotation\ApiResource;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: 'App\Repository\DepenseRepository')]
#[ApiResource(
    normalizationContext: ['groups' => ['depense:read']],
    denormalizationContext: ['groups' => ['depense:write']]
)]
class Depense
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    #[Groups(['depense:read', 'bien:read'])]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Bien::class, inversedBy: 'depenses')]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull]
    #[Groups(['depense:read', 'depense:write'])]
    private Bien $bien;

    #[ORM\Column(type: 'string', length: 255)]
    #[Assert\NotBlank]
    #[Groups(['depense:read', 'depense:write'])]
    private string $libelle;

    #[ORM\Column(type: 'text', nullable: true)]
    #[Groups(['depense:read', 'depense:write'])]
    private ?string $description = null;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2)]
    #[Assert\NotBlank]
    #[Assert\Positive]
    #[Groups(['depense:read', 'depense:write'])]
    private string $montant;

    #[ORM\Column(type: 'date')]
    #[Assert\NotBlank]
    #[Groups(['depense:read', 'depense:write'])]
    private \DateTimeInterface $dateDepense;

    #[ORM\Column(type: 'string', length: 50)]
    #[Assert\NotBlank]
    #[Groups(['depense:read', 'depense:write'])]
    private string $categorie; // 'travaux', 'entretien', 'taxes', 'assurance', 'charges', 'frais_gestion', 'autres'

    #[ORM\Column(type: 'string', length: 50, nullable: true)]
    #[Groups(['depense:read', 'depense:write'])]
    private ?string $sousCategorie = null;

    #[ORM\Column(type: 'string', length: 20, nullable: true)]
    #[Groups(['depense:read', 'depense:write'])]
    private ?string $typeDepense = null; // 'ponctuelle', 'recurrente', 'exceptionnelle'

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    #[Groups(['depense:read', 'depense:write'])]
    private ?string $fournisseur = null;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    #[Groups(['depense:read', 'depense:write'])]
    private ?string $factureReference = null;

    #[ORM\Column(type: 'date', nullable: true)]
    #[Groups(['depense:read', 'depense:write'])]
    private ?\DateTimeInterface $dateFacture = null;

    #[ORM\Column(type: 'string', length: 20, nullable: true)]
    #[Groups(['depense:read', 'depense:write'])]
    private ?string $modePaiement = null; // 'virement', 'cheque', 'especes', 'carte'

    #[ORM\Column(type: 'date', nullable: true)]
    #[Groups(['depense:read', 'depense:write'])]
    private ?\DateTimeInterface $datePaiement = null;

    #[ORM\Column(type: 'boolean')]
    #[Groups(['depense:read', 'depense:write'])]
    private bool $payee = false;

    #[ORM\Column(type: 'boolean')]
    #[Groups(['depense:read', 'depense:write'])]
    private bool $deductibleFiscalement = false;

    #[ORM\Column(type: 'decimal', precision: 5, scale: 2, nullable: true)]
    #[Groups(['depense:read', 'depense:write'])]
    private ?string $tva = null;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    #[Groups(['depense:read', 'depense:write'])]
    private ?string $justificatif = null; // chemin vers le fichier

    #[ORM\Column(type: 'text', nullable: true)]
    #[Groups(['depense:read', 'depense:write'])]
    private ?string $notes = null;

    #[ORM\Column(type: 'datetime')]
    #[Groups(['depense:read'])]
    private \DateTimeInterface $createdAt;

    #[ORM\Column(type: 'datetime', nullable: true)]
    #[Groups(['depense:read'])]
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

    public function getDateDepense(): \DateTimeInterface
    {
        return $this->dateDepense;
    }

    public function setDateDepense(\DateTimeInterface $dateDepense): self
    {
        $this->dateDepense = $dateDepense;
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

    public function getTypeDepense(): ?string
    {
        return $this->typeDepense;
    }

    public function setTypeDepense(?string $typeDepense): self
    {
        $this->typeDepense = $typeDepense;
        return $this;
    }

    public function getFournisseur(): ?string
    {
        return $this->fournisseur;
    }

    public function setFournisseur(?string $fournisseur): self
    {
        $this->fournisseur = $fournisseur;
        return $this;
    }

    public function getFactureReference(): ?string
    {
        return $this->factureReference;
    }

    public function setFactureReference(?string $factureReference): self
    {
        $this->factureReference = $factureReference;
        return $this;
    }

    public function getDateFacture(): ?\DateTimeInterface
    {
        return $this->dateFacture;
    }

    public function setDateFacture(?\DateTimeInterface $dateFacture): self
    {
        $this->dateFacture = $dateFacture;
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

    public function getDatePaiement(): ?\DateTimeInterface
    {
        return $this->datePaiement;
    }

    public function setDatePaiement(?\DateTimeInterface $datePaiement): self
    {
        $this->datePaiement = $datePaiement;
        return $this;
    }

    public function isPayee(): bool
    {
        return $this->payee;
    }

    public function setPayee(bool $payee): self
    {
        $this->payee = $payee;
        return $this;
    }

    public function isDeductibleFiscalement(): bool
    {
        return $this->deductibleFiscalement;
    }

    public function setDeductibleFiscalement(bool $deductibleFiscalement): self
    {
        $this->deductibleFiscalement = $deductibleFiscalement;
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
