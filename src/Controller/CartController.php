<?php

namespace App\Controller;

use App\Cart\CartHandler;
use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class CartController extends AbstractController
{
    #[Route('/cart', name: 'app_cart')]
    public function index(CartHandler $cartHandler): Response
    {
        return $this->render('pages/cart.html.twig', [
            'items' => $cartHandler->getItems(),
            'total' => $cartHandler->getTotal(),
            'count' => $cartHandler->getCount()
        ]);
    }

    #[Route('/cart/add/{id}', name: 'app_cart_add')]
    public function add(int $id, CartHandler $cartHandler): Response
    {
        $cartHandler->add($id);
        return $this->redirectToRoute('app_cart');
    }

    #[Route('/cart/increment/{id}', name: 'app_cart_increment')]
    public function increment(int $id, CartHandler $cartHandler): Response
    {
        $cartHandler->increment($id);
        return $this->redirectToRoute('app_cart');
    }

    #[Route('/cart/decrement/{id}', name: 'app_cart_decrement')]
    public function decrement(int $id, CartHandler $cartHandler): Response
    {
        $cartHandler->decrement($id);
        return $this->redirectToRoute('app_cart');
    }

    #[Route('/cart/remove/{id}', name: 'app_cart_remove')]
    public function remove(int $id, CartHandler $cartHandler): Response
    {
        $cartHandler->remove($id);
        return $this->redirectToRoute('app_cart');
    }

    #[Route('/cart/clear', name: 'app_cart_clear')]
    public function clear(CartHandler $cartHandler): Response
    {
        $cartHandler->clear();
        return $this->redirectToRoute('app_cart');
    }
}
