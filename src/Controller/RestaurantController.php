<?php

namespace App\Controller;

use App\Entity\Restaurant;
use App\Repository\RestaurantRepository;
use DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Uid\Uuid;
#[Route('/api/restaurant', name: 'app_api_restaurant_')]
class RestaurantController extends AbstractController
{
    private RestaurantRepository $restaurantRepository;
    private EntityManagerInterface $entityManager;

    public function __construct(RestaurantRepository $restaurantRepository, EntityManagerInterface $entityManager)
    {
        $this->restaurantRepository = $restaurantRepository;
        $this->entityManager = $entityManager;
    }

    #[Route('', name: 'new', methods: ['POST'])]
    public function new(): JsonResponse
    {
        $restaurant = new Restaurant();

        $restaurant->setUuid(Uuid::v4()->toRfc4122());
        $restaurant->setName('Quai Antique');
        $restaurant->setDescription('Restaurant gastronomique savoyard');
        $restaurant->setAmOpeningTime(['12:00', '14:00']);
        $restaurant->setPmOpeningTime(['19:00', '22:00']);
        $restaurant->setMaxGuest(50);
        $restaurant->setCreatedAt(new DateTimeImmutable());

        $this->entityManager->persist($restaurant);

        try {
            $this->entityManager->flush();
        } catch (\Doctrine\DBAL\Exception\UniqueConstraintViolationException $e) {
            return $this->json([
                'message' => 'Un restaurant avec ce nom ou cet UUID existe déjà.'
            ], 409);
        }

        return $this->json([
            'message' => 'Restaurant créé avec succès',
            'id' => $restaurant->getId(),
            'uuid' => $restaurant->getUuid(),
            'name' => $restaurant->getName()
        ], 201);

    }

   #[Route('/{id}', name: 'show', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function show(int $id): JsonResponse
     {
        $restaurant = $this->restaurantRepository->find($id);

        if (!$restaurant) {
            return $this->json([
                'message' => 'Restaurant introuvable'
            ], 404);
        }

        return $this->json([
            'id' => $restaurant->getId(),
            'uuid' => $restaurant->getUuid(),
            'name' => $restaurant->getName(),
            'description' => $restaurant->getDescription(),
            'amOpeningTime' => $restaurant->getAmOpeningTime(),
            'pmOpeningTime' => $restaurant->getPmOpeningTime(),
            'maxGuest' => $restaurant->getMaxGuest(),
            'createdAt' => $restaurant->getCreatedAt()?->format('Y-m-d H:i:s'),
            'updatedAt' => $restaurant->getUpdatedAt()?->format('Y-m-d H:i:s')
        ], 200);
    }
    
    #[Route('/{id}', name: 'edit', methods: ['PUT'], requirements: ['id' => '\d+'])]
    public function edit(int $id): JsonResponse
    {
        $restaurant = $this->restaurantRepository->find($id);

        if (!$restaurant) {
            return $this->json([
                'message' => 'Restaurant introuvable'
            ], 404);
        }

        $restaurant->setName('Le Quai Antique');
        $restaurant->setMaxGuest(60);
        $restaurant->setUpdatedAt(new DateTimeImmutable());

        try {
            $this->entityManager->flush();
        } catch (\Doctrine\DBAL\Exception\UniqueConstraintViolationException $e) {
            return $this->json([
                'message' => 'Ce nom de restaurant existe déjà.'
            ], 409);
        }

        return $this->json([
            'message' => 'Restaurant modifié avec succès',
            'id' => $restaurant->getId(),
            'name' => $restaurant->getName(),
            'maxGuest' => $restaurant->getMaxGuest(),
            'updatedAt' => $restaurant->getUpdatedAt()?->format('Y-m-d H:i:s')
        ], 200);
    }

     #[Route('/{id}', name: 'delete', methods: ['DELETE'], requirements: ['id' => '\d+'])]
    public function delete(int $id): JsonResponse
    {
          $restaurant = $this->restaurantRepository->find($id);

        if (!$restaurant) {
            return $this->json([
                'message' => 'Restaurant introuvable'
            ], 404);
        }

        $this->entityManager->remove($restaurant);
        $this->entityManager->flush();

        return $this->json([
            'message' => 'Restaurant supprimé avec succès',
            'id' => $id
        ], 200);
    }
}
