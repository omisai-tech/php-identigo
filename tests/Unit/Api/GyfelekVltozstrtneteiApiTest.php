<?php

declare(strict_types=1);

use GuzzleHttp\Client;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Request as GuzzleRequest;
use GuzzleHttp\Psr7\Response;
use Omisai\Identigo\Api\GyfelekVltozstrtneteiApi;
use Omisai\Identigo\ApiException;

function makeHistoryClient(array $queue = []): Client
{
    $mock = new MockHandler($queue);
    $handlerStack = HandlerStack::create($mock);

    return new Client(['handler' => $handlerStack]);
}

// --- Constructor / config ---

it('GyfelekVltozstrtneteiApi can be constructed with no arguments', function () {
    $api = new GyfelekVltozstrtneteiApi;
    expect($api)->toBeInstanceOf(GyfelekVltozstrtneteiApi::class);
});

it('GyfelekVltozstrtneteiApi sets and gets host index', function () {
    $api = new GyfelekVltozstrtneteiApi;
    $api->setHostIndex(1);
    expect($api->getHostIndex())->toBe(1);
});

it('GyfelekVltozstrtneteiApi getConfig returns configuration', function () {
    $api = new GyfelekVltozstrtneteiApi;
    expect($api->getConfig())->not->toBeNull();
});

// --- getHistoryKit ---

it('getHistoryKitRequest throws when partner_id is null', function () {
    (new GyfelekVltozstrtneteiApi)->getHistoryKitRequest(null);
})->throws(\InvalidArgumentException::class);

it('getHistoryKitRequest returns a valid PSR-7 request', function () {
    $request = (new GyfelekVltozstrtneteiApi)->getHistoryKitRequest('abc-123');

    expect($request->getMethod())->toBe('GET');
});

it('getHistoryKit returns 200 response', function () {
    $body = json_encode(['match' => 'positive', 'is_whitelisted' => false, 'source' => 'ENSZ']);
    $client = makeHistoryClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    $result = (new GyfelekVltozstrtneteiApi($client))->getHistoryKit('abc-123');

    expect($result)->not->toBeNull();
});

it('getHistoryKitWithHttpInfo returns array with 200 status', function () {
    $body = json_encode(['match' => 'positive', 'is_whitelisted' => false, 'source' => 'ENSZ']);
    $client = makeHistoryClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    [$data, $statusCode] = (new GyfelekVltozstrtneteiApi($client))->getHistoryKitWithHttpInfo('abc-123');

    expect($statusCode)->toBe(200);
});

it('getHistoryKitWithHttpInfo throws ApiException on 500', function () {
    $client = makeHistoryClient([new Response(500, [], 'Error')]);

    (new GyfelekVltozstrtneteiApi($client))->getHistoryKitWithHttpInfo('abc-123');
})->throws(ApiException::class);

it('getHistoryKitWithHttpInfo throws on RequestException', function () {
    $client = makeHistoryClient([
        new RequestException('Timeout', new GuzzleRequest('GET', '/history/kit')),
    ]);

    (new GyfelekVltozstrtneteiApi($client))->getHistoryKitWithHttpInfo('abc-123');
})->throws(ApiException::class);

it('getHistoryKitWithHttpInfo throws on ConnectException', function () {
    $client = makeHistoryClient([
        new ConnectException('Refused', new GuzzleRequest('GET', '/history/kit')),
    ]);

    (new GyfelekVltozstrtneteiApi($client))->getHistoryKitWithHttpInfo('abc-123');
})->throws(ApiException::class);

it('getHistoryKitWithHttpInfo throws on JSON decode error', function () {
    $client = makeHistoryClient([new Response(200, [], '{bad json}')]);

    (new GyfelekVltozstrtneteiApi($client))->getHistoryKitWithHttpInfo('abc-123');
})->throws(ApiException::class);

it('getHistoryKitAsync returns a promise', function () {
    $body = json_encode(['match' => 'positive', 'is_whitelisted' => false, 'source' => 'ENSZ']);
    $client = makeHistoryClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    expect((new GyfelekVltozstrtneteiApi($client))->getHistoryKitAsync('abc-123'))
        ->toBeInstanceOf(\GuzzleHttp\Promise\PromiseInterface::class);
});

