<?php

namespace App\Domain\Contract;

interface UserInterface
{
    public function getId(): ?string;

    public function getEmail(): string;

    public function getPassword(): string;
}
