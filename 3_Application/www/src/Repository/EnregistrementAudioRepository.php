<?php

namespace App\Repository;

use App\Entity\Compte;
use App\Entity\EnregistrementAudio;
use App\Enum\EtatEnregistrement;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<EnregistrementAudio> */
class EnregistrementAudioRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, EnregistrementAudio::class);
    }

    /**
     * Enregistrements d'un donneur de voix (UC10), filtrables par état.
     *
     * @return list<EnregistrementAudio>
     */
    public function trouverDuDonneur(Compte $compte, ?EtatEnregistrement $etat = null): array
    {
        $qb = $this->createQueryBuilder('e')
            ->addSelect('l')
            ->join('e.livre', 'l')
            ->andWhere('e.compte = :compte')
            ->setParameter('compte', $compte)
            ->orderBy('e.dateDepot', 'DESC')
            ->addOrderBy('e.id', 'DESC');

        if (null !== $etat) {
            $qb->andWhere('e.etat = :etat')->setParameter('etat', $etat);
        }

        return $qb->getQuery()->getResult();
    }

    /**
     * File de validation (UC13), les plus anciens d'abord.
     *
     * @return list<EnregistrementAudio>
     */
    public function trouverEnAttente(): array
    {
        return $this->createQueryBuilder('e')
            ->addSelect('l', 'c')
            ->join('e.livre', 'l')
            ->join('e.compte', 'c')
            ->andWhere('e.etat = :etat')
            ->setParameter('etat', EtatEnregistrement::EN_ATTENTE)
            ->orderBy('e.dateDepot', 'ASC')
            ->addOrderBy('e.id', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Enregistrements validés (UC15), comptés sur leur date de dépôt : la date de validation
     * n'est pas conservée. Début inclus, fin exclue.
     */
    public function compterValidesDeposesEntre(\DateTimeImmutable $debut, \DateTimeImmutable $fin): int
    {
        return (int) $this->createQueryBuilder('e')
            ->select('COUNT(e.id)')
            ->andWhere('e.etat = :etat')
            ->andWhere('e.dateDepot >= :debut')
            ->andWhere('e.dateDepot < :fin')
            ->setParameter('etat', EtatEnregistrement::VALIDE)
            ->setParameter('debut', $debut)
            ->setParameter('fin', $fin)
            ->getQuery()
            ->getSingleScalarResult();
    }
}