it('getHistoryKitAsyncWithHttpInfo returns a promise', function () {
    $body = json_encode(['match' => 'positive', 'is_whitelisted' => false, 'source' => 'ENSZ']);
    $client = makeHistoryClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    expect((new GyfelekVltozstrtneteiApi($client))->getHistoryKitAsyncWithHttpInfo('abc-123'))
        ->toBeInstanceOf(\GuzzleHttp\Promise\PromiseInterface::class);
});

// --- getHistoryPartnerData ---

it('getHistoryPartnerDataRequest throws when partner_id is null', function () {
    (new GyfelekVltozstrtneteiApi)->getHistoryPartnerDataRequest(null);
})->throws(\InvalidArgumentException::class);

it('getHistoryPartnerDataRequest returns a valid PSR-7 request', function () {
    $request = (new GyfelekVltozstrtneteiApi)->getHistoryPartnerDataRequest('abc-123');

    expect($request->getMethod())->toBe('GET');
});

it('getHistoryPartnerData returns 200 response', function () {
    $body = json_encode(['old_value' => 'foo', 'new_value' => 'bar', 'title' => 'Name changed']);
    $client = makeHistoryClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    $result = (new GyfelekVltozstrtneteiApi($client))->getHistoryPartnerData('abc-123');

    expect($result)->not->toBeNull();
});

it('getHistoryPartnerDataWithHttpInfo returns array with 200 status', function () {
    $body = json_encode(['old_value' => 'foo', 'new_value' => 'bar', 'title' => 'Name changed']);
    $client = makeHistoryClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    [$data, $statusCode] = (new GyfelekVltozstrtneteiApi($client))->getHistoryPartnerDataWithHttpInfo('abc-123');

    expect($statusCode)->toBe(200);
});

it('getHistoryPartnerDataWithHttpInfo throws ApiException on 500', function () {
    $client = makeHistoryClient([new Response(500, [], 'Error')]);

    (new GyfelekVltozstrtneteiApi($client))->getHistoryPartnerDataWithHttpInfo('abc-123');
})->throws(ApiException::class);

it('getHistoryPartnerDataWithHttpInfo throws on RequestException', function () {
    $client = makeHistoryClient([
        new RequestException('Timeout', new GuzzleRequest('GET', '/history/partner-data')),
    ]);

    (new GyfelekVltozstrtneteiApi($client))->getHistoryPartnerDataWithHttpInfo('abc-123');
})->throws(ApiException::class);

it('getHistoryPartnerDataWithHttpInfo throws on ConnectException', function () {
    $client = makeHistoryClient([
        new ConnectException('Refused', new GuzzleRequest('GET', '/history/partner-data')),
    ]);

    (new GyfelekVltozstrtneteiApi($client))->getHistoryPartnerDataWithHttpInfo('abc-123');
})->throws(ApiException::class);

it('getHistoryPartnerDataAsync returns a promise', function () {
    $body = json_encode(['old_value' => 'foo', 'new_value' => 'bar', 'title' => 'Name changed']);
    $client = makeHistoryClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    expect((new GyfelekVltozstrtneteiApi($client))->getHistoryPartnerDataAsync('abc-123'))
        ->toBeInstanceOf(\GuzzleHttp\Promise\PromiseInterface::class);
});

it('getHistoryPartnerDataAsyncWithHttpInfo returns a promise', function () {
    $body = json_encode(['old_value' => 'foo', 'new_value' => 'bar', 'title' => 'Name changed']);
    $client = makeHistoryClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    expect((new GyfelekVltozstrtneteiApi($client))->getHistoryPartnerDataAsyncWithHttpInfo('abc-123'))
        ->toBeInstanceOf(\GuzzleHttp\Promise\PromiseInterface::class);
});

// --- getHistoryRiskRate ---

it('getHistoryRiskRateRequest throws when partner_id is null', function () {
    (new GyfelekVltozstrtneteiApi)->getHistoryRiskRateRequest(null);
})->throws(\InvalidArgumentException::class);

