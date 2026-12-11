<?php

namespace App\Entity;

use App\Enum\StatutLivre;
use App\Repository\LivreRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: LivreRepository::class)]
class Livre
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 17, unique: true)]
    private ?string $isbn = null;

    #[ORM\Column(length: 255)]
    private ?string $titre = null;

    #[ORM\Column(length: 10)]
    private ?string $langue = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $resume = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $couverture = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $couvertureAlt = null;

    #[ORM\Column(enumType: StatutLivre::class)]
    private StatutLivre $statut = StatutLivre::NON_PUBLIE;

    #[ORM\ManyToOne(targetEntity: Categorie::class)]
    #[ORM\JoinColumn(nullable: false)]
    private ?Categorie $categorie = null;

    /** @var Collection<int, Auteur> */
    #[ORM\ManyToMany(targetEntity: Auteur::class)]
    private Collection $auteurs;

    /** @var Collection<int, VersionAccessible> */
    #[ORM\OneToMany(targetEntity: VersionAccessible::class, mappedBy: 'livre', cascade: ['persist'])]
    private Collection $versions;

    public function __construct()
    {
        $this->auteurs = new ArrayCollection();
        $this->versions = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getIsbn(): ?string
    {
        return $this->isbn;
    }

    public function setIsbn(string $isbn): static
    {
        $this->isbn = $isbn;

        return $this;
    }

    public function getTitre(): ?string
    {
        return $this->titre;
    }

    public function setTitre(string $titre): static
    {
        $this->titre = $titre;

        return $this;
    }

    public function getLangue(): ?string
    {
        return $this->langue;
    }

    public function setLangue(string $langue): static
    {
        $this->langue = $langue;

        return $this;
    }

    public function getResume(): ?string
    {
        return $this->resume;
    }

    public function setResume(?string $resume): static
    {
        $this->resume = $resume;

        return $this;
    }

    public function getCouverture(): ?string
    {
        return $this->couverture;
    }

    public function setCouverture(?string $couverture): static
    {
        $this->couverture = $couverture;

        return $this;
    }

    public function getCouvertureAlt(): ?string
    {
        return $this->couvertureAlt;
    }

    public function setCouvertureAlt(?string $couvertureAlt): static
    {
        $this->couvertureAlt = $couvertureAlt;

        return $this;
    }

    public function getStatut(): ?StatutLivre
    {
        return $this->statut;
    }

    public function setStatut(StatutLivre $statut): static
    {
        $this->statut = $statut;

        return $this;
    }

    public function getCategorie(): ?Categorie
    {
        return $this->categorie;
    }

    public function setCategorie(?Categorie $categorie): static
    {
        $this->categorie = $categorie;

        return $this;
    }

    /**
     * @return Collection<int, Auteur>
     */
    public function getAuteurs(): Collection
    {
        return $this->auteurs;
    }

    public function addAuteur(Auteur $auteur): static
    {
        if (!$this->auteurs->contains($auteur)) {
            $this->auteurs->add($auteur);
        }

        return $this;
    }

    public function removeAuteur(Auteur $auteur): static
    {
        $this->auteurs->removeElement($auteur);

        return $this;
    }

    /**
     * @return Collection<int, VersionAccessible>
     */
    public function getVersions(): Collection
    {
        return $this->versions;
    }

    public function addVersion(VersionAccessible $version): static
    {
        if (!$this->versions->contains($version)) {
            $this->versions->add($version);
            $version->setLivre($this);
        }

        return $this;
    }

    public function removeVersion(VersionAccessible $version): static
    {
        if ($this->versions->removeElement($version)) {
            // set the owning side to null (unless already changed)
            if ($version->getLivre() === $this) {
                $version->setLivre(null);
            }
        }

        return $this;
    }
}
