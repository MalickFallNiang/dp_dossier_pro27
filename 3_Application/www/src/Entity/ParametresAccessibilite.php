<?php

namespace App\Entity;

use App\Enum\TypeVersion;
use App\Repository\ParametresAccessibiliteRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ParametresAccessibiliteRepository::class)]
class ParametresAccessibilite
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column()]
    private bool $modeSimplifie = false;

    #[ORM\Column(length: 20)]
    private string $contraste = 'standard';

    #[ORM\Column()]
    private int $tailleTexte = 100;

    #[ORM\Column(enumType: TypeVersion::class, nullable: true)]
    private ?TypeVersion $formatPrefere = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $voix = null;

    #[ORM\Column()]
    private float $vitesseAudio = 1.0;

    #[ORM\Column()]
    private bool $transcriptionAuto = false;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $tableBraille = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function isModeSimplifie(): ?bool
    {
        return $this->modeSimplifie;
    }

    public function setModeSimplifie(bool $modeSimplifie): static
    {
        $this->modeSimplifie = $modeSimplifie;

        return $this;
    }

    public function getContraste(): ?string
    {
        return $this->contraste;
    }

    public function setContraste(string $contraste): static
    {
        $this->contraste = $contraste;

        return $this;
    }

    public function getTailleTexte(): ?int
    {
        return $this->tailleTexte;
    }

    public function setTailleTexte(int $tailleTexte): static
    {
        $this->tailleTexte = $tailleTexte;

        return $this;
    }

    public function getFormatPrefere(): ?TypeVersion
    {
        return $this->formatPrefere;
    }

    public function setFormatPrefere(?TypeVersion $formatPrefere): static
    {
        $this->formatPrefere = $formatPrefere;

        return $this;
    }

    public function getVoix(): ?string
    {
        return $this->voix;
    }

    public function setVoix(?string $voix): static
    {
        $this->voix = $voix;

        return $this;
    }

    public function getVitesseAudio(): ?float
    {
        return $this->vitesseAudio;
    }

    public function setVitesseAudio(float $vitesseAudio): static
    {
        $this->vitesseAudio = $vitesseAudio;

        return $this;
    }

    public function isTranscriptionAuto(): ?bool
    {
        return $this->transcriptionAuto;
    }

    public function setTranscriptionAuto(bool $transcriptionAuto): static
    {
        $this->transcriptionAuto = $transcriptionAuto;

        return $this;
    }

    public function getTableBraille(): ?string
    {
        return $this->tableBraille;
    }

    public function setTableBraille(?string $tableBraille): static
    {
        $this->tableBraille = $tableBraille;

        return $this;
    }
}
