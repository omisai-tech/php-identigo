# Omisai\Identigo\GyfelekApi



All URIs are relative to https://api.identigo.hu, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**getPartnerChecksum()**](GyfelekApi.md#getPartnerChecksum) | **GET** /v1/partners/changes | Ügyfél checksum lekérdezések a megadott időintervallumok között. Amennyiben nincsen megadva kezdő és vég dátum, az intervallum tegnap-ma lesz. |
| [**getPartners()**](GyfelekApi.md#getPartners) | **GET** /v1/partners | Ügyféllista lekérdezése |
| [**getPartnersById()**](GyfelekApi.md#getPartnersById) | **GET** /v1/partners/{partner-id} | Ügyfél adatainak lekérdezése. |
| [**insertPartner()**](GyfelekApi.md#insertPartner) | **POST** /v1/partners | Ügyfél létrehozása |
| [**modifyPartner()**](GyfelekApi.md#modifyPartner) | **PUT** /v1/partners/{partner-id} | Ügyfél módosítása |
| [**removePartnerById()**](GyfelekApi.md#removePartnerById) | **DELETE** /v1/partners/{partner-id} | Ügyfél és az adatok törlése, feltöltött dokumentumok és logok. |


## `getPartnerChecksum()`

```php
getPartnerChecksum($filter, $start, $end, $page): \Omisai\Identigo\Model\Checksum
```

Ügyfél checksum lekérdezések a megadott időintervallumok között. Amennyiben nincsen megadva kezdő és vég dátum, az intervallum tegnap-ma lesz.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Omisai\Identigo\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Omisai\Identigo\Api\GyfelekApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$filter = 'filter_example'; // string | A keresés milyen típusokra térjen ki. Csak a törölt, módosított vagy hozzáadott ügyfelekkel tér vissza. Szűrő nélkül mind a 3 típusra érvényes lesz a keresés.
$start = 2021-12-01; // string | Keresés ettől a dátumtól (a megadott dátum is beletartozik a keresésbe). Ha nincs megadva az érték akkor a tegnapi nap lesz az alapértelmezett dátum.
$end = 2030-12-01; // string | Keresés eddig a dátumig (a megadott dátum is beletartozik a keresésbe). Ha nincs megadva az érték akkor a mai nap lesz az alapértelmezett dátum.
$page = 1; // int | Lekérdezni kívánt oldal, oldalanként 1000 találat

try {
    $result = $apiInstance->getPartnerChecksum($filter, $start, $end, $page);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling GyfelekApi->getPartnerChecksum: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **filter** | **string**| A keresés milyen típusokra térjen ki. Csak a törölt, módosított vagy hozzáadott ügyfelekkel tér vissza. Szűrő nélkül mind a 3 típusra érvényes lesz a keresés. | [optional] |
| **start** | **string**| Keresés ettől a dátumtól (a megadott dátum is beletartozik a keresésbe). Ha nincs megadva az érték akkor a tegnapi nap lesz az alapértelmezett dátum. | [optional] |
| **end** | **string**| Keresés eddig a dátumig (a megadott dátum is beletartozik a keresésbe). Ha nincs megadva az érték akkor a mai nap lesz az alapértelmezett dátum. | [optional] |
| **page** | **int**| Lekérdezni kívánt oldal, oldalanként 1000 találat | [optional] |

### Return type

[**\Omisai\Identigo\Model\Checksum**](../Model/Checksum.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getPartners()`

```php
getPartners($with_persons, $type, $status, $order, $page): \Omisai\Identigo\Model\Partner
```

Ügyféllista lekérdezése

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Omisai\Identigo\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Omisai\Identigo\Api\GyfelekApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$with_persons = false; // bool | A paraméter true értéke esetén a kapcsolódó személyek és adataik is benne lesznek a válaszban (adószámos ügyfél esetén képviselő / tulajdonos / tényleges tulajdonos, adószám nélküli ügyfél esetén meghatalmazott - ha van ilyen).
$type = false; // string | Csak jogi vagy csak természetes természetes személyek visszaadása a válaszban.
$status = false; // string | Szerződés állapota.
$order = false; // string | Találati lista rendezése.
$page = 1; // int | Lekérdezni kívánt oldal, oldalanként 500 találat.

try {
    $result = $apiInstance->getPartners($with_persons, $type, $status, $order, $page);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling GyfelekApi->getPartners: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **with_persons** | **bool**| A paraméter true értéke esetén a kapcsolódó személyek és adataik is benne lesznek a válaszban (adószámos ügyfél esetén képviselő / tulajdonos / tényleges tulajdonos, adószám nélküli ügyfél esetén meghatalmazott - ha van ilyen). | [optional] |
| **type** | **string**| Csak jogi vagy csak természetes természetes személyek visszaadása a válaszban. | [optional] |
| **status** | **string**| Szerződés állapota. | [optional] |
| **order** | **string**| Találati lista rendezése. | [optional] |
| **page** | **int**| Lekérdezni kívánt oldal, oldalanként 500 találat. | [optional] |

### Return type

[**\Omisai\Identigo\Model\Partner**](../Model/Partner.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getPartnersById()`

```php
getPartnersById($partner_id, $with_persons): \Omisai\Identigo\Model\Partner
```

Ügyfél adatainak lekérdezése.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Omisai\Identigo\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Omisai\Identigo\Api\GyfelekApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$partner_id = 'partner_id_example'; // string | Ügyfél azonosító
$with_persons = false; // bool | A paraméter true értéke esetén a kapcsolódó személyek és adataik is benne lesznek a válaszban (adószámos ügyfél esetén képviselő / tulajdonos / tényleges tulajdonos, adószám nélküli ügyfél meghatalmazott - ha van ilyen).

try {
    $result = $apiInstance->getPartnersById($partner_id, $with_persons);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling GyfelekApi->getPartnersById: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **partner_id** | **string**| Ügyfél azonosító | |
| **with_persons** | **bool**| A paraméter true értéke esetén a kapcsolódó személyek és adataik is benne lesznek a válaszban (adószámos ügyfél esetén képviselő / tulajdonos / tényleges tulajdonos, adószám nélküli ügyfél meghatalmazott - ha van ilyen). | [optional] |

### Return type

[**\Omisai\Identigo\Model\Partner**](../Model/Partner.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `insertPartner()`

```php
insertPartner($partner_insert): \Omisai\Identigo\Model\Partner
```

Ügyfél létrehozása

Az ügyfél típusától függően (adószámos vagy adószám nélküli) eltérő mezőket kell / lehet megadni, ezeket a Schemaban (PartnerInsert) jelöltük.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Omisai\Identigo\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Omisai\Identigo\Api\GyfelekApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$partner_insert = new \Omisai\Identigo\Model\PartnerInsert(); // \Omisai\Identigo\Model\PartnerInsert

try {
    $result = $apiInstance->insertPartner($partner_insert);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling GyfelekApi->insertPartner: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **partner_insert** | [**\Omisai\Identigo\Model\PartnerInsert**](../Model/PartnerInsert.md)|  | |

### Return type

[**\Omisai\Identigo\Model\Partner**](../Model/Partner.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`, `application/xml`, `application/x-www-form-urlencoded`
- **Accept**: `application/json`, `application/xml`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `modifyPartner()`

```php
modifyPartner($partner_id, $partner_update): \Omisai\Identigo\Model\Partner
```

Ügyfél módosítása

Az ügyfél típusától függően (adószámos vagy adószám nélküli) eltérő mezőket kell / lehet megadni, ezeket a Schemaban (PartnerUpdate) jelöltük.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Omisai\Identigo\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Omisai\Identigo\Api\GyfelekApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$partner_id = 'partner_id_example'; // string | Ügyfél azonosító
$partner_update = new \Omisai\Identigo\Model\PartnerUpdate(); // \Omisai\Identigo\Model\PartnerUpdate

try {
    $result = $apiInstance->modifyPartner($partner_id, $partner_update);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling GyfelekApi->modifyPartner: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **partner_id** | **string**| Ügyfél azonosító | |
| **partner_update** | [**\Omisai\Identigo\Model\PartnerUpdate**](../Model/PartnerUpdate.md)|  | |

### Return type

[**\Omisai\Identigo\Model\Partner**](../Model/Partner.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`, `application/xml`, `application/x-www-form-urlencoded`
- **Accept**: `application/json`, `application/xml`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `removePartnerById()`

```php
removePartnerById($partner_id): \Omisai\Identigo\Model\RemovePartnerById200Response
```

Ügyfél és az adatok törlése, feltöltött dokumentumok és logok.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Omisai\Identigo\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Omisai\Identigo\Api\GyfelekApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$partner_id = 'partner_id_example'; // string | Ügyfél azonosító

try {
    $result = $apiInstance->removePartnerById($partner_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling GyfelekApi->removePartnerById: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **partner_id** | **string**| Ügyfél azonosító | |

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
