<?php

namespace App\Tests;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use App\Document\User;
use Doctrine\ODM\MongoDB\DocumentManager;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class LoginIntegrationTest extends WebTestCase
{
    public function testLoginSemEmail(): void
    {
        $client = static::createClient();

        $client->request(
            'POST',
            '/api/login',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode([
                'password' => '123456',
            ])
        );

        $response = $client->getResponse();

        $this->assertSame(
            400,
            $response->getStatusCode()
        );

        $this->assertSame(
            ['error' => 'MissingParamError: email'],
            json_decode($response->getContent(), true)
        );
    }

public function testLoginComEmailInvalido(): void
{
    $client = static::createClient();

    $client->request(
        'POST',
        '/api/login',
        [],
        [],
        ['CONTENT_TYPE' => 'application/json'],
        json_encode([
            'email' => 'emailinvalido',
            'password' => '123456',
        ])
    );

    $response = $client->getResponse();

    $this->assertSame(
        400,
        $response->getStatusCode()
    );

    $this->assertSame(
        ['error' => 'InvalidParamError: email'],
        json_decode($response->getContent(), true)
    );
}


public function testLoginSemSenha(): void
{
    $client = static::createClient();

    $client->request(
        'POST',
        '/api/login',
        [],
        [],
        ['CONTENT_TYPE' => 'application/json'],
        json_encode([
            'email' => 'teste@exemplo.com',
        ])
    );

    $response = $client->getResponse();

    $this->assertSame(
        400,
        $response->getStatusCode()
    );

    $this->assertSame(
        ['error' => 'MissingParamError: password'],
        json_decode($response->getContent(), true)
    );
}

public function testLoginComUsuarioNaoCadastrado(): void
{
    $client = static::createClient();

    $client->request(
        'POST',
        '/api/login',
        [],
        [],
        ['CONTENT_TYPE' => 'application/json'],
        json_encode([
            'email' => 'naocadastrado-integracao@exemplo.com',
            'password' => '123456',
        ])
    );

    $response = $client->getResponse();

    $this->assertSame(
        401,
        $response->getStatusCode()
    );

    $this->assertSame(
        ['error' => 'Unauthorized'],
        json_decode($response->getContent(), true)
    );
}

public function testLoginComSenhaIncorreta(): void
{
    $client = static::createClient();

    $documentManager = static::getContainer()->get(DocumentManager::class);

    $databaseName = $documentManager
        ->getDocumentDatabase(User::class)
        ->getDatabaseName();

    $this->assertSame(
        'clean_symfony_api_test',
        $databaseName,
        'O teste não pode modificar outro banco de dados.'
    );

    $email = 'senha-incorreta-' . bin2hex(random_bytes(8)) . '@example.com';

    $user = new User();
    $user->setEmail($email);
    $user->setPassword(password_hash('123456', PASSWORD_BCRYPT));

    $documentManager->persist($user);
    $documentManager->flush();

    try {
        $client->request(
            'POST',
            '/api/login',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode([
                'email' => $email,
                'password' => 'senhaerrada',
            ])
        );

        $response = $client->getResponse();

        $this->assertSame(
            401,
            $response->getStatusCode()
        );

        $this->assertSame(
            ['error' => 'Unauthorized'],
            json_decode($response->getContent(), true)
        );

        $documentManager->refresh($user);

        $this->assertNull($user->getAccessToken());
    } finally {
        $documentManager->remove($user);
        $documentManager->flush();
    }
}
	

public function testLoginComCredenciaisValidas(): void
{
    $client = static::createClient();

    $documentManager = static::getContainer()->get(DocumentManager::class);

    $databaseName = $documentManager
        ->getDocumentDatabase(User::class)
        ->getDatabaseName();

    $this->assertSame(
        'clean_symfony_api_test',
        $databaseName,
        'O teste não pode modificar outro banco de dados.'
    );

    $email = 'login-valido-' . bin2hex(random_bytes(8)) . '@example.com';

    $user = new User();
    $user->setEmail($email);
    $user->setPassword(password_hash('123456', PASSWORD_BCRYPT));

    $documentManager->persist($user);
    $documentManager->flush();

    try {
        $client->request(
            'POST',
            '/api/login',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode([
                'email' => $email,
                'password' => '123456',
            ])
        );

        $response = $client->getResponse();

        $this->assertSame(200, $response->getStatusCode());

        $data = json_decode($response->getContent(), true);

        $this->assertIsArray($data);
        $this->assertArrayHasKey('accessToken', $data);
        $this->assertNotEmpty($data['accessToken']);

        $token = $data['accessToken'];

        $decoded = JWT::decode(
            $token,
            new Key(
                'chave-jwt-exclusiva-para-testes-symfony-2026',
                'HS256'
            )
        );

        $this->assertSame(
            (string) $user->getId(),
            $decoded->_id
        );

        $documentManager->refresh($user);

        $this->assertSame(
            $token,
            $user->getAccessToken()
        );
    } finally {
        $documentManager->remove($user);
        $documentManager->flush();
    }
}
}