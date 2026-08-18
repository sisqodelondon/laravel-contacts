# DOCUMENTATION

```php
$customer = \App\Models\User::first();
$customer = \App\Models\User::first();

/*
$contact = $customer->addContact([
    'firstname' => 'Roland',
    'lastname' => "Coulibaly",
    'company' => 'HINTCHA',
    'job_title' => 'Entrepreneur',
]);
*/

$customer->contactGroups;
//$customer->contacts();



/*
$typeTech = $customer->contactTypes()->create([
    'name' => 'SAV',
    'slug' => 'sav',
]);
*/
$customer->contactTypes;

/*
// Récupérer ou créer automatiquement le groupe système "Favoris" du Customer
$favoritesGroup =$customer->getFavoritesGroup();

// Ajouter/Retirer des favoris
$contact->addToGroup($favoritesGroup);
$contact->removeFromGroup($favoritesGroup);

// Créer un groupe personnalisé
$groupVip =$customer->contactGroups()->create([
    'name' => 'Clients VIP',
    'slug' => 'clients-vip',
]);

$contact->addToGroup($groupVip);
*/


//$contact = $customer->contacts()->first();

/*
$contact->types();
$contact->groupes();
*/

// Ajout rapide et naturel
//$contact->addEmail('francis.ndri@gmail.com', label: 'home', isPrimary: false);

//$contact->addPhone('0707845166', countryCode: '+225', isPrimary: true);
//$contact->addPhone('0151738807', countryCode: '+225', isPrimary: false);

/*
$contact->addAddress([
    'street' => 'Rue des Jardins',
    'city' => 'Abidjan',
    'country' => 'CI',
], label: 'office', isPrimary: true);


$contact->addAddress([
    'street' => '12 Rue du 27',
    'city' => 'Yopougon, Abidjan',
    'country' => 'CI',
], label: 'office', isPrimary: true);
*/

//$contact->primaryAddress;

/*
$contact->emails;
$contact->primaryEmail;

$contact->phones;
$contact->primaryPhone;


$contact->addresses;
$contact->primaryAddress;
*/

/*
use SisQoDeLondon\LaravelContacts\Models\Contact;

// Recherche globale par nom, prénom, société ou email
$results = Contact::search('Francis')->get();

// Filtrer les contacts d'un groupe ou d'un type spécifique
$vipContacts =$customer->contacts()->inGroup('clients-vip')->get();
$techContacts =$customer->contacts()->ofType('support-technique')->get();

// Récupérer uniquement les favoris d'un propriétaire
$favorites =$customer->contacts()->inGroup('favoris')->get();
*/

$customer = \App\Models\User::find(1);

/*
$groups = [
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
  $groupVip = $customer->contactGroups()->create($group);
}
*/

/*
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
	$typeVIP = $customer->contactTypes()->create($type);
}

*/

$customer->contactGroups;

$customer->contactTypes;


```

### A. Gestion des Types (ContactType)

```php

use App\Models\Customer;

$customer = Customer::find(1);

// ----------------------------------------------------
// 1. CRÉER un Type
// ----------------------------------------------------
$typeSupport = $customer->contactTypes()->create([
    'name' => 'Support Technique',
    'slug' => 'support-technique', // Optionnel si auto-généré
]);

// ----------------------------------------------------
// 2. MODIFIER un Type
// ----------------------------------------------------
// Recherche par ID ou par slug dans le catalogue de ce customer
$type = $customer->contactTypes()->where('slug', 'support-technique')->firstOrFail();

$type->update([
    'name' => 'Assistance & SAV',
    'slug' => 'assistance-sav',
]);

// ----------------------------------------------------
// 3. SUPPRIMER un Type
// ----------------------------------------------------
// Remarque : Supprime le type et détache automatiquement les liaisons avec les contacts via la table pivot
$type->delete();

```

### B. Gestion des Groupes (ContactGroup)

```php
$customer = Customer::find(1);

// ----------------------------------------------------
// 1. CRÉER un Groupe
// ----------------------------------------------------
$groupVip = $customer->contactGroups()->create([
    'name' => 'Clients VIP',
    'slug' => 'clients-vip',
]);

// ----------------------------------------------------
// 2. MODIFIER un Groupe
// ----------------------------------------------------
$group = $customer->contactGroups()->where('slug', 'clients-vip')->firstOrFail();

$group->update([
    'name' => 'Grands Comptes (VIP)',
]);

// ----------------------------------------------------
// 3. SUPPRIMER un Groupe
// ----------------------------------------------------
// Sécurité : Ne pas supprimer le groupe système "Favoris"
$favoritesGroup = $customer->getFavoritesGroup();

if ($group->id !== $favoritesGroup->id) {
    $group->delete();
}
```
