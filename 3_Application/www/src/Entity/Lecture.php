<?php

namespace App\Entity;

use App\Repository\LectureRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: LectureRepository::class)]
#[ORM\UniqueConstraint(columns: ['compte_id', 'version_id'])]
class Lecture
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column()]
    private int $dernierePosition = 0;

    #[ORM\Column()]
    private float $progression = 0.0;

    #[ORM\Column()]
    private ?\DateTimeImmutable $dateDebut = null;

    #[ORM\Column()]
    private ?\DateTimeImmutable $dateDerniereLecture = null;

    #[ORM\ManyToOne(targetEntity: Compte::class)]
    #[ORM\JoinColumn(nullable: false)]
    private ?Compte $compte = null;

    #[ORM\ManyToOne(targetEntity: VersionAccessible::class)]
    #[ORM\JoinColumn(nullable: false)]
    private ?VersionAccessible $version = null;

    public function __construct()
    {
        $this->dateDebut = new \DateTimeImmutable();
        $this->dateDerniereLecture = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDernierePosition(): ?int
    {
        return $this->dernierePosition;
    }

    public function setDernierePosition(int $dernierePosition): static
    {
        $this->dernierePosition = $dernierePosition;

        return $this;
    }

    public function getProgression(): ?float
    {
        return $this->progression;
    }

    public function setProgression(float $progression): static
    {
        $this->progression = $progression;

        return $this;
    }

    public function getDateDebut(): ?\DateTimeImmutable
    {
        return $this->dateDebut;
    }

    public function setDateDebut(\DateTimeImmutable $dateDebut): static
    {
        $this->dateDebut = $dateDebut;

        return $this;
    }

    public function getDateDerniereLecture(): ?\DateTimeImmutable
    {
        return $this->dateDerniereLecture;
    }

    public function setDateDerniereLecture(\DateTimeImmutable $dateDerniereLecture): static
    {
        $this->dateDerniereLecture = $dateDerniereLecture;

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
