<?php

namespace App\Security;

use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\RouterInterface;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Http\Authentication\AuthenticationSuccessHandlerInterface;

class LoginSuccessHandler implements AuthenticationSuccessHandlerInterface
{
    private RouterInterface $router;

    public function __construct(RouterInterface $router)
    {
        $this->router = $router;
    }

    public function onAuthenticationSuccess(Request $request, TokenInterface $token): RedirectResponse
    {
        $user = $token->getUser();
        
        // Check if user has ROLE_ADMIN (user_type = 'admin')
        if (in_array('ROLE_ADMIN', $user->getRoles(), true)) {
            // Redirect admin to admin dashboard
            return new RedirectResponse($this->router->generate('app_dashboard'));
        }
        
        // Check if user is a client (user_type = 'client')
        if (in_array('ROLE_CLIENT', $user->getRoles(), true)) {
            // Redirect client to client dashboard
            return new RedirectResponse($this->router->generate('app_client_dashboard'));
        }
    }
}