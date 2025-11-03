<?php

namespace App\Repository;

use App\Entity\Document;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Document>
 */
class DocumentRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Document::class);
    }

    public function save(Document $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(Document $entity, bool $flush = false): void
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
            ->orderBy('d.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findByContrat(int $contratId): array
    {
        return $this->createQueryBuilder('d')
            ->leftJoin('d.contrat', 'c')
            ->addSelect('c')
            ->where('c.id = :contratId')
            ->setParameter('contratId', $contratId)
            ->orderBy('d.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findByProprietaire(int $proprietaireId): array
    {
        return $this->createQueryBuilder('d')
            ->leftJoin('d.proprietaire', 'p')
            ->addSelect('p')
            ->where('p.id = :proprietaireId')
            ->setParameter('proprietaireId', $proprietaireId)
            ->orderBy('d.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findByLocataire(int $locataireId): array
    {
        return $this->createQueryBuilder('d')
            ->leftJoin('d.locataire', 'l')
            ->addSelect('l')
            ->where('l.id = :locataireId')
            ->setParameter('locataireId', $locataireId)
            ->orderBy('d.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findByTypeDocument(string $type): array
    {
        return $this->createQueryBuilder('d')
            ->where('d.typeDocument = :type')
            ->setParameter('type', $type)
            ->orderBy('d.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findByTitre(string $titre): array
    {
        return $this->createQueryBuilder('d')
            ->where('d.titre LIKE :titre')
            ->setParameter('titre', '%' . $titre . '%')
            ->orderBy('d.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findByTags(string $tag): array
    {
        return $this->createQueryBuilder('d')
            ->where('d.tags LIKE :tag')
            ->setParameter('tag', '%' . $tag . '%')
            ->orderBy('d.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findByStatut(string $statut): array
    {
        return $this->createQueryBuilder('d')
            ->where('d.statut = :statut')
            ->setParameter('statut', $statut)
            ->orderBy('d.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findExpirants(int $jours): array
    {
        $dateExpiration = new \DateTime();
        $dateExpiration->add(new \DateInterval('P' . $jours . 'D'));

        return $this->createQueryBuilder('d')
            ->where('d.dateExpiration IS NOT NULL')
            ->andWhere('d.dateExpiration <= :dateExpiration')
            ->andWhere('d.dateExpiration >= :today')
            ->setParameter('dateExpiration', $dateExpiration)
            ->setParameter('today', new \DateTime())
            ->orderBy('d.dateExpiration', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findExpires(): array
    {
        return $this->createQueryBuilder('d')
            ->where('d.dateExpiration IS NOT NULL')
            ->andWhere('d.dateExpiration < :today')
            ->setParameter('today', new \DateTime())
            ->orderBy('d.dateExpiration', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findObligatoiresManquants(int $bienId): array
    {
        // Cette méthode pourrait être utilisée pour trouver les documents obligatoires manquants
        // pour un bien spécifique (ex: diagnostic de performance énergétique, etc.)
        return $this->createQueryBuilder('d')
            ->leftJoin('d.bien', 'b')
            ->where('b.id = :bienId')
            ->andWhere('d.obligatoire = :obligatoire')
            ->setParameter('bienId', $bienId)
            ->setParameter('obligatoire', true)
            ->getQuery()
            ->getResult();
    }

    public function findByExtension(string $extension): array
    {
        return $this->createQueryBuilder('d')
            ->where('d.extension = :extension')
            ->setParameter('extension', $extension)
            ->orderBy('d.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findPublics(): array
    {
        return $this->createQueryBuilder('d')
            ->where('d.public = :public')
            ->setParameter('public', true)
            ->orderBy('d.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function getTotalTaille(): int
    {
        $result = $this->createQueryBuilder('d')
            ->select('SUM(d.taille) as total')
            ->getQuery()
            ->getSingleScalarResult();

        return (int) ($result ?: 0);
    }

    public function countAll(): int
    {
        return $this->createQueryBuilder('d')
            ->select('COUNT(d.id)')
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function countByType(): array
    {
        return $this->createQueryBuilder('d')
            ->select('d.typeDocument', 'COUNT(d.id) as nombre')
            ->groupBy('d.typeDocument')
            ->orderBy('nombre', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
