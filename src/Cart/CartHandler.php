<?php

namespace App\Cart;

class CartHandler
{
    private CartInterface $cart;

    public function __construct(CartInterface $cart)
    {
        $this->cart = $cart;
    }

    public function add(int $productId, int $quantity = 1): void { $this->cart->add($productId, $quantity); }
    public function remove(int $productId): void { $this->cart->remove($productId); }
    public function increment(int $productId): void { $this->cart->increment($productId); }
    public function decrement(int $productId): void { $this->cart->decrement($productId); }
    public function getItems(): array { return $this->cart->getItems(); }
    public function getTotal(): float { return $this->cart->getTotal(); }
    public function getCount(): int { return $this->cart->getCount(); }
    public function clear(): void { $this->cart->clear(); }
}
