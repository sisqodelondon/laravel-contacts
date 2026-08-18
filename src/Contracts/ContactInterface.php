<?php

declare(strict_types=1);

namespace SisQoDeLondon\LaravelContacts\Contracts;

use Illuminate\Database\Eloquent\Relations\MorphTo;

interface ContactInterface
{
    public function contactable(): MorphTo;
}