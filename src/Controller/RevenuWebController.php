<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use App\Service\ExportService;

#[Route('/revenus')]
class RevenuWebController extends AbstractController
{
    #[Route('/', name: 'app_revenus_index')]
    public function index(HttpClientInterface $httpClient): Response
    {
        try {
            $response = $httpClient->request('GET', $_ENV['APP_URL'] . '/api/revenus');
            $revenus = $response->toArray();
        } catch (\Exception $e) {
            $revenus = ['data' => []];
        }

        return $this->render('revenu/index.html.twig', [
            'revenus' => $revenus['data'] ?? []
        ]);
    }

    #[Route('/new', name: 'app_revenus_new')]
    public function new(): Response
    {
        return $this->render('revenu/new.html.twig');
    }

    #[Route('/{id}', name: 'app_revenus_show')]
    public function show(int $id, HttpClientInterface $httpClient): Response
    {
        try {
            $response = $httpClient->request('GET', $_ENV['APP_URL'] . '/api/revenus/' . $id);
            $revenu = $response->toArray();
        } catch (\Exception $e) {
            throw $this->createNotFoundException('Revenu non trouvé');
        }

        return $this->render('revenu/show.html.twig', [
            'revenu' => $revenu
        ]);
    }

    #[Route('/{id}/edit', name: 'app_revenus_edit')]
    public function edit(int $id, HttpClientInterface $httpClient): Response
    {
        try {
            $response = $httpClient->request('GET', $_ENV['APP_URL'] . '/api/revenus/' . $id);
            $revenu = $response->toArray();
        } catch (\Exception $e) {
            throw $this->createNotFoundException('Revenu non trouvé');
        }

        return $this->render('revenu/edit.html.twig', [
            'revenu' => $revenu
        ]);
    }

    #[Route('/export/csv', name: 'app_revenus_export_csv')]
    public function exportCSV(ExportService $exportService): Response
    {
        return $exportService->exportRevenusCSV();
    }

    #[Route('/export/pdf', name: 'app_revenus_export_pdf')]
    public function exportPDF(): Response
    {
        // Pour l'instant, rediriger vers l'export CSV
        // TODO: Implémenter l'export PDF avec une bibliothèque comme DomPDF
        $this->addFlash('info', 'L\'export PDF sera bientôt disponible. Utilisez l\'export CSV pour le moment.');
        return $this->redirectToRoute('app_revenus_index');
    }
}
