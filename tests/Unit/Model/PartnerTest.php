<?php

declare(strict_types=1);

use Omisai\Identigo\Model\Partner;

it('can be constructed empty', function () {
    $model = new Partner;

    expect($model->getPartnerId())->toBeNull()
        ->and($model->getPartnerType())->toBeNull()
        ->and($model->getPartnerStatus())->toBeNull();
});

it('returns correct model name', function () {
    expect((new Partner)->getModelName())->toBe('Partner');
});

it('has correct static metadata', function () {
    expect(Partner::openAPITypes())->toHaveKey('partner_id')
        ->and(Partner::openAPIFormats())->toHaveKey('partner_id')
        ->and(Partner::attributeMap())->toHaveKey('partner_id')
        ->and(Partner::setters())->toHaveKey('partner_id')
        ->and(Partner::getters())->toHaveKey('partner_id')
        ->and(Partner::isNullable('partner_id'))->toBeFalse();
});

it('has correct enum constants', function () {
    expect(Partner::PARTNER_TYPE_TAX)->toBe('TAX')
        ->and(Partner::PARTNER_TYPE_NOTAX)->toBe('NOTAX')
        ->and(Partner::PARTNER_STATUS_ACTIVE)->toBe('ACTIVE')
        ->and(Partner::PARTNER_STATUS_INACTIVE)->toBe('INACTIVE')
        ->and(Partner::PARTNER_RISK_RATE_LOW)->toBe('LOW')
        ->and(Partner::PARTNER_RISK_RATE_BASIC)->toBe('BASIC')
        ->and(Partner::PARTNER_RISK_RATE_HIGH)->toBe('HIGH')
        ->and(Partner::PARTNER_RISK_RATE_NO_NEED)->toBe('NO_NEED');
});

it('sets and gets partner_id', function () {
    $model = new Partner;
    $result = $model->setPartnerId('uuid-123');

    expect($result)->toBe($model)
        ->and($model->getPartnerId())->toBe('uuid-123');
});

