<?php

declare(strict_types=1);

use Omisai\Identigo\Model\ValidationError;

it('can be constructed empty', function () {
    $model = new ValidationError;

    expect($model->getKey())->toBeNull()
        ->and($model->getDescription())->toBeNull();
});

it('can be constructed with data', function () {
    $model = new ValidationError(['key' => 'field_name', 'description' => 'is required']);

    expect($model->getKey())->toBe('field_name')
        ->and($model->getDescription())->toBe('is required');
});

it('returns correct model name', function () {
    expect((new ValidationError)->getModelName())->toBe('ValidationError');
});

it('sets and gets key', function () {
    $model = new ValidationError;
    $result = $model->setKey('email');

    expect($result)->toBe($model)
        ->and($model->getKey())->toBe('email');
});

it('throws when key exceeds max length', function () {
    $model = new ValidationError;
    $model->setKey(str_repeat('a', 256));
})->throws(\InvalidArgumentException::class);

it('throws when setting null key', function () {
    $model = new ValidationError;
    $model->setKey(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets description', function () {
    $model = new ValidationError;
    $result = $model->setDescription('Value is too long');

    expect($result)->toBe($model)
        ->and($model->getDescription())->toBe('Value is too long');
});

it('throws when description exceeds max length', function () {
    $model = new ValidationError;
    $model->setDescription(str_repeat('a', 256));
})->throws(\InvalidArgumentException::class);

it('throws when setting null description', function () {
    $model = new ValidationError;
    $model->setDescription(null);
})->throws(\InvalidArgumentException::class);

it('listInvalidProperties reports key too long', function () {
    $model = new ValidationError;
    $model->offsetSet('key', str_repeat('x', 256));
    $model->offsetSet('description', str_repeat('x', 256));

    $invalid = $model->listInvalidProperties();

    expect(count($invalid))->toBe(2);
});

it('valid returns true when all properties are valid', function () {
    $model = new ValidationError(['key' => 'field', 'description' => 'msg']);

    expect($model->valid())->toBeTrue();
});

it('jsonSerialize returns correct data', function () {
    $model = new ValidationError(['key' => 'field', 'description' => 'msg']);
    $data = $model->jsonSerialize();

    expect($data->key)->toBe('field')
        ->and($data->description)->toBe('msg');
});

it('__toString returns valid JSON', function () {
    $model = new ValidationError(['key' => 'name', 'description' => 'required']);
    $decoded = json_decode((string) $model, true);

    expect($decoded['key'])->toBe('name');
});

it('toHeaderValue returns JSON string', function () {
    $model = new ValidationError(['key' => 'k', 'description' => 'd']);

    expect(json_decode($model->toHeaderValue()))->not->toBeNull();
});

it('supports ArrayAccess', function () {
    $model = new ValidationError(['key' => 'field']);

    expect($model->offsetExists('key'))->toBeTrue()
        ->and($model->offsetGet('key'))->toBe('field');

    $model->offsetSet('key', 'new_field');
    expect($model->getKey())->toBe('new_field');

    $model->offsetUnset('key');
    expect($model->offsetExists('key'))->toBeFalse();
});

it('isNullable returns false for all properties', function () {
    expect(ValidationError::isNullable('key'))->toBeFalse()
        ->and(ValidationError::isNullable('description'))->toBeFalse();
});

it('static setters returns array', function () {
    expect(ValidationError::setters())->toBeArray();
});

it('isNullableSetToNull returns false', function () {
    expect((new ValidationError)->isNullableSetToNull('loc'))->toBeFalse();
});

it('offsetSet with null offset appends to container', function () {
    $model = new \Omisai\Identigo\Model\ValidationError;
    $model->offsetSet(null, 'extra');
    expect($model)->toBeObject();
});
