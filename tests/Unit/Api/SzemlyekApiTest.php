<?php

declare(strict_types=1);

use GuzzleHttp\Client;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Request as GuzzleRequest;
use GuzzleHttp\Psr7\Response;
use Omisai\Identigo\Api\SzemlyekApi;
use Omisai\Identigo\ApiException;
use Omisai\Identigo\Model\PersonInsert;
use Omisai\Identigo\Model\PersonUpdate;

function makeSzemlyekClient(array $queue = []): Client
{
    $mock = new MockHandler($queue);
    $handlerStack = HandlerStack::create($mock);

    return new Client(['handler' => $handlerStack]);
}

function makeSzemlyekClientNoErrors(array $queue = []): Client
{
    $mock = new MockHandler($queue);
    $handlerStack = HandlerStack::create($mock);
    $handlerStack->remove('http_errors');

    return new Client(['handler' => $handlerStack]);
}

function makePersonBody(): string
{
    return json_encode(['person_id' => 'person-abc', 'person_type' => 'OWNER', 'person_name' => 'Test Person']);
}

function makePersonInsert(): PersonInsert
{
    $p = new PersonInsert;
    $p->setPersonType('OWNER');
    $p->setPersonName('Test Person');

    return $p;
}

function makePersonUpdate(): PersonUpdate
{
    $p = new PersonUpdate;
    $p->setPersonName('Updated Person');

    return $p;
}

// --- Constructor / config ---

it('SzemlyekApi can be constructed with no arguments', function () {
    $api = new SzemlyekApi;
    expect($api)->toBeInstanceOf(SzemlyekApi::class);
});

it('SzemlyekApi sets and gets host index', function () {
    $api = new SzemlyekApi;
    $api->setHostIndex(1);
    expect($api->getHostIndex())->toBe(1);
});

it('SzemlyekApi getConfig returns configuration', function () {
    $api = new SzemlyekApi;
    expect($api->getConfig())->not->toBeNull();
});

// --- addPerson ---

it('addPersonRequest throws when partner_id is null', function () {
    (new SzemlyekApi)->addPersonRequest(null, makePersonInsert());
})->throws(\InvalidArgumentException::class);

it('addPersonRequest throws when person_insert is null', function () {
    (new SzemlyekApi)->addPersonRequest('abc-123', null);
})->throws(\InvalidArgumentException::class);

it('addPersonRequest returns a valid PSR-7 request', function () {
    $request = (new SzemlyekApi)->addPersonRequest('abc-123', makePersonInsert());

    expect($request->getMethod())->toBe('POST');
});

it('addPerson returns 200 response', function () {
    $body = makePersonBody();
    $client = makeSzemlyekClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    $result = (new SzemlyekApi($client))->addPerson('abc-123', makePersonInsert());

    expect($result)->not->toBeNull();
});

it('addPersonWithHttpInfo returns array with 200 status', function () {
    $body = makePersonBody();
    $client = makeSzemlyekClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    [$data, $statusCode] = (new SzemlyekApi($client))->addPersonWithHttpInfo('abc-123', makePersonInsert());

    expect($statusCode)->toBe(200);
});

it('addPersonWithHttpInfo handles 422 response', function () {
    $body = json_encode([['key' => 'person_type', 'description' => 'Invalid type']]);
    $client = makeSzemlyekClientNoErrors([new Response(422, ['Content-Type' => 'application/json'], $body)]);

    [$data, $statusCode] = (new SzemlyekApi($client))->addPersonWithHttpInfo('abc-123', makePersonInsert());

    expect($statusCode)->toBe(422);
});

it('addPersonWithHttpInfo throws ApiException on 500', function () {
    $client = makeSzemlyekClient([new Response(500, [], 'Error')]);

    (new SzemlyekApi($client))->addPersonWithHttpInfo('abc-123', makePersonInsert());
})->throws(ApiException::class);

it('addPersonWithHttpInfo throws on RequestException', function () {
    $client = makeSzemlyekClient([
        new RequestException('Timeout', new GuzzleRequest('POST', '/persons')),
    ]);

    (new SzemlyekApi($client))->addPersonWithHttpInfo('abc-123', makePersonInsert());
})->throws(ApiException::class);

