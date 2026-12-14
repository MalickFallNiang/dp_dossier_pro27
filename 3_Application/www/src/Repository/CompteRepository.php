<?php

namespace App\Repository;

use App\Entity\Compte;
use App\Enum\EtatCompte;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Tools\Pagination\Paginator;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Security\Core\Exception\UnsupportedUserException;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\PasswordUpgraderInterface;

/**
 * @extends ServiceEntityRepository<Compte>
 *
 * @implements PasswordUpgraderInterface<Compte>
 */
class CompteRepository extends ServiceEntityRepository implements PasswordUpgraderInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Compte::class);
    }

    /** Appelée par Symfony à la connexion quand le hachage du mot de passe est à renouveler (UC05). */
    public function upgradePassword(PasswordAuthenticatedUserInterface $user, string $newHashedPassword): void
    {
        if (!$user instanceof Compte) {
            throw new UnsupportedUserException(\sprintf('Compte attendu, "%s" reçu.', $user::class));
        }

        $user->setMotDePasseHache($newHashedPassword);
        $this->getEntityManager()->flush();
    }

    /**
     * Liste des comptes par nom, prénom ou e-mail (UC14, UC16).
     *
     * @return Paginator<Compte>
     */
    public function rechercher(?string $terme = null, int $page = 1, int $parPage = 20): Paginator
    {
        $qb = $this->createQueryBuilder('c')
            ->addSelect('r', 'p')
            ->join('c.role', 'r')
            ->join('c.parametresAccessibilite', 'p')
            ->orderBy('c.nom', 'ASC')
            ->addOrderBy('c.prenom', 'ASC')
            ->addOrderBy('c.id', 'ASC')
            ->setFirstResult((max(1, $page) - 1) * $parPage)
            ->setMaxResults($parPage);

        $terme = trim((string) $terme);
        if ('' !== $terme) {
            $qb->andWhere("c.email LIKE :terme OR CONCAT(c.prenom, ' ', c.nom) LIKE :terme OR CONCAT(c.nom, ' ', c.prenom) LIKE :terme")
                ->setParameter('terme', '%'.addcslashes($terme, '%_\\').'%');
        }

        return new Paginator($qb);
    }

    /**
     * Comptes actifs ayant l'un des rôles, par exemple les administrateurs à prévenir (UC09).
     *
     * @param list<string> $roles
     *
     * @return list<Compte>
     */
    public function trouverActifsParRoles(array $roles): array
    {
        return $this->createQueryBuilder('c')
            ->join('c.role', 'r')
            ->andWhere('r.libelle IN (:roles)')
            ->andWhere('c.etat = :etat')
            ->setParameter('roles', $roles)
            ->setParameter('etat', EtatCompte::ACTIF)
            ->orderBy('c.id', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /** Sert à protéger le dernier super administrateur (UC16). */
    public function compterActifsParRole(string $role): int
    {
        return (int) $this->createQueryBuilder('c')
            ->select('COUNT(c.id)')
            ->join('c.role', 'r')
            ->andWhere('r.libelle = :role')
            ->andWhere('c.etat = :etat')
            ->setParameter('role', $role)
            ->setParameter('etat', EtatCompte::ACTIF)
            ->getQuery()
            ->getSingleScalarResult();
    }
}
