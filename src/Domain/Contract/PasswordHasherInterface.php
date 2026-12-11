<?php

namespace App\Domain\Contract;

interface PasswordHasherInterface
{
    public function verify(
        UserInterface $user,
        string $plainPassword
    ): bool;
}
