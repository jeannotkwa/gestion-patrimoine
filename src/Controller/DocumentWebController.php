<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use App\Service\ExportService;

#[Route('/documents')]
class DocumentWebController extends AbstractController
{
    #[Route('/', name: 'app_documents_index')]
    public function index(HttpClientInterface $httpClient): Response
    {
        try {
            $response = $httpClient->request('GET', $_ENV['APP_URL'] . '/api/documents');
            $documents = $response->toArray();
        } catch (\Exception $e) {
            $documents = ['data' => []];
        }

        return $this->render('document/index.html.twig', [
            'documents' => $documents['data'] ?? []
        ]);
    }

    #[Route('/new', name: 'app_documents_new')]
    public function new(): Response
    {
        return $this->render('document/new.html.twig');
    }

    #[Route('/{id}', name: 'app_documents_show')]
    public function show(int $id, HttpClientInterface $httpClient): Response
    {
        try {
            $response = $httpClient->request('GET', $_ENV['APP_URL'] . '/api/documents/' . $id);
            $document = $response->toArray();
        } catch (\Exception $e) {
            throw $this->createNotFoundException('Document non trouvé');
        }

        return $this->render('document/show.html.twig', [
            'document' => $document
        ]);
    }

    #[Route('/export/csv', name: 'app_documents_export_csv')]
    public function exportCSV(ExportService $exportService): Response
    {
        return $exportService->exportDocumentsCSV();
    }

    #[Route('/export/pdf', name: 'app_documents_export_pdf')]
    public function exportPDF(): Response
    {
        // Pour l'instant, rediriger vers l'export CSV
        // TODO: Implémenter l'export PDF avec une bibliothèque comme DomPDF
        $this->addFlash('info', 'L\'export PDF sera bientôt disponible. Utilisez l\'export CSV pour le moment.');
        return $this->redirectToRoute('app_documents_index');
    }
}
