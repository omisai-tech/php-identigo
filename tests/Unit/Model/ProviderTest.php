<?php

declare(strict_types=1);

use Omisai\Identigo\Model\Provider;

it('can be constructed empty', function () {
    $model = new Provider;

    expect($model->getProviderId())->toBeNull()
        ->and($model->getName())->toBeNull()
        ->and($model->getAddressType())->toBeNull();
});

it('returns correct model name', function () {
    expect((new Provider)->getModelName())->toBe('Provider');
});

it('has ADDRESS_TYPE constants', function () {
    expect(Provider::ADDRESS_TYPE_ALULJARO)->toBe('aluljaro')
        ->and(Provider::ADDRESS_TYPE_FASOR)->toBe('fasor')
        ->and(Provider::ADDRESS_TYPE_ER)->toBe('er');
});

it('getAddressTypeAllowableValues returns non-empty array', function () {
    $values = (new Provider)->getAddressTypeAllowableValues();

    expect($values)->toBeArray()->not->toBeEmpty()
        ->and($values)->toContain('aluljaro')
        ->and($values)->toContain('fasor');
});

it('sets and gets provider_id', function () {
    $model = new Provider;
    $result = $model->setProviderId('uuid-prov');

    expect($result)->toBe($model)
        ->and($model->getProviderId())->toBe('uuid-prov');
});

