<?php

declare(strict_types=1);

namespace SisQoDeLondon\LaravelContacts\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use SisQoDeLondon\LaravelContacts\Database\Factories\ContactAddressFactory;

class ContactAddress extends Model
{
    use HasFactory;

    protected $fillable = ['contact_id', 'street_address1', 'street_address2', 'city', 'postal_code', 'zip', 'state', 'country', 'coordinates', 'label', 'is_primary', 'is_billing', 'is_shipping'];

    protected $casts = ['is_primary' => 'boolean', 'is_billing' => 'boolean', 'is_shipping' => 'boolean'];

    public function getTable(): string
    {
        return config('contacts.table_names.contact_addresses', parent::getTable());
    }

    protected static function newFactory(): ContactAddressFactory
    {
        return ContactAddressFactory::new();
    }

    public function contact(): BelongsTo
    {
        return $this->belongsTo(config('contacts.models.contact'));
    }
}