<?php

namespace App\Cart;

use Symfony\Component\HttpFoundation\RequestStack;
use App\Repository\ProductRepository;

class SessionCart implements CartInterface
{
    private const CART_KEY = 'cart';
    private RequestStack $requestStack;
    private ProductRepository $productRepository;

    public function __construct(RequestStack $requestStack, ProductRepository $productRepository)
    {
        $this->requestStack = $requestStack;
        $this->productRepository = $productRepository;
    }

    private function getSession() { return $this->requestStack->getSession(); }
    private function getCart(): array { return $this->getSession()->get(self::CART_KEY, []); }
    private function saveCart(array $cart): void { $this->getSession()->set(self::CART_KEY, $cart); }

    public function add(int $productId, int $quantity = 1): void
    {
        $cart = $this->getCart();
        $cart[$productId] = ($cart[$productId] ?? 0) + $quantity;
        $this->saveCart($cart);
    }

    public function remove(int $productId): void
    {
        $cart = $this->getCart();
        unset($cart[$productId]);
        $this->saveCart($cart);
    }

    public function increment(int $productId): void
    {
        $cart = $this->getCart();
        if (isset($cart[$productId])) $cart[$productId]++;
        $this->saveCart($cart);
    }

    public function decrement(int $productId): void
    {
        $cart = $this->getCart();
        if (isset($cart[$productId])) {
            if ($cart[$productId] > 1) $cart[$productId]--;
            else unset($cart[$productId]);
        }
        $this->saveCart($cart);
    }

    public function getItems(): array
    {
        $items = [];
        foreach ($this->getCart() as $id => $qty) {
            $product = $this->productRepository->find($id);
            if ($product) $items[] = new CartItem($product, $qty);
        }
        return $items;
    }

    public function getTotal(): float
    {
        $total = 0;
        foreach ($this->getItems() as $item) $total += $item->getTotal();
        return $total;
    }

    public function getCount(): int { return array_sum($this->getCart()); }
    public function clear(): void { $this->saveCart([]); }
}
