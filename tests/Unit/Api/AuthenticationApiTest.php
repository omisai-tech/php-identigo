<?php

declare(strict_types=1);

use GuzzleHttp\Client;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Request as GuzzleRequest;
use GuzzleHttp\Psr7\Response;
use Omisai\Identigo\Api\AuthenticationApi;
use Omisai\Identigo\ApiException;
use Omisai\Identigo\Configuration;
use Omisai\Identigo\HeaderSelector;
use Omisai\Identigo\Model\GetTokenByHashRequest;

function makeAuthClient(array $queue = []): Client
{
    $mock = new MockHandler($queue);
    $handlerStack = HandlerStack::create($mock);

    return new Client(['handler' => $handlerStack]);
}

function makeAuthClientNoErrors(array $queue = []): Client
{
    $mock = new MockHandler($queue);
    $handlerStack = HandlerStack::create($mock);
    $handlerStack->remove('http_errors');

    return new Client(['handler' => $handlerStack]);
}

function makeTokenRequest(): GetTokenByHashRequest
{
    $req = new GetTokenByHashRequest;
    $req->setHash(str_repeat('a', 128));

    return $req;
}

it('can be constructed with no arguments', function () {
    $api = new AuthenticationApi;

    expect($api)->toBeInstanceOf(AuthenticationApi::class)
        ->and($api->getConfig())->toBeInstanceOf(Configuration::class);
});

it('can be constructed with explicit arguments', function () {
    $config = new Configuration;
    $selector = new HeaderSelector;
    $client = makeAuthClient();

    $api = new AuthenticationApi($client, $config, $selector);

    expect($api->getConfig())->toBe($config);
});

it('sets and gets host index', function () {
    $api = new AuthenticationApi;
    $api->setHostIndex(2);

    expect($api->getHostIndex())->toBe(2);
});

it('getTokenByHashRequest throws when request is null', function () {
    $api = new AuthenticationApi;
    $api->getTokenByHashRequest(null);
})->throws(\InvalidArgumentException::class);

it('getTokenByHashRequest throws when request is empty array', function () {
    $api = new AuthenticationApi;
    $api->getTokenByHashRequest([]);
})->throws(\InvalidArgumentException::class);

it('getTokenByHashRequest returns a valid PSR-7 request', function () {
    $api = new AuthenticationApi;
    $request = $api->getTokenByHashRequest(makeTokenRequest());

    expect($request)->toBeInstanceOf(\Psr\Http\Message\RequestInterface::class)
        ->and($request->getMethod())->toBe('POST')
        ->and((string) $request->getUri())->toContain('/v1/request-token/');
});

it('getTokenByHash returns 200 response', function () {
    $body = json_encode(['token' => 'jwt-token-here']);
    $client = makeAuthClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    $api = new AuthenticationApi($client);
    $result = $api->getTokenByHash(makeTokenRequest());

    expect($result)->not->toBeNull();
});

it('getTokenByHashWithHttpInfo returns array with 200 status', function () {
    $body = json_encode(['token' => 'jwt-token-here']);
    $client = makeAuthClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    $api = new AuthenticationApi($client);
    [$data, $statusCode, $headers] = $api->getTokenByHashWithHttpInfo(makeTokenRequest());

    expect($statusCode)->toBe(200)
        ->and($headers)->toBeArray();
});

it('getTokenByHashWithHttpInfo handles 422 response', function () {
    $body = json_encode([['key' => 'hash', 'description' => 'Invalid hash']]);
    $client = makeAuthClientNoErrors([new Response(422, ['Content-Type' => 'application/json'], $body)]);

    $api = new AuthenticationApi($client);
    [$data, $statusCode] = $api->getTokenByHashWithHttpInfo(makeTokenRequest());

    expect($statusCode)->toBe(422);
});

it('getTokenByHashWithHttpInfo throws ApiException on 500', function () {
    $client = makeAuthClient([new Response(500, [], 'Server Error')]);

    $api = new AuthenticationApi($client);
    $api->getTokenByHashWithHttpInfo(makeTokenRequest());
})->throws(ApiException::class);

it('getTokenByHashWithHttpInfo throws ApiException on RequestException', function () {
    $guzzleReq = new GuzzleRequest('POST', '/test');
    $client = makeAuthClient([
        new RequestException('Connection failed', $guzzleReq),
    ]);

    $api = new AuthenticationApi($client);
    $api->getTokenByHashWithHttpInfo(makeTokenRequest());
})->throws(ApiException::class);

it('getTokenByHashWithHttpInfo throws ApiException on ConnectException', function () {
    $guzzleReq = new GuzzleRequest('POST', '/test');
    $client = makeAuthClient([
        new ConnectException('Connection refused', $guzzleReq),
    ]);

    $api = new AuthenticationApi($client);
    $api->getTokenByHashWithHttpInfo(makeTokenRequest());
})->throws(ApiException::class);

