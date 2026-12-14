<?php

namespace App\Tests\Repository;

use App\Entity\Favori;
use App\Enum\StatutLivre;
use App\Enum\TypeVersion;
use App\Repository\FavoriRepository;
use App\Repository\LectureRepository;

/** UC06, UC07, UC08, UC11. */
final class EspaceUtilisateurRepositoryTest extends RepositoryTestCase
{
    private function lectures(): LectureRepository
    {
        return self::getContainer()->get(LectureRepository::class);
    }

    public function testFavorisDuCompteSansLesLivresRetires(): void
    {
        $lecteur = $this->compte('lecteur@example.org');
        $visible = (new Favori())->setCompte($lecteur)->setLivre($this->livre('Favori visible'));
        $retire = (new Favori())->setCompte($lecteur)->setLivre($this->livre('Favori retiré', StatutLivre::ARCHIVE));
        $autre = (new Favori())->setCompte($this->compte('donneur@example.org'))->setLivre($visible->getLivre());
        $this->enregistrer($visible, $retire, $autre);

        self::assertSame([$visible], self::getContainer()->get(FavoriRepository::class)->trouverDuCompte($lecteur));
    }

    public function testHistoriqueEtReprise(): void
    {
        $lecteur = $this->compte('lecteur@example.org');
        $livre = $this->livre('En cours');
        $texte = $this->lecture($lecteur, $this->version($livre, TypeVersion::TEXTE_STRUCTURE), '2026-01-01');
        $audio = $this->lecture($lecteur, $this->version($livre), '2026-02-01');
        $fini = $this->lecture($lecteur, $this->version($this->livre('Fini')), '2026-03-01', 100);
        $retire = $this->lecture($lecteur, $this->version($this->livre('Retiré', StatutLivre::ARCHIVE)), '2026-04-01');
        $this->lecture($this->compte('donneur@example.org'), $texte->getVersion(), '2026-05-01');

        self::assertSame([$retire, $fini, $audio, $texte], $this->lectures()->trouverHistorique($lecteur));
        self::assertSame($audio, $this->lectures()->trouverDerniereEnCours($lecteur));
        self::assertSame($audio, $this->lectures()->trouverPourLivre($lecteur, $livre));
        self::assertSame(3, $this->lectures()->compterPourLivre($livre));
    }

    public function testEffacerHistoriqueNeToucheQueLeCompte(): void
    {
        $lecteur = $this->compte('lecteur@example.org');
        $donneur = $this->compte('donneur@example.org');
        $version = $this->version($this->livre('Effacement'));
        $this->lecture($lecteur, $version, '2026-01-01');
        $this->lecture($donneur, $version, '2026-01-01');

        self::assertSame(1, $this->lectures()->effacerHistorique($lecteur));
        self::assertSame([], $this->lectures()->trouverHistorique($lecteur));
        self::assertCount(1, $this->lectures()->trouverHistorique($donneur));
    }
}
