<?php

namespace App\Tests;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class LoginPageTest extends WebTestCase
{
    public function testPaginaDeLoginCarregaCorretamente(): void
    {
        $client = static::createClient();

        $crawler = $client->request('GET', '/login');

        // Verifica se a página responde com HTTP 200.
        $this->assertResponseIsSuccessful();

        // Verifica o campo de e-mail.
        $this->assertCount(
            1,
            $crawler->filterXPath('//input[@type="email"]')
        );

        // Verifica o campo de senha.
        $this->assertCount(
            1,
            $crawler->filterXPath('//input[@type="password"]')
        );

        // Verifica o botão de envio.
        $this->assertCount(
            1,
            $crawler->filterXPath('//button[@type="submit"]')
        );
    }
}
