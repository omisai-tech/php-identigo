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
use Omisai\Identigo\Api\PartnerTaskApi;
use Omisai\Identigo\ApiException;
use Omisai\Identigo\Model\PartnerRiskUpdate;
use Omisai\Identigo\Model\PartnerTtnyUpdate;

function makePartnerTaskClient(array $queue = []): Client
{
    $mock = new MockHandler($queue);
    $handlerStack = HandlerStack::create($mock);

    return new Client(['handler' => $handlerStack]);
}

function makePartnerTaskClientNoErrors(array $queue = []): Client
{
    $mock = new MockHandler($queue);
    $handlerStack = HandlerStack::create($mock);
    $handlerStack->remove('http_errors');

    return new Client(['handler' => $handlerStack]);
}

function makePartnerTasksBody(): string
{
    return json_encode(['partner_id' => 'abc-123', 'partner_name' => 'Test Partner']);
}

function makePartnerRiskUpdate(): PartnerRiskUpdate
{
    $p = new PartnerRiskUpdate;
    $p->setPartnerRiskRate('LOW');

    return $p;
}

function makePartnerTtnyUpdate(): PartnerTtnyUpdate
{
    $p = new PartnerTtnyUpdate;
    $p->setTtnyCheckResult('MATCH');

    return $p;
}

// --- Constructor / config ---

it('PartnerTaskApi can be constructed with no arguments', function () {
    $api = new PartnerTaskApi;
    expect($api)->toBeInstanceOf(PartnerTaskApi::class);
});

it('PartnerTaskApi sets and gets host index', function () {
    $api = new PartnerTaskApi;
    $api->setHostIndex(1);
    expect($api->getHostIndex())->toBe(1);
});

it('PartnerTaskApi getConfig returns configuration', function () {
    $api = new PartnerTaskApi;
    expect($api->getConfig())->not->toBeNull();
});

// --- getPartnerTasks ---

it('getPartnerTasksRequest returns a valid PSR-7 request', function () {
    $request = (new PartnerTaskApi)->getPartnerTasksRequest();

    expect($request->getMethod())->toBe('GET');
});

it('getPartnerTasks returns 200 response', function () {
    $body = makePartnerTasksBody();
    $client = makePartnerTaskClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    $result = (new PartnerTaskApi($client))->getPartnerTasks();

    expect($result)->not->toBeNull();
});

it('getPartnerTasksWithHttpInfo returns array with 200 status', function () {
    $body = makePartnerTasksBody();
    $client = makePartnerTaskClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    [$data, $statusCode] = (new PartnerTaskApi($client))->getPartnerTasksWithHttpInfo();

    expect($statusCode)->toBe(200);
});

it('getPartnerTasksWithHttpInfo throws ApiException on 500', function () {
    $client = makePartnerTaskClient([new Response(500, [], 'Error')]);

    (new PartnerTaskApi($client))->getPartnerTasksWithHttpInfo();
})->throws(ApiException::class);

it('getPartnerTasksWithHttpInfo throws on RequestException', function () {
    $client = makePartnerTaskClient([
        new RequestException('Timeout', new GuzzleRequest('GET', '/tasks')),
    ]);

    (new PartnerTaskApi($client))->getPartnerTasksWithHttpInfo();
})->throws(ApiException::class);

it('getPartnerTasksWithHttpInfo throws on ConnectException', function () {
    $client = makePartnerTaskClient([
        new ConnectException('Refused', new GuzzleRequest('GET', '/tasks')),
    ]);

    (new PartnerTaskApi($client))->getPartnerTasksWithHttpInfo();
})->throws(ApiException::class);

it('getPartnerTasksWithHttpInfo throws on JSON decode error', function () {
    $client = makePartnerTaskClient([new Response(200, [], '{bad}')]);

    (new PartnerTaskApi($client))->getPartnerTasksWithHttpInfo();
})->throws(ApiException::class);

