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
use Omisai\Identigo\Model\Person;
use Omisai\Identigo\Model\PersonInsert;
use Omisai\Identigo\Model\PersonUpdate;
use Omisai\Identigo\Model\RemovePartnerById200Response;
use Omisai\Identigo\Model\ValidationError;
use Omisai\Identigo\ObjectSerializer;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

class SzemlyekApi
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
        'addPerson' => [
            'application/json',
            'application/xml',
            'application/x-www-form-urlencoded',
        ],
        'getPartnerPersonsById' => [
            'application/json',
        ],
        'getPartnerPersonsByIdByPerson' => [
            'application/json',
        ],
        'removePersonById' => [
            'application/json',
        ],
        'updatePartnerPersonsByIdByPerson' => [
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
     * Operation addPerson
     *
     * Ügyfélhez tartozó személy létrehozása.
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  PersonInsert  $person_insert  person_insert (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['addPerson'] to see the possible values for this operation
     *
     * @return Person|ValidationError[]
     * @throws ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function addPerson($partner_id, $person_insert, string $contentType = self::contentTypes['addPerson'][0])
    {
        [$response] = $this->addPersonWithHttpInfo($partner_id, $person_insert, $contentType);

        return $response;
    }

    /**
     * Operation addPersonWithHttpInfo
     *
     * Ügyfélhez tartozó személy létrehozása.
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  PersonInsert  $person_insert  (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['addPerson'] to see the possible values for this operation
     *
     * @return array of \OpenAPI\Client\Model\Person|\OpenAPI\Client\Model\ValidationError[], HTTP status code, HTTP response headers (array of strings)
     * @throws ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function addPersonWithHttpInfo($partner_id, $person_insert, string $contentType = self::contentTypes['addPerson'][0])
    {
        $request = $this->addPersonRequest($partner_id, $person_insert, $contentType);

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
                        '\Omisai\Identigo\Model\Person',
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
                '\Omisai\Identigo\Model\Person',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Omisai\Identigo\Model\Person',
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
     * Operation addPersonAsync
     *
     * Ügyfélhez tartozó személy létrehozása.
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  PersonInsert  $person_insert  (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['addPerson'] to see the possible values for this operation
     *
     * @return PromiseInterface
     * @throws \InvalidArgumentException
     */
    public function addPersonAsync($partner_id, $person_insert, string $contentType = self::contentTypes['addPerson'][0])
    {
        return $this->addPersonAsyncWithHttpInfo($partner_id, $person_insert, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation addPersonAsyncWithHttpInfo
     *
     * Ügyfélhez tartozó személy létrehozása.
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  PersonInsert  $person_insert  (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['addPerson'] to see the possible values for this operation
     *
     * @return PromiseInterface
     * @throws \InvalidArgumentException
     */
    public function addPersonAsyncWithHttpInfo($partner_id, $person_insert, string $contentType = self::contentTypes['addPerson'][0])
    {
        $returnType = '\Omisai\Identigo\Model\Person';
        $request = $this->addPersonRequest($partner_id, $person_insert, $contentType);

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
     * Create request for operation 'addPerson'
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  PersonInsert  $person_insert  (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['addPerson'] to see the possible values for this operation
     *
     * @return Request
     * @throws \InvalidArgumentException
     */
    public function addPersonRequest($partner_id, $person_insert, string $contentType = self::contentTypes['addPerson'][0])
    {

        // verify the required parameter 'partner_id' is set
        if ($partner_id === null || (is_array($partner_id) && count($partner_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $partner_id when calling addPerson'
            );
        }

        // verify the required parameter 'person_insert' is set
        if ($person_insert === null || (is_array($person_insert) && count($person_insert) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $person_insert when calling addPerson'
            );
        }

        $resourcePath = '/v1/partners/{partner-id}/persons';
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
        if (isset($person_insert)) {
            if (stripos($headers['Content-Type'], 'application/json') !== false) {
                // if Content-Type contains "application/json", json_encode the body
                $httpBody = Utils::jsonEncode(ObjectSerializer::sanitizeForSerialization($person_insert));
            } else {
                $httpBody = $person_insert;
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
            'POST',
            $operationHost.$resourcePath.($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation getPartnerPersonsById
     *
     * Egy ügyfélhez tartozó személyek lekérdezése.
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  string|null  $type  Az ügyfélhez kapcsolódó személy típusa. Adószámos ügyfél esetén ez lehet képviselő, tulajdonos, vagy tényleges tulajdonos. Adószám nélküli ügyfél esetében csak meghatalmazott lehet (ha van ilyen), így ebben az esetben nem választható. (optional)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['getPartnerPersonsById'] to see the possible values for this operation
     *
     * @return Person
     * @throws ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function getPartnerPersonsById($partner_id, $type = null, string $contentType = self::contentTypes['getPartnerPersonsById'][0])
    {
        [$response] = $this->getPartnerPersonsByIdWithHttpInfo($partner_id, $type, $contentType);

        return $response;
    }

    /**
     * Operation getPartnerPersonsByIdWithHttpInfo
     *
     * Egy ügyfélhez tartozó személyek lekérdezése.
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  string|null  $type  Az ügyfélhez kapcsolódó személy típusa. Adószámos ügyfél esetén ez lehet képviselő, tulajdonos, vagy tényleges tulajdonos. Adószám nélküli ügyfél esetében csak meghatalmazott lehet (ha van ilyen), így ebben az esetben nem választható. (optional)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['getPartnerPersonsById'] to see the possible values for this operation
     *
     * @return array of \OpenAPI\Client\Model\Person, HTTP status code, HTTP response headers (array of strings)
     * @throws ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function getPartnerPersonsByIdWithHttpInfo($partner_id, $type = null, string $contentType = self::contentTypes['getPartnerPersonsById'][0])
    {
        $request = $this->getPartnerPersonsByIdRequest($partner_id, $type, $contentType);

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
                        '\Omisai\Identigo\Model\Person',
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
                '\Omisai\Identigo\Model\Person',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Omisai\Identigo\Model\Person',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }

            throw $e;
        }
    }

    /**
     * Operation getPartnerPersonsByIdAsync
     *
     * Egy ügyfélhez tartozó személyek lekérdezése.
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  string|null  $type  Az ügyfélhez kapcsolódó személy típusa. Adószámos ügyfél esetén ez lehet képviselő, tulajdonos, vagy tényleges tulajdonos. Adószám nélküli ügyfél esetében csak meghatalmazott lehet (ha van ilyen), így ebben az esetben nem választható. (optional)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['getPartnerPersonsById'] to see the possible values for this operation
     *
     * @return PromiseInterface
     * @throws \InvalidArgumentException
     */
    public function getPartnerPersonsByIdAsync($partner_id, $type = null, string $contentType = self::contentTypes['getPartnerPersonsById'][0])
    {
        return $this->getPartnerPersonsByIdAsyncWithHttpInfo($partner_id, $type, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation getPartnerPersonsByIdAsyncWithHttpInfo
     *
     * Egy ügyfélhez tartozó személyek lekérdezése.
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  string|null  $type  Az ügyfélhez kapcsolódó személy típusa. Adószámos ügyfél esetén ez lehet képviselő, tulajdonos, vagy tényleges tulajdonos. Adószám nélküli ügyfél esetében csak meghatalmazott lehet (ha van ilyen), így ebben az esetben nem választható. (optional)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['getPartnerPersonsById'] to see the possible values for this operation
     *
     * @return PromiseInterface
     * @throws \InvalidArgumentException
     */
    public function getPartnerPersonsByIdAsyncWithHttpInfo($partner_id, $type = null, string $contentType = self::contentTypes['getPartnerPersonsById'][0])
    {
        $returnType = '\Omisai\Identigo\Model\Person';
        $request = $this->getPartnerPersonsByIdRequest($partner_id, $type, $contentType);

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
     * Create request for operation 'getPartnerPersonsById'
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  string|null  $type  Az ügyfélhez kapcsolódó személy típusa. Adószámos ügyfél esetén ez lehet képviselő, tulajdonos, vagy tényleges tulajdonos. Adószám nélküli ügyfél esetében csak meghatalmazott lehet (ha van ilyen), így ebben az esetben nem választható. (optional)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['getPartnerPersonsById'] to see the possible values for this operation
     *
     * @return Request
     * @throws \InvalidArgumentException
     */
    public function getPartnerPersonsByIdRequest($partner_id, $type = null, string $contentType = self::contentTypes['getPartnerPersonsById'][0])
    {

        // verify the required parameter 'partner_id' is set
        if ($partner_id === null || (is_array($partner_id) && count($partner_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $partner_id when calling getPartnerPersonsById'
            );
        }

        $resourcePath = '/v1/partners/{partner-id}/persons';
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
     * Operation getPartnerPersonsByIdByPerson
     *
     * Egy ügyfélhez tartozó személy adatainak lekérdezése.
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  string  $person_id  Személy azonosító (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['getPartnerPersonsByIdByPerson'] to see the possible values for this operation
     *
     * @return Person
     * @throws ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function getPartnerPersonsByIdByPerson($partner_id, $person_id, string $contentType = self::contentTypes['getPartnerPersonsByIdByPerson'][0])
    {
        [$response] = $this->getPartnerPersonsByIdByPersonWithHttpInfo($partner_id, $person_id, $contentType);

        return $response;
    }

    /**
     * Operation getPartnerPersonsByIdByPersonWithHttpInfo
     *
     * Egy ügyfélhez tartozó személy adatainak lekérdezése.
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  string  $person_id  Személy azonosító (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['getPartnerPersonsByIdByPerson'] to see the possible values for this operation
     *
     * @return array of \OpenAPI\Client\Model\Person, HTTP status code, HTTP response headers (array of strings)
     * @throws ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function getPartnerPersonsByIdByPersonWithHttpInfo($partner_id, $person_id, string $contentType = self::contentTypes['getPartnerPersonsByIdByPerson'][0])
    {
        $request = $this->getPartnerPersonsByIdByPersonRequest($partner_id, $person_id, $contentType);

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
                        '\Omisai\Identigo\Model\Person',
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
                '\Omisai\Identigo\Model\Person',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Omisai\Identigo\Model\Person',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }

            throw $e;
        }
    }

    /**
     * Operation getPartnerPersonsByIdByPersonAsync
     *
     * Egy ügyfélhez tartozó személy adatainak lekérdezése.
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  string  $person_id  Személy azonosító (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['getPartnerPersonsByIdByPerson'] to see the possible values for this operation
     *
     * @return PromiseInterface
     * @throws \InvalidArgumentException
     */
    public function getPartnerPersonsByIdByPersonAsync($partner_id, $person_id, string $contentType = self::contentTypes['getPartnerPersonsByIdByPerson'][0])
    {
        return $this->getPartnerPersonsByIdByPersonAsyncWithHttpInfo($partner_id, $person_id, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation getPartnerPersonsByIdByPersonAsyncWithHttpInfo
     *
     * Egy ügyfélhez tartozó személy adatainak lekérdezése.
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  string  $person_id  Személy azonosító (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['getPartnerPersonsByIdByPerson'] to see the possible values for this operation
     *
     * @return PromiseInterface
     * @throws \InvalidArgumentException
     */
    public function getPartnerPersonsByIdByPersonAsyncWithHttpInfo($partner_id, $person_id, string $contentType = self::contentTypes['getPartnerPersonsByIdByPerson'][0])
    {
        $returnType = '\Omisai\Identigo\Model\Person';
        $request = $this->getPartnerPersonsByIdByPersonRequest($partner_id, $person_id, $contentType);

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
     * Create request for operation 'getPartnerPersonsByIdByPerson'
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  string  $person_id  Személy azonosító (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['getPartnerPersonsByIdByPerson'] to see the possible values for this operation
     *
     * @return Request
     * @throws \InvalidArgumentException
     */
    public function getPartnerPersonsByIdByPersonRequest($partner_id, $person_id, string $contentType = self::contentTypes['getPartnerPersonsByIdByPerson'][0])
    {

        // verify the required parameter 'partner_id' is set
        if ($partner_id === null || (is_array($partner_id) && count($partner_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $partner_id when calling getPartnerPersonsByIdByPerson'
            );
        }

        // verify the required parameter 'person_id' is set
        if ($person_id === null || (is_array($person_id) && count($person_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $person_id when calling getPartnerPersonsByIdByPerson'
            );
        }

        $resourcePath = '/v1/partners/{partner-id}/persons/{person-id}';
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
        // path params
        if ($person_id !== null) {
            $resourcePath = str_replace(
                '{'.'person-id'.'}',
                ObjectSerializer::toPathValue($person_id),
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
     * Operation removePersonById
     *
     * Ügyfélhez tartozó személy törlése.
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  string  $person_id  Személy azonosító (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['removePersonById'] to see the possible values for this operation
     *
     * @return RemovePartnerById200Response
     * @throws ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function removePersonById($partner_id, $person_id, string $contentType = self::contentTypes['removePersonById'][0])
    {
        [$response] = $this->removePersonByIdWithHttpInfo($partner_id, $person_id, $contentType);

        return $response;
    }

    /**
     * Operation removePersonByIdWithHttpInfo
     *
     * Ügyfélhez tartozó személy törlése.
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  string  $person_id  Személy azonosító (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['removePersonById'] to see the possible values for this operation
     *
     * @return array of \OpenAPI\Client\Model\RemovePartnerById200Response, HTTP status code, HTTP response headers (array of strings)
     * @throws ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function removePersonByIdWithHttpInfo($partner_id, $person_id, string $contentType = self::contentTypes['removePersonById'][0])
    {
        $request = $this->removePersonByIdRequest($partner_id, $person_id, $contentType);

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
                        '\Omisai\Identigo\Model\RemovePartnerById200Response',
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
                '\Omisai\Identigo\Model\RemovePartnerById200Response',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Omisai\Identigo\Model\RemovePartnerById200Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }

            throw $e;
        }
    }

    /**
     * Operation removePersonByIdAsync
     *
     * Ügyfélhez tartozó személy törlése.
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  string  $person_id  Személy azonosító (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['removePersonById'] to see the possible values for this operation
     *
     * @return PromiseInterface
     * @throws \InvalidArgumentException
     */
    public function removePersonByIdAsync($partner_id, $person_id, string $contentType = self::contentTypes['removePersonById'][0])
    {
        return $this->removePersonByIdAsyncWithHttpInfo($partner_id, $person_id, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation removePersonByIdAsyncWithHttpInfo
     *
     * Ügyfélhez tartozó személy törlése.
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  string  $person_id  Személy azonosító (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['removePersonById'] to see the possible values for this operation
     *
     * @return PromiseInterface
     * @throws \InvalidArgumentException
     */
    public function removePersonByIdAsyncWithHttpInfo($partner_id, $person_id, string $contentType = self::contentTypes['removePersonById'][0])
    {
        $returnType = '\Omisai\Identigo\Model\RemovePartnerById200Response';
        $request = $this->removePersonByIdRequest($partner_id, $person_id, $contentType);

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
     * Create request for operation 'removePersonById'
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  string  $person_id  Személy azonosító (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['removePersonById'] to see the possible values for this operation
     *
     * @return Request
     * @throws \InvalidArgumentException
     */
    public function removePersonByIdRequest($partner_id, $person_id, string $contentType = self::contentTypes['removePersonById'][0])
    {

        // verify the required parameter 'partner_id' is set
        if ($partner_id === null || (is_array($partner_id) && count($partner_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $partner_id when calling removePersonById'
            );
        }

        // verify the required parameter 'person_id' is set
        if ($person_id === null || (is_array($person_id) && count($person_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $person_id when calling removePersonById'
            );
        }

        $resourcePath = '/v1/partners/{partner-id}/persons/{person-id}';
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
        // path params
        if ($person_id !== null) {
            $resourcePath = str_replace(
                '{'.'person-id'.'}',
                ObjectSerializer::toPathValue($person_id),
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
            'DELETE',
            $operationHost.$resourcePath.($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation updatePartnerPersonsByIdByPerson
     *
     * Egy ügyfélhez tartozó személy adatainak módosítása.
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  string  $person_id  Személy azonosító (required)
     * @param  PersonUpdate  $person_update  person_update (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['updatePartnerPersonsByIdByPerson'] to see the possible values for this operation
     *
     * @return Person|ValidationError[]
     * @throws ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function updatePartnerPersonsByIdByPerson($partner_id, $person_id, $person_update, string $contentType = self::contentTypes['updatePartnerPersonsByIdByPerson'][0])
    {
        [$response] = $this->updatePartnerPersonsByIdByPersonWithHttpInfo($partner_id, $person_id, $person_update, $contentType);

        return $response;
    }

    /**
     * Operation updatePartnerPersonsByIdByPersonWithHttpInfo
     *
     * Egy ügyfélhez tartozó személy adatainak módosítása.
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  string  $person_id  Személy azonosító (required)
     * @param  PersonUpdate  $person_update  (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['updatePartnerPersonsByIdByPerson'] to see the possible values for this operation
     *
     * @return array of \OpenAPI\Client\Model\Person|\OpenAPI\Client\Model\ValidationError[], HTTP status code, HTTP response headers (array of strings)
     * @throws ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function updatePartnerPersonsByIdByPersonWithHttpInfo($partner_id, $person_id, $person_update, string $contentType = self::contentTypes['updatePartnerPersonsByIdByPerson'][0])
    {
        $request = $this->updatePartnerPersonsByIdByPersonRequest($partner_id, $person_id, $person_update, $contentType);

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
                        '\Omisai\Identigo\Model\Person',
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
                '\Omisai\Identigo\Model\Person',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Omisai\Identigo\Model\Person',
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
     * Operation updatePartnerPersonsByIdByPersonAsync
     *
     * Egy ügyfélhez tartozó személy adatainak módosítása.
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  string  $person_id  Személy azonosító (required)
     * @param  PersonUpdate  $person_update  (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['updatePartnerPersonsByIdByPerson'] to see the possible values for this operation
     *
     * @return PromiseInterface
     * @throws \InvalidArgumentException
     */
    public function updatePartnerPersonsByIdByPersonAsync($partner_id, $person_id, $person_update, string $contentType = self::contentTypes['updatePartnerPersonsByIdByPerson'][0])
    {
        return $this->updatePartnerPersonsByIdByPersonAsyncWithHttpInfo($partner_id, $person_id, $person_update, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation updatePartnerPersonsByIdByPersonAsyncWithHttpInfo
     *
     * Egy ügyfélhez tartozó személy adatainak módosítása.
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  string  $person_id  Személy azonosító (required)
     * @param  PersonUpdate  $person_update  (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['updatePartnerPersonsByIdByPerson'] to see the possible values for this operation
     *
     * @return PromiseInterface
     * @throws \InvalidArgumentException
     */
    public function updatePartnerPersonsByIdByPersonAsyncWithHttpInfo($partner_id, $person_id, $person_update, string $contentType = self::contentTypes['updatePartnerPersonsByIdByPerson'][0])
    {
        $returnType = '\Omisai\Identigo\Model\Person';
        $request = $this->updatePartnerPersonsByIdByPersonRequest($partner_id, $person_id, $person_update, $contentType);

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
     * Create request for operation 'updatePartnerPersonsByIdByPerson'
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  string  $person_id  Személy azonosító (required)
     * @param  PersonUpdate  $person_update  (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['updatePartnerPersonsByIdByPerson'] to see the possible values for this operation
     *
     * @return Request
     * @throws \InvalidArgumentException
     */
    public function updatePartnerPersonsByIdByPersonRequest($partner_id, $person_id, $person_update, string $contentType = self::contentTypes['updatePartnerPersonsByIdByPerson'][0])
    {

        // verify the required parameter 'partner_id' is set
        if ($partner_id === null || (is_array($partner_id) && count($partner_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $partner_id when calling updatePartnerPersonsByIdByPerson'
            );
        }

        // verify the required parameter 'person_id' is set
        if ($person_id === null || (is_array($person_id) && count($person_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $person_id when calling updatePartnerPersonsByIdByPerson'
            );
        }

        // verify the required parameter 'person_update' is set
        if ($person_update === null || (is_array($person_update) && count($person_update) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $person_update when calling updatePartnerPersonsByIdByPerson'
            );
        }

        $resourcePath = '/v1/partners/{partner-id}/persons/{person-id}';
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
        // path params
        if ($person_id !== null) {
            $resourcePath = str_replace(
                '{'.'person-id'.'}',
                ObjectSerializer::toPathValue($person_id),
                $resourcePath
            );
        }

        $headers = $this->headerSelector->selectHeaders(
            ['application/json'],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (isset($person_update)) {
            if (stripos($headers['Content-Type'], 'application/json') !== false) {
                // if Content-Type contains "application/json", json_encode the body
                $httpBody = Utils::jsonEncode(ObjectSerializer::sanitizeForSerialization($person_update));
            } else {
                $httpBody = $person_update;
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