it('getHistoryRiskRateRequest returns a valid PSR-7 request', function () {
    $request = (new GyfelekVltozstrtneteiApi)->getHistoryRiskRateRequest('abc-123');

    expect($request->getMethod())->toBe('GET');
});

it('getHistoryRiskRate returns 200 response', function () {
    $body = json_encode(['new_risk_rate' => 'HIGH', 'new_risk_rate_title' => 'High Risk', 'new_risk_rate_reason' => 'Suspicious']);
    $client = makeHistoryClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    $result = (new GyfelekVltozstrtneteiApi($client))->getHistoryRiskRate('abc-123');

    expect($result)->not->toBeNull();
});

it('getHistoryRiskRateWithHttpInfo returns array with 200 status', function () {
    $body = json_encode(['new_risk_rate' => 'HIGH', 'new_risk_rate_title' => 'High Risk', 'new_risk_rate_reason' => 'Suspicious']);
    $client = makeHistoryClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    [$data, $statusCode] = (new GyfelekVltozstrtneteiApi($client))->getHistoryRiskRateWithHttpInfo('abc-123');

    expect($statusCode)->toBe(200);
});

it('getHistoryRiskRateWithHttpInfo throws ApiException on 500', function () {
    $client = makeHistoryClient([new Response(500, [], 'Error')]);

    (new GyfelekVltozstrtneteiApi($client))->getHistoryRiskRateWithHttpInfo('abc-123');
})->throws(ApiException::class);

it('getHistoryRiskRateWithHttpInfo throws on RequestException', function () {
    $client = makeHistoryClient([
        new RequestException('Timeout', new GuzzleRequest('GET', '/history/risk-rate')),
    ]);

    (new GyfelekVltozstrtneteiApi($client))->getHistoryRiskRateWithHttpInfo('abc-123');
})->throws(ApiException::class);

it('getHistoryRiskRateWithHttpInfo throws on ConnectException', function () {
    $client = makeHistoryClient([
        new ConnectException('Refused', new GuzzleRequest('GET', '/history/risk-rate')),
    ]);

    (new GyfelekVltozstrtneteiApi($client))->getHistoryRiskRateWithHttpInfo('abc-123');
})->throws(ApiException::class);

it('getHistoryRiskRateAsync returns a promise', function () {
    $body = json_encode(['new_risk_rate' => 'HIGH', 'new_risk_rate_title' => 'High Risk', 'new_risk_rate_reason' => 'Suspicious']);
    $client = makeHistoryClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    expect((new GyfelekVltozstrtneteiApi($client))->getHistoryRiskRateAsync('abc-123'))
        ->toBeInstanceOf(\GuzzleHttp\Promise\PromiseInterface::class);
});

it('getHistoryRiskRateAsyncWithHttpInfo returns a promise', function () {
    $body = json_encode(['new_risk_rate' => 'HIGH', 'new_risk_rate_title' => 'High Risk', 'new_risk_rate_reason' => 'Suspicious']);
    $client = makeHistoryClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    expect((new GyfelekVltozstrtneteiApi($client))->getHistoryRiskRateAsyncWithHttpInfo('abc-123'))
        ->toBeInstanceOf(\GuzzleHttp\Promise\PromiseInterface::class);
});

// --- Coverage for non-2xx throw path (without http_errors middleware) ---

it('getHistoryKitWithHttpInfo throws for 500 without http_errors', function () {
    $client = makeHistoryClient([new Response(500, [], 'Error')]);
    (new GyfelekVltozstrtneteiApi($client))->getHistoryKitWithHttpInfo('abc-123');
})->throws(ApiException::class);

it('getHistoryPartnerDataWithHttpInfo throws for 500 without http_errors', function () {
    $client = makeHistoryClient([new Response(500, [], 'Error')]);
    (new GyfelekVltozstrtneteiApi($client))->getHistoryPartnerDataWithHttpInfo('abc-123');
})->throws(ApiException::class);

