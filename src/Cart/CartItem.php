<?php

namespace App\Cart;

use App\Entity\Product;

class CartItem
{
    private Product $product;
    private int $quantity;

    public function __construct(Product $product, int $quantity = 1)
    {
        $this->product = $product;
        $this->quantity = $quantity;
    }

    public function getProduct(): Product { return $this->product; }
    public function getQuantity(): int { return $this->quantity; }
    public function setQuantity(int $quantity): self { $this->quantity = $quantity; return $this; }
    public function increment(): self { $this->quantity++; return $this; }
    public function decrement(): self { if ($this->quantity > 1) $this->quantity--; return $this; }
    public function getTotal(): float { return $this->product->getPrice() * $this->quantity; }
}
