<?php

namespace App\Controller;

use App\Application\UseCase\AuthenticateUser;
use App\Domain\Contract\UserInterface as DomainUserInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;

final class LoginController
{
    public function __construct(
        private readonly AuthenticateUser $authenticateUser
    ) {
    }

    #[Route('/api/login', name: 'api_login', methods: ['POST'])]
    public function login(
        #[CurrentUser] ?DomainUserInterface $user
    ): JsonResponse {
        if ($user === null) {
            return new JsonResponse(
                ['error' => 'Unauthorized'],
                401
            );
        }

        $accessToken = $this->authenticateUser->execute($user);

        return new JsonResponse(
            ['accessToken' => $accessToken],
            200
        );
    }
}
