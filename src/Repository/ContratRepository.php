<?php

namespace App\Repository;

use App\Entity\Contrat;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Contrat>
 */
class ContratRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Contrat::class);
    }

    public function save(Contrat $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(Contrat $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function findByReference(string $reference): ?Contrat
    {
        return $this->createQueryBuilder('c')
            ->where('c.reference = :reference')
            ->setParameter('reference', $reference)
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function findByStatut(string $statut): array
    {
        return $this->createQueryBuilder('c')
            ->where('c.statut = :statut')
            ->setParameter('statut', $statut)
            ->orderBy('c.dateDebut', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findByTypeContrat(string $type): array
    {
        return $this->createQueryBuilder('c')
            ->where('c.typeContrat = :type')
            ->setParameter('type', $type)
            ->orderBy('c.dateDebut', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findByBien(int $bienId): array
    {
        return $this->createQueryBuilder('c')
            ->leftJoin('c.bien', 'b')
            ->leftJoin('c.locataire', 'l')
            ->leftJoin('l.personne', 'lp')
            ->addSelect('b', 'l', 'lp')
            ->where('b.id = :bienId')
            ->setParameter('bienId', $bienId)
            ->orderBy('c.dateDebut', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findByLocataire(int $locataireId): array
    {
        return $this->createQueryBuilder('c')
            ->leftJoin('c.bien', 'b')
            ->leftJoin('c.locataire', 'l')
            ->leftJoin('l.personne', 'lp')
            ->addSelect('b', 'l', 'lp')
            ->where('l.id = :locataireId')
            ->setParameter('locataireId', $locataireId)
            ->orderBy('c.dateDebut', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findActifs(): array
    {
        $today = new \DateTime();

        return $this->createQueryBuilder('c')
            ->leftJoin('c.bien', 'b')
            ->leftJoin('c.locataire', 'l')
            ->leftJoin('l.personne', 'lp')
            ->addSelect('b', 'l', 'lp')
            ->where('c.statut = :statut')
            ->andWhere('c.dateDebut <= :today')
            ->andWhere('(c.dateFin IS NULL OR c.dateFin >= :today)')
            ->setParameter('statut', 'actif')
            ->setParameter('today', $today)
            ->orderBy('c.dateDebut', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findExpirantDans(int $jours): array
    {
        $dateFin = new \DateTime();
        $dateFin->add(new \DateInterval('P' . $jours . 'D'));

        return $this->createQueryBuilder('c')
            ->leftJoin('c.bien', 'b')
            ->leftJoin('c.locataire', 'l')
            ->leftJoin('l.personne', 'lp')
            ->addSelect('b', 'l', 'lp')
            ->where('c.statut = :statut')
            ->andWhere('c.dateFin IS NOT NULL')
            ->andWhere('c.dateFin <= :dateFin')
            ->andWhere('c.dateFin >= :today')
            ->setParameter('statut', 'actif')
            ->setParameter('dateFin', $dateFin)
            ->setParameter('today', new \DateTime())
            ->orderBy('c.dateFin', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function countAll(): int
    {
        return $this->createQueryBuilder('c')
            ->select('COUNT(c.id)')
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function countByStatut(): array
    {
        return $this->createQueryBuilder('c')
            ->select('c.statut', 'COUNT(c.id) as nombre')
            ->groupBy('c.statut')
            ->getQuery()
            ->getResult();
    }
}
