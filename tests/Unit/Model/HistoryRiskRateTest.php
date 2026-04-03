<?php

declare(strict_types=1);

use Omisai\Identigo\Model\HistoryRiskRate;

it('can be constructed empty', function () {
    $model = new HistoryRiskRate;

    expect($model->getDate())->toBeNull()
        ->and($model->getNewRiskRate())->toBeNull()
        ->and($model->getNewRiskRateTitle())->toBeNull()
        ->and($model->getNewRiskRateReason())->toBeNull()
        ->and($model->getCreatedAt())->toBeNull();
});

it('returns correct model name', function () {
    expect((new HistoryRiskRate)->getModelName())->toBe('HistoryRiskRate');
});

it('has correct static metadata', function () {
    expect(HistoryRiskRate::openAPITypes())->toHaveKey('date')
        ->and(HistoryRiskRate::openAPIFormats())->toHaveKey('created_at')
        ->and(HistoryRiskRate::attributeMap())->toHaveKey('created_at')
        ->and(HistoryRiskRate::setters())->toHaveKey('created_at')
        ->and(HistoryRiskRate::getters())->toHaveKey('created_at')
        ->and(HistoryRiskRate::isNullable('date'))->toBeFalse();
});

it('sets and gets date', function () {
    $model = new HistoryRiskRate;
    $dt = new \DateTime('2024-01-01');
    $result = $model->setDate($dt);

    expect($result)->toBe($model)
        ->and($model->getDate())->toBe($dt);
});

it('throws when setting null date', function () {
    (new HistoryRiskRate)->setDate(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets new_risk_rate', function () {
    $model = new HistoryRiskRate;
    $model->setNewRiskRate('HIGH');

    expect($model->getNewRiskRate())->toBe('HIGH');
});

it('throws when setting null new_risk_rate', function () {
    (new HistoryRiskRate)->setNewRiskRate(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets new_risk_rate_title', function () {
    $model = new HistoryRiskRate;
    $model->setNewRiskRateTitle('High Risk');

    expect($model->getNewRiskRateTitle())->toBe('High Risk');
});

it('throws when setting null new_risk_rate_title', function () {
    (new HistoryRiskRate)->setNewRiskRateTitle(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets new_risk_rate_reason', function () {
    $model = new HistoryRiskRate;
    $model->setNewRiskRateReason('Suspicious activity');

    expect($model->getNewRiskRateReason())->toBe('Suspicious activity');
});

it('throws when setting null new_risk_rate_reason', function () {
    (new HistoryRiskRate)->setNewRiskRateReason(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets created_at', function () {
    $model = new HistoryRiskRate;
    $dt = new \DateTime('2024-01-01T10:00:00');
    $model->setCreatedAt($dt);

    expect($model->getCreatedAt())->toBe($dt);
});

it('throws when setting null created_at', function () {
    (new HistoryRiskRate)->setCreatedAt(null);
})->throws(\InvalidArgumentException::class);

it('listInvalidProperties returns empty for valid model', function () {
    expect((new HistoryRiskRate)->listInvalidProperties())->toBeArray()->toBeEmpty();
});

it('valid returns true', function () {
    expect((new HistoryRiskRate)->valid())->toBeTrue();
});

it('supports ArrayAccess', function () {
    $model = new HistoryRiskRate;
    $model->offsetSet('new_risk_rate', 'LOW');

    expect($model->offsetExists('new_risk_rate'))->toBeTrue()
        ->and($model->offsetGet('new_risk_rate'))->toBe('LOW')
        ->and($model->offsetGet('missing'))->toBeNull();

    $model->offsetUnset('new_risk_rate');
    expect($model->offsetExists('new_risk_rate'))->toBeFalse();
});

it('jsonSerialize and __toString work', function () {
    $model = new HistoryRiskRate;
    $model->setNewRiskRate('BASIC');

    expect($model->jsonSerialize())->toBeObject();
    expect(json_decode((string) $model, true))->toBeArray();
});

it('toHeaderValue returns JSON string', function () {
    expect(json_decode((new HistoryRiskRate)->toHeaderValue()))->not->toBeNull();
});

it('static setters returns array', function () {
    expect(HistoryRiskRate::setters())->toBeArray();
});

it('isNullableSetToNull returns false', function () {
    expect((new HistoryRiskRate)->isNullableSetToNull('partner_id'))->toBeFalse();
});

it('offsetSet with null offset appends to container', function () {
    $model = new \Omisai\Identigo\Model\HistoryRiskRate;
    $model->offsetSet(null, 'extra');
    expect($model)->toBeObject();
});
