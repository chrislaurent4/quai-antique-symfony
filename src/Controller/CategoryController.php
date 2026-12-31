<?php

namespace App\Controller;

use App\Entity\Category;
use App\Repository\CategoryRepository;
use DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Uid\Uuid;    
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
#[Route('/api/category', name: 'app_api_category_')]
class CategoryController extends AbstractController
{
    private CategoryRepository $categoryRepository;
    private EntityManagerInterface $entityManager;

    public function __construct(
        CategoryRepository $categoryRepository,
        EntityManagerInterface $entityManager
    )
    {
        $this->categoryRepository = $categoryRepository;
        $this->entityManager = $entityManager;
    } 

    #[Route('', name: 'new', methods: ['POST'])]
    public function new(): JsonResponse
    {
        $category = new Category();
        $category->setUuid(Uuid::v4()->toRfc4122());
        $category->setTitle('Plats principaux');
        $category->setCreatedAt(new DateTimeImmutable());

        $this->entityManager->persist($category);

        try {
            $this->entityManager->flush();
        } catch (\Doctrine\DBAL\Exception\UniqueConstraintViolationException $e) {
            return $this->json([
                'message' => 'Une catégorie avec ce titre ou cet UUID existe déjà.'
            ], 409);
        }

        return $this->json([
            'message' => 'Catégorie créée avec succès',
            'id' => $category->getId(),
            'uuid' => $category->getUuid(),
            'title' => $category->getTitle()
        ], 201);
    }

    #[Route('/{id}', name: 'show', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function show(int $id): JsonResponse
    {
        $category = $this->categoryRepository->find($id);

        if (!$category) {
            return $this->json([
                'message' => 'Catégorie introuvable'
            ], 404);
        }

        return $this->json([
            'id' => $category->getId(),
            'uuid' => $category->getUuid(),
            'title' => $category->getTitle(),
            'createdAt' => $category->getCreatedAt()?->format('Y-m-d H:i:s'),
            'updatedAt' => $category->getUpdatedAt()?->format('Y-m-d H:i:s')
        ], 200);
    }

    #[Route('/{id}', name: 'edit', methods: ['PUT'], requirements: ['id' => '\d+'])]
    public function edit(int $id): JsonResponse
    {
         $category = $this->categoryRepository->find($id);

        if (!$category) {
            return $this->json([
                'message' => 'Catégorie introuvable'
            ], 404);
        }

        $category->setTitle('Plats de résistance');
        $category->setUpdatedAt(new DateTimeImmutable());

        try {
            $this->entityManager->flush();
        } catch (\Doctrine\DBAL\Exception\UniqueConstraintViolationException $e) {
            return $this->json([
                'message' => 'Ce titre de catégorie existe déjà.'
            ], 409);
        }

        return $this->json([
            'message' => 'Catégorie modifiée avec succès',
            'id' => $category->getId(),
            'title' => $category->getTitle(),
            'updatedAt' => $category->getUpdatedAt()?->format('Y-m-d H:i:s')
        ], 200);
    }

    #[Route('/{id}', name: 'delete', methods: ['DELETE'], requirements: ['id' => '\d+'])]
    public function delete(int $id): JsonResponse
    {
        $category = $this->categoryRepository->find($id);

        if (!$category) {
            return $this->json([
                'message' => 'Catégorie introuvable'
            ], 404);
        }

        $this->entityManager->remove($category);
        $this->entityManager->flush();

        return $this->json([
            'message' => 'Catégorie supprimée avec succès',
            'id' => $id
        ], 200);
    }
}
