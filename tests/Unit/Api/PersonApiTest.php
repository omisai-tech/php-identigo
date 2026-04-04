<?php

declare(strict_types=1);

use GuzzleHttp\Client;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Promise\PromiseInterface;
use GuzzleHttp\Psr7\Request as GuzzleRequest;
use GuzzleHttp\Psr7\Response;
use Omisai\Identigo\Api\PersonApi;
use Omisai\Identigo\ApiException;
use Omisai\Identigo\Model\PersonInsert;
use Omisai\Identigo\Model\PersonUpdate;

function makePersonClient(array $queue = []): Client
{
    $mock = new MockHandler($queue);
    $handlerStack = HandlerStack::create($mock);

    return new Client(['handler' => $handlerStack]);
}

function makePersonClientNoErrors(array $queue = []): Client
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

it('PersonApi can be constructed with no arguments', function () {
    $api = new PersonApi;
    expect($api)->toBeInstanceOf(PersonApi::class);
});

it('PersonApi sets and gets host index', function () {
    $api = new PersonApi;
    $api->setHostIndex(1);
    expect($api->getHostIndex())->toBe(1);
});

it('PersonApi getConfig returns configuration', function () {
    $api = new PersonApi;
    expect($api->getConfig())->not->toBeNull();
});

// --- addPerson ---

it('addPersonRequest throws when partner_id is null', function () {
    (new PersonApi)->addPersonRequest(null, makePersonInsert());
})->throws(InvalidArgumentException::class);

it('addPersonRequest throws when person_insert is null', function () {
    (new PersonApi)->addPersonRequest('abc-123', null);
})->throws(InvalidArgumentException::class);

it('addPersonRequest returns a valid PSR-7 request', function () {
    $request = (new PersonApi)->addPersonRequest('abc-123', makePersonInsert());

    expect($request->getMethod())->toBe('POST');
});

it('addPerson returns 200 response', function () {
    $body = makePersonBody();
    $client = makePersonClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    $result = (new PersonApi($client))->addPerson('abc-123', makePersonInsert());

    expect($result)->not->toBeNull();
});

it('addPersonWithHttpInfo returns array with 200 status', function () {
    $body = makePersonBody();
    $client = makePersonClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    [$data, $statusCode] = (new PersonApi($client))->addPersonWithHttpInfo('abc-123', makePersonInsert());

    expect($statusCode)->toBe(200);
});

it('addPersonWithHttpInfo handles 422 response', function () {
    $body = json_encode([['key' => 'person_type', 'description' => 'Invalid type']]);
    $client = makePersonClientNoErrors([new Response(422, ['Content-Type' => 'application/json'], $body)]);

    [$data, $statusCode] = (new PersonApi($client))->addPersonWithHttpInfo('abc-123', makePersonInsert());

    expect($statusCode)->toBe(422);
});

it('addPersonWithHttpInfo throws ApiException on 500', function () {
    $client = makePersonClient([new Response(500, [], 'Error')]);

    (new PersonApi($client))->addPersonWithHttpInfo('abc-123', makePersonInsert());
})->throws(ApiException::class);

it('addPersonWithHttpInfo throws on RequestException', function () {
    $client = makePersonClient([
        new RequestException('Timeout', new GuzzleRequest('POST', '/persons')),
    ]);

    (new PersonApi($client))->addPersonWithHttpInfo('abc-123', makePersonInsert());
})->throws(ApiException::class);

it('addPersonWithHttpInfo throws on ConnectException', function () {
    $client = makePersonClient([
        new ConnectException('Refused', new GuzzleRequest('POST', '/persons')),
    ]);

    (new PersonApi($client))->addPersonWithHttpInfo('abc-123', makePersonInsert());
})->throws(ApiException::class);

it('addPersonAsync returns a promise', function () {
    $body = makePersonBody();
    $client = makePersonClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    expect((new PersonApi($client))->addPersonAsync('abc-123', makePersonInsert()))
        ->toBeInstanceOf(PromiseInterface::class);
});

it('addPersonAsyncWithHttpInfo returns a promise', function () {
    $body = makePersonBody();
    $client = makePersonClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    expect((new PersonApi($client))->addPersonAsyncWithHttpInfo('abc-123', makePersonInsert()))
        ->toBeInstanceOf(PromiseInterface::class);
});

// --- getPartnerPersonsById ---

it('getPartnerPersonsByIdRequest throws when partner_id is null', function () {
    (new PersonApi)->getPartnerPersonsByIdRequest(null);
})->throws(InvalidArgumentException::class);

