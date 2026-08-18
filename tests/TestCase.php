<?php

declare(strict_types=1);

namespace SisQoDeLondon\LaravelContacts\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use SisQoDeLondon\LaravelContacts\ContactsServiceProvider;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            ContactsServiceProvider::class,
        ];
    }

    protected function getEnvironmentSetUp($app): void
    {
        config()->set('database.default', 'testing');
        config()->set('database.connections.testing', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
        ]);
    }

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');
        $this->loadLaravelMigrations();
    }
}

// Entités de test fictives
class DummyUser extends \Illuminate\Database\Eloquent\Model implements \SisQoDeLondon\LaravelContacts\Contracts\ContactableInterface
{
    use \SisQoDeLondon\LaravelContacts\Traits\HasContacts;
    protected $table = 'users';
    protected $guarded = [];
}

class DummyCustomer extends \Illuminate\Database\Eloquent\Model implements \SisQoDeLondon\LaravelContacts\Contracts\ContactableInterface
{
    use \SisQoDeLondon\LaravelContacts\Traits\HasContacts;
    protected $table = 'customers';
    protected $guarded = [];
}