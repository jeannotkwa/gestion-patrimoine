<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use App\Service\ExportService;

#[Route('/contrats')]
class ContratWebController extends AbstractController
{
    #[Route('/', name: 'app_contrats_index')]
    public function index(HttpClientInterface $httpClient): Response
    {
        try {
            $response = $httpClient->request('GET', $_ENV['APP_URL'] . '/api/contrats');
            $contrats = $response->toArray();
        } catch (\Exception $e) {
            $contrats = ['data' => []];
        }

        return $this->render('contrat/index.html.twig', [
            'contrats' => $contrats['data'] ?? []
        ]);
    }

    #[Route('/new', name: 'app_contrats_new')]
    public function new(): Response
    {
        return $this->render('contrat/new.html.twig');
    }

    #[Route('/{id}', name: 'app_contrats_show')]
    public function show(int $id, HttpClientInterface $httpClient): Response
    {
        try {
            $response = $httpClient->request('GET', $_ENV['APP_URL'] . '/api/contrats/' . $id);
            $contrat = $response->toArray();
        } catch (\Exception $e) {
            throw $this->createNotFoundException('Contrat non trouvé');
        }

        return $this->render('contrat/show.html.twig', [
            'contrat' => $contrat
        ]);
    }

    #[Route('/{id}/edit', name: 'app_contrats_edit')]
    public function edit(int $id, HttpClientInterface $httpClient): Response
    {
        try {
            $response = $httpClient->request('GET', $_ENV['APP_URL'] . '/api/contrats/' . $id);
            $contrat = $response->toArray();
        } catch (\Exception $e) {
            throw $this->createNotFoundException('Contrat non trouvé');
        }

        return $this->render('contrat/edit.html.twig', [
            'contrat' => $contrat
        ]);
    }

    #[Route('/export/csv', name: 'app_contrats_export_csv')]
    public function exportCSV(ExportService $exportService): Response
    {
        return $exportService->exportContratsCSV();
    }

    #[Route('/export/pdf', name: 'app_contrats_export_pdf')]
    public function exportPDF(): Response
    {
        // Pour l'instant, rediriger vers l'export CSV
        // TODO: Implémenter l'export PDF avec une bibliothèque comme DomPDF
        $this->addFlash('info', 'L\'export PDF sera bientôt disponible. Utilisez l\'export CSV pour le moment.');
        return $this->redirectToRoute('app_contrats_index');
    }
}
