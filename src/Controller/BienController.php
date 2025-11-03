<?php

namespace App\Controller;

use App\Entity\Bien;
use App\Repository\BienRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/api/biens')]
class BienController extends AbstractController
{
    private BienRepository $bienRepository;
    private EntityManagerInterface $entityManager;
    private SerializerInterface $serializer;
    private ValidatorInterface $validator;

    public function __construct(
        BienRepository $bienRepository,
        EntityManagerInterface $entityManager,
        SerializerInterface $serializer,
        ValidatorInterface $validator
    ) {
        $this->bienRepository = $bienRepository;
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
        $type = $request->query->get('type');
        $category = $request->query->get('category');
        $disponible = $request->query->get('disponible');

        $queryBuilder = $this->bienRepository->createQueryBuilder('b')
            ->leftJoin('b.type', 't')
            ->leftJoin('b.category', 'c')
            ->leftJoin('b.proprietaires', 'p')
            ->leftJoin('p.personne', 'personne')
            ->addSelect('t', 'c', 'p', 'personne');

        if ($search) {
            $queryBuilder->andWhere('b.titre LIKE :search OR b.adresse LIKE :search OR b.ville LIKE :search')
                ->setParameter('search', '%' . $search . '%');
        }

        if ($type) {
            $queryBuilder->andWhere('t.id = :type')->setParameter('type', $type);
        }

        if ($category) {
            $queryBuilder->andWhere('c.id = :category')->setParameter('category', $category);
        }

        if ($disponible !== null) {
            $queryBuilder->andWhere('b.disponible = :disponible')
                ->setParameter('disponible', $disponible === 'true');
        }

        $queryBuilder->orderBy('b.createdAt', 'DESC');

        $total = count($queryBuilder->getQuery()->getResult());
        $biens = $queryBuilder
            ->setFirstResult(($page - 1) * $limit)
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();

        $data = $this->serializer->normalize($biens, null, [
            AbstractNormalizer::GROUPS => ['bien:read'],
            AbstractNormalizer::CIRCULAR_REFERENCE_HANDLER => fn($object) => $object->getId()
        ]);

        return new JsonResponse([
            'data' => $data,
            'total' => $total,
            'page' => $page,
            'limit' => $limit,
            'pages' => ceil($total / $limit)
        ]);
    }

    #[Route('/{id}/manage', name: 'app_biens_manage', methods: ['GET'])]
    public function manage(Bien $bien): Response
    {
        return $this->render('bien/manage.html.twig', [
            'bien' => $bien,
        ]);
    }

    #[Route('', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        $bien = $this->serializer->deserialize($request->getContent(), Bien::class, 'json', [
            AbstractNormalizer::GROUPS => ['bien:write']
        ]);

        $errors = $this->validator->validate($bien);
        if (count($errors) > 0) {
            return new JsonResponse(['errors' => (string)$errors], Response::HTTP_BAD_REQUEST);
        }

        $this->entityManager->persist($bien);
        $this->entityManager->flush();

        $data = $this->serializer->normalize($bien, null, [
            AbstractNormalizer::GROUPS => ['bien:read']
        ]);

        return new JsonResponse($data, Response::HTTP_CREATED);
    }

    #[Route('/{id}', methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        $bien = $this->bienRepository->findWithAllRelations($id);
        if (!$bien) {
            return new JsonResponse(['error' => 'Bien not found'], Response::HTTP_NOT_FOUND);
        }

        $data = $this->serializer->normalize($bien, null, [
            AbstractNormalizer::GROUPS => ['bien:read'],
            AbstractNormalizer::CIRCULAR_REFERENCE_HANDLER => fn($object) => $object->getId()
        ]);

        return new JsonResponse($data);
    }

    #[Route('/{id}', methods: ['PUT'])]
    public function update(int $id, Request $request): JsonResponse
    {
        $bien = $this->bienRepository->find($id);
        if (!$bien) {
            return new JsonResponse(['error' => 'Bien not found'], Response::HTTP_NOT_FOUND);
        }

        $this->serializer->deserialize($request->getContent(), Bien::class, 'json', [
            AbstractNormalizer::GROUPS => ['bien:write'],
            AbstractNormalizer::OBJECT_TO_POPULATE => $bien
        ]);

        $errors = $this->validator->validate($bien);
        if (count($errors) > 0) {
            return new JsonResponse(['errors' => (string)$errors], Response::HTTP_BAD_REQUEST);
        }

        $this->entityManager->flush();

        $data = $this->serializer->normalize($bien, null, [
            AbstractNormalizer::GROUPS => ['bien:read']
        ]);

        return new JsonResponse($data);
    }

    #[Route('/{id}', methods: ['DELETE'])]
    public function delete(int $id): JsonResponse
    {
        $bien = $this->bienRepository->find($id);
        if (!$bien) {
            return new JsonResponse(['error' => 'Bien not found'], Response::HTTP_NOT_FOUND);
        }

        $this->entityManager->remove($bien);
        $this->entityManager->flush();

        return new JsonResponse(null, Response::HTTP_NO_CONTENT);
    }

    #[Route('/stats', methods: ['GET'])]
    public function stats(): JsonResponse
    {
        $total = $this->bienRepository->countAll();
        $disponibles = $this->bienRepository->countDisponibles();
        $louees = $this->bienRepository->countLouees();
        $valeurTotale = $this->bienRepository->getTotalValeurEstimee();
        $surfaceTotale = $this->bienRepository->getTotalSurface();
        $byType = $this->bienRepository->countByType();
        $byCategory = $this->bienRepository->countByCategory();

        return new JsonResponse(compact(
            'total', 'disponibles', 'louees', 'valeurTotale', 'surfaceTotale', 'byType', 'byCategory'
        ));
    }

    #[Route('/{id}/disponibilite', methods: ['PATCH'])]
    public function updateDisponibilite(int $id, Request $request): JsonResponse
    {
        $bien = $this->bienRepository->find($id);
        if (!$bien) {
            return new JsonResponse(['error' => 'Bien not found'], Response::HTTP_NOT_FOUND);
        }

        $data = json_decode($request->getContent(), true);
        if (!isset($data['disponible'])) {
            return new JsonResponse(['error' => 'disponible field is required'], Response::HTTP_BAD_REQUEST);
        }

        $bien->setDisponible($data['disponible']);
        $this->entityManager->flush();

        return new JsonResponse(['disponible' => $bien->isDisponible()]);
    }
}