it('getPartnerTasksAsync returns a promise', function () {
    $body = makePartnerTasksBody();
    $client = makePartnerTaskClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    expect((new PartnerTaskApi($client))->getPartnerTasksAsync())
        ->toBeInstanceOf(PromiseInterface::class);
});

it('getPartnerTasksAsyncWithHttpInfo returns a promise', function () {
    $body = makePartnerTasksBody();
    $client = makePartnerTaskClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    expect((new PartnerTaskApi($client))->getPartnerTasksAsyncWithHttpInfo())
        ->toBeInstanceOf(PromiseInterface::class);
});

// --- getPartnerTasksById ---

it('getPartnerTasksByIdRequest throws when partner_id is null', function () {
    (new PartnerTaskApi)->getPartnerTasksByIdRequest(null);
})->throws(InvalidArgumentException::class);

it('getPartnerTasksByIdRequest returns a valid PSR-7 request', function () {
    $request = (new PartnerTaskApi)->getPartnerTasksByIdRequest('abc-123');

    expect($request->getMethod())->toBe('GET');
});

it('getPartnerTasksById returns 200 response', function () {
    $body = makePartnerTasksBody();
    $client = makePartnerTaskClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    $result = (new PartnerTaskApi($client))->getPartnerTasksById('abc-123');

    expect($result)->not->toBeNull();
});

it('getPartnerTasksByIdWithHttpInfo returns array with 200 status', function () {
    $body = makePartnerTasksBody();
    $client = makePartnerTaskClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    [$data, $statusCode] = (new PartnerTaskApi($client))->getPartnerTasksByIdWithHttpInfo('abc-123');

    expect($statusCode)->toBe(200);
});

it('getPartnerTasksByIdWithHttpInfo throws ApiException on 500', function () {
    $client = makePartnerTaskClient([new Response(500, [], 'Error')]);

    (new PartnerTaskApi($client))->getPartnerTasksByIdWithHttpInfo('abc-123');
})->throws(ApiException::class);

it('getPartnerTasksByIdWithHttpInfo throws on RequestException', function () {
    $client = makePartnerTaskClient([
        new RequestException('Timeout', new GuzzleRequest('GET', '/tasks/abc-123')),
    ]);

    (new PartnerTaskApi($client))->getPartnerTasksByIdWithHttpInfo('abc-123');
})->throws(ApiException::class);

it('getPartnerTasksByIdWithHttpInfo throws on ConnectException', function () {
    $client = makePartnerTaskClient([
        new ConnectException('Refused', new GuzzleRequest('GET', '/tasks/abc-123')),
    ]);

    (new PartnerTaskApi($client))->getPartnerTasksByIdWithHttpInfo('abc-123');
})->throws(ApiException::class);

it('getPartnerTasksByIdAsync returns a promise', function () {
    $body = makePartnerTasksBody();
    $client = makePartnerTaskClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    expect((new PartnerTaskApi($client))->getPartnerTasksByIdAsync('abc-123'))
        ->toBeInstanceOf(PromiseInterface::class);
});

it('getPartnerTasksByIdAsyncWithHttpInfo returns a promise', function () {
    $body = makePartnerTasksBody();
    $client = makePartnerTaskClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    expect((new PartnerTaskApi($client))->getPartnerTasksByIdAsyncWithHttpInfo('abc-123'))
        ->toBeInstanceOf(PromiseInterface::class);
});

// --- updateParnerRisk ---

it('updateParnerRiskRequest throws when partner_id is null', function () {
    (new PartnerTaskApi)->updateParnerRiskRequest(null, makePartnerRiskUpdate());
})->throws(InvalidArgumentException::class);

it('updateParnerRiskRequest throws when partner_risk_update is null', function () {
    (new PartnerTaskApi)->updateParnerRiskRequest('abc-123', null);
})->throws(InvalidArgumentException::class);

it('updateParnerRiskRequest returns a valid PSR-7 request', function () {
    $request = (new PartnerTaskApi)->updateParnerRiskRequest('abc-123', makePartnerRiskUpdate());

    expect($request->getMethod())->toBe('PUT');
});

