<?php

namespace App\Controller;

use App\Service\AuthService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class AuthController extends AbstractController
{
    #[Route('/login', name: 'app_login')]
    public function login(Request $request, AuthService $auth): Response
    {
        if ($auth->isLoggedIn()) {
            return $this->redirectToRoute('app_profile');
        }

        $error = null;
        if ($request->isMethod('POST')) {
            $email = $request->request->get('email');
            $password = $request->request->get('password');
            
            if ($auth->login($email, $password)) {
                return $this->redirectToRoute('app_profile');
            }
            $error = 'Email ou mot de passe incorrect';
        }

        return $this->render('pages/login.html.twig', ['error' => $error]);
    }

    #[Route('/register', name: 'app_register')]
    public function register(Request $request, AuthService $auth): Response
    {
        if ($auth->isLoggedIn()) {
            return $this->redirectToRoute('app_profile');
        }

        $error = null;
        if ($request->isMethod('POST')) {
            $email = $request->request->get('email');
            $fullName = $request->request->get('fullName');
            $password = $request->request->get('password');
            $confirm = $request->request->get('confirm_password');

            if ($password !== $confirm) {
                $error = 'Les mots de passe ne correspondent pas';
            } elseif (strlen($password) < 6) {
                $error = 'Le mot de passe doit contenir au moins 6 caractères';
            } else {
                if ($auth->register($email, $fullName, $password)) {
                    return $this->redirectToRoute('app_profile');
                }
                $error = 'Erreur lors de l\'inscription';
            }
        }

        return $this->render('pages/register.html.twig', ['error' => $error]);
    }

    #[Route('/logout', name: 'app_logout')]
    public function logout(AuthService $auth): Response
    {
        $auth->logout();
        return $this->redirectToRoute('app_home');
    }
}
