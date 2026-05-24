<?php

namespace App\Cart;

interface CartInterface
{
    public function add(int $productId, int $quantity = 1): void;
    public function remove(int $productId): void;
    public function increment(int $productId): void;
    public function decrement(int $productId): void;
    public function getItems(): array;
    public function getTotal(): float;
    public function getCount(): int;
    public function clear(): void;
}
