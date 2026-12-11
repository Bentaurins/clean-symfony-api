<?php

namespace App\Tests\Unit;

use App\Document\User;
use App\Infrastructure\Security\SymfonyPasswordHasher;
use PHPUnit\Framework\TestCase;
use Symfony\Component\PasswordHasher\Hasher\PasswordHasherFactory;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasher;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;

final class SymfonyPasswordHasherTest extends TestCase
{
    private SymfonyPasswordHasher $passwordHasher;
    private User $user;

    protected function setUp(): void
    {
        $factory = new PasswordHasherFactory([
            PasswordAuthenticatedUserInterface::class => [
                'algorithm' => 'bcrypt',
                'cost' => 4,
            ],
        ]);

        $nativeHasher = new UserPasswordHasher($factory);

        $this->passwordHasher = new SymfonyPasswordHasher(
            $nativeHasher
        );

        $this->user = new User();
        $this->user->setEmail('teste@exemplo.com');

        $this->user->setPassword(
            $nativeHasher->hashPassword(
                $this->user,
                '123456'
            )
        );
    }

    public function testSenhaCorreta(): void
    {
        $this->assertTrue(
            $this->passwordHasher->verify(
                $this->user,
                '123456'
            )
        );
    }

    public function testSenhaIncorreta(): void
    {
        $this->assertFalse(
            $this->passwordHasher->verify(
                $this->user,
                'senhaerrada'
            )
        );
    }

    public function testSenhaVazia(): void
    {
        $this->assertFalse(
            $this->passwordHasher->verify(
                $this->user,
                ''
            )
        );
    }
}
