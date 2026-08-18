<?php

declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | Modèles personnalisés
    |--------------------------------------------------------------------------
    | Surcharger les modèles du package pour étendre leurs fonctionnalités.
    */
    'models' => [
        'contact' => \SisQoDeLondon\LaravelContacts\Models\Contact::class,
        'contact_type' => \SisQoDeLondon\LaravelContacts\Models\ContactType::class,
        'contact_group' => \SisQoDeLondon\LaravelContacts\Models\ContactGroup::class,
        'contact_email' => \SisQoDeLondon\LaravelContacts\Models\ContactEmail::class,
        'contact_phone' => \SisQoDeLondon\LaravelContacts\Models\ContactPhone::class,
        'contact_address' => \SisQoDeLondon\LaravelContacts\Models\ContactAddress::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Noms des tables SQL
    |--------------------------------------------------------------------------
    */
    'table_names' => [
        'contacts' => 'contacts',
        'contact_types' => 'contact_types',
        'contact_type_contact' => 'contact_type_contact',
        'contact_groups' => 'contact_groups',
        'contact_group_contact' => 'contact_group_contact',
        'contact_emails' => 'contact_emails',
        'contact_phones' => 'contact_phones',
        'contact_addresses' => 'contact_addresses',
    ],

    // Address cordinates
    'srid' => 4326,

    /*
    |--------------------------------------------------------------------------
    | Morp Map
    |--------------------------------------------------------------------------
    */
    'morph_map' => [
        // // On remplace le modèle du package par votre modèle étendu
        // // 'contact_type' => \App\Models\ContactType::class,
        // // 'contact_group' => \App\Models\ContactGroup::class,
        // // 'contact' => \App\Models\Contact::class,

        // // Vous pouvez aussi ajouter vos modèles applicatifs
        'contact_type' => \SisQoDeLondon\LaravelContacts\Models\ContactType::class,
        'contact_group' => \SisQoDeLondon\LaravelContacts\Models\ContactGroup::class,
        'contact' => \SisQoDeLondon\LaravelContacts\Models\Contact::class,        

    ],

];