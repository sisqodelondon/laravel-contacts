<?php

declare(strict_types=1);

namespace SisQoDeLondon\LaravelContacts\Actions;

use Illuminate\Support\Facades\DB;
use SisQoDeLondon\LaravelContacts\Models\Contact;
use SisQoDeLondon\LaravelContacts\Models\ContactPhone;

final class AddContactPhoneAction
{
    public function execute(Contact $contact, string $number, ?string $countryCode = null, string $label = 'mobile', bool $isPrimary = false): ContactPhone
    {
        return DB::transaction(function () use ($contact, $number, $countryCode, $label, $isPrimary) {
            if ($isPrimary || $contact->phones()->count() === 0) {
                $contact->phones()->update(['is_primary' => false]);
                $isPrimary = true;
            }

            return $contact->phones()->create([
                'number' => $number,
                'country_code' => $countryCode,
                'label' => $label,
                'is_primary' => $isPrimary,
            ]);
        });
    }
}