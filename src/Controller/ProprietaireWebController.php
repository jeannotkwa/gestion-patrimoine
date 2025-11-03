<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use App\Entity\Proprietaire;
use Doctrine\ORM\EntityManagerInterface;

#[Route('/proprietaires')]
class ProprietaireWebController extends AbstractController
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }
    #[Route('/', name: 'app_proprietaires_index')]
    public function index(HttpClientInterface $httpClient): Response
    {
        try {
            $response = $httpClient->request('GET', $_ENV['APP_URL'] . '/api/proprietaires');
            $proprietaires = $response->toArray();
        } catch (\Exception $e) {
            $proprietaires = ['data' => []];
        }

        return $this->render('proprietaire/index.html.twig', [
            'proprietaires' => $proprietaires['data'] ?? []
        ]);
    }

    #[Route('/new', name: 'app_proprietaires_new', methods: ['GET', 'POST'])]
    public function new(Request $request): Response
    {
        if ($request->isMethod('POST')) {
            $proprietaire = new Proprietaire();

            // Récupérer et définir les données du formulaire
            $proprietaire->setNom($request->request->get('nom'));
            $proprietaire->setPrenom($request->request->get('prenom'));
            $proprietaire->setEmail($request->request->get('email'));
            $proprietaire->setTelephone($request->request->get('telephone'));
            $proprietaire->setAdresse($request->request->get('adresse'));
            $proprietaire->setCodePostal($request->request->get('code_postal'));
            $proprietaire->setVille($request->request->get('ville'));
            $proprietaire->setPays($request->request->get('pays', 'France'));
            $proprietaire->setNumeroIdentite($request->request->get('numero_identite'));
            $proprietaire->setDateNaissance($request->request->get('date_naissance') ? new \DateTime($request->request->get('date_naissance')) : null);
            $proprietaire->setLieuNaissance($request->request->get('lieu_naissance'));
            $proprietaire->setNationalite($request->request->get('nationalite'));
            $proprietaire->setProfession($request->request->get('profession'));
            $proprietaire->setNumeroFiscal($request->request->get('numero_fiscal'));
            $proprietaire->setRemarques($request->request->get('remarques'));

            // Définir la date de création
            $proprietaire->setCreatedAt(new \DateTime());
            $proprietaire->setUpdatedAt(new \DateTime());

            try {
                $this->entityManager->persist($proprietaire);
                $this->entityManager->flush();

                $this->addFlash('success', 'Le propriétaire a été créé avec succès.');
                return $this->redirectToRoute('app_proprietaires_index');
            } catch (\Exception $e) {
                $this->addFlash('error', 'Une erreur est survenue lors de la création du propriétaire: ' . $e->getMessage());
            }
        }

        return $this->render('proprietaire/new.html.twig');
    }

    #[Route('/{id}', name: 'app_proprietaires_show')]
    public function show(int $id, HttpClientInterface $httpClient): Response
    {
        try {
            $response = $httpClient->request('GET', $_ENV['APP_URL'] . '/api/proprietaires/' . $id);
            $proprietaire = $response->toArray();
        } catch (\Exception $e) {
            throw $this->createNotFoundException('Propriétaire non trouvé');
        }

        return $this->render('proprietaire/show.html.twig', [
            'proprietaire' => $proprietaire
        ]);
    }

    #[Route('/{id}/edit', name: 'app_proprietaires_edit', methods: ['GET', 'POST'])]
    public function edit(int $id, Request $request): Response
    {
        // Récupérer le propriétaire depuis la base de données
        $proprietaire = $this->entityManager->getRepository(Proprietaire::class)->find($id);

        if (!$proprietaire) {
            throw $this->createNotFoundException('Propriétaire non trouvé');
        }

        if ($request->isMethod('POST')) {
            // Mettre à jour les données du propriétaire
            $proprietaire->setNom($request->request->get('nom'));
            $proprietaire->setPrenom($request->request->get('prenom'));
            $proprietaire->setEmail($request->request->get('email'));
            $proprietaire->setTelephone($request->request->get('telephone'));
            $proprietaire->setAdresse($request->request->get('adresse'));
            $proprietaire->setCodePostal($request->request->get('code_postal'));
            $proprietaire->setVille($request->request->get('ville'));
            $proprietaire->setPays($request->request->get('pays', 'France'));
            $proprietaire->setNumeroIdentite($request->request->get('numero_identite'));
            $proprietaire->setDateNaissance($request->request->get('date_naissance') ? new \DateTime($request->request->get('date_naissance')) : null);
            $proprietaire->setLieuNaissance($request->request->get('lieu_naissance'));
            $proprietaire->setNationalite($request->request->get('nationalite'));
            $proprietaire->setProfession($request->request->get('profession'));
            $proprietaire->setNumeroFiscal($request->request->get('numero_fiscal'));
            $proprietaire->setRemarques($request->request->get('remarques'));

            // Mettre à jour la date de modification
            $proprietaire->setUpdatedAt(new \DateTime());

            try {
                $this->entityManager->flush();

                $this->addFlash('success', 'Le propriétaire a été mis à jour avec succès.');
                return $this->redirectToRoute('app_proprietaires_show', ['id' => $proprietaire->getId()]);
            } catch (\Exception $e) {
                $this->addFlash('error', 'Une erreur est survenue lors de la mise à jour du propriétaire: ' . $e->getMessage());
            }
        }

        return $this->render('proprietaire/edit.html.twig', [
            'proprietaire' => $proprietaire
        ]);
    }

    #[Route('/export/csv', name: 'app_proprietaires_export_csv')]
    public function exportCsv(HttpClientInterface $httpClient): Response
    {
        try {
            $response = $httpClient->request('GET', $_ENV['APP_URL'] . '/api/proprietaires/export/csv');
            $csvData = $response->getContent();

            return new Response($csvData, 200, [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="proprietaires_' . date('Y-m-d') . '.csv"'
            ]);
        } catch (\Exception $e) {
            $this->addFlash('error', 'Erreur lors de l\'export CSV');
            return $this->redirectToRoute('app_proprietaires_index');
        }
    }

    #[Route('/export/pdf', name: 'app_proprietaires_export_pdf')]
    public function exportPdf(HttpClientInterface $httpClient): Response
    {
        try {
            $response = $httpClient->request('GET', $_ENV['APP_URL'] . '/api/proprietaires/export/pdf');
            $pdfData = $response->getContent();

            return new Response($pdfData, 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="proprietaires_' . date('Y-m-d') . '.pdf"'
            ]);
        } catch (\Exception $e) {
            $this->addFlash('error', 'Erreur lors de l\'export PDF');
            return $this->redirectToRoute('app_proprietaires_index');
        }
    }
}
