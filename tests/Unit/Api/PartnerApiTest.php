<?php

declare(strict_types=1);

use GuzzleHttp\Client;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Request as GuzzleRequest;
use GuzzleHttp\Psr7\Response;
use Omisai\Identigo\Api\PartnerApi;
use Omisai\Identigo\ApiException;
use Omisai\Identigo\Model\PartnerInsert;
use Omisai\Identigo\Model\PartnerUpdate;

function makePartnerClient(array $queue = []): Client
{
    $mock = new MockHandler($queue);
    $handlerStack = HandlerStack::create($mock);

    return new Client(['handler' => $handlerStack]);
}

function makePartnerClientNoErrors(array $queue = []): Client
{
    $mock = new MockHandler($queue);
    $handlerStack = HandlerStack::create($mock);
    $handlerStack->remove('http_errors');

    return new Client(['handler' => $handlerStack]);
}

function makePartnerBody(): string
{
    return json_encode(['partner_id' => 'abc-123', 'partner_type' => 'TAX']);
}

function makePartnerInsert(): PartnerInsert
{
    $p = new PartnerInsert;
    $p->setPartnerName('Test Partner Kft.');
    $p->setPartnerTaxId('12345678-1-01');
    $p->setPartnerType('TAX');
    $p->setLoadExternalData(false);

    return $p;
}

function makePartnerUpdate(): PartnerUpdate
{
    $p = new PartnerUpdate;
    $p->setPartnerName('Updated Partner Kft.');

    return $p;
}

// --- Constructor / config ---

it('PartnerApi can be constructed with no arguments', function () {
    $api = new PartnerApi;
    expect($api)->toBeInstanceOf(PartnerApi::class);
});

it('PartnerApi sets and gets host index', function () {
    $api = new PartnerApi;
    $api->setHostIndex(2);
    expect($api->getHostIndex())->toBe(2);
});

it('PartnerApi getConfig returns configuration', function () {
    $api = new PartnerApi;
    expect($api->getConfig())->not->toBeNull();
});

// --- getPartnerChecksum ---

it('getPartnerChecksumRequest returns a valid PSR-7 request', function () {
    $api = new PartnerApi;
    $request = $api->getPartnerChecksumRequest();

    expect($request->getMethod())->toBe('GET');
});

it('getPartnerChecksum returns 200 response', function () {
    $body = json_encode(['partner_id' => 'abc-123', 'checksum' => 'aabbccdd']);
    $client = makePartnerClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    $result = (new PartnerApi($client))->getPartnerChecksum();

    expect($result)->not->toBeNull();
});

it('getPartnerChecksumWithHttpInfo returns array with 200 status', function () {
    $body = json_encode(['partner_id' => 'abc-123', 'checksum' => 'aabbccdd']);
    $client = makePartnerClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    [$data, $statusCode] = (new PartnerApi($client))->getPartnerChecksumWithHttpInfo();

    expect($statusCode)->toBe(200);
});

it('getPartnerChecksumWithHttpInfo handles 422 response', function () {
    $body = json_encode([['key' => 'filter', 'description' => 'Invalid']]);
    $client = makePartnerClientNoErrors([new Response(422, ['Content-Type' => 'application/json'], $body)]);

    [$data, $statusCode] = (new PartnerApi($client))->getPartnerChecksumWithHttpInfo();

    expect($statusCode)->toBe(422);
});

it('getPartnerChecksumWithHttpInfo throws ApiException on 500', function () {
    $client = makePartnerClient([new Response(500, [], 'Error')]);

    (new PartnerApi($client))->getPartnerChecksumWithHttpInfo();
})->throws(ApiException::class);

it('getPartnerChecksumWithHttpInfo throws on RequestException', function () {
    $client = makePartnerClient([
        new RequestException('Timeout', new GuzzleRequest('GET', '/partners/changes')),
    ]);

    (new PartnerApi($client))->getPartnerChecksumWithHttpInfo();
})->throws(ApiException::class);

it('getPartnerChecksumWithHttpInfo throws on ConnectException', function () {
    $client = makePartnerClient([
        new ConnectException('Refused', new GuzzleRequest('GET', '/partners/changes')),
    ]);

    (new PartnerApi($client))->getPartnerChecksumWithHttpInfo();
})->throws(ApiException::class);

