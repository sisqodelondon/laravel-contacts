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

        Schema::create($tableNames['contact_groups'], function (Blueprint $table) {
            $table->id();
            $table->numericMorphs('groupable'); // Propriétaire du groupe
            $table->string('name');
            $table->string('slug');
            $table->text('description')->nullable();
            $table->boolean('is_system')->default(false); // Utilisé pour le groupe système "Favoris"
            $table->timestamps();

            $table->unique(['groupable_type', 'groupable_id', 'slug']);
        });

        Schema::create($tableNames['contact_group_contact'], function (Blueprint $table) use ($tableNames) {
            $table->foreignId('contact_id')->constrained($tableNames['contacts'])->cascadeOnDelete();
            $table->foreignId('contact_group_id')->constrained($tableNames['contact_groups'])->cascadeOnDelete();
            $table->primary(['contact_id', 'contact_group_id']);
        });
    }

    public function down(): void
    {
        $tableNames = config('contacts.table_names');
        Schema::dropIfExists($tableNames['contact_group_contact']);
        Schema::dropIfExists($tableNames['contact_groups']);
    }
};