it('addPersonWithHttpInfo throws on ConnectException', function () {
    $client = makeSzemlyekClient([
        new ConnectException('Refused', new GuzzleRequest('POST', '/persons')),
    ]);

    (new SzemlyekApi($client))->addPersonWithHttpInfo('abc-123', makePersonInsert());
})->throws(ApiException::class);

it('addPersonAsync returns a promise', function () {
    $body = makePersonBody();
    $client = makeSzemlyekClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    expect((new SzemlyekApi($client))->addPersonAsync('abc-123', makePersonInsert()))
        ->toBeInstanceOf(\GuzzleHttp\Promise\PromiseInterface::class);
});

it('addPersonAsyncWithHttpInfo returns a promise', function () {
    $body = makePersonBody();
    $client = makeSzemlyekClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    expect((new SzemlyekApi($client))->addPersonAsyncWithHttpInfo('abc-123', makePersonInsert()))
        ->toBeInstanceOf(\GuzzleHttp\Promise\PromiseInterface::class);
});

// --- getPartnerPersonsById ---

it('getPartnerPersonsByIdRequest throws when partner_id is null', function () {
    (new SzemlyekApi)->getPartnerPersonsByIdRequest(null);
})->throws(\InvalidArgumentException::class);

it('getPartnerPersonsByIdRequest returns a valid PSR-7 request', function () {
    $request = (new SzemlyekApi)->getPartnerPersonsByIdRequest('abc-123');

    expect($request->getMethod())->toBe('GET');
});

it('getPartnerPersonsById returns 200 response', function () {
    $body = makePersonBody();
    $client = makeSzemlyekClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    $result = (new SzemlyekApi($client))->getPartnerPersonsById('abc-123');

    expect($result)->not->toBeNull();
});

it('getPartnerPersonsByIdWithHttpInfo returns array with 200 status', function () {
    $body = makePersonBody();
    $client = makeSzemlyekClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    [$data, $statusCode] = (new SzemlyekApi($client))->getPartnerPersonsByIdWithHttpInfo('abc-123');

    expect($statusCode)->toBe(200);
});

it('getPartnerPersonsByIdWithHttpInfo throws ApiException on 500', function () {
    $client = makeSzemlyekClient([new Response(500, [], 'Error')]);

    (new SzemlyekApi($client))->getPartnerPersonsByIdWithHttpInfo('abc-123');
})->throws(ApiException::class);

it('getPartnerPersonsByIdWithHttpInfo throws on RequestException', function () {
    $client = makeSzemlyekClient([
        new RequestException('Timeout', new GuzzleRequest('GET', '/persons')),
    ]);

    (new SzemlyekApi($client))->getPartnerPersonsByIdWithHttpInfo('abc-123');
})->throws(ApiException::class);

it('getPartnerPersonsByIdWithHttpInfo throws on ConnectException', function () {
    $client = makeSzemlyekClient([
        new ConnectException('Refused', new GuzzleRequest('GET', '/persons')),
    ]);

    (new SzemlyekApi($client))->getPartnerPersonsByIdWithHttpInfo('abc-123');
})->throws(ApiException::class);

it('getPartnerPersonsByIdAsync returns a promise', function () {
    $body = makePersonBody();
    $client = makeSzemlyekClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    expect((new SzemlyekApi($client))->getPartnerPersonsByIdAsync('abc-123'))
        ->toBeInstanceOf(\GuzzleHttp\Promise\PromiseInterface::class);
});

it('getPartnerPersonsByIdAsyncWithHttpInfo returns a promise', function () {
    $body = makePersonBody();
    $client = makeSzemlyekClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    expect((new SzemlyekApi($client))->getPartnerPersonsByIdAsyncWithHttpInfo('abc-123'))
        ->toBeInstanceOf(\GuzzleHttp\Promise\PromiseInterface::class);
});

// --- getPartnerPersonsByIdByPerson ---

it('getPartnerPersonsByIdByPersonRequest throws when partner_id is null', function () {
    (new SzemlyekApi)->getPartnerPersonsByIdByPersonRequest(null, 'person-abc');
})->throws(\InvalidArgumentException::class);

