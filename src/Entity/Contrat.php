<?php

namespace App\Entity;

use ApiPlatform\Core\Annotation\ApiResource;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: 'App\Repository\ContratRepository')]
#[ApiResource(
    normalizationContext: ['groups' => ['contrat:read']],
    denormalizationContext: ['groups' => ['contrat:write']]
)]
class Contrat
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    #[Groups(['contrat:read', 'bien:read', 'locataire:read', 'proprietaire:read'])]
    private ?int $id = null;

    #[ORM\Column(type: 'string', length: 255)]
    #[Assert\NotBlank]
    #[Groups(['contrat:read', 'contrat:write'])]
    private string $reference;

    #[ORM\Column(type: 'string', length: 50)]
    #[Assert\NotBlank]
    #[Groups(['contrat:read', 'contrat:write'])]
    private string $typeContrat; // 'location', 'vente', 'gestion', 'maintenance'

    #[ORM\ManyToOne(targetEntity: Bien::class, inversedBy: 'contrats')]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull]
    #[Groups(['contrat:read', 'contrat:write'])]
    private Bien $bien;

    #[ORM\ManyToOne(targetEntity: Locataire::class)]
    #[Groups(['contrat:read', 'contrat:write'])]
    private ?Locataire $locataire = null;

    #[ORM\ManyToOne(targetEntity: Proprietaire::class)]
    #[Groups(['contrat:read', 'contrat:write'])]
    private ?Proprietaire $proprietaire = null;

    #[ORM\Column(type: 'date')]
    #[Assert\NotBlank]
    #[Groups(['contrat:read', 'contrat:write'])]
    private \DateTimeInterface $dateDebut;

    #[ORM\Column(type: 'date', nullable: true)]
    #[Groups(['contrat:read', 'contrat:write'])]
    private ?\DateTimeInterface $dateFin = null;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2, nullable: true)]
    #[Groups(['contrat:read', 'contrat:write'])]
    private ?string $montantLoyer = null;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2, nullable: true)]
    #[Groups(['contrat:read', 'contrat:write'])]
    private ?string $montantCharges = null;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2, nullable: true)]
    #[Groups(['contrat:read', 'contrat:write'])]
    private ?string $depotGarantie = null;

    #[ORM\Column(type: 'string', length: 20, nullable: true)]
    #[Groups(['contrat:read', 'contrat:write'])]
    private ?string $periodicitePaiement = null; // 'mensuel', 'trimestriel', 'annuel'

    #[ORM\Column(type: 'date', nullable: true)]
    #[Groups(['contrat:read', 'contrat:write'])]
    private ?\DateTimeInterface $datePremierPaiement = null;

    #[ORM\Column(type: 'integer', nullable: true)]
    #[Groups(['contrat:read', 'contrat:write'])]
    private ?int $dureePreavis = null; // en jours

    #[ORM\Column(type: 'decimal', precision: 5, scale: 2, nullable: true)]
    #[Groups(['contrat:read', 'contrat:write'])]
    private ?string $indexationLoyer = null; // pourcentage annuel

    #[ORM\Column(type: 'string', length: 20)]
    #[Groups(['contrat:read', 'contrat:write'])]
    private string $statut; // 'brouillon', 'actif', 'suspendu', 'termine', 'resilie'

    #[ORM\Column(type: 'text', nullable: true)]
    #[Groups(['contrat:read', 'contrat:write'])]
    private ?string $conditionsParticulieres = null;

    #[ORM\Column(type: 'text', nullable: true)]
    #[Groups(['contrat:read', 'contrat:write'])]
    private ?string $clausesSpecifiques = null;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    #[Groups(['contrat:read', 'contrat:write'])]
    private ?string $modePaiement = null; // 'virement', 'cheque', 'especes', 'prelevement'

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    #[Groups(['contrat:read', 'contrat:write'])]
    private ?string $iban = null;

    #[ORM\Column(type: 'datetime')]
    #[Groups(['contrat:read'])]
    private \DateTimeInterface $createdAt;

    #[ORM\Column(type: 'datetime', nullable: true)]
    #[Groups(['contrat:read'])]
    private ?\DateTimeInterface $updatedAt = null;

    #[ORM\Column(type: 'datetime', nullable: true)]
    #[Groups(['contrat:read'])]
    private ?\DateTimeInterface $dateResiliation = null;

    #[ORM\Column(type: 'text', nullable: true)]
    #[Groups(['contrat:read', 'contrat:write'])]
    private ?string $motifResiliation = null;

    public function __construct()
    {
        $this->createdAt = new \DateTime();
        $this->statut = 'brouillon';
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getReference(): string
    {
        return $this->reference;
    }

    public function setReference(string $reference): self
    {
        $this->reference = $reference;
        return $this;
    }

    public function getTypeContrat(): string
    {
        return $this->typeContrat;
    }

    public function setTypeContrat(string $typeContrat): self
    {
        $this->typeContrat = $typeContrat;
        return $this;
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

    public function getLocataire(): ?Locataire
    {
        return $this->locataire;
    }

    public function setLocataire(?Locataire $locataire): self
    {
        $this->locataire = $locataire;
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

    public function getDateDebut(): \DateTimeInterface
    {
        return $this->dateDebut;
    }

    public function setDateDebut(\DateTimeInterface $dateDebut): self
    {
        $this->dateDebut = $dateDebut;
        return $this;
    }

    public function getDateFin(): ?\DateTimeInterface
    {
        return $this->dateFin;
    }

    public function setDateFin(?\DateTimeInterface $dateFin): self
    {
        $this->dateFin = $dateFin;
        return $this;
    }

    public function getMontantLoyer(): ?string
    {
        return $this->montantLoyer;
    }

    public function setMontantLoyer(?string $montantLoyer): self
    {
        $this->montantLoyer = $montantLoyer;
        return $this;
    }

    public function getMontantCharges(): ?string
    {
        return $this->montantCharges;
    }

    public function setMontantCharges(?string $montantCharges): self
    {
        $this->montantCharges = $montantCharges;
        return $this;
    }

    public function getDepotGarantie(): ?string
    {
        return $this->depotGarantie;
    }

    public function setDepotGarantie(?string $depotGarantie): self
    {
        $this->depotGarantie = $depotGarantie;
        return $this;
    }

    public function getPeriodicitePaiement(): ?string
    {
        return $this->periodicitePaiement;
    }

    public function setPeriodicitePaiement(?string $periodicitePaiement): self
    {
        $this->periodicitePaiement = $periodicitePaiement;
        return $this;
    }

    public function getDatePremierPaiement(): ?\DateTimeInterface
    {
        return $this->datePremierPaiement;
    }

    public function setDatePremierPaiement(?\DateTimeInterface $datePremierPaiement): self
    {
        $this->datePremierPaiement = $datePremierPaiement;
        return $this;
    }

    public function getDureePreavis(): ?int
    {
        return $this->dureePreavis;
    }

    public function setDureePreavis(?int $dureePreavis): self
    {
        $this->dureePreavis = $dureePreavis;
        return $this;
    }

    public function getIndexationLoyer(): ?string
    {
        return $this->indexationLoyer;
    }

    public function setIndexationLoyer(?string $indexationLoyer): self
    {
        $this->indexationLoyer = $indexationLoyer;
        return $this;
    }

    public function getStatut(): string
    {
        return $this->statut;
    }

    public function setStatut(string $statut): self
    {
        $this->statut = $statut;
        return $this;
    }

    public function getConditionsParticulieres(): ?string
    {
        return $this->conditionsParticulieres;
    }

    public function setConditionsParticulieres(?string $conditionsParticulieres): self
    {
        $this->conditionsParticulieres = $conditionsParticulieres;
        return $this;
    }

    public function getClausesSpecifiques(): ?string
    {
        return $this->clausesSpecifiques;
    }

    public function setClausesSpecifiques(?string $clausesSpecifiques): self
    {
        $this->clausesSpecifiques = $clausesSpecifiques;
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

    public function getIban(): ?string
    {
        return $this->iban;
    }

    public function setIban(?string $iban): self
    {
        $this->iban = $iban;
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

    public function getDateResiliation(): ?\DateTimeInterface
    {
        return $this->dateResiliation;
    }

    public function setDateResiliation(?\DateTimeInterface $dateResiliation): self
    {
        $this->dateResiliation = $dateResiliation;
        return $this;
    }

    public function getMotifResiliation(): ?string
    {
        return $this->motifResiliation;
    }

    public function setMotifResiliation(?string $motifResiliation): self
    {
        $this->motifResiliation = $motifResiliation;
        return $this;
    }

    #[ORM\PreUpdate]
    public function preUpdate(): void
    {
        $this->updatedAt = new \DateTime();
    }

    public function getLoyerTotal(): ?string
    {
        $loyer = $this->montantLoyer ?: '0';
        $charges = $this->montantCharges ?: '0';
        return bcadd($loyer, $charges, 2);
    }

    public function isActif(): bool
    {
        $today = new \DateTime();
        return $this->statut === 'actif'
            && $this->dateDebut <= $today
            && (!$this->dateFin || $this->dateFin >= $today);
    }
}
