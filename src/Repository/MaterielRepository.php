<?php

namespace App\Repository;

use App\Entity\Materiel;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class MaterielRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Materiel::class);
    }

    public function findAvecCategorie(?string $recherche = null): array
    {
        $query = $this->createQueryBuilder('m')
            ->leftJoin('m.categorie', 'c')
            ->addSelect('c')
            ->orderBy('m.nom', 'ASC');

        if ($recherche !== null && $recherche !== '') {
            $query
                ->andWhere('m.nom LIKE :recherche')
                ->setParameter('recherche', '%' . $recherche . '%');
        }

        return $query->getQuery()->getResult();
    }
}
