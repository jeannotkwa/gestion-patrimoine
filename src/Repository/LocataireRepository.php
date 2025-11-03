<?php

namespace App\Repository;

use App\Entity\Locataire;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Locataire>
 */
class LocataireRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Locataire::class);
    }

    public function save(Locataire $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(Locataire $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function findByNom(string $search): array
    {
        return $this->createQueryBuilder('l')
            ->leftJoin('l.personne', 'personne')
            ->where('personne.nom LIKE :search')
            ->orWhere('personne.prenom LIKE :search')
            ->orWhere('CONCAT(personne.prenom, \' \', personne.nom) LIKE :search')
            ->setParameter('search', '%' . $search . '%')
            ->orderBy('personne.nom', 'ASC')
            ->addOrderBy('personne.prenom', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findByTypeLocataire(string $type): array
    {
        return $this->createQueryBuilder('l')
            ->where('l.typeLocataire = :type')
            ->setParameter('type', $type)
            ->getQuery()
            ->getResult();
    }

    public function findBySituationFamiliale(string $situation): array
    {
        return $this->createQueryBuilder('l')
            ->where('l.situationFamiliale = :situation')
            ->setParameter('situation', $situation)
            ->getQuery()
            ->getResult();
    }

    public function findByEmployeur(string $employeur): array
    {
        return $this->createQueryBuilder('l')
            ->where('l.nomEmployeur LIKE :employeur')
            ->setParameter('employeur', '%' . $employeur . '%')
            ->getQuery()
            ->getResult();
    }

    public function countAll(): int
    {
        return $this->createQueryBuilder('l')
            ->select('COUNT(l.id)')
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function findWithContrats(int $id): ?Locataire
    {
        return $this->createQueryBuilder('l')
            ->leftJoin('l.personne', 'p')
            ->addSelect('p')
            ->where('l.id = :id')
            ->setParameter('id', $id)
            ->getQuery()
            ->getOneOrNullResult();
    }
}
