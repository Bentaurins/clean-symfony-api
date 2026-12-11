<?php

namespace App\Infrastructure\Security;

use App\Domain\Contract\TokenGeneratorInterface;
use Firebase\JWT\JWT;

final class JwtTokenGenerator implements TokenGeneratorInterface
{
    public function __construct(
        private readonly string $jwtSecret
    ) {
    }

    public function generate(string $userId): string
    {
        return JWT::encode(
            ['_id' => $userId],
            $this->jwtSecret,
            'HS256'
        );
    }
}