it('getTokenByHashWithHttpInfo throws ApiException with JSON decode error on 200', function () {
    $client = makeAuthClient([new Response(200, [], 'NOT VALID JSON!!')]);

    $api = new AuthenticationApi($client);
    $api->getTokenByHashWithHttpInfo(makeTokenRequest());
})->throws(ApiException::class);

it('getTokenByHashWithHttpInfo rethrows ApiException with 422 and JSON error', function () {
    $client = makeAuthClient([new Response(422, [], '{invalid json}')]);

    $api = new AuthenticationApi($client);
    $api->getTokenByHashWithHttpInfo(makeTokenRequest());
})->throws(\InvalidArgumentException::class);

it('getTokenByHashAsync returns a promise', function () {
    $body = json_encode(['token' => 'async-token']);
    $client = makeAuthClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    $api = new AuthenticationApi($client);
    $promise = $api->getTokenByHashAsync(makeTokenRequest());

    expect($promise)->toBeInstanceOf(\GuzzleHttp\Promise\PromiseInterface::class);
});

it('getTokenByHashAsyncWithHttpInfo returns a promise', function () {
    $body = json_encode(['token' => 'async-token']);
    $client = makeAuthClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    $api = new AuthenticationApi($client);
    $promise = $api->getTokenByHashAsyncWithHttpInfo(makeTokenRequest());

    expect($promise)->toBeInstanceOf(\GuzzleHttp\Promise\PromiseInterface::class);
});

it('sandboxGetTokenByHashRequest returns a valid PSR-7 request', function () {
    $api = new AuthenticationApi;
    $request = $api->sandboxGetTokenByHashRequest(makeTokenRequest());

    expect($request->getMethod())->toBe('POST')
        ->and((string) $request->getUri())->not->toBeEmpty();
});

it('sandboxGetTokenByHashRequest throws when request is null', function () {
    (new AuthenticationApi)->sandboxGetTokenByHashRequest(null);
})->throws(\InvalidArgumentException::class);

it('sandboxGetTokenByHash returns 200 response', function () {
    $body = json_encode(['token' => 'sandbox-token']);
    $client = makeAuthClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    $api = new AuthenticationApi($client);
    $result = $api->sandboxGetTokenByHash(makeTokenRequest());

    expect($result)->not->toBeNull();
});

it('sandboxGetTokenByHashWithHttpInfo handles 422', function () {
    $body = json_encode([['key' => 'hash', 'description' => 'Bad hash']]);
    $client = makeAuthClientNoErrors([new Response(422, ['Content-Type' => 'application/json'], $body)]);

    $api = new AuthenticationApi($client);
    [$data, $statusCode] = $api->sandboxGetTokenByHashWithHttpInfo(makeTokenRequest());

    expect($statusCode)->toBe(422);
});

it('sandboxGetTokenByHashWithHttpInfo throws on 500', function () {
    $client = makeAuthClient([new Response(500, [], 'Error')]);

    $api = new AuthenticationApi($client);
    $api->sandboxGetTokenByHashWithHttpInfo(makeTokenRequest());
})->throws(ApiException::class);

it('sandboxGetTokenByHashWithHttpInfo throws on RequestException', function () {
    $client = makeAuthClient([
        new RequestException('Timeout', new GuzzleRequest('POST', '/sandbox')),
    ]);

    $api = new AuthenticationApi($client);
    $api->sandboxGetTokenByHashWithHttpInfo(makeTokenRequest());
})->throws(ApiException::class);

it('sandboxGetTokenByHashWithHttpInfo throws on ConnectException', function () {
    $client = makeAuthClient([
        new ConnectException('Refused', new GuzzleRequest('POST', '/sandbox')),
    ]);

    $api = new AuthenticationApi($client);
    $api->sandboxGetTokenByHashWithHttpInfo(makeTokenRequest());
})->throws(ApiException::class);

it('sandboxGetTokenByHashWithHttpInfo throws on JSON decode error', function () {
    $client = makeAuthClient([new Response(200, [], 'not json')]);

    $api = new AuthenticationApi($client);
    $api->sandboxGetTokenByHashWithHttpInfo(makeTokenRequest());
})->throws(ApiException::class);

it('sandboxGetTokenByHashAsync returns a promise', function () {
    $body = json_encode(['token' => 'sandbox-async']);
    $client = makeAuthClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    expect((new AuthenticationApi($client))->sandboxGetTokenByHashAsync(makeTokenRequest()))
        ->toBeInstanceOf(\GuzzleHttp\Promise\PromiseInterface::class);
});

