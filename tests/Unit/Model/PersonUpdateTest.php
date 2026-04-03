<?php

declare(strict_types=1);

use Omisai\Identigo\Model\PersonUpdate;

it('can be constructed empty', function () {
    $model = new PersonUpdate;

    expect($model->getPersonName())->toBeNull()
        ->and($model->getPersonIdType())->toBeNull();
});

it('returns correct model name', function () {
    expect((new PersonUpdate)->getModelName())->toBe('PersonUpdate');
});

it('has correct enum constants', function () {
    expect(PersonUpdate::PERSON_ID_TYPE_SZEMELYI_IGAZOLVANY)->toBe('SZEMELYI_IGAZOLVANY')
        ->and(PersonUpdate::PERSON_PEP_BY_IN_PERSON)->toBe('IN_PERSON')
        ->and(PersonUpdate::PERSON_PEP_TYPE_A)->toBe('A')
        ->and(PersonUpdate::PERSON_PEP_TYPE_H)->toBe('H');
});

it('sets and gets person_name', function () {
    $model = new PersonUpdate;
    $result = $model->setPersonName('Updated Person');

    expect($result)->toBe($model)
        ->and($model->getPersonName())->toBe('Updated Person');
});

it('throws when setting null person_name', function () {
    (new PersonUpdate)->setPersonName(null);
})->throws(\InvalidArgumentException::class);

it('throws when person_name exceeds 255 chars', function () {
    (new PersonUpdate)->setPersonName(str_repeat('x', 256));
})->throws(\InvalidArgumentException::class);

it('sets and gets person_id_type', function () {
    $model = new PersonUpdate;
    $model->setPersonIdType(PersonUpdate::PERSON_ID_TYPE_KULFOLDI_OKMANY);

    expect($model->getPersonIdType())->toBe('KULFOLDI_OKMANY');
});

it('throws when setting null person_id_type', function () {
    (new PersonUpdate)->setPersonIdType(null);
})->throws(\InvalidArgumentException::class);

it('throws when setting invalid person_id_type', function () {
    (new PersonUpdate)->setPersonIdType('INVALID');
})->throws(\InvalidArgumentException::class);

it('sets and gets person_id_number', function () {
    $model = new PersonUpdate;
    $model->setPersonIdNumber('XY-987654');

    expect($model->getPersonIdNumber())->toBe('XY-987654');
});

it('throws when setting null person_id_number', function () {
    (new PersonUpdate)->setPersonIdNumber(null);
})->throws(\InvalidArgumentException::class);

it('throws when person_id_number exceeds 255 chars', function () {
    (new PersonUpdate)->setPersonIdNumber(str_repeat('x', 256));
})->throws(\InvalidArgumentException::class);

it('sets and gets person_id_expiration', function () {
    $model = new PersonUpdate;
    $model->setPersonIdExpiration('2028-06-30');

    expect($model->getPersonIdExpiration())->toBe('2028-06-30');
});

