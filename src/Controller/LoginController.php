<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use App\Document\User;
use Doctrine\ODM\MongoDB\DocumentManager;
use Firebase\JWT\JWT;

class LoginController
{
    public function __construct(
        private readonly string $jwtSecret
    ) {
    }

    #[Route('/api/login', name: 'api_login', methods: ['POST'])]
    public function login(Request $request,DocumentManager $documentManager): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $data = is_array($data) ? $data : [];

        $email = $data['email'] ?? null;
        $password = $data['password'] ?? null;

        if (!is_string($email) || trim($email) === '') {
            return new JsonResponse([
                'error' => 'MissingParamError: email'
            ], 400);
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return new JsonResponse([
                'error' => 'InvalidParamError: email'
            ], 400);
        }

        if (!is_string($password) || trim($password) === '') {
            return new JsonResponse([
                'error' => 'MissingParamError: password'
            ], 400);
        }

        // A consulta ao MongoDB e a autenticação serão
        // implementadas na próxima etapa.
        $user = $documentManager
        ->getRepository(User::class)
        ->findOneBy(['email' => $email]);

        if (!$user || !password_verify($password, $user->getPassword())) {
            return new JsonResponse([
                'error' => 'Unauthorized'
            ], 401);
        }

        // Retorno temporário até implementarmos o JWT.
        $accessToken = JWT::encode(
            ['_id' => (string) $user->getId()],
            $this->jwtSecret,
            'HS256'
        );

        $user->setAccessToken($accessToken);
        $documentManager->flush();

        return new JsonResponse([
            'accessToken' => $accessToken
        ], 200);
            }
}
