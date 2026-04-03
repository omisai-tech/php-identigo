<?php

namespace Omisai\Identigo\Api;

use GuzzleHttp\Client;
use GuzzleHttp\ClientInterface;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Promise\PromiseInterface;
use GuzzleHttp\Psr7\MultipartStream;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\RequestOptions;
use GuzzleHttp\Utils;
use Omisai\Identigo\ApiException;
use Omisai\Identigo\Configuration;
use Omisai\Identigo\HeaderSelector;
use Omisai\Identigo\Model\GetTokenByHash200Response;
use Omisai\Identigo\Model\GetTokenByHashRequest;
use Omisai\Identigo\Model\SandboxValidateToken200Response;
use Omisai\Identigo\Model\ValidationError;
use Omisai\Identigo\ObjectSerializer;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

class AuthenticationApi
{
    /**
     * @var ClientInterface
     */
    protected $client;

    /**
     * @var Configuration
     */
    protected $config;

    /**
     * @var HeaderSelector
     */
    protected $headerSelector;

    /**
     * @var int Host index
     */
    protected $hostIndex;

    /** @var string[] * */
    public const contentTypes = [
        'getTokenByHash' => [
            'application/json',
        ],
        'sandboxGetTokenByHash' => [
            'application/json',
        ],
        'sandboxValidateToken' => [
            'application/json',
        ],
    ];

    /**
     * @param  int  $hostIndex  (Optional) host index to select the list of hosts if defined in the OpenAPI spec
     */
    public function __construct(
        ?ClientInterface $client = null,
        ?Configuration $config = null,
        ?HeaderSelector $selector = null,
        int $hostIndex = 0
    ) {
        $this->client = $client ?: new Client;
        $this->config = $config ?: Configuration::getDefaultConfiguration();
        $this->headerSelector = $selector ?: new HeaderSelector;
        $this->hostIndex = $hostIndex;
    }

    /**
     * Set the host index
     *
     * @param  int  $hostIndex  Host index (required)
     */
    public function setHostIndex($hostIndex): void
    {
        $this->hostIndex = $hostIndex;
    }

    /**
     * Get the host index
     *
     * @return int Host index
     */
    public function getHostIndex()
    {
        return $this->hostIndex;
    }

    /**
     * @return Configuration
     */
    public function getConfig()
    {
        return $this->config;
    }

