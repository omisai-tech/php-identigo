<?php

declare(strict_types=1);

use Omisai\Identigo\Model\GetTokenByHashRequest;

it('can be constructed empty', function () {
    $model = new GetTokenByHashRequest;

    expect($model->getHash())->toBeNull();
});

it('can be constructed with hash', function () {
    $hash = str_repeat('a', 128);
    $model = new GetTokenByHashRequest(['hash' => $hash]);

    expect($model->getHash())->toBe($hash);
});

it('returns correct model name', function () {
    expect((new GetTokenByHashRequest)->getModelName())->toBe('getTokenByHash_request');
});

it('sets and gets valid hash', function () {
    $hash = str_repeat('b', 128);
    $model = new GetTokenByHashRequest;

    $result = $model->setHash($hash);

    expect($result)->toBe($model)
        ->and($model->getHash())->toBe($hash);
});

it('throws when hash is null', function () {
    $model = new GetTokenByHashRequest;
    $model->setHash(null);
})->throws(\InvalidArgumentException::class);

it('throws when hash is too long', function () {
    $model = new GetTokenByHashRequest;
    $model->setHash(str_repeat('x', 129));
})->throws(\InvalidArgumentException::class);

it('throws when hash is too short', function () {
    $model = new GetTokenByHashRequest;
    $model->setHash(str_repeat('x', 127));
})->throws(\InvalidArgumentException::class);

it('listInvalidProperties reports null hash', function () {
    $model = new GetTokenByHashRequest;
    $invalid = $model->listInvalidProperties();

    expect($invalid)->not->toBeEmpty()
        ->and($invalid[0])->toContain('hash');
});

it('listInvalidProperties reports hash too long', function () {
    $model = new GetTokenByHashRequest;
    $model->offsetSet('hash', str_repeat('x', 129));
    $invalid = $model->listInvalidProperties();

    expect($invalid)->not->toBeEmpty();
});

it('listInvalidProperties reports hash too short', function () {
    $model = new GetTokenByHashRequest;
    $model->offsetSet('hash', str_repeat('x', 127));
    $invalid = $model->listInvalidProperties();

    expect($invalid)->not->toBeEmpty();
});

it('valid returns true for exactly 128 char hash', function () {
    $model = new GetTokenByHashRequest(['hash' => str_repeat('a', 128)]);

    expect($model->valid())->toBeTrue();
});

it('isNullable returns false', function () {
    expect(GetTokenByHashRequest::isNullable('hash'))->toBeFalse();
});

it('supports ArrayAccess', function () {
    $hash = str_repeat('a', 128);
    $model = new GetTokenByHashRequest(['hash' => $hash]);

    expect($model->offsetExists('hash'))->toBeTrue()
        ->and($model->offsetGet('hash'))->toBe($hash)
        ->and($model->offsetGet('nonexistent'))->toBeNull();

    $model->offsetSet('hash', str_repeat('b', 128));
    expect($model->getHash())->toBe(str_repeat('b', 128));

    $model->offsetUnset('hash');
    expect($model->offsetExists('hash'))->toBeFalse();
});

it('offsetSet with null key appends', function () {
    $model = new GetTokenByHashRequest;
    $model->offsetSet(null, 'value');

    expect($model->offsetExists(0))->toBeTrue();
});

it('jsonSerialize returns correct data', function () {
    $hash = str_repeat('a', 128);
    $model = new GetTokenByHashRequest(['hash' => $hash]);
    $data = $model->jsonSerialize();

    expect($data)->toBeObject()
        ->and($data->hash)->toBe($hash);
});

it('__toString returns valid JSON', function () {
    $hash = str_repeat('a', 128);
    $model = new GetTokenByHashRequest(['hash' => $hash]);
    $decoded = json_decode((string) $model, true);

    expect($decoded['hash'])->toBe($hash);
});

it('toHeaderValue returns JSON string', function () {
    $hash = str_repeat('a', 128);
    $model = new GetTokenByHashRequest(['hash' => $hash]);

    expect(json_decode($model->toHeaderValue()))->not->toBeNull();
});

it('has correct static metadata', function () {
    expect(GetTokenByHashRequest::openAPITypes())->toHaveKey('hash')
        ->and(GetTokenByHashRequest::openAPIFormats())->toHaveKey('hash')
        ->and(GetTokenByHashRequest::attributeMap())->toHaveKey('hash')
        ->and(GetTokenByHashRequest::setters())->toHaveKey('hash')
        ->and(GetTokenByHashRequest::getters())->toHaveKey('hash');
});

it('static setters returns array', function () {
    expect(GetTokenByHashRequest::setters())->toBeArray();
});

it('isNullableSetToNull returns false', function () {
    expect((new GetTokenByHashRequest)->isNullableSetToNull('hash'))->toBeFalse();
});

it('offsetSet with null offset appends to container', function () {
    $model = new \Omisai\Identigo\Model\GetTokenByHashRequest;
    $model->offsetSet(null, 'extra');
    expect($model)->toBeObject();
});