it('sandboxGetTokenByHashAsyncWithHttpInfo returns a promise', function () {
    $body = json_encode(['token' => 'sandbox-async']);
    $client = makeAuthClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    expect((new AuthenticationApi($client))->sandboxGetTokenByHashAsyncWithHttpInfo(makeTokenRequest()))
        ->toBeInstanceOf(\GuzzleHttp\Promise\PromiseInterface::class);
});

it('sandboxValidateTokenRequest returns a valid PSR-7 request', function () {
    $connectionRequest = 'test-connection-request';
    $api = new AuthenticationApi;
    $request = $api->sandboxValidateTokenRequest($connectionRequest);

    expect($request->getMethod())->toBe('POST');
});

it('sandboxValidateTokenRequest throws when request is null', function () {
    (new AuthenticationApi)->sandboxValidateTokenRequest(null);
})->throws(\InvalidArgumentException::class);

it('sandboxValidateToken returns 200 response', function () {
    $body = json_encode(['initiator_app' => 'test', 'initiator_app_user_name' => 'user', 'random_hash' => str_repeat('x', 128)]);
    $client = makeAuthClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    $api = new AuthenticationApi($client);
    $result = $api->sandboxValidateToken('test-connection-request');

    expect($result)->not->toBeNull();
});

it('sandboxValidateTokenWithHttpInfo handles 422', function () {
    $body = json_encode([['key' => 'token', 'description' => 'Invalid']]);
    $client = makeAuthClientNoErrors([new Response(422, ['Content-Type' => 'application/json'], $body)]);

    $api = new AuthenticationApi($client);
    [$data, $statusCode] = $api->sandboxValidateTokenWithHttpInfo('test-connection-request');

    expect($statusCode)->toBe(422);
});

it('sandboxValidateTokenWithHttpInfo throws on 500', function () {
    $client = makeAuthClient([new Response(500, [], 'Error')]);

    (new AuthenticationApi($client))->sandboxValidateTokenWithHttpInfo('test-connection-request');
})->throws(ApiException::class);

it('sandboxValidateTokenWithHttpInfo throws on RequestException', function () {
    $client = makeAuthClient([
        new RequestException('Timeout', new GuzzleRequest('POST', '/validate')),
    ]);

    (new AuthenticationApi($client))->sandboxValidateTokenWithHttpInfo('test-connection-request');
})->throws(ApiException::class);

it('sandboxValidateTokenWithHttpInfo throws on ConnectException', function () {
    $client = makeAuthClient([
        new ConnectException('Refused', new GuzzleRequest('POST', '/validate')),
    ]);

    (new AuthenticationApi($client))->sandboxValidateTokenWithHttpInfo('test-connection-request');
})->throws(ApiException::class);

it('sandboxValidateTokenWithHttpInfo throws on JSON decode error', function () {
    $client = makeAuthClient([new Response(200, [], '{bad json}')]);

    (new AuthenticationApi($client))->sandboxValidateTokenWithHttpInfo('test-connection-request');
})->throws(ApiException::class);

it('sandboxValidateTokenAsync returns a promise', function () {
    $body = json_encode(['initiator_app' => 'a', 'initiator_app_user_name' => 'b', 'random_hash' => str_repeat('c', 128)]);
    $client = makeAuthClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    expect((new AuthenticationApi($client))->sandboxValidateTokenAsync('test-connection-request'))
        ->toBeInstanceOf(\GuzzleHttp\Promise\PromiseInterface::class);
});

it('sandboxValidateTokenAsyncWithHttpInfo returns a promise', function () {
    $body = json_encode(['initiator_app' => 'a', 'initiator_app_user_name' => 'b', 'random_hash' => str_repeat('c', 128)]);
    $client = makeAuthClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    expect((new AuthenticationApi($client))->sandboxValidateTokenAsyncWithHttpInfo('test-connection-request'))
        ->toBeInstanceOf(\GuzzleHttp\Promise\PromiseInterface::class);
});

it('createHttpClientOption includes SSL cert when configured', function () {
    $body = json_encode(['token' => 'test']);
    $client = makeAuthClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    $config = new Configuration;
    $config->setCertFile('/dev/null');
    $config->setKeyFile('/dev/null');

    $api = new AuthenticationApi($client, $config);
    $result = $api->getTokenByHash(makeTokenRequest());

    expect($result)->not->toBeNull(); // No exception = options were passed
});

it('createHttpClientOption includes debug file when debug mode is on', function () {
    $body = json_encode(['token' => 'debug-test']);
    $client = makeAuthClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    $config = new Configuration;
    $config->setDebug(true);
    $config->setDebugFile('/dev/null');

    $api = new AuthenticationApi($client, $config);
    $result = $api->getTokenByHash(makeTokenRequest());

    expect($result)->not->toBeNull();
});

