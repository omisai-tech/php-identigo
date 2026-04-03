<?php

declare(strict_types=1);

use Omisai\Identigo\Model\PartnerUpdate;

it('can be constructed empty', function () {
    $model = new PartnerUpdate;

    expect($model->getPartnerStatus())->toBeNull()
        ->and($model->getPartnerName())->toBeNull();
});

it('returns correct model name', function () {
    expect((new PartnerUpdate)->getModelName())->toBe('PartnerUpdate');
});

it('has correct enum constants', function () {
    expect(PartnerUpdate::PARTNER_STATUS_ACTIVE)->toBe('ACTIVE')
        ->and(PartnerUpdate::PARTNER_STATUS_INACTIVE)->toBe('INACTIVE')
        ->and(PartnerUpdate::PARTNER_PEP_BY_IN_PERSON)->toBe('IN_PERSON')
        ->and(PartnerUpdate::PARTNER_PEP_TYPE_A)->toBe('A')
        ->and(PartnerUpdate::PARTNER_PEP_TYPE_H)->toBe('H');
});

it('sets and gets partner_status', function () {
    $model = new PartnerUpdate;
    $result = $model->setPartnerStatus(PartnerUpdate::PARTNER_STATUS_ACTIVE);

    expect($result)->toBe($model)
        ->and($model->getPartnerStatus())->toBe('ACTIVE');
});

it('throws when setting null partner_status', function () {
    (new PartnerUpdate)->setPartnerStatus(null);
})->throws(\InvalidArgumentException::class);

it('throws when setting invalid partner_status', function () {
    (new PartnerUpdate)->setPartnerStatus('UNKNOWN');
})->throws(\InvalidArgumentException::class);

it('sets and gets contract_start_date', function () {
    $model = new PartnerUpdate;
    $dt = new \DateTime('2024-01-01');
    $model->setContractStartDate($dt);

    expect($model->getContractStartDate())->toBe($dt);
});

