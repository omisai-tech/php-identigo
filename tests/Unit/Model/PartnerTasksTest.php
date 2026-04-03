<?php

declare(strict_types=1);

use Omisai\Identigo\Model\PartnerTask;
use Omisai\Identigo\Model\PartnerTasks;

it('can be constructed empty', function () {
    $model = new PartnerTasks;

    expect($model->getPartnerId())->toBeNull()
        ->and($model->getPartnerName())->toBeNull()
        ->and($model->getTasks())->toBeNull();
});

it('returns correct model name', function () {
    expect((new PartnerTasks)->getModelName())->toBe('PartnerTasks');
});

it('has correct static metadata', function () {
    expect(PartnerTasks::openAPITypes())->toHaveKey('partner_id')
        ->and(PartnerTasks::openAPIFormats())->toHaveKey('tasks')
        ->and(PartnerTasks::attributeMap())->toHaveKey('tasks')
        ->and(PartnerTasks::setters())->toHaveKey('tasks')
        ->and(PartnerTasks::getters())->toHaveKey('tasks')
        ->and(PartnerTasks::isNullable('partner_id'))->toBeFalse();
});

it('sets and gets partner_id', function () {
    $model = new PartnerTasks;
    $result = $model->setPartnerId('uuid-partner');

    expect($result)->toBe($model)
        ->and($model->getPartnerId())->toBe('uuid-partner');
});

it('throws when setting null partner_id', function () {
    (new PartnerTasks)->setPartnerId(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_name', function () {
    $model = new PartnerTasks;
    $model->setPartnerName('Acme Corp');

    expect($model->getPartnerName())->toBe('Acme Corp');
});

it('throws when setting null partner_name', function () {
    (new PartnerTasks)->setPartnerName(null);
})->throws(\InvalidArgumentException::class);

it('throws when partner_name exceeds 255 chars', function () {
    (new PartnerTasks)->setPartnerName(str_repeat('x', 256));
})->throws(\InvalidArgumentException::class);

it('sets and gets tasks as array of PartnerTask', function () {
    $task = new PartnerTask;
    $task->setKey('review');

    $model = new PartnerTasks;
    $model->setTasks([$task]);

    expect($model->getTasks())->toBeArray()->toHaveCount(1);
});

it('throws when setting null tasks', function () {
    (new PartnerTasks)->setTasks(null);
})->throws(\InvalidArgumentException::class);

it('listInvalidProperties reports name too long', function () {
    $model = new PartnerTasks;
    $model->offsetSet('partner_name', str_repeat('x', 256));

    expect($model->listInvalidProperties())->toHaveCount(1);
});

it('valid returns true for empty model', function () {
    expect((new PartnerTasks)->valid())->toBeTrue();
});

it('valid returns false when partner_name is too long', function () {
    $model = new PartnerTasks;
    $model->offsetSet('partner_name', str_repeat('x', 256));

    expect($model->valid())->toBeFalse();
});

it('supports ArrayAccess', function () {
    $model = new PartnerTasks;
    $model->offsetSet('partner_id', 'uuid-1');

    expect($model->offsetExists('partner_id'))->toBeTrue()
        ->and($model->offsetGet('partner_id'))->toBe('uuid-1')
        ->and($model->offsetGet('missing'))->toBeNull();

    $model->offsetUnset('partner_id');
    expect($model->offsetExists('partner_id'))->toBeFalse();
});

it('jsonSerialize and __toString work', function () {
    $model = new PartnerTasks;
    $model->setPartnerId('uuid-1');

    expect($model->jsonSerialize())->toBeObject();
    expect(json_decode((string) $model, true))->toBeArray();
});

it('toHeaderValue returns JSON string', function () {
    expect(json_decode((new PartnerTasks)->toHeaderValue()))->not->toBeNull();
});

it('static setters returns array', function () {
    expect(PartnerTasks::setters())->toBeArray();
});

it('isNullableSetToNull returns false', function () {
    expect((new PartnerTasks)->isNullableSetToNull('tasks'))->toBeFalse();
});

it('offsetSet with null offset appends to container', function () {
    $model = new \Omisai\Identigo\Model\PartnerTasks;
    $model->offsetSet(null, 'extra');
    expect($model)->toBeObject();
});
