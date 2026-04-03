<?php

declare(strict_types=1);

use Omisai\Identigo\Model\Person;

it('can be constructed empty', function () {
    $model = new Person;

    expect($model->getPersonId())->toBeNull()
        ->and($model->getPersonName())->toBeNull()
        ->and($model->getPersonType())->toBeNull();
});

it('returns correct model name', function () {
    expect((new Person)->getModelName())->toBe('Person');
});

it('has correct enum constants', function () {
    expect(Person::PERSON_TYPE_OWNER)->toBe('OWNER')
        ->and(Person::PERSON_TYPE_REPRESENTATIVE)->toBe('REPRESENTATIVE')
        ->and(Person::PERSON_TYPE_BENEFICIAL_OWNER)->toBe('BENEFICIAL_OWNER')
        ->and(Person::PERSON_PEP_BY_IN_PERSON)->toBe('IN_PERSON')
        ->and(Person::PERSON_PEP_TYPE_A)->toBe('A')
        ->and(Person::PERSON_PEP_TYPE_H)->toBe('H');
});

it('sets and gets person_id', function () {
    $model = new Person;
    $result = $model->setPersonId('uuid-person');

    expect($result)->toBe($model)
        ->and($model->getPersonId())->toBe('uuid-person');
});

it('throws when setting null person_id', function () {
    (new Person)->setPersonId(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_id', function () {
    $model = new Person;
    $model->setPartnerId('uuid-partner');

    expect($model->getPartnerId())->toBe('uuid-partner');
});

it('throws when setting null partner_id', function () {
    (new Person)->setPartnerId(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets person_type', function () {
    $model = new Person;
    $model->setPersonType(Person::PERSON_TYPE_OWNER);

    expect($model->getPersonType())->toBe('OWNER');
});

it('throws when setting null person_type', function () {
    (new Person)->setPersonType(null);
})->throws(\InvalidArgumentException::class);

it('throws when setting invalid person_type', function () {
    (new Person)->setPersonType('INVALID');
})->throws(\InvalidArgumentException::class);

it('sets and gets person_name', function () {
    $model = new Person;
    $model->setPersonName('John Doe');

    expect($model->getPersonName())->toBe('John Doe');
});

it('throws when setting null person_name', function () {
    (new Person)->setPersonName(null);
})->throws(\InvalidArgumentException::class);

it('throws when person_name exceeds 255 chars', function () {
    (new Person)->setPersonName(str_repeat('x', 256));
})->throws(\InvalidArgumentException::class);

it('sets and gets person_id_type', function () {
    $model = new Person;
    $model->setPersonIdType(Person::PERSON_ID_TYPE_UTLEVEL);

    expect($model->getPersonIdType())->toBe('UTLEVEL');
});

it('throws when setting null person_id_type', function () {
    (new Person)->setPersonIdType(null);
})->throws(\InvalidArgumentException::class);

it('throws when setting invalid person_id_type', function () {
    (new Person)->setPersonIdType('INVALID');
})->throws(\InvalidArgumentException::class);

it('sets and gets person_id_number', function () {
    $model = new Person;
    $model->setPersonIdNumber('ID-456789');

    expect($model->getPersonIdNumber())->toBe('ID-456789');
});

it('throws when setting null person_id_number', function () {
    (new Person)->setPersonIdNumber(null);
})->throws(\InvalidArgumentException::class);

it('throws when person_id_number exceeds 255 chars', function () {
    (new Person)->setPersonIdNumber(str_repeat('x', 256));
})->throws(\InvalidArgumentException::class);

it('sets and gets person_id_expiration', function () {
    $model = new Person;
    $model->setPersonIdExpiration('2030-12-31');

    expect($model->getPersonIdExpiration())->toBe('2030-12-31');
});

it('throws when setting null person_id_expiration', function () {
    (new Person)->setPersonIdExpiration(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets person_birth_name', function () {
    $model = new Person;
    $model->setPersonBirthName('Jane Doe');

    expect($model->getPersonBirthName())->toBe('Jane Doe');
});

it('throws when setting null person_birth_name', function () {
    (new Person)->setPersonBirthName(null);
})->throws(\InvalidArgumentException::class);

it('throws when person_birth_name exceeds 255 chars', function () {
    (new Person)->setPersonBirthName(str_repeat('x', 256));
})->throws(\InvalidArgumentException::class);

it('sets and gets person_birth_place', function () {
    $model = new Person;
    $model->setPersonBirthPlace('Budapest');

    expect($model->getPersonBirthPlace())->toBe('Budapest');
});

it('throws when person_birth_place exceeds 255 chars', function () {
    (new Person)->setPersonBirthPlace(str_repeat('x', 256));
})->throws(\InvalidArgumentException::class);

it('sets and gets person_birth_date', function () {
    $model = new Person;
    $dt = new \DateTime('1985-06-15');
    $model->setPersonBirthDate($dt);

    expect($model->getPersonBirthDate())->toBe($dt);
});

it('throws when setting null person_birth_date', function () {
    (new Person)->setPersonBirthDate(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets person_mother_name', function () {
    $model = new Person;
    $model->setPersonMotherName('Mother Name');

    expect($model->getPersonMotherName())->toBe('Mother Name');
});

it('throws when person_mother_name exceeds 255 chars', function () {
    (new Person)->setPersonMotherName(str_repeat('x', 256));
})->throws(\InvalidArgumentException::class);

it('sets and gets person_nationality with exactly 2 chars', function () {
    $model = new Person;
    $model->setPersonNationality('HU');

    expect($model->getPersonNationality())->toBe('HU');
});

it('throws when setting null person_nationality', function () {
    (new Person)->setPersonNationality(null);
})->throws(\InvalidArgumentException::class);

it('throws when person_nationality exceeds 2 chars', function () {
    (new Person)->setPersonNationality('HUN');
})->throws(\InvalidArgumentException::class);

it('throws when person_nationality less than 2 chars', function () {
    (new Person)->setPersonNationality('H');
})->throws(\InvalidArgumentException::class);

it('sets and gets person_nationality2', function () {
    $model = new Person;
    $model->setPersonNationality2('DE');

    expect($model->getPersonNationality2())->toBe('DE');
});

it('throws when person_nationality2 is invalid length', function () {
    (new Person)->setPersonNationality2('DEU');
})->throws(\InvalidArgumentException::class);

it('sets and gets person_country', function () {
    $model = new Person;
    $model->setPersonCountry('AT');

    expect($model->getPersonCountry())->toBe('AT');
});

it('throws when person_country is invalid length', function () {
    (new Person)->setPersonCountry('AUT');
})->throws(\InvalidArgumentException::class);

it('sets and gets person_address', function () {
    $model = new Person;
    $model->setPersonAddress('1234 Main St');

    expect($model->getPersonAddress())->toBe('1234 Main St');
});

it('throws when person_address exceeds 255 chars', function () {
    (new Person)->setPersonAddress(str_repeat('x', 256));
})->throws(\InvalidArgumentException::class);

it('sets and gets person_pep', function () {
    $model = new Person;
    $model->setPersonPep(false);

    expect($model->getPersonPep())->toBeFalse();
});

it('throws when setting null person_pep', function () {
    (new Person)->setPersonPep(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets person_pep_by', function () {
    $model = new Person;
    $model->setPersonPepBy(Person::PERSON_PEP_BY_IN_PERSON);

    expect($model->getPersonPepBy())->toBe('IN_PERSON');
});

it('throws when setting null person_pep_by', function () {
    (new Person)->setPersonPepBy(null);
})->throws(\InvalidArgumentException::class);

it('throws when setting invalid person_pep_by', function () {
    (new Person)->setPersonPepBy('INVALID');
})->throws(\InvalidArgumentException::class);

it('sets and gets person_pep_disable_check', function () {
    $model = new Person;
    $model->setPersonPepDisableCheck(true);

    expect($model->getPersonPepDisableCheck())->toBeTrue();
});

it('throws when setting null person_pep_disable_check', function () {
    (new Person)->setPersonPepDisableCheck(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets person_pep_type', function () {
    $model = new Person;
    $model->setPersonPepType(Person::PERSON_PEP_TYPE_B);

    expect($model->getPersonPepType())->toBe('B');
});

it('throws when setting null person_pep_type', function () {
    (new Person)->setPersonPepType(null);
})->throws(\InvalidArgumentException::class);

it('throws when setting invalid person_pep_type', function () {
    (new Person)->setPersonPepType('Z');
})->throws(\InvalidArgumentException::class);

it('sets and gets person_owner_company', function () {
    $model = new Person;
    $model->setPersonOwnerCompany(true);

    expect($model->getPersonOwnerCompany())->toBeTrue();
});

it('throws when setting null person_owner_company', function () {
    (new Person)->setPersonOwnerCompany(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets person_created_at', function () {
    $model = new Person;
    $model->setPersonCreatedAt('2024-01-01T00:00:00Z');

    expect($model->getPersonCreatedAt())->toBe('2024-01-01T00:00:00Z');
});

it('throws when setting null person_created_at', function () {
    (new Person)->setPersonCreatedAt(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets person_updated_at', function () {
    $model = new Person;
    $dt = new \DateTime('2024-01-15');
    $model->setPersonUpdatedAt($dt);

    expect($model->getPersonUpdatedAt())->toBe($dt);
});

it('throws when setting null person_updated_at', function () {
    (new Person)->setPersonUpdatedAt(null);
})->throws(\InvalidArgumentException::class);

it('listInvalidProperties reports enum and length violations', function () {
    $model = new Person;
    $model->offsetSet('person_type', 'INVALID');
    $model->offsetSet('person_name', str_repeat('x', 256));
    $model->offsetSet('person_nationality', 'HUN');

    $invalid = $model->listInvalidProperties();
    expect(count($invalid))->toBeGreaterThanOrEqual(3);
});

it('valid returns true for empty model', function () {
    expect((new Person)->valid())->toBeTrue();
});

it('valid returns false for invalid model', function () {
    $model = new Person;
    $model->offsetSet('person_type', 'BAD');

    expect($model->valid())->toBeFalse();
});

it('supports ArrayAccess', function () {
    $model = new Person;
    $model->offsetSet('person_id', 'uuid-p');

    expect($model->offsetExists('person_id'))->toBeTrue()
        ->and($model->offsetGet('person_id'))->toBe('uuid-p')
        ->and($model->offsetGet('nonexistent'))->toBeNull();

    $model->offsetUnset('person_id');
    expect($model->offsetExists('person_id'))->toBeFalse();
});

it('jsonSerialize and __toString work', function () {
    $model = new Person;
    $model->setPersonId('uuid-1');

    expect($model->jsonSerialize())->toBeObject();
    expect(json_decode((string) $model, true))->toBeArray();
});

it('toHeaderValue returns JSON string', function () {
    expect(json_decode((new Person)->toHeaderValue()))->not->toBeNull();
});

it('static setters returns array', function () {
    expect(Person::setters())->toBeArray()->toHaveKey('person_type');
});

it('isNullableSetToNull returns false for non-nullable property', function () {
    expect((new Person)->isNullableSetToNull('person_name'))->toBeFalse();
});

it('offsetSet with null offset appends to array', function () {
    $model = new Person;
    $model->offsetSet(null, 'extra');
    expect($model->offsetExists(0))->toBeTrue();
});

it('listInvalidProperties covers all remaining violation branches', function () {
    $model = new Person;
    $model->offsetSet('person_id_type', 'BAD');
    $model->offsetSet('person_id_number', str_repeat('x', 256));
    $model->offsetSet('person_birth_name', str_repeat('x', 256));
    $model->offsetSet('person_birth_place', str_repeat('x', 256));
    $model->offsetSet('person_mother_name', str_repeat('x', 256));
    $model->offsetSet('person_nationality', 'HUN');
    $model->offsetSet('person_nationality2', 'HUN');
    $model->offsetSet('person_country', 'HUN');
    $model->offsetSet('person_address', str_repeat('x', 256));
    $model->offsetSet('person_pep_by', 'INVALID');
    $model->offsetSet('person_pep_type', 'Z');
    $model->offsetSet('person_ownership_extent', str_repeat('x', 256));
    $model->offsetSet('person_ownership_type', str_repeat('x', 256));

    expect(count($model->listInvalidProperties()))->toBeGreaterThan(0);
});

it('listInvalidProperties covers nationality < 2 chars', function () {
    $model = new Person;
    $model->offsetSet('person_nationality', 'H');
    $model->offsetSet('person_nationality2', 'H');
    $model->offsetSet('person_country', 'H');

    expect(count($model->listInvalidProperties()))->toBeGreaterThan(0);
});

it('throws when setting null person_birth_place', function () {
    (new Person)->setPersonBirthPlace(null);
})->throws(\InvalidArgumentException::class);

it('throws when setting null person_mother_name', function () {
    (new Person)->setPersonMotherName(null);
})->throws(\InvalidArgumentException::class);

it('throws when setting null person_nationality2', function () {
    (new Person)->setPersonNationality2(null);
})->throws(\InvalidArgumentException::class);

it('throws when person_nationality2 is less than 2 chars', function () {
    (new Person)->setPersonNationality2('H');
})->throws(\InvalidArgumentException::class);

it('throws when person_nationality2 exceeds 2 chars', function () {
    (new Person)->setPersonNationality2('HUN');
})->throws(\InvalidArgumentException::class);

it('throws when setting null person_country', function () {
    (new Person)->setPersonCountry(null);
})->throws(\InvalidArgumentException::class);

it('throws when person_country is less than 2 chars', function () {
    (new Person)->setPersonCountry('H');
})->throws(\InvalidArgumentException::class);

it('throws when person_country exceeds 2 chars', function () {
    (new Person)->setPersonCountry('HUN');
})->throws(\InvalidArgumentException::class);

it('throws when setting null person_address', function () {
    (new Person)->setPersonAddress(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets person_ownership_extent', function () {
    $model = new Person;
    $model->setPersonOwnershipExtent('50%');
    expect($model->getPersonOwnershipExtent())->toBe('50%');
});

it('throws when setting null person_ownership_extent', function () {
    (new Person)->setPersonOwnershipExtent(null);
})->throws(\InvalidArgumentException::class);

it('throws when person_ownership_extent exceeds 255 chars', function () {
    (new Person)->setPersonOwnershipExtent(str_repeat('x', 256));
})->throws(\InvalidArgumentException::class);

it('sets and gets person_ownership_type', function () {
    $model = new Person;
    $model->setPersonOwnershipType('DIRECT');
    expect($model->getPersonOwnershipType())->toBe('DIRECT');
});

it('throws when setting null person_ownership_type', function () {
    (new Person)->setPersonOwnershipType(null);
})->throws(\InvalidArgumentException::class);

it('throws when person_ownership_type exceeds 255 chars', function () {
    (new Person)->setPersonOwnershipType(str_repeat('x', 256));
})->throws(\InvalidArgumentException::class);
