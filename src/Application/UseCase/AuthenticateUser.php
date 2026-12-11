<?php

namespace App\Application\UseCase;

use App\Domain\Contract\UserInterface;
use App\Domain\Contract\UserRepositoryInterface;
use App\Domain\Contract\TokenGeneratorInterface;

final class AuthenticateUser
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
        private readonly TokenGeneratorInterface $tokenGenerator
    ) {
    }

    public function execute(UserInterface $user): string
    {
        $userId = $user->getId();

        if ($userId === null || $userId === '') {
            throw new \LogicException(
                'Authenticated user must have an ID.'
            );
        }

        $accessToken = $this->tokenGenerator
            ->generate($userId);

        $this->userRepository->saveAccessToken(
            $userId,
            $accessToken
        );

        return $accessToken;
    }
}
