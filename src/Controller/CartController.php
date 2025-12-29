<?php

namespace App\Controller;

use App\Service\CartService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api', name: 'api')]
final class CartController extends AbstractController
{

    public function __construct(
        private readonly CartService $cartService
    ) {
    }
    #[Route('/carts/import', name: 'app_cart')]
    public function index(): JsonResponse
    {
        try {
            $result = $this->cartService->importCartsFromApi();

            return $this->json($result, Response::HTTP_CREATED);
        } catch (\Exception $e) {
            return $this->json([
                'success' => false,
                'error' => $e->getMessage(),
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    #[Route('/carts/{id}', name: 'carts_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        $cartDTO = $this->cartService->getCartById($id);

        if (!$cartDTO) {
            return $this->json([
                'error' => 'Cart not found',
            ], Response::HTTP_NOT_FOUND);
        }

        return $this->json($cartDTO->toArray());
    }
}