it('getHistoryRiskRateWithHttpInfo throws for 500 without http_errors', function () {
    $client = makeHistoryClient([new Response(500, [], 'Error')]);
    (new GyfelekVltozstrtneteiApi($client))->getHistoryRiskRateWithHttpInfo('abc-123');
})->throws(ApiException::class);

// --- 2xx non-200 fallthrough ---

it('getHistoryKitWithHttpInfo handles 201 fallthrough', function () {
    $body = json_encode(['match' => 'positive', 'is_whitelisted' => false, 'source' => 'ENSZ']);
    $client = makeHistoryClient([new Response(201, ['Content-Type' => 'application/json'], $body)]);
    $client2 = makeHistoryClient([new Response(201, ['Content-Type' => 'application/json'], $body)]);
    $mock = new GuzzleHttp\Handler\MockHandler([new GuzzleHttp\Psr7\Response(201, ['Content-Type' => 'application/json'], $body)]);
    $handler = GuzzleHttp\HandlerStack::create($mock);
    $handler->remove('http_errors');
    $noErrClient = new GuzzleHttp\Client(['handler' => $handler]);
    [$data, $statusCode] = (new GyfelekVltozstrtneteiApi($noErrClient))->getHistoryKitWithHttpInfo('abc-123');
    expect($statusCode)->toBe(201);
});

it('getHistoryPartnerDataWithHttpInfo handles 201 fallthrough', function () {
    $body = json_encode(['old_value' => 'foo', 'new_value' => 'bar', 'title' => 'Changed']);
    $mock = new GuzzleHttp\Handler\MockHandler([new GuzzleHttp\Psr7\Response(201, ['Content-Type' => 'application/json'], $body)]);
    $handler = GuzzleHttp\HandlerStack::create($mock);
    $handler->remove('http_errors');
    $noErrClient = new GuzzleHttp\Client(['handler' => $handler]);
    [$data, $statusCode] = (new GyfelekVltozstrtneteiApi($noErrClient))->getHistoryPartnerDataWithHttpInfo('abc-123');
    expect($statusCode)->toBe(201);
});

it('getHistoryRiskRateWithHttpInfo handles 201 fallthrough', function () {
    $body = json_encode(['new_risk_rate' => 'HIGH', 'new_risk_rate_title' => 'High Risk', 'new_risk_rate_reason' => 'Suspicious']);
    $mock = new GuzzleHttp\Handler\MockHandler([new GuzzleHttp\Psr7\Response(201, ['Content-Type' => 'application/json'], $body)]);
    $handler = GuzzleHttp\HandlerStack::create($mock);
    $handler->remove('http_errors');
    $noErrClient = new GuzzleHttp\Client(['handler' => $handler]);
    [$data, $statusCode] = (new GyfelekVltozstrtneteiApi($noErrClient))->getHistoryRiskRateWithHttpInfo('abc-123');
    expect($statusCode)->toBe(201);
});

// --- Async rejection handlers ---

it('getHistoryKitAsyncWithHttpInfo rejection throws ApiException', function () {
    $client = makeHistoryClient([new Response(500, [], 'Error')]);
    $promise = (new GyfelekVltozstrtneteiApi($client))->getHistoryKitAsyncWithHttpInfo('abc-123');
    expect(fn() => $promise->wait())->toThrow(ApiException::class);
});

it('getHistoryPartnerDataAsyncWithHttpInfo rejection throws ApiException', function () {
    $client = makeHistoryClient([new Response(500, [], 'Error')]);
    $promise = (new GyfelekVltozstrtneteiApi($client))->getHistoryPartnerDataAsyncWithHttpInfo('abc-123');
    expect(fn() => $promise->wait())->toThrow(ApiException::class);
});

it('getHistoryRiskRateAsyncWithHttpInfo rejection throws ApiException', function () {
    $client = makeHistoryClient([new Response(500, [], 'Error')]);
    $promise = (new GyfelekVltozstrtneteiApi($client))->getHistoryRiskRateAsyncWithHttpInfo('abc-123');
    expect(fn() => $promise->wait())->toThrow(ApiException::class);
});
