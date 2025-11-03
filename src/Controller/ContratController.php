<?php

namespace App\Controller;

use App\Entity\Contrat;
use App\Repository\ContratRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/api/contrats')]
class ContratController extends AbstractController
{
    private ContratRepository $contratRepository;
    private EntityManagerInterface $entityManager;
    private SerializerInterface $serializer;
    private ValidatorInterface $validator;

    public function __construct(
        ContratRepository $contratRepository,
        EntityManagerInterface $entityManager,
        SerializerInterface $serializer,
        ValidatorInterface $validator
    ) {
        $this->contratRepository = $contratRepository;
        $this->entityManager = $entityManager;
        $this->serializer = $serializer;
        $this->validator = $validator;
    }

    #[Route('', methods: ['GET'])]
    public function index(Request $request): JsonResponse
    {
        $page = $request->query->getInt('page', 1);
        $limit = $request->query->getInt('limit', 20);
        $search = $request->query->get('search');
        $statut = $request->query->get('statut');
        $type = $request->query->get('type');
        $bien = $request->query->get('bien');
        $locataire = $request->query->get('locataire');

        $queryBuilder = $this->contratRepository->createQueryBuilder('c')
            ->leftJoin('c.bien', 'b')
            ->leftJoin('c.locataire', 'l')
            ->leftJoin('l.personne', 'lp')
            ->leftJoin('c.proprietaire', 'p')
            ->leftJoin('p.personne', 'pp')
            ->addSelect('b', 'l', 'lp', 'p', 'pp');

        if ($search) {
            $queryBuilder->andWhere('c.reference LIKE :search OR b.titre LIKE :search OR lp.nom LIKE :search OR lp.prenom LIKE :search')
                ->setParameter('search', '%' . $search . '%');
        }

        if ($statut) {
            $queryBuilder->andWhere('c.statut = :statut')
                ->setParameter('statut', $statut);
        }

        if ($type) {
            $queryBuilder->andWhere('c.typeContrat = :type')
                ->setParameter('type', $type);
        }

        if ($bien) {
            $queryBuilder->andWhere('b.id = :bien')
                ->setParameter('bien', $bien);
        }

        if ($locataire) {
            $queryBuilder->andWhere('l.id = :locataire')
                ->setParameter('locataire', $locataire);
        }

        $queryBuilder->orderBy('c.dateDebut', 'DESC');

        $total = count($queryBuilder->getQuery()->getResult());
        $contrats = $queryBuilder
            ->setFirstResult(($page - 1) * $limit)
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();

        $data = $this->serializer->normalize($contrats, null, [
            AbstractNormalizer::GROUPS => ['contrat:read'],
            AbstractNormalizer::CIRCULAR_REFERENCE_HANDLER => function ($object) {
                return $object->getId();
            }
        ]);

        return new JsonResponse([
            'data' => $data,
            'total' => $total,
            'page' => $page,
            'limit' => $limit,
            'pages' => ceil($total / $limit)
        ]);
    }

