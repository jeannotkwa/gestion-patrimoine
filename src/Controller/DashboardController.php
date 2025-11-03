<?php

namespace App\Controller;

use App\Repository\BienRepository;
use App\Repository\ContratRepository;
use App\Repository\DepenseRepository;
use App\Repository\RevenuRepository;
use App\Repository\DocumentRepository;
use App\Repository\ProprietaireRepository;
use App\Repository\LocataireRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/dashboard')]
class DashboardController extends AbstractController
{
    private BienRepository $bienRepository;
    private ContratRepository $contratRepository;
    private DepenseRepository $depenseRepository;
    private RevenuRepository $revenuRepository;
    private DocumentRepository $documentRepository;
    private ProprietaireRepository $proprietaireRepository;
    private LocataireRepository $locataireRepository;

    public function __construct(
        BienRepository $bienRepository,
        ContratRepository $contratRepository,
        DepenseRepository $depenseRepository,
        RevenuRepository $revenuRepository,
        DocumentRepository $documentRepository,
        ProprietaireRepository $proprietaireRepository,
        LocataireRepository $locataireRepository
    ) {
        $this->bienRepository = $bienRepository;
        $this->contratRepository = $contratRepository;
        $this->depenseRepository = $depenseRepository;
        $this->revenuRepository = $revenuRepository;
        $this->documentRepository = $documentRepository;
        $this->proprietaireRepository = $proprietaireRepository;
        $this->locataireRepository = $locataireRepository;
    }

    #[Route('', methods: ['GET'])]
    public function index(Request $request): JsonResponse
    {
        $dateDebut = $request->query->get('dateDebut', (new \DateTime('first day of this month'))->format('Y-m-d'));
        $dateFin = $request->query->get('dateFin', (new \DateTime('last day of this month'))->format('Y-m-d'));

        $dateDebutObj = new \DateTime($dateDebut);
        $dateFinObj = new \DateTime($dateFin);

        // Statistiques générales
        $totalBiens = $this->bienRepository->countAll();
        $biensDisponibles = $this->bienRepository->countDisponibles();
        $biensLouees = $this->bienRepository->countLouees();
        $totalProprietaires = $this->proprietaireRepository->countAll();
        $totalLocataires = $this->locataireRepository->countAll();
        $totalContrats = $this->contratRepository->countAll();
        $totalDocuments = $this->documentRepository->countAll();

        // Valeurs financières
        $valeurTotalePatrimoine = $this->bienRepository->getTotalValeurEstimee();
        $totalDepenses = $this->depenseRepository->getTotalDepenses($dateDebutObj, $dateFinObj);
        $totalRevenus = $this->revenuRepository->getTotalRevenus($dateDebutObj, $dateFinObj);
        $totalLoyers = $this->revenuRepository->getTotalLoyers($dateDebutObj, $dateFinObj);

        // Calcul du bénéfice net
        $beneficeNet = bcsub($totalRevenus, $totalDepenses, 2);
        $tauxRendement = '0';
        if ($valeurTotalePatrimoine && $valeurTotalePatrimoine !== '0') {
            // Calcul du rendement annuel estimé
            $revenusMensuels = $totalLoyers ?: '0';
            $revenusAnnuels = bcmul($revenusMensuels, '12', 2);
            $tauxRendement = bcdiv(bcmul($revenusAnnuels, '100', 2), $valeurTotalePatrimoine, 2);
        }

        // Répartitions
        $biensByType = $this->bienRepository->countByType();
        $biensByCategory = $this->bienRepository->countByCategory();
        $contratsByStatut = $this->contratRepository->countByStatut();
        $depensesByCategorie = $this->depenseRepository->getTotalByCategorie($dateDebutObj, $dateFinObj);
        $revenusByCategorie = $this->revenuRepository->getTotalByCategorie($dateDebutObj, $dateFinObj);
        $depensesByBien = $this->depenseRepository->getTotalByBien($dateDebutObj, $dateFinObj);
        $revenusByBien = $this->revenuRepository->getTotalByBien($dateDebutObj, $dateFinObj);
        $documentsByType = $this->documentRepository->countByType();

        // Alertes
        $contratsExpirants = $this->contratRepository->findExpirantDans(30);
        $documentsExpirants = $this->documentRepository->findExpirants(30);
        $depensesNonPayees = $this->depenseRepository->findNonPayees();
        $revenusNonEncaisses = $this->revenuRepository->findNonEncaisses();

        return new JsonResponse([
            'periode' => [
                'dateDebut' => $dateDebut,
                'dateFin' => $dateFin
            ],
            'general' => [
                'totalBiens' => $totalBiens,
                'biensDisponibles' => $biensDisponibles,
                'biensLouees' => $biensLouees,
                'totalProprietaires' => $totalProprietaires,
                'totalLocataires' => $totalLocataires,
                'totalContrats' => $totalContrats,
                'totalDocuments' => $totalDocuments
            ],
            'financier' => [
                'valeurTotalePatrimoine' => $valeurTotalePatrimoine,
                'totalDepenses' => $totalDepenses,
                'totalRevenus' => $totalRevenus,
                'totalLoyers' => $totalLoyers,
                'beneficeNet' => $beneficeNet,
                'tauxRendement' => $tauxRendement
            ],
            'repartitions' => [
                'biensByType' => $biensByType,
                'biensByCategory' => $biensByCategory,
                'contratsByStatut' => $contratsByStatut,
                'depensesByCategorie' => $depensesByCategorie,
                'revenusByCategorie' => $revenusByCategorie,
                'depensesByBien' => $depensesByBien,
                'revenusByBien' => $revenusByBien,
                'documentsByType' => $documentsByType
            ],
            'alertes' => [
                'contratsExpirants' => count($contratsExpirants),
                'documentsExpirants' => count($documentsExpirants),
                'depensesNonPayees' => count($depensesNonPayees),
                'revenusNonEncaisses' => count($revenusNonEncaisses)
            ]
        ]);
    }

