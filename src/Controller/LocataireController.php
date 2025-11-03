<?php

namespace App\Controller;

use App\Entity\Locataire;
use App\Repository\LocataireRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/api/locataires')]
class LocataireController extends AbstractController
{
    private LocataireRepository $locataireRepository;
    private EntityManagerInterface $entityManager;
    private SerializerInterface $serializer;
    private ValidatorInterface $validator;

    public function __construct(
        LocataireRepository $locataireRepository,
        EntityManagerInterface $entityManager,
        SerializerInterface $serializer,
        ValidatorInterface $validator
    ) {
        $this->locataireRepository = $locataireRepository;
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
        $situation = $request->query->get('situation');

        $queryBuilder = $this->locataireRepository->createQueryBuilder('l')
            ->leftJoin('l.personne', 'personne')
            ->addSelect('personne');

        if ($search) {
            $queryBuilder->andWhere('personne.nom LIKE :search OR personne.prenom LIKE :search')
                ->setParameter('search', '%' . $search . '%');
        }

        if ($type) {
            $queryBuilder->andWhere('l.typeLocataire = :type')
                ->setParameter('type', $type);
        }

        if ($situation) {
            $queryBuilder->andWhere('l.situationFamiliale = :situation')
                ->setParameter('situation', $situation);
        }

        $queryBuilder->orderBy('personne.nom', 'ASC')
            ->addOrderBy('personne.prenom', 'ASC');

        $total = count($queryBuilder->getQuery()->getResult());
        $locataires = $queryBuilder
            ->setFirstResult(($page - 1) * $limit)
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();

        $data = $this->serializer->normalize($locataires, null, [
            AbstractNormalizer::GROUPS => ['locataire:read'],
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

        $locataire = $this->serializer->deserialize($request->getContent(), Locataire::class, 'json', [
            AbstractNormalizer::GROUPS => ['locataire:write']
        ]);

        $errors = $this->validator->validate($locataire);
        if (count($errors) > 0) {
            return new JsonResponse(['errors' => (string) $errors], Response::HTTP_BAD_REQUEST);
        }

        $this->entityManager->persist($locataire);
        $this->entityManager->flush();

        $data = $this->serializer->normalize($locataire, null, [
            AbstractNormalizer::GROUPS => ['locataire:read']
        ]);

        return new JsonResponse($data, Response::HTTP_CREATED);
    }

    #[Route('/{id}', methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        $locataire = $this->locataireRepository->findWithContrats($id);

        if (!$locataire) {
            return new JsonResponse(['error' => 'Locataire not found'], Response::HTTP_NOT_FOUND);
        }

        $data = $this->serializer->normalize($locataire, null, [
            AbstractNormalizer::GROUPS => ['locataire:read'],
            AbstractNormalizer::CIRCULAR_REFERENCE_HANDLER => function ($object) {
                return $object->getId();
            }
        ]);

        return new JsonResponse($data);
    }

    #[Route('/{id}', methods: ['PUT'])]
    public function update(int $id, Request $request): JsonResponse
    {
        $locataire = $this->locataireRepository->find($id);

        if (!$locataire) {
            return new JsonResponse(['error' => 'Locataire not found'], Response::HTTP_NOT_FOUND);
        }

        $data = json_decode($request->getContent(), true);

        if (!$data) {
            return new JsonResponse(['error' => 'Invalid JSON'], Response::HTTP_BAD_REQUEST);
        }

        $this->serializer->deserialize($request->getContent(), Locataire::class, 'json', [
            AbstractNormalizer::GROUPS => ['locataire:write'],
            AbstractNormalizer::OBJECT_TO_POPULATE => $locataire
        ]);

        $errors = $this->validator->validate($locataire);
        if (count($errors) > 0) {
            return new JsonResponse(['errors' => (string) $errors], Response::HTTP_BAD_REQUEST);
        }

        $this->entityManager->flush();

        $data = $this->serializer->normalize($locataire, null, [
            AbstractNormalizer::GROUPS => ['locataire:read']
        ]);

        return new JsonResponse($data);
    }

    #[Route('/{id}', methods: ['DELETE'])]
    public function delete(int $id): JsonResponse
    {
        $locataire = $this->locataireRepository->find($id);

        if (!$locataire) {
            return new JsonResponse(['error' => 'Locataire not found'], Response::HTTP_NOT_FOUND);
        }

        $this->entityManager->remove($locataire);
        $this->entityManager->flush();

        return new JsonResponse(null, Response::HTTP_NO_CONTENT);
    }

    #[Route('/stats', methods: ['GET'])]
    public function stats(): JsonResponse
    {
        $total = $this->locataireRepository->countAll();

        return new JsonResponse([
            'total' => $total
        ]);
    }
}