    /**
     * Operation getTokenByHash
     *
     * Token generálása a regisztrált hash segítségével.
     *
     * @param  GetTokenByHashRequest  $get_token_by_hash_request  get_token_by_hash_request (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['getTokenByHash'] to see the possible values for this operation
     *
     * @return GetTokenByHash200Response|ValidationError[]
     * @throws ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function getTokenByHash($get_token_by_hash_request, string $contentType = self::contentTypes['getTokenByHash'][0])
    {
        [$response] = $this->getTokenByHashWithHttpInfo($get_token_by_hash_request, $contentType);

        return $response;
    }

    /**
     * Operation getTokenByHashWithHttpInfo
     *
     * Token generálása a regisztrált hash segítségével.
     *
     * @param  GetTokenByHashRequest  $get_token_by_hash_request  (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['getTokenByHash'] to see the possible values for this operation
     *
     * @return array of \OpenAPI\Client\Model\GetTokenByHash200Response|\OpenAPI\Client\Model\ValidationError[], HTTP status code, HTTP response headers (array of strings)
     * @throws ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function getTokenByHashWithHttpInfo($get_token_by_hash_request, string $contentType = self::contentTypes['getTokenByHash'][0])
    {
        $request = $this->getTokenByHashRequest($get_token_by_hash_request, $contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();

            switch ($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        '\Omisai\Identigo\Model\GetTokenByHash200Response',
                        $request,
                        $response,
                    );
                case 422:
                    return $this->handleResponseWithDataType(
                        '\Omisai\Identigo\Model\ValidationError[]',
                        $request,
                        $response,
                    );
            }

            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                '\Omisai\Identigo\Model\GetTokenByHash200Response',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Omisai\Identigo\Model\GetTokenByHash200Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 422:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Omisai\Identigo\Model\ValidationError[]',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }

            throw $e;
        }
    }

    /**
     * Operation getTokenByHashAsync
     *
     * Token generálása a regisztrált hash segítségével.
     *
     * @param  GetTokenByHashRequest  $get_token_by_hash_request  (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['getTokenByHash'] to see the possible values for this operation
     *
     * @return PromiseInterface
     * @throws \InvalidArgumentException
     */
    public function getTokenByHashAsync($get_token_by_hash_request, string $contentType = self::contentTypes['getTokenByHash'][0])
    {
        return $this->getTokenByHashAsyncWithHttpInfo($get_token_by_hash_request, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation getTokenByHashAsyncWithHttpInfo
     *
     * Token generálása a regisztrált hash segítségével.
     *
     * @param  GetTokenByHashRequest  $get_token_by_hash_request  (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['getTokenByHash'] to see the possible values for this operation
     *
     * @return PromiseInterface
     * @throws \InvalidArgumentException
     */
    public function getTokenByHashAsyncWithHttpInfo($get_token_by_hash_request, string $contentType = self::contentTypes['getTokenByHash'][0])
    {
        $returnType = '\Omisai\Identigo\Model\GetTokenByHash200Response';
        $request = $this->getTokenByHashRequest($get_token_by_hash_request, $contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); // @codeCoverageIgnore
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders(),
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'getTokenByHash'
     *
     * @param  GetTokenByHashRequest  $get_token_by_hash_request  (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['getTokenByHash'] to see the possible values for this operation
     *
     * @return Request
     * @throws \InvalidArgumentException
     */
    public function getTokenByHashRequest($get_token_by_hash_request, string $contentType = self::contentTypes['getTokenByHash'][0])
    {

        // verify the required parameter 'get_token_by_hash_request' is set
        if ($get_token_by_hash_request === null || (is_array($get_token_by_hash_request) && count($get_token_by_hash_request) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $get_token_by_hash_request when calling getTokenByHash'
            );
        }

        $resourcePath = '/v1/request-token/';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;

        $headers = $this->headerSelector->selectHeaders(
            ['application/json'],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (isset($get_token_by_hash_request)) {
            if (stripos($headers['Content-Type'], 'application/json') !== false) {
                // if Content-Type contains "application/json", json_encode the body
                $httpBody = Utils::jsonEncode(ObjectSerializer::sanitizeForSerialization($get_token_by_hash_request));
            } else {
                $httpBody = $get_token_by_hash_request;
            }
        } elseif (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem,
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                // if Content-Type contains "application/json", json_encode the form parameters
                $httpBody = Utils::jsonEncode($formParams);
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }

        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);

        return new Request(
            'POST',
            $operationHost.$resourcePath.($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation sandboxGetTokenByHash
     *
     * SANDBOX - Token generálása a regisztrált hash segítségével - TESZT.
     *
     * @param  GetTokenByHashRequest  $get_token_by_hash_request  get_token_by_hash_request (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['sandboxGetTokenByHash'] to see the possible values for this operation
     *
     * @return GetTokenByHash200Response|ValidationError[]
     * @throws ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function sandboxGetTokenByHash($get_token_by_hash_request, string $contentType = self::contentTypes['sandboxGetTokenByHash'][0])
    {
        [$response] = $this->sandboxGetTokenByHashWithHttpInfo($get_token_by_hash_request, $contentType);

        return $response;
    }

    /**
     * Operation sandboxGetTokenByHashWithHttpInfo
     *
     * SANDBOX - Token generálása a regisztrált hash segítségével - TESZT.
     *
     * @param  GetTokenByHashRequest  $get_token_by_hash_request  (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['sandboxGetTokenByHash'] to see the possible values for this operation
     *
     * @return array of \OpenAPI\Client\Model\GetTokenByHash200Response|\OpenAPI\Client\Model\ValidationError[], HTTP status code, HTTP response headers (array of strings)
     * @throws ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function sandboxGetTokenByHashWithHttpInfo($get_token_by_hash_request, string $contentType = self::contentTypes['sandboxGetTokenByHash'][0])
    {
        $request = $this->sandboxGetTokenByHashRequest($get_token_by_hash_request, $contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();

            switch ($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        '\Omisai\Identigo\Model\GetTokenByHash200Response',
                        $request,
                        $response,
                    );
                case 422:
                    return $this->handleResponseWithDataType(
                        '\Omisai\Identigo\Model\ValidationError[]',
                        $request,
                        $response,
                    );
            }

            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                '\Omisai\Identigo\Model\GetTokenByHash200Response',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Omisai\Identigo\Model\GetTokenByHash200Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 422:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Omisai\Identigo\Model\ValidationError[]',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }

            throw $e;
        }
    }

    /**
     * Operation sandboxGetTokenByHashAsync
     *
     * SANDBOX - Token generálása a regisztrált hash segítségével - TESZT.
     *
     * @param  GetTokenByHashRequest  $get_token_by_hash_request  (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['sandboxGetTokenByHash'] to see the possible values for this operation
     *
     * @return PromiseInterface
     * @throws \InvalidArgumentException
     */
    public function sandboxGetTokenByHashAsync($get_token_by_hash_request, string $contentType = self::contentTypes['sandboxGetTokenByHash'][0])
    {
        return $this->sandboxGetTokenByHashAsyncWithHttpInfo($get_token_by_hash_request, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation sandboxGetTokenByHashAsyncWithHttpInfo
     *
     * SANDBOX - Token generálása a regisztrált hash segítségével - TESZT.
     *
     * @param  GetTokenByHashRequest  $get_token_by_hash_request  (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['sandboxGetTokenByHash'] to see the possible values for this operation
     *
     * @return PromiseInterface
     * @throws \InvalidArgumentException
     */
    public function sandboxGetTokenByHashAsyncWithHttpInfo($get_token_by_hash_request, string $contentType = self::contentTypes['sandboxGetTokenByHash'][0])
    {
        $returnType = '\Omisai\Identigo\Model\GetTokenByHash200Response';
        $request = $this->sandboxGetTokenByHashRequest($get_token_by_hash_request, $contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); // @codeCoverageIgnore
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders(),
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'sandboxGetTokenByHash'
     *
     * @param  GetTokenByHashRequest  $get_token_by_hash_request  (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['sandboxGetTokenByHash'] to see the possible values for this operation
     *
     * @return Request
     * @throws \InvalidArgumentException
     */
    public function sandboxGetTokenByHashRequest($get_token_by_hash_request, string $contentType = self::contentTypes['sandboxGetTokenByHash'][0])
    {

        // verify the required parameter 'get_token_by_hash_request' is set
        if ($get_token_by_hash_request === null || (is_array($get_token_by_hash_request) && count($get_token_by_hash_request) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $get_token_by_hash_request when calling sandboxGetTokenByHash'
            );
        }

        $resourcePath = '/v1/sandbox/request-token/';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;

        $headers = $this->headerSelector->selectHeaders(
            ['application/json'],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (isset($get_token_by_hash_request)) {
            if (stripos($headers['Content-Type'], 'application/json') !== false) {
                // if Content-Type contains "application/json", json_encode the body
                $httpBody = Utils::jsonEncode(ObjectSerializer::sanitizeForSerialization($get_token_by_hash_request));
            } else {
                $httpBody = $get_token_by_hash_request;
            }
        } elseif (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem,
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                // if Content-Type contains "application/json", json_encode the form parameters
                $httpBody = Utils::jsonEncode($formParams);
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }

        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);

        return new Request(
            'POST',
            $operationHost.$resourcePath.($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation sandboxValidateToken
     *
     * SANDBOX - connectionRequestHash validálás
     *
     * @param  string  $connection_request  connectionRequest tartalma amit a böngészőbe küldünk a felhasználónak (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['sandboxValidateToken'] to see the possible values for this operation
     *
     * @return SandboxValidateToken200Response|ValidationError[]
     * @throws ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function sandboxValidateToken($connection_request, string $contentType = self::contentTypes['sandboxValidateToken'][0])
    {
        [$response] = $this->sandboxValidateTokenWithHttpInfo($connection_request, $contentType);

        return $response;
    }

    /**
     * Operation sandboxValidateTokenWithHttpInfo
     *
     * SANDBOX - connectionRequestHash validálás
     *
     * @param  string  $connection_request  connectionRequest tartalma amit a böngészőbe küldünk a felhasználónak (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['sandboxValidateToken'] to see the possible values for this operation
     *
     * @return array of \OpenAPI\Client\Model\SandboxValidateToken200Response|\OpenAPI\Client\Model\ValidationError[], HTTP status code, HTTP response headers (array of strings)
     * @throws ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function sandboxValidateTokenWithHttpInfo($connection_request, string $contentType = self::contentTypes['sandboxValidateToken'][0])
    {
        $request = $this->sandboxValidateTokenRequest($connection_request, $contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();

            switch ($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        '\Omisai\Identigo\Model\SandboxValidateToken200Response',
                        $request,
                        $response,
                    );
                case 422:
                    return $this->handleResponseWithDataType(
                        '\Omisai\Identigo\Model\ValidationError[]',
                        $request,
                        $response,
                    );
            }

            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                '\Omisai\Identigo\Model\SandboxValidateToken200Response',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Omisai\Identigo\Model\SandboxValidateToken200Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 422:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Omisai\Identigo\Model\ValidationError[]',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }

            throw $e;
        }
    }

    /**
     * Operation sandboxValidateTokenAsync
     *
     * SANDBOX - connectionRequestHash validálás
     *
     * @param  string  $connection_request  connectionRequest tartalma amit a böngészőbe küldünk a felhasználónak (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['sandboxValidateToken'] to see the possible values for this operation
     *
     * @return PromiseInterface
     * @throws \InvalidArgumentException
     */
    public function sandboxValidateTokenAsync($connection_request, string $contentType = self::contentTypes['sandboxValidateToken'][0])
    {
        return $this->sandboxValidateTokenAsyncWithHttpInfo($connection_request, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation sandboxValidateTokenAsyncWithHttpInfo
     *
     * SANDBOX - connectionRequestHash validálás
     *
     * @param  string  $connection_request  connectionRequest tartalma amit a böngészőbe küldünk a felhasználónak (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['sandboxValidateToken'] to see the possible values for this operation
     *
     * @return PromiseInterface
     * @throws \InvalidArgumentException
     */
    public function sandboxValidateTokenAsyncWithHttpInfo($connection_request, string $contentType = self::contentTypes['sandboxValidateToken'][0])
    {
        $returnType = '\Omisai\Identigo\Model\SandboxValidateToken200Response';
        $request = $this->sandboxValidateTokenRequest($connection_request, $contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); // @codeCoverageIgnore
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders(),
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'sandboxValidateToken'
     *
     * @param  string  $connection_request  connectionRequest tartalma amit a böngészőbe küldünk a felhasználónak (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['sandboxValidateToken'] to see the possible values for this operation
     *
     * @return Request
     * @throws \InvalidArgumentException
     */
    public function sandboxValidateTokenRequest($connection_request, string $contentType = self::contentTypes['sandboxValidateToken'][0])
    {

        // verify the required parameter 'connection_request' is set
        if ($connection_request === null || (is_array($connection_request) && count($connection_request) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $connection_request when calling sandboxValidateToken'
            );
        }

        $resourcePath = '/v1/sandbox/connection-request-validate/';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;

        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $connection_request,
            'connectionRequest', // param base name
            'string', // openApiType
            'form', // style
            true, // explode
            true // required
        ) ?? []);

        $headers = $this->headerSelector->selectHeaders(
            ['application/json'],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem,
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                // if Content-Type contains "application/json", json_encode the form parameters
                $httpBody = Utils::jsonEncode($formParams);
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }

        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);

        return new Request(
            'POST',
            $operationHost.$resourcePath.($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Create http client option
     *
     * @return array of http client options
     * @throws \RuntimeException on file opening failure
     */
    protected function createHttpClientOption()
    {
        $options = [];
        if ($this->config->getDebug()) {
            $options[RequestOptions::DEBUG] = fopen($this->config->getDebugFile(), 'a');
            if (!$options[RequestOptions::DEBUG]) {
                throw new \RuntimeException('Failed to open the debug file: '.$this->config->getDebugFile());
            }
        }

        if ($this->config->getCertFile()) {
            $options[RequestOptions::CERT] = $this->config->getCertFile();
        }

        if ($this->config->getKeyFile()) {
            $options[RequestOptions::SSL_KEY] = $this->config->getKeyFile();
        }

        return $options;
    }

    private function handleResponseWithDataType(
        string $dataType,
        RequestInterface $request,
        ResponseInterface $response
    ): array {
        if ($dataType === '\SplFileObject') {
            $content = $response->getBody(); // @codeCoverageIgnore
        } else {
            $content = (string) $response->getBody();
            if ($dataType !== 'string') {
                try {
                    $content = json_decode($content, false, 512, JSON_THROW_ON_ERROR);
                } catch (\JsonException $exception) {
                    throw new ApiException(
                        sprintf(
                            'Error JSON decoding server response (%s)',
                            $request->getUri()
                        ),
                        $response->getStatusCode(),
                        $response->getHeaders(),
                        $content
                    );
                }
            }
        }

        return [
            ObjectSerializer::deserialize($content, $dataType, []),
            $response->getStatusCode(),
            $response->getHeaders(),
        ];
    }

    // @codeCoverageIgnoreStart
    private function responseWithinRangeCode(
        string $rangeCode,
        int $statusCode
    ): bool {
        $left = (int) ($rangeCode[0].'00');
        $right = (int) ($rangeCode[0].'99');

        return $statusCode >= $left && $statusCode <= $right;
    }
    // @codeCoverageIgnoreEnd
}
