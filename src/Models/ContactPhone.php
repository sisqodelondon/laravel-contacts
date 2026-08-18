<?php

declare(strict_types=1);

namespace SisQoDeLondon\LaravelContacts\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use SisQoDeLondon\LaravelContacts\Database\Factories\ContactPhoneFactory;

class ContactPhone extends Model
{
    use HasFactory;

    protected $fillable = ['contact_id', 'country_code', 'number', 'label', 'is_primary'];

    protected $casts = ['is_primary' => 'boolean'];

    public function getTable(): string
    {
        return config('contacts.table_names.contact_phones', parent::getTable());
    }

    protected static function newFactory(): ContactPhoneFactory
    {
        return ContactPhoneFactory::new();
    }

    public function contact(): BelongsTo
    {
        return $this->belongsTo(config('contacts.models.contact'));
    }
}