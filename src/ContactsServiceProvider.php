<?php

declare(strict_types=1);

namespace SisQoDeLondon\LaravelContacts;

use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Relations\Relation;

final class ContactsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/contacts.php', 'contacts');
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/contacts.php' => config_path('contacts.php'),
            ], 'contacts-config');

            $this->publishes([
                __DIR__ . '/../database/migrations/' => database_path('migrations'),
            ], 'contacts-migrations');

            $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');
        }

        /* $morphMap = config('contacts.morph_map', []);
        if (! empty($morphMap)) {
            Relation::enforceMorphMap($morphMap);
        } */
    }
}