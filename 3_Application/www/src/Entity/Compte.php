<?php

namespace App\Entity;

use App\Enum\EtatCompte;
use App\Repository\CompteRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

#[ORM\Entity(repositoryClass: CompteRepository::class)]
class Compte implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private ?string $nom = null;

    #[ORM\Column(length: 100)]
    private ?string $prenom = null;

    #[ORM\Column(length: 180, unique: true)]
    private ?string $email = null;

    #[ORM\Column(length: 255)]
    private ?string $motDePasseHache = null;

    #[ORM\Column(enumType: EtatCompte::class)]
    private EtatCompte $etat = EtatCompte::EN_ATTENTE;

    #[ORM\Column()]
    private bool $declarationEmpechement = false;

    #[ORM\Column()]
    private bool $consentementRGPD = false;

    #[ORM\Column()]
    private ?\DateTimeImmutable $dateCreation = null;

    #[ORM\ManyToOne(targetEntity: Role::class)]
    #[ORM\JoinColumn(nullable: false)]
    private ?Role $role = null;

    #[ORM\OneToOne(targetEntity: ParametresAccessibilite::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\JoinColumn(nullable: false)]
    private ParametresAccessibilite $parametresAccessibilite;

    public function __construct()
    {
        $this->parametresAccessibilite = new ParametresAccessibilite();
        $this->dateCreation = new \DateTimeImmutable();
    }

    public function getUserIdentifier(): string
    {
        return (string) $this->email;
    }

    /** @return list<string> */
    public function getRoles(): array
    {
        return null === $this->role ? [] : [(string) $this->role->getLibelle()];
    }

    public function getPassword(): ?string
    {
        return $this->motDePasseHache;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getPrenom(): ?string
    {
        return $this->prenom;
    }

    public function setPrenom(string $prenom): static
    {
        $this->prenom = $prenom;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function getMotDePasseHache(): ?string
    {
        return $this->motDePasseHache;
    }

    public function setMotDePasseHache(string $motDePasseHache): static
    {
        $this->motDePasseHache = $motDePasseHache;

        return $this;
    }

    public function getEtat(): ?EtatCompte
    {
        return $this->etat;
    }

    public function setEtat(EtatCompte $etat): static
    {
        $this->etat = $etat;

        return $this;
    }

    public function isDeclarationEmpechement(): ?bool
    {
        return $this->declarationEmpechement;
    }

    public function setDeclarationEmpechement(bool $declarationEmpechement): static
    {
        $this->declarationEmpechement = $declarationEmpechement;

        return $this;
    }

    public function isConsentementRGPD(): ?bool
    {
        return $this->consentementRGPD;
    }

    public function setConsentementRGPD(bool $consentementRGPD): static
    {
        $this->consentementRGPD = $consentementRGPD;

        return $this;
    }

    public function getDateCreation(): ?\DateTimeImmutable
    {
        return $this->dateCreation;
    }

    public function setDateCreation(\DateTimeImmutable $dateCreation): static
    {
        $this->dateCreation = $dateCreation;

        return $this;
    }

    public function getRole(): ?Role
    {
        return $this->role;
    }

    public function setRole(?Role $role): static
    {
        $this->role = $role;

        return $this;
    }

    public function getParametresAccessibilite(): ?ParametresAccessibilite
    {
        return $this->parametresAccessibilite;
    }

    public function setParametresAccessibilite(ParametresAccessibilite $parametresAccessibilite): static
    {
        $this->parametresAccessibilite = $parametresAccessibilite;

        return $this;
    }
}
