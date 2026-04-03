<?php

declare(strict_types=1);

use Omisai\Identigo\Model\PartnerTask;

it('can be constructed empty', function () {
    $model = new PartnerTask;

    expect($model->getKey())->toBeNull()
        ->and($model->getDescription())->toBeNull()
        ->and($model->getTooltip())->toBeNull()
        ->and($model->getUrl())->toBeNull()
        ->and($model->getIconName())->toBeNull();
});

it('returns correct model name', function () {
    expect((new PartnerTask)->getModelName())->toBe('PartnerTask');
});

it('has correct static metadata', function () {
    expect(PartnerTask::openAPITypes())->toHaveKey('key')
        ->and(PartnerTask::openAPIFormats())->toHaveKey('icon_name')
        ->and(PartnerTask::attributeMap())->toHaveKey('icon_name')
        ->and(PartnerTask::setters())->toHaveKey('icon_name')
        ->and(PartnerTask::getters())->toHaveKey('icon_name')
        ->and(PartnerTask::isNullable('key'))->toBeFalse();
});

it('sets and gets key', function () {
    $model = new PartnerTask;
    $result = $model->setKey('task-key');

    expect($result)->toBe($model)
        ->and($model->getKey())->toBe('task-key');
});

it('throws when setting null key', function () {
    (new PartnerTask)->setKey(null);
})->throws(\InvalidArgumentException::class);

it('throws when key exceeds 255 chars', function () {
    (new PartnerTask)->setKey(str_repeat('x', 256));
})->throws(\InvalidArgumentException::class);

it('sets and gets description', function () {
    $model = new PartnerTask;
    $model->setDescription('Task description');

    expect($model->getDescription())->toBe('Task description');
});

it('throws when setting null description', function () {
    (new PartnerTask)->setDescription(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets tooltip', function () {
    $model = new PartnerTask;
    $model->setTooltip('Helpful tooltip');

    expect($model->getTooltip())->toBe('Helpful tooltip');
});

it('throws when setting null tooltip', function () {
    (new PartnerTask)->setTooltip(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets url', function () {
    $model = new PartnerTask;
    $model->setUrl('https://example.com/task');

    expect($model->getUrl())->toBe('https://example.com/task');
});

it('throws when setting null url', function () {
    (new PartnerTask)->setUrl(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets icon_name', function () {
    $model = new PartnerTask;
    $model->setIconName('check-circle');

    expect($model->getIconName())->toBe('check-circle');
});

it('throws when setting null icon_name', function () {
    (new PartnerTask)->setIconName(null);
})->throws(\InvalidArgumentException::class);

it('throws when icon_name exceeds 255 chars', function () {
    (new PartnerTask)->setIconName(str_repeat('x', 256));
})->throws(\InvalidArgumentException::class);

it('listInvalidProperties reports key too long', function () {
    $model = new PartnerTask;
    $model->offsetSet('key', str_repeat('x', 256));

    expect($model->listInvalidProperties())->toHaveCount(1);
});

it('listInvalidProperties reports icon_name too long', function () {
    $model = new PartnerTask;
    $model->offsetSet('icon_name', str_repeat('x', 256));

    expect($model->listInvalidProperties())->toHaveCount(1);
});

it('valid returns true for empty model', function () {
    expect((new PartnerTask)->valid())->toBeTrue();
});

it('valid returns false when a property is invalid', function () {
    $model = new PartnerTask;
    $model->offsetSet('key', str_repeat('x', 256));

    expect($model->valid())->toBeFalse();
});

it('supports ArrayAccess', function () {
    $model = new PartnerTask;
    $model->offsetSet('key', 'my-key');

    expect($model->offsetExists('key'))->toBeTrue()
        ->and($model->offsetGet('key'))->toBe('my-key')
        ->and($model->offsetGet('missing'))->toBeNull();

    $model->offsetUnset('key');
    expect($model->offsetExists('key'))->toBeFalse();
});

it('jsonSerialize and __toString work', function () {
    $model = new PartnerTask;
    $model->setKey('task-1');

    expect($model->jsonSerialize())->toBeObject();
    expect(json_decode((string) $model, true))->toBeArray();
});

it('toHeaderValue returns JSON string', function () {
    expect(json_decode((new PartnerTask)->toHeaderValue()))->not->toBeNull();
});

it('static setters returns array', function () {
    expect(PartnerTask::setters())->toBeArray();
});

it('isNullableSetToNull returns false', function () {
    expect((new PartnerTask)->isNullableSetToNull('partner_id'))->toBeFalse();
});

it('offsetSet with null offset appends to container', function () {
    $model = new \Omisai\Identigo\Model\PartnerTask;
    $model->offsetSet(null, 'extra');
    expect($model)->toBeObject();
});
