<?php

declare(strict_types=1);

namespace SisQoDeLondon\LaravelContacts\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use SisQoDeLondon\LaravelContacts\Database\Factories\ContactEmailFactory;

class ContactEmail extends Model
{
    use HasFactory;

    protected $fillable = ['contact_id', 'email', 'label', 'is_primary'];

    protected $casts = ['is_primary' => 'boolean'];

    public function getTable(): string
    {
        return config('contacts.table_names.contact_emails', parent::getTable());
    }

    protected static function newFactory(): ContactEmailFactory
    {
        return ContactEmailFactory::new();
    }

    public function contact(): BelongsTo
    {
        return $this->belongsTo(config('contacts.models.contact'));
    }
}