it('throws when setting null partner_id', function () {
    (new Partner)->setPartnerId(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_type', function () {
    $model = new Partner;
    $model->setPartnerType(Partner::PARTNER_TYPE_TAX);

    expect($model->getPartnerType())->toBe('TAX');
});

it('throws when setting null partner_type', function () {
    (new Partner)->setPartnerType(null);
})->throws(\InvalidArgumentException::class);

it('throws when setting invalid partner_type', function () {
    (new Partner)->setPartnerType('INVALID');
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_status', function () {
    $model = new Partner;
    $model->setPartnerStatus(Partner::PARTNER_STATUS_ACTIVE);

    expect($model->getPartnerStatus())->toBe('ACTIVE');
});

it('throws when setting null partner_status', function () {
    (new Partner)->setPartnerStatus(null);
})->throws(\InvalidArgumentException::class);

it('throws when setting invalid partner_status', function () {
    (new Partner)->setPartnerStatus('UNKNOWN');
})->throws(\InvalidArgumentException::class);

it('sets and gets contract_start_date', function () {
    $model = new Partner;
    $dt = new \DateTime('2024-01-01');
    $model->setContractStartDate($dt);

    expect($model->getContractStartDate())->toBe($dt);
});

it('throws when setting null contract_start_date', function () {
    (new Partner)->setContractStartDate(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets contract_end_date', function () {
    $model = new Partner;
    $dt = new \DateTime('2024-12-31');
    $model->setContractEndDate($dt);

    expect($model->getContractEndDate())->toBe($dt);
});

it('throws when setting null contract_end_date', function () {
    (new Partner)->setContractEndDate(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_name', function () {
    $model = new Partner;
    $model->setPartnerName('Acme Corp');

    expect($model->getPartnerName())->toBe('Acme Corp');
});

it('throws when setting null partner_name', function () {
    (new Partner)->setPartnerName(null);
})->throws(\InvalidArgumentException::class);

it('throws when partner_name exceeds 255 chars', function () {
    (new Partner)->setPartnerName(str_repeat('x', 256));
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_tax_id', function () {
    $model = new Partner;
    $model->setPartnerTaxId('12345678901');

    expect($model->getPartnerTaxId())->toBe('12345678901');
});

it('throws when setting null partner_tax_id', function () {
    (new Partner)->setPartnerTaxId(null);
})->throws(\InvalidArgumentException::class);

it('throws when partner_tax_id exceeds 13 chars', function () {
    (new Partner)->setPartnerTaxId(str_repeat('x', 14));
})->throws(\InvalidArgumentException::class);

it('sets and gets foreign_owner', function () {
    $model = new Partner;
    $model->setForeignOwner(true);

    expect($model->getForeignOwner())->toBeTrue();
});

it('throws when setting null foreign_owner', function () {
    (new Partner)->setForeignOwner(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_id_type', function () {
    $model = new Partner;
    $model->setPartnerIdType(Partner::PARTNER_ID_TYPE_UTLEVEL);

    expect($model->getPartnerIdType())->toBe('UTLEVEL');
});

it('throws when setting null partner_id_type', function () {
    (new Partner)->setPartnerIdType(null);
})->throws(\InvalidArgumentException::class);

it('throws when setting invalid partner_id_type', function () {
    (new Partner)->setPartnerIdType('INVALID_TYPE');
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_id_number', function () {
    $model = new Partner;
    $model->setPartnerIdNumber('AB123456');

    expect($model->getPartnerIdNumber())->toBe('AB123456');
});

it('throws when setting null partner_id_number', function () {
    (new Partner)->setPartnerIdNumber(null);
})->throws(\InvalidArgumentException::class);

it('throws when partner_id_number exceeds 255 chars', function () {
    (new Partner)->setPartnerIdNumber(str_repeat('x', 256));
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_id_expiration', function () {
    $model = new Partner;
    $model->setPartnerIdExpiration('2025-01-01');

    expect($model->getPartnerIdExpiration())->toBe('2025-01-01');
});

it('throws when setting null partner_id_expiration', function () {
    (new Partner)->setPartnerIdExpiration(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_birth_name', function () {
    $model = new Partner;
    $model->setPartnerBirthName('John Doe');

    expect($model->getPartnerBirthName())->toBe('John Doe');
});

it('throws when setting null partner_birth_name', function () {
    (new Partner)->setPartnerBirthName(null);
})->throws(\InvalidArgumentException::class);

it('throws when partner_birth_name exceeds 255 chars', function () {
    (new Partner)->setPartnerBirthName(str_repeat('x', 256));
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_birth_place', function () {
    $model = new Partner;
    $model->setPartnerBirthPlace('Budapest');

    expect($model->getPartnerBirthPlace())->toBe('Budapest');
});

it('throws when setting null partner_birth_place', function () {
    (new Partner)->setPartnerBirthPlace(null);
})->throws(\InvalidArgumentException::class);

it('throws when partner_birth_place exceeds 255 chars', function () {
    (new Partner)->setPartnerBirthPlace(str_repeat('x', 256));
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_birth_date', function () {
    $model = new Partner;
    $dt = new \DateTime('1990-06-15');
    $model->setPartnerBirthDate($dt);

    expect($model->getPartnerBirthDate())->toBe($dt);
});

it('throws when setting null partner_birth_date', function () {
    (new Partner)->setPartnerBirthDate(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_mother_name', function () {
    $model = new Partner;
    $model->setPartnerMotherName('Jane Smith');

    expect($model->getPartnerMotherName())->toBe('Jane Smith');
});

it('throws when setting null partner_mother_name', function () {
    (new Partner)->setPartnerMotherName(null);
})->throws(\InvalidArgumentException::class);

it('throws when partner_mother_name exceeds 255 chars', function () {
    (new Partner)->setPartnerMotherName(str_repeat('x', 256));
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_nationality', function () {
    $model = new Partner;
    $model->setPartnerNationality('HU');

    expect($model->getPartnerNationality())->toBe('HU');
});

it('throws when setting null partner_nationality', function () {
    (new Partner)->setPartnerNationality(null);
})->throws(\InvalidArgumentException::class);

it('throws when partner_nationality exceeds 2 chars', function () {
    (new Partner)->setPartnerNationality('HUN');
})->throws(\InvalidArgumentException::class);

it('throws when partner_nationality is less than 2 chars', function () {
    (new Partner)->setPartnerNationality('H');
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_nationality2', function () {
    $model = new Partner;
    $model->setPartnerNationality2('DE');

    expect($model->getPartnerNationality2())->toBe('DE');
});

it('throws when setting null partner_nationality2', function () {
    (new Partner)->setPartnerNationality2(null);
})->throws(\InvalidArgumentException::class);

it('throws when partner_nationality2 exceeds 2 chars', function () {
    (new Partner)->setPartnerNationality2('DEU');
})->throws(\InvalidArgumentException::class);

it('throws when partner_nationality2 is less than 2 chars', function () {
    (new Partner)->setPartnerNationality2('D');
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_country', function () {
    $model = new Partner;
    $model->setPartnerCountry('HU');

    expect($model->getPartnerCountry())->toBe('HU');
});

it('throws when setting null partner_country', function () {
    (new Partner)->setPartnerCountry(null);
})->throws(\InvalidArgumentException::class);

it('throws when partner_country exceeds 2 chars', function () {
    (new Partner)->setPartnerCountry('HUN');
})->throws(\InvalidArgumentException::class);

it('throws when partner_country is less than 2 chars', function () {
    (new Partner)->setPartnerCountry('H');
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_address', function () {
    $model = new Partner;
    $model->setPartnerAddress('1051 Budapest, Nádor utca 1.');

    expect($model->getPartnerAddress())->toBe('1051 Budapest, Nádor utca 1.');
});

it('throws when setting null partner_address', function () {
    (new Partner)->setPartnerAddress(null);
})->throws(\InvalidArgumentException::class);

it('throws when partner_address exceeds 255 chars', function () {
    (new Partner)->setPartnerAddress(str_repeat('x', 256));
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_pep', function () {
    $model = new Partner;
    $model->setPartnerPep(false);

    expect($model->getPartnerPep())->toBeFalse();
});

it('throws when setting null partner_pep', function () {
    (new Partner)->setPartnerPep(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_pep_by', function () {
    $model = new Partner;
    $model->setPartnerPepBy(Partner::PARTNER_PEP_BY_IN_PERSON);

    expect($model->getPartnerPepBy())->toBe('IN_PERSON');
});

it('throws when setting null partner_pep_by', function () {
    (new Partner)->setPartnerPepBy(null);
})->throws(\InvalidArgumentException::class);

it('throws when setting invalid partner_pep_by', function () {
    (new Partner)->setPartnerPepBy('INVALID');
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_pep_disable_check', function () {
    $model = new Partner;
    $model->setPartnerPepDisableCheck(true);

    expect($model->getPartnerPepDisableCheck())->toBeTrue();
});

it('throws when setting null partner_pep_disable_check', function () {
    (new Partner)->setPartnerPepDisableCheck(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_pep_type', function () {
    $model = new Partner;
    $model->setPartnerPepType(Partner::PARTNER_PEP_TYPE_A);

    expect($model->getPartnerPepType())->toBe('A');
});

it('throws when setting null partner_pep_type', function () {
    (new Partner)->setPartnerPepType(null);
})->throws(\InvalidArgumentException::class);

it('throws when setting invalid partner_pep_type', function () {
    (new Partner)->setPartnerPepType('Z');
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_note', function () {
    $model = new Partner;
    $model->setPartnerNote('Some note');

    expect($model->getPartnerNote())->toBe('Some note');
});

it('throws when setting null partner_note', function () {
    (new Partner)->setPartnerNote(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_risk_rate', function () {
    $model = new Partner;
    $model->setPartnerRiskRate(Partner::PARTNER_RISK_RATE_LOW);

    expect($model->getPartnerRiskRate())->toBe('LOW');
});

it('throws when setting null partner_risk_rate', function () {
    (new Partner)->setPartnerRiskRate(null);
})->throws(\InvalidArgumentException::class);

it('throws when setting invalid partner_risk_rate', function () {
    (new Partner)->setPartnerRiskRate('INVALID');
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_risk_rate_reason', function () {
    $model = new Partner;
    $model->setPartnerRiskRateReason('High risk customer');

    expect($model->getPartnerRiskRateReason())->toBe('High risk customer');
});

it('throws when setting null partner_risk_rate_reason', function () {
    (new Partner)->setPartnerRiskRateReason(null);
})->throws(\InvalidArgumentException::class);

it('throws when partner_risk_rate_reason exceeds 255 chars', function () {
    (new Partner)->setPartnerRiskRateReason(str_repeat('x', 256));
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_risk_rate_last_date', function () {
    $model = new Partner;
    $dt = new \DateTime('2024-01-01');
    $model->setPartnerRiskRateLastDate($dt);

    expect($model->getPartnerRiskRateLastDate())->toBe($dt);
});

it('throws when setting null partner_risk_rate_last_date', function () {
    (new Partner)->setPartnerRiskRateLastDate(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_risk_rate_next_date', function () {
    $model = new Partner;
    $dt = new \DateTime('2025-01-01');
    $model->setPartnerRiskRateNextDate($dt);

    expect($model->getPartnerRiskRateNextDate())->toBe($dt);
});

it('throws when setting null partner_risk_rate_next_date', function () {
    (new Partner)->setPartnerRiskRateNextDate(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets ttny_check_result', function () {
    $model = new Partner;
    $model->setTtnyCheckResult(Partner::TTNY_CHECK_RESULT_MATCH);

    expect($model->getTtnyCheckResult())->toBe('MATCH');
});

it('throws when setting null ttny_check_result', function () {
    (new Partner)->setTtnyCheckResult(null);
})->throws(\InvalidArgumentException::class);

it('throws when setting invalid ttny_check_result', function () {
    (new Partner)->setTtnyCheckResult('INVALID');
})->throws(\InvalidArgumentException::class);

it('sets and gets ttny_check_date', function () {
    $model = new Partner;
    $dt = new \DateTime('2024-06-01');
    $model->setTtnyCheckDate($dt);

    expect($model->getTtnyCheckDate())->toBe($dt);
});

it('throws when setting null ttny_check_date', function () {
    (new Partner)->setTtnyCheckDate(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets ttny_check_note', function () {
    $model = new Partner;
    $model->setTtnyCheckNote('Note here');

    expect($model->getTtnyCheckNote())->toBe('Note here');
});

it('throws when setting null ttny_check_note', function () {
    (new Partner)->setTtnyCheckNote(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets checksum', function () {
    $model = new Partner;
    $model->setChecksum('sha256sum');

    expect($model->getChecksum())->toBe('sha256sum');
});

it('throws when setting null checksum', function () {
    (new Partner)->setChecksum(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets use_virtual_office', function () {
    $model = new Partner;
    $model->setUseVirtualOffice(false);

    expect($model->getUseVirtualOffice())->toBeFalse();
});

it('throws when setting null use_virtual_office', function () {
    (new Partner)->setUseVirtualOffice(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets trusteeship', function () {
    $model = new Partner;
    $model->setTrusteeship(true);

    expect($model->getTrusteeship())->toBeTrue();
});

it('throws when setting null trusteeship', function () {
    (new Partner)->setTrusteeship(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets persons', function () {
    $model = new Partner;
    $model->setPersons([]);

    expect($model->getPersons())->toBeArray();
});

it('throws when setting null persons', function () {
    (new Partner)->setPersons(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets providers', function () {
    $model = new Partner;
    $model->setProviders([]);

    expect($model->getProviders())->toBeArray();
});

it('throws when setting null providers', function () {
    (new Partner)->setProviders(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets company_groups', function () {
    $model = new Partner;
    $model->setCompanyGroups([]);

    expect($model->getCompanyGroups())->toBeArray();
});

it('throws when setting null company_groups', function () {
    (new Partner)->setCompanyGroups(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_created_at', function () {
    $model = new Partner;
    $model->setPartnerCreatedAt('2024-01-01T00:00:00Z');

    expect($model->getPartnerCreatedAt())->toBe('2024-01-01T00:00:00Z');
});

it('throws when setting null partner_created_at', function () {
    (new Partner)->setPartnerCreatedAt(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_updated_at', function () {
    $model = new Partner;
    $dt = new \DateTime('2024-01-15');
    $model->setPartnerUpdatedAt($dt);

    expect($model->getPartnerUpdatedAt())->toBe($dt);
});

it('throws when setting null partner_updated_at', function () {
    (new Partner)->setPartnerUpdatedAt(null);
})->throws(\InvalidArgumentException::class);

it('listInvalidProperties reports invalid enum values', function () {
    $model = new Partner;
    $model->offsetSet('partner_type', 'INVALID_TYPE');
    $model->offsetSet('partner_status', 'INVALID_STATUS');
    $model->offsetSet('partner_id_type', 'INVALID');
    $model->offsetSet('partner_pep_by', 'INVALID');
    $model->offsetSet('partner_pep_type', 'INVALID');
    $model->offsetSet('partner_risk_rate', 'INVALID');
    $model->offsetSet('ttny_check_result', 'INVALID');

    $invalid = $model->listInvalidProperties();

    expect(count($invalid))->toBeGreaterThanOrEqual(7);
});

it('listInvalidProperties reports string length violations', function () {
    $model = new Partner;
    $model->offsetSet('partner_name', str_repeat('x', 256));
    $model->offsetSet('partner_tax_id', str_repeat('x', 14));
    $model->offsetSet('partner_id_number', str_repeat('x', 256));
    $model->offsetSet('partner_birth_name', str_repeat('x', 256));
    $model->offsetSet('partner_birth_place', str_repeat('x', 256));
    $model->offsetSet('partner_mother_name', str_repeat('x', 256));
    $model->offsetSet('partner_nationality', 'HUN');
    $model->offsetSet('partner_nationality2', 'GBR');
    $model->offsetSet('partner_country', 'USA');
    $model->offsetSet('partner_address', str_repeat('x', 256));
    $model->offsetSet('partner_risk_rate_reason', str_repeat('x', 256));

    $invalid = $model->listInvalidProperties();

    expect(count($invalid))->toBeGreaterThanOrEqual(11);
});

it('listInvalidProperties reports nationality too short', function () {
    $model = new Partner;
    $model->offsetSet('partner_nationality', 'H');
    $model->offsetSet('partner_nationality2', 'G');
    $model->offsetSet('partner_country', 'H');

    $invalid = $model->listInvalidProperties();

    expect(count($invalid))->toBeGreaterThanOrEqual(3);
});

it('valid returns true for empty model', function () {
    expect((new Partner)->valid())->toBeTrue();
});

it('valid returns false for invalid model', function () {
    $model = new Partner;
    $model->offsetSet('partner_type', 'INVALID');

    expect($model->valid())->toBeFalse();
});

it('supports ArrayAccess', function () {
    $model = new Partner;
    $model->offsetSet('partner_id', 'uuid-456');

    expect($model->offsetExists('partner_id'))->toBeTrue()
        ->and($model->offsetGet('partner_id'))->toBe('uuid-456')
        ->and($model->offsetGet('nonexistent'))->toBeNull();

    $model->offsetSet(null, 'appended');
    expect($model->offsetExists(0))->toBeTrue();

    $model->offsetUnset('partner_id');
    expect($model->offsetExists('partner_id'))->toBeFalse();
});

it('jsonSerialize and __toString work correctly', function () {
    $model = new Partner;
    $model->setPartnerId('test-uuid');

    $jsonResult = $model->jsonSerialize();
    expect($jsonResult)->toBeObject();

    $str = (string) $model;
    expect(json_decode($str, true))->toBeArray();
});

it('toHeaderValue returns JSON string', function () {
    $model = new Partner;
    $model->setPartnerId('uuid-123');

    expect(json_decode($model->toHeaderValue()))->not->toBeNull();
});

it('isNullableSetToNull returns false for non-nullable', function () {
    $model = new Partner;

    expect($model->isNullableSetToNull('partner_id'))->toBeFalse();
});

it('static setters returns array', function () {
    expect(Partner::setters())->toBeArray();
});

it('isNullableSetToNull returns false', function () {
    expect((new Partner)->isNullableSetToNull('partner_id'))->toBeFalse();
});
