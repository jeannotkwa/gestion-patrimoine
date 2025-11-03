<?php

namespace App\Entity;

use ApiPlatform\Core\Annotation\ApiResource;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: 'App\Repository\StatutBienRepository')]
#[ApiResource(
    normalizationContext: ['groups' => ['statutBien:read']],
    denormalizationContext: ['groups' => ['statutBien:write']]
)]
class StatutBien
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    #[Groups(['statutBien:read'])]
    private ?int $id = null;

    #[ORM\Column(type: 'string', length: 50)]
    #[Groups(['statutBien:read', 'statutBien:write'])]
    private string $libelle;

    #[ORM\Column(type: 'string', length: 20, nullable: true)]
    #[Groups(['statutBien:read', 'statutBien:write'])]
    private ?string $couleur = null;

    #[ORM\Column(type: 'text', nullable: true)]
    #[Groups(['statutBien:read', 'statutBien:write'])]
    private ?string $description = null;

    #[ORM\Column(type: 'datetime')]
    #[Groups(['statutBien:read'])]
    private \DateTime $createdAt;

    #[ORM\Column(type: 'datetime')]
    #[Groups(['statutBien:read'])]
    private \DateTime $updatedAt;

    #[ORM\OneToMany(mappedBy: 'statut', targetEntity: Bien::class)]
    #[Groups(['statutBien:read'])]
    private Collection $biens;

    public function __construct()
    {
        $this->biens = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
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

    public function getCouleur(): ?string
    {
        return $this->couleur;
    }

    public function setCouleur(?string $couleur): self
    {
        $this->couleur = $couleur;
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
            $bien->setStatut($this);
        }
        return $this;
    }

    public function removeBien(Bien $bien): self
    {
        $this->biens->removeElement($bien);
        $bien->setStatut(null);
        return $this;
    }

    public function __toString(): string
    {
        return $this->libelle;
    }
}
