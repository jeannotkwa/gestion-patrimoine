<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Entity\Occupation;
use App\Entity\Bien;
use App\Entity\Site;
use Doctrine\ORM\EntityManagerInterface;

#[Route('/sites/{siteId}/biens/{bienId}/occupations')]
class OccupationController extends AbstractController
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    #[Route('/', name: 'app_occupations_index', methods: ['GET'])]
    public function index(int $siteId, int $bienId, Request $request): Response
    {
        $site = $this->entityManager->getRepository(Site::class)->find($siteId);
        $bien = $this->entityManager->getRepository(Bien::class)->find($bienId);

        if (!$site || !$bien) {
            throw $this->createNotFoundException('Site ou bien non trouvé');
        }

        $occupations = $this->entityManager->getRepository(Occupation::class)->findByBien($bienId);

        // Appliquer les filtres
        $statut = $request->query->get('statut', '');
        $search = $request->query->get('search', '');
        $periode = $request->query->get('periode', '');

        if ($statut) {
            $occupations = array_filter($occupations, function($occupation) use ($statut) {
                return $occupation->getStatutOccupant() === $statut;
            });
        }

        if ($search) {
            $search = is_array($search) ? '' : $search;
            $occupations = array_filter($occupations, function($occupation) use ($search) {
                return stripos($occupation->getIdentiteOccupant() ?? '', $search) !== false ||
                       stripos($occupation->getUsage() ?? '', $search) !== false;
            });
        }

        if ($periode) {
            $periode = is_array($periode) ? '' : $periode;
            $now = new \DateTime();
            $occupations = array_filter($occupations, function($occupation) use ($periode, $now) {
                switch ($periode) {
                    case 'actuelles':
                        return $occupation->isActif();
                    case 'futures':
                        return $occupation->getDateDebutOccupation() && $occupation->getDateDebutOccupation() > $now;
                    case 'expirees':
                        return $occupation->getDateFinOccupation() && $occupation->getDateFinOccupation() < $now;
                    default:
                        return true;
                }
            });
        }

        return $this->render('site/manage_occupations.html.twig', [
            'site' => $site,
            'bien' => $bien,
            'occupations' => $occupations
        ]);
    }

    #[Route('/new', name: 'app_occupations_new', methods: ['GET', 'POST'])]
    public function new(int $siteId, int $bienId, Request $request): Response
    {
        $site = $this->entityManager->getRepository(Site::class)->find($siteId);
        $bien = $this->entityManager->getRepository(Bien::class)->find($bienId);

        if (!$site || !$bien) {
            throw $this->createNotFoundException('Site ou bien non trouvé');
        }

        $occupation = new Occupation();
        $occupation->setBien($bien);

        if ($request->isMethod('POST')) {
            $identite = $request->request->get('identite_occupant', '');
            $statut = $request->request->get('statut_occupant', '');
            $usage = $request->request->get('usage', '');
            $referencePv = $request->request->get('reference_pv_etat_lieux', '');
            $observations = $request->request->get('observations', '');

            // Validation des types
            if (is_array($identite)) $identite = '';
            if (is_array($statut)) $statut = '';
            if (is_array($usage)) $usage = '';
            if (is_array($referencePv)) $referencePv = '';
            if (is_array($observations)) $observations = '';

            $occupation->setIdentiteOccupant($identite);
            $occupation->setStatutOccupant($statut);
            $occupation->setUsage($usage);
            $occupation->setReferencePvEtatLieux($referencePv);
            $occupation->setObservations($observations);

            // Dates
            if ($request->request->get('date_debut_occupation')) {
                $occupation->setDateDebutOccupation(new \DateTime($request->request->get('date_debut_occupation')));
            }
            if ($request->request->get('date_fin_occupation')) {
                $occupation->setDateFinOccupation(new \DateTime($request->request->get('date_fin_occupation')));
            }

            // Champs spécifiques aux agents
            if ($statut === 'agent') {
                $dateNaissance = $request->request->get('date_naissance_agent');
                $referenceAutorisation = $request->request->get('reference_autorisation_occupation');

                if (is_array($dateNaissance)) $dateNaissance = '';
                if (is_array($referenceAutorisation)) $referenceAutorisation = '';

                if ($dateNaissance) {
                    $occupation->setDateNaissanceAgent(new \DateTime($dateNaissance));
                }
                $occupation->setReferenceAutorisationOccupation($referenceAutorisation);
            }

            // Champs spécifiques aux locataires
            if ($statut === 'locataire') {
                $loyer = $request->request->get('montant_loyer');
                $referenceContrat = $request->request->get('reference_contrat');
                $duree = $request->request->get('duree_contrat_mois');

                if (is_array($loyer)) $loyer = '';
                if (is_array($referenceContrat)) $referenceContrat = '';
                if (is_array($duree)) $duree = '';

                if ($loyer) {
                    $occupation->setMontantLoyer($loyer);
                }
                $occupation->setReferenceContrat($referenceContrat);
                if ($duree) {
                    $occupation->setDureeContratMois((int) $duree);
                }
            }

            try {
                $this->entityManager->persist($occupation);
                $this->entityManager->flush();

                $this->addFlash('success', 'L\'occupation a été créée avec succès.');
                return $this->redirectToRoute('app_occupations_index', ['siteId' => $siteId, 'bienId' => $bienId]);
            } catch (\Exception $e) {
                $this->addFlash('error', 'Une erreur est survenue lors de la création de l\'occupation: ' . $e->getMessage());
            }
        }

        return $this->render('site/occupation_form.html.twig', [
            'site' => $site,
            'bien' => $bien,
            'occupation' => $occupation,
            'action' => 'new'
        ]);
    }

    #[Route('/{id}/edit', name: 'app_occupations_edit', methods: ['GET', 'POST'])]
    public function edit(int $siteId, int $bienId, int $id, Request $request): Response
    {
        $site = $this->entityManager->getRepository(Site::class)->find($siteId);
        $bien = $this->entityManager->getRepository(Bien::class)->find($bienId);
        $occupation = $this->entityManager->getRepository(Occupation::class)->find($id);

        if (!$site || !$bien || !$occupation) {
            throw $this->createNotFoundException('Site, bien ou occupation non trouvé');
        }

        if ($request->isMethod('POST')) {
            $occupation->setIdentiteOccupant($request->request->get('identite_occupant'));
            $occupation->setStatutOccupant($request->request->get('statut_occupant'));
            $occupation->setUsage($request->request->get('usage'));
            $occupation->setReferencePvEtatLieux($request->request->get('reference_pv_etat_lieux'));
            $occupation->setObservations($request->request->get('observations'));

            // Dates
            if ($request->request->get('date_debut_occupation')) {
                $occupation->setDateDebutOccupation(new \DateTime($request->request->get('date_debut_occupation')));
            }
            if ($request->request->get('date_fin_occupation')) {
                $occupation->setDateFinOccupation(new \DateTime($request->request->get('date_fin_occupation')));
            } else {
                $occupation->setDateFinOccupation(null);
            }

            // Champs spécifiques aux agents
            if ($request->request->get('statut_occupant') === 'agent') {
                if ($request->request->get('date_naissance_agent')) {
                    $occupation->setDateNaissanceAgent(new \DateTime($request->request->get('date_naissance_agent')));
                }
                $occupation->setReferenceAutorisationOccupation($request->request->get('reference_autorisation_occupation'));
            } else {
                // Réinitialiser les champs d'agent si le statut change
                $occupation->setDateNaissanceAgent(null);
                $occupation->setReferenceAutorisationOccupation(null);
                $occupation->setAnneeLiberation(null);
            }

            // Champs spécifiques aux locataires
            if ($request->request->get('statut_occupant') === 'locataire') {
                $loyer = $request->request->get('montant_loyer');
                if ($loyer) {
                    $occupation->setMontantLoyer($loyer);
                }
                $occupation->setReferenceContrat($request->request->get('reference_contrat'));
                $duree = $request->request->get('duree_contrat_mois');
                if ($duree) {
                    $occupation->setDureeContratMois((int) $duree);
                }
            } else {
                // Réinitialiser les champs de locataire si le statut change
                $occupation->setMontantLoyer(null);
                $occupation->setReferenceContrat(null);
                $occupation->setDureeContratMois(null);
            }

            try {
                $this->entityManager->flush();
                $this->addFlash('success', 'L\'occupation a été modifiée avec succès.');
                return $this->redirectToRoute('app_occupations_index', ['siteId' => $siteId, 'bienId' => $bienId]);
            } catch (\Exception $e) {
                $this->addFlash('error', 'Une erreur est survenue lors de la modification de l\'occupation: ' . $e->getMessage());
            }
        }

        return $this->render('site/occupation_form.html.twig', [
            'site' => $site,
            'bien' => $bien,
            'occupation' => $occupation,
            'action' => 'edit'
        ]);
    }

    #[Route('/{id}/delete', name: 'app_occupations_delete', methods: ['POST'])]
    public function delete(int $siteId, int $bienId, int $id, Request $request): Response
    {
        $site = $this->entityManager->getRepository(Site::class)->find($siteId);
        $bien = $this->entityManager->getRepository(Bien::class)->find($bienId);
        $occupation = $this->entityManager->getRepository(Occupation::class)->find($id);

        if (!$site || !$bien || !$occupation) {
            throw $this->createNotFoundException('Site, bien ou occupation non trouvé');
        }

        if ($request->request->get('_token') && $this->isCsrfTokenValid('delete' . $id, $request->request->get('_token'))) {
            try {
                $this->entityManager->remove($occupation);
                $this->entityManager->flush();

                $this->addFlash('success', 'L\'occupation a été supprimée avec succès.');
            } catch (\Exception $e) {
                $this->addFlash('error', 'Une erreur est survenue lors de la suppression de l\'occupation: ' . $e->getMessage());
            }
        }

        return $this->redirectToRoute('app_occupations_index', ['siteId' => $siteId, 'bienId' => $bienId]);
    }

    #[Route('/{id}/view', name: 'app_occupations_view', methods: ['GET'])]
    public function view(int $siteId, int $bienId, int $id): Response
    {
        $site = $this->entityManager->getRepository(Site::class)->find($siteId);
        $bien = $this->entityManager->getRepository(Bien::class)->find($bienId);
        $occupation = $this->entityManager->getRepository(Occupation::class)->find($id);

        if (!$site || !$bien || !$occupation) {
            throw $this->createNotFoundException('Site, bien ou occupation non trouvé');
        }

        return $this->render('site/occupation_view.html.twig', [
            'site' => $site,
            'bien' => $bien,
            'occupation' => $occupation
        ]);
    }

    #[Route('/stats', name: 'app_occupations_stats', methods: ['GET'])]
    public function stats(int $siteId, int $bienId): Response
    {
        $site = $this->entityManager->getRepository(Site::class)->find($siteId);
        $bien = $this->entityManager->getRepository(Bien::class)->find($bienId);

        if (!$site || !$bien) {
            throw $this->createNotFoundException('Site ou bien non trouvé');
        }

        $occupations = $this->entityManager->getRepository(Occupation::class)->findByBien($bienId);
        $stats = $this->entityManager->getRepository(Occupation::class)->getStatistiques();

        return $this->render('site/occupation_stats.html.twig', [
            'site' => $site,
            'bien' => $bien,
            'occupations' => $occupations,
            'stats' => $stats
        ]);
    }
}