it('getPartnerPersonsByIdByPersonRequest throws when person_id is null', function () {
    (new SzemlyekApi)->getPartnerPersonsByIdByPersonRequest('abc-123', null);
})->throws(\InvalidArgumentException::class);

it('getPartnerPersonsByIdByPersonRequest returns a valid PSR-7 request', function () {
    $request = (new SzemlyekApi)->getPartnerPersonsByIdByPersonRequest('abc-123', 'person-abc');

    expect($request->getMethod())->toBe('GET');
});

it('getPartnerPersonsByIdByPerson returns 200 response', function () {
    $body = makePersonBody();
    $client = makeSzemlyekClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    $result = (new SzemlyekApi($client))->getPartnerPersonsByIdByPerson('abc-123', 'person-abc');

    expect($result)->not->toBeNull();
});

it('getPartnerPersonsByIdByPersonWithHttpInfo returns array with 200 status', function () {
    $body = makePersonBody();
    $client = makeSzemlyekClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    [$data, $statusCode] = (new SzemlyekApi($client))->getPartnerPersonsByIdByPersonWithHttpInfo('abc-123', 'person-abc');

    expect($statusCode)->toBe(200);
});

it('getPartnerPersonsByIdByPersonWithHttpInfo throws ApiException on 500', function () {
    $client = makeSzemlyekClient([new Response(500, [], 'Error')]);

    (new SzemlyekApi($client))->getPartnerPersonsByIdByPersonWithHttpInfo('abc-123', 'person-abc');
})->throws(ApiException::class);

it('getPartnerPersonsByIdByPersonWithHttpInfo throws on RequestException', function () {
    $client = makeSzemlyekClient([
        new RequestException('Timeout', new GuzzleRequest('GET', '/persons/person-abc')),
    ]);

    (new SzemlyekApi($client))->getPartnerPersonsByIdByPersonWithHttpInfo('abc-123', 'person-abc');
})->throws(ApiException::class);

it('getPartnerPersonsByIdByPersonWithHttpInfo throws on ConnectException', function () {
    $client = makeSzemlyekClient([
        new ConnectException('Refused', new GuzzleRequest('GET', '/persons/person-abc')),
    ]);

    (new SzemlyekApi($client))->getPartnerPersonsByIdByPersonWithHttpInfo('abc-123', 'person-abc');
})->throws(ApiException::class);

it('getPartnerPersonsByIdByPersonAsync returns a promise', function () {
    $body = makePersonBody();
    $client = makeSzemlyekClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    expect((new SzemlyekApi($client))->getPartnerPersonsByIdByPersonAsync('abc-123', 'person-abc'))
        ->toBeInstanceOf(\GuzzleHttp\Promise\PromiseInterface::class);
});

it('getPartnerPersonsByIdByPersonAsyncWithHttpInfo returns a promise', function () {
    $body = makePersonBody();
    $client = makeSzemlyekClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    expect((new SzemlyekApi($client))->getPartnerPersonsByIdByPersonAsyncWithHttpInfo('abc-123', 'person-abc'))
        ->toBeInstanceOf(\GuzzleHttp\Promise\PromiseInterface::class);
});

// --- removePersonById ---

it('removePersonByIdRequest throws when partner_id is null', function () {
    (new SzemlyekApi)->removePersonByIdRequest(null, 'person-abc');
})->throws(\InvalidArgumentException::class);

it('removePersonByIdRequest throws when person_id is null', function () {
    (new SzemlyekApi)->removePersonByIdRequest('abc-123', null);
})->throws(\InvalidArgumentException::class);

it('removePersonByIdRequest returns a valid PSR-7 request', function () {
    $request = (new SzemlyekApi)->removePersonByIdRequest('abc-123', 'person-abc');

    expect($request->getMethod())->toBe('DELETE');
});

it('removePersonById returns 200 response', function () {
    $body = json_encode(['success' => true]);
    $client = makeSzemlyekClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    $result = (new SzemlyekApi($client))->removePersonById('abc-123', 'person-abc');

    expect($result)->not->toBeNull();
});

