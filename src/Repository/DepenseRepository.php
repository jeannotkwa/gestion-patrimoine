<?php

namespace App\Repository;

use App\Entity\Depense;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Depense>
 */
class DepenseRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Depense::class);
    }

    public function save(Depense $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(Depense $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function findByBien(int $bienId): array
    {
        return $this->createQueryBuilder('d')
            ->leftJoin('d.bien', 'b')
            ->addSelect('b')
            ->where('b.id = :bienId')
            ->setParameter('bienId', $bienId)
            ->orderBy('d.dateDepense', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findByCategorie(string $categorie): array
    {
        return $this->createQueryBuilder('d')
            ->leftJoin('d.bien', 'b')
            ->addSelect('b')
            ->where('d.categorie = :categorie')
            ->setParameter('categorie', $categorie)
            ->orderBy('d.dateDepense', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findByFournisseur(string $fournisseur): array
    {
        return $this->createQueryBuilder('d')
            ->leftJoin('d.bien', 'b')
            ->addSelect('b')
            ->where('d.fournisseur LIKE :fournisseur')
            ->setParameter('fournisseur', '%' . $fournisseur . '%')
            ->orderBy('d.dateDepense', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findByDateRange(\DateTimeInterface $dateDebut, \DateTimeInterface $dateFin): array
    {
        return $this->createQueryBuilder('d')
            ->leftJoin('d.bien', 'b')
            ->addSelect('b')
            ->where('d.dateDepense >= :dateDebut')
            ->andWhere('d.dateDepense <= :dateFin')
            ->setParameter('dateDebut', $dateDebut)
            ->setParameter('dateFin', $dateFin)
            ->orderBy('d.dateDepense', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findNonPayees(): array
    {
        return $this->createQueryBuilder('d')
            ->leftJoin('d.bien', 'b')
            ->addSelect('b')
            ->where('d.payee = :payee')
            ->setParameter('payee', false)
            ->orderBy('d.dateDepense', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findDeductiblesFiscalement(): array
    {
        return $this->createQueryBuilder('d')
            ->leftJoin('d.bien', 'b')
            ->addSelect('b')
            ->where('d.deductibleFiscalement = :deductible')
            ->setParameter('deductible', true)
            ->orderBy('d.dateDepense', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function getTotalByCategorie(\DateTimeInterface $dateDebut, \DateTimeInterface $dateFin): array
    {
        return $this->createQueryBuilder('d')
            ->select('d.categorie', 'SUM(d.montant) as total')
            ->where('d.dateDepense >= :dateDebut')
            ->andWhere('d.dateDepense <= :dateFin')
            ->setParameter('dateDebut', $dateDebut)
            ->setParameter('dateFin', $dateFin)
            ->groupBy('d.categorie')
            ->orderBy('total', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function getTotalByBien(\DateTimeInterface $dateDebut, \DateTimeInterface $dateFin): array
    {
        return $this->createQueryBuilder('d')
            ->leftJoin('d.bien', 'b')
            ->select('b.titre', 'b.id', 'SUM(d.montant) as total')
            ->where('d.dateDepense >= :dateDebut')
            ->andWhere('d.dateDepense <= :dateFin')
            ->setParameter('dateDebut', $dateDebut)
            ->setParameter('dateFin', $dateFin)
            ->groupBy('b.id', 'b.titre')
            ->orderBy('total', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function getTotalDepenses(\DateTimeInterface $dateDebut, \DateTimeInterface $dateFin): string
    {
        $result = $this->createQueryBuilder('d')
            ->select('SUM(d.montant) as total')
            ->where('d.dateDepense >= :dateDebut')
            ->andWhere('d.dateDepense <= :dateFin')
            ->setParameter('dateDebut', $dateDebut)
            ->setParameter('dateFin', $dateFin)
            ->getQuery()
            ->getSingleScalarResult();

        return $result ?: '0';
    }

    public function countAll(): int
    {
        return $this->createQueryBuilder('d')
            ->select('COUNT(d.id)')
            ->getQuery()
            ->getSingleScalarResult();
    }
}
