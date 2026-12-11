<?php

namespace App\Repository;

use App\Entity\ParametresAccessibilite;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<ParametresAccessibilite> */
class ParametresAccessibiliteRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ParametresAccessibilite::class);
    }
}
