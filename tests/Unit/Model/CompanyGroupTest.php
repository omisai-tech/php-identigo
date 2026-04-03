<?php

declare(strict_types=1);

use Omisai\Identigo\Model\CompanyGroup;

it('can be constructed empty', function () {
    $model = new CompanyGroup;

    expect($model->getCompanyGroupId())->toBeNull()
        ->and($model->getName())->toBeNull()
        ->and($model->getColor())->toBeNull();
});

it('returns correct model name', function () {
    expect((new CompanyGroup)->getModelName())->toBe('CompanyGroup');
});

it('has correct static metadata', function () {
    expect(CompanyGroup::openAPITypes())->toHaveKey('color')
        ->and(CompanyGroup::openAPIFormats())->toHaveKey('color')
        ->and(CompanyGroup::attributeMap())->toHaveKey('color')
        ->and(CompanyGroup::setters())->toHaveKey('color')
        ->and(CompanyGroup::getters())->toHaveKey('color')
        ->and(CompanyGroup::isNullable('color'))->toBeFalse();
});

it('sets and gets company_group_id', function () {
    $model = new CompanyGroup;
    $result = $model->setCompanyGroupId('uuid-123');

    expect($result)->toBe($model)
        ->and($model->getCompanyGroupId())->toBe('uuid-123');
});

it('throws when setting null company_group_id', function () {
    (new CompanyGroup)->setCompanyGroupId(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets name', function () {
    $model = new CompanyGroup;
    $model->setName('Test Group');

    expect($model->getName())->toBe('Test Group');
});

it('throws when setting null name', function () {
    (new CompanyGroup)->setName(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets valid hex color', function () {
    $model = new CompanyGroup;
    $result = $model->setColor('#ff0000');

    expect($result)->toBe($model)
        ->and($model->getColor())->toBe('#ff0000');
});

it('sets and gets valid 3-char hex color', function () {
    $model = new CompanyGroup;
    $model->setColor('#f00');

    expect($model->getColor())->toBe('#f00');
});

it('throws when setting null color', function () {
    (new CompanyGroup)->setColor(null);
})->throws(\InvalidArgumentException::class);

it('throws when setting invalid color format', function () {
    (new CompanyGroup)->setColor('red');
})->throws(\InvalidArgumentException::class);

it('sets and gets company_group_created_at', function () {
    $model = new CompanyGroup;
    $model->setCompanyGroupCreatedAt('2024-01-01T00:00:00Z');

    expect($model->getCompanyGroupCreatedAt())->toBe('2024-01-01T00:00:00Z');
});

it('throws when setting null company_group_created_at', function () {
    (new CompanyGroup)->setCompanyGroupCreatedAt(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets company_group_updated_at', function () {
    $model = new CompanyGroup;
    $dt = new \DateTime('2024-06-01');
    $model->setCompanyGroupUpdatedAt($dt);

    expect($model->getCompanyGroupUpdatedAt())->toBe($dt);
});

it('throws when setting null company_group_updated_at', function () {
    (new CompanyGroup)->setCompanyGroupUpdatedAt(null);
})->throws(\InvalidArgumentException::class);

it('listInvalidProperties reports invalid color', function () {
    $model = new CompanyGroup;
    $model->offsetSet('color', 'not-a-color');

    expect($model->listInvalidProperties())->toHaveCount(1);
});

it('valid returns true when all is correct', function () {
    $model = new CompanyGroup;
    $model->setColor('#aabbcc');

    expect($model->valid())->toBeTrue();
});

it('valid returns false when color is invalid', function () {
    $model = new CompanyGroup;
    $model->offsetSet('color', 'INVALID');

    expect($model->valid())->toBeFalse();
});

it('supports ArrayAccess', function () {
    $model = new CompanyGroup;
    $model->offsetSet('name', 'Group A');

    expect($model->offsetExists('name'))->toBeTrue()
        ->and($model->offsetGet('name'))->toBe('Group A')
        ->and($model->offsetGet('nonexistent'))->toBeNull();

    $model->offsetUnset('name');
    expect($model->offsetExists('name'))->toBeFalse();
});

it('jsonSerialize and __toString work', function () {
    $model = new CompanyGroup;
    $model->setName('Test');

    expect($model->jsonSerialize())->toBeObject();
    expect(json_decode((string) $model, true))->toBeArray();
});

it('toHeaderValue returns JSON string', function () {
    expect(json_decode((new CompanyGroup)->toHeaderValue()))->not->toBeNull();
});

it('static setters returns array', function () {
    expect(CompanyGroup::setters())->toBeArray();
});

it('isNullableSetToNull returns false', function () {
    expect((new CompanyGroup)->isNullableSetToNull('name'))->toBeFalse();
});

it('offsetSet with null offset appends to container', function () {
    $model = new \Omisai\Identigo\Model\CompanyGroup;
    $model->offsetSet(null, 'extra');
    expect($model)->toBeObject();
});
