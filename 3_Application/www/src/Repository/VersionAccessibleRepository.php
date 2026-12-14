<?php

namespace App\Repository;

use App\Entity\Livre;
use App\Entity\VersionAccessible;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<VersionAccessible> */
class VersionAccessibleRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, VersionAccessible::class);
    }

    /**
     * Versions non archivées d'un livre (UC02, UC06, UC11, UC12).
     *
     * @return list<VersionAccessible>
     */
    public function trouverActivesDuLivre(Livre $livre): array
    {
        return $this->findBy(['livre' => $livre, 'dateArchivage' => null], ['dateAjout' => 'ASC', 'id' => 'ASC']);
    }
}
