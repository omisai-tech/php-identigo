<?php

declare(strict_types=1);

use Omisai\Identigo\Model\PersonInsert;

it('can be constructed empty', function () {
    $model = new PersonInsert;

    expect($model->getPersonType())->toBeNull()
        ->and($model->getPersonName())->toBeNull();
});

it('returns correct model name', function () {
    expect((new PersonInsert)->getModelName())->toBe('PersonInsert');
});

it('has correct enum constants', function () {
    expect(PersonInsert::PERSON_TYPE_OWNER)->toBe('OWNER')
        ->and(PersonInsert::PERSON_TYPE_REPRESENTATIVE)->toBe('REPRESENTATIVE')
        ->and(PersonInsert::PERSON_TYPE_BENEFICIAL_OWNER)->toBe('BENEFICIAL_OWNER')
        ->and(PersonInsert::PERSON_PEP_BY_IN_PERSON)->toBe('IN_PERSON')
        ->and(PersonInsert::PERSON_PEP_TYPE_A)->toBe('A');
});

it('sets and gets person_type', function () {
    $model = new PersonInsert;
    $result = $model->setPersonType(PersonInsert::PERSON_TYPE_REPRESENTATIVE);

    expect($result)->toBe($model)
        ->and($model->getPersonType())->toBe('REPRESENTATIVE');
});

it('throws when setting null person_type', function () {
    (new PersonInsert)->setPersonType(null);
})->throws(\InvalidArgumentException::class);

it('throws when setting invalid person_type', function () {
    (new PersonInsert)->setPersonType('INVALID');
})->throws(\InvalidArgumentException::class);

it('sets and gets person_name', function () {
    $model = new PersonInsert;
    $model->setPersonName('Jane Smith');

    expect($model->getPersonName())->toBe('Jane Smith');
});

it('throws when setting null person_name', function () {
    (new PersonInsert)->setPersonName(null);
})->throws(\InvalidArgumentException::class);

it('throws when person_name exceeds 255 chars', function () {
    (new PersonInsert)->setPersonName(str_repeat('x', 256));
})->throws(\InvalidArgumentException::class);

it('sets and gets person_id_type', function () {
    $model = new PersonInsert;
    $model->setPersonIdType(PersonInsert::PERSON_ID_TYPE_SZEMELYI_IGAZOLVANY);

    expect($model->getPersonIdType())->toBe('SZEMELYI_IGAZOLVANY');
});

it('throws when setting null person_id_type', function () {
    (new PersonInsert)->setPersonIdType(null);
})->throws(\InvalidArgumentException::class);

it('throws when setting invalid person_id_type', function () {
    (new PersonInsert)->setPersonIdType('WRONG');
})->throws(\InvalidArgumentException::class);

it('sets and gets person_nationality exactly 2 chars', function () {
    $model = new PersonInsert;
    $model->setPersonNationality('HU');

    expect($model->getPersonNationality())->toBe('HU');
});

it('throws when setting null person_nationality', function () {
    (new PersonInsert)->setPersonNationality(null);
})->throws(\InvalidArgumentException::class);

it('throws when person_nationality exceeds 2 chars', function () {
    (new PersonInsert)->setPersonNationality('HUN');
})->throws(\InvalidArgumentException::class);

it('throws when person_nationality less than 2 chars', function () {
    (new PersonInsert)->setPersonNationality('H');
})->throws(\InvalidArgumentException::class);

it('sets and gets person_ownership_extent', function () {
    $model = new PersonInsert;
    $model->setPersonOwnershipExtent('50%');

    expect($model->getPersonOwnershipExtent())->toBe('50%');
});

it('throws when setting null person_ownership_extent', function () {
    (new PersonInsert)->setPersonOwnershipExtent(null);
})->throws(\InvalidArgumentException::class);

it('throws when person_ownership_extent exceeds 255 chars', function () {
    (new PersonInsert)->setPersonOwnershipExtent(str_repeat('x', 256));
})->throws(\InvalidArgumentException::class);

it('sets and gets person_ownership_type', function () {
    $model = new PersonInsert;
    $model->setPersonOwnershipType('DIRECT');

    expect($model->getPersonOwnershipType())->toBe('DIRECT');
});

it('throws when setting null person_ownership_type', function () {
    (new PersonInsert)->setPersonOwnershipType(null);
})->throws(\InvalidArgumentException::class);

it('throws when person_ownership_type exceeds 255 chars', function () {
    (new PersonInsert)->setPersonOwnershipType(str_repeat('x', 256));
})->throws(\InvalidArgumentException::class);

it('sets and gets person_pep', function () {
    $model = new PersonInsert;
    $model->setPersonPep(true);

    expect($model->getPersonPep())->toBeTrue();
});