it('getPartnerChecksumWithHttpInfo throws on JSON decode error', function () {
    $client = makePartnerClient([new Response(200, [], '{bad json}')]);

    (new PartnerApi($client))->getPartnerChecksumWithHttpInfo();
})->throws(ApiException::class);

it('getPartnerChecksumAsync returns a promise', function () {
    $body = json_encode(['partner_id' => 'abc-123', 'checksum' => 'aabbccdd']);
    $client = makePartnerClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    expect((new PartnerApi($client))->getPartnerChecksumAsync())
        ->toBeInstanceOf(\GuzzleHttp\Promise\PromiseInterface::class);
});

it('getPartnerChecksumAsyncWithHttpInfo returns a promise', function () {
    $body = json_encode(['partner_id' => 'abc-123', 'checksum' => 'aabbccdd']);
    $client = makePartnerClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    expect((new PartnerApi($client))->getPartnerChecksumAsyncWithHttpInfo())
        ->toBeInstanceOf(\GuzzleHttp\Promise\PromiseInterface::class);
});

// --- getPartners ---

it('getPartnersRequest returns a valid PSR-7 request', function () {
    $api = new PartnerApi;
    $request = $api->getPartnersRequest();

    expect($request->getMethod())->toBe('GET');
});

it('getPartners returns 200 response', function () {
    $body = makePartnerBody();
    $client = makePartnerClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    $result = (new PartnerApi($client))->getPartners();

    expect($result)->not->toBeNull();
});

it('getPartnersWithHttpInfo returns array with 200 status', function () {
    $body = makePartnerBody();
    $client = makePartnerClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    [$data, $statusCode] = (new PartnerApi($client))->getPartnersWithHttpInfo();

    expect($statusCode)->toBe(200);
});

it('getPartnersWithHttpInfo throws ApiException on 500', function () {
    $client = makePartnerClient([new Response(500, [], 'Error')]);

    (new PartnerApi($client))->getPartnersWithHttpInfo();
})->throws(ApiException::class);

it('getPartnersWithHttpInfo throws on RequestException', function () {
    $client = makePartnerClient([
        new RequestException('Timeout', new GuzzleRequest('GET', '/partners')),
    ]);

    (new PartnerApi($client))->getPartnersWithHttpInfo();
})->throws(ApiException::class);

it('getPartnersWithHttpInfo throws on ConnectException', function () {
    $client = makePartnerClient([
        new ConnectException('Refused', new GuzzleRequest('GET', '/partners')),
    ]);

    (new PartnerApi($client))->getPartnersWithHttpInfo();
})->throws(ApiException::class);

it('getPartnersAsync returns a promise', function () {
    $body = makePartnerBody();
    $client = makePartnerClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    expect((new PartnerApi($client))->getPartnersAsync())
        ->toBeInstanceOf(\GuzzleHttp\Promise\PromiseInterface::class);
});

it('getPartnersAsyncWithHttpInfo returns a promise', function () {
    $body = makePartnerBody();
    $client = makePartnerClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    expect((new PartnerApi($client))->getPartnersAsyncWithHttpInfo())
        ->toBeInstanceOf(\GuzzleHttp\Promise\PromiseInterface::class);
});

// --- getPartnersById ---

it('getPartnersByIdRequest throws when partner_id is null', function () {
    (new PartnerApi)->getPartnersByIdRequest(null);
})->throws(\InvalidArgumentException::class);

it('getPartnersByIdRequest returns a valid PSR-7 request', function () {
    $request = (new PartnerApi)->getPartnersByIdRequest('abc-123');

    expect($request->getMethod())->toBe('GET');
});

it('getPartnersById returns 200 response', function () {
    $body = makePartnerBody();
    $client = makePartnerClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    $result = (new PartnerApi($client))->getPartnersById('abc-123');

    expect($result)->not->toBeNull();
});

it('getPartnersByIdWithHttpInfo returns array with 200 status', function () {
    $body = makePartnerBody();
    $client = makePartnerClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    [$data, $statusCode] = (new PartnerApi($client))->getPartnersByIdWithHttpInfo('abc-123');

    expect($statusCode)->toBe(200);
});

