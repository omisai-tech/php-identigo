<?php

declare(strict_types=1);

use Omisai\Identigo\HeaderSelector;

it('returns empty headers for empty accept and no content type', function () {
    $selector = new HeaderSelector;
    $headers = $selector->selectHeaders([], '', false);

    expect($headers)->toHaveKey('Content-Type')
        ->and($headers['Content-Type'])->toBe('application/json')
        ->and($headers)->not->toHaveKey('Accept');
});

it('sets accept header for single accept type', function () {
    $selector = new HeaderSelector;
    $headers = $selector->selectHeaders(['application/json'], 'application/json', false);

    expect($headers['Accept'])->toBe('application/json')
        ->and($headers['Content-Type'])->toBe('application/json');
});

it('defaults content type to application/json when empty and not multipart', function () {
    $selector = new HeaderSelector;
    $headers = $selector->selectHeaders(['application/json'], '', false);

    expect($headers['Content-Type'])->toBe('application/json');
});

it('uses provided content type when set', function () {
    $selector = new HeaderSelector;
    $headers = $selector->selectHeaders(['application/json'], 'text/xml', false);

    expect($headers['Content-Type'])->toBe('text/xml');
});

it('does not set content type for multipart requests', function () {
    $selector = new HeaderSelector;
    $headers = $selector->selectHeaders(['application/json'], 'application/json', true);

    expect($headers)->not->toHaveKey('Content-Type');
});

it('returns accept header from array of multiple accepts with json', function () {
    $selector = new HeaderSelector;
    $headers = $selector->selectHeaders(['application/json', 'text/html'], 'application/json', false);

    expect($headers['Accept'])->toContain('application/json');
});

it('joins all accepts when none are json', function () {
    $selector = new HeaderSelector;
    $headers = $selector->selectHeaders(['text/html', 'text/plain'], 'application/json', false);

    expect($headers['Accept'])->toBe('text/html,text/plain');
});

it('filters empty accept entries', function () {
    $selector = new HeaderSelector;
    $headers = $selector->selectHeaders(['', 'application/json', ''], 'application/json', false);

    expect($headers['Accept'])->toBe('application/json');
});

it('returns null accept when all entries are empty', function () {
    $selector = new HeaderSelector;
    $headers = $selector->selectHeaders(['', ''], 'application/json', false);

    expect($headers)->not->toHaveKey('Accept');
});

it('identifies json mime types correctly', function () {
    $selector = new HeaderSelector;

    expect($selector->isJsonMime('application/json'))->toBeTrue()
        ->and($selector->isJsonMime('application/vnd.api+json'))->toBeTrue()
        ->and($selector->isJsonMime('application/json; charset=utf-8'))->toBeTrue()
        ->and($selector->isJsonMime('text/html'))->toBeFalse()
        ->and($selector->isJsonMime('application/xml'))->toBeFalse()
        ->and($selector->isJsonMime('text/json'))->toBeFalse();
});

it('builds weighted accept header with json and non-json types', function () {
    $selector = new HeaderSelector;
    $headers = $selector->selectHeaders(['application/json', 'text/html', 'image/png'], 'application/json', false);

    expect($headers['Accept'])->toContain('application/json')
        ->and($headers['Accept'])->toContain('text/html');
});

it('builds weighted accept header with application/json types', function () {
    $selector = new HeaderSelector;
    $headers = $selector->selectHeaders(['application/json', 'application/vnd.api+json', 'text/html'], 'application/json', false);

    expect($headers['Accept'])->toContain('application/json');
});

it('handles accept headers with existing weights', function () {
    $selector = new HeaderSelector;
    $headers = $selector->selectHeaders(['application/json; q=0.9', 'text/html; q=0.8', 'image/png; q=0.5'], 'application/json', false);

    expect($headers['Accept'])->toContain('application/json');
});

it('getNextWeight returns 1 when currentWeight is 1', function () {
    $selector = new HeaderSelector;

    expect($selector->getNextWeight(1, false))->toBe(1);
});

it('getNextWeight decrements by 10^floor(log10(weight-1)) for small sets', function () {
    $selector = new HeaderSelector;

    expect($selector->getNextWeight(1000, false))->toBe(900)
        ->and($selector->getNextWeight(900, false))->toBe(800)
        ->and($selector->getNextWeight(10, false))->toBe(9);
});

it('getNextWeight decrements by 1 for more than 28 headers', function () {
    $selector = new HeaderSelector;

    expect($selector->getNextWeight(1000, true))->toBe(999)
        ->and($selector->getNextWeight(500, true))->toBe(499);
});

it('handles more than 28 accept headers with adjusted weights', function () {
    $selector = new HeaderSelector;
    $acceptHeaders = array_merge(
        array_fill(0, 20, 'application/json'),
        array_fill(0, 10, 'text/html')
    );
    $headers = $selector->selectHeaders($acceptHeaders, 'application/json', false);

    expect($headers['Accept'])->toContain('application/json');
});
