<?php

declare(strict_types=1);

use Omisai\Identigo\Model\PartnerInsert;

it('can be constructed empty', function () {
    $model = new PartnerInsert;

    expect($model->getPartnerType())->toBeNull()
        ->and($model->getPartnerName())->toBeNull()
        ->and($model->getPartnerPep())->toBeNull();
});

it('returns correct model name', function () {
    expect((new PartnerInsert)->getModelName())->toBe('PartnerInsert');
});

it('has correct enum constants', function () {
    expect(PartnerInsert::PARTNER_TYPE_TAX)->toBe('TAX')
        ->and(PartnerInsert::PARTNER_TYPE_NOTAX)->toBe('NOTAX')
        ->and(PartnerInsert::PARTNER_STATUS_ACTIVE)->toBe('ACTIVE')
        ->and(PartnerInsert::PARTNER_STATUS_INACTIVE)->toBe('INACTIVE')
        ->and(PartnerInsert::PARTNER_PEP_BY_IN_PERSON)->toBe('IN_PERSON')
        ->and(PartnerInsert::PARTNER_PEP_BY_RELATIVE)->toBe('RELATIVE')
        ->and(PartnerInsert::PARTNER_PEP_BY_FRIEND)->toBe('FRIEND')
        ->and(PartnerInsert::PARTNER_PEP_TYPE_A)->toBe('A')
        ->and(PartnerInsert::PARTNER_PEP_TYPE_H)->toBe('H');
});

it('sets and gets partner_type', function () {
    $model = new PartnerInsert;
    $result = $model->setPartnerType(PartnerInsert::PARTNER_TYPE_NOTAX);

    expect($result)->toBe($model)
        ->and($model->getPartnerType())->toBe('NOTAX');
});

it('throws when setting null partner_type', function () {
    (new PartnerInsert)->setPartnerType(null);
})->throws(\InvalidArgumentException::class);

it('throws when setting invalid partner_type', function () {
    (new PartnerInsert)->setPartnerType('INVALID');
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_status', function () {
    $model = new PartnerInsert;
    $model->setPartnerStatus(PartnerInsert::PARTNER_STATUS_INACTIVE);

    expect($model->getPartnerStatus())->toBe('INACTIVE');
});

it('throws when setting null partner_status', function () {
    (new PartnerInsert)->setPartnerStatus(null);
})->throws(\InvalidArgumentException::class);

it('throws when setting invalid partner_status', function () {
    (new PartnerInsert)->setPartnerStatus('UNKNOWN');
})->throws(\InvalidArgumentException::class);

it('sets and gets contract_start_date', function () {
    $model = new PartnerInsert;
    $dt = new \DateTime('2024-01-01');
    $model->setContractStartDate($dt);

    expect($model->getContractStartDate())->toBe($dt);
});

