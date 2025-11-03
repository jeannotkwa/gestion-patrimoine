<?php

namespace App\Service;

use Doctrine\ORM\EntityManagerInterface;

class DashboardService
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    public function getDashboardStats(int $periode = 30): array
    {
        $connection = $this->entityManager->getConnection();

        // Statistiques générales
        $stats = [
            'general' => $this->getGeneralStats($connection),
            'financier' => $this->getFinancialStats($connection, $periode),
            'repartitions' => $this->getRepartitions($connection, $periode),
            'alertes' => $this->getAlertes($connection)
        ];

        return $stats;
    }

    private function getGeneralStats($connection): array
    {
        $sql = "
            SELECT
                (SELECT COUNT(*) FROM bien) as total_biens,
                (SELECT COUNT(*) FROM bien WHERE disponible = 1) as biens_disponibles,
                (SELECT COUNT(*) FROM bien WHERE disponible = 0) as biens_louees,
                (SELECT COUNT(*) FROM proprietaire) as total_proprietaires,
                (SELECT COUNT(*) FROM locataire) as total_locataires,
                (SELECT COUNT(*) FROM contrat) as total_contrats,
                (SELECT COUNT(*) FROM document) as total_documents
        ";

        $stmt = $connection->prepare($sql);
        $result = $stmt->executeQuery()->fetchAssociative();

        return [
            'totalBiens' => (int) $result['total_biens'],
            'biensDisponibles' => (int) $result['biens_disponibles'],
            'biensLouees' => (int) $result['biens_louees'],
            'totalProprietaires' => (int) $result['total_proprietaires'],
            'totalLocataires' => (int) $result['total_locataires'],
            'totalContrats' => (int) $result['total_contrats'],
            'totalDocuments' => (int) $result['total_documents']
        ];
    }

    private function getFinancialStats($connection, int $periode): array
    {
        $dateDebut = (new \DateTime())->sub(new \DateInterval('P' . $periode . 'D'))->format('Y-m-d');
        $dateFin = (new \DateTime())->format('Y-m-d');

        $sql = "
            SELECT
                COALESCE(SUM(CASE WHEN valeur_estimee IS NOT NULL THEN valeur_estimee ELSE 0 END), 0) as valeur_totale_patrimoine,
                COALESCE((SELECT SUM(montant) FROM depense WHERE date_depense BETWEEN :dateDebut AND :dateFin), 0) as total_depenses,
                COALESCE((SELECT SUM(montant) FROM revenu WHERE date_revenu BETWEEN :dateDebut AND :dateFin), 0) as total_revenus,
                COALESCE((SELECT SUM(montant) FROM revenu WHERE categorie = 'loyer' AND date_revenu BETWEEN :dateDebut AND :dateFin), 0) as total_loyers
        ";

        $stmt = $connection->prepare($sql);
        $stmt->executeQuery(['dateDebut' => $dateDebut, 'dateFin' => $dateFin]);
        $result = $stmt->executeQuery()->fetchAssociative();

        $totalRevenus = (float) $result['total_revenus'];
        $totalDepenses = (float) $result['total_depenses'];
        $valeurTotalePatrimoine = (float) $result['valeur_totale_patrimoine'];

        $beneficeNet = $totalRevenus - $totalDepenses;
        $tauxRendement = $valeurTotalePatrimoine > 0 ? (($totalRevenus * 12) / $valeurTotalePatrimoine) * 100 : 0;

        return [
            'valeurTotalePatrimoine' => number_format($valeurTotalePatrimoine, 2, ',', ' '),
            'totalDepenses' => number_format($totalDepenses, 2, ',', ' '),
            'totalRevenus' => number_format($totalRevenus, 2, ',', ' '),
            'totalLoyers' => number_format((float) $result['total_loyers'], 2, ',', ' '),
            'beneficeNet' => number_format($beneficeNet, 2, ',', ' '),
            'tauxRendement' => number_format($tauxRendement, 2, ',', ' ')
        ];
    }

    private function getRepartitions($connection, int $periode): array
    {
        $dateDebut = (new \DateTime())->sub(new \DateInterval('P' . $periode . 'D'))->format('Y-m-d');
        $dateFin = (new \DateTime())->format('Y-m-d');

        return [
            'biensByType' => $this->getBiensByType($connection),
            'biensByCategory' => $this->getBiensByCategory($connection),
            'depensesByCategorie' => $this->getDepensesByCategorie($connection, $dateDebut, $dateFin),
            'revenusByCategorie' => $this->getRevenusByCategorie($connection, $dateDebut, $dateFin)
        ];
    }

    private function getAlertes($connection): array
    {
        $dateExpiration = (new \DateTime())->add(new \DateInterval('P30D'))->format('Y-m-d');

        $sql = "
            SELECT
                (SELECT COUNT(*) FROM contrat WHERE statut = 'actif' AND date_fin IS NOT NULL AND date_fin <= :dateExpiration) as contrats_expirants,
                (SELECT COUNT(*) FROM document WHERE date_expiration IS NOT NULL AND date_expiration <= :dateExpiration) as documents_expirants,
                (SELECT COUNT(*) FROM depense WHERE payee = 0) as depenses_non_payees,
                (SELECT COUNT(*) FROM revenu WHERE encaisse = 0) as revenus_non_encaisses
        ";

        $stmt = $connection->prepare($sql);
        $stmt->executeQuery(['dateExpiration' => $dateExpiration]);
        $result = $stmt->executeQuery()->fetchAssociative();

        return [
            'contratsExpirants' => (int) $result['contrats_expirants'],
            'documentsExpirants' => (int) $result['documents_expirants'],
            'depensesNonPayees' => (int) $result['depenses_non_payees'],
            'revenusNonEncaisses' => (int) $result['revenus_non_encaisses']
        ];
    }

    private function getBiensByType($connection): array
    {
        $sql = "
            SELECT t.libelle, COUNT(b.id) as nombre
            FROM bien b
            LEFT JOIN type_de_bien t ON b.type_id = t.id
            GROUP BY t.id, t.libelle
        ";

        $stmt = $connection->prepare($sql);
        return $stmt->executeQuery()->fetchAllAssociative();
    }

    private function getBiensByCategory($connection): array
    {
        $sql = "
            SELECT c.libelle, COUNT(b.id) as nombre
            FROM bien b
            LEFT JOIN category c ON b.category_id = c.id
            GROUP BY c.id, c.libelle
        ";

        $stmt = $connection->prepare($sql);
        return $stmt->executeQuery()->fetchAllAssociative();
    }

    private function getDepensesByCategorie($connection, string $dateDebut, string $dateFin): array
    {
        $sql = "
            SELECT categorie, SUM(montant) as total
            FROM depense
            WHERE date_depense BETWEEN :dateDebut AND :dateFin
            GROUP BY categorie
        ";

        $stmt = $connection->prepare($sql);
        $stmt->executeQuery(['dateDebut' => $dateDebut, 'dateFin' => $dateFin]);
        return $stmt->executeQuery()->fetchAllAssociative();
    }

    private function getRevenusByCategorie($connection, string $dateDebut, string $dateFin): array
    {
        $sql = "
            SELECT categorie, SUM(montant) as total
            FROM revenu
            WHERE date_revenu BETWEEN :dateDebut AND :dateFin
            GROUP BY categorie
        ";

        $stmt = $connection->prepare($sql);
        $stmt->executeQuery(['dateDebut' => $dateDebut, 'dateFin' => $dateFin]);
        return $stmt->executeQuery()->fetchAllAssociative();
    }
}