it('getPartnerPersonsByIdRequest returns a valid PSR-7 request', function () {
    $request = (new PersonApi)->getPartnerPersonsByIdRequest('abc-123');

    expect($request->getMethod())->toBe('GET');
});

it('getPartnerPersonsById returns 200 response', function () {
    $body = makePersonBody();
    $client = makePersonClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    $result = (new PersonApi($client))->getPartnerPersonsById('abc-123');

    expect($result)->not->toBeNull();
});

it('getPartnerPersonsByIdWithHttpInfo returns array with 200 status', function () {
    $body = makePersonBody();
    $client = makePersonClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    [$data, $statusCode] = (new PersonApi($client))->getPartnerPersonsByIdWithHttpInfo('abc-123');

    expect($statusCode)->toBe(200);
});

it('getPartnerPersonsByIdWithHttpInfo throws ApiException on 500', function () {
    $client = makePersonClient([new Response(500, [], 'Error')]);

    (new PersonApi($client))->getPartnerPersonsByIdWithHttpInfo('abc-123');
})->throws(ApiException::class);

it('getPartnerPersonsByIdWithHttpInfo throws on RequestException', function () {
    $client = makePersonClient([
        new RequestException('Timeout', new GuzzleRequest('GET', '/persons')),
    ]);

    (new PersonApi($client))->getPartnerPersonsByIdWithHttpInfo('abc-123');
})->throws(ApiException::class);

it('getPartnerPersonsByIdWithHttpInfo throws on ConnectException', function () {
    $client = makePersonClient([
        new ConnectException('Refused', new GuzzleRequest('GET', '/persons')),
    ]);

    (new PersonApi($client))->getPartnerPersonsByIdWithHttpInfo('abc-123');
})->throws(ApiException::class);

it('getPartnerPersonsByIdAsync returns a promise', function () {
    $body = makePersonBody();
    $client = makePersonClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    expect((new PersonApi($client))->getPartnerPersonsByIdAsync('abc-123'))
        ->toBeInstanceOf(PromiseInterface::class);
});

it('getPartnerPersonsByIdAsyncWithHttpInfo returns a promise', function () {
    $body = makePersonBody();
    $client = makePersonClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    expect((new PersonApi($client))->getPartnerPersonsByIdAsyncWithHttpInfo('abc-123'))
        ->toBeInstanceOf(PromiseInterface::class);
});

// --- getPartnerPersonsByIdByPerson ---

it('getPartnerPersonsByIdByPersonRequest throws when partner_id is null', function () {
    (new PersonApi)->getPartnerPersonsByIdByPersonRequest(null, 'person-abc');
})->throws(InvalidArgumentException::class);

it('getPartnerPersonsByIdByPersonRequest throws when person_id is null', function () {
    (new PersonApi)->getPartnerPersonsByIdByPersonRequest('abc-123', null);
})->throws(InvalidArgumentException::class);

it('getPartnerPersonsByIdByPersonRequest returns a valid PSR-7 request', function () {
    $request = (new PersonApi)->getPartnerPersonsByIdByPersonRequest('abc-123', 'person-abc');

    expect($request->getMethod())->toBe('GET');
});

it('getPartnerPersonsByIdByPerson returns 200 response', function () {
    $body = makePersonBody();
    $client = makePersonClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    $result = (new PersonApi($client))->getPartnerPersonsByIdByPerson('abc-123', 'person-abc');

    expect($result)->not->toBeNull();
});

it('getPartnerPersonsByIdByPersonWithHttpInfo returns array with 200 status', function () {
    $body = makePersonBody();
    $client = makePersonClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    [$data, $statusCode] = (new PersonApi($client))->getPartnerPersonsByIdByPersonWithHttpInfo('abc-123', 'person-abc');

    expect($statusCode)->toBe(200);
});

it('getPartnerPersonsByIdByPersonWithHttpInfo throws ApiException on 500', function () {
    $client = makePersonClient([new Response(500, [], 'Error')]);

    (new PersonApi($client))->getPartnerPersonsByIdByPersonWithHttpInfo('abc-123', 'person-abc');
})->throws(ApiException::class);

it('getPartnerPersonsByIdByPersonWithHttpInfo throws on RequestException', function () {
    $client = makePersonClient([
        new RequestException('Timeout', new GuzzleRequest('GET', '/persons/person-abc')),
    ]);

    (new PersonApi($client))->getPartnerPersonsByIdByPersonWithHttpInfo('abc-123', 'person-abc');
})->throws(ApiException::class);

