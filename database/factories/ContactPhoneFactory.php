<?php

declare(strict_types=1);

namespace SisQoDeLondon\LaravelContacts\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use SisQoDeLondon\LaravelContacts\Models\ContactPhone;

class ContactPhoneFactory extends Factory
{
    protected $model = ContactPhone::class;

    public function definition(): array
    {
        return [
            'country_code' => '+33',
            'number' => $this->faker->phoneNumber(),
            'label' => 'mobile',
            'is_primary' => false,
        ];
    }
}