it('removePersonByIdWithHttpInfo returns array with 200 status', function () {
    $body = json_encode(['success' => true]);
    $client = makeSzemlyekClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    [$data, $statusCode] = (new SzemlyekApi($client))->removePersonByIdWithHttpInfo('abc-123', 'person-abc');

    expect($statusCode)->toBe(200);
});

it('removePersonByIdWithHttpInfo throws ApiException on 500', function () {
    $client = makeSzemlyekClient([new Response(500, [], 'Error')]);

    (new SzemlyekApi($client))->removePersonByIdWithHttpInfo('abc-123', 'person-abc');
})->throws(ApiException::class);

it('removePersonByIdWithHttpInfo throws on RequestException', function () {
    $client = makeSzemlyekClient([
        new RequestException('Timeout', new GuzzleRequest('DELETE', '/persons/person-abc')),
    ]);

    (new SzemlyekApi($client))->removePersonByIdWithHttpInfo('abc-123', 'person-abc');
})->throws(ApiException::class);

it('removePersonByIdWithHttpInfo throws on ConnectException', function () {
    $client = makeSzemlyekClient([
        new ConnectException('Refused', new GuzzleRequest('DELETE', '/persons/person-abc')),
    ]);

    (new SzemlyekApi($client))->removePersonByIdWithHttpInfo('abc-123', 'person-abc');
})->throws(ApiException::class);

it('removePersonByIdAsync returns a promise', function () {
    $body = json_encode(['success' => true]);
    $client = makeSzemlyekClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    expect((new SzemlyekApi($client))->removePersonByIdAsync('abc-123', 'person-abc'))
        ->toBeInstanceOf(\GuzzleHttp\Promise\PromiseInterface::class);
});

it('removePersonByIdAsyncWithHttpInfo returns a promise', function () {
    $body = json_encode(['success' => true]);
    $client = makeSzemlyekClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    expect((new SzemlyekApi($client))->removePersonByIdAsyncWithHttpInfo('abc-123', 'person-abc'))
        ->toBeInstanceOf(\GuzzleHttp\Promise\PromiseInterface::class);
});

// --- updatePartnerPersonsByIdByPerson ---

it('updatePartnerPersonsByIdByPersonRequest throws when partner_id is null', function () {
    (new SzemlyekApi)->updatePartnerPersonsByIdByPersonRequest(null, 'person-abc', makePersonUpdate());
})->throws(\InvalidArgumentException::class);

it('updatePartnerPersonsByIdByPersonRequest throws when person_id is null', function () {
    (new SzemlyekApi)->updatePartnerPersonsByIdByPersonRequest('abc-123', null, makePersonUpdate());
})->throws(\InvalidArgumentException::class);

it('updatePartnerPersonsByIdByPersonRequest throws when person_update is null', function () {
    (new SzemlyekApi)->updatePartnerPersonsByIdByPersonRequest('abc-123', 'person-abc', null);
})->throws(\InvalidArgumentException::class);

it('updatePartnerPersonsByIdByPersonRequest returns a valid PSR-7 request', function () {
    $request = (new SzemlyekApi)->updatePartnerPersonsByIdByPersonRequest('abc-123', 'person-abc', makePersonUpdate());

    expect($request->getMethod())->toBe('PUT');
});

it('updatePartnerPersonsByIdByPerson returns 200 response', function () {
    $body = makePersonBody();
    $client = makeSzemlyekClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    $result = (new SzemlyekApi($client))->updatePartnerPersonsByIdByPerson('abc-123', 'person-abc', makePersonUpdate());

    expect($result)->not->toBeNull();
});

it('updatePartnerPersonsByIdByPersonWithHttpInfo returns array with 200 status', function () {
    $body = makePersonBody();
    $client = makeSzemlyekClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    [$data, $statusCode] = (new SzemlyekApi($client))->updatePartnerPersonsByIdByPersonWithHttpInfo('abc-123', 'person-abc', makePersonUpdate());

    expect($statusCode)->toBe(200);
});

it('updatePartnerPersonsByIdByPersonWithHttpInfo handles 422 response', function () {
    $body = json_encode([['key' => 'person_name', 'description' => 'Required']]);
    $client = makeSzemlyekClientNoErrors([new Response(422, ['Content-Type' => 'application/json'], $body)]);

    [$data, $statusCode] = (new SzemlyekApi($client))->updatePartnerPersonsByIdByPersonWithHttpInfo('abc-123', 'person-abc', makePersonUpdate());

    expect($statusCode)->toBe(422);
});

