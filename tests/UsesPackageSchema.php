<?php

declare(strict_types=1);

namespace SisQoDeLondon\LaravelContacts\Tests;

use Illuminate\Support\Facades\Schema;

trait UsesPackageSchema
{
    protected function setUpTestTables(): void
    {
        Schema::create('users', function ($table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('customers', function ($table) {
            $table->id();
            $table->string('company_name');
            $table->timestamps();
        });
    }
}