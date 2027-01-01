<?php

namespace App\Controller;

use App\Entity\Food;
use App\Repository\FoodRepository;
use DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Uid\Uuid;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

#[Route('/api/food', name: 'app_api_food_')]
class FoodController extends AbstractController
{
    private FoodRepository $foodRepository;
    private EntityManagerInterface $entityManager;
    private SerializerInterface $serializer;

    public function __construct(
        FoodRepository $foodRepository,
        EntityManagerInterface $entityManager,
        SerializerInterface $serializer
    ) {
        $this->foodRepository = $foodRepository;
        $this->entityManager = $entityManager;
        $this->serializer = $serializer;
    }

    #[Route('', name: 'new', methods: ['POST'])]
    public function new(Request $request): JsonResponse
    {
        try {
            $food = $this->serializer->deserialize(
                $request->getContent(),
                Food::class,
                'json',
                [
                    'groups' => ['food:write'],
                    'allow_extra_attributes' => false
                ]
            );
        } catch (\Symfony\Component\Serializer\Exception\ExceptionInterface $e) {
            return $this->json([
                'message' => 'Données JSON invalides.'
            ], 400);
        }

        // Vérifier les données avant de les enregistrer.
        if (
            !$food instanceof Food ||
            trim($food->getTitle() ?? '') === '' ||
            mb_strlen($food->getTitle()) > 64 ||
            trim($food->getDescription() ?? '') === '' ||
            $food->getPrice() === null ||
            $food->getPrice() < 1 ||
            $food->getPrice() > 32767
        ) {
            return $this->json([
                'message' => 'Champs obligatoires manquants ou invalides.'
            ], 422);
        }

        $food->setUuid(Uuid::v4()->toRfc4122());
        $food->setCreatedAt(new DateTimeImmutable());

        $this->entityManager->persist($food);

        try {
            $this->entityManager->flush();
        } catch (\Doctrine\DBAL\Exception\UniqueConstraintViolationException $e) {
            return $this->json([
                'message' => 'Un plat avec ce titre ou cet UUID existe déjà.'
            ], 409);
        }

        // Renvoyer le plat créé et son URL de consultation.
        $jsonContent = $this->serializer->serialize(
            $food,
            'json',
            [
                'groups' => ['food:read'],
                'datetime_format' => 'Y-m-d H:i:s'
            ]
        );

        $location = $this->generateUrl(
            'app_api_food_show',
            ['id' => $food->getId()],
            UrlGeneratorInterface::ABSOLUTE_URL
        );

        return new JsonResponse(
            $jsonContent,
            201,
            ['Location' => $location],
            true
        );
    }

    #[Route('/{id}', name: 'show', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function show(int $id): JsonResponse
    {
        $food = $this->foodRepository->find($id);

        if (!$food) {
            return $this->json([
                'message' => 'Plat introuvable'
            ], 404);
        }

     $jsonContent = $this->serializer->serialize(
            $food,
            'json',
            [
                'groups' => ['food:read'],
                'datetime_format' => 'Y-m-d H:i:s'
            ]
        );

        return new JsonResponse($jsonContent, 200, [], true);   
    }

    #[Route('/{id}', name: 'edit', methods: ['PUT'], requirements: ['id' => '\d+'])]
    public function edit(int $id, Request $request): JsonResponse
    {
        $food = $this->foodRepository->find($id);

        if (!$food) {
            return $this->json([
                'message' => 'Plat introuvable'
            ], 404);
        }
 try {
            $this->serializer->deserialize(
                $request->getContent(),
                Food::class,
                'json',
                [
                    'groups' => ['food:write'],
                    'object_to_populate' => $food,
                    'allow_extra_attributes' => false
                ]
            );
        } catch (\Symfony\Component\Serializer\Exception\ExceptionInterface $e) {
            return $this->json([
                'message' => 'Données JSON invalides.'
            ], 400);
        }
        
 // Vérification des champs obligatoires
        if (
            trim($food->getTitle() ?? '') === '' ||
            mb_strlen($food->getTitle()) > 64 ||
            trim($food->getDescription() ?? '') === '' ||
            $food->getPrice() === null ||
            $food->getPrice() < 1 ||
            $food->getPrice() > 32767
        ) {
            return $this->json([
                'message' => 'Champs obligatoires manquants ou invalides.'
            ], 422);
        }
        $food->setUpdatedAt(new DateTimeImmutable());

        try {
            $this->entityManager->flush();
        } catch (\Doctrine\DBAL\Exception\UniqueConstraintViolationException $e) {
            return $this->json([
                'message' => 'Ce titre de plat existe déjà.'
            ], 409);
        }

        $jsonContent = $this->serializer->serialize(
            $food,
            'json',
            [
                'groups' => ['food:read'],
                'datetime_format' => 'Y-m-d H:i:s'
            ]
        );

        return new JsonResponse($jsonContent, 200, [], true);
    }

    #[Route('/{id}', name: 'delete', methods: ['DELETE'], requirements: ['id' => '\d+'])]
    public function delete(int $id): JsonResponse
    {
        $food = $this->foodRepository->find($id);

        if (!$food) {
            return $this->json([
                'message' => 'Plat introuvable'
            ], 404);
        }

        $this->entityManager->remove($food);
        $this->entityManager->flush();

        return $this->json([
            'message' => 'Plat supprimé avec succès',
            'id' => $id
        ], 200);
    }
}