it('getPartnerPersonsByIdByPersonWithHttpInfo throws on ConnectException', function () {
    $client = makePersonClient([
        new ConnectException('Refused', new GuzzleRequest('GET', '/persons/person-abc')),
    ]);

    (new PersonApi($client))->getPartnerPersonsByIdByPersonWithHttpInfo('abc-123', 'person-abc');
})->throws(ApiException::class);

it('getPartnerPersonsByIdByPersonAsync returns a promise', function () {
    $body = makePersonBody();
    $client = makePersonClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    expect((new PersonApi($client))->getPartnerPersonsByIdByPersonAsync('abc-123', 'person-abc'))
        ->toBeInstanceOf(PromiseInterface::class);
});

it('getPartnerPersonsByIdByPersonAsyncWithHttpInfo returns a promise', function () {
    $body = makePersonBody();
    $client = makePersonClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    expect((new PersonApi($client))->getPartnerPersonsByIdByPersonAsyncWithHttpInfo('abc-123', 'person-abc'))
        ->toBeInstanceOf(PromiseInterface::class);
});

// --- removePersonById ---

it('removePersonByIdRequest throws when partner_id is null', function () {
    (new PersonApi)->removePersonByIdRequest(null, 'person-abc');
})->throws(InvalidArgumentException::class);

it('removePersonByIdRequest throws when person_id is null', function () {
    (new PersonApi)->removePersonByIdRequest('abc-123', null);
})->throws(InvalidArgumentException::class);

it('removePersonByIdRequest returns a valid PSR-7 request', function () {
    $request = (new PersonApi)->removePersonByIdRequest('abc-123', 'person-abc');

    expect($request->getMethod())->toBe('DELETE');
});

it('removePersonById returns 200 response', function () {
    $body = json_encode(['success' => true]);
    $client = makePersonClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    $result = (new PersonApi($client))->removePersonById('abc-123', 'person-abc');

    expect($result)->not->toBeNull();
});

it('removePersonByIdWithHttpInfo returns array with 200 status', function () {
    $body = json_encode(['success' => true]);
    $client = makePersonClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    [$data, $statusCode] = (new PersonApi($client))->removePersonByIdWithHttpInfo('abc-123', 'person-abc');

    expect($statusCode)->toBe(200);
});

it('removePersonByIdWithHttpInfo throws ApiException on 500', function () {
    $client = makePersonClient([new Response(500, [], 'Error')]);

    (new PersonApi($client))->removePersonByIdWithHttpInfo('abc-123', 'person-abc');
})->throws(ApiException::class);

it('removePersonByIdWithHttpInfo throws on RequestException', function () {
    $client = makePersonClient([
        new RequestException('Timeout', new GuzzleRequest('DELETE', '/persons/person-abc')),
    ]);

    (new PersonApi($client))->removePersonByIdWithHttpInfo('abc-123', 'person-abc');
})->throws(ApiException::class);

it('removePersonByIdWithHttpInfo throws on ConnectException', function () {
    $client = makePersonClient([
        new ConnectException('Refused', new GuzzleRequest('DELETE', '/persons/person-abc')),
    ]);

    (new PersonApi($client))->removePersonByIdWithHttpInfo('abc-123', 'person-abc');
})->throws(ApiException::class);

it('removePersonByIdAsync returns a promise', function () {
    $body = json_encode(['success' => true]);
    $client = makePersonClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    expect((new PersonApi($client))->removePersonByIdAsync('abc-123', 'person-abc'))
        ->toBeInstanceOf(PromiseInterface::class);
});

it('removePersonByIdAsyncWithHttpInfo returns a promise', function () {
    $body = json_encode(['success' => true]);
    $client = makePersonClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    expect((new PersonApi($client))->removePersonByIdAsyncWithHttpInfo('abc-123', 'person-abc'))
        ->toBeInstanceOf(PromiseInterface::class);
});

// --- updatePartnerPersonsByIdByPerson ---

it('updatePartnerPersonsByIdByPersonRequest throws when partner_id is null', function () {
    (new PersonApi)->updatePartnerPersonsByIdByPersonRequest(null, 'person-abc', makePersonUpdate());
})->throws(InvalidArgumentException::class);

it('updatePartnerPersonsByIdByPersonRequest throws when person_id is null', function () {
    (new PersonApi)->updatePartnerPersonsByIdByPersonRequest('abc-123', null, makePersonUpdate());
})->throws(InvalidArgumentException::class);

it('updatePartnerPersonsByIdByPersonRequest throws when person_update is null', function () {
    (new PersonApi)->updatePartnerPersonsByIdByPersonRequest('abc-123', 'person-abc', null);
})->throws(InvalidArgumentException::class);

