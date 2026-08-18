<?php

declare(strict_types=1);

namespace SisQoDeLondon\LaravelContacts\Actions;

use Illuminate\Support\Facades\DB;
use SisQoDeLondon\LaravelContacts\Models\Contact;
use SisQoDeLondon\LaravelContacts\Models\ContactAddress;

final class AddContactAddressAction
{
    public function execute(Contact $contact, array $addressData, string $label = 'office', bool $isPrimary = false): ContactAddress
    {
        return DB::transaction(function () use ($contact, $addressData, $label, $isPrimary) {
            if ($isPrimary || $contact->addresses()->count() === 0) {
                $contact->addresses()->update(['is_primary' => false]);
                $isPrimary = true;
            }

            return $contact->addresses()->create(array_merge($addressData, [
                'label' => $label,
                'is_primary' => $isPrimary,
            ]));
        });
    }
}