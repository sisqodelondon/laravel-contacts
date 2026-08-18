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

        Schema::create($tableNames['contact_types'], function (Blueprint $table) {
            $table->id();
            $table->numericMorphs('typeable'); // Propriétaire du type (Customer, User, etc.)
            $table->string('name');
            $table->string('slug');
            $table->string('description')->nullable();
            $table->timestamps();

            $table->unique(['typeable_type', 'typeable_id', 'slug']);
        });

        Schema::create($tableNames['contact_type_contact'], function (Blueprint $table) use ($tableNames) {
            $table->foreignId('contact_id')->constrained($tableNames['contacts'])->cascadeOnDelete();
            $table->foreignId('contact_type_id')->constrained($tableNames['contact_types'])->cascadeOnDelete();
            $table->primary(['contact_id', 'contact_type_id']);
        });
    }

    public function down(): void
    {
        $tableNames = config('contacts.table_names');
        Schema::dropIfExists($tableNames['contact_type_contact']);
        Schema::dropIfExists($tableNames['contact_types']);
    }
};