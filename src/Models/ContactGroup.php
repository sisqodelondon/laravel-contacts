<?php

declare(strict_types=1);

namespace SisQoDeLondon\LaravelContacts\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Str;

class ContactGroup extends Model
{
    protected $fillable = ['groupable_type', 'groupable_id', 'name', 'slug', 'description', 'is_system'];

    protected $casts = [
        'is_system' => 'boolean',
    ];

    public function getTable(): string
    {
        return config('contacts.table_names.contact_groups', parent::getTable());
    }

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (ContactGroup $group) {
            if (empty($group->slug)) {
                $group->slug = Str::slug($group->name);
            }
        });
    }

    public function groupable(): MorphTo
    {
        return $this->morphTo();
    }

    public function contacts(): BelongsToMany
    {
        return $this->belongsToMany(
            config('contacts.models.contact'),
            config('contacts.table_names.contact_group_contact')
        );
    }
}