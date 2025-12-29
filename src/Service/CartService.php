<?php

namespace App\Service;
use App\DTO\CartDTO;
use App\DTO\ProductDTO;
use App\Entity\Cart;
use App\Entity\Product;
use App\Repository\CartRepository;
use App\Repository\ProductRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Contracts\HttpClient\Exception\ClientExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\DecodingExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\RedirectionExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\ServerExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;

class CartService
{

    public function __construct(
        private readonly CartRepository $cartRepository,
        private readonly ProductRepository $productRepository,
        private readonly EntityManagerInterface $entityManager,
        private readonly CartJsonService $cartJsonService
    ) {
    }

    /**
     * @return array
     * @throws ClientExceptionInterface
     * @throws DecodingExceptionInterface
     * @throws RedirectionExceptionInterface
     * @throws ServerExceptionInterface
     * @throws TransportExceptionInterface
     */
    public function importCartsFromApi(): array
    {
        $apiCarts = $this->cartJsonService->fetchCarts();
        $importedCarts = [];
        $productsCache = [];

        foreach ($apiCarts as $apiCart) {
            $cart = $this->cartRepository->find($apiCart['id']);
            if (!$cart) {
                $cart = new Cart();
                $cart->setId($apiCart['id']);
            }
            $cart->setUserId((int) $apiCart['userId']);

            if (isset($apiCart['products']) && is_array($apiCart['products'])) {
                foreach ($apiCart['products'] as $apiProduct) {
                    $productId = $apiProduct['id'];
                    if (!isset($productsCache[$productId])) {
                        $product = $this->productRepository->find($productId);

                        if (!$product) {
                            $product = new Product();
                            $product->setId($productId);
                        }

                        $product->setTitle($apiProduct['title']);
                        $product->setPrice((float) $apiProduct['price']);

                        $this->entityManager->persist($product);
                        $productsCache[$productId] = $product;
                    }

                    $cart->addProduct($productsCache[$productId]);
                }
            }

            $this->entityManager->persist($cart);
            $importedCarts[] = $cart->getId();

        }

        $this->entityManager->flush();
        return [
            'success' => true,
            'imported_carts' => count($importedCarts),
            'cart_ids' => $importedCarts,
        ];

    }

    /**
     *
     * @param int $id
     * @return CartDTO|null
     */
    public function getCartById(int $id): ?CartDTO
    {
        $cart = $this->cartRepository->findWithProducts($id);

        if (!$cart) {
            return null;
        }

        return $this->mapCartToDTO($cart);
    }

    /**
     * @param Cart $cart
     * @return CartDTO
     */
    private function mapCartToDTO(Cart $cart): CartDTO
    {
        $cartDTO = new CartDTO();
        $cartDTO->setId($cart->getId());
        $cartDTO->setUserId($cart->getUserId());

        foreach ($cart->getProducts() as $product) {
            $productDTO = new ProductDTO();
            $productDTO->setId($product->getId());
            $productDTO->setTitle($product->getTitle());
            $productDTO->setPrice((float) $product->getPrice());

            $cartDTO->addProduct($productDTO);
        }

        return $cartDTO;
    }

}