it('updateParnerRisk returns 200 response', function () {
    $body = json_encode(['partner_id' => 'abc-123', 'partner_type' => 'TAX']);
    $client = makePartnerTaskClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    $result = (new PartnerTaskApi($client))->updateParnerRisk('abc-123', makePartnerRiskUpdate());

    expect($result)->not->toBeNull();
});

it('updateParnerRiskWithHttpInfo returns array with 200 status', function () {
    $body = json_encode(['partner_id' => 'abc-123', 'partner_type' => 'TAX']);
    $client = makePartnerTaskClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    [$data, $statusCode] = (new PartnerTaskApi($client))->updateParnerRiskWithHttpInfo('abc-123', makePartnerRiskUpdate());

    expect($statusCode)->toBe(200);
});

it('updateParnerRiskWithHttpInfo handles 422 response', function () {
    $body = json_encode([['key' => 'partner_risk_rate', 'description' => 'Invalid']]);
    $client = makePartnerTaskClientNoErrors([new Response(422, ['Content-Type' => 'application/json'], $body)]);

    [$data, $statusCode] = (new PartnerTaskApi($client))->updateParnerRiskWithHttpInfo('abc-123', makePartnerRiskUpdate());

    expect($statusCode)->toBe(422);
});

it('updateParnerRiskWithHttpInfo throws ApiException on 500', function () {
    $client = makePartnerTaskClient([new Response(500, [], 'Error')]);

    (new PartnerTaskApi($client))->updateParnerRiskWithHttpInfo('abc-123', makePartnerRiskUpdate());
})->throws(ApiException::class);

it('updateParnerRiskWithHttpInfo throws on RequestException', function () {
    $client = makePartnerTaskClient([
        new RequestException('Timeout', new GuzzleRequest('PUT', '/risk/abc-123')),
    ]);

    (new PartnerTaskApi($client))->updateParnerRiskWithHttpInfo('abc-123', makePartnerRiskUpdate());
})->throws(ApiException::class);

it('updateParnerRiskWithHttpInfo throws on ConnectException', function () {
    $client = makePartnerTaskClient([
        new ConnectException('Refused', new GuzzleRequest('PUT', '/risk/abc-123')),
    ]);

    (new PartnerTaskApi($client))->updateParnerRiskWithHttpInfo('abc-123', makePartnerRiskUpdate());
})->throws(ApiException::class);

it('updateParnerRiskAsync returns a promise', function () {
    $body = json_encode(['partner_id' => 'abc-123', 'partner_type' => 'TAX']);
    $client = makePartnerTaskClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    expect((new PartnerTaskApi($client))->updateParnerRiskAsync('abc-123', makePartnerRiskUpdate()))
        ->toBeInstanceOf(PromiseInterface::class);
});

it('updateParnerRiskAsyncWithHttpInfo returns a promise', function () {
    $body = json_encode(['partner_id' => 'abc-123', 'partner_type' => 'TAX']);
    $client = makePartnerTaskClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    expect((new PartnerTaskApi($client))->updateParnerRiskAsyncWithHttpInfo('abc-123', makePartnerRiskUpdate()))
        ->toBeInstanceOf(PromiseInterface::class);
});

// --- updateParnerTtny ---

it('updateParnerTtnyRequest throws when partner_id is null', function () {
    (new PartnerTaskApi)->updateParnerTtnyRequest(null, makePartnerTtnyUpdate());
})->throws(InvalidArgumentException::class);

it('updateParnerTtnyRequest throws when partner_ttny_update is null', function () {
    (new PartnerTaskApi)->updateParnerTtnyRequest('abc-123', null);
})->throws(InvalidArgumentException::class);

it('updateParnerTtnyRequest returns a valid PSR-7 request', function () {
    $request = (new PartnerTaskApi)->updateParnerTtnyRequest('abc-123', makePartnerTtnyUpdate());

    expect($request->getMethod())->toBe('PUT');
});

