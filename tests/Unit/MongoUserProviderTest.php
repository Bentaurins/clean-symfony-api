<?php

namespace App\Tests\Unit;

use App\Document\User;
use App\Domain\Contract\UserRepositoryInterface;
use App\Security\MongoUserProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Security\Core\Exception\UserNotFoundException;

final class MongoUserProviderTest extends TestCase
{
    public function testRecuperaUsuarioExistente(): void
    {
        $email = 'teste@exemplo.com';

        $user = new User();
        $user->setEmail($email);

        $repository = $this->createMock(
            UserRepositoryInterface::class
        );

        $repository->expects($this->once())
            ->method('findByEmail')
            ->with($email)
            ->willReturn($user);

        $provider = new MongoUserProvider($repository);

        $result = $provider->loadUserByIdentifier($email);

        $this->assertSame($user, $result);
    }

    public function testUsuarioInexistente(): void
    {
        $email = 'inexistente@exemplo.com';

        $repository = $this->createMock(
            UserRepositoryInterface::class
        );

        $repository->expects($this->once())
            ->method('findByEmail')
            ->with($email)
            ->willReturn(null);

        $provider = new MongoUserProvider($repository);

        $this->expectException(UserNotFoundException::class);

        $provider->loadUserByIdentifier($email);
    }

    public function testClasseSuportada(): void
    {
        $repository = $this->createMock(
            UserRepositoryInterface::class
        );

        $provider = new MongoUserProvider($repository);

        $this->assertTrue(
            $provider->supportsClass(User::class)
        );

        $this->assertFalse(
            $provider->supportsClass(\stdClass::class)
        );
    }
}
