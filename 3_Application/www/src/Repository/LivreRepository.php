<?php

namespace App\Repository;

use App\Entity\Auteur;
use App\Entity\Categorie;
use App\Entity\Livre;
use App\Entity\VersionAccessible;
use App\Enum\StatutLivre;
use App\Enum\TypeVersion;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\ORM\Tools\Pagination\Paginator;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<Livre> */
class LivreRepository extends ServiceEntityRepository
{
    public const PAR_PAGE = 10;

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Livre::class);
    }

    /**
     * Catalogue public (UC01) : livres publiés, filtrés par titre, auteur ou ISBN,
     * format disponible, auteur et catégorie.
     *
     * @return Paginator<Livre>
     */
    public function rechercherPublies(
        ?string $terme = null,
        ?TypeVersion $format = null,
        ?Auteur $auteur = null,
        ?Categorie $categorie = null,
        int $page = 1,
        int $parPage = self::PAR_PAGE,
    ): Paginator {
        $qb = $this->requeteListe($terme)
            ->andWhere('l.statut = :statut')
            ->setParameter('statut', StatutLivre::PUBLIE);

        if (null !== $format) {
            $qb->andWhere(\sprintf(
                'EXISTS (SELECT v.id FROM %s v WHERE v.livre = l AND v.type = :format AND v.dateArchivage IS NULL)',
                VersionAccessible::class,
            ))->setParameter('format', $format);
        }

        if (null !== $auteur) {
            // MEMBER OF plutôt qu'une jointure filtrée : tous les auteurs du livre restent chargés.
            $qb->andWhere(':auteur MEMBER OF l.auteurs')->setParameter('auteur', $auteur);
        }

        if (null !== $categorie) {
            $qb->andWhere('l.categorie = :categorie')->setParameter('categorie', $categorie);
        }

        return $this->paginer($qb, $page, $parPage);
    }

    /** Fiche publique (UC02) : null si le livre n'existe pas ou n'est pas publié. */
    public function trouverPublie(int $id): ?Livre
    {
        return $this->findOneBy(['id' => $id, 'statut' => StatutLivre::PUBLIE]);
    }

    /**
     * Gestion des livres (UC11) : tous les statuts.
     *
     * @return Paginator<Livre>
     */
    public function rechercherPourGestion(?string $terme = null, int $page = 1, int $parPage = self::PAR_PAGE): Paginator
    {
        return $this->paginer($this->requeteListe($terme), $page, $parPage);
    }

    private function requeteListe(?string $terme): QueryBuilder
    {
        $qb = $this->createQueryBuilder('l')
            ->addSelect('c', 'a')
            ->join('l.categorie', 'c')
            ->leftJoin('l.auteurs', 'a')
            ->orderBy('l.titre', 'ASC')
            ->addOrderBy('l.id', 'ASC');

        $terme = trim((string) $terme);
        if ('' !== $terme) {
            $qb->andWhere(\sprintf(
                'l.titre LIKE :terme OR l.isbn = :isbn OR EXISTS (SELECT r.id FROM %s r WHERE r MEMBER OF l.auteurs'
                ." AND (CONCAT(COALESCE(r.prenom, ''), ' ', r.nom) LIKE :terme OR CONCAT(r.nom, ' ', COALESCE(r.prenom, '')) LIKE :terme))",
                Auteur::class,
            ))
                ->setParameter('terme', '%'.addcslashes($terme, '%_\\').'%')
                ->setParameter('isbn', $terme);
        }

        return $qb;
    }

    /** @return Paginator<Livre> */
    private function paginer(QueryBuilder $qb, int $page, int $parPage): Paginator
    {
        $qb->setFirstResult((max(1, $page) - 1) * $parPage)->setMaxResults($parPage);

        return new Paginator($qb);
    }
}
