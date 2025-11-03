<?php

namespace App\Controller;

use App\Entity\Document;
use App\Repository\DocumentRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/api/documents')]
class DocumentController extends AbstractController
{
    private DocumentRepository $documentRepository;
    private EntityManagerInterface $entityManager;
    private SerializerInterface $serializer;
    private ValidatorInterface $validator;

    public function __construct(
        DocumentRepository $documentRepository,
        EntityManagerInterface $entityManager,
        SerializerInterface $serializer,
        ValidatorInterface $validator
    ) {
        $this->documentRepository = $documentRepository;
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
        $bien = $request->query->get('bien');
        $contrat = $request->query->get('contrat');
        $proprietaire = $request->query->get('proprietaire');
        $locataire = $request->query->get('locataire');
        $statut = $request->query->get('statut');
        $tags = $request->query->get('tags');

        $queryBuilder = $this->documentRepository->createQueryBuilder('d')
            ->leftJoin('d.bien', 'b')
            ->leftJoin('d.contrat', 'c')
            ->leftJoin('d.proprietaire', 'p')
            ->leftJoin('d.locataire', 'l')
            ->addSelect('b', 'c', 'p', 'l');

        if ($search) {
            $queryBuilder->andWhere('d.titre LIKE :search OR d.description LIKE :search')
                ->setParameter('search', '%' . $search . '%');
        }

        if ($type) {
            $queryBuilder->andWhere('d.typeDocument = :type')
                ->setParameter('type', $type);
        }

        if ($bien) {
            $queryBuilder->andWhere('b.id = :bien')
                ->setParameter('bien', $bien);
        }

        if ($contrat) {
            $queryBuilder->andWhere('c.id = :contrat')
                ->setParameter('contrat', $contrat);
        }

        if ($proprietaire) {
            $queryBuilder->andWhere('p.id = :proprietaire')
                ->setParameter('proprietaire', $proprietaire);
        }

        if ($locataire) {
            $queryBuilder->andWhere('l.id = :locataire')
                ->setParameter('locataire', $locataire);
        }

        if ($statut) {
            $queryBuilder->andWhere('d.statut = :statut')
                ->setParameter('statut', $statut);
        }

        if ($tags) {
            $queryBuilder->andWhere('d.tags LIKE :tags')
                ->setParameter('tags', '%' . $tags . '%');
        }

        $queryBuilder->orderBy('d.createdAt', 'DESC');

        $total = count($queryBuilder->getQuery()->getResult());
        $documents = $queryBuilder
            ->setFirstResult(($page - 1) * $limit)
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();

        $data = $this->serializer->normalize($documents, null, [
            AbstractNormalizer::GROUPS => ['document:read'],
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

        $document = $this->serializer->deserialize($request->getContent(), Document::class, 'json', [
            AbstractNormalizer::GROUPS => ['document:write']
        ]);

        $errors = $this->validator->validate($document);
        if (count($errors) > 0) {
            return new JsonResponse(['errors' => (string) $errors], Response::HTTP_BAD_REQUEST);
        }

        $this->entityManager->persist($document);
        $this->entityManager->flush();

        $data = $this->serializer->normalize($document, null, [
            AbstractNormalizer::GROUPS => ['document:read']
        ]);

        return new JsonResponse($data, Response::HTTP_CREATED);
    }

    #[Route('/{id}', methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        $document = $this->documentRepository->find($id);

        if (!$document) {
            return new JsonResponse(['error' => 'Document not found'], Response::HTTP_NOT_FOUND);
        }

        $data = $this->serializer->normalize($document, null, [
            AbstractNormalizer::GROUPS => ['document:read'],
            AbstractNormalizer::CIRCULAR_REFERENCE_HANDLER => function ($object) {
                return $object->getId();
            }
        ]);

        return new JsonResponse($data);
    }

    #[Route('/{id}', methods: ['PUT'])]
    public function update(int $id, Request $request): JsonResponse
    {
        $document = $this->documentRepository->find($id);

        if (!$document) {
            return new JsonResponse(['error' => 'Document not found'], Response::HTTP_NOT_FOUND);
        }

        $data = json_decode($request->getContent(), true);

        if (!$data) {
            return new JsonResponse(['error' => 'Invalid JSON'], Response::HTTP_BAD_REQUEST);
        }

        $this->serializer->deserialize($request->getContent(), Document::class, 'json', [
            AbstractNormalizer::GROUPS => ['document:write'],
            AbstractNormalizer::OBJECT_TO_POPULATE => $document
        ]);

        $errors = $this->validator->validate($document);
        if (count($errors) > 0) {
            return new JsonResponse(['errors' => (string) $errors], Response::HTTP_BAD_REQUEST);
        }

        $this->entityManager->flush();

        $data = $this->serializer->normalize($document, null, [
            AbstractNormalizer::GROUPS => ['document:read']
        ]);

        return new JsonResponse($data);
    }

    #[Route('/{id}', methods: ['DELETE'])]
    public function delete(int $id): JsonResponse
    {
        $document = $this->documentRepository->find($id);

        if (!$document) {
            return new JsonResponse(['error' => 'Document not found'], Response::HTTP_NOT_FOUND);
        }

        $this->entityManager->remove($document);
        $this->entityManager->flush();

        return new JsonResponse(null, Response::HTTP_NO_CONTENT);
    }

    #[Route('/expirants', methods: ['GET'])]
    public function expirants(Request $request): JsonResponse
    {
        $jours = $request->query->getInt('jours', 30);
        $documents = $this->documentRepository->findExpirants($jours);

        $data = $this->serializer->normalize($documents, null, [
            AbstractNormalizer::GROUPS => ['document:read'],
            AbstractNormalizer::CIRCULAR_REFERENCE_HANDLER => function ($object) {
                return $object->getId();
            }
        ]);

        return new JsonResponse($data);
    }

    #[Route('/expires', methods: ['GET'])]
    public function expires(): JsonResponse
    {
        $documents = $this->documentRepository->findExpires();

        $data = $this->serializer->normalize($documents, null, [
            AbstractNormalizer::GROUPS => ['document:read'],
            AbstractNormalizer::CIRCULAR_REFERENCE_HANDLER => function ($object) {
                return $object->getId();
            }
        ]);

        return new JsonResponse($data);
    }

    #[Route('/stats', methods: ['GET'])]
    public function stats(): JsonResponse
    {
        $total = $this->documentRepository->countAll();
        $totalTaille = $this->documentRepository->getTotalTaille();
        $byType = $this->documentRepository->countByType();

        return new JsonResponse([
            'total' => $total,
            'totalTaille' => $totalTaille,
            'byType' => $byType
        ]);
    }

    #[Route('/{id}/telecharger', methods: ['GET'])]
    public function telecharger(int $id): JsonResponse
    {
        $document = $this->documentRepository->find($id);

        if (!$document) {
            return new JsonResponse(['error' => 'Document not found'], Response::HTTP_NOT_FOUND);
        }

        // Dans une implémentation réelle, vous retourneriez le fichier
        // Pour l'API, nous retournons juste les informations du fichier
        return new JsonResponse([
            'nomFichier' => $document->getNomFichier(),
            'cheminFichier' => $document->getCheminFichier(),
            'taille' => $document->getTaille(),
            'mimeType' => $document->getMimeType(),
            'extension' => $document->getExtension()
        ]);
    }
}
