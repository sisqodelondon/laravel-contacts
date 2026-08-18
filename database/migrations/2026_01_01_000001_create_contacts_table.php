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

        Schema::create($tableNames['contacts'], function (Blueprint $table) {
            $table->id();
            $table->numericMorphs('contactable');
            $table->string('firstname')->nullable();
            $table->string('lastname')->nullable();
            $table->string('company')->nullable();
            $table->string('job_title')->nullable();
            $table->date('birthday')->nullable();
            $table->text('notes')->nullable();
            $table->string('avatar')->nullable();
            $table->json('custom_fields')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['lastname', 'firstname']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(config('contacts.table_names.contacts'));
    }
};