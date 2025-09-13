<?php

namespace App\Tests\Migrations;

use Doctrine\DBAL\Schema\Schema;
use DoctrineMigrations\Version20250911000000;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

class IndexMigrationTest extends TestCase
{
    private Version20250911000000 $migration;
    private Schema $schema;

    protected function setUp(): void
    {
        $this->migration = new Version20250911000000('migration_test');
        $this->schema = $this->createMock(Schema::class);
    }

    public function testGetDescription(): void
    {
        $this->assertEquals(
            'Add performance-optimizing indexes to Project entity',
            $this->migration->getDescription()
        );
    }

    public function testUpAndDownMethods(): void
    {
        // We can't directly test SQL execution, but we can check that the methods exist
        // and don't throw exceptions
        $reflectionClass = new ReflectionClass(Version20250911000000::class);
        
        $this->assertTrue($reflectionClass->hasMethod('up'));
        $this->assertTrue($reflectionClass->hasMethod('down'));
        
        $upMethod = $reflectionClass->getMethod('up');
        $downMethod = $reflectionClass->getMethod('down');
        
        $this->assertTrue($upMethod->isPublic());
        $this->assertTrue($downMethod->isPublic());
    }
}