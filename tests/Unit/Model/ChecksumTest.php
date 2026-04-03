<?php

declare(strict_types=1);

use Omisai\Identigo\Model\Checksum;
use Omisai\Identigo\ObjectSerializer;

it('can be constructed empty', function () {
    $model = new Checksum;

    expect($model->getPartnerId())->toBeNull()
        ->and($model->getChecksum())->toBeNull();
});

it('can be constructed with data', function () {
    $model = new Checksum(['partner_id' => 'uuid-123', 'checksum' => 'sha256abc']);

    expect($model->getPartnerId())->toBe('uuid-123')
        ->and($model->getChecksum())->toBe('sha256abc');
});

it('returns correct model name', function () {
    $model = new Checksum;

    expect($model->getModelName())->toBe('Checksum');
});

it('has correct openAPI types', function () {
    $types = Checksum::openAPITypes();

    expect($types['partner_id'])->toBe('string')
        ->and($types['checksum'])->toBe('string');
});

it('has correct openAPI formats', function () {
    $formats = Checksum::openAPIFormats();

    expect($formats['partner_id'])->toBe('uuid')
        ->and($formats['checksum'])->toBeNull();
});

it('has correct attribute map', function () {
    $map = Checksum::attributeMap();

    expect($map['partner_id'])->toBe('partner_id')
        ->and($map['checksum'])->toBe('checksum');
});

it('has correct setters', function () {
    $setters = Checksum::setters();

    expect($setters['partner_id'])->toBe('setPartnerId')
        ->and($setters['checksum'])->toBe('setChecksum');
});

it('has correct getters', function () {
    $getters = Checksum::getters();

    expect($getters['partner_id'])->toBe('getPartnerId')
        ->and($getters['checksum'])->toBe('getChecksum');
});

it('sets and gets partner_id', function () {
    $model = new Checksum;
    $result = $model->setPartnerId('uuid-456');

    expect($result)->toBe($model)
        ->and($model->getPartnerId())->toBe('uuid-456');
});

it('throws when setting null partner_id', function () {
    $model = new Checksum;
    $model->setPartnerId(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets checksum', function () {
    $model = new Checksum;
    $result = $model->setChecksum('sha256hash');

    expect($result)->toBe($model)
        ->and($model->getChecksum())->toBe('sha256hash');
});

it('throws when checksum exceeds max length', function () {
    $model = new Checksum;
    $model->setChecksum(str_repeat('a', 256));
})->throws(\InvalidArgumentException::class);

it('throws when setting null checksum', function () {
    $model = new Checksum;
    $model->setChecksum(null);
})->throws(\InvalidArgumentException::class);

it('property is not nullable', function () {
    expect(Checksum::isNullable('partner_id'))->toBeFalse()
        ->and(Checksum::isNullable('checksum'))->toBeFalse()
        ->and(Checksum::isNullable('nonexistent'))->toBeFalse();
});

it('isNullableSetToNull returns false for non-nullable', function () {
    $model = new Checksum;

    expect($model->isNullableSetToNull('partner_id'))->toBeFalse();
});

it('listInvalidProperties returns empty for valid model', function () {
    $model = new Checksum(['partner_id' => 'uuid', 'checksum' => 'abc']);

    expect($model->listInvalidProperties())->toBeEmpty();
});

it('listInvalidProperties reports checksum too long', function () {
    $model = new Checksum;
    // bypass setter to test listInvalidProperties directly
    $model->offsetSet('checksum', str_repeat('x', 256));

    $invalid = $model->listInvalidProperties();

    expect($invalid)->not->toBeEmpty()
        ->and($invalid[0])->toContain('checksum');
});

it('valid returns true for valid model', function () {
    $model = new Checksum(['partner_id' => 'uuid', 'checksum' => 'abc']);

    expect($model->valid())->toBeTrue();
});

it('valid returns false for invalid model', function () {
    $model = new Checksum;
    $model->offsetSet('checksum', str_repeat('x', 256));

    expect($model->valid())->toBeFalse();
});

// ArrayAccess

it('supports offsetExists', function () {
    $model = new Checksum(['partner_id' => 'uuid-123']);

    expect($model->offsetExists('partner_id'))->toBeTrue()
        ->and($model->offsetExists('nonexistent'))->toBeFalse();
});

it('supports offsetGet', function () {
    $model = new Checksum(['partner_id' => 'uuid-123']);

    expect($model->offsetGet('partner_id'))->toBe('uuid-123')
        ->and($model->offsetGet('nonexistent'))->toBeNull();
});

it('supports offsetSet with key', function () {
    $model = new Checksum;
    $model->offsetSet('partner_id', 'new-uuid');

    expect($model->getPartnerId())->toBe('new-uuid');
});

it('supports offsetSet without key (append)', function () {
    $model = new Checksum;
    $model->offsetSet(null, 'appended');

    expect($model->offsetExists(0))->toBeTrue();
});

it('supports offsetUnset', function () {
    $model = new Checksum(['partner_id' => 'uuid-123']);
    $model->offsetUnset('partner_id');

    expect($model->offsetExists('partner_id'))->toBeFalse();
});

// Serialization

it('jsonSerialize returns correct data', function () {
    $model = new Checksum(['partner_id' => 'uuid-123', 'checksum' => 'sha256abc']);
    $data = $model->jsonSerialize();

    expect($data)->toBeObject()
        ->and($data->partner_id)->toBe('uuid-123')
        ->and($data->checksum)->toBe('sha256abc');
});

it('__toString returns JSON string', function () {
    $model = new Checksum(['partner_id' => 'uuid-123', 'checksum' => 'sha256abc']);
    $json = (string) $model;
    $decoded = json_decode($json, true);

    expect($decoded['partner_id'])->toBe('uuid-123');
});

it('toHeaderValue returns JSON string', function () {
    $model = new Checksum(['partner_id' => 'uuid-123', 'checksum' => 'abc']);
    $header = $model->toHeaderValue();

    expect($header)->toBeString()
        ->and(json_decode($header))->not->toBeNull();
});

it('static setters returns array', function () {
    expect(Checksum::setters())->toBeArray();
});

it('isNullableSetToNull returns false', function () {
    expect((new Checksum)->isNullableSetToNull('checksum'))->toBeFalse();
});

it('offsetSet with null offset appends to container', function () {
    $model = new \Omisai\Identigo\Model\Checksum;
    $model->offsetSet(null, 'extra');
    expect($model)->toBeObject();
});