it('updateParnerTtny returns 200 response', function () {
    $body = json_encode(['partner_id' => 'abc-123', 'partner_type' => 'TAX']);
    $client = makePartnerTaskClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    $result = (new PartnerTaskApi($client))->updateParnerTtny('abc-123', makePartnerTtnyUpdate());

    expect($result)->not->toBeNull();
});

it('updateParnerTtnyWithHttpInfo returns array with 200 status', function () {
    $body = json_encode(['partner_id' => 'abc-123', 'partner_type' => 'TAX']);
    $client = makePartnerTaskClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    [$data, $statusCode] = (new PartnerTaskApi($client))->updateParnerTtnyWithHttpInfo('abc-123', makePartnerTtnyUpdate());

    expect($statusCode)->toBe(200);
});

it('updateParnerTtnyWithHttpInfo handles 422 response', function () {
    $body = json_encode([['key' => 'ttny_check_result', 'description' => 'Invalid']]);
    $client = makePartnerTaskClientNoErrors([new Response(422, ['Content-Type' => 'application/json'], $body)]);

    [$data, $statusCode] = (new PartnerTaskApi($client))->updateParnerTtnyWithHttpInfo('abc-123', makePartnerTtnyUpdate());

    expect($statusCode)->toBe(422);
});

it('updateParnerTtnyWithHttpInfo throws ApiException on 500', function () {
    $client = makePartnerTaskClient([new Response(500, [], 'Error')]);

    (new PartnerTaskApi($client))->updateParnerTtnyWithHttpInfo('abc-123', makePartnerTtnyUpdate());
})->throws(ApiException::class);

it('updateParnerTtnyWithHttpInfo throws on RequestException', function () {
    $client = makePartnerTaskClient([
        new RequestException('Timeout', new GuzzleRequest('PUT', '/ttny/abc-123')),
    ]);

    (new PartnerTaskApi($client))->updateParnerTtnyWithHttpInfo('abc-123', makePartnerTtnyUpdate());
})->throws(ApiException::class);

it('updateParnerTtnyWithHttpInfo throws on ConnectException', function () {
    $client = makePartnerTaskClient([
        new ConnectException('Refused', new GuzzleRequest('PUT', '/ttny/abc-123')),
    ]);

    (new PartnerTaskApi($client))->updateParnerTtnyWithHttpInfo('abc-123', makePartnerTtnyUpdate());
})->throws(ApiException::class);

it('updateParnerTtnyAsync returns a promise', function () {
    $body = json_encode(['partner_id' => 'abc-123', 'partner_type' => 'TAX']);
    $client = makePartnerTaskClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    expect((new PartnerTaskApi($client))->updateParnerTtnyAsync('abc-123', makePartnerTtnyUpdate()))
        ->toBeInstanceOf(PromiseInterface::class);
});

it('updateParnerTtnyAsyncWithHttpInfo returns a promise', function () {
    $body = json_encode(['partner_id' => 'abc-123', 'partner_type' => 'TAX']);
    $client = makePartnerTaskClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    expect((new PartnerTaskApi($client))->updateParnerTtnyAsyncWithHttpInfo('abc-123', makePartnerTtnyUpdate()))
        ->toBeInstanceOf(PromiseInterface::class);
});

// --- Coverage for non-2xx throw path (without http_errors middleware) ---

it('getPartnerTasksWithHttpInfo throws for 500 without http_errors', function () {
    $client = makePartnerTaskClientNoErrors([new Response(500, [], 'Error')]);
    (new PartnerTaskApi($client))->getPartnerTasksWithHttpInfo();
})->throws(ApiException::class);

it('getPartnerTasksByIdWithHttpInfo throws for 500 without http_errors', function () {
    $client = makePartnerTaskClientNoErrors([new Response(500, [], 'Error')]);
    (new PartnerTaskApi($client))->getPartnerTasksByIdWithHttpInfo('abc-123');
})->throws(ApiException::class);

