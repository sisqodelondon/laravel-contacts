# Laravel Contacts

[![Latest Version on Packagist](https://img.shields.io/packagist/v/vendor/laravel-contacts.svg?style=flat-square)](https://packagist.org/packages/vendor/laravel-contacts)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE.md)

Gestionnaire de contacts polymorphiques pour Laravel 13+ (compatible PHP 8.3+ et multi-tenant).

## Installation

Installez le package via composer :

```bash
composer require vendor/laravel-contacts
```

Publiez et exécutez les migrations :

```bash
php artisan vendor:publish --tag="contacts-migrations"
php artisan migrate
```

(Optionnel) Publiez la configuration :

```bash
php artisan vendor:publish --tag="contacts-config"
```

### Utilisation

1. Attacher le Trait à un modèle Eloquent

Ajoutez le trait HasContacts et l'interface ContactableInterface sur vos modèles propriétaires (User, Customer, Warehouse, etc.) :

```bash
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Vendor\LaravelContacts\Contracts\ContactableInterface;
use Vendor\LaravelContacts\Traits\HasContacts;

class Customer extends Model implements ContactableInterface
{
    use HasContacts;
}
```