it('updatePartnerPersonsByIdByPersonWithHttpInfo throws ApiException on 500', function () {
    $client = makeSzemlyekClient([new Response(500, [], 'Error')]);

    (new SzemlyekApi($client))->updatePartnerPersonsByIdByPersonWithHttpInfo('abc-123', 'person-abc', makePersonUpdate());
})->throws(ApiException::class);

it('updatePartnerPersonsByIdByPersonWithHttpInfo throws on RequestException', function () {
    $client = makeSzemlyekClient([
        new RequestException('Timeout', new GuzzleRequest('PUT', '/persons/person-abc')),
    ]);

    (new SzemlyekApi($client))->updatePartnerPersonsByIdByPersonWithHttpInfo('abc-123', 'person-abc', makePersonUpdate());
})->throws(ApiException::class);

it('updatePartnerPersonsByIdByPersonWithHttpInfo throws on ConnectException', function () {
    $client = makeSzemlyekClient([
        new ConnectException('Refused', new GuzzleRequest('PUT', '/persons/person-abc')),
    ]);

    (new SzemlyekApi($client))->updatePartnerPersonsByIdByPersonWithHttpInfo('abc-123', 'person-abc', makePersonUpdate());
})->throws(ApiException::class);

it('updatePartnerPersonsByIdByPersonAsync returns a promise', function () {
    $body = makePersonBody();
    $client = makeSzemlyekClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    expect((new SzemlyekApi($client))->updatePartnerPersonsByIdByPersonAsync('abc-123', 'person-abc', makePersonUpdate()))
        ->toBeInstanceOf(\GuzzleHttp\Promise\PromiseInterface::class);
});

it('updatePartnerPersonsByIdByPersonAsyncWithHttpInfo returns a promise', function () {
    $body = makePersonBody();
    $client = makeSzemlyekClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    expect((new SzemlyekApi($client))->updatePartnerPersonsByIdByPersonAsyncWithHttpInfo('abc-123', 'person-abc', makePersonUpdate()))
        ->toBeInstanceOf(\GuzzleHttp\Promise\PromiseInterface::class);
});

// --- Coverage for non-2xx throw path (without http_errors middleware) ---

it('addPersonWithHttpInfo throws for 500 without http_errors', function () {
    $client = makeSzemlyekClientNoErrors([new Response(500, [], 'Error')]);
    (new SzemlyekApi($client))->addPersonWithHttpInfo('abc-123', makePersonInsert());
})->throws(ApiException::class);

it('getPartnerPersonsByIdWithHttpInfo throws for 500 without http_errors', function () {
    $client = makeSzemlyekClientNoErrors([new Response(500, [], 'Error')]);
    (new SzemlyekApi($client))->getPartnerPersonsByIdWithHttpInfo('abc-123');
})->throws(ApiException::class);

it('getPartnerPersonsByIdByPersonWithHttpInfo throws for 500 without http_errors', function () {
    $client = makeSzemlyekClientNoErrors([new Response(500, [], 'Error')]);
    (new SzemlyekApi($client))->getPartnerPersonsByIdByPersonWithHttpInfo('abc-123', 'person-abc');
})->throws(ApiException::class);

it('removePersonByIdWithHttpInfo throws for 500 without http_errors', function () {
    $client = makeSzemlyekClientNoErrors([new Response(500, [], 'Error')]);
    (new SzemlyekApi($client))->removePersonByIdWithHttpInfo('abc-123', 'person-abc');
})->throws(ApiException::class);

it('updatePartnerPersonsByIdByPersonWithHttpInfo throws for 500 without http_errors', function () {
    $client = makeSzemlyekClientNoErrors([new Response(500, [], 'Error')]);
    (new SzemlyekApi($client))->updatePartnerPersonsByIdByPersonWithHttpInfo('abc-123', 'person-abc', makePersonUpdate());
})->throws(ApiException::class);

// --- 2xx non-200/422 fallthrough ---

