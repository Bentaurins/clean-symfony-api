<?php

namespace App\Domain\Contract;

interface TokenGeneratorInterface
{
    public function generate(string $userId): string;
}
