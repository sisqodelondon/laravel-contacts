<?php

declare(strict_types=1);

namespace SisQoDeLondon\LaravelContacts\Contracts;

use Illuminate\Database\Eloquent\Relations\MorphMany;

interface ContactableInterface
{
    public function contacts(): MorphMany;
}