    #[Route('', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (!$data) {
            return new JsonResponse(['error' => 'Invalid JSON'], Response::HTTP_BAD_REQUEST);
        }

        $contrat = $this->serializer->deserialize($request->getContent(), Contrat::class, 'json', [
            AbstractNormalizer::GROUPS => ['contrat:write']
        ]);

        $errors = $this->validator->validate($contrat);
        if (count($errors) > 0) {
            return new JsonResponse(['errors' => (string) $errors], Response::HTTP_BAD_REQUEST);
        }

        $this->entityManager->persist($contrat);
        $this->entityManager->flush();

        $data = $this->serializer->normalize($contrat, null, [
            AbstractNormalizer::GROUPS => ['contrat:read']
        ]);

        return new JsonResponse($data, Response::HTTP_CREATED);
    }

    #[Route('/{id}', methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        $contrat = $this->contratRepository->find($id);

        if (!$contrat) {
            return new JsonResponse(['error' => 'Contrat not found'], Response::HTTP_NOT_FOUND);
        }

        $data = $this->serializer->normalize($contrat, null, [
            AbstractNormalizer::GROUPS => ['contrat:read'],
            AbstractNormalizer::CIRCULAR_REFERENCE_HANDLER => function ($object) {
                return $object->getId();
            }
        ]);

        return new JsonResponse($data);
    }

    #[Route('/{id}', methods: ['PUT'])]
    public function update(int $id, Request $request): JsonResponse
    {
        $contrat = $this->contratRepository->find($id);

        if (!$contrat) {
            return new JsonResponse(['error' => 'Contrat not found'], Response::HTTP_NOT_FOUND);
        }

        $data = json_decode($request->getContent(), true);

        if (!$data) {
            return new JsonResponse(['error' => 'Invalid JSON'], Response::HTTP_BAD_REQUEST);
        }

        $this->serializer->deserialize($request->getContent(), Contrat::class, 'json', [
            AbstractNormalizer::GROUPS => ['contrat:write'],
            AbstractNormalizer::OBJECT_TO_POPULATE => $contrat
        ]);

        $errors = $this->validator->validate($contrat);
        if (count($errors) > 0) {
            return new JsonResponse(['errors' => (string) $errors], Response::HTTP_BAD_REQUEST);
        }

        $this->entityManager->flush();

        $data = $this->serializer->normalize($contrat, null, [
            AbstractNormalizer::GROUPS => ['contrat:read']
        ]);

        return new JsonResponse($data);
    }

    #[Route('/{id}', methods: ['DELETE'])]
    public function delete(int $id): JsonResponse
    {
        $contrat = $this->contratRepository->find($id);

        if (!$contrat) {
            return new JsonResponse(['error' => 'Contrat not found'], Response::HTTP_NOT_FOUND);
        }

        $this->entityManager->remove($contrat);
        $this->entityManager->flush();

        return new JsonResponse(null, Response::HTTP_NO_CONTENT);
    }

    #[Route('/actifs', methods: ['GET'])]
    public function actifs(): JsonResponse
    {
        $contrats = $this->contratRepository->findActifs();

        $data = $this->serializer->normalize($contrats, null, [
            AbstractNormalizer::GROUPS => ['contrat:read'],
            AbstractNormalizer::CIRCULAR_REFERENCE_HANDLER => function ($object) {
                return $object->getId();
            }
        ]);

        return new JsonResponse($data);
    }

    #[Route('/expirant', methods: ['GET'])]
    public function expirant(Request $request): JsonResponse
    {
        $jours = $request->query->getInt('jours', 30);
        $contrats = $this->contratRepository->findExpirantDans($jours);

        $data = $this->serializer->normalize($contrats, null, [
            AbstractNormalizer::GROUPS => ['contrat:read'],
            AbstractNormalizer::CIRCULAR_REFERENCE_HANDLER => function ($object) {
                return $object->getId();
            }
        ]);

        return new JsonResponse($data);
    }

    #[Route('/stats', methods: ['GET'])]
    public function stats(): JsonResponse
    {
        $total = $this->contratRepository->countAll();
        $byStatut = $this->contratRepository->countByStatut();

        return new JsonResponse([
            'total' => $total,
            'byStatut' => $byStatut
        ]);
    }

    #[Route('/{id}/resilier', methods: ['PATCH'])]
    public function resilier(int $id, Request $request): JsonResponse
    {
        $contrat = $this->contratRepository->find($id);

        if (!$contrat) {
            return new JsonResponse(['error' => 'Contrat not found'], Response::HTTP_NOT_FOUND);
        }

        $data = json_decode($request->getContent(), true);

        if (!isset($data['motif'])) {
            return new JsonResponse(['error' => 'motif field is required'], Response::HTTP_BAD_REQUEST);
        }

        $contrat->setStatut('resilie');
        $contrat->setDateResiliation(new \DateTime());
        $contrat->setMotifResiliation($data['motif']);

        $this->entityManager->flush();

        return new JsonResponse(['statut' => $contrat->getStatut()]);
    }
}
