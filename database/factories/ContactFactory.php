<?php

declare(strict_types=1);

namespace SisQoDeLondon\LaravelContacts\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use SisQoDeLondon\LaravelContacts\Models\Contact;
use SisQoDeLondon\LaravelContacts\Models\ContactAddress;
use SisQoDeLondon\LaravelContacts\Models\ContactEmail;
use SisQoDeLondon\LaravelContacts\Models\ContactPhone;

/**
 * @extends Factory<Contact>
 */
class ContactFactory extends Factory
{
    protected $model = Contact::class;

    public function definition(): array
    {
        return [
            'firstname' => $this->faker->firstName(),
            'lastname' => $this->faker->lastName(),
            'company' => $this->faker->company(),
            'job_title' => $this->faker->jobTitle(),
            'birthday' => $this->faker->optional()->date(),
            'notes' => $this->faker->optional()->sentence(),
            'custom_fields' => null,
        ];
    }

    /**
     * Attache automatiquement des emails, téléphones et adresses au contact créé.
     */
    public function withDetails(int $emailsCount = 2, int $phonesCount = 2, int $addressesCount = 1): static
    {
        return $this->afterCreating(function (Contact $contact) use ($emailsCount, $phonesCount, $addressesCount) {
            // 1. Génération des Emails (le 1er est défini comme principal)
            if ($emailsCount > 0) {
                ContactEmail::factory()
                    ->count($emailsCount)
                    ->sequence(fn ($sequence) => [
                        'is_primary' => $sequence->index === 0,
                        'label' => $sequence->index === 0 ? 'work' : 'personal',
                    ])
                    ->create(['contact_id' => $contact->id]);
            }

            // 2. Génération des Téléphones (le 1er est défini comme principal)
            if ($phonesCount > 0) {
                ContactPhone::factory()
                    ->count($phonesCount)
                    ->sequence(fn ($sequence) => [
                        'is_primary' => $sequence->index === 0,
                        'label' => $sequence->index === 0 ? 'mobile' : 'office',
                    ])
                    ->create(['contact_id' => $contact->id]);
            }

            // 3. Génération des Adresses (la 1ère est définie comme principale)
            if ($addressesCount > 0) {
                ContactAddress::factory()
                    ->count($addressesCount)
                    ->sequence(fn ($sequence) => [
                        'is_primary' => $sequence->index === 0,
                        'label' => $sequence->index === 0 ? 'office' : 'billing',
                    ])
                    ->create(['contact_id' => $contact->id]);
            }
        });
    }
}