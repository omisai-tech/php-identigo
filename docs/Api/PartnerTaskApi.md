# Omisai\Identigo\PartnerTaskApi



All URIs are relative to https://api.identigo.hu, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**getPartnerTasks()**](PartnerTaskApi.md#getPartnerTasks) | **GET** /v1/tasks | Összes teendő lekérdezése |
| [**getPartnerTasksById()**](PartnerTaskApi.md#getPartnerTasksById) | **GET** /v1/tasks/{partner-id} | Ügyfélhez kapcsolódó teendők lekérdezése. |
| [**updateParnerRisk()**](PartnerTaskApi.md#updateParnerRisk) | **PUT** /v1/partners/{partner-id}/risk-rate | Kockázati besorolás felülvizsgálata. |
| [**updateParnerTtny()**](PartnerTaskApi.md#updateParnerTtny) | **PUT** /v1/partners/{partner-id}/ttny | TTNY ellenőrzés felülvizsgálata |


## `getPartnerTasks()`

```php
getPartnerTasks($type, $page): \Omisai\Identigo\Model\PartnerTasks
```

Összes teendő lekérdezése

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Omisai\Identigo\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Omisai\Identigo\Api\PartnerTaskApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$type = false; // string | Csak jogi vagy csak természetes természetes személyek visszaadása a válaszban.
$page = 1; // int | Lekérdezni kívánt oldal, oldalanként 500 találat

try {
    $result = $apiInstance->getPartnerTasks($type, $page);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling PartnerTaskApi->getPartnerTasks: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **type** | **string**| Csak jogi vagy csak természetes természetes személyek visszaadása a válaszban. | [optional] |
| **page** | **int**| Lekérdezni kívánt oldal, oldalanként 500 találat | [optional] |

### Return type

[**\Omisai\Identigo\Model\PartnerTasks**](../Model/PartnerTasks.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getPartnerTasksById()`

```php
getPartnerTasksById($partner_id): \Omisai\Identigo\Model\PartnerTasks
```

Ügyfélhez kapcsolódó teendők lekérdezése.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Omisai\Identigo\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Omisai\Identigo\Api\PartnerTaskApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$partner_id = 'partner_id_example'; // string | Ügyfél azonosító

try {
    $result = $apiInstance->getPartnerTasksById($partner_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling PartnerTaskApi->getPartnerTasksById: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **partner_id** | **string**| Ügyfél azonosító | |

### Return type

[**\Omisai\Identigo\Model\PartnerTasks**](../Model/PartnerTasks.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateParnerRisk()`

```php
updateParnerRisk($partner_id, $partner_risk_update): \Omisai\Identigo\Model\Partner
```

Kockázati besorolás felülvizsgálata.

A kockázati besorolást kötelező rendszeresen felülvizsgálni. Ez azt jelenti, hogy időnként újra be kell kategorizálni az ügyfelet. A rendszer 1 év után jelez, illetve ha 1 hónapon belül letelik az 1 év. Ez a jelzés csak figyelmeztetés. Minden esetben a belső szabályzat szerint kell eljárni.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Omisai\Identigo\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Omisai\Identigo\Api\PartnerTaskApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$partner_id = 'partner_id_example'; // string | Ügyfél azonosító
$partner_risk_update = new \Omisai\Identigo\Model\PartnerRiskUpdate(); // \Omisai\Identigo\Model\PartnerRiskUpdate

try {
    $result = $apiInstance->updateParnerRisk($partner_id, $partner_risk_update);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling PartnerTaskApi->updateParnerRisk: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **partner_id** | **string**| Ügyfél azonosító | |
| **partner_risk_update** | [**\Omisai\Identigo\Model\PartnerRiskUpdate**](../Model/PartnerRiskUpdate.md)|  | |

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

## `updateParnerTtny()`

```php
updateParnerTtny($partner_id, $partner_ttny_update): \Omisai\Identigo\Model\Partner
```

TTNY ellenőrzés felülvizsgálata

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Omisai\Identigo\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Omisai\Identigo\Api\PartnerTaskApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$partner_id = 'partner_id_example'; // string | Ügyfél azonosító
$partner_ttny_update = new \Omisai\Identigo\Model\PartnerTtnyUpdate(); // \Omisai\Identigo\Model\PartnerTtnyUpdate

try {
    $result = $apiInstance->updateParnerTtny($partner_id, $partner_ttny_update);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling PartnerTaskApi->updateParnerTtny: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **partner_id** | **string**| Ügyfél azonosító | |
| **partner_ttny_update** | [**\Omisai\Identigo\Model\PartnerTtnyUpdate**](../Model/PartnerTtnyUpdate.md)|  | |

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
