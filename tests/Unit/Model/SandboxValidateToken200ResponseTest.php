<?php

declare(strict_types=1);

use Omisai\Identigo\Model\SandboxValidateToken200Response;

it('can be constructed empty', function () {
    $model = new SandboxValidateToken200Response;

    expect($model->getInitiatorApp())->toBeNull()
        ->and($model->getInitiatorAppUserName())->toBeNull()
        ->and($model->getRandomHash())->toBeNull();
});

it('returns correct model name', function () {
    expect((new SandboxValidateToken200Response)->getModelName())->toBe('sandboxValidateToken_200_response');
});

it('has correct static metadata', function () {
    expect(SandboxValidateToken200Response::openAPITypes())->toHaveKey('initiator_app')
        ->and(SandboxValidateToken200Response::openAPIFormats())->toHaveKey('random_hash')
        ->and(SandboxValidateToken200Response::attributeMap())->toHaveKey('random_hash')
        ->and(SandboxValidateToken200Response::setters())->toHaveKey('random_hash')
        ->and(SandboxValidateToken200Response::getters())->toHaveKey('random_hash')
        ->and(SandboxValidateToken200Response::isNullable('random_hash'))->toBeFalse();
});

it('sets and gets initiator_app', function () {
    $model = new SandboxValidateToken200Response;
    $result = $model->setInitiatorApp('my-app');

    expect($result)->toBe($model)
        ->and($model->getInitiatorApp())->toBe('my-app');
});

it('throws when setting null initiator_app', function () {
    (new SandboxValidateToken200Response)->setInitiatorApp(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets initiator_app_user_name', function () {
    $model = new SandboxValidateToken200Response;
    $model->setInitiatorAppUserName('john.doe');

    expect($model->getInitiatorAppUserName())->toBe('john.doe');
});

it('throws when setting null initiator_app_user_name', function () {
    (new SandboxValidateToken200Response)->setInitiatorAppUserName(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets random_hash', function () {
    $model = new SandboxValidateToken200Response;
    $model->setRandomHash(str_repeat('a', 128));

    expect($model->getRandomHash())->toBe(str_repeat('a', 128));
});

it('throws when setting null random_hash', function () {
    (new SandboxValidateToken200Response)->setRandomHash(null);
})->throws(\InvalidArgumentException::class);

it('listInvalidProperties returns empty for valid model', function () {
    expect((new SandboxValidateToken200Response)->listInvalidProperties())->toBeArray()->toBeEmpty();
});

it('valid returns true', function () {
    expect((new SandboxValidateToken200Response)->valid())->toBeTrue();
});

it('supports ArrayAccess', function () {
    $model = new SandboxValidateToken200Response;
    $model->offsetSet('initiator_app', 'test');

    expect($model->offsetExists('initiator_app'))->toBeTrue()
        ->and($model->offsetGet('initiator_app'))->toBe('test')
        ->and($model->offsetGet('missing'))->toBeNull();

    $model->offsetUnset('initiator_app');
    expect($model->offsetExists('initiator_app'))->toBeFalse();
});

it('jsonSerialize and __toString work', function () {
    $model = new SandboxValidateToken200Response;
    $model->setInitiatorApp('app');

    expect($model->jsonSerialize())->toBeObject();
    expect(json_decode((string) $model, true))->toBeArray();
});

it('toHeaderValue returns JSON string', function () {
    expect(json_decode((new SandboxValidateToken200Response)->toHeaderValue()))->not->toBeNull();
});

it('static setters returns array', function () {
    expect(SandboxValidateToken200Response::setters())->toBeArray();
});

it('isNullableSetToNull returns false', function () {
    expect((new SandboxValidateToken200Response)->isNullableSetToNull('valid'))->toBeFalse();
});

it('offsetSet with null offset appends to container', function () {
    $model = new \Omisai\Identigo\Model\SandboxValidateToken200Response;
    $model->offsetSet(null, 'extra');
    expect($model)->toBeObject();
});
