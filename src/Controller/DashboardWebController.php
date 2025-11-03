<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Contracts\HttpClient\HttpClientInterface;

#[Route('/dashboard')]
class DashboardWebController extends AbstractController
{
    private HttpClientInterface $httpClient;

    public function __construct(HttpClientInterface $httpClient)
    {
        $this->httpClient = $httpClient;
    }

    #[Route('', name: 'app_dashboard')]
    public function index(Request $request): Response
    {
        try {
            // Récupérer les données de l'API dashboard
            $response = $this->httpClient->request('GET', $_ENV['APP_URL'] . '/api/dashboard');
            $stats = $response->toArray();
        } catch (\Exception $e) {
            // Données par défaut si l'API n'est pas disponible
            $stats = [
                'general' => [
                    'totalBiens' => 0,
                    'biensDisponibles' => 0,
                    'biensLouees' => 0,
                    'totalProprietaires' => 0,
                    'totalLocataires' => 0,
                    'totalContrats' => 0,
                    'totalDocuments' => 0
                ],
                'financier' => [
                    'valeurTotalePatrimoine' => '0',
                    'totalDepenses' => '0',
                    'totalRevenus' => '0',
                    'totalLoyers' => '0',
                    'beneficeNet' => '0',
                    'tauxRendement' => '0'
                ],
                'repartitions' => [
                    'biensByType' => [],
                    'biensByCategory' => [],
                    'contratsByStatut' => [],
                    'depensesByCategorie' => [],
                    'revenusByCategorie' => [],
                    'depensesByBien' => [],
                    'revenusByBien' => [],
                    'documentsByType' => []
                ],
                'alertes' => [
                    'contratsExpirants' => 0,
                    'documentsExpirants' => 0,
                    'depensesNonPayees' => 0,
                    'revenusNonEncaisses' => 0
                ]
            ];
        }

        try {
            // Récupérer les données de performance
            $performanceResponse = $this->httpClient->request('GET', $_ENV['APP_URL'] . '/api/dashboard/performance?periode=12');
            $performance = $performanceResponse->toArray();
        } catch (\Exception $e) {
            // Données de performance par défaut
            $performance = [
                'evolutionMensuelle' => [
                    'revenus' => [],
                    'depenses' => [],
                    'benefices' => []
                ]
            ];
        }

        return $this->render('dashboard/index.html.twig', [
            'stats' => $stats,
            'performance' => $performance
        ]);
    }
}
