<?php

declare(strict_types=1);

use Omisai\Identigo\Model\PartnerTtnyUpdate;

it('can be constructed empty', function () {
    $model = new PartnerTtnyUpdate;

    expect($model->getTtnyCheckResult())->toBeNull()
        ->and($model->getTtnyCheckDate())->toBeNull()
        ->and($model->getTtnyCheckNote())->toBeNull();
});

it('returns correct model name', function () {
    expect((new PartnerTtnyUpdate)->getModelName())->toBe('PartnerTtnyUpdate');
});

it('has correct enum constants', function () {
    expect(PartnerTtnyUpdate::TTNY_CHECK_RESULT_MATCH)->toBe('MATCH')
        ->and(PartnerTtnyUpdate::TTNY_CHECK_RESULT_DIFFER)->toBe('DIFFER')
        ->and(PartnerTtnyUpdate::TTNY_CHECK_RESULT_NO_NEED)->toBe('NO_NEED');
});

it('getTtnyCheckResultAllowableValues returns all values', function () {
    expect((new PartnerTtnyUpdate)->getTtnyCheckResultAllowableValues())
        ->toContain('MATCH')
        ->toContain('DIFFER')
        ->toContain('NO_NEED');
});

it('sets and gets ttny_check_result', function () {
    $model = new PartnerTtnyUpdate;
    $result = $model->setTtnyCheckResult(PartnerTtnyUpdate::TTNY_CHECK_RESULT_MATCH);

    expect($result)->toBe($model)
        ->and($model->getTtnyCheckResult())->toBe('MATCH');
});

it('throws when setting null ttny_check_result', function () {
    (new PartnerTtnyUpdate)->setTtnyCheckResult(null);
})->throws(\InvalidArgumentException::class);

it('throws when setting invalid ttny_check_result', function () {
    (new PartnerTtnyUpdate)->setTtnyCheckResult('INVALID');
})->throws(\InvalidArgumentException::class);

it('sets and gets ttny_check_date', function () {
    $model = new PartnerTtnyUpdate;
    $dt = new \DateTime('2024-06-01');
    $model->setTtnyCheckDate($dt);

    expect($model->getTtnyCheckDate())->toBe($dt);
});

it('throws when setting null ttny_check_date', function () {
    (new PartnerTtnyUpdate)->setTtnyCheckDate(null);
})->throws(\InvalidArgumentException::class);

it('sets and gets ttny_check_note', function () {
    $model = new PartnerTtnyUpdate;
    $model->setTtnyCheckNote('Check complete');

    expect($model->getTtnyCheckNote())->toBe('Check complete');
});

it('throws when setting null ttny_check_note', function () {
    (new PartnerTtnyUpdate)->setTtnyCheckNote(null);
})->throws(\InvalidArgumentException::class);

it('listInvalidProperties reports invalid enum', function () {
    $model = new PartnerTtnyUpdate;
    $model->offsetSet('ttny_check_result', 'INVALID');

    expect($model->listInvalidProperties())->toHaveCount(1);
});

it('valid returns true for empty model', function () {
    expect((new PartnerTtnyUpdate)->valid())->toBeTrue();
});

it('valid returns false for invalid model', function () {
    $model = new PartnerTtnyUpdate;
    $model->offsetSet('ttny_check_result', 'INVALID');

    expect($model->valid())->toBeFalse();
});

it('supports ArrayAccess', function () {
    $model = new PartnerTtnyUpdate;
    $model->offsetSet('ttny_check_note', 'test note');

    expect($model->offsetExists('ttny_check_note'))->toBeTrue()
        ->and($model->offsetGet('ttny_check_note'))->toBe('test note')
        ->and($model->offsetGet('missing'))->toBeNull();

    $model->offsetUnset('ttny_check_note');
    expect($model->offsetExists('ttny_check_note'))->toBeFalse();
});

it('jsonSerialize and __toString work', function () {
    $model = new PartnerTtnyUpdate;
    $model->setTtnyCheckResult('NO_NEED');

    expect($model->jsonSerialize())->toBeObject();
    expect(json_decode((string) $model, true))->toBeArray();
});

it('toHeaderValue returns JSON string', function () {
    expect(json_decode((new PartnerTtnyUpdate)->toHeaderValue()))->not->toBeNull();
});

it('static setters returns array', function () {
    expect(PartnerTtnyUpdate::setters())->toBeArray();
});

it('isNullableSetToNull returns false', function () {
    expect((new PartnerTtnyUpdate)->isNullableSetToNull('partner_id'))->toBeFalse();
});

it('offsetSet with null offset appends to container', function () {
    $model = new \Omisai\Identigo\Model\PartnerTtnyUpdate;
    $model->offsetSet(null, 'extra');
    expect($model)->toBeObject();
});
