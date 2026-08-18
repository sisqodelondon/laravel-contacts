<?php

declare(strict_types=1);

namespace SisQoDeLondon\LaravelContacts\Actions;

use Illuminate\Support\Facades\DB;
use SisQoDeLondon\LaravelContacts\Models\Contact;
use SisQoDeLondon\LaravelContacts\Models\ContactEmail;

final class AddContactEmailAction
{
    public function execute(Contact $contact, string $email, string $label = 'work', bool $isPrimary = false): ContactEmail
    {
        return DB::transaction(function () use ($contact, $email, $label, $isPrimary) {
            if ($isPrimary || $contact->emails()->count() === 0) {
                $contact->emails()->update(['is_primary' => false]);
                $isPrimary = true;
            }

            return $contact->emails()->create([
                'email' => $email,
                'label' => $label,
                'is_primary' => $isPrimary,
            ]);
        });
    }
}