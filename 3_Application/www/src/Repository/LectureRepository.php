<?php

namespace App\Repository;

use App\Entity\Compte;
use App\Entity\Lecture;
use App\Entity\Livre;
use App\Enum\StatutLivre;
use App\Enum\TypeVersion;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * Les périodes des statistiques incluent le début et excluent la fin. Il y a une ligne par compte
 * et par version : c'est la date de la dernière lecture qui situe une consultation dans la période.
 *
 * @extends ServiceEntityRepository<Lecture>
 */
class LectureRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Lecture::class);
    }

    /**
     * Historique (UC08), livres retirés compris : la page doit les signaler.
     *
     * @return list<Lecture>
     */
    public function trouverHistorique(Compte $compte): array
    {
        return $this->requeteDuCompte($compte)->getQuery()->getResult();
    }

    /** Dernière lecture non terminée et encore disponible (UC08, reprise depuis l'accueil). */
    public function trouverDerniereEnCours(Compte $compte): ?Lecture
    {
        return $this->requeteDuCompte($compte)
            ->andWhere('x.progression < 100')
            ->andWhere('v.dateArchivage IS NULL')
            ->andWhere('l.statut = :statut')
            ->setParameter('statut', StatutLivre::PUBLIE)
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }

    /** Lecture la plus récente d'un livre, tous formats confondus (UC06, changement de format). */
    public function trouverPourLivre(Compte $compte, Livre $livre): ?Lecture
    {
        return $this->requeteDuCompte($compte)
            ->andWhere('v.livre = :livre')
            ->setParameter('livre', $livre)
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }

    /** Droit à l'effacement (UC08). Renvoie le nombre de lectures supprimées. */
    public function effacerHistorique(Compte $compte): int
    {
        return $this->createQueryBuilder('x')
            ->delete()
            ->andWhere('x.compte = :compte')
            ->setParameter('compte', $compte)
            ->getQuery()
            ->execute();
    }

    /** Nombre d'historiques touchés par le retrait d'un livre (UC11). */
    public function compterPourLivre(Livre $livre): int
    {
        return (int) $this->createQueryBuilder('x')
            ->select('COUNT(x.id)')
            ->join('x.version', 'v')
            ->andWhere('v.livre = :livre')
            ->setParameter('livre', $livre)
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * Livres les plus lus (UC15).
     *
     * @return list<array{id: int, titre: string, consultations: int}>
     */
    public function compterConsultationsParLivre(\DateTimeImmutable $debut, \DateTimeImmutable $fin, int $limite = 10): array
    {
        return $this->requetePeriode($debut, $fin)
            ->select('l.id AS id', 'l.titre AS titre', 'COUNT(x.id) AS consultations')
            ->groupBy('l.id', 'l.titre')
            ->orderBy('consultations', 'DESC')
            ->addOrderBy('l.titre', 'ASC')
            ->setMaxResults($limite)
            ->getQuery()
            ->getArrayResult();
    }

    /**
     * Répartition par format (UC15).
     *
     * @return array<string, int> nombre de consultations par valeur de TypeVersion
     */
    public function compterConsultationsParFormat(\DateTimeImmutable $debut, \DateTimeImmutable $fin): array
    {
        $lignes = $this->requetePeriode($debut, $fin)
            ->select('v.type AS type', 'COUNT(x.id) AS consultations')
            ->groupBy('v.type')
            ->getQuery()
            ->getArrayResult();

        $repartition = [];
        foreach ($lignes as ['type' => $type, 'consultations' => $consultations]) {
            $repartition[$type instanceof TypeVersion ? $type->value : $type] = (int) $consultations;
        }

        return $repartition;
    }

    public function compterLecteursActifs(\DateTimeImmutable $debut, \DateTimeImmutable $fin): int
    {
        return (int) $this->requetePeriode($debut, $fin)
            ->select('COUNT(DISTINCT x.compte)')
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * Détail des consultations (UC15). Les lecteurs doivent être pseudonymisés avant affichage ou export.
     *
     * @return list<Lecture>
     */
    public function trouverConsultations(
        \DateTimeImmutable $debut,
        \DateTimeImmutable $fin,
        ?Livre $livre = null,
        ?TypeVersion $format = null,
    ): array {
        $qb = $this->requetePeriode($debut, $fin)
            ->addSelect('v', 'l')
            ->orderBy('x.dateDerniereLecture', 'DESC');

        if (null !== $livre) {
            $qb->andWhere('v.livre = :livre')->setParameter('livre', $livre);
        }

        if (null !== $format) {
            $qb->andWhere('v.type = :format')->setParameter('format', $format);
        }

        return $qb->getQuery()->getResult();
    }

    private function requeteDuCompte(Compte $compte): QueryBuilder
    {
        return $this->createQueryBuilder('x')
            ->addSelect('v', 'l')
            ->join('x.version', 'v')
            ->join('v.livre', 'l')
            ->andWhere('x.compte = :compte')
            ->setParameter('compte', $compte)
            ->orderBy('x.dateDerniereLecture', 'DESC')
            ->addOrderBy('x.id', 'DESC');
    }

    private function requetePeriode(\DateTimeImmutable $debut, \DateTimeImmutable $fin): QueryBuilder
    {
        return $this->createQueryBuilder('x')
            ->join('x.version', 'v')
            ->join('v.livre', 'l')
            ->andWhere('x.dateDerniereLecture >= :debut')
            ->andWhere('x.dateDerniereLecture < :fin')
            ->setParameter('debut', $debut)
            ->setParameter('fin', $fin);
    }
}
