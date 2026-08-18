<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $tableNames = config('contacts.table_names');

        Schema::create($tableNames['contact_emails'], function (Blueprint $table) use ($tableNames) {
            $table->id();
            $table->foreignId('contact_id')->constrained($tableNames['contacts'])->cascadeOnDelete();
            $table->string('email');
            $table->string('label')->default('work'); // main, work, personal
            $table->boolean('is_primary')->default(false);
            $table->timestamps();

            $table->index(['contact_id', 'is_primary']);
        });

        Schema::create($tableNames['contact_phones'], function (Blueprint $table) use ($tableNames) {
            $table->id();
            $table->foreignId('contact_id')->constrained($tableNames['contacts'])->cascadeOnDelete();
            $table->string('country_code', 8)->nullable();
            $table->string('number');
            $table->string('label')->default('mobile'); // mobile, work, home, fax
            $table->boolean('is_primary')->default(false);
            $table->timestamps();

            $table->index(['contact_id', 'is_primary']);
        });

        Schema::create($tableNames['contact_addresses'], function (Blueprint $table) use ($tableNames) {
            $table->id();
            $table->foreignId('contact_id')->constrained($tableNames['contacts'])->cascadeOnDelete();

            $table->string('street_address1')->nullable();
            $table->string('street_address2')->nullable();

            $table->string('state')->nullable();
            $table->string('city')->nullable();
            $table->string('zip')->nullable();
            $table->string('postal_code')->nullable();
            $table->string('country', 4)->nullable(); // Code ISO-2
            $table->string('label')->default('office'); // office, billing, shipping, home
            $table->geography('coordinates', 'point', config('contacts.srid'))->nullable();
            $table->boolean('is_primary')->default(false);
            $table->boolean('is_billing')->default(false);
            $table->boolean('is_shipping')->default(false);
            $table->timestamps();

            $table->index(['contact_id', 'is_primary']);
        });
    }

    public function down(): void
    {
        $tableNames = config('contacts.table_names');
        Schema::dropIfExists($tableNames['contact_addresses']);
        Schema::dropIfExists($tableNames['contact_phones']);
        Schema::dropIfExists($tableNames['contact_emails']);
    }
};