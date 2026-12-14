<?php

namespace App\Tests\Repository;

use App\DataFixtures\AppFixtures;
use App\Entity\EnregistrementAudio;
use App\Enum\EtatEnregistrement;
use App\Enum\TypeVersion;
use App\Repository\CompteRepository;
use App\Repository\EnregistrementAudioRepository;
use App\Repository\LectureRepository;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

/** UC05, UC09, UC10, UC13 à UC16. */
final class AdministrationRepositoryTest extends RepositoryTestCase
{
    public function testEnregistrementsDuDonneurEtFileDeValidation(): void
    {
        $donneur = $this->compte('donneur@example.org');
        $livre = $this->livre('Enregistré');
        $creer = function (EtatEnregistrement $etat, string $date) use ($donneur, $livre): EnregistrementAudio {
            $enregistrement = (new EnregistrementAudio())
                ->setCompte($donneur)
                ->setLivre($livre)
                ->setChapitre('Chapitre 1')
                ->setFichier('test.mp3')
                ->setEtat($etat)
                ->setDateDepot(new \DateTimeImmutable($date));
            $this->enregistrer($enregistrement);

            return $enregistrement;
        };
        $ancien = $creer(EtatEnregistrement::EN_ATTENTE, '2001-01-01');
        $recent = $creer(EtatEnregistrement::EN_ATTENTE, '2001-02-01');
        $valide = $creer(EtatEnregistrement::VALIDE, '2001-03-01');

        $depot = self::getContainer()->get(EnregistrementAudioRepository::class);

        self::assertSame([$valide, $recent, $ancien], $depot->trouverDuDonneur($donneur));
        self::assertSame([$valide], $depot->trouverDuDonneur($donneur, EtatEnregistrement::VALIDE));
        self::assertSame([], $depot->trouverDuDonneur($this->compte('lecteur@example.org')));
        self::assertSame([$ancien, $recent], $depot->trouverEnAttente());
        self::assertSame(1, $depot->compterValidesDeposesEntre(new \DateTimeImmutable('2001-03-01'), new \DateTimeImmutable('2001-04-01')));
        self::assertSame(0, $depot->compterValidesDeposesEntre(new \DateTimeImmutable('2001-02-01'), new \DateTimeImmutable('2001-03-01')));
    }

    public function testStatistiquesSurUnePeriode(): void
    {
        $lecteur = $this->compte('lecteur@example.org');
        $donneur = $this->compte('donneur@example.org');
        $populaire = $this->livre('Populaire');
        $audio = $this->version($populaire);
        $texte = $this->version($this->livre('Discret'), TypeVersion::TEXTE_STRUCTURE);
        $this->lecture($lecteur, $audio, '2001-01-01 00:00');
        $this->lecture($donneur, $audio, '2001-01-15');
        $this->lecture($lecteur, $texte, '2001-01-20');
        // Fin de période exclue.
        $this->lecture($donneur, $texte, '2001-02-01 00:00');

        $lectures = self::getContainer()->get(LectureRepository::class);
        $debut = new \DateTimeImmutable('2001-01-01');
        $fin = new \DateTimeImmutable('2001-02-01');

        $palmares = $lectures->compterConsultationsParLivre($debut, $fin);
        self::assertSame(['Populaire', 'Discret'], array_column($palmares, 'titre'));
        self::assertEquals([2, 1], array_column($palmares, 'consultations'));
        self::assertEquals(['audio' => 2, 'texte_structure' => 1], $lectures->compterConsultationsParFormat($debut, $fin));
        self::assertSame(2, $lectures->compterLecteursActifs($debut, $fin));
        self::assertCount(3, $lectures->trouverConsultations($debut, $fin));
        self::assertCount(2, $lectures->trouverConsultations($debut, $fin, $populaire));
        self::assertCount(1, $lectures->trouverConsultations($debut, $fin, format: TypeVersion::TEXTE_STRUCTURE));
    }

    public function testRechercheDesComptesEtRoles(): void
    {
        $comptes = self::getContainer()->get(CompteRepository::class);

        self::assertCount(6, $comptes->rechercher());
        self::assertCount(1, $comptes->rechercher('superadmin@'));
        self::assertCount(1, $comptes->rechercher('Lecteur Test'));
        self::assertSame(1, $comptes->compterActifsParRole('ROLE_SUPER_ADMIN'));
        // Le compte en attente et le compte désactivé ne comptent pas.
        self::assertSame(1, $comptes->compterActifsParRole('ROLE_USER'));
        self::assertSame(
            [$this->compte('admin@example.org'), $this->compte('superadmin@example.org')],
            $comptes->trouverActifsParRoles(['ROLE_ADMIN', 'ROLE_SUPER_ADMIN']),
        );
    }

    public function testRenouvellementDuHachage(): void
    {
        $compte = $this->compte('lecteur@example.org');
        $hasher = self::getContainer()->get(UserPasswordHasherInterface::class);
        $nouveau = $hasher->hashPassword($compte, AppFixtures::MOT_DE_PASSE);

        self::getContainer()->get(CompteRepository::class)->upgradePassword($compte, $nouveau);
        $this->em->refresh($compte);

        self::assertSame($nouveau, $compte->getMotDePasseHache());
    }
}
