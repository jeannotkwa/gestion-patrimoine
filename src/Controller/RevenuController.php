<?php

namespace App\Controller;

use App\Entity\Revenu;
use App\Repository\RevenuRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/api/revenus')]
class RevenuController extends AbstractController
{
    private RevenuRepository $revenuRepository;
    private EntityManagerInterface $entityManager;
    private SerializerInterface $serializer;
    private ValidatorInterface $validator;

    public function __construct(
        RevenuRepository $revenuRepository,
        EntityManagerInterface $entityManager,
        SerializerInterface $serializer,
        ValidatorInterface $validator
    ) {
        $this->revenuRepository = $revenuRepository;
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
        $categorie = $request->query->get('categorie');
        $bien = $request->query->get('bien');
        $contrat = $request->query->get('contrat');
        $source = $request->query->get('source');
        $encaisse = $request->query->get('encaisse');
        $dateDebut = $request->query->get('dateDebut');
        $dateFin = $request->query->get('dateFin');

        $queryBuilder = $this->revenuRepository->createQueryBuilder('r')
            ->leftJoin('r.bien', 'b')
            ->leftJoin('r.contrat', 'c')
            ->addSelect('b', 'c');

        if ($search) {
            $queryBuilder->andWhere('r.libelle LIKE :search OR r.description LIKE :search')
                ->setParameter('search', '%' . $search . '%');
        }

        if ($categorie) {
            $queryBuilder->andWhere('r.categorie = :categorie')
                ->setParameter('categorie', $categorie);
        }

        if ($bien) {
            $queryBuilder->andWhere('b.id = :bien')
                ->setParameter('bien', $bien);
        }

        if ($contrat) {
            $queryBuilder->andWhere('c.id = :contrat')
                ->setParameter('contrat', $contrat);
        }

        if ($source) {
            $queryBuilder->andWhere('r.source LIKE :source')
                ->setParameter('source', '%' . $source . '%');
        }

        if ($encaisse !== null) {
            $queryBuilder->andWhere('r.encaisse = :encaisse')
                ->setParameter('encaisse', $encaisse === 'true');
        }

        if ($dateDebut) {
            $queryBuilder->andWhere('r.dateRevenu >= :dateDebut')
                ->setParameter('dateDebut', new \DateTime($dateDebut));
        }

        if ($dateFin) {
            $queryBuilder->andWhere('r.dateRevenu <= :dateFin')
                ->setParameter('dateFin', new \DateTime($dateFin));
        }

        $queryBuilder->orderBy('r.dateRevenu', 'DESC');

        $total = count($queryBuilder->getQuery()->getResult());
        $revenus = $queryBuilder
            ->setFirstResult(($page - 1) * $limit)
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();

        $data = $this->serializer->normalize($revenus, null, [
            AbstractNormalizer::GROUPS => ['revenu:read'],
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

        $revenu = $this->serializer->deserialize($request->getContent(), Revenu::class, 'json', [
            AbstractNormalizer::GROUPS => ['revenu:write']
        ]);

        $errors = $this->validator->validate($revenu);
        if (count($errors) > 0) {
            return new JsonResponse(['errors' => (string) $errors], Response::HTTP_BAD_REQUEST);
        }

        $this->entityManager->persist($revenu);
        $this->entityManager->flush();

        $data = $this->serializer->normalize($revenu, null, [
            AbstractNormalizer::GROUPS => ['revenu:read']
        ]);

        return new JsonResponse($data, Response::HTTP_CREATED);
    }

    #[Route('/{id}', methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        $revenu = $this->revenuRepository->find($id);

        if (!$revenu) {
            return new JsonResponse(['error' => 'Revenu not found'], Response::HTTP_NOT_FOUND);
        }

        $data = $this->serializer->normalize($revenu, null, [
            AbstractNormalizer::GROUPS => ['revenu:read'],
            AbstractNormalizer::CIRCULAR_REFERENCE_HANDLER => function ($object) {
                return $object->getId();
            }
        ]);

        return new JsonResponse($data);
    }

    #[Route('/{id}', methods: ['PUT'])]
    public function update(int $id, Request $request): JsonResponse
    {
        $revenu = $this->revenuRepository->find($id);

        if (!$revenu) {
            return new JsonResponse(['error' => 'Revenu not found'], Response::HTTP_NOT_FOUND);
        }

        $data = json_decode($request->getContent(), true);

        if (!$data) {
            return new JsonResponse(['error' => 'Invalid JSON'], Response::HTTP_BAD_REQUEST);
        }

        $this->serializer->deserialize($request->getContent(), Revenu::class, 'json', [
            AbstractNormalizer::GROUPS => ['revenu:write'],
            AbstractNormalizer::OBJECT_TO_POPULATE => $revenu
        ]);

        $errors = $this->validator->validate($revenu);
        if (count($errors) > 0) {
            return new JsonResponse(['errors' => (string) $errors], Response::HTTP_BAD_REQUEST);
        }

        $this->entityManager->flush();

        $data = $this->serializer->normalize($revenu, null, [
            AbstractNormalizer::GROUPS => ['revenu:read']
        ]);

        return new JsonResponse($data);
    }

    #[Route('/{id}', methods: ['DELETE'])]
    public function delete(int $id): JsonResponse
    {
        $revenu = $this->revenuRepository->find($id);

        if (!$revenu) {
            return new JsonResponse(['error' => 'Revenu not found'], Response::HTTP_NOT_FOUND);
        }

        $this->entityManager->remove($revenu);
        $this->entityManager->flush();

        return new JsonResponse(null, Response::HTTP_NO_CONTENT);
    }

    #[Route('/non-encaisses', methods: ['GET'])]
    public function nonEncaisses(): JsonResponse
    {
        $revenus = $this->revenuRepository->findNonEncaisses();

        $data = $this->serializer->normalize($revenus, null, [
            AbstractNormalizer::GROUPS => ['revenu:read'],
            AbstractNormalizer::CIRCULAR_REFERENCE_HANDLER => function ($object) {
                return $object->getId();
            }
        ]);

        return new JsonResponse($data);
    }

    #[Route('/stats', methods: ['GET'])]
    public function stats(Request $request): JsonResponse
    {
        $dateDebut = $request->query->get('dateDebut', (new \DateTime('first day of this month'))->format('Y-m-d'));
        $dateFin = $request->query->get('dateFin', (new \DateTime('last day of this month'))->format('Y-m-d'));

        $total = $this->revenuRepository->countAll();
        $totalRevenus = $this->revenuRepository->getTotalRevenus(
            new \DateTime($dateDebut),
            new \DateTime($dateFin)
        );
        $totalLoyers = $this->revenuRepository->getTotalLoyers(
            new \DateTime($dateDebut),
            new \DateTime($dateFin)
        );
        $byCategorie = $this->revenuRepository->getTotalByCategorie(
            new \DateTime($dateDebut),
            new \DateTime($dateFin)
        );
        $byBien = $this->revenuRepository->getTotalByBien(
            new \DateTime($dateDebut),
            new \DateTime($dateFin)
        );

        return new JsonResponse([
            'total' => $total,
            'totalRevenus' => $totalRevenus,
            'totalLoyers' => $totalLoyers,
            'byCategorie' => $byCategorie,
            'byBien' => $byBien
        ]);
    }

    #[Route('/{id}/encaisser', methods: ['PATCH'])]
    public function encaisser(int $id, Request $request): JsonResponse
    {
        $revenu = $this->revenuRepository->find($id);

        if (!$revenu) {
            return new JsonResponse(['error' => 'Revenu not found'], Response::HTTP_NOT_FOUND);
        }

        $data = json_decode($request->getContent(), true);

        $revenu->setEncaisse(true);
        if (isset($data['dateEncaissement'])) {
            $revenu->setDateEncaissement(new \DateTime($data['dateEncaissement']));
        } else {
            $revenu->setDateEncaissement(new \DateTime());
        }

        $this->entityManager->flush();

        return new JsonResponse(['encaisse' => $revenu->isEncaisse()]);
    }
}
