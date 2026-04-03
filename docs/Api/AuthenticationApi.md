# Omisai\Identigo\AuthenticationApi

Külső alkalmazások hitelesítése

All URIs are relative to https://api.identigo.hu, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**getTokenByHash()**](AuthenticationApi.md#getTokenByHash) | **POST** /v1/request-token/ | Token generálása a regisztrált hash segítségével. |
| [**sandboxGetTokenByHash()**](AuthenticationApi.md#sandboxGetTokenByHash) | **POST** /v1/sandbox/request-token/ | SANDBOX - Token generálása a regisztrált hash segítségével - TESZT. |
| [**sandboxValidateToken()**](AuthenticationApi.md#sandboxValidateToken) | **POST** /v1/sandbox/connection-request-validate/ | SANDBOX - connectionRequestHash validálás |


## `getTokenByHash()`

```php
getTokenByHash($get_token_by_hash_request): \Omisai\Identigo\Model\GetTokenByHash200Response
```

Token generálása a regisztrált hash segítségével.

identiGO API kulcs generálás  <img src=\"./img/swagger/api-kulcs-diagram.png\" />  Böngészőben GET kérést kell intézni az alábbi URL-re: `https://identigo.hu/app/registration?connectionRequest={connectionRequestHash}`  Lépések  - Automatikus API kulcs generálás során a kliens paraméterben adja meg, hogy hol szeretné elérni a kulcsot ( {connectionRequestHash} ).  - Az identiGO felhasználó belépés után jóváhagyja a kulcs generálását.  - A paraméterben megadott helyen  `({connectionRequestHash})` az új API kulcs egyszer lekérdezhető 24 órán belül. Ha a lekérdezés valamiért sikertelen, újra kell kezdeni a folyamatot.  {connectionRequestHash} felépítése   <code>$connectionRequestString = [</code>      'initiatorApp' => \"Tuti könyvelőprogram \", //string 50 - könyvelőprogram neve      'initiatorAppUserName' => \"Kis Ilona\", //string 50 - könyvelőprogramot használó user neve      'randomHash' =>  bin2hex(random_bytes(44)).sha1(uniqid()) //string 128, random - egyedi karaktersorozat <code>];</code>  <code>$connectionRequestHash = base64_encode(json_encode($connectionRequestString)); //base64 kódolás, ez megy az URL-be</code>   Az előzőleg regisztrált hash azután érhető el, hogy a felhasználó a felületen bejelentkezés után jóváhagyta a kulcs generálását. A jóváhagyásra 1 óra áll rendelkezésre.  Ekkor hívható meg a `request-token` API. A válaszban az API token fog visszajönni.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



$apiInstance = new Omisai\Identigo\Api\AuthenticationApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);
$get_token_by_hash_request = new \Omisai\Identigo\Model\GetTokenByHashRequest(); // \Omisai\Identigo\Model\GetTokenByHashRequest

try {
    $result = $apiInstance->getTokenByHash($get_token_by_hash_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AuthenticationApi->getTokenByHash: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **get_token_by_hash_request** | [**\Omisai\Identigo\Model\GetTokenByHashRequest**](../Model/GetTokenByHashRequest.md)|  | |

### Return type

[**\Omisai\Identigo\Model\GetTokenByHash200Response**](../Model/GetTokenByHash200Response.md)

### Authorization

No authorization required

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `sandboxGetTokenByHash()`

```php
sandboxGetTokenByHash($get_token_by_hash_request): \Omisai\Identigo\Model\GetTokenByHash200Response
```

SANDBOX - Token generálása a regisztrált hash segítségével - TESZT.

Sikeres hash (200): '<code>SUCCESS_xFlCThDyQyhMShasTdjaThFVu1mwsU5xsXCXhDB5uAjghTrV5GjJPaFLguGFtceFn6Sw4wvAycotVnHtwkxmcu3x0SzNtQ70uCB6n1R7TcZB5UyrGDyFhMyw</code>'  Nem található a megadott hash (404): '<code>NOT_FOUND_6FrqYCZr6y7Gy5x7o3NByfyKDo3IqT3w0aKxlAOYconLfXc4hJyj06PzOPPxPyaucS74MMYjfJre8nJXLdOQekMmoQVAjojU5OzsnkHcy5ALQBSOhscqDZ</code>'  A hash már fel lett használva (422): '<code>ALREADY_USED_acgTm5h0U7tDM0mPElWhod1IJ2iTLcoiATH8TZ2iIPxBYZgRzbYOK2ECm4e0SwwLsIKbSGphmmUqzdpXrbzkDvMFWWMJMwZsbjij39ved0JEM3CS4G6</code>'  Expired hash (422): '<code>EXPIRED_SYMFEx1ypCOjTb84aSmQyUTpdfX0605JltwYvdP2yRQYGuqwDQA80Mf6d1hyMEiam9u0x8lK4MVN5ruNWiiEusuNF0m7SclVFB2aCTKVZuyzoQuHcr7P9Ua2</code>'  Internal error (500): '<code>INTERNAL_ERROR_f1SoxelVBQQ5MWDydxrslQFrLOXdfG67pVc9htKnF7drc8pdPZkTnXqG3T1qfHKPI7eXCelnh7iDNKvjSYvTZDFfGryyJvlKEJCsn8hoJRdPSd9KF</code>'

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



$apiInstance = new Omisai\Identigo\Api\AuthenticationApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);
$get_token_by_hash_request = new \Omisai\Identigo\Model\GetTokenByHashRequest(); // \Omisai\Identigo\Model\GetTokenByHashRequest

try {
    $result = $apiInstance->sandboxGetTokenByHash($get_token_by_hash_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AuthenticationApi->sandboxGetTokenByHash: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **get_token_by_hash_request** | [**\Omisai\Identigo\Model\GetTokenByHashRequest**](../Model/GetTokenByHashRequest.md)|  | |

### Return type

[**\Omisai\Identigo\Model\GetTokenByHash200Response**](../Model/GetTokenByHash200Response.md)

### Authorization

No authorization required

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `sandboxValidateToken()`

```php
sandboxValidateToken($connection_request): \Omisai\Identigo\Model\SandboxValidateToken200Response
```

SANDBOX - connectionRequestHash validálás

Sikeres validálás esetén a vissza kódolt tömböt kapjuk meg  <code>$connectionRequestString = [</code>      'initiatorApp' => \"Tuti könyvelőprogram \", //string 50 - könyvelőprogram neve      'initiatorAppUserName' => \"Kis Ilona\", //string 50 - könyvelőprogramot használó user neve      'randomHash' =>  bin2hex(random_bytes(44)).sha1(uniqid()) //string 128, random - egyedi karaktersorozat <code>];</code>  <code>$connectionRequestHash = base64_encode(json_encode($connectionRequestString)); //base64 kódolás, ez megy az URL-be</code>

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



$apiInstance = new Omisai\Identigo\Api\AuthenticationApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);
$connection_request = 'connection_request_example'; // string | connectionRequest tartalma amit a böngészőbe küldünk a felhasználónak

try {
    $result = $apiInstance->sandboxValidateToken($connection_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AuthenticationApi->sandboxValidateToken: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **connection_request** | **string**| connectionRequest tartalma amit a böngészőbe küldünk a felhasználónak | |

### Return type

[**\Omisai\Identigo\Model\SandboxValidateToken200Response**](../Model/SandboxValidateToken200Response.md)

### Authorization

No authorization required

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
