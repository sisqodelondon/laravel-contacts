<?php

declare(strict_types=1);

namespace SisQoDeLondon\LaravelContacts\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Casts\Attribute;
use SisQoDeLondon\LaravelContacts\Actions\AddContactAddressAction;
use SisQoDeLondon\LaravelContacts\Actions\AddContactEmailAction;
use SisQoDeLondon\LaravelContacts\Actions\AddContactPhoneAction;
use SisQoDeLondon\LaravelContacts\Contracts\ContactInterface;
use SisQoDeLondon\LaravelContacts\Database\Factories\ContactFactory;
use SisQoDeLondon\LaravelContacts\Events\ContactCreated;
use SisQoDeLondon\LaravelContacts\Events\ContactDeleted;
use SisQoDeLondon\LaravelContacts\Events\ContactUpdated;

use Carbon\CarbonImmutable;
class Contact extends Model implements ContactInterface
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'contactable_type',
        'contactable_id',
        'firstname',
        'lastname',
        'company',
        'job_title',
        'birthday',
        'notes',
        'avatar',
        'custom_fields',
    ];

    /**
     * Les relations à charger systématiquement par défaut.
     * Voir scopeWithDetails si on ne veut pas charger automatiquement
     * toutes les relations
     *
     * @var array<int, string>
     */
    protected $with = [
        'emails',
        'phones',
        'addresses',
        'types',
        'groups',
    ];

    protected $casts = [
        'birthday' => 'date',
        'custom_fields' => 'array',
    ];

    protected $dispatchesEvents = [
        'created' => ContactCreated::class,
        'updated' => ContactUpdated::class,
        'deleted' => ContactDeleted::class,
    ];

    public function getTable(): string
    {
        return config('contacts.table_names.contacts', parent::getTable());
    }

    protected static function newFactory(): ContactFactory
    {
        return ContactFactory::new();
    }

    // --- Relations ---

    public function contactable(): MorphTo
    {
        return $this->morphTo();
    }

    public function types(): BelongsToMany
    {
        return $this->belongsToMany(
            config('contacts.models.contact_type'),
            config('contacts.table_names.contact_type_contact')
        );
    }

    public function groups(): BelongsToMany
    {
        return $this->belongsToMany(
            config('contacts.models.contact_group'),
            config('contacts.table_names.contact_group_contact')
        );
    }

    public function emails(): HasMany
    {
        return $this->hasMany(config('contacts.models.contact_email'));
    }

    public function primaryEmail(): HasOne
    {
        return $this->hasOne(config('contacts.models.contact_email'))->where('is_primary', true);
    }

    public function phones(): HasMany
    {
        return $this->hasMany(config('contacts.models.contact_phone'));
    }

    public function primaryPhone(): HasOne
    {
        return $this->hasOne(config('contacts.models.contact_phone'))->where('is_primary', true);
    }

    public function addresses(): HasMany
    {
        return $this->hasMany(config('contacts.models.contact_address'));
    }

    public function primaryAddress(): HasOne
    {
        return $this->hasOne(config('contacts.models.contact_address'))->where('is_primary', true);
    }

    // --- Helpers Types & Groupes ---

    public function addType(ContactType|string $type): static
    {
        $typeModel = is_string($type) 
            ? config('contacts.models.contact_type')::where('slug', $type)->firstOrFail()
            : $type;

        $this->types()->syncWithoutDetaching([$typeModel->id]);

        return $this;
    }

    public function removeType(ContactType|string $type): static
    {
        $typeId = is_string($type)
            ? config('contacts.models.contact_type')::where('slug', $type)->value('id')
            : $type->id;

        if ($typeId) {
            $this->types()->detach($typeId);
        }

        return $this;
    }

    public function addToGroup(ContactGroup|string $group): static
    {
        $groupModel = is_string($group) 
            ? config('contacts.models.contact_group')::where('slug', $group)->firstOrFail()
            : $group;

        $this->groups()->syncWithoutDetaching([$groupModel->id]);

        return $this;
    }

    public function removeFromGroup(ContactGroup|string $group): static
    {
        $groupId = is_string($group)
            ? config('contacts.models.contact_group')::where('slug', $group)->value('id')
            : $group->id;

        if ($groupId) {
            $this->groups()->detach($groupId);
        }

        return $this;
    }

    public function addToType(ContactType|string $type): static
    {
        $typeModel = is_string($type) 
            ? config('contacts.models.contact_type')::where('slug', $type)->firstOrFail()
            : $type;

        $this->types()->syncWithoutDetaching([$typeModel->id]);

        return $this;
    }

    public function removeFromType(ContactType|string $type): static
    {
        $typeId = is_string($type)
            ? config('contacts.models.contact_type')::where('slug', $type)->value('id')
            : $type->id;

        if ($typeId) {
            $this->types()->detach($typeId);
        }

        return $this;
    }

    /*
    |--------------------------------------------------------------------------
    | Email Fluent API
    |--------------------------------------------------------------------------
    */

    public function addEmail(string $email, string $label = 'work', bool $isPrimary = false): ContactEmail
    {
        return app(AddContactEmailAction::class)->execute($this, $email, $label, $isPrimary);
    }

    public function updateEmail(ContactEmail|int $email, array $data): bool
    {
        $emailModel = $email instanceof ContactEmail ? $email : $this->emails()->findOrFail($email);
        
        return $emailModel->update($data);
    }

    public function removeEmail(ContactEmail|int $email): bool
    {
        $emailModel = $email instanceof ContactEmail ? $email : $this->emails()->findOrFail($email);

        return $emailModel->delete();
    }

    /*
    |--------------------------------------------------------------------------
    | Phone Fluent API
    |--------------------------------------------------------------------------
    */

    public function addPhone(string $number, string $countryCode = '+225', string $label = 'mobile', bool $isPrimary = false): ContactPhone
    {
        return app(AddContactPhoneAction::class)->execute($this, $number, $countryCode, $label, $isPrimary);
    }

    public function updatePhone(ContactPhone|int $phone, array $data): bool
    {
        $phoneModel = $phone instanceof ContactPhone ? $phone : $this->phones()->findOrFail($phone);

        return $phoneModel->update($data);
    }

    public function removePhone(ContactPhone|int $phone): bool
    {
        $phoneModel = $phone instanceof ContactPhone ? $phone : $this->phones()->findOrFail($phone);

        return $phoneModel->delete();
    }

    /*
    |--------------------------------------------------------------------------
    | Address Fluent API
    |--------------------------------------------------------------------------
    */

    public function addAddress(array $addressData, string $label = 'office', bool $isPrimary = false): ContactAddress
    {
        return app(AddContactAddressAction::class)->execute($this, $addressData, $label, $isPrimary);
    }

    public function updateAddress(ContactAddress|int $address, array $data): bool
    {
        $addressModel = $address instanceof ContactAddress ? $address : $this->addresses()->findOrFail($address);

        return $addressModel->update($data);
    }

    public function removeAddress(ContactAddress|int $address): bool
    {
        $addressModel = $address instanceof ContactAddress ? $address : $this->addresses()->findOrFail($address);

        return $addressModel->delete();
    }

    // --- Accessors & Scopes ---

    public function getFullNameAttribute(): string
    {
        return trim("{$this->firstname} {$this->lastname}");
    }

    /**
     * Scope pour rechercher dans les attributs directs, les coordonnées
     * ainsi que dans les noms de Types et de Groupes.
     */
    public function scopeSearch(Builder $query, string $term): Builder
    {
        $term = trim($term);

        if (empty($term)) {
            return $query;
        }

        // Nettoyage spécifique pour la recherche téléphonique (ex: espaces, tirets, points)
        $cleanPhone = preg_replace('/[^0-9+]/', '', $term);

        return $query->where(function (Builder $q) use ($term, $cleanPhone) {
            // 1. Attributs directs du contact
            $q->where('firstname', 'like', "%{$term}%")
              ->orWhere('lastname', 'like', "%{$term}%")
              ->orWhere('company', 'like', "%{$term}%")
              ->orWhere('job_title', 'like', "%{$term}%")
              ->orWhere('notes', 'like', "%{$term}%")

            // 2. Relation Emails
              ->orWhereHas('emails', function (Builder $emailQuery) use ($term) {
                  $emailQuery->where('email', 'like', "%{$term}%");
              })

            // 3. Relation Téléphones
              ->orWhereHas('phones', function (Builder $phoneQuery) use ($term, $cleanPhone) {
                  $phoneQuery->where('number', 'like', "%{$term}%")
                            ->orWhere('country_code', 'like', "%{$term}%")
                            ->when(!empty($cleanPhone), function (Builder $pq) use ($cleanPhone) {
                                $pq->orWhere('number', 'like', "%{$cleanPhone}%");
                            })
                            ;
              })

            // 4. Relation Adresses
              ->orWhereHas('addresses', function (Builder $addressQuery) use ($term) {
                  $addressQuery->where('street_address1', 'like', "%{$term}%")
                               ->orWhere('street_address2', 'like', "%{$term}%")
                               ->orWhere('state', 'like', "%{$term}%")
                               ->orWhere('postal_code', 'like', "%{$term}%")
                               ->orWhere('zip', 'like', "%{$term}%")
                               ->orWhere('country', 'like', "%{$term}%");
              })

            // 5. Relation Types (Catalogue de types)
              ->orWhereHas('types', function (Builder $typeQuery) use ($term) {
                  $typeQuery->where('name', 'like', "%{$term}%")
                            ->orWhere('slug', 'like', "%{$term}%");
              })

            // 6. Relation Groupes (Catalogue de groupes)
              ->orWhereHas('groups', function (Builder $groupQuery) use ($term) {
                  $groupQuery->where('name', 'like', "%{$term}%")
                             ->orWhere('slug', 'like', "%{$term}%");
              });
        });
    }

    public function scopeOfType(Builder $query, string $typeSlug): Builder
    {
        return $query->whereHas('types', fn ($q) => $q->where('slug', $typeSlug));
    }

    public function scopeInGroup(Builder $query, string $groupSlug): Builder
    {
        return $query->whereHas('groups', fn ($q) => $q->where('slug', $groupSlug));
    }

    // Pour charger tous les modèles associés au contact
    public function scopeWithDetails(Builder $query)
    {
        return $query->with(['emails', 'phones', 'addresses', 'types', 'groups']);
    }

    /**
     * Interact with the published_at date.
     */
    protected function birthday(): Attribute
    {
        return Attribute::make(
            // Getter: convert string from DB into CarbonImmutable (if not null)
            get: fn (?string $value) => $value ? CarbonImmutable::parse($value) : null,

            // Setter: safely parse incoming value before saving to DB
            set: fn ($value) => $value && filled($value) 
                ? CarbonImmutable::parse($value)->toDateTimeString() 
                : null,
        );
    }
}