it('createHttpClientOption throws RuntimeException when debug file cannot be opened', function () {
    $body = json_encode(['token' => 'test']);
    $client = makeAuthClient([new Response(200, ['Content-Type' => 'application/json'], $body)]);

    $config = new Configuration;
    $config->setDebug(true);
    $config->setDebugFile('/nonexistent/path/debug.log');

    $api = new AuthenticationApi($client, $config);
    $api->getTokenByHash(makeTokenRequest());
})->throws(\RuntimeException::class);

it('uses user agent from config in request headers', function () {
    $config = new Configuration;
    $config->setUserAgent('TestAgent/1.0');

    $api = new AuthenticationApi(null, $config);
    $request = $api->getTokenByHashRequest(makeTokenRequest());

    expect($request->getHeaderLine('User-Agent'))->toBe('TestAgent/1.0');
});

// --- Coverage for non-2xx throw path (without http_errors middleware) ---

it('getTokenByHashWithHttpInfo throws ApiException for 500 without http_errors middleware', function () {
    $client = makeAuthClientNoErrors([new Response(500, [], 'Error')]);

    (new AuthenticationApi($client))->getTokenByHashWithHttpInfo(makeTokenRequest());
})->throws(ApiException::class);

it('sandboxGetTokenByHashWithHttpInfo throws ApiException for 500 without http_errors middleware', function () {
    $client = makeAuthClientNoErrors([new Response(500, [], 'Error')]);

    (new AuthenticationApi($client))->sandboxGetTokenByHashWithHttpInfo(makeTokenRequest());
})->throws(ApiException::class);

it('sandboxValidateTokenWithHttpInfo throws ApiException for 500 without http_errors middleware', function () {
    $client = makeAuthClientNoErrors([new Response(500, [], 'Error')]);

    (new AuthenticationApi($client))->sandboxValidateTokenWithHttpInfo('test-connection-request');
})->throws(ApiException::class);

// --- Coverage for 2xx non-200/422 fallthrough ---

it('getTokenByHashWithHttpInfo handles 201 response via fallthrough', function () {
    $body = json_encode(['token' => str_repeat('x', 128)]);
    $client = makeAuthClientNoErrors([new Response(201, ['Content-Type' => 'application/json'], $body)]);

    [$data, $statusCode] = (new AuthenticationApi($client))->getTokenByHashWithHttpInfo(makeTokenRequest());

    expect($statusCode)->toBe(201);
});

it('sandboxGetTokenByHashWithHttpInfo handles 201 response via fallthrough', function () {
    $body = json_encode(['token' => str_repeat('x', 128)]);
    $client = makeAuthClientNoErrors([new Response(201, ['Content-Type' => 'application/json'], $body)]);

    [$data, $statusCode] = (new AuthenticationApi($client))->sandboxGetTokenByHashWithHttpInfo(makeTokenRequest());

    expect($statusCode)->toBe(201);
});

it('sandboxValidateTokenWithHttpInfo handles 201 response via fallthrough', function () {
    $body = json_encode(['initiator_app' => 'a', 'initiator_app_user_name' => 'b', 'random_hash' => str_repeat('c', 128)]);
    $client = makeAuthClientNoErrors([new Response(201, ['Content-Type' => 'application/json'], $body)]);

    [$data, $statusCode] = (new AuthenticationApi($client))->sandboxValidateTokenWithHttpInfo('test-connection-request');

    expect($statusCode)->toBe(201);
});

// --- Async rejection handler coverage ---

it('getTokenByHashAsyncWithHttpInfo rejection handler throws ApiException on wait', function () {
    $client = makeAuthClient([new Response(500, [], 'Server Error')]);

    $promise = (new AuthenticationApi($client))->getTokenByHashAsyncWithHttpInfo(makeTokenRequest());

    expect(fn() => $promise->wait())->toThrow(ApiException::class);
});

it('sandboxGetTokenByHashAsyncWithHttpInfo rejection handler throws ApiException on wait', function () {
    $client = makeAuthClient([new Response(500, [], 'Server Error')]);

    $promise = (new AuthenticationApi($client))->sandboxGetTokenByHashAsyncWithHttpInfo(makeTokenRequest());

    expect(fn() => $promise->wait())->toThrow(ApiException::class);
});

it('sandboxValidateTokenAsyncWithHttpInfo rejection handler throws ApiException on wait', function () {
    $client = makeAuthClient([new Response(500, [], 'Server Error')]);

    $promise = (new AuthenticationApi($client))->sandboxValidateTokenAsyncWithHttpInfo('test-connection-request');

    expect(fn() => $promise->wait())->toThrow(ApiException::class);
});
