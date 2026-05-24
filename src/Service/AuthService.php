<?php

namespace App\Service;

use Symfony\Component\HttpFoundation\RequestStack;

class AuthService
{
    private RequestStack $requestStack;

    public function __construct(RequestStack $requestStack)
    {
        $this->requestStack = $requestStack;
    }

    private function getSession()
    {
        return $this->requestStack->getSession();
    }

    public function login(string $email, string $password): bool
    {
        // Pour la démo, email: demo@example.com, password: demo123
        if ($email === 'demo@example.com' && $password === 'demo123') {
            $this->getSession()->set('user', [
                'id' => 1,
                'email' => $email,
                'fullName' => 'Demo User',
                'phone' => '+33 6 12 34 56 78',
                'address' => '123 Rue de Paris, 75001 Paris'
            ]);
            return true;
        }
        return false;
    }

    public function register(string $email, string $fullName, string $password): bool
    {
        // Pour la démo, on accepte toutes les inscriptions
        $this->getSession()->set('user', [
            'id' => rand(1, 1000),
            'email' => $email,
            'fullName' => $fullName,
            'phone' => '',
            'address' => ''
        ]);
        return true;
    }

    public function logout(): void
    {
        $this->getSession()->remove('user');
    }

    public function isLoggedIn(): bool
    {
        return $this->getSession()->has('user');
    }

    public function getUser(): ?array
    {
        return $this->getSession()->get('user');
    }
}
