<?php

namespace App\Tests\Repository;

use App\Entity\Auteur;
use App\Enum\StatutLivre;
use App\Enum\TypeVersion;
use App\Repository\LivreRepository;
use App\Repository\VersionAccessibleRepository;

/** UC01, UC02, UC11, UC12. */
final class CatalogueRepositoryTest extends RepositoryTestCase
{
    private function livres(): LivreRepository
    {
        return self::getContainer()->get(LivreRepository::class);
    }

    public function testSeulsLesLivresPubliesSontAuCatalogue(): void
    {
        $publie = $this->livre('Zzz publié');
        $brouillon = $this->livre('Zzz brouillon', StatutLivre::NON_PUBLIE);
        $this->livre('Zzz archivé', StatutLivre::ARCHIVE);

        self::assertSame(['Zzz publié'], $this->titres($this->livres()->rechercherPublies('Zzz')));
        self::assertCount(3, $this->livres()->rechercherPourGestion('Zzz'));
        self::assertSame($publie, $this->livres()->trouverPublie($publie->getId()));
        self::assertNull($this->livres()->trouverPublie($brouillon->getId()));
    }

    public function testRechercheParTitreAuteurEtIsbn(): void
    {
        $hugo = (new Auteur())->setPrenom('Victorzz')->setNom('Hugozz');
        $second = (new Auteur())->setNom('Secondzz');
        $this->enregistrer($second);
        $livre = $this->livre('Les Misérables zz', auteur: $hugo);
        $livre->addAuteur($second);
        $this->em->flush();
        $isbn = $livre->getIsbn();

        foreach (['Misérables zz', 'Hugozz', 'Victorzz Hugozz', 'Hugozz Victorzz', 'Secondzz', $isbn] as $terme) {
            // Relit depuis la base, pour voir les auteurs réellement chargés par la requête.
            $this->em->clear();
            $resultat = $this->livres()->rechercherPublies($terme);

            self::assertSame(['Les Misérables zz'], $this->titres($resultat), $terme);
            // Chercher un auteur ne doit pas faire disparaître les autres.
            self::assertCount(2, iterator_to_array($resultat)[0]->getAuteurs(), $terme);
        }
    }

    public function testLesCaracteresJokersSontPrisAuMotPres(): void
    {
        $this->livre('100 % lisible zz');
        $this->livre('100 pages zz');

        self::assertSame(['100 % lisible zz'], $this->titres($this->livres()->rechercherPublies('100 %')));
        self::assertCount(0, $this->livres()->rechercherPublies('_00 pages'));
    }

    public function testFiltresParFormatAuteurEtCategorie(): void
    {
        $auteur = (new Auteur())->setNom('Filtrezz');
        $audio = $this->livre('Filtre audio', auteur: $auteur);
        $this->version($audio, TypeVersion::AUDIO);
        $archive = $this->livre('Filtre audio archivé');
        $this->version($archive, TypeVersion::AUDIO, archivee: true);

        self::assertSame(['Filtre audio'], $this->titres($this->livres()->rechercherPublies('Filtre', TypeVersion::AUDIO)));
        self::assertCount(0, $this->livres()->rechercherPublies('Filtre', TypeVersion::BRAILLE_NUMERIQUE));
        self::assertSame(['Filtre audio'], $this->titres($this->livres()->rechercherPublies(auteur: $auteur)));
        self::assertSame(['Filtre audio archivé'], $this->titres($this->livres()->rechercherPublies(categorie: $archive->getCategorie())));
    }

    public function testPagination(): void
    {
        foreach (['Pagezz C', 'Pagezz A', 'Pagezz B'] as $titre) {
            $this->livre($titre);
        }

        $page2 = $this->livres()->rechercherPublies('Pagezz', page: 2, parPage: 2);

        self::assertCount(3, $page2);
        self::assertSame(['Pagezz C'], $this->titres($page2));
    }

    public function testLesVersionsArchiveesSontExclues(): void
    {
        $livre = $this->livre('Versions');
        $active = $this->version($livre, TypeVersion::TEXTE_STRUCTURE);
        $this->version($livre, TypeVersion::AUDIO, archivee: true);

        $versions = self::getContainer()->get(VersionAccessibleRepository::class)->trouverActivesDuLivre($livre);

        self::assertSame([$active], $versions);
    }
}
