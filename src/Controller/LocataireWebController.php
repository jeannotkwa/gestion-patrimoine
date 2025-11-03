<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use App\Service\ExportService;

#[Route('/locataires')]
class LocataireWebController extends AbstractController
{
    #[Route('/', name: 'app_locataires_index')]
    public function index(HttpClientInterface $httpClient): Response
    {
        try {
            $response = $httpClient->request('GET', $_ENV['APP_URL'] . '/api/locataires');
            $locataires = $response->toArray();
        } catch (\Exception $e) {
            $locataires = ['data' => []];
        }

        return $this->render('locataire/index.html.twig', [
            'locataires' => $locataires['data'] ?? []
        ]);
    }

    #[Route('/new', name: 'app_locataires_new')]
    public function new(): Response
    {
        return $this->render('locataire/new.html.twig');
    }

    #[Route('/{id}', name: 'app_locataires_show')]
    public function show(int $id, HttpClientInterface $httpClient): Response
    {
        try {
            $response = $httpClient->request('GET', $_ENV['APP_URL'] . '/api/locataires/' . $id);
            $locataire = $response->toArray();
        } catch (\Exception $e) {
            throw $this->createNotFoundException('Locataire non trouvé');
        }

        return $this->render('locataire/show.html.twig', [
            'locataire' => $locataire
        ]);
    }

    #[Route('/{id}/edit', name: 'app_locataires_edit')]
    public function edit(int $id, HttpClientInterface $httpClient): Response
    {
        try {
            $response = $httpClient->request('GET', $_ENV['APP_URL'] . '/api/locataires/' . $id);
            $locataire = $response->toArray();
        } catch (\Exception $e) {
            throw $this->createNotFoundException('Locataire non trouvé');
        }

        return $this->render('locataire/edit.html.twig', [
            'locataire' => $locataire
        ]);
    }

    #[Route('/export/csv', name: 'app_locataires_export_csv')]
    public function exportCSV(ExportService $exportService): Response
    {
        return $exportService->exportLocatairesCSV();
    }

    #[Route('/export/pdf', name: 'app_locataires_export_pdf')]
    public function exportPDF(): Response
    {
        // Pour l'instant, rediriger vers l'export CSV
        // TODO: Implémenter l'export PDF avec une bibliothèque comme DomPDF
        $this->addFlash('info', 'L\'export PDF sera bientôt disponible. Utilisez l\'export CSV pour le moment.');
        return $this->redirectToRoute('app_locataires_index');
    }
}
