# Omisai\Identigo\SzemlyekApi



All URIs are relative to https://api.identigo.hu, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**addPerson()**](SzemlyekApi.md#addPerson) | **POST** /v1/partners/{partner-id}/persons | Ügyfélhez tartozó személy létrehozása. |
| [**getPartnerPersonsById()**](SzemlyekApi.md#getPartnerPersonsById) | **GET** /v1/partners/{partner-id}/persons | Egy ügyfélhez tartozó személyek lekérdezése. |
| [**getPartnerPersonsByIdByPerson()**](SzemlyekApi.md#getPartnerPersonsByIdByPerson) | **GET** /v1/partners/{partner-id}/persons/{person-id} | Egy ügyfélhez tartozó személy adatainak lekérdezése. |
| [**removePersonById()**](SzemlyekApi.md#removePersonById) | **DELETE** /v1/partners/{partner-id}/persons/{person-id} | Ügyfélhez tartozó személy törlése. |
| [**updatePartnerPersonsByIdByPerson()**](SzemlyekApi.md#updatePartnerPersonsByIdByPerson) | **PUT** /v1/partners/{partner-id}/persons/{person-id} | Egy ügyfélhez tartozó személy adatainak módosítása. |


## `addPerson()`

```php
addPerson($partner_id, $person_insert): \Omisai\Identigo\Model\Person
```

Ügyfélhez tartozó személy létrehozása.

A személy típusától függően (meghatalmazott/képviselő, tulajdonos, tényleges tulajdonos) eltérő mezőket kell / lehet megadni, ezeket a Schema-ban (PersonInsert) jelöltük.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Omisai\Identigo\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Omisai\Identigo\Api\SzemlyekApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$partner_id = 'partner_id_example'; // string | Ügyfél azonosító
$person_insert = new \Omisai\Identigo\Model\PersonInsert(); // \Omisai\Identigo\Model\PersonInsert

try {
    $result = $apiInstance->addPerson($partner_id, $person_insert);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SzemlyekApi->addPerson: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **partner_id** | **string**| Ügyfél azonosító | |
| **person_insert** | [**\Omisai\Identigo\Model\PersonInsert**](../Model/PersonInsert.md)|  | |

### Return type

[**\Omisai\Identigo\Model\Person**](../Model/Person.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`, `application/xml`, `application/x-www-form-urlencoded`
- **Accept**: `application/json`, `application/xml`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getPartnerPersonsById()`

```php
getPartnerPersonsById($partner_id, $type): \Omisai\Identigo\Model\Person
```

Egy ügyfélhez tartozó személyek lekérdezése.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Omisai\Identigo\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Omisai\Identigo\Api\SzemlyekApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$partner_id = 'partner_id_example'; // string | Ügyfél azonosító
$type = 'type_example'; // string | Az ügyfélhez kapcsolódó személy típusa. Adószámos ügyfél esetén ez lehet képviselő, tulajdonos, vagy tényleges tulajdonos. Adószám nélküli ügyfél esetében csak meghatalmazott lehet (ha van ilyen), így ebben az esetben nem választható.

try {
    $result = $apiInstance->getPartnerPersonsById($partner_id, $type);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SzemlyekApi->getPartnerPersonsById: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **partner_id** | **string**| Ügyfél azonosító | |
| **type** | **string**| Az ügyfélhez kapcsolódó személy típusa. Adószámos ügyfél esetén ez lehet képviselő, tulajdonos, vagy tényleges tulajdonos. Adószám nélküli ügyfél esetében csak meghatalmazott lehet (ha van ilyen), így ebben az esetben nem választható. | [optional] |

### Return type

[**\Omisai\Identigo\Model\Person**](../Model/Person.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getPartnerPersonsByIdByPerson()`

```php
getPartnerPersonsByIdByPerson($partner_id, $person_id): \Omisai\Identigo\Model\Person
```

Egy ügyfélhez tartozó személy adatainak lekérdezése.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Omisai\Identigo\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Omisai\Identigo\Api\SzemlyekApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$partner_id = 'partner_id_example'; // string | Ügyfél azonosító
$person_id = 'person_id_example'; // string | Személy azonosító

try {
    $result = $apiInstance->getPartnerPersonsByIdByPerson($partner_id, $person_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SzemlyekApi->getPartnerPersonsByIdByPerson: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **partner_id** | **string**| Ügyfél azonosító | |
| **person_id** | **string**| Személy azonosító | |

### Return type

[**\Omisai\Identigo\Model\Person**](../Model/Person.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `removePersonById()`

```php
removePersonById($partner_id, $person_id): \Omisai\Identigo\Model\RemovePartnerById200Response
```

Ügyfélhez tartozó személy törlése.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Omisai\Identigo\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Omisai\Identigo\Api\SzemlyekApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$partner_id = 'partner_id_example'; // string | Ügyfél azonosító
$person_id = 'person_id_example'; // string | Személy azonosító

try {
    $result = $apiInstance->removePersonById($partner_id, $person_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SzemlyekApi->removePersonById: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **partner_id** | **string**| Ügyfél azonosító | |
| **person_id** | **string**| Személy azonosító | |

### Return type

[**\Omisai\Identigo\Model\RemovePartnerById200Response**](../Model/RemovePartnerById200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updatePartnerPersonsByIdByPerson()`

```php
updatePartnerPersonsByIdByPerson($partner_id, $person_id, $person_update): \Omisai\Identigo\Model\Person
```

Egy ügyfélhez tartozó személy adatainak módosítása.

Személy típusonként módosítható mezőket a Schema-ban (PersonUpdate) jelöltük.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Omisai\Identigo\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Omisai\Identigo\Api\SzemlyekApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$partner_id = 'partner_id_example'; // string | Ügyfél azonosító
$person_id = 'person_id_example'; // string | Személy azonosító
$person_update = new \Omisai\Identigo\Model\PersonUpdate(); // \Omisai\Identigo\Model\PersonUpdate

try {
    $result = $apiInstance->updatePartnerPersonsByIdByPerson($partner_id, $person_id, $person_update);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SzemlyekApi->updatePartnerPersonsByIdByPerson: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **partner_id** | **string**| Ügyfél azonosító | |
| **person_id** | **string**| Személy azonosító | |
| **person_update** | [**\Omisai\Identigo\Model\PersonUpdate**](../Model/PersonUpdate.md)|  | |

### Return type

[**\Omisai\Identigo\Model\Person**](../Model/Person.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`, `application/xml`, `application/x-www-form-urlencoded`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
