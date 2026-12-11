<?php

namespace App\Entity;

use App\Enum\OrigineVersion;
use App\Enum\TypeVersion;
use App\Repository\VersionAccessibleRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: VersionAccessibleRepository::class)]
class VersionAccessible
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(enumType: TypeVersion::class)]
    private ?TypeVersion $type = null;

    #[ORM\Column(enumType: OrigineVersion::class)]
    private ?OrigineVersion $origine = null;

    #[ORM\Column(length: 255)]
    private ?string $fichierChiffre = null;

    #[ORM\Column(nullable: true)]
    private ?int $duree = null;

    #[ORM\Column(length: 150, nullable: true)]
    private ?string $narrateur = null;

    #[ORM\Column()]
    private ?\DateTimeImmutable $dateAjout = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $dateArchivage = null;

    #[ORM\ManyToOne(targetEntity: Livre::class, inversedBy: 'versions')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Livre $livre = null;

    public function __construct()
    {
        $this->dateAjout = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getType(): ?TypeVersion
    {
        return $this->type;
    }

    public function setType(TypeVersion $type): static
    {
        $this->type = $type;

        return $this;
    }

    public function getOrigine(): ?OrigineVersion
    {
        return $this->origine;
    }

    public function setOrigine(OrigineVersion $origine): static
    {
        $this->origine = $origine;

        return $this;
    }

    public function getFichierChiffre(): ?string
    {
        return $this->fichierChiffre;
    }

    public function setFichierChiffre(string $fichierChiffre): static
    {
        $this->fichierChiffre = $fichierChiffre;

        return $this;
    }

    public function getDuree(): ?int
    {
        return $this->duree;
    }

    public function setDuree(?int $duree): static
    {
        $this->duree = $duree;

        return $this;
    }

    public function getNarrateur(): ?string
    {
        return $this->narrateur;
    }

    public function setNarrateur(?string $narrateur): static
    {
        $this->narrateur = $narrateur;

        return $this;
    }

    public function getDateAjout(): ?\DateTimeImmutable
    {
        return $this->dateAjout;
    }

    public function setDateAjout(\DateTimeImmutable $dateAjout): static
    {
        $this->dateAjout = $dateAjout;

        return $this;
    }

    public function getDateArchivage(): ?\DateTimeImmutable
    {
        return $this->dateArchivage;
    }

    public function setDateArchivage(?\DateTimeImmutable $dateArchivage): static
    {
        $this->dateArchivage = $dateArchivage;

        return $this;
    }

    public function getLivre(): ?Livre
    {
        return $this->livre;
    }

    public function setLivre(?Livre $livre): static
    {
        $this->livre = $livre;

        return $this;
    }
}