it('addPersonWithHttpInfo handles 201 fallthrough', function () {
    $body = makePersonBody();
    $client = makeSzemlyekClientNoErrors([new Response(201, ['Content-Type' => 'application/json'], $body)]);
    [$data, $statusCode] = (new SzemlyekApi($client))->addPersonWithHttpInfo('abc-123', makePersonInsert());
    expect($statusCode)->toBe(201);
});

it('getPartnerPersonsByIdWithHttpInfo handles 201 fallthrough', function () {
    $body = makePersonBody();
    $client = makeSzemlyekClientNoErrors([new Response(201, ['Content-Type' => 'application/json'], $body)]);
    [$data, $statusCode] = (new SzemlyekApi($client))->getPartnerPersonsByIdWithHttpInfo('abc-123');
    expect($statusCode)->toBe(201);
});

it('getPartnerPersonsByIdByPersonWithHttpInfo handles 201 fallthrough', function () {
    $body = makePersonBody();
    $client = makeSzemlyekClientNoErrors([new Response(201, ['Content-Type' => 'application/json'], $body)]);
    [$data, $statusCode] = (new SzemlyekApi($client))->getPartnerPersonsByIdByPersonWithHttpInfo('abc-123', 'person-abc');
    expect($statusCode)->toBe(201);
});

it('removePersonByIdWithHttpInfo handles 201 fallthrough', function () {
    $body = json_encode(['success' => true]);
    $client = makeSzemlyekClientNoErrors([new Response(201, ['Content-Type' => 'application/json'], $body)]);
    [$data, $statusCode] = (new SzemlyekApi($client))->removePersonByIdWithHttpInfo('abc-123', 'person-abc');
    expect($statusCode)->toBe(201);
});

it('updatePartnerPersonsByIdByPersonWithHttpInfo handles 201 fallthrough', function () {
    $body = makePersonBody();
    $client = makeSzemlyekClientNoErrors([new Response(201, ['Content-Type' => 'application/json'], $body)]);
    [$data, $statusCode] = (new SzemlyekApi($client))->updatePartnerPersonsByIdByPersonWithHttpInfo('abc-123', 'person-abc', makePersonUpdate());
    expect($statusCode)->toBe(201);
});

// --- Async rejection handlers ---

it('addPersonAsyncWithHttpInfo rejection throws ApiException', function () {
    $client = makeSzemlyekClient([new Response(500, [], 'Error')]);
    $promise = (new SzemlyekApi($client))->addPersonAsyncWithHttpInfo('abc-123', makePersonInsert());
    expect(fn() => $promise->wait())->toThrow(ApiException::class);
});

it('getPartnerPersonsByIdAsyncWithHttpInfo rejection throws ApiException', function () {
    $client = makeSzemlyekClient([new Response(500, [], 'Error')]);
    $promise = (new SzemlyekApi($client))->getPartnerPersonsByIdAsyncWithHttpInfo('abc-123');
    expect(fn() => $promise->wait())->toThrow(ApiException::class);
});

it('getPartnerPersonsByIdByPersonAsyncWithHttpInfo rejection throws ApiException', function () {
    $client = makeSzemlyekClient([new Response(500, [], 'Error')]);
    $promise = (new SzemlyekApi($client))->getPartnerPersonsByIdByPersonAsyncWithHttpInfo('abc-123', 'person-abc');
    expect(fn() => $promise->wait())->toThrow(ApiException::class);
});

it('removePersonByIdAsyncWithHttpInfo rejection throws ApiException', function () {
    $client = makeSzemlyekClient([new Response(500, [], 'Error')]);
    $promise = (new SzemlyekApi($client))->removePersonByIdAsyncWithHttpInfo('abc-123', 'person-abc');
    expect(fn() => $promise->wait())->toThrow(ApiException::class);
});

it('updatePartnerPersonsByIdByPersonAsyncWithHttpInfo rejection throws ApiException', function () {
    $client = makeSzemlyekClient([new Response(500, [], 'Error')]);
    $promise = (new SzemlyekApi($client))->updatePartnerPersonsByIdByPersonAsyncWithHttpInfo('abc-123', 'person-abc', makePersonUpdate());
    expect(fn() => $promise->wait())->toThrow(ApiException::class);
});
