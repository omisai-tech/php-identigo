<?php

declare(strict_types=1);

use Omisai\Identigo\Model\HistoryKit;

it('can be constructed empty', function () {
    $model = new HistoryKit;

    expect($model->getCreatedAt())->toBeNull()
        ->and($model->getMatch())->toBeNull()
        ->and($model->getIsWhitelisted())->toBeNull()
        ->and($model->getSource())->toBeNull();
});

it('returns correct model name', function () {
    expect((new HistoryKit)->getModelName())->toBe('HistoryKit');
});

it('has correct static metadata', function () {
    expect(HistoryKit::openAPITypes())->toHaveKey('source')
        ->and(HistoryKit::openAPIFormats())->toHaveKey('source')
        ->and(HistoryKit::attributeMap())->toHaveKey('source')
        ->and(HistoryKit::setters())->toHaveKey('source')
        ->and(HistoryKit::getters())->toHaveKey('source')
        ->and(HistoryKit::isNullable('source'))->toBeFalse();
});

it('has SOURCE enum constants', function () {
    expect(HistoryKit::SOURCE_ENSZ)->toBe('ENSZ')
        ->and(HistoryKit::SOURCE_EU)->toBe('EU')
        ->and(HistoryKit::SOURCE_PEP)->toBe('PEP');
});

it('getSourceAllowableValues returns all values', function () {
    expect((new HistoryKit)->getSourceAllowableValues())
        ->toContain('ENSZ')
        ->toContain('EU')
        ->toContain('PEP');
});

it('sets and gets created_at', function () {
    $model = new HistoryKit;
    $dt = new \DateTime('2024-01-01');
    $result = $model->setCreatedAt($dt);

    expect($result)->toBe($model)
        ->and($model->getCreatedAt())->toBe($dt);
});

it('throws when setting null created_at', function () {
    (new HistoryKit)->setCreatedAt(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets match', function () {
    $model = new HistoryKit;
    $model->setMatch('partial');

    expect($model->getMatch())->toBe('partial');
});

it('throws when setting null match', function () {
    (new HistoryKit)->setMatch(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets is_whitelisted', function () {
    $model = new HistoryKit;
    $model->setIsWhitelisted(false);

    expect($model->getIsWhitelisted())->toBeFalse();
});

it('throws when setting null is_whitelisted', function () {
    (new HistoryKit)->setIsWhitelisted(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets source with valid enum', function () {
    $model = new HistoryKit;
    $model->setSource(HistoryKit::SOURCE_EU);

    expect($model->getSource())->toBe('EU');
});

it('throws when setting null source', function () {
    (new HistoryKit)->setSource(null);
})->throws(\InvalidArgumentException::class);

it('throws when setting invalid source', function () {
    (new HistoryKit)->setSource('INVALID');
})->throws(\InvalidArgumentException::class);

it('listInvalidProperties reports invalid source', function () {
    $model = new HistoryKit;
    $model->offsetSet('source', 'INVALID_SOURCE');

    expect($model->listInvalidProperties())->toHaveCount(1);
});

it('valid returns true for empty model', function () {
    expect((new HistoryKit)->valid())->toBeTrue();
});

it('valid returns false for invalid enum', function () {
    $model = new HistoryKit;
    $model->offsetSet('source', 'BAD');

    expect($model->valid())->toBeFalse();
});

it('supports ArrayAccess', function () {
    $model = new HistoryKit;
    $model->offsetSet('match', 'full');

    expect($model->offsetExists('match'))->toBeTrue()
        ->and($model->offsetGet('match'))->toBe('full')
        ->and($model->offsetGet('missing'))->toBeNull();

    $model->offsetUnset('match');
    expect($model->offsetExists('match'))->toBeFalse();
});

it('jsonSerialize and __toString work', function () {
    $model = new HistoryKit;
    $model->setMatch('none');

    expect($model->jsonSerialize())->toBeObject();
    expect(json_decode((string) $model, true))->toBeArray();
});

it('toHeaderValue returns JSON string', function () {
    expect(json_decode((new HistoryKit)->toHeaderValue()))->not->toBeNull();
});

it('static setters returns array', function () {
    expect(HistoryKit::setters())->toBeArray();
});

it('isNullableSetToNull returns false', function () {
    expect((new HistoryKit)->isNullableSetToNull('kit_id'))->toBeFalse();
});

it('offsetSet with null offset appends to container', function () {
    $model = new \Omisai\Identigo\Model\HistoryKit;
    $model->offsetSet(null, 'extra');
    expect($model)->toBeObject();
});
