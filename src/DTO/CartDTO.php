<?php

namespace App\DTO;

class CartDTO
{
    private ?int $id = null;
    private ?int $userId = null;
    private array $products = [];

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): self
    {
        $this->id = $id;
        return $this;
    }

    public function getUserId(): ?int
    {
        return $this->userId;
    }

    public function setUserId(?int $userId): self
    {
        $this->userId = $userId;
        return $this;
    }

    public function getProducts(): array
    {
        return $this->products;
    }

    public function setProducts(array $products): self
    {
        $this->products = $products;
        return $this;
    }

    public function addProduct(ProductDTO $product): self
    {
        $this->products[] = $product;
        return $this;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'userId' => $this->userId,
            'products' => array_map(fn(ProductDTO $p) => $p->toArray(), $this->products),
        ];
    }
}
