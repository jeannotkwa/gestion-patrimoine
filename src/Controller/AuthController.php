<?php

namespace App\Controller;

use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/api/auth')]
class AuthController extends AbstractController
{
    private UserRepository $userRepository;
    private EntityManagerInterface $entityManager;
    private UserPasswordHasherInterface $passwordHasher;
    private SerializerInterface $serializer;
    private ValidatorInterface $validator;

    public function __construct(
        UserRepository $userRepository,
        EntityManagerInterface $entityManager,
        UserPasswordHasherInterface $passwordHasher,
        SerializerInterface $serializer,
        ValidatorInterface $validator
    ) {
        $this->userRepository = $userRepository;
        $this->entityManager = $entityManager;
        $this->passwordHasher = $passwordHasher;
        $this->serializer = $serializer;
        $this->validator = $validator;
    }

    #[Route('/register', methods: ['POST'])]
    public function register(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (!$data) {
            return new JsonResponse(['error' => 'Invalid JSON'], Response::HTTP_BAD_REQUEST);
        }

        // Vérifier si l'email existe déjà
        $existingUser = $this->userRepository->findByEmail($data['email'] ?? '');
        if ($existingUser) {
            return new JsonResponse(['error' => 'Email already exists'], Response::HTTP_CONFLICT);
        }

        $user = $this->serializer->deserialize($request->getContent(), User::class, 'json', [
            AbstractNormalizer::GROUPS => ['user:write']
        ]);

        $errors = $this->validator->validate($user);
        if (count($errors) > 0) {
            return new JsonResponse(['errors' => (string) $errors], Response::HTTP_BAD_REQUEST);
        }

        // Hasher le mot de passe
        $hashedPassword = $this->passwordHasher->hashPassword($user, $user->getPassword());
        $user->setPassword($hashedPassword);

        $this->entityManager->persist($user);
        $this->entityManager->flush();

        $data = $this->serializer->normalize($user, null, [
            AbstractNormalizer::GROUPS => ['user:read']
        ]);

        return new JsonResponse($data, Response::HTTP_CREATED);
    }

    #[Route('/login', methods: ['POST'])]
    public function login(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (!isset($data['email']) || !isset($data['password'])) {
            return new JsonResponse(['error' => 'Email and password are required'], Response::HTTP_BAD_REQUEST);
        }

        $user = $this->userRepository->findByEmail($data['email']);

        if (!$user || !$this->passwordHasher->isPasswordValid($user, $data['password'])) {
            return new JsonResponse(['error' => 'Invalid credentials'], Response::HTTP_UNAUTHORIZED);
        }

        if (!$user->isActif()) {
            return new JsonResponse(['error' => 'Account is disabled'], Response::HTTP_FORBIDDEN);
        }

        // Mettre à jour la date de dernière connexion
        $user->setLastLogin(new \DateTime());
        $this->entityManager->flush();

        // Dans une implémentation réelle, vous généreriez un token JWT ici
        // Pour l'instant, nous retournons les informations de l'utilisateur
        $userData = $this->serializer->normalize($user, null, [
            AbstractNormalizer::GROUPS => ['user:read']
        ]);

        return new JsonResponse([
            'user' => $userData,
            'token' => 'jwt_token_placeholder' // Remplacer par un vrai token JWT
        ]);
    }

    #[Route('/profile', methods: ['GET'])]
    public function profile(): JsonResponse
    {
        $user = $this->getUser();

        if (!$user) {
            return new JsonResponse(['error' => 'Not authenticated'], Response::HTTP_UNAUTHORIZED);
        }

        $data = $this->serializer->normalize($user, null, [
            AbstractNormalizer::GROUPS => ['user:read']
        ]);

        return new JsonResponse($data);
    }

    #[Route('/profile', methods: ['PUT'])]
    public function updateProfile(Request $request): JsonResponse
    {
        $user = $this->getUser();

        if (!$user) {
            return new JsonResponse(['error' => 'Not authenticated'], Response::HTTP_UNAUTHORIZED);
        }

        $data = json_decode($request->getContent(), true);

        if (!$data) {
            return new JsonResponse(['error' => 'Invalid JSON'], Response::HTTP_BAD_REQUEST);
        }

        $this->serializer->deserialize($request->getContent(), User::class, 'json', [
            AbstractNormalizer::GROUPS => ['user:write'],
            AbstractNormalizer::OBJECT_TO_POPULATE => $user
        ]);

        // Ne pas permettre de changer le mot de passe via cette méthode
        if (isset($data['password'])) {
            unset($data['password']);
        }

        $errors = $this->validator->validate($user);
        if (count($errors) > 0) {
            return new JsonResponse(['errors' => (string) $errors], Response::HTTP_BAD_REQUEST);
        }

        $this->entityManager->flush();

        $data = $this->serializer->normalize($user, null, [
            AbstractNormalizer::GROUPS => ['user:read']
        ]);

        return new JsonResponse($data);
    }

    #[Route('/change-password', methods: ['POST'])]
    public function changePassword(Request $request): JsonResponse
    {
        $user = $this->getUser();

        if (!$user) {
            return new JsonResponse(['error' => 'Not authenticated'], Response::HTTP_UNAUTHORIZED);
        }

        $data = json_decode($request->getContent(), true);

        if (!isset($data['currentPassword']) || !isset($data['newPassword'])) {
            return new JsonResponse(['error' => 'Current password and new password are required'], Response::HTTP_BAD_REQUEST);
        }

        // Vérifier le mot de passe actuel
        if (!$this->passwordHasher->isPasswordValid($user, $data['currentPassword'])) {
            return new JsonResponse(['error' => 'Current password is incorrect'], Response::HTTP_BAD_REQUEST);
        }

        // Hasher et mettre à jour le nouveau mot de passe
        $hashedPassword = $this->passwordHasher->hashPassword($user, $data['newPassword']);
        $user->setPassword($hashedPassword);

        $this->entityManager->flush();

        return new JsonResponse(['message' => 'Password changed successfully']);
    }

    #[Route('/logout', methods: ['POST'])]
    public function logout(): JsonResponse
    {
        // Dans une implémentation réelle, vous invalideriez le token JWT ici
        return new JsonResponse(['message' => 'Logged out successfully']);
    }
}
