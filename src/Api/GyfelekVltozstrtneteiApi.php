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
use Omisai\Identigo\Model\HistoryKit;
use Omisai\Identigo\Model\HistoryPartner;
use Omisai\Identigo\Model\HistoryRiskRate;
use Omisai\Identigo\ObjectSerializer;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

class GyfelekVltozstrtneteiApi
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
        'getHistoryKit' => [
            'application/json',
        ],
        'getHistoryPartnerData' => [
            'application/json',
        ],
        'getHistoryRiskRate' => [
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
     * Operation getHistoryKit
     *
     * Ügyfél ENSZ, EU, kiemelt közszereplői listákhoz kapcsolódó változások lekérdezése.
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  \DateTime|null  $date_from  Változások lekérése ettől a dátumtól. Ha nincs megadva, akkor alapértelmezetten az elmúlt 1 év változásait adjuk át. (optional)
     * @param  \DateTime|null  $date_to  Változások lekérése eddig a dátumig. Ha nincs megadva, akkor alapértelmezetten az elmúlt 1 év változásait adjuk át. (optional)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['getHistoryKit'] to see the possible values for this operation
     *
     * @return HistoryKit
     * @throws ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function getHistoryKit($partner_id, $date_from = null, $date_to = null, string $contentType = self::contentTypes['getHistoryKit'][0])
    {
        [$response] = $this->getHistoryKitWithHttpInfo($partner_id, $date_from, $date_to, $contentType);

        return $response;
    }

    /**
     * Operation getHistoryKitWithHttpInfo
     *
     * Ügyfél ENSZ, EU, kiemelt közszereplői listákhoz kapcsolódó változások lekérdezése.
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  \DateTime|null  $date_from  Változások lekérése ettől a dátumtól. Ha nincs megadva, akkor alapértelmezetten az elmúlt 1 év változásait adjuk át. (optional)
     * @param  \DateTime|null  $date_to  Változások lekérése eddig a dátumig. Ha nincs megadva, akkor alapértelmezetten az elmúlt 1 év változásait adjuk át. (optional)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['getHistoryKit'] to see the possible values for this operation
     *
     * @return array of \OpenAPI\Client\Model\HistoryKit, HTTP status code, HTTP response headers (array of strings)
     * @throws ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function getHistoryKitWithHttpInfo($partner_id, $date_from = null, $date_to = null, string $contentType = self::contentTypes['getHistoryKit'][0])
    {
        $request = $this->getHistoryKitRequest($partner_id, $date_from, $date_to, $contentType);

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
                        '\Omisai\Identigo\Model\HistoryKit',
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
                '\Omisai\Identigo\Model\HistoryKit',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Omisai\Identigo\Model\HistoryKit',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }

            throw $e;
        }
    }

    /**
     * Operation getHistoryKitAsync
     *
     * Ügyfél ENSZ, EU, kiemelt közszereplői listákhoz kapcsolódó változások lekérdezése.
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  \DateTime|null  $date_from  Változások lekérése ettől a dátumtól. Ha nincs megadva, akkor alapértelmezetten az elmúlt 1 év változásait adjuk át. (optional)
     * @param  \DateTime|null  $date_to  Változások lekérése eddig a dátumig. Ha nincs megadva, akkor alapértelmezetten az elmúlt 1 év változásait adjuk át. (optional)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['getHistoryKit'] to see the possible values for this operation
     *
     * @return PromiseInterface
     * @throws \InvalidArgumentException
     */
    public function getHistoryKitAsync($partner_id, $date_from = null, $date_to = null, string $contentType = self::contentTypes['getHistoryKit'][0])
    {
        return $this->getHistoryKitAsyncWithHttpInfo($partner_id, $date_from, $date_to, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation getHistoryKitAsyncWithHttpInfo
     *
     * Ügyfél ENSZ, EU, kiemelt közszereplői listákhoz kapcsolódó változások lekérdezése.
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  \DateTime|null  $date_from  Változások lekérése ettől a dátumtól. Ha nincs megadva, akkor alapértelmezetten az elmúlt 1 év változásait adjuk át. (optional)
     * @param  \DateTime|null  $date_to  Változások lekérése eddig a dátumig. Ha nincs megadva, akkor alapértelmezetten az elmúlt 1 év változásait adjuk át. (optional)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['getHistoryKit'] to see the possible values for this operation
     *
     * @return PromiseInterface
     * @throws \InvalidArgumentException
     */
    public function getHistoryKitAsyncWithHttpInfo($partner_id, $date_from = null, $date_to = null, string $contentType = self::contentTypes['getHistoryKit'][0])
    {
        $returnType = '\Omisai\Identigo\Model\HistoryKit';
        $request = $this->getHistoryKitRequest($partner_id, $date_from, $date_to, $contentType);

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
     * Create request for operation 'getHistoryKit'
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  \DateTime|null  $date_from  Változások lekérése ettől a dátumtól. Ha nincs megadva, akkor alapértelmezetten az elmúlt 1 év változásait adjuk át. (optional)
     * @param  \DateTime|null  $date_to  Változások lekérése eddig a dátumig. Ha nincs megadva, akkor alapértelmezetten az elmúlt 1 év változásait adjuk át. (optional)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['getHistoryKit'] to see the possible values for this operation
     *
     * @return Request
     * @throws \InvalidArgumentException
     */
    public function getHistoryKitRequest($partner_id, $date_from = null, $date_to = null, string $contentType = self::contentTypes['getHistoryKit'][0])
    {

        // verify the required parameter 'partner_id' is set
        if ($partner_id === null || (is_array($partner_id) && count($partner_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $partner_id when calling getHistoryKit'
            );
        }

        $resourcePath = '/v1/partners/{partner-id}/history/kit';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;

        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $date_from,
            'date-from', // param base name
            'date', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $date_to,
            'date-to', // param base name
            'date', // openApiType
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
     * Operation getHistoryPartnerData
     *
     * Ügyfél adatokhoz kapcsolódó változások lekérdezése.
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  \DateTime|null  $date_from  Változások lekérése ettől a dátumtól. Ha nincs megadva, akkor alapértelmezetten az elmúlt 1 év változásait adjuk át. (optional)
     * @param  \DateTime|null  $date_to  Változások lekérése eddig a dátumig. Ha nincs megadva, akkor alapértelmezetten az elmúlt 1 év változásait adjuk át. (optional)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['getHistoryPartnerData'] to see the possible values for this operation
     *
     * @return HistoryPartner
     * @throws ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function getHistoryPartnerData($partner_id, $date_from = null, $date_to = null, string $contentType = self::contentTypes['getHistoryPartnerData'][0])
    {
        [$response] = $this->getHistoryPartnerDataWithHttpInfo($partner_id, $date_from, $date_to, $contentType);

        return $response;
    }

    /**
     * Operation getHistoryPartnerDataWithHttpInfo
     *
     * Ügyfél adatokhoz kapcsolódó változások lekérdezése.
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  \DateTime|null  $date_from  Változások lekérése ettől a dátumtól. Ha nincs megadva, akkor alapértelmezetten az elmúlt 1 év változásait adjuk át. (optional)
     * @param  \DateTime|null  $date_to  Változások lekérése eddig a dátumig. Ha nincs megadva, akkor alapértelmezetten az elmúlt 1 év változásait adjuk át. (optional)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['getHistoryPartnerData'] to see the possible values for this operation
     *
     * @return array of \OpenAPI\Client\Model\HistoryPartner, HTTP status code, HTTP response headers (array of strings)
     * @throws ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function getHistoryPartnerDataWithHttpInfo($partner_id, $date_from = null, $date_to = null, string $contentType = self::contentTypes['getHistoryPartnerData'][0])
    {
        $request = $this->getHistoryPartnerDataRequest($partner_id, $date_from, $date_to, $contentType);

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
                        '\Omisai\Identigo\Model\HistoryPartner',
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
                '\Omisai\Identigo\Model\HistoryPartner',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Omisai\Identigo\Model\HistoryPartner',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }

            throw $e;
        }
    }

    /**
     * Operation getHistoryPartnerDataAsync
     *
     * Ügyfél adatokhoz kapcsolódó változások lekérdezése.
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  \DateTime|null  $date_from  Változások lekérése ettől a dátumtól. Ha nincs megadva, akkor alapértelmezetten az elmúlt 1 év változásait adjuk át. (optional)
     * @param  \DateTime|null  $date_to  Változások lekérése eddig a dátumig. Ha nincs megadva, akkor alapértelmezetten az elmúlt 1 év változásait adjuk át. (optional)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['getHistoryPartnerData'] to see the possible values for this operation
     *
     * @return PromiseInterface
     * @throws \InvalidArgumentException
     */
    public function getHistoryPartnerDataAsync($partner_id, $date_from = null, $date_to = null, string $contentType = self::contentTypes['getHistoryPartnerData'][0])
    {
        return $this->getHistoryPartnerDataAsyncWithHttpInfo($partner_id, $date_from, $date_to, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation getHistoryPartnerDataAsyncWithHttpInfo
     *
     * Ügyfél adatokhoz kapcsolódó változások lekérdezése.
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  \DateTime|null  $date_from  Változások lekérése ettől a dátumtól. Ha nincs megadva, akkor alapértelmezetten az elmúlt 1 év változásait adjuk át. (optional)
     * @param  \DateTime|null  $date_to  Változások lekérése eddig a dátumig. Ha nincs megadva, akkor alapértelmezetten az elmúlt 1 év változásait adjuk át. (optional)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['getHistoryPartnerData'] to see the possible values for this operation
     *
     * @return PromiseInterface
     * @throws \InvalidArgumentException
     */
    public function getHistoryPartnerDataAsyncWithHttpInfo($partner_id, $date_from = null, $date_to = null, string $contentType = self::contentTypes['getHistoryPartnerData'][0])
    {
        $returnType = '\Omisai\Identigo\Model\HistoryPartner';
        $request = $this->getHistoryPartnerDataRequest($partner_id, $date_from, $date_to, $contentType);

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
     * Create request for operation 'getHistoryPartnerData'
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  \DateTime|null  $date_from  Változások lekérése ettől a dátumtól. Ha nincs megadva, akkor alapértelmezetten az elmúlt 1 év változásait adjuk át. (optional)
     * @param  \DateTime|null  $date_to  Változások lekérése eddig a dátumig. Ha nincs megadva, akkor alapértelmezetten az elmúlt 1 év változásait adjuk át. (optional)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['getHistoryPartnerData'] to see the possible values for this operation
     *
     * @return Request
     * @throws \InvalidArgumentException
     */
    public function getHistoryPartnerDataRequest($partner_id, $date_from = null, $date_to = null, string $contentType = self::contentTypes['getHistoryPartnerData'][0])
    {

        // verify the required parameter 'partner_id' is set
        if ($partner_id === null || (is_array($partner_id) && count($partner_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $partner_id when calling getHistoryPartnerData'
            );
        }

        $resourcePath = '/v1/partners/{partner-id}/history/partner-data';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;

        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $date_from,
            'date-from', // param base name
            'date', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $date_to,
            'date-to', // param base name
            'date', // openApiType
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
     * Operation getHistoryRiskRate
     *
     * Ügyfél kockázati besorolásához kapcsolódó változások lekérdezése.
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  \DateTime|null  $date_from  Változások lekérése ettől a dátumtól. Ha nincs megadva, akkor alapértelmezetten az elmúlt 1 év változásait adjuk át. (optional)
     * @param  \DateTime|null  $date_to  Változások lekérése eddig a dátumig. Ha nincs megadva, akkor alapértelmezetten az elmúlt 1 év változásait adjuk át. (optional)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['getHistoryRiskRate'] to see the possible values for this operation
     *
     * @return HistoryRiskRate
     * @throws ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function getHistoryRiskRate($partner_id, $date_from = null, $date_to = null, string $contentType = self::contentTypes['getHistoryRiskRate'][0])
    {
        [$response] = $this->getHistoryRiskRateWithHttpInfo($partner_id, $date_from, $date_to, $contentType);

        return $response;
    }

    /**
     * Operation getHistoryRiskRateWithHttpInfo
     *
     * Ügyfél kockázati besorolásához kapcsolódó változások lekérdezése.
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  \DateTime|null  $date_from  Változások lekérése ettől a dátumtól. Ha nincs megadva, akkor alapértelmezetten az elmúlt 1 év változásait adjuk át. (optional)
     * @param  \DateTime|null  $date_to  Változások lekérése eddig a dátumig. Ha nincs megadva, akkor alapértelmezetten az elmúlt 1 év változásait adjuk át. (optional)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['getHistoryRiskRate'] to see the possible values for this operation
     *
     * @return array of \OpenAPI\Client\Model\HistoryRiskRate, HTTP status code, HTTP response headers (array of strings)
     * @throws ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function getHistoryRiskRateWithHttpInfo($partner_id, $date_from = null, $date_to = null, string $contentType = self::contentTypes['getHistoryRiskRate'][0])
    {
        $request = $this->getHistoryRiskRateRequest($partner_id, $date_from, $date_to, $contentType);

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
                        '\Omisai\Identigo\Model\HistoryRiskRate',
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
                '\Omisai\Identigo\Model\HistoryRiskRate',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Omisai\Identigo\Model\HistoryRiskRate',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }

            throw $e;
        }
    }

    /**
     * Operation getHistoryRiskRateAsync
     *
     * Ügyfél kockázati besorolásához kapcsolódó változások lekérdezése.
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  \DateTime|null  $date_from  Változások lekérése ettől a dátumtól. Ha nincs megadva, akkor alapértelmezetten az elmúlt 1 év változásait adjuk át. (optional)
     * @param  \DateTime|null  $date_to  Változások lekérése eddig a dátumig. Ha nincs megadva, akkor alapértelmezetten az elmúlt 1 év változásait adjuk át. (optional)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['getHistoryRiskRate'] to see the possible values for this operation
     *
     * @return PromiseInterface
     * @throws \InvalidArgumentException
     */
    public function getHistoryRiskRateAsync($partner_id, $date_from = null, $date_to = null, string $contentType = self::contentTypes['getHistoryRiskRate'][0])
    {
        return $this->getHistoryRiskRateAsyncWithHttpInfo($partner_id, $date_from, $date_to, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation getHistoryRiskRateAsyncWithHttpInfo
     *
     * Ügyfél kockázati besorolásához kapcsolódó változások lekérdezése.
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  \DateTime|null  $date_from  Változások lekérése ettől a dátumtól. Ha nincs megadva, akkor alapértelmezetten az elmúlt 1 év változásait adjuk át. (optional)
     * @param  \DateTime|null  $date_to  Változások lekérése eddig a dátumig. Ha nincs megadva, akkor alapértelmezetten az elmúlt 1 év változásait adjuk át. (optional)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['getHistoryRiskRate'] to see the possible values for this operation
     *
     * @return PromiseInterface
     * @throws \InvalidArgumentException
     */
    public function getHistoryRiskRateAsyncWithHttpInfo($partner_id, $date_from = null, $date_to = null, string $contentType = self::contentTypes['getHistoryRiskRate'][0])
    {
        $returnType = '\Omisai\Identigo\Model\HistoryRiskRate';
        $request = $this->getHistoryRiskRateRequest($partner_id, $date_from, $date_to, $contentType);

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
     * Create request for operation 'getHistoryRiskRate'
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  \DateTime|null  $date_from  Változások lekérése ettől a dátumtól. Ha nincs megadva, akkor alapértelmezetten az elmúlt 1 év változásait adjuk át. (optional)
     * @param  \DateTime|null  $date_to  Változások lekérése eddig a dátumig. Ha nincs megadva, akkor alapértelmezetten az elmúlt 1 év változásait adjuk át. (optional)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['getHistoryRiskRate'] to see the possible values for this operation
     *
     * @return Request
     * @throws \InvalidArgumentException
     */
    public function getHistoryRiskRateRequest($partner_id, $date_from = null, $date_to = null, string $contentType = self::contentTypes['getHistoryRiskRate'][0])
    {

        // verify the required parameter 'partner_id' is set
        if ($partner_id === null || (is_array($partner_id) && count($partner_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $partner_id when calling getHistoryRiskRate'
            );
        }

        $resourcePath = '/v1/partners/{partner-id}/history/risk-rate';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;

        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $date_from,
            'date-from', // param base name
            'date', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $date_to,
            'date-to', // param base name
            'date', // openApiType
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
