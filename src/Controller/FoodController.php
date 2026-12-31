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
#[Route('/api/food', name: 'app_api_food_')]
class FoodController extends AbstractController
{
    private FoodRepository $foodRepository;
    private EntityManagerInterface $entityManager;

    public function __construct(FoodRepository $foodRepository, EntityManagerInterface $entityManager)
    {
        $this->foodRepository = $foodRepository;
        $this->entityManager = $entityManager;
    }

     #[Route('', name: 'new', methods: ['POST'])]
    public function new(): JsonResponse
    {
        $food = new Food();

        $food->setUuid(Uuid::v4()->toRfc4122());
        $food->setTitle('Tartiflette savoyarde');
        $food->setDescription('Pommes de terre, reblochon, lardons et oignons');
        $food->setPrice(18);
        $food->setCreatedAt(new DateTimeImmutable());

        $this->entityManager->persist($food);

        try {
            $this->entityManager->flush();
        } catch (\Doctrine\DBAL\Exception\UniqueConstraintViolationException $e) {
            return $this->json([
                'message' => 'Un plat avec ce titre ou cet UUID existe déjà.'
            ], 409);
        }

        return $this->json([
            'message' => 'Plat créé avec succès',
            'id' => $food->getId(),
            'uuid' => $food->getUuid(),
            'title' => $food->getTitle(),
            'price' => $food->getPrice()
        ], 201);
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

        return $this->json([
            'id' => $food->getId(),
            'uuid' => $food->getUuid(),
            'title' => $food->getTitle(),
            'description' => $food->getDescription(),
            'price' => $food->getPrice(),
            'createdAt' => $food->getCreatedAt()?->format('Y-m-d H:i:s'),
            'updatedAt' => $food->getUpdatedAt()?->format('Y-m-d H:i:s')
        ], 200);
    }

    #[Route('/{id}', name: 'edit', methods: ['PUT'], requirements: ['id' => '\d+'])]
    public function edit(int $id): JsonResponse
    {
          $food = $this->foodRepository->find($id);

        if (!$food) {
            return $this->json([
                'message' => 'Plat introuvable'
            ], 404);
        }

        $food->setTitle('Tartiflette traditionnelle');
        $food->setPrice(20);
        $food->setUpdatedAt(new DateTimeImmutable());

        try {
            $this->entityManager->flush();
        } catch (\Doctrine\DBAL\Exception\UniqueConstraintViolationException $e) {
            return $this->json([
                'message' => 'Ce titre de plat existe déjà.'
            ], 409);
        }

        return $this->json([
            'message' => 'Plat modifié avec succès',
            'id' => $food->getId(),
            'title' => $food->getTitle(),
            'price' => $food->getPrice(),
            'updatedAt' => $food->getUpdatedAt()?->format('Y-m-d H:i:s')
        ], 200);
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