it('getPartnersByIdWithHttpInfo throws ApiException on 500', function () {
    $client = makePartnerClient([new Response(500, [], 'Error')]);

    (new PartnerApi($client))->getPartnersByIdWithHttpInfo('abc-123');
})->throws(ApiException::class);

it('getPartnersByIdWithHttpInfo throws on RequestException', function () {
    $client = makePartnerClient([
        new RequestException('Timeout', new GuzzleRequest('GET', '/partners/abc-123')),
    ]);

    (new PartnerApi($client))->getPartnersByIdWithHttpInfo('abc-123');
})->throws(ApiException::class);

it('getPartnersByIdWithHttpInfo throws on ConnectException', function () {
    $client = makePartnerClient([
        new ConnectException('Refused', new GuzzleRequest('GET', '/partners/abc-123')),
    ]);

    (new PartnerApi($client))->getPartnersByIdWithHttpInfo('abc-123');
})->throws(ApiException::class);

it('getPartnersByIdAsync returns a promise', function () {
    $body = makePartnerBody();
    $client = makePartnerClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    expect((new PartnerApi($client))->getPartnersByIdAsync('abc-123'))
        ->toBeInstanceOf(\GuzzleHttp\Promise\PromiseInterface::class);
});

it('getPartnersByIdAsyncWithHttpInfo returns a promise', function () {
    $body = makePartnerBody();
    $client = makePartnerClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    expect((new PartnerApi($client))->getPartnersByIdAsyncWithHttpInfo('abc-123'))
        ->toBeInstanceOf(\GuzzleHttp\Promise\PromiseInterface::class);
});

// --- insertPartner ---

it('insertPartnerRequest throws when partner_insert is null', function () {
    (new PartnerApi)->insertPartnerRequest(null);
})->throws(\InvalidArgumentException::class);

it('insertPartnerRequest returns a valid PSR-7 request', function () {
    $request = (new PartnerApi)->insertPartnerRequest(makePartnerInsert());

    expect($request->getMethod())->toBe('POST');
});

it('insertPartner returns 200 response', function () {
    $body = makePartnerBody();
    $client = makePartnerClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    $result = (new PartnerApi($client))->insertPartner(makePartnerInsert());

    expect($result)->not->toBeNull();
});

it('insertPartnerWithHttpInfo returns array with 200 status', function () {
    $body = makePartnerBody();
    $client = makePartnerClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    [$data, $statusCode] = (new PartnerApi($client))->insertPartnerWithHttpInfo(makePartnerInsert());

    expect($statusCode)->toBe(200);
});

it('insertPartnerWithHttpInfo handles 422 response', function () {
    $body = json_encode([['key' => 'partner_name', 'description' => 'Required']]);
    $client = makePartnerClientNoErrors([new Response(422, ['Content-Type' => 'application/json'], $body)]);

    [$data, $statusCode] = (new PartnerApi($client))->insertPartnerWithHttpInfo(makePartnerInsert());

    expect($statusCode)->toBe(422);
});

it('insertPartnerWithHttpInfo throws ApiException on 500', function () {
    $client = makePartnerClient([new Response(500, [], 'Error')]);

    (new PartnerApi($client))->insertPartnerWithHttpInfo(makePartnerInsert());
})->throws(ApiException::class);

it('insertPartnerWithHttpInfo throws on RequestException', function () {
    $client = makePartnerClient([
        new RequestException('Timeout', new GuzzleRequest('POST', '/partners')),
    ]);

    (new PartnerApi($client))->insertPartnerWithHttpInfo(makePartnerInsert());
})->throws(ApiException::class);

it('insertPartnerWithHttpInfo throws on ConnectException', function () {
    $client = makePartnerClient([
        new ConnectException('Refused', new GuzzleRequest('POST', '/partners')),
    ]);

    (new PartnerApi($client))->insertPartnerWithHttpInfo(makePartnerInsert());
})->throws(ApiException::class);

it('insertPartnerAsync returns a promise', function () {
    $body = makePartnerBody();
    $client = makePartnerClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    expect((new PartnerApi($client))->insertPartnerAsync(makePartnerInsert()))
        ->toBeInstanceOf(\GuzzleHttp\Promise\PromiseInterface::class);
});

