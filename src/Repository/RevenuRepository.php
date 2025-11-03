<?php

namespace App\Repository;

use App\Entity\Revenu;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Revenu>
 */
class RevenuRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Revenu::class);
    }

    public function save(Revenu $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(Revenu $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function findByBien(int $bienId): array
    {
        return $this->createQueryBuilder('r')
            ->leftJoin('r.bien', 'b')
            ->addSelect('b')
            ->where('b.id = :bienId')
            ->setParameter('bienId', $bienId)
            ->orderBy('r.dateRevenu', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findByContrat(int $contratId): array
    {
        return $this->createQueryBuilder('r')
            ->leftJoin('r.contrat', 'c')
            ->leftJoin('r.bien', 'b')
            ->addSelect('c', 'b')
            ->where('c.id = :contratId')
            ->setParameter('contratId', $contratId)
            ->orderBy('r.dateRevenu', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findByCategorie(string $categorie): array
    {
        return $this->createQueryBuilder('r')
            ->leftJoin('r.bien', 'b')
            ->addSelect('b')
            ->where('r.categorie = :categorie')
            ->setParameter('categorie', $categorie)
            ->orderBy('r.dateRevenu', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findBySource(string $source): array
    {
        return $this->createQueryBuilder('r')
            ->leftJoin('r.bien', 'b')
            ->addSelect('b')
            ->where('r.source LIKE :source')
            ->setParameter('source', '%' . $source . '%')
            ->orderBy('r.dateRevenu', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findByDateRange(\DateTimeInterface $dateDebut, \DateTimeInterface $dateFin): array
    {
        return $this->createQueryBuilder('r')
            ->leftJoin('r.bien', 'b')
            ->addSelect('b')
            ->where('r.dateRevenu >= :dateDebut')
            ->andWhere('r.dateRevenu <= :dateFin')
            ->setParameter('dateDebut', $dateDebut)
            ->setParameter('dateFin', $dateFin)
            ->orderBy('r.dateRevenu', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findNonEncaisses(): array
    {
        return $this->createQueryBuilder('r')
            ->leftJoin('r.bien', 'b')
            ->addSelect('b')
            ->where('r.encaisse = :encaisse')
            ->setParameter('encaisse', false)
            ->orderBy('r.dateRevenu', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findImposables(): array
    {
        return $this->createQueryBuilder('r')
            ->leftJoin('r.bien', 'b')
            ->addSelect('b')
            ->where('r.imposable = :imposable')
            ->setParameter('imposable', true)
            ->orderBy('r.dateRevenu', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function getTotalByCategorie(\DateTimeInterface $dateDebut, \DateTimeInterface $dateFin): array
    {
        return $this->createQueryBuilder('r')
            ->select('r.categorie', 'SUM(r.montant) as total')
            ->where('r.dateRevenu >= :dateDebut')
            ->andWhere('r.dateRevenu <= :dateFin')
            ->setParameter('dateDebut', $dateDebut)
            ->setParameter('dateFin', $dateFin)
            ->groupBy('r.categorie')
            ->orderBy('total', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function getTotalByBien(\DateTimeInterface $dateDebut, \DateTimeInterface $dateFin): array
    {
        return $this->createQueryBuilder('r')
            ->leftJoin('r.bien', 'b')
            ->select('b.titre', 'b.id', 'SUM(r.montant) as total')
            ->where('r.dateRevenu >= :dateDebut')
            ->andWhere('r.dateRevenu <= :dateFin')
            ->setParameter('dateDebut', $dateDebut)
            ->setParameter('dateFin', $dateFin)
            ->groupBy('b.id', 'b.titre')
            ->orderBy('total', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function getTotalRevenus(\DateTimeInterface $dateDebut, \DateTimeInterface $dateFin): string
    {
        $result = $this->createQueryBuilder('r')
            ->select('SUM(r.montant) as total')
            ->where('r.dateRevenu >= :dateDebut')
            ->andWhere('r.dateRevenu <= :dateFin')
            ->setParameter('dateDebut', $dateDebut)
            ->setParameter('dateFin', $dateFin)
            ->getQuery()
            ->getSingleScalarResult();

        return $result ?: '0';
    }

    public function getTotalLoyers(\DateTimeInterface $dateDebut, \DateTimeInterface $dateFin): string
    {
        $result = $this->createQueryBuilder('r')
            ->select('SUM(r.montant) as total')
            ->where('r.categorie = :categorie')
            ->andWhere('r.dateRevenu >= :dateDebut')
            ->andWhere('r.dateRevenu <= :dateFin')
            ->setParameter('categorie', 'loyer')
            ->setParameter('dateDebut', $dateDebut)
            ->setParameter('dateFin', $dateFin)
            ->getQuery()
            ->getSingleScalarResult();

        return $result ?: '0';
    }

    public function countAll(): int
    {
        return $this->createQueryBuilder('r')
            ->select('COUNT(r.id)')
            ->getQuery()
            ->getSingleScalarResult();
    }
}
