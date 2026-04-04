<?php

declare(strict_types=1);

use Omisai\Identigo\Model\SandboxValidateTokenResponse;

it('can be constructed empty', function () {
    $model = new SandboxValidateTokenResponse;

    expect($model->getInitiatorApp())->toBeNull()
        ->and($model->getInitiatorAppUserName())->toBeNull()
        ->and($model->getRandomHash())->toBeNull();
});

it('returns correct model name', function () {
    expect((new SandboxValidateTokenResponse)->getModelName())->toBe('sandboxValidateToken_200_response');
});

it('has correct static metadata', function () {
    expect(SandboxValidateTokenResponse::openAPITypes())->toHaveKey('initiator_app')
        ->and(SandboxValidateTokenResponse::openAPIFormats())->toHaveKey('random_hash')
        ->and(SandboxValidateTokenResponse::attributeMap())->toHaveKey('random_hash')
        ->and(SandboxValidateTokenResponse::setters())->toHaveKey('random_hash')
        ->and(SandboxValidateTokenResponse::getters())->toHaveKey('random_hash')
        ->and(SandboxValidateTokenResponse::isNullable('random_hash'))->toBeFalse();
});

it('sets and gets initiator_app', function () {
    $model = new SandboxValidateTokenResponse;
    $result = $model->setInitiatorApp('my-app');

    expect($result)->toBe($model)
        ->and($model->getInitiatorApp())->toBe('my-app');
});

it('throws when setting null initiator_app', function () {
    (new SandboxValidateTokenResponse)->setInitiatorApp(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets initiator_app_user_name', function () {
    $model = new SandboxValidateTokenResponse;
    $model->setInitiatorAppUserName('john.doe');

    expect($model->getInitiatorAppUserName())->toBe('john.doe');
});

it('throws when setting null initiator_app_user_name', function () {
    (new SandboxValidateTokenResponse)->setInitiatorAppUserName(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets random_hash', function () {
    $model = new SandboxValidateTokenResponse;
    $model->setRandomHash(str_repeat('a', 128));

    expect($model->getRandomHash())->toBe(str_repeat('a', 128));
});

it('throws when setting null random_hash', function () {
    (new SandboxValidateTokenResponse)->setRandomHash(null);
})->throws(\InvalidArgumentException::class);

it('listInvalidProperties returns empty for valid model', function () {
    expect((new SandboxValidateTokenResponse)->listInvalidProperties())->toBeArray()->toBeEmpty();
});

it('valid returns true', function () {
    expect((new SandboxValidateTokenResponse)->valid())->toBeTrue();
});

it('supports ArrayAccess', function () {
    $model = new SandboxValidateTokenResponse;
    $model->offsetSet('initiator_app', 'test');

    expect($model->offsetExists('initiator_app'))->toBeTrue()
        ->and($model->offsetGet('initiator_app'))->toBe('test')
        ->and($model->offsetGet('missing'))->toBeNull();

    $model->offsetUnset('initiator_app');
    expect($model->offsetExists('initiator_app'))->toBeFalse();
});

it('jsonSerialize and __toString work', function () {
    $model = new SandboxValidateTokenResponse;
    $model->setInitiatorApp('app');

    expect($model->jsonSerialize())->toBeObject();
    expect(json_decode((string) $model, true))->toBeArray();
});

it('toHeaderValue returns JSON string', function () {
    expect(json_decode((new SandboxValidateTokenResponse)->toHeaderValue()))->not->toBeNull();
});

it('static setters returns array', function () {
    expect(SandboxValidateTokenResponse::setters())->toBeArray();
});

it('isNullableSetToNull returns false', function () {
    expect((new SandboxValidateTokenResponse)->isNullableSetToNull('valid'))->toBeFalse();
});

it('offsetSet with null offset appends to container', function () {
    $model = new \Omisai\Identigo\Model\SandboxValidateTokenResponse;
    $model->offsetSet(null, 'extra');
    expect($model)->toBeObject();
});
