<?php

namespace App\DTO;

use Symfony\Component\Validator\Constraints as Assert;

final class LoginRequest
{
    #[Assert\Sequentially([
        new Assert\NotBlank(
            message: 'MissingParamError: email',
            normalizer: 'trim'
        ),
        new Assert\Email(
            message: 'InvalidParamError: email'
        )
    ])]
    public string $email;

    #[Assert\NotBlank(
        message: 'MissingParamError: password',
        normalizer: 'trim'
    )]
    public string $password;

    public function __construct(array $data)
    {
        $this->email = is_string($data['email'] ?? null)
            ? $data['email']
            : '';

        $this->password = is_string($data['password'] ?? null)
            ? $data['password']
            : '';
    }
}
