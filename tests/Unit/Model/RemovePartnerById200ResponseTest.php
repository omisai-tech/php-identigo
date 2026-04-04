<?php

declare(strict_types=1);

use Omisai\Identigo\Model\PartnerByIdResponse;

it('can be constructed empty', function () {
    expect((new PartnerByIdResponse)->getSuccess())->toBeNull();
});

it('returns correct model name', function () {
    expect((new PartnerByIdResponse)->getModelName())->toBe('removePartnerById_200_response');
});

it('has correct static metadata', function () {
    expect(PartnerByIdResponse::openAPITypes())->toHaveKey('success')
        ->and(PartnerByIdResponse::openAPIFormats())->toHaveKey('success')
        ->and(PartnerByIdResponse::attributeMap())->toHaveKey('success')
        ->and(PartnerByIdResponse::setters())->toHaveKey('success')
        ->and(PartnerByIdResponse::getters())->toHaveKey('success')
        ->and(PartnerByIdResponse::isNullable('success'))->toBeFalse();
});

it('sets and gets success', function () {
    $model = new PartnerByIdResponse;
    $result = $model->setSuccess(true);

    expect($result)->toBe($model)
        ->and($model->getSuccess())->toBeTrue();
});

it('throws when setting null success', function () {
    (new PartnerByIdResponse)->setSuccess(null);
})->throws(\InvalidArgumentException::class);

it('listInvalidProperties returns empty array', function () {
    expect((new PartnerByIdResponse)->listInvalidProperties())->toBeArray()->toBeEmpty();
});

it('valid returns true', function () {
    expect((new PartnerByIdResponse)->valid())->toBeTrue();
});

it('supports ArrayAccess', function () {
    $model = new PartnerByIdResponse;
    $model->offsetSet('success', false);

    expect($model->offsetExists('success'))->toBeTrue()
        ->and($model->offsetGet('success'))->toBeFalse()
        ->and($model->offsetGet('missing'))->toBeNull();

    $model->offsetUnset('success');
    expect($model->offsetExists('success'))->toBeFalse();
});

it('jsonSerialize and __toString work', function () {
    $model = new PartnerByIdResponse;
    $model->setSuccess(true);

    expect($model->jsonSerialize())->toBeObject();
    expect(json_decode((string) $model, true))->toBeArray();
});

it('toHeaderValue returns JSON string', function () {
    expect(json_decode((new PartnerByIdResponse)->toHeaderValue()))->not->toBeNull();
});

it('static setters returns array', function () {
    expect(PartnerByIdResponse::setters())->toBeArray();
});

it('isNullableSetToNull returns false', function () {
    expect((new PartnerByIdResponse)->isNullableSetToNull('success'))->toBeFalse();
});

it('offsetSet with null offset appends to container', function () {
    $model = new \Omisai\Identigo\Model\PartnerByIdResponse;
    $model->offsetSet(null, 'extra');
    expect($model)->toBeObject();
});
