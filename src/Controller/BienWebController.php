<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use App\Entity\Bien;
use Doctrine\ORM\EntityManagerInterface;

#[Route('/biens')]
class BienWebController extends AbstractController
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }
    #[Route('/', name: 'app_biens_index')]
    public function index(): Response
    {
        try {
            $biens = $this->entityManager->getRepository(Bien::class)->findAll();
        } catch (\Exception $e) {
            $biens = [];
        }

        return $this->render('bien/index.html.twig', [
            'biens' => $biens
        ]);
    }

    #[Route('/new', name: 'app_biens_new', methods: ['GET', 'POST'])]
    public function new(Request $request): Response
    {
        if ($request->isMethod('POST')) {
            $bien = new Bien();

            // Récupérer et définir les données du formulaire
            $bien->setTitre($request->request->get('titre'));
            $bien->setReferenceCadastrale($request->request->get('reference_cadastrale'));
            $bien->setDescription($request->request->get('description'));
            $bien->setAdresse($request->request->get('adresse'));
            $bien->setCodePostal($request->request->get('code_postal'));
            $bien->setVille($request->request->get('ville'));
            $bien->setPays($request->request->get('pays', 'France'));
            $bien->setSurface($request->request->get('surface') ? (float) $request->request->get('surface') : null);
            $bien->setNombrePieces($request->request->get('nombre_pieces') ? (int) $request->request->get('nombre_pieces') : null);
            $bien->setNombreChambres($request->request->get('nombre_chambres') ? (int) $request->request->get('nombre_chambres') : null);
            $bien->setEtat($request->request->get('etat'));
            $bien->setValeurEstimee($request->request->get('valeur_estimee') ? (float) $request->request->get('valeur_estimee') : null);
            $bien->setValeurAchat($request->request->get('valeur_achat') ? (float) $request->request->get('valeur_achat') : null);
            $bien->setDateAchat($request->request->get('date_achat') ? new \DateTime($request->request->get('date_achat')) : null);
            $bien->setDisponible($request->request->get('disponible', false));
            $bien->setLoyerMensuel($request->request->get('loyer_mensuel') ? (float) $request->request->get('loyer_mensuel') : null);
            $bien->setChargesMensuelles($request->request->get('charges_mensuelles') ? (float) $request->request->get('charges_mensuelles') : null);
            $bien->setDepotGarantie($request->request->get('depot_garantie') ? (float) $request->request->get('depot_garantie') : null);

            // Définir la date de création
            $bien->setCreatedAt(new \DateTime());
            $bien->setUpdatedAt(new \DateTime());

            try {
                $this->entityManager->persist($bien);
                $this->entityManager->flush();

                $this->addFlash('success', 'Le bien a été créé avec succès.');
                return $this->redirectToRoute('app_biens_index');
            } catch (\Exception $e) {
                $this->addFlash('error', 'Une erreur est survenue lors de la création du bien: ' . $e->getMessage());
            }
        }

        return $this->render('bien/new.html.twig');
    }

    #[Route('/{id}', name: 'app_biens_show')]
    public function show(int $id): Response
    {
        $bien = $this->entityManager->getRepository(Bien::class)->find($id);

        if (!$bien) {
            throw $this->createNotFoundException('Bien non trouvé');
        }

        return $this->render('bien/show.html.twig', [
            'bien' => $bien
        ]);
    }

    #[Route('/{id}/edit', name: 'app_biens_edit', methods: ['GET', 'POST'])]
    public function edit(int $id, Request $request): Response
    {
        // Récupérer le bien depuis la base de données
        $bien = $this->entityManager->getRepository(Bien::class)->find($id);

        if (!$bien) {
            throw $this->createNotFoundException('Bien non trouvé');
        }

        if ($request->isMethod('POST')) {
            // Mettre à jour les données du bien
            $bien->setTitre($request->request->get('titre'));
            $bien->setReferenceCadastrale($request->request->get('reference_cadastrale'));
            $bien->setDescription($request->request->get('description'));
            $bien->setAdresse($request->request->get('adresse'));
            $bien->setCodePostal($request->request->get('code_postal'));
            $bien->setVille($request->request->get('ville'));
            $bien->setPays($request->request->get('pays', 'France'));
            $bien->setSurface($request->request->get('surface') ? (float) $request->request->get('surface') : null);
            $bien->setNombrePieces($request->request->get('nombre_pieces') ? (int) $request->request->get('nombre_pieces') : null);
            $bien->setNombreChambres($request->request->get('nombre_chambres') ? (int) $request->request->get('nombre_chambres') : null);
            $bien->setEtat($request->request->get('etat'));
            $bien->setValeurEstimee($request->request->get('valeur_estimee') ? (float) $request->request->get('valeur_estimee') : null);
            $bien->setValeurAchat($request->request->get('valeur_achat') ? (float) $request->request->get('valeur_achat') : null);
            $bien->setDateAchat($request->request->get('date_achat') ? new \DateTime($request->request->get('date_achat')) : null);
            $bien->setDisponible($request->request->get('disponible', false));
            $bien->setLoyerMensuel($request->request->get('loyer_mensuel') ? (float) $request->request->get('loyer_mensuel') : null);
            $bien->setChargesMensuelles($request->request->get('charges_mensuelles') ? (float) $request->request->get('charges_mensuelles') : null);
            $bien->setDepotGarantie($request->request->get('depot_garantie') ? (float) $request->request->get('depot_garantie') : null);

            // Mettre à jour la date de modification
            $bien->setUpdatedAt(new \DateTime());

            try {
                $this->entityManager->flush();

                $this->addFlash('success', 'Le bien a été mis à jour avec succès.');
                return $this->redirectToRoute('app_biens_show', ['id' => $bien->getId()]);
            } catch (\Exception $e) {
                $this->addFlash('error', 'Une erreur est survenue lors de la mise à jour du bien: ' . $e->getMessage());
            }
        }

        return $this->render('bien/edit.html.twig', [
            'bien' => $bien
        ]);
    }

    #[Route('/{id}/delete', name: 'app_biens_delete', methods: ['POST'])]
    public function delete(int $id, Request $request): Response
    {
        if ($request->request->get('_token') && $this->isCsrfTokenValid('delete' . $id, $request->request->get('_token'))) {
            $bien = $this->entityManager->getRepository(Bien::class)->find($id);

            if (!$bien) {
                throw $this->createNotFoundException('Bien non trouvé');
            }

            try {
                $this->entityManager->remove($bien);
                $this->entityManager->flush();

                $this->addFlash('success', 'Le bien a été supprimé avec succès.');
            } catch (\Exception $e) {
                $this->addFlash('error', 'Une erreur est survenue lors de la suppression du bien: ' . $e->getMessage());
            }
        }

        return $this->redirectToRoute('app_biens_index');
    }

    #[Route('/export/csv', name: 'app_biens_export_csv')]
    public function exportCsv(HttpClientInterface $httpClient): Response
    {
        try {
            $response = $httpClient->request('GET', $_ENV['APP_URL'] . '/api/biens/export/csv');
            $csvData = $response->getContent();

            return new Response($csvData, 200, [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="biens_' . date('Y-m-d') . '.csv"'
            ]);
        } catch (\Exception $e) {
            $this->addFlash('error', 'Erreur lors de l\'export CSV');
            return $this->redirectToRoute('app_biens_index');
        }
    }

    #[Route('/export/pdf', name: 'app_biens_export_pdf')]
    public function exportPdf(HttpClientInterface $httpClient): Response
    {
        try {
            $response = $httpClient->request('GET', $_ENV['APP_URL'] . '/api/biens/export/pdf');
            $pdfData = $response->getContent();

            return new Response($pdfData, 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="biens_' . date('Y-m-d') . '.pdf"'
            ]);
        } catch (\Exception $e) {
            $this->addFlash('error', 'Erreur lors de l\'export PDF');
            return $this->redirectToRoute('app_biens_index');
        }
    }
}
