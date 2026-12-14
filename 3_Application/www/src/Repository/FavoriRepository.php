<?php

namespace App\Repository;

use App\Entity\Compte;
use App\Entity\Favori;
use App\Enum\StatutLivre;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<Favori> */
class FavoriRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Favori::class);
    }

    /**
     * Favoris d'un compte (UC07), les plus récents d'abord. Les livres retirés du catalogue sont masqués.
     *
     * @return list<Favori>
     */
    public function trouverDuCompte(Compte $compte): array
    {
        return $this->createQueryBuilder('f')
            ->addSelect('l')
            ->join('f.livre', 'l')
            ->andWhere('f.compte = :compte')
            ->andWhere('l.statut = :statut')
            ->setParameter('compte', $compte)
            ->setParameter('statut', StatutLivre::PUBLIE)
            ->orderBy('f.dateAjout', 'DESC')
            ->addOrderBy('f.id', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
