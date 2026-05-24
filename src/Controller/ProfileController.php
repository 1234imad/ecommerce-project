<?php

namespace App\Controller;

use App\Service\AuthService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Response;

class ProfileController extends AbstractController
{
    #[Route('/profile', name: 'app_profile')]
    public function index(AuthService $auth): Response
    {
        if (!$auth->isLoggedIn()) {
            return $this->redirectToRoute('app_login');
        }

        $user = $auth->getUser();

        return $this->render('pages/profile.html.twig', [
            'user' => $user
        ]);
    }
}
