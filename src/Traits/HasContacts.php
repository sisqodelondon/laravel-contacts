<?php

declare(strict_types=1);

namespace SisQoDeLondon\LaravelContacts\Traits;

use Illuminate\Database\Eloquent\Relations\MorphMany;
use SisQoDeLondon\LaravelContacts\Models\Contact;
use SisQoDeLondon\LaravelContacts\Models\ContactGroup;
use SisQoDeLondon\LaravelContacts\Models\ContactType;

trait HasContacts
{
    public function contacts(): MorphMany
    {
        return $this->morphMany(
            config('contacts.models.contact', Contact::class),
            'contactable'
        );
    }

    public function contactGroups(): MorphMany
    {
        return $this->morphMany(
            config('contacts.models.contact_group', ContactGroup::class),
            'groupable'
        );
    }

    public function contactTypes(): MorphMany
    {
        return $this->morphMany(
            config('contacts.models.contact_type', ContactType::class),
            'typeable'
        );
    }

    public function addContact(array $attributes): Contact
    {
        return $this->contacts()->create($attributes);
    }

    /**
     * Met à jour un contact appartenant à cette entité.
     *
     * @param Contact|int $contact Instance du contact ou son ID
     * @param array $data Données à mettre à jour (firstname, lastname, company, etc.)
     * @return Contact
     */
    public function updateContact(Contact|int $contact, array $data): Contact
    {
        // 1. Si un ID est fourni, on s'assure qu'il appartient bien à cette entité propriétaire
        $contactModel = $contact instanceof Contact 
            ? $contact 
            : $this->contacts()->findOrFail($contact);

        // 2. Mise à jour des attributs du contact
        $contactModel->update($data);

        return $contactModel->fresh();
    }

    public function removeContact(Contact|int $contact): bool
    {
        $contactId = $contact instanceof Contact ? $contact->id : $contact;

        $target = $this->contacts()->where('id', $contactId)->first();

        return $target ? (bool) $target->delete() : false;
    }

    /**
     * Récupère ou crée automatiquement le groupe 'Favoris' propre à cette entité.
     */
    public function getFavoritesGroup(): ContactGroup
    {
        return $this->contactGroups()->firstOrCreate(
            ['slug' => 'favoris'],
            [
                'name' => 'Favoris',
                'description' => 'Contacts favoris',
                'is_system' => true,
            ]
        );
    }
}