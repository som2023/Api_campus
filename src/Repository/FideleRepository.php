<?php

namespace App\Repository;

use App\Entity\Fidele;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Fidele>
 */
class FideleRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Fidele::class);
    }

    //    /**
    //     * @return Fidele[] Returns an array of Fidele objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('f')
    //            ->andWhere('f.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('f.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Fidele
    //    {
    //        return $this->createQueryBuilder('f')
    //            ->andWhere('f.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
        /**
     * Recherche un fidèle par nom, prénom, téléphone ou email
     */
    public function search(string $searchTerm): ?Fidele
    {
        return $this->createQueryBuilder('f')
            ->where('f.nom LIKE :searchTerm')
            ->orWhere('f.prenom LIKE :searchTerm')
            ->orWhere('f.telephone LIKE :searchTerm')
            ->orWhere('f.email LIKE :searchTerm')
            ->setParameter('searchTerm', '%' . $searchTerm . '%')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }

    /**
     * Recherche multiple (pour une recherche avancée)
     */
    public function searchMultiple(string $searchTerm): array
    {
        return $this->createQueryBuilder('f')
            ->where('f.nom LIKE :searchTerm')
            ->orWhere('f.prenom LIKE :searchTerm')
            ->orWhere('f.telephone LIKE :searchTerm')
            ->orWhere('f.email LIKE :searchTerm')
            ->setParameter('searchTerm', '%' . $searchTerm . '%')
            ->orderBy('f.nom', 'ASC')
            ->addOrderBy('f.prenom', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
