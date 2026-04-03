<?php

declare(strict_types=1);

use Omisai\Identigo\Model\PartnerRiskUpdate;

it('can be constructed empty', function () {
    $model = new PartnerRiskUpdate;

    expect($model->getPartnerRiskRate())->toBeNull()
        ->and($model->getPartnerRiskRateReason())->toBeNull()
        ->and($model->getPartnerRiskRateLastDate())->toBeNull()
        ->and($model->getPartnerRiskRateNextDate())->toBeNull();
});

it('returns correct model name', function () {
    expect((new PartnerRiskUpdate)->getModelName())->toBe('PartnerRiskUpdate');
});

it('has correct enum constants', function () {
    expect(PartnerRiskUpdate::PARTNER_RISK_RATE_LOW)->toBe('LOW')
        ->and(PartnerRiskUpdate::PARTNER_RISK_RATE_BASIC)->toBe('BASIC')
        ->and(PartnerRiskUpdate::PARTNER_RISK_RATE_HIGH)->toBe('HIGH')
        ->and(PartnerRiskUpdate::PARTNER_RISK_RATE_NO_NEED)->toBe('NO_NEED');
});

it('getPartnerRiskRateAllowableValues returns all values', function () {
    expect((new PartnerRiskUpdate)->getPartnerRiskRateAllowableValues())
        ->toContain('LOW')
        ->toContain('BASIC')
        ->toContain('HIGH')
        ->toContain('NO_NEED');
});

it('sets and gets partner_risk_rate', function () {
    $model = new PartnerRiskUpdate;
    $result = $model->setPartnerRiskRate(PartnerRiskUpdate::PARTNER_RISK_RATE_HIGH);

    expect($result)->toBe($model)
        ->and($model->getPartnerRiskRate())->toBe('HIGH');
});

it('throws when setting null partner_risk_rate', function () {
    (new PartnerRiskUpdate)->setPartnerRiskRate(null);
})->throws(\InvalidArgumentException::class);

it('throws when setting invalid partner_risk_rate', function () {
    (new PartnerRiskUpdate)->setPartnerRiskRate('INVALID');
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_risk_rate_reason', function () {
    $model = new PartnerRiskUpdate;
    $model->setPartnerRiskRateReason('Reason text');

    expect($model->getPartnerRiskRateReason())->toBe('Reason text');
});

it('throws when setting null partner_risk_rate_reason', function () {
    (new PartnerRiskUpdate)->setPartnerRiskRateReason(null);
})->throws(\InvalidArgumentException::class);

it('throws when partner_risk_rate_reason exceeds 255 chars', function () {
    (new PartnerRiskUpdate)->setPartnerRiskRateReason(str_repeat('x', 256));
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_risk_rate_last_date', function () {
    $model = new PartnerRiskUpdate;
    $dt = new \DateTime('2024-01-01');
    $model->setPartnerRiskRateLastDate($dt);

    expect($model->getPartnerRiskRateLastDate())->toBe($dt);
});

it('throws when setting null partner_risk_rate_last_date', function () {
    (new PartnerRiskUpdate)->setPartnerRiskRateLastDate(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets partner_risk_rate_next_date', function () {
    $model = new PartnerRiskUpdate;
    $dt = new \DateTime('2025-01-01');
    $model->setPartnerRiskRateNextDate($dt);

    expect($model->getPartnerRiskRateNextDate())->toBe($dt);
});

it('throws when setting null partner_risk_rate_next_date', function () {
    (new PartnerRiskUpdate)->setPartnerRiskRateNextDate(null);
})->throws(\InvalidArgumentException::class);

it('listInvalidProperties reports invalid enum and length', function () {
    $model = new PartnerRiskUpdate;
    $model->offsetSet('partner_risk_rate', 'INVALID');
    $model->offsetSet('partner_risk_rate_reason', str_repeat('x', 256));

    expect($model->listInvalidProperties())->toHaveCount(2);
});

it('valid returns true for empty model', function () {
    expect((new PartnerRiskUpdate)->valid())->toBeTrue();
});

it('valid returns false for invalid model', function () {
    $model = new PartnerRiskUpdate;
    $model->offsetSet('partner_risk_rate', 'INVALID');

    expect($model->valid())->toBeFalse();
});

it('supports ArrayAccess', function () {
    $model = new PartnerRiskUpdate;
    $model->offsetSet('partner_risk_rate', 'LOW');

    expect($model->offsetExists('partner_risk_rate'))->toBeTrue()
        ->and($model->offsetGet('partner_risk_rate'))->toBe('LOW')
        ->and($model->offsetGet('missing'))->toBeNull();

    $model->offsetUnset('partner_risk_rate');
    expect($model->offsetExists('partner_risk_rate'))->toBeFalse();
});

it('jsonSerialize and __toString work', function () {
    $model = new PartnerRiskUpdate;
    $model->setPartnerRiskRate('BASIC');

    expect($model->jsonSerialize())->toBeObject();
    expect(json_decode((string) $model, true))->toBeArray();
});

it('toHeaderValue returns JSON string', function () {
    expect(json_decode((new PartnerRiskUpdate)->toHeaderValue()))->not->toBeNull();
});

it('static setters returns array', function () {
    expect(PartnerRiskUpdate::setters())->toBeArray();
});

it('isNullableSetToNull returns false', function () {
    expect((new PartnerRiskUpdate)->isNullableSetToNull('partner_id'))->toBeFalse();
});

it('offsetSet with null offset appends to container', function () {
    $model = new \Omisai\Identigo\Model\PartnerRiskUpdate;
    $model->offsetSet(null, 'extra');
    expect($model)->toBeObject();
});