it('updateParnerRiskWithHttpInfo throws for 500 without http_errors', function () {
    $client = makePartnerTaskClientNoErrors([new Response(500, [], 'Error')]);
    (new PartnerTaskApi($client))->updateParnerRiskWithHttpInfo('abc-123', makePartnerRiskUpdate());
})->throws(ApiException::class);

it('updateParnerTtnyWithHttpInfo throws for 500 without http_errors', function () {
    $client = makePartnerTaskClientNoErrors([new Response(500, [], 'Error')]);
    (new PartnerTaskApi($client))->updateParnerTtnyWithHttpInfo('abc-123', makePartnerTtnyUpdate());
})->throws(ApiException::class);

// --- 2xx non-200/422 fallthrough ---

it('getPartnerTasksWithHttpInfo handles 201 fallthrough', function () {
    $body = makePartnerTasksBody();
    $client = makePartnerTaskClientNoErrors([new Response(201, ['Content-Type' => 'application/json'], $body)]);
    [$data, $statusCode] = (new PartnerTaskApi($client))->getPartnerTasksWithHttpInfo();
    expect($statusCode)->toBe(201);
});

it('getPartnerTasksByIdWithHttpInfo handles 201 fallthrough', function () {
    $body = makePartnerTasksBody();
    $client = makePartnerTaskClientNoErrors([new Response(201, ['Content-Type' => 'application/json'], $body)]);
    [$data, $statusCode] = (new PartnerTaskApi($client))->getPartnerTasksByIdWithHttpInfo('abc-123');
    expect($statusCode)->toBe(201);
});

it('updateParnerRiskWithHttpInfo handles 201 fallthrough', function () {
    $body = json_encode(['partner_id' => 'abc-123', 'partner_type' => 'TAX']);
    $client = makePartnerTaskClientNoErrors([new Response(201, ['Content-Type' => 'application/json'], $body)]);
    [$data, $statusCode] = (new PartnerTaskApi($client))->updateParnerRiskWithHttpInfo('abc-123', makePartnerRiskUpdate());
    expect($statusCode)->toBe(201);
});

it('updateParnerTtnyWithHttpInfo handles 201 fallthrough', function () {
    $body = json_encode(['partner_id' => 'abc-123', 'partner_type' => 'TAX']);
    $client = makePartnerTaskClientNoErrors([new Response(201, ['Content-Type' => 'application/json'], $body)]);
    [$data, $statusCode] = (new PartnerTaskApi($client))->updateParnerTtnyWithHttpInfo('abc-123', makePartnerTtnyUpdate());
    expect($statusCode)->toBe(201);
});

// --- Async rejection handlers ---

it('getPartnerTasksAsyncWithHttpInfo rejection throws ApiException', function () {
    $client = makePartnerTaskClient([new Response(500, [], 'Error')]);
    $promise = (new PartnerTaskApi($client))->getPartnerTasksAsyncWithHttpInfo();
    expect(fn () => $promise->wait())->toThrow(ApiException::class);
});

it('getPartnerTasksByIdAsyncWithHttpInfo rejection throws ApiException', function () {
    $client = makePartnerTaskClient([new Response(500, [], 'Error')]);
    $promise = (new PartnerTaskApi($client))->getPartnerTasksByIdAsyncWithHttpInfo('abc-123');
    expect(fn () => $promise->wait())->toThrow(ApiException::class);
});

it('updateParnerRiskAsyncWithHttpInfo rejection throws ApiException', function () {
    $client = makePartnerTaskClient([new Response(500, [], 'Error')]);
    $promise = (new PartnerTaskApi($client))->updateParnerRiskAsyncWithHttpInfo('abc-123', makePartnerRiskUpdate());
    expect(fn () => $promise->wait())->toThrow(ApiException::class);
});

it('updateParnerTtnyAsyncWithHttpInfo rejection throws ApiException', function () {
    $client = makePartnerTaskClient([new Response(500, [], 'Error')]);
    $promise = (new PartnerTaskApi($client))->updateParnerTtnyAsyncWithHttpInfo('abc-123', makePartnerTtnyUpdate());
    expect(fn () => $promise->wait())->toThrow(ApiException::class);
});