it('throws when setting null provider_id', function () {
    (new Provider)->setProviderId(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets name', function () {
    $model = new Provider;
    $model->setName('Provider Corp');

    expect($model->getName())->toBe('Provider Corp');
});

it('throws when setting null name', function () {
    (new Provider)->setName(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets type', function () {
    $model = new Provider;
    $model->setType('business');

    expect($model->getType())->toBe('business');
});

it('throws when setting null type', function () {
    (new Provider)->setType(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets email', function () {
    $model = new Provider;
    $model->setEmail('provider@example.com');

    expect($model->getEmail())->toBe('provider@example.com');
});

it('throws when setting null email', function () {
    (new Provider)->setEmail(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets representatives', function () {
    $model = new Provider;
    $model->setRepresentatives('John Doe');

    expect($model->getRepresentatives())->toBe('John Doe');
});

it('throws when setting null representatives', function () {
    (new Provider)->setRepresentatives(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets country', function () {
    $model = new Provider;
    $model->setCountry('HU');

    expect($model->getCountry())->toBe('HU');
});

it('throws when setting null country', function () {
    (new Provider)->setCountry(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets postal_code', function () {
    $model = new Provider;
    $model->setPostalCode('1234');

    expect($model->getPostalCode())->toBe('1234');
});

it('throws when setting null postal_code', function () {
    (new Provider)->setPostalCode(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets city', function () {
    $model = new Provider;
    $model->setCity('Budapest');

    expect($model->getCity())->toBe('Budapest');
});

it('throws when setting null city', function () {
    (new Provider)->setCity(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets address', function () {
    $model = new Provider;
    $model->setAddress('Kossuth str 1');

    expect($model->getAddress())->toBe('Kossuth str 1');
});

it('throws when setting null address', function () {
    (new Provider)->setAddress(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets address_type with valid enum', function () {
    $model = new Provider;
    $model->setAddressType(Provider::ADDRESS_TYPE_FASOR);

    expect($model->getAddressType())->toBe('fasor');
});

it('throws when setting null address_type', function () {
    (new Provider)->setAddressType(null);
})->throws(\InvalidArgumentException::class);

it('throws when setting invalid address_type', function () {
    (new Provider)->setAddressType('invalid_type');
})->throws(\InvalidArgumentException::class);

it('sets and gets address_house_number', function () {
    $model = new Provider;
    $model->setAddressHouseNumber('42');

    expect($model->getAddressHouseNumber())->toBe('42');
});

it('throws when setting null address_house_number', function () {
    (new Provider)->setAddressHouseNumber(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets address_floor', function () {
    $model = new Provider;
    $result = $model->setAddressFloor('3');

    expect($result)->toBe($model)
        ->and($model->getAddressFloor())->toBe('3');
});

it('sets and gets address_door', function () {
    $model = new Provider;
    $model->setAddressDoor('5');

    expect($model->getAddressDoor())->toBe('5');
});

it('sets and gets vat_number with exactly 8 chars', function () {
    $model = new Provider;
    $model->setVatNumber('12345678');

    expect($model->getVatNumber())->toBe('12345678');
});

it('throws when setting null vat_number', function () {
    (new Provider)->setVatNumber(null);
})->throws(\InvalidArgumentException::class);

it('throws when vat_number exceeds 8 chars', function () {
    (new Provider)->setVatNumber('123456789');
})->throws(\InvalidArgumentException::class);

it('throws when vat_number less than 8 chars', function () {
    (new Provider)->setVatNumber('1234567');
})->throws(\InvalidArgumentException::class);

it('sets and gets company_reg_number', function () {
    $model = new Provider;
    $model->setCompanyRegNumber('01-09-123456');

    expect($model->getCompanyRegNumber())->toBe('01-09-123456');
});

it('throws when setting null company_reg_number', function () {
    (new Provider)->setCompanyRegNumber(null);
})->throws(\InvalidArgumentException::class);

it('throws when company_reg_number exceeds 12 chars', function () {
    (new Provider)->setCompanyRegNumber(str_repeat('x', 13));
})->throws(\InvalidArgumentException::class);

it('sets and gets contract_type', function () {
    $model = new Provider;
    $model->setContractType('SERVICE');

    expect($model->getContractType())->toBe('SERVICE');
});

it('throws when contract_type exceeds 255 chars', function () {
    (new Provider)->setContractType(str_repeat('x', 256));
})->throws(\InvalidArgumentException::class);

it('sets and gets contract_subject', function () {
    $model = new Provider;
    $model->setContractSubject('IT Services');

    expect($model->getContractSubject())->toBe('IT Services');
});

it('throws when contract_subject exceeds 255 chars', function () {
    (new Provider)->setContractSubject(str_repeat('x', 256));
})->throws(\InvalidArgumentException::class);

it('sets and gets contract_length', function () {
    $model = new Provider;
    $model->setContractLength('12 months');

    expect($model->getContractLength())->toBe('12 months');
});

it('throws when contract_length exceeds 255 chars', function () {
    (new Provider)->setContractLength(str_repeat('x', 256));
})->throws(\InvalidArgumentException::class);

it('sets and gets contract_circumstance', function () {
    $model = new Provider;
    $model->setContractCircumstance('standard');

    expect($model->getContractCircumstance())->toBe('standard');
});

it('throws when contract_circumstance exceeds 255 chars', function () {
    (new Provider)->setContractCircumstance(str_repeat('x', 256));
})->throws(\InvalidArgumentException::class);

it('sets and gets contract_information', function () {
    $model = new Provider;
    $model->setContractInformation('some details');

    expect($model->getContractInformation())->toBe('some details');
});

it('throws when contract_information exceeds 255 chars', function () {
    (new Provider)->setContractInformation(str_repeat('x', 256));
})->throws(\InvalidArgumentException::class);

it('sets and gets color with valid CSS color', function () {
    $model = new Provider;
    $model->setColor('#00ff00');

    expect($model->getColor())->toBe('#00ff00');
});

it('throws when setting invalid color', function () {
    (new Provider)->setColor('not-a-color');
})->throws(\InvalidArgumentException::class);

it('sets and gets provider_created_at', function () {
    $model = new Provider;
    $model->setProviderCreatedAt('2024-01-01T00:00:00Z');

    expect($model->getProviderCreatedAt())->toBe('2024-01-01T00:00:00Z');
});

it('throws when setting null provider_created_at', function () {
    (new Provider)->setProviderCreatedAt(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets provider_updated_at', function () {
    $model = new Provider;
    $dt = new \DateTime('2024-06-01');
    $model->setProviderUpdatedAt($dt);

    expect($model->getProviderUpdatedAt())->toBe($dt);
});

it('throws when setting null provider_updated_at', function () {
    (new Provider)->setProviderUpdatedAt(null);
})->throws(\InvalidArgumentException::class);

it('listInvalidProperties reports invalid address_type', function () {
    $model = new Provider;
    $model->offsetSet('address_type', 'not_a_valid_type');

    expect($model->listInvalidProperties())->toHaveCount(1);
});

it('listInvalidProperties reports vat_number length violations', function () {
    $model = new Provider;
    $model->offsetSet('vat_number', 'SHORT');

    expect($model->listInvalidProperties())->toHaveCount(1);
});

it('listInvalidProperties reports contract length violations', function () {
    $model = new Provider;
    $model->offsetSet('contract_type', str_repeat('x', 256));
    $model->offsetSet('contract_subject', str_repeat('x', 256));

    expect($model->listInvalidProperties())->toHaveCount(2);
});

it('listInvalidProperties reports invalid color', function () {
    $model = new Provider;
    $model->offsetSet('color', 'invalid');

    expect($model->listInvalidProperties())->toHaveCount(1);
});

it('valid returns true for empty model', function () {
    expect((new Provider)->valid())->toBeTrue();
});

it('valid returns false for invalid model', function () {
    $model = new Provider;
    $model->offsetSet('address_type', 'invalid_type');

    expect($model->valid())->toBeFalse();
});

it('supports ArrayAccess', function () {
    $model = new Provider;
    $model->offsetSet('name', 'Test Provider');

    expect($model->offsetExists('name'))->toBeTrue()
        ->and($model->offsetGet('name'))->toBe('Test Provider')
        ->and($model->offsetGet('missing'))->toBeNull();

    $model->offsetUnset('name');
    expect($model->offsetExists('name'))->toBeFalse();
});

it('jsonSerialize and __toString work', function () {
    $model = new Provider;
    $model->setName('Corp');

    expect($model->jsonSerialize())->toBeObject();
    expect(json_decode((string) $model, true))->toBeArray();
});

it('toHeaderValue returns JSON string', function () {
    expect(json_decode((new Provider)->toHeaderValue()))->not->toBeNull();
});

it('static setters returns array', function () {
    expect(Provider::setters())->toBeArray();
});

it('isNullableSetToNull returns false for non-nullable field', function () {
    expect((new Provider)->isNullableSetToNull('provider_id'))->toBeFalse();
});

it('constructor with nullable address_floor set to null covers setIfExists null push', function () {
    $model = new Provider(['address_floor' => null]);
    expect($model->getAddressFloor())->toBeNull();
});

it('setAddressFloor null then value covers nullable null and removal paths', function () {
    $model = new Provider;
    $model->setAddressFloor(null);
    expect($model->isNullableSetToNull('address_floor'))->toBeTrue();
    $model->setAddressFloor('3');
    expect($model->getAddressFloor())->toBe('3');
    expect($model->isNullableSetToNull('address_floor'))->toBeFalse();
});

it('setAddressDoor null then value covers nullable paths', function () {
    $model = new Provider;
    $model->setAddressDoor(null);
    expect($model->isNullableSetToNull('address_door'))->toBeTrue();
    $model->setAddressDoor('5B');
    expect($model->getAddressDoor())->toBe('5B');
});

it('setContractType null then value covers nullable paths', function () {
    $model = new Provider;
    $model->setContractType(null);
    expect($model->isNullableSetToNull('contract_type'))->toBeTrue();
    $model->setContractType('SERVICE');
    expect($model->getContractType())->toBe('SERVICE');
});

it('setContractSubject null then value covers nullable paths', function () {
    $model = new Provider;
    $model->setContractSubject(null);
    expect($model->isNullableSetToNull('contract_subject'))->toBeTrue();
    $model->setContractSubject('IT');
    expect($model->getContractSubject())->toBe('IT');
});

it('setContractLength null then value covers nullable paths', function () {
    $model = new Provider;
    $model->setContractLength(null);
    expect($model->isNullableSetToNull('contract_length'))->toBeTrue();
    $model->setContractLength('12 months');
    expect($model->getContractLength())->toBe('12 months');
});

it('setContractCircumstance null then value covers nullable paths', function () {
    $model = new Provider;
    $model->setContractCircumstance(null);
    expect($model->isNullableSetToNull('contract_circumstance'))->toBeTrue();
    $model->setContractCircumstance('standard');
    expect($model->getContractCircumstance())->toBe('standard');
});

it('setContractInformation null then value covers nullable paths', function () {
    $model = new Provider;
    $model->setContractInformation(null);
    expect($model->isNullableSetToNull('contract_information'))->toBeTrue();
    $model->setContractInformation('some info');
    expect($model->getContractInformation())->toBe('some info');
});

it('throws when setting null color', function () {
    (new Provider)->setColor(null);
})->throws(\InvalidArgumentException::class, 'non-nullable color cannot be null');

it('offsetSet with null offset appends to container', function () {
    $model = new Provider;
    $model->offsetSet(null, 'extra_value');
    expect($model->valid())->toBeTrue();
});

it('listInvalidProperties reports vat_number too long', function () {
    $model = new Provider;
    $model->offsetSet('vat_number', '123456789');
    expect($model->listInvalidProperties())->not->toBeEmpty();
});

it('listInvalidProperties reports company_reg_number too long', function () {
    $model = new Provider;
    $model->offsetSet('company_reg_number', str_repeat('x', 13));
    expect($model->listInvalidProperties())->not->toBeEmpty();
});

it('listInvalidProperties reports contract_length too long', function () {
    $model = new Provider;
    $model->offsetSet('contract_length', str_repeat('x', 256));
    expect($model->listInvalidProperties())->not->toBeEmpty();
});

it('listInvalidProperties reports contract_circumstance too long', function () {
    $model = new Provider;
    $model->offsetSet('contract_circumstance', str_repeat('x', 256));
    expect($model->listInvalidProperties())->not->toBeEmpty();
});

it('listInvalidProperties reports contract_information too long', function () {
    $model = new Provider;
    $model->offsetSet('contract_information', str_repeat('x', 256));
    expect($model->listInvalidProperties())->not->toBeEmpty();
});
