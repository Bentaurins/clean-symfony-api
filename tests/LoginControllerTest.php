<?php

namespace App\Tests;

use App\Controller\LoginController;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;

class LoginControllerTest extends TestCase
{
    public function testLoginSemEmail(): void
    {
        $request = new Request(
            content: json_encode([
                'password' => '123456',
            ])
        );

        $controller = new LoginController('segredo-apenas-para-teste');

        $documentManager = $this->createMock(
            \Doctrine\ODM\MongoDB\DocumentManager::class
        );

        $response = $controller->login($request, $documentManager);

        $this->assertSame(400, $response->getStatusCode());

        $this->assertSame(
            ['error' => 'MissingParamError: email'],
            json_decode($response->getContent(), true)
        );
    }

    
    public function testLoginComEmailInvalido(): void
    {
        $request = new Request(
            content: json_encode([
                'email' => 'emailinvalido',
                'password' => '123456',
            ])
        );

        $controller = new LoginController('segredo-apenas-para-teste');

        $documentManager = $this->createMock(
            \Doctrine\ODM\MongoDB\DocumentManager::class
        );

        $response = $controller->login($request, $documentManager);

        $this->assertSame(400, $response->getStatusCode());

        $this->assertSame(
            ['error' => 'InvalidParamError: email'],
            json_decode($response->getContent(), true)
        );
    }


    
    public function testLoginSemSenha(): void
    {
        $request = new Request(
            content: json_encode([
                'email' => 'teste@exemplo.com',
            ])
        );

        $controller = new LoginController('segredo-apenas-para-teste');

        $documentManager = $this->createMock(
            \Doctrine\ODM\MongoDB\DocumentManager::class
        );

        $response = $controller->login($request, $documentManager);

        $this->assertSame(400, $response->getStatusCode());

        $this->assertSame(
            ['error' => 'MissingParamError: password'],
            json_decode($response->getContent(), true)
        );
    }
    
    
    public function testLoginComUsuarioNaoCadastrado(): void
    {
        $request = new Request(
            content: json_encode([
                'email' => 'naocadastrado@exemplo.com',
                'password' => '123456',
            ])
        );

        $repository = $this->createMock(
            \Doctrine\Persistence\ObjectRepository::class
        );

        $repository->expects($this->once())
            ->method('findOneBy')
            ->with(['email' => 'naocadastrado@exemplo.com'])
            ->willReturn(null);

        $documentManager = $this->createMock(
            \Doctrine\ODM\MongoDB\DocumentManager::class
        );

        $documentManager->expects($this->once())
            ->method('getRepository')
            ->with(\App\Document\User::class)
            ->willReturn($repository);

        $controller = new LoginController('segredo-apenas-para-teste');

        $response = $controller->login($request, $documentManager);

        $this->assertSame(401, $response->getStatusCode());

        $this->assertSame(
            ['error' => 'Unauthorized'],
            json_decode($response->getContent(), true)
        );
    }

    
    public function testLoginComSenhaIncorreta(): void
    {
        $request = new Request(
            content: json_encode([
                'email' => 'teste@exemplo.com',
                'password' => 'senhaerrada',
            ])
        );

        $user = new \App\Document\User();
        $user->setEmail('teste@exemplo.com');
        $user->setPassword(
            password_hash('123456', PASSWORD_BCRYPT)
        );

        $repository = $this->createMock(
            \Doctrine\Persistence\ObjectRepository::class
        );

        $repository->expects($this->once())
            ->method('findOneBy')
            ->with(['email' => 'teste@exemplo.com'])
            ->willReturn($user);

        $documentManager = $this->createMock(
            \Doctrine\ODM\MongoDB\DocumentManager::class
        );

        $documentManager->expects($this->once())
            ->method('getRepository')
            ->with(\App\Document\User::class)
            ->willReturn($repository);

        $documentManager->expects($this->never())
            ->method('flush');

        $controller = new LoginController(
            'segredo-apenas-para-teste'
        );

        $response = $controller->login(
            $request,
            $documentManager
        );

        $this->assertSame(
            401,
            $response->getStatusCode()
        );

        $this->assertSame(
            ['error' => 'Unauthorized'],
            json_decode($response->getContent(), true)
        );

        $this->assertNull($user->getAccessToken());
    }

    
    public function testLoginComCredenciaisValidas(): void
    {
        $jwtSecret = 'chave-secreta-exclusiva-para-testes-automatizados-2026';
        $userId = '507f1f77bcf86cd799439011';

        $request = new Request(
            content: json_encode([
                'email' => 'teste@exemplo.com',
                'password' => '123456',
            ])
        );

        // Cria um usuário fictício.
        $user = new \App\Document\User();
        $user->setEmail('teste@exemplo.com');
        $user->setPassword(
            password_hash('123456', PASSWORD_BCRYPT)
        );

        // Simula o ID atribuído pelo MongoDB.
        $property = new \ReflectionProperty(
            \App\Document\User::class,
            'id'
        );
        $property->setValue($user, $userId);

        // Simula a consulta ao repositório.
        $repository = $this->createMock(
            \Doctrine\Persistence\ObjectRepository::class
        );

        $repository->expects($this->once())
            ->method('findOneBy')
            ->with(['email' => 'teste@exemplo.com'])
            ->willReturn($user);

        // Simula o gerenciador do MongoDB.
        $documentManager = $this->createMock(
            \Doctrine\ODM\MongoDB\DocumentManager::class
        );

        $documentManager->expects($this->once())
            ->method('getRepository')
            ->with(\App\Document\User::class)
            ->willReturn($repository);

        // Confirma que o controlador solicita a gravação.
        $documentManager->expects($this->once())
            ->method('flush');

        $controller = new LoginController($jwtSecret);

        $response = $controller->login(
            $request,
            $documentManager
        );

        // Verifica o código HTTP.
        $this->assertSame(200, $response->getStatusCode());

        // Verifica se o JWT foi retornado.
        $data = json_decode($response->getContent(), true);

        $this->assertArrayHasKey('accessToken', $data);
        $this->assertIsString($data['accessToken']);

        // Verifica a assinatura e o conteúdo do JWT.
        $decoded = \Firebase\JWT\JWT::decode(
            $data['accessToken'],
            new \Firebase\JWT\Key($jwtSecret, 'HS256')
        );

        $this->assertSame($userId, $decoded->_id);

        // Verifica se o token foi atribuído ao usuário.
        $this->assertSame(
            $data['accessToken'],
            $user->getAccessToken()
        );
    }




}
