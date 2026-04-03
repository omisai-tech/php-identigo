# Omisai\Identigo\GyfelekVltozstrtneteiApi



All URIs are relative to https://api.identigo.hu, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**getHistoryKit()**](GyfelekVltozstrtneteiApi.md#getHistoryKit) | **GET** /v1/partners/{partner-id}/history/kit | Ügyfél ENSZ, EU, kiemelt közszereplői listákhoz kapcsolódó változások lekérdezése. |
| [**getHistoryPartnerData()**](GyfelekVltozstrtneteiApi.md#getHistoryPartnerData) | **GET** /v1/partners/{partner-id}/history/partner-data | Ügyfél adatokhoz kapcsolódó változások lekérdezése. |
| [**getHistoryRiskRate()**](GyfelekVltozstrtneteiApi.md#getHistoryRiskRate) | **GET** /v1/partners/{partner-id}/history/risk-rate | Ügyfél kockázati besorolásához kapcsolódó változások lekérdezése. |


## `getHistoryKit()`

```php
getHistoryKit($partner_id, $date_from, $date_to): \Omisai\Identigo\Model\HistoryKit
```

Ügyfél ENSZ, EU, kiemelt közszereplői listákhoz kapcsolódó változások lekérdezése.

Az ügyfélhez tartozó ENSZ, EU, kiemelt közszereplői változások lekérdezése. Alapértelmezés szerint az elmúlt 1 év változásaira vonatkozik. Ha más intervallumot szeretne lekérdezni, egyéni dátumokat kell megadnia. Maximum 1 éves intervallumot lehet lekérdezni.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Omisai\Identigo\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Omisai\Identigo\Api\GyfelekVltozstrtneteiApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$partner_id = 'partner_id_example'; // string | Ügyfél azonosító
$date_from = 2023-04-12; // \DateTime | Változások lekérése ettől a dátumtól. Ha nincs megadva, akkor alapértelmezetten az elmúlt 1 év változásait adjuk át.
$date_to = 2024-04-12; // \DateTime | Változások lekérése eddig a dátumig. Ha nincs megadva, akkor alapértelmezetten az elmúlt 1 év változásait adjuk át.

try {
    $result = $apiInstance->getHistoryKit($partner_id, $date_from, $date_to);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling GyfelekVltozstrtneteiApi->getHistoryKit: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **partner_id** | **string**| Ügyfél azonosító | |
| **date_from** | [**\DateTime**](../Model/.md)| Változások lekérése ettől a dátumtól. Ha nincs megadva, akkor alapértelmezetten az elmúlt 1 év változásait adjuk át. | [optional] |
| **date_to** | [**\DateTime**](../Model/.md)| Változások lekérése eddig a dátumig. Ha nincs megadva, akkor alapértelmezetten az elmúlt 1 év változásait adjuk át. | [optional] |

### Return type

[**\Omisai\Identigo\Model\HistoryKit**](../Model/HistoryKit.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getHistoryPartnerData()`

```php
getHistoryPartnerData($partner_id, $date_from, $date_to): \Omisai\Identigo\Model\HistoryPartner
```

Ügyfél adatokhoz kapcsolódó változások lekérdezése.

Az ügyfélhez tartozó változások lekérdezése. Alapértelmezés szerint az elmúlt 1 év változásaira vonatkozik. Ha más intervallumot szeretne lekérdezni, egyéni dátumokat kell megadnia. Maximum 1 éves intervallumot lehet lekérdezni.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Omisai\Identigo\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Omisai\Identigo\Api\GyfelekVltozstrtneteiApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$partner_id = 'partner_id_example'; // string | Ügyfél azonosító
$date_from = 2023-04-12; // \DateTime | Változások lekérése ettől a dátumtól. Ha nincs megadva, akkor alapértelmezetten az elmúlt 1 év változásait adjuk át.
$date_to = 2024-04-12; // \DateTime | Változások lekérése eddig a dátumig. Ha nincs megadva, akkor alapértelmezetten az elmúlt 1 év változásait adjuk át.

try {
    $result = $apiInstance->getHistoryPartnerData($partner_id, $date_from, $date_to);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling GyfelekVltozstrtneteiApi->getHistoryPartnerData: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **partner_id** | **string**| Ügyfél azonosító | |
| **date_from** | [**\DateTime**](../Model/.md)| Változások lekérése ettől a dátumtól. Ha nincs megadva, akkor alapértelmezetten az elmúlt 1 év változásait adjuk át. | [optional] |
| **date_to** | [**\DateTime**](../Model/.md)| Változások lekérése eddig a dátumig. Ha nincs megadva, akkor alapértelmezetten az elmúlt 1 év változásait adjuk át. | [optional] |

### Return type

[**\Omisai\Identigo\Model\HistoryPartner**](../Model/HistoryPartner.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getHistoryRiskRate()`

```php
getHistoryRiskRate($partner_id, $date_from, $date_to): \Omisai\Identigo\Model\HistoryRiskRate
```

Ügyfél kockázati besorolásához kapcsolódó változások lekérdezése.

Az ügyfélhez tartozó kockázati besorolások változásainak lekérdezése. Alapértelmezés szerint az elmúlt 1 év változásaira vonatkozik. Ha más intervallumot szeretne lekérdezni, egyéni dátumokat kell megadnia. Maximum 1 éves intervallumot lehet lekérdezni.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Omisai\Identigo\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Omisai\Identigo\Api\GyfelekVltozstrtneteiApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$partner_id = 'partner_id_example'; // string | Ügyfél azonosító
$date_from = 2023-04-12; // \DateTime | Változások lekérése ettől a dátumtól. Ha nincs megadva, akkor alapértelmezetten az elmúlt 1 év változásait adjuk át.
$date_to = 2024-04-12; // \DateTime | Változások lekérése eddig a dátumig. Ha nincs megadva, akkor alapértelmezetten az elmúlt 1 év változásait adjuk át.

try {
    $result = $apiInstance->getHistoryRiskRate($partner_id, $date_from, $date_to);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling GyfelekVltozstrtneteiApi->getHistoryRiskRate: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **partner_id** | **string**| Ügyfél azonosító | |
| **date_from** | [**\DateTime**](../Model/.md)| Változások lekérése ettől a dátumtól. Ha nincs megadva, akkor alapértelmezetten az elmúlt 1 év változásait adjuk át. | [optional] |
| **date_to** | [**\DateTime**](../Model/.md)| Változások lekérése eddig a dátumig. Ha nincs megadva, akkor alapértelmezetten az elmúlt 1 év változásait adjuk át. | [optional] |

### Return type

[**\Omisai\Identigo\Model\HistoryRiskRate**](../Model/HistoryRiskRate.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
