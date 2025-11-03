<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use App\Service\ExportService;

#[Route('/depenses')]
class DepenseWebController extends AbstractController
{
    #[Route('/', name: 'app_depenses_index')]
    public function index(HttpClientInterface $httpClient): Response
    {
        try {
            $response = $httpClient->request('GET', $_ENV['APP_URL'] . '/api/depenses');
            $depenses = $response->toArray();
        } catch (\Exception $e) {
            $depenses = ['data' => []];
        }

        return $this->render('depense/index.html.twig', [
            'depenses' => $depenses['data'] ?? []
        ]);
    }

    #[Route('/new', name: 'app_depenses_new')]
    public function new(): Response
    {
        return $this->render('depense/new.html.twig');
    }

    #[Route('/{id}', name: 'app_depenses_show')]
    public function show(int $id, HttpClientInterface $httpClient): Response
    {
        try {
            $response = $httpClient->request('GET', $_ENV['APP_URL'] . '/api/depenses/' . $id);
            $depense = $response->toArray();
        } catch (\Exception $e) {
            throw $this->createNotFoundException('Dépense non trouvée');
        }

        return $this->render('depense/show.html.twig', [
            'depense' => $depense
        ]);
    }

    #[Route('/export/csv', name: 'app_depenses_export_csv')]
    public function exportCSV(ExportService $exportService): Response
    {
        return $exportService->exportDepensesCSV();
    }

    #[Route('/export/pdf', name: 'app_depenses_export_pdf')]
    public function exportPDF(): Response
    {
        // Pour l'instant, rediriger vers l'export CSV
        // TODO: Implémenter l'export PDF avec une bibliothèque comme DomPDF
        $this->addFlash('info', 'L\'export PDF sera bientôt disponible. Utilisez l\'export CSV pour le moment.');
        return $this->redirectToRoute('app_depenses_index');
    }
}
