<?php

declare(strict_types=1);

use Omisai\Identigo\ApiException;

it('constructs with all arguments', function () {
    $exception = new ApiException('Error occurred', 422, [['Content-Type', 'application/json']], '{"error":"bad"}');

    expect($exception->getMessage())->toBe('Error occurred')
        ->and($exception->getCode())->toBe(422)
        ->and($exception->getResponseHeaders())->toBe([['Content-Type', 'application/json']])
        ->and($exception->getResponseBody())->toBe('{"error":"bad"}');
});

it('constructs with default arguments', function () {
    $exception = new ApiException;

    expect($exception->getMessage())->toBe('')
        ->and($exception->getCode())->toBe(0)
        ->and($exception->getResponseHeaders())->toBe([])
        ->and($exception->getResponseBody())->toBeNull();
});

it('constructs with null body and null headers', function () {
    $exception = new ApiException('msg', 500, null, null);

    expect($exception->getResponseHeaders())->toBeNull()
        ->and($exception->getResponseBody())->toBeNull();
});

it('sets and gets response object', function () {
    $exception = new ApiException('Test', 200);
    $obj = new stdClass;
    $obj->token = 'abc';

    $exception->setResponseObject($obj);

    expect($exception->getResponseObject())->toBe($obj)
        ->and($exception->getResponseObject()->token)->toBe('abc');
});

it('is instance of Exception', function () {
    $exception = new ApiException;

    expect($exception)->toBeInstanceOf(Exception::class);
});
