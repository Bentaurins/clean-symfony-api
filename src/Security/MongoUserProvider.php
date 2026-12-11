<?php

namespace App\Security;

use App\Document\User;
use App\Domain\Contract\UserRepositoryInterface;
use Symfony\Component\Security\Core\Exception\UserNotFoundException;
use Symfony\Component\Security\Core\Exception\UnsupportedUserException;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\UserProviderInterface;

final class MongoUserProvider implements UserProviderInterface
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository
    ) {
    }

    public function loadUserByIdentifier(
        string $identifier
    ): UserInterface {
        $user = $this->userRepository
            ->findByEmail($identifier);

        if (!$user instanceof User) {
            $exception = new UserNotFoundException();
            $exception->setUserIdentifier($identifier);

            throw $exception;
        }

        return $user;
    }

    public function refreshUser(
        UserInterface $user
    ): UserInterface {
        if (!$user instanceof User) {
            throw new UnsupportedUserException(
                'Unsupported user class.'
            );
        }

        return $this->loadUserByIdentifier(
            $user->getUserIdentifier()
        );
    }

    public function supportsClass(string $class): bool
    {
        return is_a($class, User::class, true);
    }
}
