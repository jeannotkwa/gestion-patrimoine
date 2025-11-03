<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use App\Entity\Site;
use App\Entity\Bien;
use Doctrine\ORM\EntityManagerInterface;

#[Route('/sites')]
class SiteWebController extends AbstractController
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    #[Route('/', name: 'app_sites_index')]
    public function index(Request $request): Response
    {
        $repository = $this->entityManager->getRepository(Site::class);
        $sites = $repository->findAll();

        // Handle sorting
        $sort = $request->query->get('sort', 'nom');
        $search = $request->query->get('search', '');
        $typeSite = $request->query->get('type_site', '');
        $ville = $request->query->get('ville', '');

        // Apply filters
        if (!empty($search)) {
            $sites = array_filter($sites, function($site) use ($search) {
                return stripos($site->getNom(), $search) !== false ||
                       stripos($site->getDescription() ?? '', $search) !== false ||
                       stripos($site->getAdresse() ?? '', $search) !== false;
            });
        }

        if (!empty($typeSite)) {
            $sites = array_filter($sites, function($site) use ($typeSite) {
                return $site->getTypeSite() === $typeSite;
            });
        }

        if (!empty($ville)) {
            $sites = array_filter($sites, function($site) use ($ville) {
                return $site->getVille() === $ville;
            });
        }

        // Apply sorting
        usort($sites, function($a, $b) use ($sort) {
            switch ($sort) {
                case 'nombreBiens':
                    return $b->getNombreBiens() <=> $a->getNombreBiens();
                case 'surfaceTotale':
                    return ($b->getSurfaceTotale() ?? 0) <=> ($a->getSurfaceTotale() ?? 0);
                case 'createdAt':
                    return $b->getCreatedAt() <=> $a->getCreatedAt();
                case 'nom':
                default:
                    return strcasecmp($a->getNom(), $b->getNom());
            }
        });

        return $this->render('site/index.html.twig', [
            'sites' => $sites
        ]);
    }

    #[Route('/new', name: 'app_sites_new', methods: ['GET', 'POST'])]
    public function new(Request $request): Response
    {
        $site = new Site();

        if ($request->isMethod('POST')) {
            $site->setNom($request->request->get('nom', ''));
            $site->setCode($request->request->get('code'));
            $site->setDescription($request->request->get('description'));
            $site->setAdresse($request->request->get('adresse'));
            $site->setCodePostal($request->request->get('codePostal'));
            $site->setVille($request->request->get('ville'));
            $site->setPays($request->request->get('pays'));
            $site->setLatitude($request->request->get('latitude') ? (float) $request->request->get('latitude') : null);
            $site->setLongitude($request->request->get('longitude') ? (float) $request->request->get('longitude') : null);
            $site->setSurfaceTotale($request->request->get('surfaceTotale') ? (float) $request->request->get('surfaceTotale') : null);
            $site->setTypeSite($request->request->get('typeSite'));
            $site->setNombreBiens($request->request->get('nombreBiens') ? (int) $request->request->get('nombreBiens') : 0);
            $site->setCreatedAt(new \DateTime());
            $site->setUpdatedAt(new \DateTime());

            try {
                $this->entityManager->persist($site);
                $this->entityManager->flush();

                $this->addFlash('success', 'Le site a été créé avec succès.');
                return $this->redirectToRoute('app_sites_index');
            } catch (\Exception $e) {
                $this->addFlash('error', 'Une erreur est survenue lors de la création du site: ' . $e->getMessage());
            }
        }

        return $this->render('site/new.html.twig');
    }

    #[Route('/{id}/edit', name: 'app_sites_edit', methods: ['GET', 'POST'])]
    public function edit(int $id, Request $request): Response
    {
        $site = $this->entityManager->getRepository(Site::class)->find($id);

        if (!$site) {
            throw $this->createNotFoundException('Site non trouvé');
        }

        if ($request->isMethod('POST')) {
            $site->setNom($request->request->get('nom', ''));
            $site->setCode($request->request->get('code'));
            $site->setDescription($request->request->get('description'));
            $site->setAdresse($request->request->get('adresse'));
            $site->setCodePostal($request->request->get('codePostal'));
            $site->setVille($request->request->get('ville'));
            $site->setPays($request->request->get('pays'));
            $site->setLatitude($request->request->get('latitude') ? (float) $request->request->get('latitude') : null);
            $site->setLongitude($request->request->get('longitude') ? (float) $request->request->get('longitude') : null);
            $site->setSurfaceTotale($request->request->get('surfaceTotale') ? (float) $request->request->get('surfaceTotale') : null);
            $site->setTypeSite($request->request->get('typeSite'));
            $site->setNombreBiens($request->request->get('nombreBiens') ? (int) $request->request->get('nombreBiens') : 0);
            $site->setUpdatedAt(new \DateTime());

            try {
                $this->entityManager->flush();

                $this->addFlash('success', 'Le site a été mis à jour avec succès.');
                return $this->redirectToRoute('app_sites_index');
            } catch (\Exception $e) {
                $this->addFlash('error', 'Une erreur est survenue lors de la mise à jour du site: ' . $e->getMessage());
            }
        }

        return $this->render('site/edit.html.twig', [
            'site' => $site
        ]);
    }

    #[Route('/{id}', name: 'app_sites_show')]
    public function show(int $id): Response
    {
        $site = $this->entityManager->getRepository(Site::class)->find($id);

        if (!$site) {
            throw $this->createNotFoundException('Site non trouvé');
        }

        return $this->render('site/show.html.twig', [
            'site' => $site
        ]);
    }

    #[Route('/{id}/delete', name: 'app_sites_delete', methods: ['POST'])]
    public function delete(int $id, Request $request): Response
    {
        if ($request->request->get('_token') && $this->isCsrfTokenValid('delete' . $id, $request->request->get('_token'))) {
            $site = $this->entityManager->getRepository(Site::class)->find($id);

            if (!$site) {
                throw $this->createNotFoundException('Site non trouvé');
            }

            try {
                $this->entityManager->remove($site);
                $this->entityManager->flush();

                $this->addFlash('success', 'Le site a été supprimé avec succès.');
            } catch (\Exception $e) {
                $this->addFlash('error', 'Une erreur est survenue lors de la suppression du site: ' . $e->getMessage());
            }
        }

        return $this->redirectToRoute('app_sites_index');
    }

    #[Route('/{id}/manage-biens', name: 'app_sites_manage_biens', methods: ['GET', 'POST'])]
    public function manageBiens(int $id, Request $request): Response
    {
        $site = $this->entityManager->getRepository(Site::class)->find($id);

        if (!$site) {
            throw $this->createNotFoundException('Site non trouvé');
        }

        // Récupérer tous les biens disponibles (non affectés ou affectés à ce site)
        $allBiens = $this->entityManager->getRepository(Bien::class)->findAll();
        $availableBiens = [];
        $assignedBiens = [];

        foreach ($allBiens as $bien) {
            $bienSite = $bien->getSite();
            if ($bienSite === null) {
                $availableBiens[] = $bien;
            } elseif ($bienSite->getId() === $site->getId()) {
                $assignedBiens[] = $bien;
            }
        }

        if ($request->isMethod('POST')) {
            $action = $request->request->get('action', '');
            $bienIds = $request->request->get('biens', []);

            // Ensure bienIds is an array
            if (!is_array($bienIds)) {
                $bienIds = [];
            }

            if ($action === 'assign' && !empty($bienIds)) {
                foreach ($bienIds as $bienId) {
                    $bienId = (int) $bienId; // Ensure integer
                    $bien = $this->entityManager->getRepository(Bien::class)->find($bienId);
                    if ($bien && $bien->getSite() === null) {
                        $bien->setSite($site);
                    }
                }
                $this->addFlash('success', count($bienIds) . ' bien(s) affecté(s) au site.');
            } elseif ($action === 'unassign' && !empty($bienIds)) {
                foreach ($bienIds as $bienId) {
                    $bienId = (int) $bienId; // Ensure integer
                    $bien = $this->entityManager->getRepository(Bien::class)->find($bienId);
                    if ($bien && $bien->getSite() === $site) {
                        $bien->setSite(null);
                    }
                }
                $this->addFlash('success', count($bienIds) . ' bien(s) désaffecté(s) du site.');
            }

            try {
                $this->entityManager->flush();
                return $this->redirectToRoute('app_sites_manage_biens', ['id' => $id]);
            } catch (\Exception $e) {
                $this->addFlash('error', 'Une erreur est survenue: ' . $e->getMessage());
            }
        }

        return $this->render('site/manage_biens.html.twig', [
            'site' => $site,
            'availableBiens' => $availableBiens,
            'assignedBiens' => $assignedBiens
        ]);
    }

    #[Route('/{id}/duplicate', name: 'app_sites_duplicate', methods: ['POST'])]
    public function duplicate(int $id): Response
    {
        $originalSite = $this->entityManager->getRepository(Site::class)->find($id);

        if (!$originalSite) {
            throw $this->createNotFoundException('Site non trouvé');
        }

        $newSite = new Site();
        $newSite->setNom($originalSite->getNom() . ' (Copie)');
        $newSite->setDescription($originalSite->getDescription());
        $newSite->setAdresse($originalSite->getAdresse());
        $newSite->setCodePostal($originalSite->getCodePostal());
        $newSite->setVille($originalSite->getVille());
        $newSite->setPays($originalSite->getPays());
        $newSite->setLatitude($originalSite->getLatitude());
        $newSite->setLongitude($originalSite->getLongitude());
        $newSite->setSurfaceTotale($originalSite->getSurfaceTotale());
        $newSite->setTypeSite($originalSite->getTypeSite());
        $newSite->setCode($originalSite->getCode() ? $originalSite->getCode() . '_COPY' : null);
        $newSite->setCreatedAt(new \DateTime());
        $newSite->setUpdatedAt(new \DateTime());

        try {
            $this->entityManager->persist($newSite);
            $this->entityManager->flush();

            $this->addFlash('success', 'Le site a été dupliqué avec succès.');
        } catch (\Exception $e) {
            $this->addFlash('error', 'Une erreur est survenue lors de la duplication: ' . $e->getMessage());
        }

        return $this->redirectToRoute('app_sites_index');
    }

    #[Route('/export/csv', name: 'app_sites_export_csv')]
    public function exportCsv(): Response
    {
        $sites = $this->entityManager->getRepository(Site::class)->findAll();

        $response = new Response();
        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', 'attachment; filename="sites_export.csv"');

        $output = fopen('php://temp', 'w');

        // En-têtes CSV
        fputcsv($output, [
            'ID', 'Nom', 'Description', 'Adresse', 'Code Postal', 'Ville', 'Pays',
            'Latitude', 'Longitude', 'Surface Totale', 'Nombre de Biens', 'Type de Site',
            'Code', 'Date de Création', 'Date de Modification'
        ]);

        // Données
        foreach ($sites as $site) {
            fputcsv($output, [
                $site->getId(),
                $site->getNom(),
                $site->getDescription(),
                $site->getAdresse(),
                $site->getCodePostal(),
                $site->getVille(),
                $site->getPays(),
                $site->getLatitude(),
                $site->getLongitude(),
                $site->getSurfaceTotale(),
                $site->getNombreBiens(),
                $site->getTypeSite(),
                $site->getCode(),
                $site->getCreatedAt()->format('Y-m-d H:i:s'),
                $site->getUpdatedAt()->format('Y-m-d H:i:s')
            ]);
        }

        rewind($output);
        $response->setContent(stream_get_contents($output));
        fclose($output);

        return $response;
    }

    #[Route('/export/pdf', name: 'app_sites_export_pdf')]
    public function exportPdf(): Response
    {
        $sites = $this->entityManager->getRepository(Site::class)->findAll();

        // Pour une implémentation simple, on retourne du HTML qui peut être converti en PDF
        return $this->render('site/export_pdf.html.twig', [
            'sites' => $sites
        ]);
    }

    #[Route('/{id}/export', name: 'app_sites_export_single')]
    public function exportSingle(int $id): Response
    {
        $site = $this->entityManager->getRepository(Site::class)->find($id);

        if (!$site) {
            throw $this->createNotFoundException('Site non trouvé');
        }

        $response = new Response();
        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', 'attachment; filename="site_' . $site->getId() . '_export.csv"');

        $output = fopen('php://temp', 'w');

        // En-têtes CSV
        fputcsv($output, [
            'ID', 'Nom', 'Description', 'Adresse', 'Code Postal', 'Ville', 'Pays',
            'Latitude', 'Longitude', 'Surface Totale', 'Nombre de Biens', 'Type de Site',
            'Code', 'Date de Création', 'Date de Modification'
        ]);

        // Données du site
        fputcsv($output, [
            $site->getId(),
            $site->getNom(),
            $site->getDescription(),
            $site->getAdresse(),
            $site->getCodePostal(),
            $site->getVille(),
            $site->getPays(),
            $site->getLatitude(),
            $site->getLongitude(),
            $site->getSurfaceTotale(),
            $site->getNombreBiens(),
            $site->getTypeSite(),
            $site->getCode(),
            $site->getCreatedAt()->format('Y-m-d H:i:s'),
            $site->getUpdatedAt()->format('Y-m-d H:i:s')
        ]);

        rewind($output);
        $response->setContent(stream_get_contents($output));
        fclose($output);

        return $response;
    }
}
