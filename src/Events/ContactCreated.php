<?php

declare(strict_types=1);

namespace SisQoDeLondon\LaravelContacts\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use SisQoDeLondon\LaravelContacts\Models\Contact;

class ContactCreated
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(public Contact $contact) {}
}