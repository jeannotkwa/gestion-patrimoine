<?php

namespace App\Entity;

use App\Repository\OccupationRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: OccupationRepository::class)]
#[ORM\HasLifecycleCallbacks]
class Occupation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'occupations')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Bien $bien = null;

    #[ORM\Column(length: 255)]
    private ?string $identiteOccupant = null;

    #[ORM\Column(length: 255)]
    private ?string $usage = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $dateDebutOccupation = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $dateFinOccupation = null;

    #[ORM\Column(length: 50)]
    private ?string $statutOccupant = null; // 'agent', 'locataire', 'proprietaire', 'vacant'

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $referencePvEtatLieux = null;

    // Champs spécifiques pour les agents
    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $dateNaissanceAgent = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $referenceAutorisationOccupation = null;

    #[ORM\Column(nullable: true)]
    private ?int $anneeLiberation = null;

    // Champs spécifiques pour les locataires
    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $montantLoyer = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $referenceContrat = null;

    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    private ?int $dureeContratMois = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $observations = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $createdAt = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $updatedAt = null;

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

    public function getIdentiteOccupant(): ?string
    {
        return $this->identiteOccupant;
    }

    public function setIdentiteOccupant(string $identiteOccupant): self
    {
        $this->identiteOccupant = $identiteOccupant;
        return $this;
    }

    public function getUsage(): ?string
    {
        return $this->usage;
    }

    public function setUsage(string $usage): self
    {
        $this->usage = $usage;
        return $this;
    }

    public function getDateDebutOccupation(): ?\DateTimeInterface
    {
        return $this->dateDebutOccupation;
    }

    public function setDateDebutOccupation(?\DateTimeInterface $dateDebutOccupation): self
    {
        $this->dateDebutOccupation = $dateDebutOccupation;
        return $this;
    }

    public function getDateFinOccupation(): ?\DateTimeInterface
    {
        return $this->dateFinOccupation;
    }

    public function setDateFinOccupation(?\DateTimeInterface $dateFinOccupation): self
    {
        $this->dateFinOccupation = $dateFinOccupation;
        return $this;
    }

    public function getStatutOccupant(): ?string
    {
        return $this->statutOccupant;
    }

    public function setStatutOccupant(string $statutOccupant): self
    {
        $this->statutOccupant = $statutOccupant;
        return $this;
    }

    public function getReferencePvEtatLieux(): ?string
    {
        return $this->referencePvEtatLieux;
    }

    public function setReferencePvEtatLieux(?string $referencePvEtatLieux): self
    {
        $this->referencePvEtatLieux = $referencePvEtatLieux;
        return $this;
    }

    public function getDateNaissanceAgent(): ?\DateTimeInterface
    {
        return $this->dateNaissanceAgent;
    }

    public function setDateNaissanceAgent(?\DateTimeInterface $dateNaissanceAgent): self
    {
        $this->dateNaissanceAgent = $dateNaissanceAgent;
        return $this;
    }

    public function getReferenceAutorisationOccupation(): ?string
    {
        return $this->referenceAutorisationOccupation;
    }

    public function setReferenceAutorisationOccupation(?string $referenceAutorisationOccupation): self
    {
        $this->referenceAutorisationOccupation = $referenceAutorisationOccupation;
        return $this;
    }

    public function getAnneeLiberation(): ?int
    {
        return $this->anneeLiberation;
    }

    public function setAnneeLiberation(?int $anneeLiberation): self
    {
        $this->anneeLiberation = $anneeLiberation;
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

    public function getReferenceContrat(): ?string
    {
        return $this->referenceContrat;
    }

    public function setReferenceContrat(?string $referenceContrat): self
    {
        $this->referenceContrat = $referenceContrat;
        return $this;
    }

    public function getDureeContratMois(): ?int
    {
        return $this->dureeContratMois;
    }

    public function setDureeContratMois(?int $dureeContratMois): self
    {
        $this->dureeContratMois = $dureeContratMois;
        return $this;
    }

    public function getObservations(): ?string
    {
        return $this->observations;
    }

    public function setObservations(?string $observations): self
    {
        $this->observations = $observations;
        return $this;
    }

    public function getCreatedAt(): ?\DateTimeInterface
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

    public function setUpdatedAt(\DateTimeInterface $updatedAt): self
    {
        $this->updatedAt = $updatedAt;
        return $this;
    }

    #[ORM\PrePersist]
    #[ORM\PreUpdate]
    public function calculateAnneeLiberation(): void
    {
        if ($this->statutOccupant === 'agent' && $this->dateNaissanceAgent) {
            // Calculer l'année de libération (65 ans)
            $anneeLiberation = (int) $this->dateNaissanceAgent->format('Y') + 65;
            $this->anneeLiberation = $anneeLiberation;
        }
    }

    #[ORM\PrePersist]
    public function setTimestamps(): void
    {
        if ($this->createdAt === null) {
            $this->createdAt = new \DateTime();
        }
        $this->updatedAt = new \DateTime();
    }

    /**
     * Calculer l'âge actuel de l'agent
     */
    public function getAgeAgent(): ?int
    {
        if ($this->statutOccupant !== 'agent' || !$this->dateNaissanceAgent) {
            return null;
        }

        $now = new \DateTime();
        $age = $now->diff($this->dateNaissanceAgent);
        return $age->y;
    }

    /**
     * Calculer la durée d'occupation en mois
     */
    public function getDureeOccupationMois(): ?int
    {
        if (!$this->dateDebutOccupation) {
            return null;
        }

        $endDate = $this->dateFinOccupation ?: new \DateTime();
        $interval = $this->dateDebutOccupation->diff($endDate);

        return ($interval->y * 12) + $interval->m;
    }

    /**
     * Vérifier si l'occupation est active
     */
    public function isActif(): bool
    {
        $now = new \DateTime();

        if (!$this->dateDebutOccupation) {
            return false;
        }

        if ($this->dateFinOccupation && $this->dateFinOccupation < $now) {
            return false;
        }

        return true;
    }

    /**
     * Obtenir le libellé du statut
     */
    public function getStatutLibelle(): string
    {
        return match($this->statutOccupant) {
            'agent' => 'Agent',
            'locataire' => 'Locataire',
            'proprietaire' => 'Propriétaire',
            'vacant' => 'Vacant',
            default => 'Non défini'
        };
    }

    /**
     * Obtenir les années restantes avant libération (pour les agents)
     */
    public function getAnneesRestantes(): ?int
    {
        if ($this->statutOccupant !== 'agent' || !$this->anneeLiberation) {
            return null;
        }

        $anneeActuelle = (int) (new \DateTime())->format('Y');
        return max(0, $this->anneeLiberation - $anneeActuelle);
    }
}
