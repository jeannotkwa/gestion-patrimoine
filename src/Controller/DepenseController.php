<?php

namespace App\Controller;

use App\Entity\Depense;
use App\Repository\DepenseRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/api/depenses')]
class DepenseController extends AbstractController
{
    private DepenseRepository $depenseRepository;
    private EntityManagerInterface $entityManager;
    private SerializerInterface $serializer;
    private ValidatorInterface $validator;

    public function __construct(
        DepenseRepository $depenseRepository,
        EntityManagerInterface $entityManager,
        SerializerInterface $serializer,
        ValidatorInterface $validator
    ) {
        $this->depenseRepository = $depenseRepository;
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
        $fournisseur = $request->query->get('fournisseur');
        $payee = $request->query->get('payee');
        $dateDebut = $request->query->get('dateDebut');
        $dateFin = $request->query->get('dateFin');

        $queryBuilder = $this->depenseRepository->createQueryBuilder('d')
            ->leftJoin('d.bien', 'b')
            ->addSelect('b');

        if ($search) {
            $queryBuilder->andWhere('d.libelle LIKE :search OR d.description LIKE :search')
                ->setParameter('search', '%' . $search . '%');
        }

        if ($categorie) {
            $queryBuilder->andWhere('d.categorie = :categorie')
                ->setParameter('categorie', $categorie);
        }

        if ($bien) {
            $queryBuilder->andWhere('b.id = :bien')
                ->setParameter('bien', $bien);
        }

        if ($fournisseur) {
            $queryBuilder->andWhere('d.fournisseur LIKE :fournisseur')
                ->setParameter('fournisseur', '%' . $fournisseur . '%');
        }

        if ($payee !== null) {
            $queryBuilder->andWhere('d.payee = :payee')
                ->setParameter('payee', $payee === 'true');
        }

        if ($dateDebut) {
            $queryBuilder->andWhere('d.dateDepense >= :dateDebut')
                ->setParameter('dateDebut', new \DateTime($dateDebut));
        }

        if ($dateFin) {
            $queryBuilder->andWhere('d.dateDepense <= :dateFin')
                ->setParameter('dateFin', new \DateTime($dateFin));
        }

        $queryBuilder->orderBy('d.dateDepense', 'DESC');

        $total = count($queryBuilder->getQuery()->getResult());
        $depenses = $queryBuilder
            ->setFirstResult(($page - 1) * $limit)
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();

        $data = $this->serializer->normalize($depenses, null, [
            AbstractNormalizer::GROUPS => ['depense:read'],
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

        $depense = $this->serializer->deserialize($request->getContent(), Depense::class, 'json', [
            AbstractNormalizer::GROUPS => ['depense:write']
        ]);

        $errors = $this->validator->validate($depense);
        if (count($errors) > 0) {
            return new JsonResponse(['errors' => (string) $errors], Response::HTTP_BAD_REQUEST);
        }

        $this->entityManager->persist($depense);
        $this->entityManager->flush();

        $data = $this->serializer->normalize($depense, null, [
            AbstractNormalizer::GROUPS => ['depense:read']
        ]);

        return new JsonResponse($data, Response::HTTP_CREATED);
    }

    #[Route('/{id}', methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        $depense = $this->depenseRepository->find($id);

        if (!$depense) {
            return new JsonResponse(['error' => 'Depense not found'], Response::HTTP_NOT_FOUND);
        }

        $data = $this->serializer->normalize($depense, null, [
            AbstractNormalizer::GROUPS => ['depense:read'],
            AbstractNormalizer::CIRCULAR_REFERENCE_HANDLER => function ($object) {
                return $object->getId();
            }
        ]);

        return new JsonResponse($data);
    }

    #[Route('/{id}', methods: ['PUT'])]
    public function update(int $id, Request $request): JsonResponse
    {
        $depense = $this->depenseRepository->find($id);

        if (!$depense) {
            return new JsonResponse(['error' => 'Depense not found'], Response::HTTP_NOT_FOUND);
        }

        $data = json_decode($request->getContent(), true);

        if (!$data) {
            return new JsonResponse(['error' => 'Invalid JSON'], Response::HTTP_BAD_REQUEST);
        }

        $this->serializer->deserialize($request->getContent(), Depense::class, 'json', [
            AbstractNormalizer::GROUPS => ['depense:write'],
            AbstractNormalizer::OBJECT_TO_POPULATE => $depense
        ]);

        $errors = $this->validator->validate($depense);
        if (count($errors) > 0) {
            return new JsonResponse(['errors' => (string) $errors], Response::HTTP_BAD_REQUEST);
        }

        $this->entityManager->flush();

        $data = $this->serializer->normalize($depense, null, [
            AbstractNormalizer::GROUPS => ['depense:read']
        ]);

        return new JsonResponse($data);
    }

    #[Route('/{id}', methods: ['DELETE'])]
    public function delete(int $id): JsonResponse
    {
        $depense = $this->depenseRepository->find($id);

        if (!$depense) {
            return new JsonResponse(['error' => 'Depense not found'], Response::HTTP_NOT_FOUND);
        }

        $this->entityManager->remove($depense);
        $this->entityManager->flush();

        return new JsonResponse(null, Response::HTTP_NO_CONTENT);
    }

    #[Route('/non-payees', methods: ['GET'])]
    public function nonPayees(): JsonResponse
    {
        $depenses = $this->depenseRepository->findNonPayees();

        $data = $this->serializer->normalize($depenses, null, [
            AbstractNormalizer::GROUPS => ['depense:read'],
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

        $total = $this->depenseRepository->countAll();
        $totalDepenses = $this->depenseRepository->getTotalDepenses(
            new \DateTime($dateDebut),
            new \DateTime($dateFin)
        );
        $byCategorie = $this->depenseRepository->getTotalByCategorie(
            new \DateTime($dateDebut),
            new \DateTime($dateFin)
        );
        $byBien = $this->depenseRepository->getTotalByBien(
            new \DateTime($dateDebut),
            new \DateTime($dateFin)
        );

        return new JsonResponse([
            'total' => $total,
            'totalDepenses' => $totalDepenses,
            'byCategorie' => $byCategorie,
            'byBien' => $byBien
        ]);
    }

    #[Route('/{id}/payer', methods: ['PATCH'])]
    public function payer(int $id, Request $request): JsonResponse
    {
        $depense = $this->depenseRepository->find($id);

        if (!$depense) {
            return new JsonResponse(['error' => 'Depense not found'], Response::HTTP_NOT_FOUND);
        }

        $data = json_decode($request->getContent(), true);

        $depense->setPayee(true);
        if (isset($data['datePaiement'])) {
            $depense->setDatePaiement(new \DateTime($data['datePaiement']));
        } else {
            $depense->setDatePaiement(new \DateTime());
        }

        $this->entityManager->flush();

        return new JsonResponse(['payee' => $depense->isPayee()]);
    }
}
