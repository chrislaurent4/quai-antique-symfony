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
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;


#[Route('/api/restaurant', name: 'app_api_restaurant_')]
class RestaurantController extends AbstractController
{
    private RestaurantRepository $restaurantRepository;
    private EntityManagerInterface $entityManager;
    private SerializerInterface $serializer;

    public function __construct(
        RestaurantRepository $restaurantRepository,
        EntityManagerInterface $entityManager,
        SerializerInterface $serializer
    ) {
        $this->restaurantRepository = $restaurantRepository;
        $this->entityManager = $entityManager;
        $this->serializer = $serializer;
    }

  #[Route('', name: 'new', methods: ['POST'])]
    public function new(Request $request): JsonResponse
    {
        try {
            $restaurant = $this->serializer->deserialize(
                $request->getContent(),
                Restaurant::class,
                'json',
                [
                    'groups' => ['restaurant:write'],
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
            trim($restaurant->getName() ?? '') === '' ||
            mb_strlen($restaurant->getName()) > 32 ||
            trim($restaurant->getDescription() ?? '') === '' ||
            empty($restaurant->getAmOpeningTime()) ||
            empty($restaurant->getPmOpeningTime()) ||
            $restaurant->getMaxGuest() === null ||
            $restaurant->getMaxGuest() < 1 ||
            $restaurant->getMaxGuest() > 32767
        ) {
            return $this->json([
                'message' => 'Champs obligatoires manquants ou invalides.'
            ], 422);
        }

        // Génération des données système
        $restaurant->setUuid(Uuid::v4()->toRfc4122());
        $restaurant->setCreatedAt(new DateTimeImmutable());

        // Enregistrement en base de données
        $this->entityManager->persist($restaurant);

        try {
            $this->entityManager->flush();
        } catch (\Doctrine\DBAL\Exception\UniqueConstraintViolationException $e) {
            return $this->json([
                'message' => 'Un restaurant avec ce nom ou cet UUID existe déjà.'
            ], 409);
        }

        // Sérialisation du restaurant créé
        $jsonContent = $this->serializer->serialize(
            $restaurant,
            'json',
            [
                'groups' => ['restaurant:read'],
                'datetime_format' => 'Y-m-d H:i:s'
            ]
        );

        // Génération de l'URL du restaurant
        $location = $this->generateUrl(
            'app_api_restaurant_show',
            ['id' => $restaurant->getId()],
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
        $restaurant = $this->restaurantRepository->find($id);

        if (!$restaurant) {
            return $this->json([
                'message' => 'Restaurant introuvable'
            ], 404);
        }

     $jsonContent = $this->serializer->serialize(
            $restaurant,
            'json',
            [
                'groups' => ['restaurant:read'],
                'datetime_format' => 'Y-m-d H:i:s'
            ]
        );

        return new JsonResponse($jsonContent, 200, [], true);  
        }  
     
    #[Route('/{id}', name: 'edit', methods: ['PUT'], requirements: ['id' => '\d+'])]
    public function edit(int $id, Request $request): JsonResponse
    {
        $restaurant = $this->restaurantRepository->find($id);

        if (!$restaurant) {
            return $this->json([
                'message' => 'Restaurant introuvable'
            ], 404);
        }

        
        try {
            $this->serializer->deserialize(
                $request->getContent(),
                Restaurant::class,
                'json',
                [
                    'groups' => ['restaurant:write'],
                    'object_to_populate' => $restaurant,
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
            trim($restaurant->getName() ?? '') === '' ||
            mb_strlen($restaurant->getName()) > 32 ||
            trim($restaurant->getDescription() ?? '') === '' ||
            empty($restaurant->getAmOpeningTime()) ||
            empty($restaurant->getPmOpeningTime()) ||
            $restaurant->getMaxGuest() === null ||
            $restaurant->getMaxGuest() < 1 ||
            $restaurant->getMaxGuest() > 32767
        ) {
            return $this->json([
                'message' => 'Champs obligatoires manquants ou invalides.'
            ], 422);
        }

        $restaurant->setUpdatedAt(new DateTimeImmutable());

        try {
            $this->entityManager->flush();
        } catch (\Doctrine\DBAL\Exception\UniqueConstraintViolationException $e) {
            return $this->json([
                'message' => 'Ce nom de restaurant existe déjà.'
            ], 409);
        }

          $jsonContent = $this->serializer->serialize(
            $restaurant,
            'json',
            [
                'groups' => ['restaurant:read'],
                'datetime_format' => 'Y-m-d H:i:s'
            ]
        );

        return new JsonResponse($jsonContent, 200, [], true);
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
