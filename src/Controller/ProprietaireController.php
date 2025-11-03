<?php

namespace App\Controller;

use App\Entity\Proprietaire;
use App\Repository\ProprietaireRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/api/proprietaires')]
class ProprietaireController extends AbstractController
{
    private ProprietaireRepository $proprietaireRepository;
    private EntityManagerInterface $entityManager;
    private SerializerInterface $serializer;
    private ValidatorInterface $validator;

    public function __construct(
        ProprietaireRepository $proprietaireRepository,
        EntityManagerInterface $entityManager,
        SerializerInterface $serializer,
        ValidatorInterface $validator
    ) {
        $this->proprietaireRepository = $proprietaireRepository;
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

        $queryBuilder = $this->proprietaireRepository->createQueryBuilder('p')
            ->leftJoin('p.personne', 'personne')
            ->leftJoin('p.biens', 'b')
            ->addSelect('personne', 'b');

        if ($search) {
            $queryBuilder->andWhere('personne.nom LIKE :search OR personne.prenom LIKE :search OR p.nomSociete LIKE :search')
                ->setParameter('search', '%' . $search . '%');
        }

        if ($type) {
            $queryBuilder->andWhere('p.typePropriete = :type')
                ->setParameter('type', $type);
        }

        $queryBuilder->orderBy('personne.nom', 'ASC')
            ->addOrderBy('personne.prenom', 'ASC');

        $total = count($queryBuilder->getQuery()->getResult());
        $proprietaires = $queryBuilder
            ->setFirstResult(($page - 1) * $limit)
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();

        $data = $this->serializer->normalize($proprietaires, null, [
            AbstractNormalizer::GROUPS => ['proprietaire:read'],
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

        $proprietaire = $this->serializer->deserialize($request->getContent(), Proprietaire::class, 'json', [
            AbstractNormalizer::GROUPS => ['proprietaire:write']
        ]);

        $errors = $this->validator->validate($proprietaire);
        if (count($errors) > 0) {
            return new JsonResponse(['errors' => (string) $errors], Response::HTTP_BAD_REQUEST);
        }

        $this->entityManager->persist($proprietaire);
        $this->entityManager->flush();

        $data = $this->serializer->normalize($proprietaire, null, [
            AbstractNormalizer::GROUPS => ['proprietaire:read']
        ]);

        return new JsonResponse($data, Response::HTTP_CREATED);
    }

    #[Route('/{id}', methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        $proprietaire = $this->proprietaireRepository->findWithBiens($id);

        if (!$proprietaire) {
            return new JsonResponse(['error' => 'Proprietaire not found'], Response::HTTP_NOT_FOUND);
        }

        $data = $this->serializer->normalize($proprietaire, null, [
            AbstractNormalizer::GROUPS => ['proprietaire:read'],
            AbstractNormalizer::CIRCULAR_REFERENCE_HANDLER => function ($object) {
                return $object->getId();
            }
        ]);

        return new JsonResponse($data);
    }

    #[Route('/{id}', methods: ['PUT'])]
    public function update(int $id, Request $request): JsonResponse
    {
        $proprietaire = $this->proprietaireRepository->find($id);

        if (!$proprietaire) {
            return new JsonResponse(['error' => 'Proprietaire not found'], Response::HTTP_NOT_FOUND);
        }

        $data = json_decode($request->getContent(), true);

        if (!$data) {
            return new JsonResponse(['error' => 'Invalid JSON'], Response::HTTP_BAD_REQUEST);
        }

        $this->serializer->deserialize($request->getContent(), Proprietaire::class, 'json', [
            AbstractNormalizer::GROUPS => ['proprietaire:write'],
            AbstractNormalizer::OBJECT_TO_POPULATE => $proprietaire
        ]);

        $errors = $this->validator->validate($proprietaire);
        if (count($errors) > 0) {
            return new JsonResponse(['errors' => (string) $errors], Response::HTTP_BAD_REQUEST);
        }

        $this->entityManager->flush();

        $data = $this->serializer->normalize($proprietaire, null, [
            AbstractNormalizer::GROUPS => ['proprietaire:read']
        ]);

        return new JsonResponse($data);
    }

    #[Route('/{id}', methods: ['DELETE'])]
    public function delete(int $id): JsonResponse
    {
        $proprietaire = $this->proprietaireRepository->find($id);

        if (!$proprietaire) {
            return new JsonResponse(['error' => 'Proprietaire not found'], Response::HTTP_NOT_FOUND);
        }

        $this->entityManager->remove($proprietaire);
        $this->entityManager->flush();

        return new JsonResponse(null, Response::HTTP_NO_CONTENT);
    }

    #[Route('/stats', methods: ['GET'])]
    public function stats(): JsonResponse
    {
        $total = $this->proprietaireRepository->countAll();

        return new JsonResponse([
            'total' => $total
        ]);
    }
}
