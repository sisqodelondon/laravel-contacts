<?php

declare(strict_types=1);

namespace SisQoDeLondon\LaravelContacts\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use SisQoDeLondon\LaravelContacts\Models\ContactEmail;

class ContactEmailFactory extends Factory
{
    protected $model = ContactEmail::class;

    public function definition(): array
    {
        return [
            'email' => $this->faker->safeEmail(),
            'label' => 'work',
            'is_primary' => false,
        ];
    }
}