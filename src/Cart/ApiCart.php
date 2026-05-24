<?php

namespace App\Cart;

class ApiCart implements CartInterface
{
    public function add(int $productId, int $quantity = 1): void { dd("API: Ajout produit $productId x $quantity"); }
    public function remove(int $productId): void { dd("API: Suppression produit $productId"); }
    public function increment(int $productId): void { dd("API: Incrément produit $productId"); }
    public function decrement(int $productId): void { dd("API: Décrément produit $productId"); }
    public function getItems(): array { dd("API: Récupération panier"); return []; }
    public function getTotal(): float { dd("API: Calcul total"); return 0; }
    public function getCount(): int { dd("API: Comptage articles"); return 0; }
    public function clear(): void { dd("API: Vidage panier"); }
}