it('throws when setting null contract_start_date', function () {
    (new PartnerUpdate)->setContractStartDate(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets contract_end_date', function () {
    $model = new PartnerUpdate;
    $dt = new \DateTime('2025-12-31');
    $model->setContractEndDate($dt);

    expect($model->getContractEndDate())->toBe($dt);
});

it('throws when setting null contract_end_date', function () {
    (new PartnerUpdate)->setContractEndDate(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_name', function () {
    $model = new PartnerUpdate;
    $model->setPartnerName('Updated Corp');

    expect($model->getPartnerName())->toBe('Updated Corp');
});

it('throws when setting null partner_name', function () {
    (new PartnerUpdate)->setPartnerName(null);
})->throws(\InvalidArgumentException::class);

it('throws when partner_name exceeds 255 chars', function () {
    (new PartnerUpdate)->setPartnerName(str_repeat('x', 256));
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_tax_id', function () {
    $model = new PartnerUpdate;
    $model->setPartnerTaxId('9876543210123');

    expect($model->getPartnerTaxId())->toBe('9876543210123');
});

it('throws when partner_tax_id exceeds 13 chars', function () {
    (new PartnerUpdate)->setPartnerTaxId(str_repeat('9', 14));
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_id_type', function () {
    $model = new PartnerUpdate;
    $model->setPartnerIdType(PartnerUpdate::PARTNER_ID_TYPE_UTLEVEL);

    expect($model->getPartnerIdType())->toBe('UTLEVEL');
});

it('throws when setting invalid partner_id_type', function () {
    (new PartnerUpdate)->setPartnerIdType('WRONG');
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_id_number within 255 chars', function () {
    $model = new PartnerUpdate;
    $model->setPartnerIdNumber('AB-123456');

    expect($model->getPartnerIdNumber())->toBe('AB-123456');
});

it('throws when partner_id_number exceeds 255 chars', function () {
    (new PartnerUpdate)->setPartnerIdNumber(str_repeat('x', 256));
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_nationality', function () {
    $model = new PartnerUpdate;
    $model->setPartnerNationality('FR');

    expect($model->getPartnerNationality())->toBe('FR');
});

it('throws when partner_nationality is too long', function () {
    (new PartnerUpdate)->setPartnerNationality('FRA');
})->throws(\InvalidArgumentException::class);

it('throws when partner_nationality is too short', function () {
    (new PartnerUpdate)->setPartnerNationality('F');
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_nationality2', function () {
    $model = new PartnerUpdate;
    $model->setPartnerNationality2('IT');

    expect($model->getPartnerNationality2())->toBe('IT');
});

it('sets and gets partner_country', function () {
    $model = new PartnerUpdate;
    $model->setPartnerCountry('ES');

    expect($model->getPartnerCountry())->toBe('ES');
});

it('sets and gets partner_pep_by', function () {
    $model = new PartnerUpdate;
    $model->setPartnerPepBy(PartnerUpdate::PARTNER_PEP_BY_FRIEND);

    expect($model->getPartnerPepBy())->toBe('FRIEND');
});

it('throws when setting invalid partner_pep_by', function () {
    (new PartnerUpdate)->setPartnerPepBy('INVALID');
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_pep_type', function () {
    $model = new PartnerUpdate;
    $model->setPartnerPepType(PartnerUpdate::PARTNER_PEP_TYPE_H);

    expect($model->getPartnerPepType())->toBe('H');
});

it('throws when setting invalid partner_pep_type', function () {
    (new PartnerUpdate)->setPartnerPepType('Z');
})->throws(\InvalidArgumentException::class);

it('sets and gets providers array', function () {
    $model = new PartnerUpdate;
    $model->setProviders([]);

    expect($model->getProviders())->toBeArray();
});

it('throws when setting null providers', function () {
    (new PartnerUpdate)->setProviders(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets company_groups array', function () {
    $model = new PartnerUpdate;
    $model->setCompanyGroups([]);

    expect($model->getCompanyGroups())->toBeArray();
});

it('throws when setting null company_groups', function () {
    (new PartnerUpdate)->setCompanyGroups(null);
})->throws(\InvalidArgumentException::class);

it('listInvalidProperties reports violations', function () {
    $model = new PartnerUpdate;
    $model->offsetSet('partner_status', 'BAD');
    $model->offsetSet('partner_name', str_repeat('x', 256));

    expect($model->listInvalidProperties())->toHaveCount(2);
});

it('valid returns true for empty model', function () {
    expect((new PartnerUpdate)->valid())->toBeTrue();
});

it('valid returns false for invalid model', function () {
    $model = new PartnerUpdate;
    $model->offsetSet('partner_id_type', 'INVALID');

    expect($model->valid())->toBeFalse();
});

it('supports ArrayAccess', function () {
    $model = new PartnerUpdate;
    $model->offsetSet('partner_name', 'Updated Name');

    expect($model->offsetExists('partner_name'))->toBeTrue()
        ->and($model->offsetGet('partner_name'))->toBe('Updated Name')
        ->and($model->offsetGet('missing'))->toBeNull();

    $model->offsetUnset('partner_name');
    expect($model->offsetExists('partner_name'))->toBeFalse();
});

it('jsonSerialize and __toString work', function () {
    $model = new PartnerUpdate;
    $model->setPartnerName('Corp');

    expect($model->jsonSerialize())->toBeObject();
    expect(json_decode((string) $model, true))->toBeArray();
});

it('toHeaderValue returns JSON string', function () {
    expect(json_decode((new PartnerUpdate)->toHeaderValue()))->not->toBeNull();
});

it('static setters returns array', function () {
    expect(PartnerUpdate::setters())->toBeArray()->toHaveKey('partner_status');
});

it('isNullableSetToNull returns false for non-nullable property', function () {
    expect((new PartnerUpdate)->isNullableSetToNull('partner_name'))->toBeFalse();
});

it('offsetSet with null offset appends to array', function () {
    $model = new PartnerUpdate;
    $model->offsetSet(null, 'extra');
    expect($model->offsetExists(0))->toBeTrue();
});

it('listInvalidProperties covers all length and enum violations', function () {
    $model = new PartnerUpdate;
    $model->offsetSet('partner_tax_id', str_repeat('9', 14));
    $model->offsetSet('partner_id_number', str_repeat('x', 256));
    $model->offsetSet('partner_birth_name', str_repeat('x', 256));
    $model->offsetSet('partner_birth_place', str_repeat('x', 256));
    $model->offsetSet('partner_mother_name', str_repeat('x', 256));
    $model->offsetSet('partner_nationality', 'HUN');
    $model->offsetSet('partner_nationality2', 'HUN');
    $model->offsetSet('partner_country', 'HUN');
    $model->offsetSet('partner_address', str_repeat('x', 256));
    $model->offsetSet('partner_pep_by', 'INVALID_BY');
    $model->offsetSet('partner_pep_type', 'Z');

    expect(count($model->listInvalidProperties()))->toBeGreaterThan(0);
});

it('listInvalidProperties covers nationality shorter than 2 chars', function () {
    $model = new PartnerUpdate;
    $model->offsetSet('partner_nationality', 'H');
    $model->offsetSet('partner_nationality2', 'H');
    $model->offsetSet('partner_country', 'H');

    expect(count($model->listInvalidProperties()))->toBeGreaterThan(0);
});

it('throws when partner_tax_id is null', function () {
    (new PartnerUpdate)->setPartnerTaxId(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets foreign_owner', function () {
    $model = new PartnerUpdate;
    $model->setForeignOwner(true);
    expect($model->getForeignOwner())->toBeTrue();
});

it('throws when foreign_owner is null', function () {
    (new PartnerUpdate)->setForeignOwner(null);
})->throws(\InvalidArgumentException::class);

it('throws when partner_id_type is null', function () {
    (new PartnerUpdate)->setPartnerIdType(null);
})->throws(\InvalidArgumentException::class);

it('throws when partner_id_number is null', function () {
    (new PartnerUpdate)->setPartnerIdNumber(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_id_expiration', function () {
    $model = new PartnerUpdate;
    $model->setPartnerIdExpiration('2028-01-01');
    expect($model->getPartnerIdExpiration())->toBe('2028-01-01');
});

it('throws when partner_id_expiration is null', function () {
    (new PartnerUpdate)->setPartnerIdExpiration(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_birth_name', function () {
    $model = new PartnerUpdate;
    $model->setPartnerBirthName('Birth Name');
    expect($model->getPartnerBirthName())->toBe('Birth Name');
});

it('throws when partner_birth_name is null', function () {
    (new PartnerUpdate)->setPartnerBirthName(null);
})->throws(\InvalidArgumentException::class);

it('throws when partner_birth_name exceeds 255 chars', function () {
    (new PartnerUpdate)->setPartnerBirthName(str_repeat('x', 256));
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_birth_place', function () {
    $model = new PartnerUpdate;
    $model->setPartnerBirthPlace('Budapest');
    expect($model->getPartnerBirthPlace())->toBe('Budapest');
});

it('throws when partner_birth_place is null', function () {
    (new PartnerUpdate)->setPartnerBirthPlace(null);
})->throws(\InvalidArgumentException::class);

it('throws when partner_birth_place exceeds 255 chars', function () {
    (new PartnerUpdate)->setPartnerBirthPlace(str_repeat('x', 256));
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_birth_date', function () {
    $model = new PartnerUpdate;
    $dt = new \DateTime('1985-05-15');
    $model->setPartnerBirthDate($dt);
    expect($model->getPartnerBirthDate())->toBe($dt);
});

it('throws when partner_birth_date is null', function () {
    (new PartnerUpdate)->setPartnerBirthDate(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_mother_name', function () {
    $model = new PartnerUpdate;
    $model->setPartnerMotherName('Mother Name');
    expect($model->getPartnerMotherName())->toBe('Mother Name');
});

it('throws when partner_mother_name is null', function () {
    (new PartnerUpdate)->setPartnerMotherName(null);
})->throws(\InvalidArgumentException::class);

it('throws when partner_mother_name exceeds 255 chars', function () {
    (new PartnerUpdate)->setPartnerMotherName(str_repeat('x', 256));
})->throws(\InvalidArgumentException::class);

it('throws when partner_nationality is null', function () {
    (new PartnerUpdate)->setPartnerNationality(null);
})->throws(\InvalidArgumentException::class);

it('throws when partner_nationality2 is null', function () {
    (new PartnerUpdate)->setPartnerNationality2(null);
})->throws(\InvalidArgumentException::class);

it('throws when partner_nationality2 exceeds 2 chars', function () {
    (new PartnerUpdate)->setPartnerNationality2('HUN');
})->throws(\InvalidArgumentException::class);

it('throws when partner_nationality2 is less than 2 chars', function () {
    (new PartnerUpdate)->setPartnerNationality2('H');
})->throws(\InvalidArgumentException::class);

it('throws when partner_country is null', function () {
    (new PartnerUpdate)->setPartnerCountry(null);
})->throws(\InvalidArgumentException::class);

it('throws when partner_country exceeds 2 chars', function () {
    (new PartnerUpdate)->setPartnerCountry('HUN');
})->throws(\InvalidArgumentException::class);

it('throws when partner_country is less than 2 chars', function () {
    (new PartnerUpdate)->setPartnerCountry('H');
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_address', function () {
    $model = new PartnerUpdate;
    $model->setPartnerAddress('1234 Main St');
    expect($model->getPartnerAddress())->toBe('1234 Main St');
});

it('throws when partner_address is null', function () {
    (new PartnerUpdate)->setPartnerAddress(null);
})->throws(\InvalidArgumentException::class);

it('throws when partner_address exceeds 255 chars', function () {
    (new PartnerUpdate)->setPartnerAddress(str_repeat('x', 256));
})->throws(\InvalidArgumentException::class);

it('throws when partner_pep is null', function () {
    (new PartnerUpdate)->setPartnerPep(null);
})->throws(\InvalidArgumentException::class);

it('throws when partner_pep_by is null', function () {
    (new PartnerUpdate)->setPartnerPepBy(null);
})->throws(\InvalidArgumentException::class);

it('throws when partner_pep_disable_check is null', function () {
    (new PartnerUpdate)->setPartnerPepDisableCheck(null);
})->throws(\InvalidArgumentException::class);

it('throws when partner_pep_type is null', function () {
    (new PartnerUpdate)->setPartnerPepType(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_note', function () {
    $model = new PartnerUpdate;
    $model->setPartnerNote('A note');
    expect($model->getPartnerNote())->toBe('A note');
});

it('throws when partner_note is null', function () {
    (new PartnerUpdate)->setPartnerNote(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_pep_disable_check', function () {
    $model = new PartnerUpdate;
    $model->setPartnerPepDisableCheck(true);
    expect($model->getPartnerPepDisableCheck())->toBeTrue();
});

it('sets and gets partner_pep_type successful', function () {
    $model = new PartnerUpdate;
    $model->setPartnerPepType(PartnerUpdate::PARTNER_PEP_TYPE_A);
    expect($model->getPartnerPepType())->toBe('A');
});

it('sets and gets partner_pep', function () {
    $model = new PartnerUpdate;
    $model->setPartnerPep(true);
    expect($model->getPartnerPep())->toBeTrue();
});
