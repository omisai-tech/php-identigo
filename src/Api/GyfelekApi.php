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
use Omisai\Identigo\Model\Checksum;
use Omisai\Identigo\Model\Partner;
use Omisai\Identigo\Model\PartnerInsert;
use Omisai\Identigo\Model\PartnerUpdate;
use Omisai\Identigo\Model\RemovePartnerById200Response;
use Omisai\Identigo\Model\ValidationError;
use Omisai\Identigo\ObjectSerializer;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

class GyfelekApi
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
        'getPartnerChecksum' => [
            'application/json',
        ],
        'getPartners' => [
            'application/json',
        ],
        'getPartnersById' => [
            'application/json',
        ],
        'insertPartner' => [
            'application/json',
            'application/xml',
            'application/x-www-form-urlencoded',
        ],
        'modifyPartner' => [
            'application/json',
            'application/xml',
            'application/x-www-form-urlencoded',
        ],
        'removePartnerById' => [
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
     * Operation getPartnerChecksum
     *
     * Ügyfél checksum lekérdezések a megadott időintervallumok között. Amennyiben nincsen megadva kezdő és vég dátum, az intervallum tegnap-ma lesz.
     *
     * @param  string|null  $filter  A keresés milyen típusokra térjen ki. Csak a törölt, módosított vagy hozzáadott ügyfelekkel tér vissza. Szűrő nélkül mind a 3 típusra érvényes lesz a keresés. (optional)
     * @param  string|null  $start  Keresés ettől a dátumtól (a megadott dátum is beletartozik a keresésbe). Ha nincs megadva az érték akkor a tegnapi nap lesz az alapértelmezett dátum. (optional)
     * @param  string|null  $end  Keresés eddig a dátumig (a megadott dátum is beletartozik a keresésbe). Ha nincs megadva az érték akkor a mai nap lesz az alapértelmezett dátum. (optional)
     * @param  int|null  $page  Lekérdezni kívánt oldal, oldalanként 1000 találat (optional)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['getPartnerChecksum'] to see the possible values for this operation
     *
     * @return Checksum|ValidationError[]
     * @throws ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function getPartnerChecksum($filter = null, $start = null, $end = null, $page = null, string $contentType = self::contentTypes['getPartnerChecksum'][0])
    {
        [$response] = $this->getPartnerChecksumWithHttpInfo($filter, $start, $end, $page, $contentType);

        return $response;
    }

    /**
     * Operation getPartnerChecksumWithHttpInfo
     *
     * Ügyfél checksum lekérdezések a megadott időintervallumok között. Amennyiben nincsen megadva kezdő és vég dátum, az intervallum tegnap-ma lesz.
     *
     * @param  string|null  $filter  A keresés milyen típusokra térjen ki. Csak a törölt, módosított vagy hozzáadott ügyfelekkel tér vissza. Szűrő nélkül mind a 3 típusra érvényes lesz a keresés. (optional)
     * @param  string|null  $start  Keresés ettől a dátumtól (a megadott dátum is beletartozik a keresésbe). Ha nincs megadva az érték akkor a tegnapi nap lesz az alapértelmezett dátum. (optional)
     * @param  string|null  $end  Keresés eddig a dátumig (a megadott dátum is beletartozik a keresésbe). Ha nincs megadva az érték akkor a mai nap lesz az alapértelmezett dátum. (optional)
     * @param  int|null  $page  Lekérdezni kívánt oldal, oldalanként 1000 találat (optional)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['getPartnerChecksum'] to see the possible values for this operation
     *
     * @return array of \OpenAPI\Client\Model\Checksum|\OpenAPI\Client\Model\ValidationError[], HTTP status code, HTTP response headers (array of strings)
     * @throws ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function getPartnerChecksumWithHttpInfo($filter = null, $start = null, $end = null, $page = null, string $contentType = self::contentTypes['getPartnerChecksum'][0])
    {
        $request = $this->getPartnerChecksumRequest($filter, $start, $end, $page, $contentType);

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
                        '\Omisai\Identigo\Model\Checksum',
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
                '\Omisai\Identigo\Model\Checksum',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Omisai\Identigo\Model\Checksum',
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
     * Operation getPartnerChecksumAsync
     *
     * Ügyfél checksum lekérdezések a megadott időintervallumok között. Amennyiben nincsen megadva kezdő és vég dátum, az intervallum tegnap-ma lesz.
     *
     * @param  string|null  $filter  A keresés milyen típusokra térjen ki. Csak a törölt, módosított vagy hozzáadott ügyfelekkel tér vissza. Szűrő nélkül mind a 3 típusra érvényes lesz a keresés. (optional)
     * @param  string|null  $start  Keresés ettől a dátumtól (a megadott dátum is beletartozik a keresésbe). Ha nincs megadva az érték akkor a tegnapi nap lesz az alapértelmezett dátum. (optional)
     * @param  string|null  $end  Keresés eddig a dátumig (a megadott dátum is beletartozik a keresésbe). Ha nincs megadva az érték akkor a mai nap lesz az alapértelmezett dátum. (optional)
     * @param  int|null  $page  Lekérdezni kívánt oldal, oldalanként 1000 találat (optional)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['getPartnerChecksum'] to see the possible values for this operation
     *
     * @return PromiseInterface
     * @throws \InvalidArgumentException
     */
    public function getPartnerChecksumAsync($filter = null, $start = null, $end = null, $page = null, string $contentType = self::contentTypes['getPartnerChecksum'][0])
    {
        return $this->getPartnerChecksumAsyncWithHttpInfo($filter, $start, $end, $page, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation getPartnerChecksumAsyncWithHttpInfo
     *
     * Ügyfél checksum lekérdezések a megadott időintervallumok között. Amennyiben nincsen megadva kezdő és vég dátum, az intervallum tegnap-ma lesz.
     *
     * @param  string|null  $filter  A keresés milyen típusokra térjen ki. Csak a törölt, módosított vagy hozzáadott ügyfelekkel tér vissza. Szűrő nélkül mind a 3 típusra érvényes lesz a keresés. (optional)
     * @param  string|null  $start  Keresés ettől a dátumtól (a megadott dátum is beletartozik a keresésbe). Ha nincs megadva az érték akkor a tegnapi nap lesz az alapértelmezett dátum. (optional)
     * @param  string|null  $end  Keresés eddig a dátumig (a megadott dátum is beletartozik a keresésbe). Ha nincs megadva az érték akkor a mai nap lesz az alapértelmezett dátum. (optional)
     * @param  int|null  $page  Lekérdezni kívánt oldal, oldalanként 1000 találat (optional)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['getPartnerChecksum'] to see the possible values for this operation
     *
     * @return PromiseInterface
     * @throws \InvalidArgumentException
     */
    public function getPartnerChecksumAsyncWithHttpInfo($filter = null, $start = null, $end = null, $page = null, string $contentType = self::contentTypes['getPartnerChecksum'][0])
    {
        $returnType = '\Omisai\Identigo\Model\Checksum';
        $request = $this->getPartnerChecksumRequest($filter, $start, $end, $page, $contentType);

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
     * Create request for operation 'getPartnerChecksum'
     *
     * @param  string|null  $filter  A keresés milyen típusokra térjen ki. Csak a törölt, módosított vagy hozzáadott ügyfelekkel tér vissza. Szűrő nélkül mind a 3 típusra érvényes lesz a keresés. (optional)
     * @param  string|null  $start  Keresés ettől a dátumtól (a megadott dátum is beletartozik a keresésbe). Ha nincs megadva az érték akkor a tegnapi nap lesz az alapértelmezett dátum. (optional)
     * @param  string|null  $end  Keresés eddig a dátumig (a megadott dátum is beletartozik a keresésbe). Ha nincs megadva az érték akkor a mai nap lesz az alapértelmezett dátum. (optional)
     * @param  int|null  $page  Lekérdezni kívánt oldal, oldalanként 1000 találat (optional)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['getPartnerChecksum'] to see the possible values for this operation
     *
     * @return Request
     * @throws \InvalidArgumentException
     */
    public function getPartnerChecksumRequest($filter = null, $start = null, $end = null, $page = null, string $contentType = self::contentTypes['getPartnerChecksum'][0])
    {

        $resourcePath = '/v1/partners/changes';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;

        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $filter,
            'filter', // param base name
            'string', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $start,
            'start', // param base name
            'string', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $end,
            'end', // param base name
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
     * Operation getPartners
     *
     * Ügyféllista lekérdezése
     *
     * @param  bool|null  $with_persons  A paraméter true értéke esetén a kapcsolódó személyek és adataik is benne lesznek a válaszban (adószámos ügyfél esetén képviselő / tulajdonos / tényleges tulajdonos, adószám nélküli ügyfél esetén meghatalmazott - ha van ilyen). (optional)
     * @param  string|null  $type  Csak jogi vagy csak természetes természetes személyek visszaadása a válaszban. (optional)
     * @param  string|null  $status  Szerződés állapota. (optional)
     * @param  string|null  $order  Találati lista rendezése. (optional)
     * @param  int|null  $page  Lekérdezni kívánt oldal, oldalanként 500 találat. (optional)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['getPartners'] to see the possible values for this operation
     *
     * @return Partner
     * @throws ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function getPartners($with_persons = null, $type = null, $status = null, $order = null, $page = null, string $contentType = self::contentTypes['getPartners'][0])
    {
        [$response] = $this->getPartnersWithHttpInfo($with_persons, $type, $status, $order, $page, $contentType);

        return $response;
    }

    /**
     * Operation getPartnersWithHttpInfo
     *
     * Ügyféllista lekérdezése
     *
     * @param  bool|null  $with_persons  A paraméter true értéke esetén a kapcsolódó személyek és adataik is benne lesznek a válaszban (adószámos ügyfél esetén képviselő / tulajdonos / tényleges tulajdonos, adószám nélküli ügyfél esetén meghatalmazott - ha van ilyen). (optional)
     * @param  string|null  $type  Csak jogi vagy csak természetes természetes személyek visszaadása a válaszban. (optional)
     * @param  string|null  $status  Szerződés állapota. (optional)
     * @param  string|null  $order  Találati lista rendezése. (optional)
     * @param  int|null  $page  Lekérdezni kívánt oldal, oldalanként 500 találat. (optional)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['getPartners'] to see the possible values for this operation
     *
     * @return array of \OpenAPI\Client\Model\Partner, HTTP status code, HTTP response headers (array of strings)
     * @throws ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function getPartnersWithHttpInfo($with_persons = null, $type = null, $status = null, $order = null, $page = null, string $contentType = self::contentTypes['getPartners'][0])
    {
        $request = $this->getPartnersRequest($with_persons, $type, $status, $order, $page, $contentType);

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
            }

            throw $e;
        }
    }

    /**
     * Operation getPartnersAsync
     *
     * Ügyféllista lekérdezése
     *
     * @param  bool|null  $with_persons  A paraméter true értéke esetén a kapcsolódó személyek és adataik is benne lesznek a válaszban (adószámos ügyfél esetén képviselő / tulajdonos / tényleges tulajdonos, adószám nélküli ügyfél esetén meghatalmazott - ha van ilyen). (optional)
     * @param  string|null  $type  Csak jogi vagy csak természetes természetes személyek visszaadása a válaszban. (optional)
     * @param  string|null  $status  Szerződés állapota. (optional)
     * @param  string|null  $order  Találati lista rendezése. (optional)
     * @param  int|null  $page  Lekérdezni kívánt oldal, oldalanként 500 találat. (optional)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['getPartners'] to see the possible values for this operation
     *
     * @return PromiseInterface
     * @throws \InvalidArgumentException
     */
    public function getPartnersAsync($with_persons = null, $type = null, $status = null, $order = null, $page = null, string $contentType = self::contentTypes['getPartners'][0])
    {
        return $this->getPartnersAsyncWithHttpInfo($with_persons, $type, $status, $order, $page, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation getPartnersAsyncWithHttpInfo
     *
     * Ügyféllista lekérdezése
     *
     * @param  bool|null  $with_persons  A paraméter true értéke esetén a kapcsolódó személyek és adataik is benne lesznek a válaszban (adószámos ügyfél esetén képviselő / tulajdonos / tényleges tulajdonos, adószám nélküli ügyfél esetén meghatalmazott - ha van ilyen). (optional)
     * @param  string|null  $type  Csak jogi vagy csak természetes természetes személyek visszaadása a válaszban. (optional)
     * @param  string|null  $status  Szerződés állapota. (optional)
     * @param  string|null  $order  Találati lista rendezése. (optional)
     * @param  int|null  $page  Lekérdezni kívánt oldal, oldalanként 500 találat. (optional)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['getPartners'] to see the possible values for this operation
     *
     * @return PromiseInterface
     * @throws \InvalidArgumentException
     */
    public function getPartnersAsyncWithHttpInfo($with_persons = null, $type = null, $status = null, $order = null, $page = null, string $contentType = self::contentTypes['getPartners'][0])
    {
        $returnType = '\Omisai\Identigo\Model\Partner';
        $request = $this->getPartnersRequest($with_persons, $type, $status, $order, $page, $contentType);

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
     * Create request for operation 'getPartners'
     *
     * @param  bool|null  $with_persons  A paraméter true értéke esetén a kapcsolódó személyek és adataik is benne lesznek a válaszban (adószámos ügyfél esetén képviselő / tulajdonos / tényleges tulajdonos, adószám nélküli ügyfél esetén meghatalmazott - ha van ilyen). (optional)
     * @param  string|null  $type  Csak jogi vagy csak természetes természetes személyek visszaadása a válaszban. (optional)
     * @param  string|null  $status  Szerződés állapota. (optional)
     * @param  string|null  $order  Találati lista rendezése. (optional)
     * @param  int|null  $page  Lekérdezni kívánt oldal, oldalanként 500 találat. (optional)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['getPartners'] to see the possible values for this operation
     *
     * @return Request
     * @throws \InvalidArgumentException
     */
    public function getPartnersRequest($with_persons = null, $type = null, $status = null, $order = null, $page = null, string $contentType = self::contentTypes['getPartners'][0])
    {

        $resourcePath = '/v1/partners';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;

        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $with_persons,
            'withPersons', // param base name
            'boolean', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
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
            $status,
            'status', // param base name
            'string', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $order,
            'order', // param base name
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
     * Operation getPartnersById
     *
     * Ügyfél adatainak lekérdezése.
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  bool|null  $with_persons  A paraméter true értéke esetén a kapcsolódó személyek és adataik is benne lesznek a válaszban (adószámos ügyfél esetén képviselő / tulajdonos / tényleges tulajdonos, adószám nélküli ügyfél meghatalmazott - ha van ilyen). (optional)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['getPartnersById'] to see the possible values for this operation
     *
     * @return Partner
     * @throws ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function getPartnersById($partner_id, $with_persons = null, string $contentType = self::contentTypes['getPartnersById'][0])
    {
        [$response] = $this->getPartnersByIdWithHttpInfo($partner_id, $with_persons, $contentType);

        return $response;
    }

    /**
     * Operation getPartnersByIdWithHttpInfo
     *
     * Ügyfél adatainak lekérdezése.
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  bool|null  $with_persons  A paraméter true értéke esetén a kapcsolódó személyek és adataik is benne lesznek a válaszban (adószámos ügyfél esetén képviselő / tulajdonos / tényleges tulajdonos, adószám nélküli ügyfél meghatalmazott - ha van ilyen). (optional)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['getPartnersById'] to see the possible values for this operation
     *
     * @return array of \OpenAPI\Client\Model\Partner, HTTP status code, HTTP response headers (array of strings)
     * @throws ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function getPartnersByIdWithHttpInfo($partner_id, $with_persons = null, string $contentType = self::contentTypes['getPartnersById'][0])
    {
        $request = $this->getPartnersByIdRequest($partner_id, $with_persons, $contentType);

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
            }

            throw $e;
        }
    }

    /**
     * Operation getPartnersByIdAsync
     *
     * Ügyfél adatainak lekérdezése.
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  bool|null  $with_persons  A paraméter true értéke esetén a kapcsolódó személyek és adataik is benne lesznek a válaszban (adószámos ügyfél esetén képviselő / tulajdonos / tényleges tulajdonos, adószám nélküli ügyfél meghatalmazott - ha van ilyen). (optional)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['getPartnersById'] to see the possible values for this operation
     *
     * @return PromiseInterface
     * @throws \InvalidArgumentException
     */
    public function getPartnersByIdAsync($partner_id, $with_persons = null, string $contentType = self::contentTypes['getPartnersById'][0])
    {
        return $this->getPartnersByIdAsyncWithHttpInfo($partner_id, $with_persons, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation getPartnersByIdAsyncWithHttpInfo
     *
     * Ügyfél adatainak lekérdezése.
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  bool|null  $with_persons  A paraméter true értéke esetén a kapcsolódó személyek és adataik is benne lesznek a válaszban (adószámos ügyfél esetén képviselő / tulajdonos / tényleges tulajdonos, adószám nélküli ügyfél meghatalmazott - ha van ilyen). (optional)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['getPartnersById'] to see the possible values for this operation
     *
     * @return PromiseInterface
     * @throws \InvalidArgumentException
     */
    public function getPartnersByIdAsyncWithHttpInfo($partner_id, $with_persons = null, string $contentType = self::contentTypes['getPartnersById'][0])
    {
        $returnType = '\Omisai\Identigo\Model\Partner';
        $request = $this->getPartnersByIdRequest($partner_id, $with_persons, $contentType);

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
     * Create request for operation 'getPartnersById'
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  bool|null  $with_persons  A paraméter true értéke esetén a kapcsolódó személyek és adataik is benne lesznek a válaszban (adószámos ügyfél esetén képviselő / tulajdonos / tényleges tulajdonos, adószám nélküli ügyfél meghatalmazott - ha van ilyen). (optional)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['getPartnersById'] to see the possible values for this operation
     *
     * @return Request
     * @throws \InvalidArgumentException
     */
    public function getPartnersByIdRequest($partner_id, $with_persons = null, string $contentType = self::contentTypes['getPartnersById'][0])
    {

        // verify the required parameter 'partner_id' is set
        if ($partner_id === null || (is_array($partner_id) && count($partner_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $partner_id when calling getPartnersById'
            );
        }

        $resourcePath = '/v1/partners/{partner-id}';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;

        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $with_persons,
            'withPersons', // param base name
            'boolean', // openApiType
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
     * Operation insertPartner
     *
     * Ügyfél létrehozása
     *
     * @param  PartnerInsert  $partner_insert  partner_insert (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['insertPartner'] to see the possible values for this operation
     *
     * @return Partner|ValidationError[]
     * @throws ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function insertPartner($partner_insert, string $contentType = self::contentTypes['insertPartner'][0])
    {
        [$response] = $this->insertPartnerWithHttpInfo($partner_insert, $contentType);

        return $response;
    }

    /**
     * Operation insertPartnerWithHttpInfo
     *
     * Ügyfél létrehozása
     *
     * @param  PartnerInsert  $partner_insert  (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['insertPartner'] to see the possible values for this operation
     *
     * @return array of \OpenAPI\Client\Model\Partner|\OpenAPI\Client\Model\ValidationError[], HTTP status code, HTTP response headers (array of strings)
     * @throws ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function insertPartnerWithHttpInfo($partner_insert, string $contentType = self::contentTypes['insertPartner'][0])
    {
        $request = $this->insertPartnerRequest($partner_insert, $contentType);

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
     * Operation insertPartnerAsync
     *
     * Ügyfél létrehozása
     *
     * @param  PartnerInsert  $partner_insert  (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['insertPartner'] to see the possible values for this operation
     *
     * @return PromiseInterface
     * @throws \InvalidArgumentException
     */
    public function insertPartnerAsync($partner_insert, string $contentType = self::contentTypes['insertPartner'][0])
    {
        return $this->insertPartnerAsyncWithHttpInfo($partner_insert, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation insertPartnerAsyncWithHttpInfo
     *
     * Ügyfél létrehozása
     *
     * @param  PartnerInsert  $partner_insert  (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['insertPartner'] to see the possible values for this operation
     *
     * @return PromiseInterface
     * @throws \InvalidArgumentException
     */
    public function insertPartnerAsyncWithHttpInfo($partner_insert, string $contentType = self::contentTypes['insertPartner'][0])
    {
        $returnType = '\Omisai\Identigo\Model\Partner';
        $request = $this->insertPartnerRequest($partner_insert, $contentType);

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
     * Create request for operation 'insertPartner'
     *
     * @param  PartnerInsert  $partner_insert  (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['insertPartner'] to see the possible values for this operation
     *
     * @return Request
     * @throws \InvalidArgumentException
     */
    public function insertPartnerRequest($partner_insert, string $contentType = self::contentTypes['insertPartner'][0])
    {

        // verify the required parameter 'partner_insert' is set
        if ($partner_insert === null || (is_array($partner_insert) && count($partner_insert) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $partner_insert when calling insertPartner'
            );
        }

        $resourcePath = '/v1/partners';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;

        $headers = $this->headerSelector->selectHeaders(
            ['application/json', 'application/xml'],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (isset($partner_insert)) {
            if (stripos($headers['Content-Type'], 'application/json') !== false) {
                // if Content-Type contains "application/json", json_encode the body
                $httpBody = Utils::jsonEncode(ObjectSerializer::sanitizeForSerialization($partner_insert));
            } else {
                $httpBody = $partner_insert;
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
     * Operation modifyPartner
     *
     * Ügyfél módosítása
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  PartnerUpdate  $partner_update  partner_update (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['modifyPartner'] to see the possible values for this operation
     *
     * @return Partner|ValidationError[]
     * @throws ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function modifyPartner($partner_id, $partner_update, string $contentType = self::contentTypes['modifyPartner'][0])
    {
        [$response] = $this->modifyPartnerWithHttpInfo($partner_id, $partner_update, $contentType);

        return $response;
    }

    /**
     * Operation modifyPartnerWithHttpInfo
     *
     * Ügyfél módosítása
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  PartnerUpdate  $partner_update  (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['modifyPartner'] to see the possible values for this operation
     *
     * @return array of \OpenAPI\Client\Model\Partner|\OpenAPI\Client\Model\ValidationError[], HTTP status code, HTTP response headers (array of strings)
     * @throws ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function modifyPartnerWithHttpInfo($partner_id, $partner_update, string $contentType = self::contentTypes['modifyPartner'][0])
    {
        $request = $this->modifyPartnerRequest($partner_id, $partner_update, $contentType);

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
     * Operation modifyPartnerAsync
     *
     * Ügyfél módosítása
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  PartnerUpdate  $partner_update  (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['modifyPartner'] to see the possible values for this operation
     *
     * @return PromiseInterface
     * @throws \InvalidArgumentException
     */
    public function modifyPartnerAsync($partner_id, $partner_update, string $contentType = self::contentTypes['modifyPartner'][0])
    {
        return $this->modifyPartnerAsyncWithHttpInfo($partner_id, $partner_update, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation modifyPartnerAsyncWithHttpInfo
     *
     * Ügyfél módosítása
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  PartnerUpdate  $partner_update  (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['modifyPartner'] to see the possible values for this operation
     *
     * @return PromiseInterface
     * @throws \InvalidArgumentException
     */
    public function modifyPartnerAsyncWithHttpInfo($partner_id, $partner_update, string $contentType = self::contentTypes['modifyPartner'][0])
    {
        $returnType = '\Omisai\Identigo\Model\Partner';
        $request = $this->modifyPartnerRequest($partner_id, $partner_update, $contentType);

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
     * Create request for operation 'modifyPartner'
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  PartnerUpdate  $partner_update  (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['modifyPartner'] to see the possible values for this operation
     *
     * @return Request
     * @throws \InvalidArgumentException
     */
    public function modifyPartnerRequest($partner_id, $partner_update, string $contentType = self::contentTypes['modifyPartner'][0])
    {

        // verify the required parameter 'partner_id' is set
        if ($partner_id === null || (is_array($partner_id) && count($partner_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $partner_id when calling modifyPartner'
            );
        }

        // verify the required parameter 'partner_update' is set
        if ($partner_update === null || (is_array($partner_update) && count($partner_update) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $partner_update when calling modifyPartner'
            );
        }

        $resourcePath = '/v1/partners/{partner-id}';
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
        if (isset($partner_update)) {
            if (stripos($headers['Content-Type'], 'application/json') !== false) {
                // if Content-Type contains "application/json", json_encode the body
                $httpBody = Utils::jsonEncode(ObjectSerializer::sanitizeForSerialization($partner_update));
            } else {
                $httpBody = $partner_update;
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
     * Operation removePartnerById
     *
     * Ügyfél és az adatok törlése, feltöltött dokumentumok és logok.
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['removePartnerById'] to see the possible values for this operation
     *
     * @return RemovePartnerById200Response
     * @throws ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function removePartnerById($partner_id, string $contentType = self::contentTypes['removePartnerById'][0])
    {
        [$response] = $this->removePartnerByIdWithHttpInfo($partner_id, $contentType);

        return $response;
    }

    /**
     * Operation removePartnerByIdWithHttpInfo
     *
     * Ügyfél és az adatok törlése, feltöltött dokumentumok és logok.
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['removePartnerById'] to see the possible values for this operation
     *
     * @return array of \OpenAPI\Client\Model\RemovePartnerById200Response, HTTP status code, HTTP response headers (array of strings)
     * @throws ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function removePartnerByIdWithHttpInfo($partner_id, string $contentType = self::contentTypes['removePartnerById'][0])
    {
        $request = $this->removePartnerByIdRequest($partner_id, $contentType);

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
     * Operation removePartnerByIdAsync
     *
     * Ügyfél és az adatok törlése, feltöltött dokumentumok és logok.
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['removePartnerById'] to see the possible values for this operation
     *
     * @return PromiseInterface
     * @throws \InvalidArgumentException
     */
    public function removePartnerByIdAsync($partner_id, string $contentType = self::contentTypes['removePartnerById'][0])
    {
        return $this->removePartnerByIdAsyncWithHttpInfo($partner_id, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation removePartnerByIdAsyncWithHttpInfo
     *
     * Ügyfél és az adatok törlése, feltöltött dokumentumok és logok.
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['removePartnerById'] to see the possible values for this operation
     *
     * @return PromiseInterface
     * @throws \InvalidArgumentException
     */
    public function removePartnerByIdAsyncWithHttpInfo($partner_id, string $contentType = self::contentTypes['removePartnerById'][0])
    {
        $returnType = '\Omisai\Identigo\Model\RemovePartnerById200Response';
        $request = $this->removePartnerByIdRequest($partner_id, $contentType);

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
     * Create request for operation 'removePartnerById'
     *
     * @param  string  $partner_id  Ügyfél azonosító (required)
     * @param  string  $contentType  The value for the Content-Type header. Check self::contentTypes['removePartnerById'] to see the possible values for this operation
     *
     * @return Request
     * @throws \InvalidArgumentException
     */
    public function removePartnerByIdRequest($partner_id, string $contentType = self::contentTypes['removePartnerById'][0])
    {

        // verify the required parameter 'partner_id' is set
        if ($partner_id === null || (is_array($partner_id) && count($partner_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $partner_id when calling removePartnerById'
            );
        }

        $resourcePath = '/v1/partners/{partner-id}';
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
            'DELETE',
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
