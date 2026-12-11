<?php

namespace App\Domain\Contract;

interface UserRepositoryInterface
{
    public function findByEmail(string $email): ?UserInterface;

    public function saveAccessToken(
        string $userId,
        string $accessToken
    ): void;
}
