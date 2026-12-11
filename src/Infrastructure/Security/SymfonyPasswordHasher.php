<?php

namespace App\Infrastructure\Security;

use App\Domain\Contract\PasswordHasherInterface;
use App\Domain\Contract\UserInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;

final class SymfonyPasswordHasher implements PasswordHasherInterface
{
    public function __construct(
        private readonly UserPasswordHasherInterface $passwordHasher
    ) {
    }

    public function verify(
        UserInterface $user,
        string $plainPassword
    ): bool {
        if (!$user instanceof PasswordAuthenticatedUserInterface) {
            throw new \InvalidArgumentException(
                'User must implement PasswordAuthenticatedUserInterface.'
            );
        }

        return $this->passwordHasher->isPasswordValid(
            $user,
            $plainPassword
        );
    }
}
