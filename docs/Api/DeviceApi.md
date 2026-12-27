# SdkWhatsappWebMultiDevice\DeviceApi

Device management for multi-device support

All URIs are relative to http://localhost:3000, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**addDevice()**](DeviceApi.md#addDevice) | **POST** /devices | Add a new device |
| [**checkDeviceProxy()**](DeviceApi.md#checkDeviceProxy) | **POST** /devices/{device_id}/proxy/check | Check device proxy |
| [**devicePasskeyConfirm()**](DeviceApi.md#devicePasskeyConfirm) | **POST** /devices/{device_id}/passkey/confirm | Confirm the passkey pairing code |
| [**devicePasskeyResponse()**](DeviceApi.md#devicePasskeyResponse) | **POST** /devices/{device_id}/passkey/response | Submit the WebAuthn assertion for passkey pairing |
| [**devicePasskeyStatus()**](DeviceApi.md#devicePasskeyStatus) | **GET** /devices/{device_id}/passkey | Get pending passkey pairing state |
| [**generateDeviceApiKey()**](DeviceApi.md#generateDeviceApiKey) | **POST** /devices/{device_id}/api-key | Generate the first API key for a registered device |
| [**getDevice()**](DeviceApi.md#getDevice) | **GET** /devices/{device_id} | Get device info |
| [**getDeviceProxy()**](DeviceApi.md#getDeviceProxy) | **GET** /devices/{device_id}/proxy | Get device proxy |
| [**getDeviceStatus()**](DeviceApi.md#getDeviceStatus) | **GET** /devices/{device_id}/status | Get device connection status |
| [**getDeviceWebhook()**](DeviceApi.md#getDeviceWebhook) | **GET** /devices/{device_id}/webhook | Get device webhook configuration |
| [**listDevices()**](DeviceApi.md#listDevices) | **GET** /devices | List registered devices |
| [**loginDevice()**](DeviceApi.md#loginDevice) | **GET** /devices/{device_id}/login | Login a device with QR code |
| [**loginDeviceWithCode()**](DeviceApi.md#loginDeviceWithCode) | **POST** /devices/{device_id}/login/code | Login a device with pairing code |
| [**logoutDevice()**](DeviceApi.md#logoutDevice) | **POST** /devices/{device_id}/logout | Logout device |
| [**openDeviceWebSocket()**](DeviceApi.md#openDeviceWebSocket) | **GET** /ws | Subscribe to one device&#39;s events over WebSocket |
| [**reconnectDevice()**](DeviceApi.md#reconnectDevice) | **POST** /devices/{device_id}/reconnect | Reconnect device |
| [**removeDevice()**](DeviceApi.md#removeDevice) | **DELETE** /devices/{device_id} | Remove a device |
| [**revokeDeviceApiKey()**](DeviceApi.md#revokeDeviceApiKey) | **DELETE** /devices/{device_id}/api-key | Revoke the device&#39;s API key and restore Basic Auth |
| [**rotateDeviceApiKey()**](DeviceApi.md#rotateDeviceApiKey) | **POST** /devices/{device_id}/api-key/rotate | Replace an active Device API key |
| [**setDeviceProxy()**](DeviceApi.md#setDeviceProxy) | **PUT** /devices/{device_id}/proxy | Set device proxy |
| [**updateDeviceWebhook()**](DeviceApi.md#updateDeviceWebhook) | **PATCH** /devices/{device_id}/webhook | Set device webhook configuration |


## `addDevice()`

```php
addDevice($add_device_request): \SdkWhatsappWebMultiDevice\Model\DeviceAddResponse
```

Add a new device

Create a new device slot for multi-device management

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure HTTP basic authorization: basicAuth
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()
              ->setUsername('YOUR_USERNAME')
              ->setPassword('YOUR_PASSWORD');


$apiInstance = new SdkWhatsappWebMultiDevice\Api\DeviceApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$add_device_request = new \SdkWhatsappWebMultiDevice\Model\AddDeviceRequest(); // \SdkWhatsappWebMultiDevice\Model\AddDeviceRequest

try {
    $result = $apiInstance->addDevice($add_device_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DeviceApi->addDevice: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **add_device_request** | [**\SdkWhatsappWebMultiDevice\Model\AddDeviceRequest**](../Model/AddDeviceRequest.md)|  | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\DeviceAddResponse**](../Model/DeviceAddResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `checkDeviceProxy()`

```php
checkDeviceProxy($device_id, $check_device_proxy_request): \SdkWhatsappWebMultiDevice\Model\CheckDeviceProxy200Response
```

Check device proxy

Open an HTTPS request to WhatsApp Web through `proxy_url`, or through the device's current proxy when the body is empty, and report whether it answered and how long it took. The result is `200` either way; read `reachable`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure HTTP basic authorization: basicAuth
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()
              ->setUsername('YOUR_USERNAME')
              ->setPassword('YOUR_PASSWORD');


$apiInstance = new SdkWhatsappWebMultiDevice\Api\DeviceApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$device_id = 'device_id_example'; // string | Device ID
$check_device_proxy_request = new \SdkWhatsappWebMultiDevice\Model\CheckDeviceProxyRequest(); // \SdkWhatsappWebMultiDevice\Model\CheckDeviceProxyRequest

try {
    $result = $apiInstance->checkDeviceProxy($device_id, $check_device_proxy_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DeviceApi->checkDeviceProxy: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **device_id** | **string**| Device ID | |
| **check_device_proxy_request** | [**\SdkWhatsappWebMultiDevice\Model\CheckDeviceProxyRequest**](../Model/CheckDeviceProxyRequest.md)|  | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\CheckDeviceProxy200Response**](../Model/CheckDeviceProxy200Response.md)

### Authorization

[basicAuth](../../README.md#basicAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `devicePasskeyConfirm()`

```php
devicePasskeyConfirm($device_id): \SdkWhatsappWebMultiDevice\Model\GenericResponse
```

Confirm the passkey pairing code

Confirms that the pairing code from the PASSKEY_CONFIRMATION event was shown to the user and matches the code displayed on the phone. Only needed when skip_handoff_ux is false.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure HTTP basic authorization: basicAuth
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()
              ->setUsername('YOUR_USERNAME')
              ->setPassword('YOUR_PASSWORD');

// Configure Bearer (Device API key) authorization: deviceBearer
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new SdkWhatsappWebMultiDevice\Api\DeviceApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$device_id = 'device_id_example'; // string | Device ID

try {
    $result = $apiInstance->devicePasskeyConfirm($device_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DeviceApi->devicePasskeyConfirm: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **device_id** | **string**| Device ID | |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\GenericResponse**](../Model/GenericResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `devicePasskeyResponse()`

```php
devicePasskeyResponse($device_id, $web_authn_assertion): \SdkWhatsappWebMultiDevice\Model\GenericResponse
```

Submit the WebAuthn assertion for passkey pairing

Send the WebAuthn assertion produced for the pending challenge (see GET /devices/{device_id}/passkey). The assertion must be produced by an authenticator holding the WhatsApp account's passkey, against WhatsApp's relying-party ID; the payload format matches PublicKeyCredential.toJSON(). If the assertion is submitted within the 5-minute handoff window, pairing is confirmed automatically; otherwise a confirmation code is issued (PASSKEY_CONFIRMATION websocket event) and must be confirmed via POST /devices/{device_id}/passkey/confirm.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure HTTP basic authorization: basicAuth
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()
              ->setUsername('YOUR_USERNAME')
              ->setPassword('YOUR_PASSWORD');

// Configure Bearer (Device API key) authorization: deviceBearer
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new SdkWhatsappWebMultiDevice\Api\DeviceApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$device_id = 'device_id_example'; // string | Device ID
$web_authn_assertion = new \SdkWhatsappWebMultiDevice\Model\WebAuthnAssertion(); // \SdkWhatsappWebMultiDevice\Model\WebAuthnAssertion

try {
    $result = $apiInstance->devicePasskeyResponse($device_id, $web_authn_assertion);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DeviceApi->devicePasskeyResponse: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **device_id** | **string**| Device ID | |
| **web_authn_assertion** | [**\SdkWhatsappWebMultiDevice\Model\WebAuthnAssertion**](../Model/WebAuthnAssertion.md)|  | |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\GenericResponse**](../Model/GenericResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `devicePasskeyStatus()`

```php
devicePasskeyStatus($device_id): \SdkWhatsappWebMultiDevice\Model\PasskeyStatusResponse
```

Get pending passkey pairing state

Passkey pairing is initiated from the phone during QR login. When the phone requests it, the server sends a WebAuthn challenge which is stored here (also broadcast over the websocket as PASSKEY_REQUEST) until a response is submitted.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure HTTP basic authorization: basicAuth
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()
              ->setUsername('YOUR_USERNAME')
              ->setPassword('YOUR_PASSWORD');

// Configure Bearer (Device API key) authorization: deviceBearer
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new SdkWhatsappWebMultiDevice\Api\DeviceApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$device_id = 'device_id_example'; // string | Device ID

try {
    $result = $apiInstance->devicePasskeyStatus($device_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DeviceApi->devicePasskeyStatus: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **device_id** | **string**| Device ID | |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\PasskeyStatusResponse**](../Model/PasskeyStatusResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `generateDeviceApiKey()`

```php
generateDeviceApiKey($device_id, $device_api_key_request): \SdkWhatsappWebMultiDevice\Model\GenerateDeviceApiKey200Response
```

Generate the first API key for a registered device

Requires a nonempty username and password for every APP_BASIC_AUTH account and APP_STATICS_REQUIRE_AUTH=true. One key can be active per device. GOWA stores the key hash and scopes in the application database. Generation disconnects existing WebSockets for this slot and requires signed /statics URLs across the server. Logout keeps the key. Deleting the slot removes it.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure HTTP basic authorization: basicAuth
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()
              ->setUsername('YOUR_USERNAME')
              ->setPassword('YOUR_PASSWORD');


$apiInstance = new SdkWhatsappWebMultiDevice\Api\DeviceApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$device_id = sales-1; // string | Exact registered device ID.
$device_api_key_request = new \SdkWhatsappWebMultiDevice\Model\DeviceApiKeyRequest(); // \SdkWhatsappWebMultiDevice\Model\DeviceApiKeyRequest

try {
    $result = $apiInstance->generateDeviceApiKey($device_id, $device_api_key_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DeviceApi->generateDeviceApiKey: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **device_id** | **string**| Exact registered device ID. | |
| **device_api_key_request** | [**\SdkWhatsappWebMultiDevice\Model\DeviceApiKeyRequest**](../Model/DeviceApiKeyRequest.md)|  | |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\GenerateDeviceApiKey200Response**](../Model/GenerateDeviceApiKey200Response.md)

### Authorization

[basicAuth](../../README.md#basicAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getDevice()`

```php
getDevice($device_id): \SdkWhatsappWebMultiDevice\Model\DeviceInfoResponse
```

Get device info

Get detailed information about a specific device

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure HTTP basic authorization: basicAuth
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()
              ->setUsername('YOUR_USERNAME')
              ->setPassword('YOUR_PASSWORD');

// Configure Bearer (Device API key) authorization: deviceBearer
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new SdkWhatsappWebMultiDevice\Api\DeviceApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$device_id = 'device_id_example'; // string | Device ID

try {
    $result = $apiInstance->getDevice($device_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DeviceApi->getDevice: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **device_id** | **string**| Device ID | |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\DeviceInfoResponse**](../Model/DeviceInfoResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getDeviceProxy()`

```php
getDeviceProxy($device_id): \SdkWhatsappWebMultiDevice\Model\GetDeviceProxy200Response
```

Get device proxy

The device's own proxy and the proxy its connection uses. Credentials are masked.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure HTTP basic authorization: basicAuth
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()
              ->setUsername('YOUR_USERNAME')
              ->setPassword('YOUR_PASSWORD');


$apiInstance = new SdkWhatsappWebMultiDevice\Api\DeviceApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$device_id = 'device_id_example'; // string | Device ID

try {
    $result = $apiInstance->getDeviceProxy($device_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DeviceApi->getDeviceProxy: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **device_id** | **string**| Device ID | |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\GetDeviceProxy200Response**](../Model/GetDeviceProxy200Response.md)

### Authorization

[basicAuth](../../README.md#basicAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getDeviceStatus()`

```php
getDeviceStatus($device_id): \SdkWhatsappWebMultiDevice\Model\DeviceStatusResponse
```

Get device connection status

Get the current connection status of a specific device

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure HTTP basic authorization: basicAuth
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()
              ->setUsername('YOUR_USERNAME')
              ->setPassword('YOUR_PASSWORD');

// Configure Bearer (Device API key) authorization: deviceBearer
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new SdkWhatsappWebMultiDevice\Api\DeviceApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$device_id = 'device_id_example'; // string | Device ID

try {
    $result = $apiInstance->getDeviceStatus($device_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DeviceApi->getDeviceStatus: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **device_id** | **string**| Device ID | |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\DeviceStatusResponse**](../Model/DeviceStatusResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getDeviceWebhook()`

```php
getDeviceWebhook($device_id): \SdkWhatsappWebMultiDevice\Model\DeviceWebhookResponse
```

Get device webhook configuration

Get the webhook configuration for a specific device. Returns empty values if no device-specific webhook is set.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure HTTP basic authorization: basicAuth
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()
              ->setUsername('YOUR_USERNAME')
              ->setPassword('YOUR_PASSWORD');


$apiInstance = new SdkWhatsappWebMultiDevice\Api\DeviceApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$device_id = 'device_id_example'; // string | Device ID

try {
    $result = $apiInstance->getDeviceWebhook($device_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DeviceApi->getDeviceWebhook: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **device_id** | **string**| Device ID | |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\DeviceWebhookResponse**](../Model/DeviceWebhookResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listDevices()`

```php
listDevices($limit, $offset, $include_api_key_scopes): \SdkWhatsappWebMultiDevice\Model\DeviceListResponse
```

List registered devices

Returns registered slots and their connection state, including slots that have never been paired. This management route requires no device selector. Slots are ordered by creation time, oldest first, then by device ID. The default list omits `sender_ref` for compatibility with older clients. Request `GET /devices?include_sender_ref=true` to include it for paired slots, or use `GET /devices/{device_id}` to check one sender.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure HTTP basic authorization: basicAuth
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()
              ->setUsername('YOUR_USERNAME')
              ->setPassword('YOUR_PASSWORD');


$apiInstance = new SdkWhatsappWebMultiDevice\Api\DeviceApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$limit = 0; // int | Maximum number of matching items to return. Omit it or send 0 to return every item from `offset` onwards.
$offset = 0; // int | Number of matching items to skip.
$include_api_key_scopes = True; // bool | Set to true to include `api_key_scopes` for slots with an active key. Other device responses omit this field.

try {
    $result = $apiInstance->listDevices($limit, $offset, $include_api_key_scopes);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DeviceApi->listDevices: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **limit** | **int**| Maximum number of matching items to return. Omit it or send 0 to return every item from &#x60;offset&#x60; onwards. | [optional] [default to 0] |
| **offset** | **int**| Number of matching items to skip. | [optional] [default to 0] |
| **include_api_key_scopes** | **bool**| Set to true to include &#x60;api_key_scopes&#x60; for slots with an active key. Other device responses omit this field. | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\DeviceListResponse**](../Model/DeviceListResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `loginDevice()`

```php
loginDevice($device_id): \SdkWhatsappWebMultiDevice\Model\DeviceLoginResponse
```

Login a device with QR code

Start QR pairing for a specific device slot and return a link to the QR image to scan. While any Device API key is active, fetch the signed qr_link using the same Authorization header. Treat it as a pairing credential.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure HTTP basic authorization: basicAuth
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()
              ->setUsername('YOUR_USERNAME')
              ->setPassword('YOUR_PASSWORD');

// Configure Bearer (Device API key) authorization: deviceBearer
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new SdkWhatsappWebMultiDevice\Api\DeviceApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$device_id = 'device_id_example'; // string | Device ID

try {
    $result = $apiInstance->loginDevice($device_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DeviceApi->loginDevice: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **device_id** | **string**| Device ID | |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\DeviceLoginResponse**](../Model/DeviceLoginResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `loginDeviceWithCode()`

```php
loginDeviceWithCode($device_id, $login_device_with_code_request): \SdkWhatsappWebMultiDevice\Model\DeviceLoginWithCodeResponse
```

Login a device with pairing code

Start pairing-code login for a specific device slot and return the code to enter on the phone.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure HTTP basic authorization: basicAuth
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()
              ->setUsername('YOUR_USERNAME')
              ->setPassword('YOUR_PASSWORD');

// Configure Bearer (Device API key) authorization: deviceBearer
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new SdkWhatsappWebMultiDevice\Api\DeviceApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$device_id = 'device_id_example'; // string | Device ID
$login_device_with_code_request = new \SdkWhatsappWebMultiDevice\Model\LoginDeviceWithCodeRequest(); // \SdkWhatsappWebMultiDevice\Model\LoginDeviceWithCodeRequest

try {
    $result = $apiInstance->loginDeviceWithCode($device_id, $login_device_with_code_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DeviceApi->loginDeviceWithCode: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **device_id** | **string**| Device ID | |
| **login_device_with_code_request** | [**\SdkWhatsappWebMultiDevice\Model\LoginDeviceWithCodeRequest**](../Model/LoginDeviceWithCodeRequest.md)|  | |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\DeviceLoginWithCodeResponse**](../Model/DeviceLoginWithCodeResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `logoutDevice()`

```php
logoutDevice($device_id): \SdkWhatsappWebMultiDevice\Model\GenericResponse
```

Logout device

Logs a specific device out of WhatsApp and clears its session, but keeps the device slot (id and display name) so it can be re-paired under the same id. To remove the slot entirely, use DELETE /devices/{device_id}.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure HTTP basic authorization: basicAuth
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()
              ->setUsername('YOUR_USERNAME')
              ->setPassword('YOUR_PASSWORD');

// Configure Bearer (Device API key) authorization: deviceBearer
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new SdkWhatsappWebMultiDevice\Api\DeviceApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$device_id = 'device_id_example'; // string | Device ID

try {
    $result = $apiInstance->logoutDevice($device_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DeviceApi->logoutDevice: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **device_id** | **string**| Device ID | |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\GenericResponse**](../Model/GenericResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `openDeviceWebSocket()`

```php
openDeviceWebSocket($device_id, $events)
```

Subscribe to one device's events over WebSocket

Use a WebSocket client for this upgrade. A Device API key selects its own slot. With Basic Auth, include the exact device_id to receive events. FETCH_DEVICES replies only to the requester with the selected slot. For Device API keys, device.qr and passkey notifications also require whatsapp:session. GOWA omits payload.raw even with events=*.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure HTTP basic authorization: basicAuth
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()
              ->setUsername('YOUR_USERNAME')
              ->setPassword('YOUR_PASSWORD');

// Configure Bearer (Device API key) authorization: deviceBearer
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new SdkWhatsappWebMultiDevice\Api\DeviceApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$device_id = 'device_id_example'; // string | Exact slot ID for Basic Auth. A Device API key also accepts a JID resolving to its own slot.
$events = message,message.ack; // string | Comma-separated webhook event names or * for all permitted WEBHOOK_EVENT frames.

try {
    $apiInstance->openDeviceWebSocket($device_id, $events);
} catch (Exception $e) {
    echo 'Exception when calling DeviceApi->openDeviceWebSocket: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **device_id** | **string**| Exact slot ID for Basic Auth. A Device API key also accepts a JID resolving to its own slot. | [optional] |
| **events** | **string**| Comma-separated webhook event names or * for all permitted WEBHOOK_EVENT frames. | [optional] |

### Return type

void (empty response body)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: Not defined

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `reconnectDevice()`

```php
reconnectDevice($device_id): \SdkWhatsappWebMultiDevice\Model\GenericResponse
```

Reconnect device

Reconnect a specific device to WhatsApp

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure HTTP basic authorization: basicAuth
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()
              ->setUsername('YOUR_USERNAME')
              ->setPassword('YOUR_PASSWORD');

// Configure Bearer (Device API key) authorization: deviceBearer
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new SdkWhatsappWebMultiDevice\Api\DeviceApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$device_id = 'device_id_example'; // string | Device ID

try {
    $result = $apiInstance->reconnectDevice($device_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DeviceApi->reconnectDevice: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **device_id** | **string**| Device ID | |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\GenericResponse**](../Model/GenericResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `removeDevice()`

```php
removeDevice($device_id): \SdkWhatsappWebMultiDevice\Model\GenericResponse
```

Remove a device

Remove a device slot from the server. This also logs it out of WhatsApp and clears its session and the chat data of the account it is paired with. A device that was logged out first can keep that account's chat data. To log out while keeping the slot, use the logout endpoint instead.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure HTTP basic authorization: basicAuth
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()
              ->setUsername('YOUR_USERNAME')
              ->setPassword('YOUR_PASSWORD');


$apiInstance = new SdkWhatsappWebMultiDevice\Api\DeviceApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$device_id = 'device_id_example'; // string | Device ID

try {
    $result = $apiInstance->removeDevice($device_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DeviceApi->removeDevice: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **device_id** | **string**| Device ID | |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\GenericResponse**](../Model/GenericResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `revokeDeviceApiKey()`

```php
revokeDeviceApiKey($device_id): \SdkWhatsappWebMultiDevice\Model\RevokeDeviceApiKey200Response
```

Revoke the device's API key and restore Basic Auth

Disconnects existing WebSockets for this device. Basic Auth and applicable MCP OAuth grants regain access immediately. To keep the device protected when replacing a leaked key, rotate it instead.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure HTTP basic authorization: basicAuth
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()
              ->setUsername('YOUR_USERNAME')
              ->setPassword('YOUR_PASSWORD');


$apiInstance = new SdkWhatsappWebMultiDevice\Api\DeviceApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$device_id = sales-1; // string | Exact registered device ID.

try {
    $result = $apiInstance->revokeDeviceApiKey($device_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DeviceApi->revokeDeviceApiKey: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **device_id** | **string**| Exact registered device ID. | |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\RevokeDeviceApiKey200Response**](../Model/RevokeDeviceApiKey200Response.md)

### Authorization

[basicAuth](../../README.md#basicAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `rotateDeviceApiKey()`

```php
rotateDeviceApiKey($device_id, $device_api_key_request): \SdkWhatsappWebMultiDevice\Model\GenerateDeviceApiKey200Response
```

Replace an active Device API key

Omit the body to keep the current scopes. Supply a complete scopes array to replace them. The old key becomes invalid immediately and existing WebSockets for this device disconnect.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure HTTP basic authorization: basicAuth
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()
              ->setUsername('YOUR_USERNAME')
              ->setPassword('YOUR_PASSWORD');


$apiInstance = new SdkWhatsappWebMultiDevice\Api\DeviceApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$device_id = sales-1; // string | Exact registered device ID.
$device_api_key_request = new \SdkWhatsappWebMultiDevice\Model\DeviceApiKeyRequest(); // \SdkWhatsappWebMultiDevice\Model\DeviceApiKeyRequest

try {
    $result = $apiInstance->rotateDeviceApiKey($device_id, $device_api_key_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DeviceApi->rotateDeviceApiKey: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **device_id** | **string**| Exact registered device ID. | |
| **device_api_key_request** | [**\SdkWhatsappWebMultiDevice\Model\DeviceApiKeyRequest**](../Model/DeviceApiKeyRequest.md)|  | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\GenerateDeviceApiKey200Response**](../Model/GenerateDeviceApiKey200Response.md)

### Authorization

[basicAuth](../../README.md#basicAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `setDeviceProxy()`

```php
setDeviceProxy($device_id, $set_device_proxy_request): \SdkWhatsappWebMultiDevice\Model\SetDeviceProxy200Response
```

Set device proxy

Route this device's WhatsApp websocket and media through its own proxy. An empty `proxy_url` returns the device to `WHATSAPP_PROXY`. A connected device reconnects to apply the change (`reconnected: true`); otherwise the proxy applies at the next login.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure HTTP basic authorization: basicAuth
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()
              ->setUsername('YOUR_USERNAME')
              ->setPassword('YOUR_PASSWORD');


$apiInstance = new SdkWhatsappWebMultiDevice\Api\DeviceApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$device_id = 'device_id_example'; // string | Device ID
$set_device_proxy_request = new \SdkWhatsappWebMultiDevice\Model\SetDeviceProxyRequest(); // \SdkWhatsappWebMultiDevice\Model\SetDeviceProxyRequest

try {
    $result = $apiInstance->setDeviceProxy($device_id, $set_device_proxy_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DeviceApi->setDeviceProxy: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **device_id** | **string**| Device ID | |
| **set_device_proxy_request** | [**\SdkWhatsappWebMultiDevice\Model\SetDeviceProxyRequest**](../Model/SetDeviceProxyRequest.md)|  | |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\SetDeviceProxy200Response**](../Model/SetDeviceProxy200Response.md)

### Authorization

[basicAuth](../../README.md#basicAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateDeviceWebhook()`

```php
updateDeviceWebhook($device_id, $update_device_webhook_request): \SdkWhatsappWebMultiDevice\Model\DeviceWebhookResponse
```

Set device webhook configuration

Set a custom webhook configuration for a specific device. When set, webhook events for this device will be sent to this URL instead of the global webhook URL. Device-level `webhook_secret`, `webhook_events`, and `webhook_insecure_skip_verify` override the global webhook settings for this device.  Omit fields to keep their current values. Changing the URL list clears the signing secret and custom headers unless supplied again in this request. An empty URL restores global delivery. Use an empty secret or an empty header object to clear just those credentials.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure HTTP basic authorization: basicAuth
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()
              ->setUsername('YOUR_USERNAME')
              ->setPassword('YOUR_PASSWORD');


$apiInstance = new SdkWhatsappWebMultiDevice\Api\DeviceApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$device_id = 'device_id_example'; // string | Device ID
$update_device_webhook_request = new \SdkWhatsappWebMultiDevice\Model\UpdateDeviceWebhookRequest(); // \SdkWhatsappWebMultiDevice\Model\UpdateDeviceWebhookRequest

try {
    $result = $apiInstance->updateDeviceWebhook($device_id, $update_device_webhook_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DeviceApi->updateDeviceWebhook: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **device_id** | **string**| Device ID | |
| **update_device_webhook_request** | [**\SdkWhatsappWebMultiDevice\Model\UpdateDeviceWebhookRequest**](../Model/UpdateDeviceWebhookRequest.md)|  | |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\DeviceWebhookResponse**](../Model/DeviceWebhookResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
