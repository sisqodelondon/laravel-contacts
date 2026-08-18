<?php

declare(strict_types=1);

namespace SisQoDeLondon\LaravelContacts\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use SisQoDeLondon\LaravelContacts\Models\ContactGroup;

class ContactGroupFactory extends Factory
{
    protected $model = ContactGroup::class;

    public function definition(): array
    {
        $name = $this->faker->unique()->word();
        return [
            'name' => ucfirst($name),
            'slug' => Str::slug($name),
            'description' => $this->faker->sentence(),
        ];
    }
}