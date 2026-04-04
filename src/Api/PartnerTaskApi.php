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
use Omisai\Identigo\Model\Partner;
use Omisai\Identigo\Model\PartnerRiskUpdate;
use Omisai\Identigo\Model\PartnerTasks;
use Omisai\Identigo\Model\PartnerTtnyUpdate;
use Omisai\Identigo\Model\ValidationError;
use Omisai\Identigo\ObjectSerializer;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

class PartnerTaskApi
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
        'getPartnerTasks' => [
            'application/json',
        ],
        'getPartnerTasksById' => [
            'application/json',
        ],
        'updateParnerRisk' => [
            'application/json',
            'application/xml',
            'application/x-www-form-urlencoded',
        ],
        'updateParnerTtny' => [
            'application/json',
            'application/xml',
            'application/x-www-form-urlencoded',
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
     * Operation getPartnerTasks
     *
     * Összes teendő lekérdezése
     *
     * @param  string|null  $type  Csak jogi vagy csak természetes természetes személyek visszaadása a válaszban. (optional)
     * @param  int|null  $page  Lekérdezni kívánt oldal, oldalanként 500 találat (optional)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['getPartnerTasks'] to see the possible values for this operation
     *
     * @return PartnerTasks
     * @throws ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function getPartnerTasks($type = null, $page = null, string $contentType = self::contentTypes['getPartnerTasks'][0])
    {
        [$response] = $this->getPartnerTasksWithHttpInfo($type, $page, $contentType);

        return $response;
    }

    /**
     * Operation getPartnerTasksWithHttpInfo
     *
     * Összes teendő lekérdezése
     *
     * @param  string|null  $type  Csak jogi vagy csak természetes természetes személyek visszaadása a válaszban. (optional)
     * @param  int|null  $page  Lekérdezni kívánt oldal, oldalanként 500 találat (optional)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['getPartnerTasks'] to see the possible values for this operation
     *
     * @return array of \OpenAPI\Client\Model\PartnerTasks, HTTP status code, HTTP response headers (array of strings)
     * @throws ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function getPartnerTasksWithHttpInfo($type = null, $page = null, string $contentType = self::contentTypes['getPartnerTasks'][0])
    {
        $request = $this->getPartnerTasksRequest($type, $page, $contentType);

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
                        '\Omisai\Identigo\Model\PartnerTasks',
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
                '\Omisai\Identigo\Model\PartnerTasks',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Omisai\Identigo\Model\PartnerTasks',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }

            throw $e;
        }
    }

    /**
     * Operation getPartnerTasksAsync
     *
     * Összes teendő lekérdezése
     *
     * @param  string|null  $type  Csak jogi vagy csak természetes természetes személyek visszaadása a válaszban. (optional)
     * @param  int|null  $page  Lekérdezni kívánt oldal, oldalanként 500 találat (optional)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['getPartnerTasks'] to see the possible values for this operation
     *
     * @return PromiseInterface
     * @throws \InvalidArgumentException
     */
    public function getPartnerTasksAsync($type = null, $page = null, string $contentType = self::contentTypes['getPartnerTasks'][0])
    {
        return $this->getPartnerTasksAsyncWithHttpInfo($type, $page, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation getPartnerTasksAsyncWithHttpInfo
     *
     * Összes teendő lekérdezése
     *
     * @param  string|null  $type  Csak jogi vagy csak természetes természetes személyek visszaadása a válaszban. (optional)
     * @param  int|null  $page  Lekérdezni kívánt oldal, oldalanként 500 találat (optional)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['getPartnerTasks'] to see the possible values for this operation
     *
     * @return PromiseInterface
     * @throws \InvalidArgumentException
     */
    public function getPartnerTasksAsyncWithHttpInfo($type = null, $page = null, string $contentType = self::contentTypes['getPartnerTasks'][0])
    {
        $returnType = '\Omisai\Identigo\Model\PartnerTasks';
        $request = $this->getPartnerTasksRequest($type, $page, $contentType);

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
     * Create request for operation 'getPartnerTasks'
     *
     * @param  string|null  $type  Csak jogi vagy csak természetes természetes személyek visszaadása a válaszban. (optional)
     * @param  int|null  $page  Lekérdezni kívánt oldal, oldalanként 500 találat (optional)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['getPartnerTasks'] to see the possible values for this operation
     *
     * @return Request
     * @throws \InvalidArgumentException
     */
    public function getPartnerTasksRequest($type = null, $page = null, string $contentType = self::contentTypes['getPartnerTasks'][0])
    {

        $resourcePath = '/v1/tasks';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;

        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $type,
            'type', // param base name
            'string', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $page,
            'page', // param base name
            'integer', // openApiType
            'form', // style
            true, // explode
            false // required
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

        // this endpoint requires Bearer (JWT) authentication (access token)
        if (!empty($this->config->getAccessToken())) {
            $headers['Authorization'] = 'Bearer '.$this->config->getAccessToken();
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
            'GET',
            $operationHost.$resourcePath.($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation getPartnerTasksById
     *
     * Ügyfélhez kapcsolódó teendők lekérdezése.
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['getPartnerTasksById'] to see the possible values for this operation
     *
     * @return PartnerTasks
     * @throws ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function getPartnerTasksById($partner_id, string $contentType = self::contentTypes['getPartnerTasksById'][0])
    {
        [$response] = $this->getPartnerTasksByIdWithHttpInfo($partner_id, $contentType);

        return $response;
    }

    /**
     * Operation getPartnerTasksByIdWithHttpInfo
     *
     * Ügyfélhez kapcsolódó teendők lekérdezése.
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['getPartnerTasksById'] to see the possible values for this operation
     *
     * @return array of \OpenAPI\Client\Model\PartnerTasks, HTTP status code, HTTP response headers (array of strings)
     * @throws ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function getPartnerTasksByIdWithHttpInfo($partner_id, string $contentType = self::contentTypes['getPartnerTasksById'][0])
    {
        $request = $this->getPartnerTasksByIdRequest($partner_id, $contentType);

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
                        '\Omisai\Identigo\Model\PartnerTasks',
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
                '\Omisai\Identigo\Model\PartnerTasks',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Omisai\Identigo\Model\PartnerTasks',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }

            throw $e;
        }
    }

    /**
     * Operation getPartnerTasksByIdAsync
     *
     * Ügyfélhez kapcsolódó teendők lekérdezése.
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['getPartnerTasksById'] to see the possible values for this operation
     *
     * @return PromiseInterface
     * @throws \InvalidArgumentException
     */
    public function getPartnerTasksByIdAsync($partner_id, string $contentType = self::contentTypes['getPartnerTasksById'][0])
    {
        return $this->getPartnerTasksByIdAsyncWithHttpInfo($partner_id, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation getPartnerTasksByIdAsyncWithHttpInfo
     *
     * Ügyfélhez kapcsolódó teendők lekérdezése.
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['getPartnerTasksById'] to see the possible values for this operation
     *
     * @return PromiseInterface
     * @throws \InvalidArgumentException
     */
    public function getPartnerTasksByIdAsyncWithHttpInfo($partner_id, string $contentType = self::contentTypes['getPartnerTasksById'][0])
    {
        $returnType = '\Omisai\Identigo\Model\PartnerTasks';
        $request = $this->getPartnerTasksByIdRequest($partner_id, $contentType);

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
     * Create request for operation 'getPartnerTasksById'
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['getPartnerTasksById'] to see the possible values for this operation
     *
     * @return Request
     * @throws \InvalidArgumentException
     */
    public function getPartnerTasksByIdRequest($partner_id, string $contentType = self::contentTypes['getPartnerTasksById'][0])
    {

        // verify the required parameter 'partner_id' is set
        if ($partner_id === null || (is_array($partner_id) && count($partner_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $partner_id when calling getPartnerTasksById'
            );
        }

        $resourcePath = '/v1/tasks/{partner-id}';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;

        // path params
        if ($partner_id !== null) {
            $resourcePath = str_replace(
                '{'.'partner-id'.'}',
                ObjectSerializer::toPathValue($partner_id),
                $resourcePath
            );
        }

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

        // this endpoint requires Bearer (JWT) authentication (access token)
        if (!empty($this->config->getAccessToken())) {
            $headers['Authorization'] = 'Bearer '.$this->config->getAccessToken();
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
            'GET',
            $operationHost.$resourcePath.($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation updateParnerRisk
     *
     * Kockázati besorolás felülvizsgálata.
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  PartnerRiskUpdate  $partner_risk_update  partner_risk_update (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['updateParnerRisk'] to see the possible values for this operation
     *
     * @return Partner|ValidationError[]
     * @throws ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function updateParnerRisk($partner_id, $partner_risk_update, string $contentType = self::contentTypes['updateParnerRisk'][0])
    {
        [$response] = $this->updateParnerRiskWithHttpInfo($partner_id, $partner_risk_update, $contentType);

        return $response;
    }

    /**
     * Operation updateParnerRiskWithHttpInfo
     *
     * Kockázati besorolás felülvizsgálata.
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  PartnerRiskUpdate  $partner_risk_update  (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['updateParnerRisk'] to see the possible values for this operation
     *
     * @return array of \OpenAPI\Client\Model\Partner|\OpenAPI\Client\Model\ValidationError[], HTTP status code, HTTP response headers (array of strings)
     * @throws ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function updateParnerRiskWithHttpInfo($partner_id, $partner_risk_update, string $contentType = self::contentTypes['updateParnerRisk'][0])
    {
        $request = $this->updateParnerRiskRequest($partner_id, $partner_risk_update, $contentType);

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
                        '\Omisai\Identigo\Model\Partner',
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
                '\Omisai\Identigo\Model\Partner',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Omisai\Identigo\Model\Partner',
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
     * Operation updateParnerRiskAsync
     *
     * Kockázati besorolás felülvizsgálata.
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  PartnerRiskUpdate  $partner_risk_update  (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['updateParnerRisk'] to see the possible values for this operation
     *
     * @return PromiseInterface
     * @throws \InvalidArgumentException
     */
    public function updateParnerRiskAsync($partner_id, $partner_risk_update, string $contentType = self::contentTypes['updateParnerRisk'][0])
    {
        return $this->updateParnerRiskAsyncWithHttpInfo($partner_id, $partner_risk_update, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation updateParnerRiskAsyncWithHttpInfo
     *
     * Kockázati besorolás felülvizsgálata.
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  PartnerRiskUpdate  $partner_risk_update  (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['updateParnerRisk'] to see the possible values for this operation
     *
     * @return PromiseInterface
     * @throws \InvalidArgumentException
     */
    public function updateParnerRiskAsyncWithHttpInfo($partner_id, $partner_risk_update, string $contentType = self::contentTypes['updateParnerRisk'][0])
    {
        $returnType = '\Omisai\Identigo\Model\Partner';
        $request = $this->updateParnerRiskRequest($partner_id, $partner_risk_update, $contentType);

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
     * Create request for operation 'updateParnerRisk'
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  PartnerRiskUpdate  $partner_risk_update  (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['updateParnerRisk'] to see the possible values for this operation
     *
     * @return Request
     * @throws \InvalidArgumentException
     */
    public function updateParnerRiskRequest($partner_id, $partner_risk_update, string $contentType = self::contentTypes['updateParnerRisk'][0])
    {

        // verify the required parameter 'partner_id' is set
        if ($partner_id === null || (is_array($partner_id) && count($partner_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $partner_id when calling updateParnerRisk'
            );
        }

        // verify the required parameter 'partner_risk_update' is set
        if ($partner_risk_update === null || (is_array($partner_risk_update) && count($partner_risk_update) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $partner_risk_update when calling updateParnerRisk'
            );
        }

        $resourcePath = '/v1/partners/{partner-id}/risk-rate';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;

        // path params
        if ($partner_id !== null) {
            $resourcePath = str_replace(
                '{'.'partner-id'.'}',
                ObjectSerializer::toPathValue($partner_id),
                $resourcePath
            );
        }

        $headers = $this->headerSelector->selectHeaders(
            ['application/json', 'application/xml'],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (isset($partner_risk_update)) {
            if (stripos($headers['Content-Type'], 'application/json') !== false) {
                // if Content-Type contains "application/json", json_encode the body
                $httpBody = Utils::jsonEncode(ObjectSerializer::sanitizeForSerialization($partner_risk_update));
            } else {
                $httpBody = $partner_risk_update;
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

        // this endpoint requires Bearer (JWT) authentication (access token)
        if (!empty($this->config->getAccessToken())) {
            $headers['Authorization'] = 'Bearer '.$this->config->getAccessToken();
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
            'PUT',
            $operationHost.$resourcePath.($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation updateParnerTtny
     *
     * TTNY ellenőrzés felülvizsgálata
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  PartnerTtnyUpdate  $partner_ttny_update  partner_ttny_update (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['updateParnerTtny'] to see the possible values for this operation
     *
     * @return Partner|ValidationError[]
     * @throws ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function updateParnerTtny($partner_id, $partner_ttny_update, string $contentType = self::contentTypes['updateParnerTtny'][0])
    {
        [$response] = $this->updateParnerTtnyWithHttpInfo($partner_id, $partner_ttny_update, $contentType);

        return $response;
    }

    /**
     * Operation updateParnerTtnyWithHttpInfo
     *
     * TTNY ellenőrzés felülvizsgálata
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  PartnerTtnyUpdate  $partner_ttny_update  (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['updateParnerTtny'] to see the possible values for this operation
     *
     * @return array of \OpenAPI\Client\Model\Partner|\OpenAPI\Client\Model\ValidationError[], HTTP status code, HTTP response headers (array of strings)
     * @throws ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function updateParnerTtnyWithHttpInfo($partner_id, $partner_ttny_update, string $contentType = self::contentTypes['updateParnerTtny'][0])
    {
        $request = $this->updateParnerTtnyRequest($partner_id, $partner_ttny_update, $contentType);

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
                        '\Omisai\Identigo\Model\Partner',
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
                '\Omisai\Identigo\Model\Partner',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Omisai\Identigo\Model\Partner',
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
     * Operation updateParnerTtnyAsync
     *
     * TTNY ellenőrzés felülvizsgálata
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  PartnerTtnyUpdate  $partner_ttny_update  (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['updateParnerTtny'] to see the possible values for this operation
     *
     * @return PromiseInterface
     * @throws \InvalidArgumentException
     */
    public function updateParnerTtnyAsync($partner_id, $partner_ttny_update, string $contentType = self::contentTypes['updateParnerTtny'][0])
    {
        return $this->updateParnerTtnyAsyncWithHttpInfo($partner_id, $partner_ttny_update, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation updateParnerTtnyAsyncWithHttpInfo
     *
     * TTNY ellenőrzés felülvizsgálata
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  PartnerTtnyUpdate  $partner_ttny_update  (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['updateParnerTtny'] to see the possible values for this operation
     *
     * @return PromiseInterface
     * @throws \InvalidArgumentException
     */
    public function updateParnerTtnyAsyncWithHttpInfo($partner_id, $partner_ttny_update, string $contentType = self::contentTypes['updateParnerTtny'][0])
    {
        $returnType = '\Omisai\Identigo\Model\Partner';
        $request = $this->updateParnerTtnyRequest($partner_id, $partner_ttny_update, $contentType);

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
     * Create request for operation 'updateParnerTtny'
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  PartnerTtnyUpdate  $partner_ttny_update  (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['updateParnerTtny'] to see the possible values for this operation
     *
     * @return Request
     * @throws \InvalidArgumentException
     */
    public function updateParnerTtnyRequest($partner_id, $partner_ttny_update, string $contentType = self::contentTypes['updateParnerTtny'][0])
    {

        // verify the required parameter 'partner_id' is set
        if ($partner_id === null || (is_array($partner_id) && count($partner_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $partner_id when calling updateParnerTtny'
            );
        }

        // verify the required parameter 'partner_ttny_update' is set
        if ($partner_ttny_update === null || (is_array($partner_ttny_update) && count($partner_ttny_update) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $partner_ttny_update when calling updateParnerTtny'
            );
        }

        $resourcePath = '/v1/partners/{partner-id}/ttny';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;

        // path params
        if ($partner_id !== null) {
            $resourcePath = str_replace(
                '{'.'partner-id'.'}',
                ObjectSerializer::toPathValue($partner_id),
                $resourcePath
            );
        }

        $headers = $this->headerSelector->selectHeaders(
            ['application/json', 'application/xml'],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (isset($partner_ttny_update)) {
            if (stripos($headers['Content-Type'], 'application/json') !== false) {
                // if Content-Type contains "application/json", json_encode the body
                $httpBody = Utils::jsonEncode(ObjectSerializer::sanitizeForSerialization($partner_ttny_update));
            } else {
                $httpBody = $partner_ttny_update;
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

        // this endpoint requires Bearer (JWT) authentication (access token)
        if (!empty($this->config->getAccessToken())) {
            $headers['Authorization'] = 'Bearer '.$this->config->getAccessToken();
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
            'PUT',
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
