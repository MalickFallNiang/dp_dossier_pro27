<?php

namespace App\Tests\Repository;

use App\Entity\Auteur;
use App\Entity\Categorie;
use App\Entity\Compte;
use App\Entity\Lecture;
use App\Entity\Livre;
use App\Entity\VersionAccessible;
use App\Enum\OrigineVersion;
use App\Enum\StatutLivre;
use App\Enum\TypeVersion;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

/** Suppose les fixtures chargées dans la base de test. Tout ce qu'un test écrit est annulé. */
abstract class RepositoryTestCase extends KernelTestCase
{
    protected EntityManagerInterface $em;

    protected function setUp(): void
    {
        self::bootKernel();
        $this->em = self::getContainer()->get(EntityManagerInterface::class);
        $this->em->beginTransaction();
    }

    protected function tearDown(): void
    {
        $this->em->rollback();
        parent::tearDown();
    }

    protected function compte(string $email): Compte
    {
        return $this->em->getRepository(Compte::class)->findOneBy(['email' => $email]);
    }

    protected function enregistrer(object ...$objets): void
    {
        foreach ($objets as $objet) {
            $this->em->persist($objet);
        }
        $this->em->flush();
    }

    protected function livre(string $titre, StatutLivre $statut = StatutLivre::PUBLIE, ?Auteur $auteur = null): Livre
    {
        static $numero = 0;
        ++$numero;

        $categorie = (new Categorie())->setLibelle('Catégorie de test '.$numero);
        $livre = (new Livre())
            ->setTitre($titre)
            ->setIsbn('TEST-'.$numero)
            ->setLangue('fr')
            ->setStatut($statut)
            ->setCategorie($categorie);

        if (null !== $auteur) {
            $livre->addAuteur($auteur);
            $this->em->persist($auteur);
        }

        $this->enregistrer($categorie, $livre);

        return $livre;
    }

    protected function version(Livre $livre, TypeVersion $type = TypeVersion::AUDIO, bool $archivee = false): VersionAccessible
    {
        $version = (new VersionAccessible())
            ->setType($type)
            ->setOrigine(OrigineVersion::IMPORT)
            ->setFichierChiffre('test.enc')
            ->setDateArchivage($archivee ? new \DateTimeImmutable() : null);
        $livre->addVersion($version);
        $this->enregistrer($version);

        return $version;
    }

    protected function lecture(Compte $compte, VersionAccessible $version, string $date, float $progression = 10): Lecture
    {
        $lecture = (new Lecture())
            ->setCompte($compte)
            ->setVersion($version)
            ->setProgression($progression)
            ->setDateDerniereLecture(new \DateTimeImmutable($date));
        $this->enregistrer($lecture);

        return $lecture;
    }

    /**
     * @param iterable<Livre> $livres
     *
     * @return list<string>
     */
    protected function titres(iterable $livres): array
    {
        $titres = [];
        foreach ($livres as $livre) {
            $titres[] = $livre->getTitre();
        }

        return $titres;
    }
}
