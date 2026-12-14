<?php

namespace App\DataFixtures;

use App\Entity\Compte;
use App\Entity\Role;
use App\Enum\EtatCompte;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

/** Données de développement et de test, jamais chargées en production. */
class AppFixtures extends Fixture
{
    public const MOT_DE_PASSE = 'MotDePasse-Test-2026';

    public function __construct(private readonly UserPasswordHasherInterface $hasher)
    {
    }

    public function load(ObjectManager $manager): void
    {
        $roles = [];
        foreach (['ROLE_USER', 'ROLE_DONNEUR', 'ROLE_ADMIN', 'ROLE_SUPER_ADMIN'] as $libelle) {
            $roles[$libelle] = (new Role())->setLibelle($libelle);
            $manager->persist($roles[$libelle]);
        }

        $comptes = [
            ['lecteur@example.org', 'Lecteur', 'ROLE_USER', EtatCompte::ACTIF],
            ['donneur@example.org', 'Donneur', 'ROLE_DONNEUR', EtatCompte::ACTIF],
            ['admin@example.org', 'Admin', 'ROLE_ADMIN', EtatCompte::ACTIF],
            ['superadmin@example.org', 'SuperAdmin', 'ROLE_SUPER_ADMIN', EtatCompte::ACTIF],
            ['attente@example.org', 'Attente', 'ROLE_USER', EtatCompte::EN_ATTENTE],
            ['desactive@example.org', 'Desactive', 'ROLE_USER', EtatCompte::DESACTIVE],
        ];

        foreach ($comptes as [$email, $prenom, $role, $etat]) {
            $compte = (new Compte())
                ->setEmail($email)
                ->setPrenom($prenom)
                ->setNom('Test')
                ->setRole($roles[$role])
                ->setEtat($etat)
                ->setConsentementRGPD(true);
            $compte->setMotDePasseHache($this->hasher->hashPassword($compte, self::MOT_DE_PASSE));
            $manager->persist($compte);
        }

        $manager->flush();
    }
}
