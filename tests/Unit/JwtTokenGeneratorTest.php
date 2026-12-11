<?php

namespace App\Tests\Unit;

use App\Infrastructure\Security\JwtTokenGenerator;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Firebase\JWT\SignatureInvalidException;
use PHPUnit\Framework\TestCase;

final class JwtTokenGeneratorTest extends TestCase
{
    private const SECRET =
        'chave-secreta-exclusiva-para-testes-jwt-2026';

    public function testGeraTokenValido(): void
    {
        $userId = '507f1f77bcf86cd799439011';

        $generator = new JwtTokenGenerator(self::SECRET);

        $token = $generator->generate($userId);

        $this->assertNotEmpty($token);

        $decoded = JWT::decode(
            $token,
            new Key(self::SECRET, 'HS256')
        );

        $this->assertSame($userId, $decoded->_id);
    }

    public function testTokenPossuiTresSegmentos(): void
    {
        $generator = new JwtTokenGenerator(self::SECRET);

        $token = $generator->generate(
            '507f1f77bcf86cd799439011'
        );

        $this->assertCount(3, explode('.', $token));
    }

    public function testRejeitaChaveIncorreta(): void
    {
        $generator = new JwtTokenGenerator(self::SECRET);

        $token = $generator->generate(
            '507f1f77bcf86cd799439011'
        );

        $this->expectException(
            SignatureInvalidException::class
        );

        JWT::decode(
            $token,
            new Key(
                'outra-chave-secreta-invalida-para-testes-2026',
                'HS256'
            )
        );
    }
}
