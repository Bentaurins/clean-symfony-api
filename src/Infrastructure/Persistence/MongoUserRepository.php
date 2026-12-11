<?php

namespace App\Infrastructure\Persistence;

use App\Document\User;
use App\Domain\Contract\UserInterface;
use App\Domain\Contract\UserRepositoryInterface;
use Doctrine\ODM\MongoDB\DocumentManager;

final class MongoUserRepository implements UserRepositoryInterface
{
    public function __construct(
        private readonly DocumentManager $documentManager
    ) {
    }

    public function findByEmail(string $email): ?UserInterface
    {
        return $this->documentManager
            ->getRepository(User::class)
            ->findOneBy(['email' => $email]);
    }

    public function saveAccessToken(
        string $userId,
        string $accessToken
    ): void {
        $user = $this->documentManager
            ->find(User::class, $userId);

        if (!$user instanceof User) {
            throw new \RuntimeException('User not found.');
        }

        $user->setAccessToken($accessToken);

        $this->documentManager->flush();
    }
}
