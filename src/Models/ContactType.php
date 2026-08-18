<?php

declare(strict_types=1);

namespace SisQoDeLondon\LaravelContacts\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Str;

class ContactType extends Model
{
    protected $fillable = ['typeable_type', 'typeable_id', 'name', 'slug', 'description'];

    public function getTable(): string
    {
        return config('contacts.table_names.contact_types', parent::getTable());
    }

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (ContactType $type) {
            if (empty($type->slug)) {
                $type->slug = Str::slug($type->name);
            }
        });
    }

    public function typeable(): MorphTo
    {
        return $this->morphTo();
    }

    public function contacts(): BelongsToMany
    {
        return $this->belongsToMany(
            config('contacts.models.contact'),
            config('contacts.table_names.contact_type_contact')
        );
    }
}