it('throws when setting null person_id_expiration', function () {
    (new PersonUpdate)->setPersonIdExpiration(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets person_birth_date', function () {
    $model = new PersonUpdate;
    $dt = new \DateTime('1990-03-20');
    $model->setPersonBirthDate($dt);

    expect($model->getPersonBirthDate())->toBe($dt);
});

it('throws when setting null person_birth_date', function () {
    (new PersonUpdate)->setPersonBirthDate(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets person_nationality', function () {
    $model = new PersonUpdate;
    $model->setPersonNationality('PL');

    expect($model->getPersonNationality())->toBe('PL');
});

it('throws when person_nationality is too long', function () {
    (new PersonUpdate)->setPersonNationality('POL');
})->throws(\InvalidArgumentException::class);

it('throws when person_nationality is too short', function () {
    (new PersonUpdate)->setPersonNationality('P');
})->throws(\InvalidArgumentException::class);

it('sets and gets person_pep_by', function () {
    $model = new PersonUpdate;
    $model->setPersonPepBy(PersonUpdate::PERSON_PEP_BY_RELATIVE);

    expect($model->getPersonPepBy())->toBe('RELATIVE');
});

it('throws when setting invalid person_pep_by', function () {
    (new PersonUpdate)->setPersonPepBy('INVALID');
})->throws(\InvalidArgumentException::class);

it('sets and gets person_pep_type', function () {
    $model = new PersonUpdate;
    $model->setPersonPepType(PersonUpdate::PERSON_PEP_TYPE_H);

    expect($model->getPersonPepType())->toBe('H');
});

it('throws when setting invalid person_pep_type', function () {
    (new PersonUpdate)->setPersonPepType('Z');
})->throws(\InvalidArgumentException::class);

it('sets and gets person_ownership_extent', function () {
    $model = new PersonUpdate;
    $model->setPersonOwnershipExtent('75%');

    expect($model->getPersonOwnershipExtent())->toBe('75%');
});

it('throws when setting null person_ownership_extent', function () {
    (new PersonUpdate)->setPersonOwnershipExtent(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets person_owner_company', function () {
    $model = new PersonUpdate;
    $model->setPersonOwnerCompany(false);

    expect($model->getPersonOwnerCompany())->toBeFalse();
});

it('throws when setting null person_owner_company', function () {
    (new PersonUpdate)->setPersonOwnerCompany(null);
})->throws(\InvalidArgumentException::class);

it('listInvalidProperties reports violations', function () {
    $model = new PersonUpdate;
    $model->offsetSet('person_id_type', 'INVALID');
    $model->offsetSet('person_name', str_repeat('x', 256));

    expect($model->listInvalidProperties())->toHaveCount(2);
});

it('valid returns false for empty model due to required fields', function () {
    expect((new PersonUpdate)->valid())->toBeFalse();
});

it('valid returns false for invalid model', function () {
    $model = new PersonUpdate;
    $model->offsetSet('person_pep_by', 'INVALID');

    expect($model->valid())->toBeFalse();
});

it('supports ArrayAccess', function () {
    $model = new PersonUpdate;
    $model->offsetSet('person_name', 'Updated');

    expect($model->offsetExists('person_name'))->toBeTrue()
        ->and($model->offsetGet('person_name'))->toBe('Updated')
        ->and($model->offsetGet('missing'))->toBeNull();

    $model->offsetUnset('person_name');
    expect($model->offsetExists('person_name'))->toBeFalse();
});

it('jsonSerialize and __toString work', function () {
    $model = new PersonUpdate;
    $model->setPersonName('Person');

    expect($model->jsonSerialize())->toBeObject();
    expect(json_decode((string) $model, true))->toBeArray();
});

it('toHeaderValue returns JSON string', function () {
    expect(json_decode((new PersonUpdate)->toHeaderValue()))->not->toBeNull();
});

it('static setters returns array', function () {
    expect(PersonUpdate::setters())->toBeArray()->toHaveKey('person_name');
});

it('isNullableSetToNull returns false for non-nullable property', function () {
    expect((new PersonUpdate)->isNullableSetToNull('person_name'))->toBeFalse();
});

it('offsetSet with null offset appends to array', function () {
    $model = new PersonUpdate;
    $model->offsetSet(null, 'extra');
    expect($model->offsetExists(0))->toBeTrue();
});

it('listInvalidProperties covers all remaining violations', function () {
    $model = new PersonUpdate;
    $model->offsetSet('person_id_number', str_repeat('x', 256));
    $model->offsetSet('person_birth_name', str_repeat('x', 256));
    $model->offsetSet('person_birth_place', str_repeat('x', 256));
    $model->offsetSet('person_mother_name', str_repeat('x', 256));
    $model->offsetSet('person_nationality', 'HUN');
    $model->offsetSet('person_nationality2', 'HUN');
    $model->offsetSet('person_country', 'HUN');
    $model->offsetSet('person_address', str_repeat('x', 256));
    $model->offsetSet('person_ownership_extent', str_repeat('x', 256));
    $model->offsetSet('person_ownership_type', str_repeat('x', 256));
    $model->offsetSet('person_pep_type', 'BAD');

    expect(count($model->listInvalidProperties()))->toBeGreaterThan(0);
});

it('listInvalidProperties covers nationality shorter than 2 chars', function () {
    $model = new PersonUpdate;
    $model->offsetSet('person_nationality', 'H');
    $model->offsetSet('person_nationality2', 'H');
    $model->offsetSet('person_country', 'H');

    expect(count($model->listInvalidProperties()))->toBeGreaterThan(0);
});

it('throws when person_birth_name is null', function () {
    (new PersonUpdate)->setPersonBirthName(null);
})->throws(\InvalidArgumentException::class);

it('throws when person_birth_name exceeds 255 chars', function () {
    (new PersonUpdate)->setPersonBirthName(str_repeat('x', 256));
})->throws(\InvalidArgumentException::class);

it('throws when person_birth_place is null', function () {
    (new PersonUpdate)->setPersonBirthPlace(null);
})->throws(\InvalidArgumentException::class);

it('throws when person_birth_place exceeds 255 chars', function () {
    (new PersonUpdate)->setPersonBirthPlace(str_repeat('x', 256));
})->throws(\InvalidArgumentException::class);

it('throws when person_mother_name is null', function () {
    (new PersonUpdate)->setPersonMotherName(null);
})->throws(\InvalidArgumentException::class);

it('throws when person_mother_name exceeds 255 chars', function () {
    (new PersonUpdate)->setPersonMotherName(str_repeat('x', 256));
})->throws(\InvalidArgumentException::class);

it('throws when person_nationality is null', function () {
    (new PersonUpdate)->setPersonNationality(null);
})->throws(\InvalidArgumentException::class);

it('throws when person_nationality2 is null', function () {
    (new PersonUpdate)->setPersonNationality2(null);
})->throws(\InvalidArgumentException::class);

it('throws when person_nationality2 exceeds 2 chars', function () {
    (new PersonUpdate)->setPersonNationality2('HUN');
})->throws(\InvalidArgumentException::class);

it('throws when person_nationality2 is less than 2 chars', function () {
    (new PersonUpdate)->setPersonNationality2('H');
})->throws(\InvalidArgumentException::class);

it('throws when person_country is null', function () {
    (new PersonUpdate)->setPersonCountry(null);
})->throws(\InvalidArgumentException::class);

it('throws when person_country exceeds 2 chars', function () {
    (new PersonUpdate)->setPersonCountry('HUN');
})->throws(\InvalidArgumentException::class);

it('throws when person_country is less than 2 chars', function () {
    (new PersonUpdate)->setPersonCountry('H');
})->throws(\InvalidArgumentException::class);

it('throws when person_address is null', function () {
    (new PersonUpdate)->setPersonAddress(null);
})->throws(\InvalidArgumentException::class);

it('throws when person_address exceeds 255 chars', function () {
    (new PersonUpdate)->setPersonAddress(str_repeat('x', 256));
})->throws(\InvalidArgumentException::class);

it('throws when person_ownership_extent exceeds 255 chars', function () {
    (new PersonUpdate)->setPersonOwnershipExtent(str_repeat('x', 256));
})->throws(\InvalidArgumentException::class);

it('throws when person_ownership_type is null', function () {
    (new PersonUpdate)->setPersonOwnershipType(null);
})->throws(\InvalidArgumentException::class);

it('throws when person_ownership_type exceeds 255 chars', function () {
    (new PersonUpdate)->setPersonOwnershipType(str_repeat('x', 256));
})->throws(\InvalidArgumentException::class);

it('throws when person_pep is null', function () {
    (new PersonUpdate)->setPersonPep(null);
})->throws(\InvalidArgumentException::class);

it('throws when person_pep_by is null', function () {
    (new PersonUpdate)->setPersonPepBy(null);
})->throws(\InvalidArgumentException::class);

it('throws when person_pep_disable_check is null', function () {
    (new PersonUpdate)->setPersonPepDisableCheck(null);
})->throws(\InvalidArgumentException::class);

it('throws when person_pep_type is null', function () {
    (new PersonUpdate)->setPersonPepType(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets person_birth_name', function () {
    $model = new PersonUpdate;
    $model->setPersonBirthName('Born Name');
    expect($model->getPersonBirthName())->toBe('Born Name');
});

it('sets and gets person_birth_place', function () {
    $model = new PersonUpdate;
    $model->setPersonBirthPlace('Budapest');
    expect($model->getPersonBirthPlace())->toBe('Budapest');
});

it('sets and gets person_mother_name', function () {
    $model = new PersonUpdate;
    $model->setPersonMotherName('Mother Name');
    expect($model->getPersonMotherName())->toBe('Mother Name');
});

it('sets and gets person_nationality2', function () {
    $model = new PersonUpdate;
    $model->setPersonNationality2('DE');
    expect($model->getPersonNationality2())->toBe('DE');
});

it('sets and gets person_country', function () {
    $model = new PersonUpdate;
    $model->setPersonCountry('AT');
    expect($model->getPersonCountry())->toBe('AT');
});

it('sets and gets person_address', function () {
    $model = new PersonUpdate;
    $model->setPersonAddress('1234 Main St');
    expect($model->getPersonAddress())->toBe('1234 Main St');
});

it('sets and gets person_ownership_type', function () {
    $model = new PersonUpdate;
    $model->setPersonOwnershipType('DIRECT');
    expect($model->getPersonOwnershipType())->toBe('DIRECT');
});

it('sets and gets person_pep', function () {
    $model = new PersonUpdate;
    $model->setPersonPep(true);
    expect($model->getPersonPep())->toBeTrue();
});

it('sets and gets person_pep_disable_check', function () {
    $model = new PersonUpdate;
    $model->setPersonPepDisableCheck(false);
    expect($model->getPersonPepDisableCheck())->toBeFalse();
});