it('insertPartnerAsyncWithHttpInfo returns a promise', function () {
    $body = makePartnerBody();
    $client = makePartnerClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    expect((new PartnerApi($client))->insertPartnerAsyncWithHttpInfo(makePartnerInsert()))
        ->toBeInstanceOf(\GuzzleHttp\Promise\PromiseInterface::class);
});

// --- modifyPartner ---

it('modifyPartnerRequest throws when partner_id is null', function () {
    (new PartnerApi)->modifyPartnerRequest(null, makePartnerUpdate());
})->throws(\InvalidArgumentException::class);

it('modifyPartnerRequest throws when partner_update is null', function () {
    (new PartnerApi)->modifyPartnerRequest('abc-123', null);
})->throws(\InvalidArgumentException::class);

it('modifyPartnerRequest returns a valid PSR-7 request', function () {
    $request = (new PartnerApi)->modifyPartnerRequest('abc-123', makePartnerUpdate());

    expect($request->getMethod())->toBe('PUT');
});

it('modifyPartner returns 200 response', function () {
    $body = makePartnerBody();
    $client = makePartnerClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    $result = (new PartnerApi($client))->modifyPartner('abc-123', makePartnerUpdate());

    expect($result)->not->toBeNull();
});

it('modifyPartnerWithHttpInfo returns array with 200 status', function () {
    $body = makePartnerBody();
    $client = makePartnerClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    [$data, $statusCode] = (new PartnerApi($client))->modifyPartnerWithHttpInfo('abc-123', makePartnerUpdate());

    expect($statusCode)->toBe(200);
});

it('modifyPartnerWithHttpInfo handles 422 response', function () {
    $body = json_encode([['key' => 'partner_name', 'description' => 'Too long']]);
    $client = makePartnerClientNoErrors([new Response(422, ['Content-Type' => 'application/json'], $body)]);

    [$data, $statusCode] = (new PartnerApi($client))->modifyPartnerWithHttpInfo('abc-123', makePartnerUpdate());

    expect($statusCode)->toBe(422);
});

it('modifyPartnerWithHttpInfo throws ApiException on 500', function () {
    $client = makePartnerClient([new Response(500, [], 'Error')]);

    (new PartnerApi($client))->modifyPartnerWithHttpInfo('abc-123', makePartnerUpdate());
})->throws(ApiException::class);

it('modifyPartnerWithHttpInfo throws on RequestException', function () {
    $client = makePartnerClient([
        new RequestException('Timeout', new GuzzleRequest('PUT', '/partners/abc-123')),
    ]);

    (new PartnerApi($client))->modifyPartnerWithHttpInfo('abc-123', makePartnerUpdate());
})->throws(ApiException::class);

it('modifyPartnerWithHttpInfo throws on ConnectException', function () {
    $client = makePartnerClient([
        new ConnectException('Refused', new GuzzleRequest('PUT', '/partners/abc-123')),
    ]);

    (new PartnerApi($client))->modifyPartnerWithHttpInfo('abc-123', makePartnerUpdate());
})->throws(ApiException::class);

it('modifyPartnerAsync returns a promise', function () {
    $body = makePartnerBody();
    $client = makePartnerClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    expect((new PartnerApi($client))->modifyPartnerAsync('abc-123', makePartnerUpdate()))
        ->toBeInstanceOf(\GuzzleHttp\Promise\PromiseInterface::class);
});

it('modifyPartnerAsyncWithHttpInfo returns a promise', function () {
    $body = makePartnerBody();
    $client = makePartnerClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    expect((new PartnerApi($client))->modifyPartnerAsyncWithHttpInfo('abc-123', makePartnerUpdate()))
        ->toBeInstanceOf(\GuzzleHttp\Promise\PromiseInterface::class);
});

// --- removePartnerById ---

it('removePartnerByIdRequest throws when partner_id is null', function () {
    (new PartnerApi)->removePartnerByIdRequest(null);
})->throws(\InvalidArgumentException::class);

it('removePartnerByIdRequest returns a valid PSR-7 request', function () {
    $request = (new PartnerApi)->removePartnerByIdRequest('abc-123');

    expect($request->getMethod())->toBe('DELETE');
});

