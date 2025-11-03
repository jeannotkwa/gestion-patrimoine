<?php

namespace App\Repository;

use App\Entity\Occupation;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Occupation>
 */
class OccupationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Occupation::class);
    }

    /**
     * Trouver les occupations actives pour un bien
     */
    public function findActiveByBien(int $bienId): array
    {
        $now = new \DateTime();

        return $this->createQueryBuilder('o')
            ->where('o.bien = :bienId')
            ->andWhere('o.dateDebutOccupation <= :now')
            ->andWhere('(o.dateFinOccupation IS NULL OR o.dateFinOccupation >= :now)')
            ->setParameter('bienId', $bienId)
            ->setParameter('now', $now)
            ->orderBy('o.dateDebutOccupation', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Trouver toutes les occupations pour un bien
     */
    public function findByBien(int $bienId): array
    {
        return $this->createQueryBuilder('o')
            ->where('o.bien = :bienId')
            ->setParameter('bienId', $bienId)
            ->orderBy('o.dateDebutOccupation', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Trouver les occupations par statut
     */
    public function findByStatut(string $statut): array
    {
        return $this->createQueryBuilder('o')
            ->where('o.statutOccupant = :statut')
            ->setParameter('statut', $statut)
            ->orderBy('o.dateDebutOccupation', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Trouver les agents proches de la retraite
     */
    public function findAgentsProchesRetraite(int $anneesRestantes = 5): array
    {
        $anneeActuelle = (int) (new \DateTime())->format('Y');
        $anneeLimite = $anneeActuelle + $anneesRestantes;

        return $this->createQueryBuilder('o')
            ->where('o.statutOccupant = :statut')
            ->andWhere('o.anneeLiberation <= :anneeLimite')
            ->andWhere('o.anneeLiberation >= :anneeActuelle')
            ->setParameter('statut', 'agent')
            ->setParameter('anneeLimite', $anneeLimite)
            ->setParameter('anneeActuelle', $anneeActuelle)
            ->orderBy('o.anneeLiberation', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Compter les occupations par statut
     */
    public function countByStatut(): array
    {
        return $this->createQueryBuilder('o')
            ->select('o.statutOccupant', 'COUNT(o.id) as nombre')
            ->groupBy('o.statutOccupant')
            ->getQuery()
            ->getResult();
    }

    /**
     * Trouver les occupations expirant bientôt
     */
    public function findExpirantBientot(int $jours = 30): array
    {
        $dateLimite = new \DateTime();
        $dateLimite->modify('+' . $jours . ' days');

        return $this->createQueryBuilder('o')
            ->where('o.dateFinOccupation IS NOT NULL')
            ->andWhere('o.dateFinOccupation <= :dateLimite')
            ->andWhere('o.dateFinOccupation >= :now')
            ->setParameter('dateLimite', $dateLimite)
            ->setParameter('now', new \DateTime())
            ->orderBy('o.dateFinOccupation', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Statistiques des occupations
     */
    public function getStatistiques(): array
    {
        $stats = [];

        // Total des occupations
        $stats['total'] = $this->createQueryBuilder('o')
            ->select('COUNT(o.id)')
            ->getQuery()
            ->getSingleScalarResult();

        // Occupations par statut
        $stats['par_statut'] = $this->countByStatut();

        // Agents proches de la retraite
        $stats['agents_proches_retraite'] = count($this->findAgentsProchesRetraite());

        // Contrats expirant bientôt
        $stats['contrats_expirant_bientot'] = count($this->findExpirantBientot());

        return $stats;
    }
}
