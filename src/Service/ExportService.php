<?php

namespace App\Service;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Response;

class ExportService
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    public function exportBiensCSV(): Response
    {
        $connection = $this->entityManager->getConnection();
        $sql = "
            SELECT
                b.titre,
                b.adresse,
                b.code_postal,
                b.ville,
                b.surface,
                b.valeur_estimee,
                b.loyer_mensuel,
                b.disponible,
                t.libelle as type_bien,
                c.libelle as categorie
            FROM bien b
            LEFT JOIN type_de_bien t ON b.type_id = t.id
            LEFT JOIN category c ON b.category_id = c.id
            ORDER BY b.titre
        ";

        $stmt = $connection->prepare($sql);
        $biens = $stmt->executeQuery()->fetchAllAssociative();

        $csv = $this->arrayToCSV($biens);

        $response = new Response($csv);
        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', 'attachment; filename="biens_' . date('Y-m-d') . '.csv"');

        return $response;
    }

    public function exportContratsCSV(): Response
    {
        $connection = $this->entityManager->getConnection();
        $sql = "
            SELECT
                c.reference,
                c.type_contrat,
                b.titre as bien_titre,
                CONCAT(lp.prenom, ' ', lp.nom) as locataire_nom,
                c.date_debut,
                c.date_fin,
                c.montant_loyer,
                c.montant_charges,
                c.statut
            FROM contrat c
            LEFT JOIN bien b ON c.bien_id = b.id
            LEFT JOIN locataire l ON c.locataire_id = l.id
            LEFT JOIN personne lp ON l.personne_id = lp.id
            ORDER BY c.date_debut DESC
        ";

        $stmt = $connection->prepare($sql);
        $contrats = $stmt->executeQuery()->fetchAllAssociative();

        $csv = $this->arrayToCSV($contrats);

        $response = new Response($csv);
        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', 'attachment; filename="contrats_' . date('Y-m-d') . '.csv"');

        return $response;
    }

    public function exportDepensesCSV(string $dateDebut = null, string $dateFin = null): Response
    {
        $connection = $this->entityManager->getConnection();

        $sql = "
            SELECT
                d.libelle,
                d.montant,
                d.date_depense,
                d.categorie,
                d.sous_categorie,
                d.fournisseur,
                d.payee,
                b.titre as bien_titre
            FROM depense d
            LEFT JOIN bien b ON d.bien_id = b.id
        ";

        $params = [];
        if ($dateDebut && $dateFin) {
            $sql .= " WHERE d.date_depense BETWEEN :dateDebut AND :dateFin";
            $params['dateDebut'] = $dateDebut;
            $params['dateFin'] = $dateFin;
        }

        $sql .= " ORDER BY d.date_depense DESC";

        $stmt = $connection->prepare($sql);
        $depenses = $stmt->executeQuery($params)->fetchAllAssociative();

        $csv = $this->arrayToCSV($depenses);

        $response = new Response($csv);
        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', 'attachment; filename="depenses_' . date('Y-m-d') . '.csv"');

        return $response;
    }

    public function exportRevenusCSV(string $dateDebut = null, string $dateFin = null): Response
    {
        $connection = $this->entityManager->getConnection();

        $sql = "
            SELECT
                r.libelle,
                r.montant,
                r.date_revenu,
                r.categorie,
                r.encaisse,
                b.titre as bien_titre
            FROM revenu r
            LEFT JOIN bien b ON r.bien_id = b.id
        ";

        $params = [];
        if ($dateDebut && $dateFin) {
            $sql .= " WHERE r.date_revenu BETWEEN :dateDebut AND :dateFin";
            $params['dateDebut'] = $dateDebut;
            $params['dateFin'] = $dateFin;
        }

        $sql .= " ORDER BY r.date_revenu DESC";

        $stmt = $connection->prepare($sql);
        $revenus = $stmt->executeQuery($params)->fetchAllAssociative();

        $csv = $this->arrayToCSV($revenus);

        $response = new Response($csv);
        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', 'attachment; filename="revenus_' . date('Y-m-d') . '.csv"');

        return $response;
    }

    public function exportLocatairesCSV(): Response
    {
        $connection = $this->entityManager->getConnection();
        $sql = "
            SELECT
                p.nom,
                p.prenom,
                p.email,
                p.telephone,
                p.adresse,
                p.code_postal,
                p.ville,
                l.type_locataire,
                l.employeur,
                l.salaire_mensuel,
                l.situation_familiale,
                l.nombre_enfants,
                l.garant_nom,
                l.garant_salaire,
                l.statut
            FROM locataire l
            LEFT JOIN personne p ON l.personne_id = p.id
            ORDER BY p.nom, p.prenom
        ";

        $stmt = $connection->prepare($sql);
        $locataires = $stmt->executeQuery()->fetchAllAssociative();

        $csv = $this->arrayToCSV($locataires);

        $response = new Response($csv);
        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', 'attachment; filename="locataires_' . date('Y-m-d') . '.csv"');

        return $response;
    }

    public function exportDocumentsCSV(): Response
    {
        $connection = $this->entityManager->getConnection();
        $sql = "
            SELECT
                d.titre,
                d.type_document,
                d.date_upload,
                d.date_expiration,
                d.taille_fichier,
                d.chemin_fichier,
                b.titre as bien_titre,
                CONCAT(p.prenom, ' ', p.nom) as proprietaire_nom,
                d.statut
            FROM document d
            LEFT JOIN bien b ON d.bien_id = b.id
            LEFT JOIN proprietaire pr ON d.proprietaire_id = pr.id
            LEFT JOIN personne p ON pr.personne_id = p.id
            ORDER BY d.date_upload DESC
        ";

        $stmt = $connection->prepare($sql);
        $documents = $stmt->executeQuery()->fetchAllAssociative();

        $csv = $this->arrayToCSV($documents);

        $response = new Response($csv);
        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', 'attachment; filename="documents_' . date('Y-m-d') . '.csv"');

        return $response;
    }

    private function arrayToCSV(array $data): string
    {
        if (empty($data)) {
            return '';
        }

        $headers = array_keys($data[0]);
        $csv = implode(';', $headers) . "\n";

        foreach ($data as $row) {
            $csvRow = [];
            foreach ($headers as $header) {
                $value = $row[$header] ?? '';
                // Échapper les guillemets et les points-virgules
                if (is_string($value) && (strpos($value, ';') !== false || strpos($value, '"') !== false)) {
                    $value = '"' . str_replace('"', '""', $value) . '"';
                }
                $csvRow[] = $value;
            }
            $csv .= implode(';', $csvRow) . "\n";
        }

        // Ajouter le BOM pour l'encodage UTF-8
        return "\xEF\xBB\xBF" . $csv;
    }
}
