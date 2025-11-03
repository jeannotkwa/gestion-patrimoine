<?php

namespace App\Repository;

use App\Entity\Bien;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Bien>
 */
class BienRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Bien::class);
    }

    public function save(Bien $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(Bien $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function findByTitre(string $titre): array
    {
        return $this->createQueryBuilder('b')
            ->where('b.titre LIKE :titre')
            ->setParameter('titre', '%' . $titre . '%')
            ->orderBy('b.titre', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findByAdresse(string $adresse): array
    {
        return $this->createQueryBuilder('b')
            ->where('b.adresse LIKE :adresse')
            ->orWhere('b.ville LIKE :adresse')
            ->orWhere('b.codePostal LIKE :adresse')
            ->setParameter('adresse', '%' . $adresse . '%')
            ->orderBy('b.ville', 'ASC')
            ->addOrderBy('b.adresse', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findByType(int $typeId): array
    {
        return $this->createQueryBuilder('b')
            ->leftJoin('b.type', 't')
            ->addSelect('t')
            ->where('t.id = :typeId')
            ->setParameter('typeId', $typeId)
            ->orderBy('b.titre', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findByCategory(int $categoryId): array
    {
        return $this->createQueryBuilder('b')
            ->leftJoin('b.category', 'c')
            ->addSelect('c')
            ->where('c.id = :categoryId')
            ->setParameter('categoryId', $categoryId)
            ->orderBy('b.titre', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findByProprietaire(int $proprietaireId): array
    {
        return $this->createQueryBuilder('b')
            ->leftJoin('b.proprietaires', 'p')
            ->leftJoin('p.personne', 'personne')
            ->addSelect('p', 'personne')
            ->where('p.id = :proprietaireId')
            ->setParameter('proprietaireId', $proprietaireId)
            ->orderBy('b.titre', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findDisponibles(): array
    {
        return $this->createQueryBuilder('b')
            ->leftJoin('b.type', 't')
            ->leftJoin('b.category', 'c')
            ->addSelect('t', 'c')
            ->where('b.disponible = :disponible')
            ->setParameter('disponible', true)
            ->orderBy('b.titre', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findLouees(): array
    {
        return $this->createQueryBuilder('b')
            ->leftJoin('b.type', 't')
            ->leftJoin('b.category', 'c')
            ->leftJoin('b.contrats', 'co')
            ->addSelect('t', 'c', 'co')
            ->where('b.disponible = :disponible')
            ->setParameter('disponible', false)
            ->orderBy('b.titre', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findByValeurRange(string $min, string $max): array
    {
        return $this->createQueryBuilder('b')
            ->leftJoin('b.type', 't')
            ->leftJoin('b.category', 'c')
            ->addSelect('t', 'c')
            ->where('b.valeurEstimee >= :min')
            ->andWhere('b.valeurEstimee <= :max')
            ->setParameter('min', $min)
            ->setParameter('max', $max)
            ->orderBy('b.valeurEstimee', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findBySurfaceRange(string $min, string $max): array
    {
        return $this->createQueryBuilder('b')
            ->leftJoin('b.type', 't')
            ->leftJoin('b.category', 'c')
            ->addSelect('t', 'c')
            ->where('b.surface >= :min')
            ->andWhere('b.surface <= :max')
            ->setParameter('min', $min)
            ->setParameter('max', $max)
            ->orderBy('b.surface', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function getTotalValeurEstimee(): string
    {
        $result = $this->createQueryBuilder('b')
            ->select('SUM(b.valeurEstimee) as total')
            ->where('b.valeurEstimee IS NOT NULL')
            ->getQuery()
            ->getSingleScalarResult();

        return $result ?: '0';
    }

    public function getTotalSurface(): string
    {
        $result = $this->createQueryBuilder('b')
            ->select('SUM(b.surface) as total')
            ->where('b.surface IS NOT NULL')
            ->getQuery()
            ->getSingleScalarResult();

        return $result ?: '0';
    }

    public function countAll(): int
    {
        return $this->createQueryBuilder('b')
            ->select('COUNT(b.id)')
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function countDisponibles(): int
    {
        return $this->createQueryBuilder('b')
            ->select('COUNT(b.id)')
            ->where('b.disponible = :disponible')
            ->setParameter('disponible', true)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function countLouees(): int
    {
        return $this->createQueryBuilder('b')
            ->select('COUNT(b.id)')
            ->where('b.disponible = :disponible')
            ->setParameter('disponible', false)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function countByType(): array
    {
        return $this->createQueryBuilder('b')
            ->leftJoin('b.type', 't')
            ->select('t.libelle', 'COUNT(b.id) as nombre')
            ->groupBy('t.id', 't.libelle')
            ->orderBy('nombre', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function countByCategory(): array
    {
        return $this->createQueryBuilder('b')
            ->leftJoin('b.category', 'c')
            ->select('c.libelle', 'COUNT(b.id) as nombre')
            ->groupBy('c.id', 'c.libelle')
            ->orderBy('nombre', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findWithAllRelations(int $id): ?Bien
    {
        return $this->createQueryBuilder('b')
            ->leftJoin('b.type', 't')
            ->leftJoin('b.category', 'c')
            ->leftJoin('b.proprietaires', 'p')
            ->leftJoin('p.personne', 'personne')
            ->leftJoin('b.contrats', 'co')
            ->leftJoin('co.locataire', 'l')
            ->leftJoin('l.personne', 'locatairePersonne')
            ->addSelect('t', 'c', 'p', 'personne', 'co', 'l', 'locatairePersonne')
            ->where('b.id = :id')
            ->setParameter('id', $id)
            ->getQuery()
            ->getOneOrNullResult();
    }
}