it('throws when setting null contract_start_date', function () {
    (new PartnerInsert)->setContractStartDate(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets contract_end_date', function () {
    $model = new PartnerInsert;
    $dt = new \DateTime('2024-12-31');
    $model->setContractEndDate($dt);

    expect($model->getContractEndDate())->toBe($dt);
});

it('throws when setting null contract_end_date', function () {
    (new PartnerInsert)->setContractEndDate(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_name', function () {
    $model = new PartnerInsert;
    $model->setPartnerName('Test Partner');

    expect($model->getPartnerName())->toBe('Test Partner');
});

it('throws when setting null partner_name', function () {
    (new PartnerInsert)->setPartnerName(null);
})->throws(\InvalidArgumentException::class);

it('throws when partner_name exceeds 255 chars', function () {
    (new PartnerInsert)->setPartnerName(str_repeat('x', 256));
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_tax_id', function () {
    $model = new PartnerInsert;
    $model->setPartnerTaxId('1234567890123');

    expect($model->getPartnerTaxId())->toBe('1234567890123');
});

it('throws when setting null partner_tax_id', function () {
    (new PartnerInsert)->setPartnerTaxId(null);
})->throws(\InvalidArgumentException::class);

it('throws when partner_tax_id exceeds 13 chars', function () {
    (new PartnerInsert)->setPartnerTaxId(str_repeat('x', 14));
})->throws(\InvalidArgumentException::class);

it('sets and gets load_external_data', function () {
    $model = new PartnerInsert;
    $model->setLoadExternalData(true);

    expect($model->getLoadExternalData())->toBeTrue();
});

it('throws when setting null load_external_data', function () {
    (new PartnerInsert)->setLoadExternalData(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets foreign_owner', function () {
    $model = new PartnerInsert;
    $model->setForeignOwner(false);

    expect($model->getForeignOwner())->toBeFalse();
});

it('throws when setting null foreign_owner', function () {
    (new PartnerInsert)->setForeignOwner(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_id_type', function () {
    $model = new PartnerInsert;
    $model->setPartnerIdType(PartnerInsert::PARTNER_ID_TYPE_JOGOSITVANY);

    expect($model->getPartnerIdType())->toBe('JOGOSITVANY');
});

it('throws when setting null partner_id_type', function () {
    (new PartnerInsert)->setPartnerIdType(null);
})->throws(\InvalidArgumentException::class);

it('throws when setting invalid partner_id_type', function () {
    (new PartnerInsert)->setPartnerIdType('INVALID');
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_id_number', function () {
    $model = new PartnerInsert;
    $model->setPartnerIdNumber('ID123456');

    expect($model->getPartnerIdNumber())->toBe('ID123456');
});

it('throws when setting null partner_id_number', function () {
    (new PartnerInsert)->setPartnerIdNumber(null);
})->throws(\InvalidArgumentException::class);

it('throws when partner_id_number exceeds 255 chars', function () {
    (new PartnerInsert)->setPartnerIdNumber(str_repeat('x', 256));
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_id_expiration', function () {
    $model = new PartnerInsert;
    $model->setPartnerIdExpiration('2030-01-01');

    expect($model->getPartnerIdExpiration())->toBe('2030-01-01');
});

it('throws when setting null partner_id_expiration', function () {
    (new PartnerInsert)->setPartnerIdExpiration(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_nationality with exactly 2 chars', function () {
    $model = new PartnerInsert;
    $model->setPartnerNationality('HU');

    expect($model->getPartnerNationality())->toBe('HU');
});

it('throws when setting null partner_nationality', function () {
    (new PartnerInsert)->setPartnerNationality(null);
})->throws(\InvalidArgumentException::class);

it('throws when partner_nationality exceeds 2 chars', function () {
    (new PartnerInsert)->setPartnerNationality('HUN');
})->throws(\InvalidArgumentException::class);

it('throws when partner_nationality less than 2 chars', function () {
    (new PartnerInsert)->setPartnerNationality('H');
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_nationality2', function () {
    $model = new PartnerInsert;
    $model->setPartnerNationality2('DE');

    expect($model->getPartnerNationality2())->toBe('DE');
});

it('throws when partner_nationality2 is invalid length', function () {
    (new PartnerInsert)->setPartnerNationality2('DEU');
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_country', function () {
    $model = new PartnerInsert;
    $model->setPartnerCountry('AT');

    expect($model->getPartnerCountry())->toBe('AT');
});

it('throws when partner_country is invalid length', function () {
    (new PartnerInsert)->setPartnerCountry('AUT');
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_address', function () {
    $model = new PartnerInsert;
    $model->setPartnerAddress('Vienna, Austria');

    expect($model->getPartnerAddress())->toBe('Vienna, Austria');
});

it('throws when setting null partner_address', function () {
    (new PartnerInsert)->setPartnerAddress(null);
})->throws(\InvalidArgumentException::class);

it('throws when partner_address exceeds 255 chars', function () {
    (new PartnerInsert)->setPartnerAddress(str_repeat('x', 256));
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_pep', function () {
    $model = new PartnerInsert;
    $model->setPartnerPep(true);

    expect($model->getPartnerPep())->toBeTrue();
});

it('throws when setting null partner_pep', function () {
    (new PartnerInsert)->setPartnerPep(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_pep_by', function () {
    $model = new PartnerInsert;
    $model->setPartnerPepBy(PartnerInsert::PARTNER_PEP_BY_RELATIVE);

    expect($model->getPartnerPepBy())->toBe('RELATIVE');
});

it('throws when setting null partner_pep_by', function () {
    (new PartnerInsert)->setPartnerPepBy(null);
})->throws(\InvalidArgumentException::class);

it('throws when setting invalid partner_pep_by', function () {
    (new PartnerInsert)->setPartnerPepBy('UNKNOWN');
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_pep_disable_check', function () {
    $model = new PartnerInsert;
    $model->setPartnerPepDisableCheck(false);

    expect($model->getPartnerPepDisableCheck())->toBeFalse();
});

it('throws when setting null partner_pep_disable_check', function () {
    (new PartnerInsert)->setPartnerPepDisableCheck(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_pep_type', function () {
    $model = new PartnerInsert;
    $model->setPartnerPepType(PartnerInsert::PARTNER_PEP_TYPE_C);

    expect($model->getPartnerPepType())->toBe('C');
});

it('throws when setting null partner_pep_type', function () {
    (new PartnerInsert)->setPartnerPepType(null);
})->throws(\InvalidArgumentException::class);

it('throws when setting invalid partner_pep_type', function () {
    (new PartnerInsert)->setPartnerPepType('Z');
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_note', function () {
    $model = new PartnerInsert;
    $model->setPartnerNote('Some note here');

    expect($model->getPartnerNote())->toBe('Some note here');
});

it('throws when setting null partner_note', function () {
    (new PartnerInsert)->setPartnerNote(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets providers', function () {
    $model = new PartnerInsert;
    $model->setProviders([]);

    expect($model->getProviders())->toBeArray();
});

it('throws when setting null providers', function () {
    (new PartnerInsert)->setProviders(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets company_groups', function () {
    $model = new PartnerInsert;
    $model->setCompanyGroups([]);

    expect($model->getCompanyGroups())->toBeArray();
});

it('throws when setting null company_groups', function () {
    (new PartnerInsert)->setCompanyGroups(null);
})->throws(\InvalidArgumentException::class);

it('listInvalidProperties reports multiple violations', function () {
    $model = new PartnerInsert;
    $model->offsetSet('partner_type', 'INVALID');
    $model->offsetSet('partner_status', 'INVALID');
    $model->offsetSet('partner_name', str_repeat('x', 256));
    $model->offsetSet('partner_nationality', 'HUN');

    expect($model->listInvalidProperties())->toHaveCount(4);
});

it('valid returns true for empty model', function () {
    expect((new PartnerInsert)->valid())->toBeTrue();
});

it('valid returns false for invalid model', function () {
    $model = new PartnerInsert;
    $model->offsetSet('partner_type', 'BAD');

    expect($model->valid())->toBeFalse();
});

it('supports ArrayAccess', function () {
    $model = new PartnerInsert;
    $model->offsetSet('partner_name', 'Test');

    expect($model->offsetExists('partner_name'))->toBeTrue()
        ->and($model->offsetGet('partner_name'))->toBe('Test')
        ->and($model->offsetGet('missing'))->toBeNull();

    $model->offsetUnset('partner_name');
    expect($model->offsetExists('partner_name'))->toBeFalse();
});

it('jsonSerialize and __toString work', function () {
    $model = new PartnerInsert;
    $model->setPartnerName('Test Partner');

    expect($model->jsonSerialize())->toBeObject();
    expect(json_decode((string) $model, true))->toBeArray();
});

it('toHeaderValue returns JSON string', function () {
    expect(json_decode((new PartnerInsert)->toHeaderValue()))->not->toBeNull();
});

it('static setters returns array', function () {
    expect(PartnerInsert::setters())->toBeArray()->toHaveKey('partner_type');
});

it('isNullableSetToNull returns false for non-nullable property', function () {
    expect((new PartnerInsert)->isNullableSetToNull('partner_name'))->toBeFalse();
});

it('offsetSet with null offset appends to array', function () {
    $model = new PartnerInsert;
    $model->offsetSet(null, 'extra');
    expect($model->offsetExists(0))->toBeTrue();
});

it('listInvalidProperties covers length and remaining enum violations', function () {
    $model = new PartnerInsert;
    $model->offsetSet('partner_tax_id', str_repeat('9', 14));
    $model->offsetSet('partner_id_type', 'INVALID_TYPE');
    $model->offsetSet('partner_nationality', 'H');
    $model->offsetSet('partner_nationality2', 'HUN');
    $model->offsetSet('partner_country', 'HUN');
    $model->offsetSet('partner_address', str_repeat('x', 256));
    $model->offsetSet('partner_pep_by', 'INVALID_BY');
    $model->offsetSet('partner_pep_type', 'Z');

    expect(count($model->listInvalidProperties()))->toBeGreaterThan(0);
});

it('listInvalidProperties covers nationality2 < 2 and country < 2', function () {
    $model = new PartnerInsert;
    $model->offsetSet('partner_nationality2', 'H');
    $model->offsetSet('partner_country', 'H');

    expect(count($model->listInvalidProperties()))->toBeGreaterThan(0);
});

it('sets and gets partner_birth_name', function () {
    $model = new PartnerInsert;
    $model->setPartnerBirthName('Birth Name');
    expect($model->getPartnerBirthName())->toBe('Birth Name');
});

it('throws when partner_birth_name is null', function () {
    (new PartnerInsert)->setPartnerBirthName(null);
})->throws(\InvalidArgumentException::class);

it('throws when partner_birth_name exceeds 255 chars', function () {
    (new PartnerInsert)->setPartnerBirthName(str_repeat('x', 256));
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_birth_place', function () {
    $model = new PartnerInsert;
    $model->setPartnerBirthPlace('Budapest');
    expect($model->getPartnerBirthPlace())->toBe('Budapest');
});

it('throws when partner_birth_place is null', function () {
    (new PartnerInsert)->setPartnerBirthPlace(null);
})->throws(\InvalidArgumentException::class);

it('throws when partner_birth_place exceeds 255 chars', function () {
    (new PartnerInsert)->setPartnerBirthPlace(str_repeat('x', 256));
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_birth_date', function () {
    $model = new PartnerInsert;
    $dt = new \DateTime('1990-01-01');
    $model->setPartnerBirthDate($dt);
    expect($model->getPartnerBirthDate())->toBe($dt);
});

it('throws when partner_birth_date is null', function () {
    (new PartnerInsert)->setPartnerBirthDate(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_mother_name', function () {
    $model = new PartnerInsert;
    $model->setPartnerMotherName('Mother Name');
    expect($model->getPartnerMotherName())->toBe('Mother Name');
});

it('throws when partner_mother_name is null', function () {
    (new PartnerInsert)->setPartnerMotherName(null);
})->throws(\InvalidArgumentException::class);

it('throws when partner_mother_name exceeds 255 chars', function () {
    (new PartnerInsert)->setPartnerMotherName(str_repeat('x', 256));
})->throws(\InvalidArgumentException::class);

it('throws when partner_nationality2 is null', function () {
    (new PartnerInsert)->setPartnerNationality2(null);
})->throws(\InvalidArgumentException::class);

it('throws when partner_nationality2 is less than 2 chars', function () {
    (new PartnerInsert)->setPartnerNationality2('H');
})->throws(\InvalidArgumentException::class);

it('throws when partner_country is null', function () {
    (new PartnerInsert)->setPartnerCountry(null);
})->throws(\InvalidArgumentException::class);

it('throws when partner_country is less than 2 chars', function () {
    (new PartnerInsert)->setPartnerCountry('H');
})->throws(\InvalidArgumentException::class);

it('listInvalidProperties covers id_number birth_name birth_place mother_name too long', function () {
    $model = new PartnerInsert;
    $model->offsetSet('partner_id_number', str_repeat('x', 256));
    $model->offsetSet('partner_birth_name', str_repeat('x', 256));
    $model->offsetSet('partner_birth_place', str_repeat('x', 256));
    $model->offsetSet('partner_mother_name', str_repeat('x', 256));

    expect(count($model->listInvalidProperties()))->toBeGreaterThan(0);
});
