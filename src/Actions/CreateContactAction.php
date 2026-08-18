<?php

declare(strict_types=1);

namespace SisQoDeLondon\LaravelContacts\Actions;

use Illuminate\Database\Eloquent\Model;
use SisQoDeLondon\LaravelContacts\Contracts\ContactableInterface;
use SisQoDeLondon\LaravelContacts\Models\Contact;

final class CreateContactAction
{
    public function execute(ContactableInterface&Model $owner, array $data): Contact
    {
        return $owner->contacts()->create([
            'firstname' => $data['firstname'] ?? null,
            'lastname' => $data['lastname'] ?? null,
            'company' => $data['company'] ?? null,
            'job_title' => $data['job_title'] ?? null,
            'birthday' => $data['birthday'] ?? null,
            'notes' => $data['notes'] ?? null,
            'avatar' => $data['avatar'] ?? null,
            'custom_fields' => $data['custom_fields'] ?? null,
        ]);
    }
}