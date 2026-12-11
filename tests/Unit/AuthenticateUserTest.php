<?php

namespace App\Tests\Unit;

use App\Application\UseCase\AuthenticateUser;
use App\Domain\Contract\UserInterface;
use App\Domain\Contract\UserRepositoryInterface;
use App\Domain\Contract\TokenGeneratorInterface;
use PHPUnit\Framework\TestCase;

final class AuthenticateUserTest extends TestCase
{
    public function testGeraEPersisteToken(): void
    {
        $userId = '507f1f77bcf86cd799439011';
        $accessToken = 'token-gerado-para-teste';

        $user = $this->createMock(UserInterface::class);

        $user->method('getId')
            ->willReturn($userId);

        $repository = $this->createMock(
            UserRepositoryInterface::class
        );

        $tokenGenerator = $this->createMock(
            TokenGeneratorInterface::class
        );

        $tokenGenerator->expects($this->once())
            ->method('generate')
            ->with($userId)
            ->willReturn($accessToken);

        $repository->expects($this->once())
            ->method('saveAccessToken')
            ->with($userId, $accessToken);

        $useCase = new AuthenticateUser(
            $repository,
            $tokenGenerator
        );

        $result = $useCase->execute($user);

        $this->assertSame($accessToken, $result);
    }
}