it('removePartnerById returns 200 response', function () {
    $body = json_encode(['success' => true]);
    $client = makePartnerClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    $result = (new PartnerApi($client))->removePartnerById('abc-123');

    expect($result)->not->toBeNull();
});

it('removePartnerByIdWithHttpInfo returns array with 200 status', function () {
    $body = json_encode(['success' => true]);
    $client = makePartnerClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    [$data, $statusCode] = (new PartnerApi($client))->removePartnerByIdWithHttpInfo('abc-123');

    expect($statusCode)->toBe(200);
});

it('removePartnerByIdWithHttpInfo throws ApiException on 500', function () {
    $client = makePartnerClient([new Response(500, [], 'Error')]);

    (new PartnerApi($client))->removePartnerByIdWithHttpInfo('abc-123');
})->throws(ApiException::class);

it('removePartnerByIdWithHttpInfo throws on RequestException', function () {
    $client = makePartnerClient([
        new RequestException('Timeout', new GuzzleRequest('DELETE', '/partners/abc-123')),
    ]);

    (new PartnerApi($client))->removePartnerByIdWithHttpInfo('abc-123');
})->throws(ApiException::class);

it('removePartnerByIdWithHttpInfo throws on ConnectException', function () {
    $client = makePartnerClient([
        new ConnectException('Refused', new GuzzleRequest('DELETE', '/partners/abc-123')),
    ]);

    (new PartnerApi($client))->removePartnerByIdWithHttpInfo('abc-123');
})->throws(ApiException::class);

it('removePartnerByIdAsync returns a promise', function () {
    $body = json_encode(['success' => true]);
    $client = makePartnerClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    expect((new PartnerApi($client))->removePartnerByIdAsync('abc-123'))
        ->toBeInstanceOf(\GuzzleHttp\Promise\PromiseInterface::class);
});

it('removePartnerByIdAsyncWithHttpInfo returns a promise', function () {
    $body = json_encode(['success' => true]);
    $client = makePartnerClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    expect((new PartnerApi($client))->removePartnerByIdAsyncWithHttpInfo('abc-123'))
        ->toBeInstanceOf(\GuzzleHttp\Promise\PromiseInterface::class);
});

// --- Coverage for non-2xx throw path (without http_errors middleware) ---

it('getPartnerChecksumWithHttpInfo throws for 500 without http_errors', function () {
    $client = makePartnerClientNoErrors([new Response(500, [], 'Error')]);
    (new PartnerApi($client))->getPartnerChecksumWithHttpInfo();
})->throws(ApiException::class);

it('getPartnersWithHttpInfo throws for 500 without http_errors', function () {
    $client = makePartnerClientNoErrors([new Response(500, [], 'Error')]);
    (new PartnerApi($client))->getPartnersWithHttpInfo();
})->throws(ApiException::class);

it('getPartnersByIdWithHttpInfo throws for 500 without http_errors', function () {
    $client = makePartnerClientNoErrors([new Response(500, [], 'Error')]);
    (new PartnerApi($client))->getPartnersByIdWithHttpInfo('abc-123');
})->throws(ApiException::class);

it('insertPartnerWithHttpInfo throws for 500 without http_errors', function () {
    $client = makePartnerClientNoErrors([new Response(500, [], 'Error')]);
    (new PartnerApi($client))->insertPartnerWithHttpInfo(makePartnerInsert());
})->throws(ApiException::class);

it('modifyPartnerWithHttpInfo throws for 500 without http_errors', function () {
    $client = makePartnerClientNoErrors([new Response(500, [], 'Error')]);
    (new PartnerApi($client))->modifyPartnerWithHttpInfo('abc-123', makePartnerUpdate());
})->throws(ApiException::class);

it('removePartnerByIdWithHttpInfo throws for 500 without http_errors', function () {
    $client = makePartnerClientNoErrors([new Response(500, [], 'Error')]);
    (new PartnerApi($client))->removePartnerByIdWithHttpInfo('abc-123');
})->throws(ApiException::class);

// --- 2xx non-200/422 fallthrough ---

it('getPartnerChecksumWithHttpInfo handles 201 fallthrough', function () {
    $body = json_encode(['partner_id' => 'abc-123', 'checksum' => 'aabbccdd']);
    $client = makePartnerClientNoErrors([new Response(201, ['Content-Type' => 'application/json'], $body)]);
    [$data, $statusCode] = (new PartnerApi($client))->getPartnerChecksumWithHttpInfo();
    expect($statusCode)->toBe(201);
});

