<?php

declare(strict_types=1);

use App\Models\User;
use Illuminate\Support\Facades\Event;
use SisQoDeLondon\LaravelContacts\Actions\AddContactAddressAction;
use SisQoDeLondon\LaravelContacts\Actions\AddContactEmailAction;
use SisQoDeLondon\LaravelContacts\Actions\AddContactPhoneAction;
use SisQoDeLondon\LaravelContacts\Events\ContactCreated;
use SisQoDeLondon\LaravelContacts\Models\Contact;
use SisQoDeLondon\LaravelContacts\Models\ContactGroup;
use SisQoDeLondon\LaravelContacts\Models\ContactType;
use SisQoDeLondon\LaravelContacts\Tests\DummyCustomer;
use SisQoDeLondon\LaravelContacts\Tests\DummyUser;
use SisQoDeLondon\LaravelContacts\Tests\TestCase;
use SisQoDeLondon\LaravelContacts\Tests\UsesPackageSchema;

uses(TestCase::class, UsesPackageSchema::class);

beforeEach(function () {
    $this->setUpTestTables();
});

test('on peut attacher un contact à différentes entités polymorphiques', function () {
    Event::fake();

    $user = DummyUser::create(['name' => 'John Doe']);
    $customer = DummyCustomer::create(['company_name' => 'ACME Corp']);

    $contactUser = $user->addContact([
        'firstname' => 'Alice',
        'lastname' => 'Smith',
    ]);

    $contactCustomer = $customer->addContact([
        'firstname' => 'Bob',
        'lastname' => 'Marley',
    ]);

    expect($user->contacts)->toHaveCount(1)
        ->and($customer->contacts)->toHaveCount(1)
        ->and($contactUser->contactable)->toBeInstanceOf(DummyUser::class)
        ->and($contactCustomer->contactable)->toBeInstanceOf(DummyCustomer::class);

    Event::assertDispatched(ContactCreated::class, 2);
});

test('on peut associer des types et groupes de contacts dynamiques', function () {
    $user = DummyUser::create(['name' => 'John']);
    $contact = $user->addContact(['firstname' => 'Charlie']);

    $typeVIP = ContactType::create(['name' => 'VIP', 'slug' => 'vip']);
    $groupMarketing = ContactGroup::create(['name' => 'Marketing', 'slug' => 'marketing']);

    $contact->addType($typeVIP);
    $contact->addToGroup($groupMarketing);

    expect($contact->types)->toHaveCount(1)
        ->and($contact->types->first()->slug)->toBe('vip')
        ->and($contact->groups)->toHaveCount(1)
        ->and($contact->groups->first()->slug)->toBe('marketing');

    // Test des Scopes Eloquent
    expect(Contact::ofType('vip')->count())->toBe(1)
        ->and(Contact::inGroup('marketing')->count())->toBe(1);
});

test('on peut ajouter et basculer l-email et le téléphone principal', function () {
    $user = DummyUser::create(['name' => 'Owner']);
    $contact = $user->addContact(['firstname' => 'David']);

    $actionEmail = new AddContactEmailAction();
    $actionPhone = new AddContactPhoneAction();

    $email1 = $actionEmail->execute($contact, 'work@example.com', 'work', true);
    $email2 = $actionEmail->execute($contact, 'personal@example.com', 'personal', true);

    $phone1 = $actionPhone->execute($contact, '0601020304', '+33', 'mobile', true);

    $contact->refresh();

    expect($contact->emails)->toHaveCount(2)
        ->and($email1->fresh()->is_primary)->toBeFalse()
        ->and($email2->fresh()->is_primary)->toBeTrue()
        ->and($contact->primaryEmail->email)->toBe('personal@example.com')
        ->and($contact->primaryPhone->number)->toBe('0601020304');
});

test('la suppression d-un contact via le trait fonctionne', function () {
    $user = DummyUser::create(['name' => 'Alice']);
    $contact = $user->addContact(['firstname' => 'Eve']);

    expect($user->contacts()->count())->toBe(1);

    $user->removeContact($contact);

    expect($user->fresh()->contacts()->count())->toBe(0);
});

test('un contact possède plusieurs coordonnées par défaut via la factory', function () {
    $customer = User::factory()->create();

    $contact = Contact::factory()
        ->for($customer, 'contactable')
        ->withDetails(emailsCount: 3, phonesCount: 2, addressesCount: 2)
        ->create();

    expect($contact->emails)->toHaveCount(3)
        ->and($contact->phones)->toHaveCount(2)
        ->and($contact->addresses)->toHaveCount(2)
        ->and($contact->primaryEmail)->not->toBeNull()
        ->and($contact->primaryPhone)->not->toBeNull()
        ->and($contact->primaryAddress)->not->toBeNull();
});