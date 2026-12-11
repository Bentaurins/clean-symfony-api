<?php

namespace App\Tests\Unit;

use App\DTO\LoginRequest;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\Validation;
use Symfony\Component\Validator\Validator\ValidatorInterface;

final class LoginRequestTest extends TestCase
{
    private ValidatorInterface $validator;

    protected function setUp(): void
    {
        $this->validator = Validation::createValidatorBuilder()
            ->enableAttributeMapping()
            ->getValidator();
    }

    public function testEmailAusente(): void
    {
        $request = new LoginRequest([
            'password' => '123456',
        ]);

        $violations = $this->validator->validate($request);

        $this->assertCount(1, $violations);

        $this->assertSame(
            'MissingParamError: email',
            $violations[0]->getMessage()
        );
    }

    public function testEmailInvalido(): void
    {
        $request = new LoginRequest([
            'email' => 'emailinvalido',
            'password' => '123456',
        ]);

        $violations = $this->validator->validate($request);

        $this->assertCount(1, $violations);

        $this->assertSame(
            'InvalidParamError: email',
            $violations[0]->getMessage()
        );
    }

    public function testSenhaAusente(): void
    {
        $request = new LoginRequest([
            'email' => 'teste@exemplo.com',
        ]);

        $violations = $this->validator->validate($request);

        $this->assertCount(1, $violations);

        $this->assertSame(
            'MissingParamError: password',
            $violations[0]->getMessage()
        );
    }

    public function testDadosValidos(): void
    {
        $request = new LoginRequest([
            'email' => 'teste@exemplo.com',
            'password' => '123456',
        ]);

        $violations = $this->validator->validate($request);

        $this->assertCount(0, $violations);
    }
}
