<?php

namespace App\Tests;

use App\Document\User;
use Doctrine\ODM\MongoDB\DocumentManager;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class DatabaseEnvironmentTest extends KernelTestCase
{
    public function testBancoDeDadosDeTestes(): void
    {
        self::bootKernel();

        $documentManager = static::getContainer()
            ->get(DocumentManager::class);

        $databaseName = $documentManager
            ->getDocumentDatabase(User::class)
            ->getDatabaseName();

        $this->assertSame(
            'clean_symfony_api_test',
            $databaseName
        );
    }
}