    #[Route('/performance', methods: ['GET'])]
    public function performance(Request $request): JsonResponse
    {
        $periode = $request->query->get('periode', '12'); // en mois
        $dateFin = new \DateTime();
        $dateDebut = clone $dateFin;
        $dateDebut->sub(new \DateInterval('P' . $periode . 'M'));

        // Données mensuelles pour les graphiques
        $revenusMensuels = [];
        $depensesMensuelles = [];
        $beneficesMensuels = [];

        for ($i = 0; $i < $periode; $i++) {
            $dateMois = clone $dateDebut;
            $dateMois->add(new \DateInterval('P' . $i . 'M'));

            $debutMois = clone $dateMois;
            $debutMois->modify('first day of this month');
            $finMois = clone $dateMois;
            $finMois->modify('last day of this month');

            $mois = $dateMois->format('Y-m');
            $revenusMensuels[$mois] = $this->revenuRepository->getTotalRevenus($debutMois, $finMois);
            $depensesMensuelles[$mois] = $this->depenseRepository->getTotalDepenses($debutMois, $finMois);
            $beneficesMensuels[$mois] = bcsub($revenusMensuels[$mois], $depensesMensuelles[$mois], 2);
        }

        // Performance par bien
        $performanceBiens = [];
        $biens = $this->bienRepository->findAll();

        foreach ($biens as $bien) {
            $revenusBien = $this->revenuRepository->getTotalByBien($dateDebut, $dateFin);
            $depensesBien = $this->depenseRepository->getTotalByBien($dateDebut, $dateFin);

            $revenuTotal = '0';
            $depenseTotal = '0';

            foreach ($revenusBien as $revenu) {
                if ($revenu['id'] == $bien->getId()) {
                    $revenuTotal = $revenu['total'];
                    break;
                }
            }

            foreach ($depensesBien as $depense) {
                if ($depense['id'] == $bien->getId()) {
                    $depenseTotal = $depense['total'];
                    break;
                }
            }

            $beneficeNet = bcsub($revenuTotal, $depenseTotal, 2);
            $tauxRendement = '0';

            if ($bien->getValeurEstimee() && $bien->getValeurEstimee() !== '0') {
                $revenusAnnuels = bcmul($revenuTotal, '12', 2);
                $tauxRendement = bcdiv(bcmul($revenusAnnuels, '100', 2), $bien->getValeurEstimee(), 2);
            }

            $performanceBiens[] = [
                'id' => $bien->getId(),
                'titre' => $bien->getTitre(),
                'valeurEstimee' => $bien->getValeurEstimee(),
                'revenus' => $revenuTotal,
                'depenses' => $depenseTotal,
                'beneficeNet' => $beneficeNet,
                'tauxRendement' => $tauxRendement
            ];
        }

        return new JsonResponse([
            'periode' => [
                'dateDebut' => $dateDebut->format('Y-m-d'),
                'dateFin' => $dateFin->format('Y-m-d'),
                'mois' => $periode
            ],
            'evolutionMensuelle' => [
                'revenus' => $revenusMensuels,
                'depenses' => $depensesMensuelles,
                'benefices' => $beneficesMensuels
            ],
            'performanceBiens' => $performanceBiens
        ]);
    }

    #[Route('/rapports', methods: ['GET'])]
    public function rapports(): JsonResponse
    {
        return new JsonResponse([
            'disponibles' => [
                'patrimoine' => true,
                'performance' => true,
                'locatif' => true,
                'financier' => true,
                'documents' => true,
                'contrats' => true
            ]
        ]);
    }
}