it('throws when setting null person_pep', function () {
    (new PersonInsert)->setPersonPep(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets person_pep_by', function () {
    $model = new PersonInsert;
    $model->setPersonPepBy(PersonInsert::PERSON_PEP_BY_FRIEND);

    expect($model->getPersonPepBy())->toBe('FRIEND');
});

it('throws when setting null person_pep_by', function () {
    (new PersonInsert)->setPersonPepBy(null);
})->throws(\InvalidArgumentException::class);

it('throws when setting invalid person_pep_by', function () {
    (new PersonInsert)->setPersonPepBy('UNKNOWN');
})->throws(\InvalidArgumentException::class);

it('sets and gets person_pep_type', function () {
    $model = new PersonInsert;
    $model->setPersonPepType(PersonInsert::PERSON_PEP_TYPE_D);

    expect($model->getPersonPepType())->toBe('D');
});

it('throws when setting null person_pep_type', function () {
    (new PersonInsert)->setPersonPepType(null);
})->throws(\InvalidArgumentException::class);

it('throws when setting invalid person_pep_type', function () {
    (new PersonInsert)->setPersonPepType('Z');
})->throws(\InvalidArgumentException::class);

it('sets and gets person_owner_company', function () {
    $model = new PersonInsert;
    $model->setPersonOwnerCompany(false);

    expect($model->getPersonOwnerCompany())->toBeFalse();
});

it('throws when setting null person_owner_company', function () {
    (new PersonInsert)->setPersonOwnerCompany(null);
})->throws(\InvalidArgumentException::class);

it('listInvalidProperties reports violations', function () {
    $model = new PersonInsert;
    $model->offsetSet('person_type', 'BAD');
    $model->offsetSet('person_name', str_repeat('x', 256));
    $model->offsetSet('person_nationality', 'HUN');

    expect($model->listInvalidProperties())->toHaveCount(3);
});

it('valid returns false for empty model due to required fields', function () {
    expect((new PersonInsert)->valid())->toBeFalse();
});

it('valid returns false for invalid model', function () {
    $model = new PersonInsert;
    $model->offsetSet('person_pep_type', 'Z');

    expect($model->valid())->toBeFalse();
});

it('supports ArrayAccess', function () {
    $model = new PersonInsert;
    $model->offsetSet('person_name', 'Test');

    expect($model->offsetExists('person_name'))->toBeTrue()
        ->and($model->offsetGet('person_name'))->toBe('Test')
        ->and($model->offsetGet('missing'))->toBeNull();

    $model->offsetUnset('person_name');
    expect($model->offsetExists('person_name'))->toBeFalse();
});

it('jsonSerialize and __toString work', function () {
    $model = new PersonInsert;
    $model->setPersonName('Test Person');

    expect($model->jsonSerialize())->toBeObject();
    expect(json_decode((string) $model, true))->toBeArray();
});

it('toHeaderValue returns JSON string', function () {
    expect(json_decode((new PersonInsert)->toHeaderValue()))->not->toBeNull();
});

it('static setters returns array', function () {
    expect(PersonInsert::setters())->toBeArray()->toHaveKey('person_type');
});

it('isNullableSetToNull returns false for non-nullable property', function () {
    expect((new PersonInsert)->isNullableSetToNull('person_name'))->toBeFalse();
});

it('offsetSet with null offset appends to array', function () {
    $model = new PersonInsert;
    $model->offsetSet(null, 'extra');
    expect($model->offsetExists(0))->toBeTrue();
});

it('listInvalidProperties covers all length and enum violations', function () {
    $model = new PersonInsert;
    $model->offsetSet('person_id_type', 'BAD_TYPE');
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
    $model->offsetSet('person_pep_by', 'BAD_BY');
    $model->offsetSet('person_pep_type', 'BAD_TYPE2');

    expect(count($model->listInvalidProperties()))->toBeGreaterThan(0);
});

it('listInvalidProperties covers nationality shorter than 2 chars', function () {
    $model = new PersonInsert;
    $model->offsetSet('person_nationality', 'H');
    $model->offsetSet('person_nationality2', 'H');
    $model->offsetSet('person_country', 'H');

    expect(count($model->listInvalidProperties()))->toBeGreaterThan(0);
});

it('throws when person_id_number is null', function () {
    (new PersonInsert)->setPersonIdNumber(null);
})->throws(\InvalidArgumentException::class);

it('throws when person_id_number exceeds 255 chars', function () {
    (new PersonInsert)->setPersonIdNumber(str_repeat('x', 256));
})->throws(\InvalidArgumentException::class);

it('throws when person_id_expiration is null', function () {
    (new PersonInsert)->setPersonIdExpiration(null);
})->throws(\InvalidArgumentException::class);

it('throws when person_birth_name is null', function () {
    (new PersonInsert)->setPersonBirthName(null);
})->throws(\InvalidArgumentException::class);

it('throws when person_birth_name exceeds 255 chars', function () {
    (new PersonInsert)->setPersonBirthName(str_repeat('x', 256));
})->throws(\InvalidArgumentException::class);

it('throws when person_birth_place is null', function () {
    (new PersonInsert)->setPersonBirthPlace(null);
})->throws(\InvalidArgumentException::class);

it('throws when person_birth_place exceeds 255 chars', function () {
    (new PersonInsert)->setPersonBirthPlace(str_repeat('x', 256));
})->throws(\InvalidArgumentException::class);

it('throws when person_birth_date is null', function () {
    (new PersonInsert)->setPersonBirthDate(null);
})->throws(\InvalidArgumentException::class);

it('throws when person_mother_name is null', function () {
    (new PersonInsert)->setPersonMotherName(null);
})->throws(\InvalidArgumentException::class);

it('throws when person_mother_name exceeds 255 chars', function () {
    (new PersonInsert)->setPersonMotherName(str_repeat('x', 256));
})->throws(\InvalidArgumentException::class);

it('throws when person_nationality2 is null', function () {
    (new PersonInsert)->setPersonNationality2(null);
})->throws(\InvalidArgumentException::class);

it('throws when person_nationality2 exceeds 2 chars', function () {
    (new PersonInsert)->setPersonNationality2('HUN');
})->throws(\InvalidArgumentException::class);

it('throws when person_nationality2 is less than 2 chars', function () {
    (new PersonInsert)->setPersonNationality2('H');
})->throws(\InvalidArgumentException::class);

it('throws when person_country is null', function () {
    (new PersonInsert)->setPersonCountry(null);
})->throws(\InvalidArgumentException::class);

it('throws when person_country exceeds 2 chars', function () {
    (new PersonInsert)->setPersonCountry('HUN');
})->throws(\InvalidArgumentException::class);

it('throws when person_country is less than 2 chars', function () {
    (new PersonInsert)->setPersonCountry('H');
})->throws(\InvalidArgumentException::class);

it('throws when person_address is null', function () {
    (new PersonInsert)->setPersonAddress(null);
})->throws(\InvalidArgumentException::class);

it('throws when person_address exceeds 255 chars', function () {
    (new PersonInsert)->setPersonAddress(str_repeat('x', 256));
})->throws(\InvalidArgumentException::class);

it('throws when person_pep_disable_check is null', function () {
    (new PersonInsert)->setPersonPepDisableCheck(null);
})->throws(\InvalidArgumentException::class);

it('throws when person_pep_type is null', function () {
    (new PersonInsert)->setPersonPepType(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets person_id_number', function () {
    $model = new PersonInsert;
    $model->setPersonIdNumber('PASS-123456');
    expect($model->getPersonIdNumber())->toBe('PASS-123456');
});

it('sets and gets person_id_expiration', function () {
    $model = new PersonInsert;
    $model->setPersonIdExpiration('2028-12-31');
    expect($model->getPersonIdExpiration())->toBe('2028-12-31');
});

it('sets and gets person_birth_name', function () {
    $model = new PersonInsert;
    $model->setPersonBirthName('Born Name');
    expect($model->getPersonBirthName())->toBe('Born Name');
});

it('sets and gets person_birth_place', function () {
    $model = new PersonInsert;
    $model->setPersonBirthPlace('Budapest');
    expect($model->getPersonBirthPlace())->toBe('Budapest');
});

it('sets and gets person_birth_date', function () {
    $model = new PersonInsert;
    $dt = new \DateTime('1990-01-01');
    $model->setPersonBirthDate($dt);
    expect($model->getPersonBirthDate())->toBe($dt);
});

it('sets and gets person_mother_name', function () {
    $model = new PersonInsert;
    $model->setPersonMotherName('Mother Name');
    expect($model->getPersonMotherName())->toBe('Mother Name');
});

it('sets and gets person_nationality2', function () {
    $model = new PersonInsert;
    $model->setPersonNationality2('DE');
    expect($model->getPersonNationality2())->toBe('DE');
});

it('sets and gets person_country', function () {
    $model = new PersonInsert;
    $model->setPersonCountry('AT');
    expect($model->getPersonCountry())->toBe('AT');
});

it('sets and gets person_address', function () {
    $model = new PersonInsert;
    $model->setPersonAddress('1234 Main Street');
    expect($model->getPersonAddress())->toBe('1234 Main Street');
});

it('sets and gets person_pep_disable_check', function () {
    $model = new PersonInsert;
    $model->setPersonPepDisableCheck(true);
    expect($model->getPersonPepDisableCheck())->toBeTrue();
});
