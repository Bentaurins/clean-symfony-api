<?php

namespace App\Security;

use App\Domain\Contract\PasswordHasherInterface;
use App\Domain\Contract\UserInterface as DomainUserInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Exception\AuthenticationException;
use Symfony\Component\Security\Http\Authenticator\AbstractAuthenticator;
use Symfony\Component\Security\Http\Authenticator\Passport\Passport;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\UserBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Credentials\CustomCredentials;

final class LoginAuthenticator extends AbstractAuthenticator
{
    public function __construct(
        private readonly PasswordHasherInterface $passwordHasher
    ) {
    }

    public function supports(Request $request): ?bool
    {
        return $request->isMethod('POST')
            && $request->getPathInfo() === '/api/login';
    }

    public function authenticate(Request $request): Passport
    {
        $data = $request->attributes->get('login_data');

        return new Passport(
            new UserBadge($data['email']),
            new CustomCredentials(
                function (string $credentials, $user): bool {
                    return $user instanceof DomainUserInterface
                        && $this->passwordHasher->verify(
                            $user,
                            $credentials
                        );
                },
                $data['password']
            )
        );
    }

    public function onAuthenticationSuccess(
        Request $request,
        TokenInterface $token,
        string $firewallName
    ): ?Response {
        return null;
    }

    public function onAuthenticationFailure(
        Request $request,
        AuthenticationException $exception
    ): ?Response {
        return new JsonResponse(
            ['error' => 'Unauthorized'],
            401
        );
    }
}
