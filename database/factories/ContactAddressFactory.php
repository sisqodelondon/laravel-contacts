<?php

declare(strict_types=1);

namespace SisQoDeLondon\LaravelContacts\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use SisQoDeLondon\LaravelContacts\Models\ContactAddress;

class ContactAddressFactory extends Factory
{
    protected $model = ContactAddress::class;

    public function definition(): array
    {
        return [
            'street' => $this->faker->streetAddress(),
            'city' => $this->faker->city(),
            'postal_code' => $this->faker->postcode(),
            'country' => 'FR',
            'label' => 'office',
            'is_primary' => false,
        ];
    }
}