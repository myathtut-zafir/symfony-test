<?php

namespace App\Controller;

use App\Entity\Product;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class TestApiController extends AbstractController
{
    #[Route('/test/api', name: 'app_test_api')]
    public function index(): JsonResponse
    {
        return $this->json([
            'message' => 'Welcome to your new controller!',
            'path' => 'src/Controller/TestApiController.php',
        ]);
    }

    #[Route('/test/api/store', name: 'app_test_api_store', methods: ['POST'])]
    public function store(Request $request, EntityManagerInterface $entityManager): JsonResponse
    {
        $decodeData = json_decode($request->getContent());
        $product = new Product();
        $product->setName($decodeData->name);
        $entityManager->persist($product);
        $entityManager->flush();
        return $this->json(["save"=>"success"]);
    }
}
