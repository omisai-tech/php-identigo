<?php

declare(strict_types=1);

use Omisai\Identigo\Model\RemovePartnerById200Response;

it('can be constructed empty', function () {
    expect((new RemovePartnerById200Response)->getSuccess())->toBeNull();
});

it('returns correct model name', function () {
    expect((new RemovePartnerById200Response)->getModelName())->toBe('removePartnerById_200_response');
});

it('has correct static metadata', function () {
    expect(RemovePartnerById200Response::openAPITypes())->toHaveKey('success')
        ->and(RemovePartnerById200Response::openAPIFormats())->toHaveKey('success')
        ->and(RemovePartnerById200Response::attributeMap())->toHaveKey('success')
        ->and(RemovePartnerById200Response::setters())->toHaveKey('success')
        ->and(RemovePartnerById200Response::getters())->toHaveKey('success')
        ->and(RemovePartnerById200Response::isNullable('success'))->toBeFalse();
});

it('sets and gets success', function () {
    $model = new RemovePartnerById200Response;
    $result = $model->setSuccess(true);

    expect($result)->toBe($model)
        ->and($model->getSuccess())->toBeTrue();
});

it('throws when setting null success', function () {
    (new RemovePartnerById200Response)->setSuccess(null);
})->throws(\InvalidArgumentException::class);

it('listInvalidProperties returns empty array', function () {
    expect((new RemovePartnerById200Response)->listInvalidProperties())->toBeArray()->toBeEmpty();
});

it('valid returns true', function () {
    expect((new RemovePartnerById200Response)->valid())->toBeTrue();
});

it('supports ArrayAccess', function () {
    $model = new RemovePartnerById200Response;
    $model->offsetSet('success', false);

    expect($model->offsetExists('success'))->toBeTrue()
        ->and($model->offsetGet('success'))->toBeFalse()
        ->and($model->offsetGet('missing'))->toBeNull();

    $model->offsetUnset('success');
    expect($model->offsetExists('success'))->toBeFalse();
});

it('jsonSerialize and __toString work', function () {
    $model = new RemovePartnerById200Response;
    $model->setSuccess(true);

    expect($model->jsonSerialize())->toBeObject();
    expect(json_decode((string) $model, true))->toBeArray();
});

it('toHeaderValue returns JSON string', function () {
    expect(json_decode((new RemovePartnerById200Response)->toHeaderValue()))->not->toBeNull();
});

it('static setters returns array', function () {
    expect(RemovePartnerById200Response::setters())->toBeArray();
});

it('isNullableSetToNull returns false', function () {
    expect((new RemovePartnerById200Response)->isNullableSetToNull('success'))->toBeFalse();
});

it('offsetSet with null offset appends to container', function () {
    $model = new \Omisai\Identigo\Model\RemovePartnerById200Response;
    $model->offsetSet(null, 'extra');
    expect($model)->toBeObject();
});