it('updatePartnerPersonsByIdByPersonRequest returns a valid PSR-7 request', function () {
    $request = (new PersonApi)->updatePartnerPersonsByIdByPersonRequest('abc-123', 'person-abc', makePersonUpdate());

    expect($request->getMethod())->toBe('PUT');
});

it('updatePartnerPersonsByIdByPerson returns 200 response', function () {
    $body = makePersonBody();
    $client = makePersonClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    $result = (new PersonApi($client))->updatePartnerPersonsByIdByPerson('abc-123', 'person-abc', makePersonUpdate());

    expect($result)->not->toBeNull();
});

it('updatePartnerPersonsByIdByPersonWithHttpInfo returns array with 200 status', function () {
    $body = makePersonBody();
    $client = makePersonClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    [$data, $statusCode] = (new PersonApi($client))->updatePartnerPersonsByIdByPersonWithHttpInfo('abc-123', 'person-abc', makePersonUpdate());

    expect($statusCode)->toBe(200);
});

it('updatePartnerPersonsByIdByPersonWithHttpInfo handles 422 response', function () {
    $body = json_encode([['key' => 'person_name', 'description' => 'Required']]);
    $client = makePersonClientNoErrors([new Response(422, ['Content-Type' => 'application/json'], $body)]);

    [$data, $statusCode] = (new PersonApi($client))->updatePartnerPersonsByIdByPersonWithHttpInfo('abc-123', 'person-abc', makePersonUpdate());

    expect($statusCode)->toBe(422);
});

it('updatePartnerPersonsByIdByPersonWithHttpInfo throws ApiException on 500', function () {
    $client = makePersonClient([new Response(500, [], 'Error')]);

    (new PersonApi($client))->updatePartnerPersonsByIdByPersonWithHttpInfo('abc-123', 'person-abc', makePersonUpdate());
})->throws(ApiException::class);

it('updatePartnerPersonsByIdByPersonWithHttpInfo throws on RequestException', function () {
    $client = makePersonClient([
        new RequestException('Timeout', new GuzzleRequest('PUT', '/persons/person-abc')),
    ]);

    (new PersonApi($client))->updatePartnerPersonsByIdByPersonWithHttpInfo('abc-123', 'person-abc', makePersonUpdate());
})->throws(ApiException::class);

it('updatePartnerPersonsByIdByPersonWithHttpInfo throws on ConnectException', function () {
    $client = makePersonClient([
        new ConnectException('Refused', new GuzzleRequest('PUT', '/persons/person-abc')),
    ]);

    (new PersonApi($client))->updatePartnerPersonsByIdByPersonWithHttpInfo('abc-123', 'person-abc', makePersonUpdate());
})->throws(ApiException::class);

it('updatePartnerPersonsByIdByPersonAsync returns a promise', function () {
    $body = makePersonBody();
    $client = makePersonClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    expect((new PersonApi($client))->updatePartnerPersonsByIdByPersonAsync('abc-123', 'person-abc', makePersonUpdate()))
        ->toBeInstanceOf(PromiseInterface::class);
});

it('updatePartnerPersonsByIdByPersonAsyncWithHttpInfo returns a promise', function () {
    $body = makePersonBody();
    $client = makePersonClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    expect((new PersonApi($client))->updatePartnerPersonsByIdByPersonAsyncWithHttpInfo('abc-123', 'person-abc', makePersonUpdate()))
        ->toBeInstanceOf(PromiseInterface::class);
});

// --- Coverage for non-2xx throw path (without http_errors middleware) ---

it('addPersonWithHttpInfo throws for 500 without http_errors', function () {
    $client = makePersonClientNoErrors([new Response(500, [], 'Error')]);
    (new PersonApi($client))->addPersonWithHttpInfo('abc-123', makePersonInsert());
})->throws(ApiException::class);

it('getPartnerPersonsByIdWithHttpInfo throws for 500 without http_errors', function () {
    $client = makePersonClientNoErrors([new Response(500, [], 'Error')]);
    (new PersonApi($client))->getPartnerPersonsByIdWithHttpInfo('abc-123');
})->throws(ApiException::class);

it('getPartnerPersonsByIdByPersonWithHttpInfo throws for 500 without http_errors', function () {
    $client = makePersonClientNoErrors([new Response(500, [], 'Error')]);
    (new PersonApi($client))->getPartnerPersonsByIdByPersonWithHttpInfo('abc-123', 'person-abc');
})->throws(ApiException::class);

it('removePersonByIdWithHttpInfo throws for 500 without http_errors', function () {
    $client = makePersonClientNoErrors([new Response(500, [], 'Error')]);
    (new PersonApi($client))->removePersonByIdWithHttpInfo('abc-123', 'person-abc');
})->throws(ApiException::class);

