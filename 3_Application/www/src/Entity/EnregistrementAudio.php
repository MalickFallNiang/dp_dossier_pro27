<?php

namespace App\Entity;

use App\Enum\EtatEnregistrement;
use App\Repository\EnregistrementAudioRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EnregistrementAudioRepository::class)]
class EnregistrementAudio
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $chapitre = null;

    #[ORM\Column(length: 255)]
    private ?string $fichier = null;

    #[ORM\Column(nullable: true)]
    private ?int $duree = null;

    #[ORM\Column(enumType: EtatEnregistrement::class)]
    private EtatEnregistrement $etat = EtatEnregistrement::BROUILLON;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $motifRefus = null;

    #[ORM\Column()]
    private ?\DateTimeImmutable $dateDepot = null;

    #[ORM\ManyToOne(targetEntity: Compte::class)]
    #[ORM\JoinColumn(nullable: false)]
    private ?Compte $compte = null;

    #[ORM\ManyToOne(targetEntity: Livre::class)]
    #[ORM\JoinColumn(nullable: false)]
    private ?Livre $livre = null;

    #[ORM\OneToOne(targetEntity: VersionAccessible::class)]
    private ?VersionAccessible $version = null;

    public function __construct()
    {
        $this->dateDepot = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getChapitre(): ?string
    {
        return $this->chapitre;
    }

    public function setChapitre(string $chapitre): static
    {
        $this->chapitre = $chapitre;

        return $this;
    }

    public function getFichier(): ?string
    {
        return $this->fichier;
    }

    public function setFichier(string $fichier): static
    {
        $this->fichier = $fichier;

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

    public function getEtat(): ?EtatEnregistrement
    {
        return $this->etat;
    }

    public function setEtat(EtatEnregistrement $etat): static
    {
        $this->etat = $etat;

        return $this;
    }

    public function getMotifRefus(): ?string
    {
        return $this->motifRefus;
    }

    public function setMotifRefus(?string $motifRefus): static
    {
        $this->motifRefus = $motifRefus;

        return $this;
    }

    public function getDateDepot(): ?\DateTimeImmutable
    {
        return $this->dateDepot;
    }

    public function setDateDepot(\DateTimeImmutable $dateDepot): static
    {
        $this->dateDepot = $dateDepot;

        return $this;
    }

    public function getCompte(): ?Compte
    {
        return $this->compte;
    }

    public function setCompte(?Compte $compte): static
    {
        $this->compte = $compte;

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

    public function getVersion(): ?VersionAccessible
    {
        return $this->version;
    }

    public function setVersion(?VersionAccessible $version): static
    {
        $this->version = $version;

        return $this;
    }
}
