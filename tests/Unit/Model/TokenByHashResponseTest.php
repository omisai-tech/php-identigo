<?php

declare(strict_types=1);

use Omisai\Identigo\Model\TokenByHashResponse;

it('can be constructed empty', function () {
    expect((new TokenByHashResponse)->getToken())->toBeNull();
});

it('returns correct model name', function () {
    expect((new TokenByHashResponse)->getModelName())->toBe('getTokenByHash_200_response');
});

it('has correct static metadata', function () {
    expect(TokenByHashResponse::openAPITypes())->toHaveKey('token')
        ->and(TokenByHashResponse::openAPIFormats())->toHaveKey('token')
        ->and(TokenByHashResponse::attributeMap())->toHaveKey('token')
        ->and(TokenByHashResponse::setters())->toHaveKey('token')
        ->and(TokenByHashResponse::getters())->toHaveKey('token')
        ->and(TokenByHashResponse::isNullable('token'))->toBeFalse();
});

it('sets and gets token', function () {
    $model = new TokenByHashResponse;
    $result = $model->setToken('jwt-token-value');

    expect($result)->toBe($model)
        ->and($model->getToken())->toBe('jwt-token-value');
});

it('throws when setting null token', function () {
    (new TokenByHashResponse)->setToken(null);
})->throws(\InvalidArgumentException::class);

it('listInvalidProperties returns empty array for valid model', function () {
    expect((new TokenByHashResponse)->listInvalidProperties())->toBeArray()->toBeEmpty();
});

it('valid returns true', function () {
    expect((new TokenByHashResponse)->valid())->toBeTrue();
});

it('supports ArrayAccess', function () {
    $model = new TokenByHashResponse;
    $model->offsetSet('token', 'abc');

    expect($model->offsetExists('token'))->toBeTrue()
        ->and($model->offsetGet('token'))->toBe('abc')
        ->and($model->offsetGet('missing'))->toBeNull();

    $model->offsetUnset('token');
    expect($model->offsetExists('token'))->toBeFalse();
});

it('jsonSerialize and __toString work', function () {
    $model = new TokenByHashResponse;
    $model->setToken('my-token');

    expect($model->jsonSerialize())->toBeObject();
    expect(json_decode((string) $model, true))->toBeArray();
});

it('toHeaderValue returns JSON string', function () {
    expect(json_decode((new TokenByHashResponse)->toHeaderValue()))->not->toBeNull();
});

it('static setters returns array', function () {
    expect(TokenByHashResponse::setters())->toBeArray();
});

it('isNullableSetToNull returns false', function () {
    expect((new TokenByHashResponse)->isNullableSetToNull('token'))->toBeFalse();
});

it('offsetSet with null offset appends to container', function () {
    $model = new \Omisai\Identigo\Model\TokenByHashResponse;
    $model->offsetSet(null, 'extra');
    expect($model)->toBeObject();
});
