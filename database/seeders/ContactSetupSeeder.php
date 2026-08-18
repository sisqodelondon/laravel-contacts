<?php

declare(strict_types=1);

namespace Database\Seeders;
// namespace SisQoDeLondon\LaravelContacts\Database\Seeders;


use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use SisQoDeLondon\LaravelContacts\Models\ContactGroup;
use SisQoDeLondon\LaravelContacts\Models\ContactType;

class ContactSetupSeeder extends Seeder
{
    /**
     * Exécute les seeds pour les types et groupes de contacts par défaut.
     */
    public function run(): void
    {
        // 1. Types de contacts par défaut
        $types = [
            [
                'name' => 'Client',
                'description' => 'Contact lié à un client actif',
            ],
            [
                'name' => 'Prospect',
                'description' => 'Contact commercial potentiel',
            ],
            [
                'name' => 'Fournisseur',
                'description' => 'Représentant ou interlocuteur chez un fournisseur',
            ],
            [
                'name' => 'Comptabilité',
                'description' => 'Interlocuteur pour la facturation et les paiements',
            ],
            [
                'name' => 'Technique',
                'description' => 'Interlocuteur pour le support ou l\'ingénierie',
            ],
            [
                'name' => 'VIP',
                'description' => 'Contact prioritaire ou à haute valeur',
            ],
        ];

        foreach ($types as $type) {
            ContactType::updateOrCreate(
                ['slug' => Str::slug($type['name'])],
                [
                    'name' => $type['name'],
                    'description' => $type['description'],
                ]
            );
        }

        // 2. Groupes de contacts par défaut
        $groups = [
            [
                'name' => 'Favoris',
                'slug' => 'favoris',
                'description' => 'Contacts épinglés ou fréquemment consultés',
            ],
            [
                'name' => 'Famille',
                'slug' => 'famille',
                'description' => 'Membre de ma famille',
            ],
            [
                'name' => 'Amis',
                'slug' => 'amis',
                'description' => 'Mes amis',
            ],
            [
                'name' => 'Collègues',
                'slug' => 'collegues',
                'description' => 'Mes Collegues',
            ],
            [
                'name' => 'Marketing',
                'slug' => 'marketing',
                'description' => 'Inscrits aux campagnes et newsletters',
            ],
            [
                'name' => 'Clients Premium',
                'slug' => 'clients-premium',
                'description' => 'Comptes sous contrat de support dédié',
            ],
            [
                'name' => 'Fournisseurs Europe',
                'slug' => 'fournisseurs-europe',
                'description' => 'Contacts partenaires de la zone Europe',
            ],
        ];

        foreach ($groups as $group) {
            ContactGroup::updateOrCreate(
                ['slug' => $group['slug']],
                [
                    'name' => $group['name'],
                    'description' => $group['description'],
                ]
            );
        }
    }
}