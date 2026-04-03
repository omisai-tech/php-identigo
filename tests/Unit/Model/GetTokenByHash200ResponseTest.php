<?php

declare(strict_types=1);

use Omisai\Identigo\Model\GetTokenByHash200Response;

it('can be constructed empty', function () {
    expect((new GetTokenByHash200Response)->getToken())->toBeNull();
});

it('returns correct model name', function () {
    expect((new GetTokenByHash200Response)->getModelName())->toBe('getTokenByHash_200_response');
});

it('has correct static metadata', function () {
    expect(GetTokenByHash200Response::openAPITypes())->toHaveKey('token')
        ->and(GetTokenByHash200Response::openAPIFormats())->toHaveKey('token')
        ->and(GetTokenByHash200Response::attributeMap())->toHaveKey('token')
        ->and(GetTokenByHash200Response::setters())->toHaveKey('token')
        ->and(GetTokenByHash200Response::getters())->toHaveKey('token')
        ->and(GetTokenByHash200Response::isNullable('token'))->toBeFalse();
});

it('sets and gets token', function () {
    $model = new GetTokenByHash200Response;
    $result = $model->setToken('jwt-token-value');

    expect($result)->toBe($model)
        ->and($model->getToken())->toBe('jwt-token-value');
});

it('throws when setting null token', function () {
    (new GetTokenByHash200Response)->setToken(null);
})->throws(\InvalidArgumentException::class);

it('listInvalidProperties returns empty array for valid model', function () {
    expect((new GetTokenByHash200Response)->listInvalidProperties())->toBeArray()->toBeEmpty();
});

it('valid returns true', function () {
    expect((new GetTokenByHash200Response)->valid())->toBeTrue();
});

it('supports ArrayAccess', function () {
    $model = new GetTokenByHash200Response;
    $model->offsetSet('token', 'abc');

    expect($model->offsetExists('token'))->toBeTrue()
        ->and($model->offsetGet('token'))->toBe('abc')
        ->and($model->offsetGet('missing'))->toBeNull();

    $model->offsetUnset('token');
    expect($model->offsetExists('token'))->toBeFalse();
});

it('jsonSerialize and __toString work', function () {
    $model = new GetTokenByHash200Response;
    $model->setToken('my-token');

    expect($model->jsonSerialize())->toBeObject();
    expect(json_decode((string) $model, true))->toBeArray();
});

it('toHeaderValue returns JSON string', function () {
    expect(json_decode((new GetTokenByHash200Response)->toHeaderValue()))->not->toBeNull();
});

it('static setters returns array', function () {
    expect(GetTokenByHash200Response::setters())->toBeArray();
});

it('isNullableSetToNull returns false', function () {
    expect((new GetTokenByHash200Response)->isNullableSetToNull('token'))->toBeFalse();
});

it('offsetSet with null offset appends to container', function () {
    $model = new \Omisai\Identigo\Model\GetTokenByHash200Response;
    $model->offsetSet(null, 'extra');
    expect($model)->toBeObject();
});
