<?php

declare(strict_types=1);

use Omisai\Identigo\Model\HistoryPartner;

it('can be constructed empty', function () {
    $model = new HistoryPartner;

    expect($model->getKey())->toBeNull()
        ->and($model->getOldValue())->toBeNull()
        ->and($model->getNewValue())->toBeNull()
        ->and($model->getDateType())->toBeNull()
        ->and($model->getTitle())->toBeNull();
});

it('returns correct model name', function () {
    expect((new HistoryPartner)->getModelName())->toBe('HistoryPartner');
});

it('has correct static metadata', function () {
    expect(HistoryPartner::openAPITypes())->toHaveKey('key')
        ->and(HistoryPartner::openAPIFormats())->toHaveKey('title')
        ->and(HistoryPartner::attributeMap())->toHaveKey('title')
        ->and(HistoryPartner::setters())->toHaveKey('title')
        ->and(HistoryPartner::getters())->toHaveKey('title')
        ->and(HistoryPartner::isNullable('title'))->toBeFalse();
});

it('sets and gets key', function () {
    $model = new HistoryPartner;
    $result = $model->setKey('partner_name');

    expect($result)->toBe($model)
        ->and($model->getKey())->toBe('partner_name');
});

it('throws when setting null key', function () {
    (new HistoryPartner)->setKey(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets old_value', function () {
    $model = new HistoryPartner;
    $model->setOldValue('Old Name');

    expect($model->getOldValue())->toBe('Old Name');
});

it('throws when setting null old_value', function () {
    (new HistoryPartner)->setOldValue(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets new_value', function () {
    $model = new HistoryPartner;
    $model->setNewValue('New Name');

    expect($model->getNewValue())->toBe('New Name');
});

it('throws when setting null new_value', function () {
    (new HistoryPartner)->setNewValue(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets date_type', function () {
    $model = new HistoryPartner;
    $model->setDateType('DATE');

    expect($model->getDateType())->toBe('DATE');
});

it('throws when setting null date_type', function () {
    (new HistoryPartner)->setDateType(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets title', function () {
    $model = new HistoryPartner;
    $model->setTitle('Partner Name');

    expect($model->getTitle())->toBe('Partner Name');
});

it('throws when setting null title', function () {
    (new HistoryPartner)->setTitle(null);
})->throws(\InvalidArgumentException::class);

it('listInvalidProperties returns empty for valid model', function () {
    expect((new HistoryPartner)->listInvalidProperties())->toBeArray()->toBeEmpty();
});

it('valid returns true', function () {
    expect((new HistoryPartner)->valid())->toBeTrue();
});

it('supports ArrayAccess', function () {
    $model = new HistoryPartner;
    $model->offsetSet('key', 'partner_status');

    expect($model->offsetExists('key'))->toBeTrue()
        ->and($model->offsetGet('key'))->toBe('partner_status')
        ->and($model->offsetGet('missing'))->toBeNull();

    $model->offsetUnset('key');
    expect($model->offsetExists('key'))->toBeFalse();
});

it('jsonSerialize and __toString work', function () {
    $model = new HistoryPartner;
    $model->setTitle('Status');

    expect($model->jsonSerialize())->toBeObject();
    expect(json_decode((string) $model, true))->toBeArray();
});

it('toHeaderValue returns JSON string', function () {
    expect(json_decode((new HistoryPartner)->toHeaderValue()))->not->toBeNull();
});

it('static setters returns array', function () {
    expect(HistoryPartner::setters())->toBeArray();
});

it('isNullableSetToNull returns false', function () {
    expect((new HistoryPartner)->isNullableSetToNull('partner_id'))->toBeFalse();
});

it('offsetSet with null offset appends to container', function () {
    $model = new \Omisai\Identigo\Model\HistoryPartner;
    $model->offsetSet(null, 'extra');
    expect($model)->toBeObject();
});
