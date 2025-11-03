<?php
namespace App\Entity;


use ApiPlatform\Core\Annotation\ApiResource;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: 'App\Repository\BienRepository')]
#[ApiResource(
    normalizationContext: ['groups' => ['bien:read']],
    denormalizationContext: ['groups' => ['bien:write']]
)]
class Bien
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    #[Groups(['bien:read', 'contrat:read', 'proprietaire:read'])]
    private ?int $id = null;

    #[ORM\Column(type: 'string', length: 255)]
    #[Assert\NotBlank]
    #[Groups(['bien:read', 'bien:write', 'contrat:read', 'proprietaire:read'])]
    private string $titre;

    #[ORM\Column(type: 'text', nullable: true)]
    #[Groups(['bien:read', 'bien:write'])]
    private ?string $description = null;

    #[ORM\Column(type: 'string', length: 255)]
    #[Groups(['bien:read', 'bien:write'])]
    private string $adresse;

    #[ORM\Column(type: 'string', length: 10)]
    #[Groups(['bien:read', 'bien:write'])]
    private string $codePostal;

    #[ORM\Column(type: 'string', length: 100)]
    #[Groups(['bien:read', 'bien:write'])]
    private string $ville;

    #[ORM\Column(type: 'string', length: 100, nullable: true)]
    #[Groups(['bien:read', 'bien:write'])]
    private ?string $pays = null;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2, nullable: true)]
    #[Groups(['bien:read', 'bien:write'])]
    private ?string $surface = null;

    #[ORM\Column(type: 'integer', nullable: true)]
    #[Groups(['bien:read', 'bien:write'])]
    private ?int $nombrePieces = null;

    #[ORM\Column(type: 'integer', nullable: true)]
    #[Groups(['bien:read', 'bien:write'])]
    private ?int $nombreChambres = null;

    #[ORM\Column(type: 'decimal', precision: 12, scale: 2, nullable: true)]
    #[Groups(['bien:read', 'bien:write'])]
    private ?string $valeurEstimee = null;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2, nullable: true)]
    #[Groups(['bien:read', 'bien:write'])]
    private ?string $valeurAchat = null;

    #[ORM\Column(type: 'date', nullable: true)]
    #[Groups(['bien:read', 'bien:write'])]
    private ?\DateTimeInterface $dateAchat = null;

    #[ORM\Column(type: 'string', length: 20, nullable: true)]
    #[Groups(['bien:read', 'bien:write'])]
    private ?string $referenceCadastrale = null;

    #[ORM\Column(type: 'string', length: 20, nullable: true)]
    #[Groups(['bien:read', 'bien:write'])]
    private ?string $etat = null; // 'neuf', 'bon', 'moyen', 'a_renover'

    #[ORM\Column(type: 'boolean')]
    #[Groups(['bien:read', 'bien:write'])]
    private bool $disponible = true;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2, nullable: true)]
    #[Groups(['bien:read', 'bien:write'])]
    private ?string $loyerMensuel = null;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2, nullable: true)]
    #[Groups(['bien:read', 'bien:write'])]
    private ?string $chargesMensuelles = null;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2, nullable: true)]
    #[Groups(['bien:read', 'bien:write'])]
    private ?string $depotGarantie = null;

    /**
     * @ORM\Column(type="geometry", nullable=true)
     * @Groups({"bien:read","bien:write"})
     */
    private $geom;

    #[ORM\ManyToOne(targetEntity: Category::class)]
    #[Groups(['bien:read', 'bien:write'])]
    private ?Category $category = null;

    #[ORM\ManyToOne(targetEntity: TypeDeBien::class)]
    #[Groups(['bien:read', 'bien:write'])]
    private ?TypeDeBien $type = null;

    #[ORM\ManyToOne(targetEntity: Site::class, inversedBy: 'biens')]
    #[ORM\JoinColumn(name: 'site_id', referencedColumnName: 'id', nullable: true)]
    #[Groups(['bien:read'])]
    private ?Site $site = null;

    #[ORM\ManyToMany(targetEntity: Proprietaire::class, inversedBy: 'biens')]
    #[ORM\JoinTable(name: 'bien_proprietaire')]
    #[Groups(['bien:read', 'bien:write'])]
    private Collection $proprietaires;

    #[ORM\OneToMany(mappedBy: 'bien', targetEntity: Contrat::class)]
    #[Groups(['bien:read'])]
    private Collection $contrats;

    #[ORM\OneToMany(mappedBy: 'bien', targetEntity: Document::class)]
    #[Groups(['bien:read'])]
    private Collection $documents;

    #[ORM\OneToMany(mappedBy: 'bien', targetEntity: Depense::class)]
    #[Groups(['bien:read'])]
    private Collection $depenses;

    #[ORM\OneToMany(mappedBy: 'bien', targetEntity: Revenu::class)]
    #[Groups(['bien:read'])]
    private Collection $revenus;

    #[ORM\OneToMany(mappedBy: 'bien', targetEntity: Occupation::class)]
    #[Groups(['bien:read'])]
    private Collection $occupations;

    #[ORM\Column(type: 'datetime')]
    #[Groups(['bien:read'])]
    private \DateTimeInterface $createdAt;

    #[ORM\Column(type: 'datetime', nullable: true)]
    #[Groups(['bien:read'])]
    private ?\DateTimeInterface $updatedAt = null;

    public function __construct()
    {
        $this->proprietaires = new ArrayCollection();
        $this->contrats = new ArrayCollection();
        $this->documents = new ArrayCollection();
        $this->depenses = new ArrayCollection();
        $this->revenus = new ArrayCollection();
        $this->occupations = new ArrayCollection();
        $this->createdAt = new \DateTime();
    }

    public function getId(): ?int
    {
        return $this->id;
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

    public function getAdresse(): string
    {
        return $this->adresse;
    }

    public function setAdresse(string $adresse): self
    {
        $this->adresse = $adresse;
        return $this;
    }

    public function getCodePostal(): string
    {
        return $this->codePostal;
    }

    public function setCodePostal(string $codePostal): self
    {
        $this->codePostal = $codePostal;
        return $this;
    }

    public function getVille(): string
    {
        return $this->ville;
    }

    public function setVille(string $ville): self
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

    public function getSurface(): ?string
    {
        return $this->surface;
    }

    public function setSurface(?string $surface): self
    {
        $this->surface = $surface;
        return $this;
    }

    public function getNombrePieces(): ?int
    {
        return $this->nombrePieces;
    }

    public function setNombrePieces(?int $nombrePieces): self
    {
        $this->nombrePieces = $nombrePieces;
        return $this;
    }

    public function getNombreChambres(): ?int
    {
        return $this->nombreChambres;
    }

    public function setNombreChambres(?int $nombreChambres): self
    {
        $this->nombreChambres = $nombreChambres;
        return $this;
    }

    public function getValeurEstimee(): ?string
    {
        return $this->valeurEstimee;
    }

    public function setValeurEstimee(?string $valeurEstimee): self
    {
        $this->valeurEstimee = $valeurEstimee;
        return $this;
    }

    public function getValeurAchat(): ?string
    {
        return $this->valeurAchat;
    }

    public function setValeurAchat(?string $valeurAchat): self
    {
        $this->valeurAchat = $valeurAchat;
        return $this;
    }

    public function getDateAchat(): ?\DateTimeInterface
    {
        return $this->dateAchat;
    }

    public function setDateAchat(?\DateTimeInterface $dateAchat): self
    {
        $this->dateAchat = $dateAchat;
        return $this;
    }

    public function getReferenceCadastrale(): ?string
    {
        return $this->referenceCadastrale;
    }

    public function setReferenceCadastrale(?string $referenceCadastrale): self
    {
        $this->referenceCadastrale = $referenceCadastrale;
        return $this;
    }

    public function getEtat(): ?string
    {
        return $this->etat;
    }

    public function setEtat(?string $etat): self
    {
        $this->etat = $etat;
        return $this;
    }

    public function isDisponible(): bool
    {
        return $this->disponible;
    }

    public function setDisponible(bool $disponible): self
    {
        $this->disponible = $disponible;
        return $this;
    }

    public function getLoyerMensuel(): ?string
    {
        return $this->loyerMensuel;
    }

    public function setLoyerMensuel(?string $loyerMensuel): self
    {
        $this->loyerMensuel = $loyerMensuel;
        return $this;
    }

    public function getChargesMensuelles(): ?string
    {
        return $this->chargesMensuelles;
    }

    public function setChargesMensuelles(?string $chargesMensuelles): self
    {
        $this->chargesMensuelles = $chargesMensuelles;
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

    public function getGeom()
    {
        return $this->geom;
    }

    public function setGeom($geom): self
    {
        $this->geom = $geom;
        return $this;
    }

    // WKT helpers for API consumers
    public function getWkt(): ?string
    {
        if (null === $this->geom) return null;
        if (is_object($this->geom) && method_exists($this->geom, 'toWKT')) {
            return $this->geom->toWKT();
        }
        return (string) $this->geom;
    }

    public function setWkt(?string $wkt): self
    {
        if (null === $wkt) { $this->geom = null; return $this; }
        if (class_exists('\\CrEOF\\Spatial\\Util\\WKTReader')) {
            $reader = new \CrEOF\Spatial\Util\WKTReader();
            $this->geom = $reader->read($wkt);
        } else {
            $this->geom = $wkt;
        }
        return $this;
    }

    public function getCategory(): ?Category
    {
        return $this->category;
    }

    public function setCategory(?Category $category): self
    {
        $this->category = $category;
        return $this;
    }

    public function getType(): ?TypeDeBien
    {
        return $this->type;
    }

    public function setType(?TypeDeBien $type): self
    {
        $this->type = $type;
        return $this;
    }

    public function getSite(): ?Site
    {
        return $this->site;
    }

    public function setSite(?Site $site): self
    {
        $this->site = $site;
        return $this;
    }

    /**
     * @return Collection<int, Occupation>
     */
    public function getOccupations(): Collection
    {
        return $this->occupations;
    }

    public function addOccupation(Occupation $occupation): self
    {
        if (!$this->occupations->contains($occupation)) {
            $this->occupations->add($occupation);
            $occupation->setBien($this);
        }

        return $this;
    }

    public function removeOccupation(Occupation $occupation): self
    {
        if ($this->occupations->removeElement($occupation)) {
            // set the owning side to null (unless already changed)
            if ($occupation->getBien() === $this) {
                $occupation->setBien(null);
            }
        }

        return $this;
    }

    /**
     * Obtenir l'occupation active actuelle
     */
    public function getOccupationActive(): ?Occupation
    {
        foreach ($this->occupations as $occupation) {
            if ($occupation->isActif()) {
                return $occupation;
            }
        }

        return null;
    }

    /**
     * Vérifier si le bien est actuellement occupé
     */
    public function estOccupe(): bool
    {
        return $this->getOccupationActive() !== null;
    }

    /**
     * Obtenir le statut d'occupation actuel
     */
    public function getStatutOccupation(): string
    {
        $occupation = $this->getOccupationActive();

        if (!$occupation) {
            return 'vacant';
        }

        return $occupation->getStatutOccupant();
    }

    /**
     * @return Collection|Proprietaire[]
     */
    public function getProprietaires(): Collection
    {
        return $this->proprietaires;
    }

    public function addProprietaire(Proprietaire $proprietaire): self
    {
        if (!$this->proprietaires->contains($proprietaire)) {
            $this->proprietaires[] = $proprietaire;
        }
        return $this;
    }

    public function removeProprietaire(Proprietaire $proprietaire): self
    {
        $this->proprietaires->removeElement($proprietaire);
        return $this;
    }

    /**
     * @return Collection|Contrat[]
     */
    public function getContrats(): Collection
    {
        return $this->contrats;
    }

    public function addContrat(Contrat $contrat): self
    {
        if (!$this->contrats->contains($contrat)) {
            $this->contrats[] = $contrat;
            $contrat->setBien($this);
        }
        return $this;
    }

    public function removeContrat(Contrat $contrat): self
    {
        if ($this->contrats->removeElement($contrat)) {
            if ($contrat->getBien() === $this) {
                $contrat->setBien(null);
            }
        }
        return $this;
    }

    /**
     * @return Collection|Document[]
     */
    public function getDocuments(): Collection
    {
        return $this->documents;
    }

    public function addDocument(Document $document): self
    {
        if (!$this->documents->contains($document)) {
            $this->documents[] = $document;
            $document->setBien($this);
        }
        return $this;
    }

    public function removeDocument(Document $document): self
    {
        if ($this->documents->removeElement($document)) {
            if ($document->getBien() === $this) {
                $document->setBien(null);
            }
        }
        return $this;
    }

    /**
     * @return Collection|Depense[]
     */
    public function getDepenses(): Collection
    {
        return $this->depenses;
    }

    public function addDepense(Depense $depense): self
    {
        if (!$this->depenses->contains($depense)) {
            $this->depenses[] = $depense;
            $depense->setBien($this);
        }
        return $this;
    }

    public function removeDepense(Depense $depense): self
    {
        if ($this->depenses->removeElement($depense)) {
            if ($depense->getBien() === $this) {
                $depense->setBien(null);
            }
        }
        return $this;
    }

    /**
     * @return Collection|Revenu[]
     */
    public function getRevenus(): Collection
    {
        return $this->revenus;
    }

    public function addRevenu(Revenu $revenu): self
    {
        if (!$this->revenus->contains($revenu)) {
            $this->revenus[] = $revenu;
            $revenu->setBien($this);
        }
        return $this;
    }

    public function removeRevenu(Revenu $revenu): self
    {
        if ($this->revenus->removeElement($revenu)) {
            if ($revenu->getBien() === $this) {
                $revenu->setBien(null);
            }
        }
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

    public function getAdresseComplete(): string
    {
        return $this->adresse . ', ' . $this->codePostal . ' ' . $this->ville;
    }

    public function getLatitude(): ?float
{
    if ($this->geom && method_exists($this->geom, 'getLatitude')) {
        return $this->geom->getLatitude();
    }

    // Si geom est un objet Point de CrEOF\Spatial ou similaire
    if ($this->geom && method_exists($this->geom, 'getY')) {
        return $this->geom->getY();
    }

    return null;
}

public function getLongitude(): ?float
{
    if ($this->geom && method_exists($this->geom, 'getLongitude')) {
        return $this->geom->getLongitude();
    }

    // Si geom est un objet Point de CrEOF\Spatial ou similaire
    if ($this->geom && method_exists($this->geom, 'getX')) {
        return $this->geom->getX();
    }

    return null;
}

}
