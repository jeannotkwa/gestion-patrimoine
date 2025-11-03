<?php

namespace App\Repository;

use App\Entity\Proprietaire;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Proprietaire>
 */
class ProprietaireRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Proprietaire::class);
    }

    public function save(Proprietaire $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(Proprietaire $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function findByNom(string $search): array
    {
        return $this->createQueryBuilder('p')
            ->leftJoin('p.personne', 'personne')
            ->where('personne.nom LIKE :search')
            ->orWhere('personne.prenom LIKE :search')
            ->orWhere('CONCAT(personne.prenom, \' \', personne.nom) LIKE :search')
            ->orWhere('p.nomSociete LIKE :search')
            ->setParameter('search', '%' . $search . '%')
            ->orderBy('personne.nom', 'ASC')
            ->addOrderBy('personne.prenom', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findByTypePropriete(string $type): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.typePropriete = :type')
            ->setParameter('type', $type)
            ->getQuery()
            ->getResult();
    }

    public function findBySiret(string $siret): ?Proprietaire
    {
        return $this->createQueryBuilder('p')
            ->where('p.siret = :siret')
            ->setParameter('siret', $siret)
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function countAll(): int
    {
        return $this->createQueryBuilder('p')
            ->select('COUNT(p.id)')
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function findWithBiens(int $id): ?Proprietaire
    {
        return $this->createQueryBuilder('p')
            ->leftJoin('p.biens', 'b')
            ->addSelect('b')
            ->where('p.id = :id')
            ->setParameter('id', $id)
            ->getQuery()
            ->getOneOrNullResult();
    }
}