it('getPartnersWithHttpInfo handles 201 fallthrough', function () {
    $body = makePartnerBody();
    $client = makePartnerClientNoErrors([new Response(201, ['Content-Type' => 'application/json'], $body)]);
    [$data, $statusCode] = (new PartnerApi($client))->getPartnersWithHttpInfo();
    expect($statusCode)->toBe(201);
});

it('getPartnersByIdWithHttpInfo handles 201 fallthrough', function () {
    $body = makePartnerBody();
    $client = makePartnerClientNoErrors([new Response(201, ['Content-Type' => 'application/json'], $body)]);
    [$data, $statusCode] = (new PartnerApi($client))->getPartnersByIdWithHttpInfo('abc-123');
    expect($statusCode)->toBe(201);
});

it('insertPartnerWithHttpInfo handles 201 fallthrough', function () {
    $body = makePartnerBody();
    $client = makePartnerClientNoErrors([new Response(201, ['Content-Type' => 'application/json'], $body)]);
    [$data, $statusCode] = (new PartnerApi($client))->insertPartnerWithHttpInfo(makePartnerInsert());
    expect($statusCode)->toBe(201);
});

it('modifyPartnerWithHttpInfo handles 201 fallthrough', function () {
    $body = makePartnerBody();
    $client = makePartnerClientNoErrors([new Response(201, ['Content-Type' => 'application/json'], $body)]);
    [$data, $statusCode] = (new PartnerApi($client))->modifyPartnerWithHttpInfo('abc-123', makePartnerUpdate());
    expect($statusCode)->toBe(201);
});

it('removePartnerByIdWithHttpInfo handles 201 fallthrough', function () {
    $body = json_encode(['success' => true]);
    $client = makePartnerClientNoErrors([new Response(201, ['Content-Type' => 'application/json'], $body)]);
    [$data, $statusCode] = (new PartnerApi($client))->removePartnerByIdWithHttpInfo('abc-123');
    expect($statusCode)->toBe(201);
});

// --- Async rejection handlers ---

it('getPartnerChecksumAsyncWithHttpInfo rejection throws ApiException', function () {
    $client = makePartnerClient([new Response(500, [], 'Error')]);
    $promise = (new PartnerApi($client))->getPartnerChecksumAsyncWithHttpInfo();
    expect(fn() => $promise->wait())->toThrow(ApiException::class);
});

it('getPartnersAsyncWithHttpInfo rejection throws ApiException', function () {
    $client = makePartnerClient([new Response(500, [], 'Error')]);
    $promise = (new PartnerApi($client))->getPartnersAsyncWithHttpInfo();
    expect(fn() => $promise->wait())->toThrow(ApiException::class);
});

it('getPartnersByIdAsyncWithHttpInfo rejection throws ApiException', function () {
    $client = makePartnerClient([new Response(500, [], 'Error')]);
    $promise = (new PartnerApi($client))->getPartnersByIdAsyncWithHttpInfo('abc-123');
    expect(fn() => $promise->wait())->toThrow(ApiException::class);
});

it('insertPartnerAsyncWithHttpInfo rejection throws ApiException', function () {
    $client = makePartnerClient([new Response(500, [], 'Error')]);
    $promise = (new PartnerApi($client))->insertPartnerAsyncWithHttpInfo(makePartnerInsert());
    expect(fn() => $promise->wait())->toThrow(ApiException::class);
});

it('modifyPartnerAsyncWithHttpInfo rejection throws ApiException', function () {
    $client = makePartnerClient([new Response(500, [], 'Error')]);
    $promise = (new PartnerApi($client))->modifyPartnerAsyncWithHttpInfo('abc-123', makePartnerUpdate());
    expect(fn() => $promise->wait())->toThrow(ApiException::class);
});

it('removePartnerByIdAsyncWithHttpInfo rejection throws ApiException', function () {
    $client = makePartnerClient([new Response(500, [], 'Error')]);
    $promise = (new PartnerApi($client))->removePartnerByIdAsyncWithHttpInfo('abc-123');
    expect(fn() => $promise->wait())->toThrow(ApiException::class);
});