it('updatePartnerPersonsByIdByPersonWithHttpInfo throws for 500 without http_errors', function () {
    $client = makePersonClientNoErrors([new Response(500, [], 'Error')]);
    (new PersonApi($client))->updatePartnerPersonsByIdByPersonWithHttpInfo('abc-123', 'person-abc', makePersonUpdate());
})->throws(ApiException::class);

// --- 2xx non-200/422 fallthrough ---

it('addPersonWithHttpInfo handles 201 fallthrough', function () {
    $body = makePersonBody();
    $client = makePersonClientNoErrors([new Response(201, ['Content-Type' => 'application/json'], $body)]);
    [$data, $statusCode] = (new PersonApi($client))->addPersonWithHttpInfo('abc-123', makePersonInsert());
    expect($statusCode)->toBe(201);
});

it('getPartnerPersonsByIdWithHttpInfo handles 201 fallthrough', function () {
    $body = makePersonBody();
    $client = makePersonClientNoErrors([new Response(201, ['Content-Type' => 'application/json'], $body)]);
    [$data, $statusCode] = (new PersonApi($client))->getPartnerPersonsByIdWithHttpInfo('abc-123');
    expect($statusCode)->toBe(201);
});

it('getPartnerPersonsByIdByPersonWithHttpInfo handles 201 fallthrough', function () {
    $body = makePersonBody();
    $client = makePersonClientNoErrors([new Response(201, ['Content-Type' => 'application/json'], $body)]);
    [$data, $statusCode] = (new PersonApi($client))->getPartnerPersonsByIdByPersonWithHttpInfo('abc-123', 'person-abc');
    expect($statusCode)->toBe(201);
});

it('removePersonByIdWithHttpInfo handles 201 fallthrough', function () {
    $body = json_encode(['success' => true]);
    $client = makePersonClientNoErrors([new Response(201, ['Content-Type' => 'application/json'], $body)]);
    [$data, $statusCode] = (new PersonApi($client))->removePersonByIdWithHttpInfo('abc-123', 'person-abc');
    expect($statusCode)->toBe(201);
});

it('updatePartnerPersonsByIdByPersonWithHttpInfo handles 201 fallthrough', function () {
    $body = makePersonBody();
    $client = makePersonClientNoErrors([new Response(201, ['Content-Type' => 'application/json'], $body)]);
    [$data, $statusCode] = (new PersonApi($client))->updatePartnerPersonsByIdByPersonWithHttpInfo('abc-123', 'person-abc', makePersonUpdate());
    expect($statusCode)->toBe(201);
});

// --- Async rejection handlers ---

it('addPersonAsyncWithHttpInfo rejection throws ApiException', function () {
    $client = makePersonClient([new Response(500, [], 'Error')]);
    $promise = (new PersonApi($client))->addPersonAsyncWithHttpInfo('abc-123', makePersonInsert());
    expect(fn () => $promise->wait())->toThrow(ApiException::class);
});

it('getPartnerPersonsByIdAsyncWithHttpInfo rejection throws ApiException', function () {
    $client = makePersonClient([new Response(500, [], 'Error')]);
    $promise = (new PersonApi($client))->getPartnerPersonsByIdAsyncWithHttpInfo('abc-123');
    expect(fn () => $promise->wait())->toThrow(ApiException::class);
});

it('getPartnerPersonsByIdByPersonAsyncWithHttpInfo rejection throws ApiException', function () {
    $client = makePersonClient([new Response(500, [], 'Error')]);
    $promise = (new PersonApi($client))->getPartnerPersonsByIdByPersonAsyncWithHttpInfo('abc-123', 'person-abc');
    expect(fn () => $promise->wait())->toThrow(ApiException::class);
});

it('removePersonByIdAsyncWithHttpInfo rejection throws ApiException', function () {
    $client = makePersonClient([new Response(500, [], 'Error')]);
    $promise = (new PersonApi($client))->removePersonByIdAsyncWithHttpInfo('abc-123', 'person-abc');
    expect(fn () => $promise->wait())->toThrow(ApiException::class);
});

it('updatePartnerPersonsByIdByPersonAsyncWithHttpInfo rejection throws ApiException', function () {
    $client = makePersonClient([new Response(500, [], 'Error')]);
    $promise = (new PersonApi($client))->updatePartnerPersonsByIdByPersonAsyncWithHttpInfo('abc-123', 'person-abc', makePersonUpdate());
    expect(fn () => $promise->wait())->toThrow(ApiException::class);
});
