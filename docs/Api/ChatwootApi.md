# SdkWhatsappWebMultiDevice\ChatwootApi

Chatwoot integration for customer support

All URIs are relative to http://localhost:3000, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**chatwootDeleteDeviceConfig()**](ChatwootApi.md#chatwootDeleteDeviceConfig) | **DELETE** /devices/{device_id}/chatwoot/config | Delete a device&#39;s Chatwoot config |
| [**chatwootDeviceWebhook()**](ChatwootApi.md#chatwootDeviceWebhook) | **POST** /chatwoot/webhook/{device_id} | Per-device Chatwoot webhook endpoint |
| [**chatwootGetDeviceConfig()**](ChatwootApi.md#chatwootGetDeviceConfig) | **GET** /devices/{device_id}/chatwoot/config | Get a device&#39;s Chatwoot config |
| [**chatwootListConfigs()**](ChatwootApi.md#chatwootListConfigs) | **GET** /chatwoot/configs | List per-device Chatwoot configs |
| [**chatwootSyncHistory()**](ChatwootApi.md#chatwootSyncHistory) | **POST** /chatwoot/sync | Sync message history to Chatwoot |
| [**chatwootSyncStatus()**](ChatwootApi.md#chatwootSyncStatus) | **GET** /chatwoot/sync/status | Get Chatwoot sync progress |
| [**chatwootUpsertDeviceConfig()**](ChatwootApi.md#chatwootUpsertDeviceConfig) | **PUT** /devices/{device_id}/chatwoot/config | Create or update a device&#39;s Chatwoot config |
| [**chatwootWebhook()**](ChatwootApi.md#chatwootWebhook) | **POST** /chatwoot/webhook | Chatwoot webhook endpoint |


## `chatwootDeleteDeviceConfig()`

```php
chatwootDeleteDeviceConfig($device_id): \SdkWhatsappWebMultiDevice\Model\ChatwootDeleteDeviceConfig200Response
```

Delete a device's Chatwoot config

Removes the device's Chatwoot routing config along with its stored message links (stale links would otherwise keep answering reverse lookups for the old destination after a rebind).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure HTTP basic authorization: basicAuth
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()
              ->setUsername('YOUR_USERNAME')
              ->setPassword('YOUR_PASSWORD');


$apiInstance = new SdkWhatsappWebMultiDevice\Api\ChatwootApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$device_id = my-device-id; // string | Device ID (or WhatsApp JID) whose Chatwoot config is addressed

try {
    $result = $apiInstance->chatwootDeleteDeviceConfig($device_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ChatwootApi->chatwootDeleteDeviceConfig: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **device_id** | **string**| Device ID (or WhatsApp JID) whose Chatwoot config is addressed | |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\ChatwootDeleteDeviceConfig200Response**](../Model/ChatwootDeleteDeviceConfig200Response.md)

### Authorization

[basicAuth](../../README.md#basicAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `chatwootDeviceWebhook()`

```php
chatwootDeviceWebhook($device_id, $body)
```

Per-device Chatwoot webhook endpoint

Per-device variant of the Chatwoot webhook: configure each device's Chatwoot inbox to POST here (the URL is returned as `webhook_url` by the device config endpoints) so agent replies route deterministically to that device. Route-by-config: in addition to the optional secret, the payload's account and inbox must match the device's stored config or the request is rejected with 401. Unknown device ids and non-message events are acknowledged with 200 and ignored. The request is authenticated like `/chatwoot/webhook`, with the device config's `webhook_secret` when it has one and CHATWOOT_WEBHOOK_SECRET otherwise.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure HTTP basic authorization: basicAuth
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()
              ->setUsername('YOUR_USERNAME')
              ->setPassword('YOUR_PASSWORD');


$apiInstance = new SdkWhatsappWebMultiDevice\Api\ChatwootApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$device_id = 'device_id_example'; // string | Device ID (or WhatsApp JID) the webhook is bound to
$body = array('key' => new \stdClass); // object

try {
    $apiInstance->chatwootDeviceWebhook($device_id, $body);
} catch (Exception $e) {
    echo 'Exception when calling ChatwootApi->chatwootDeviceWebhook: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **device_id** | **string**| Device ID (or WhatsApp JID) the webhook is bound to | |
| **body** | **object**|  | [optional] |

### Return type

void (empty response body)

### Authorization

[basicAuth](../../README.md#basicAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: Not defined

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `chatwootGetDeviceConfig()`

```php
chatwootGetDeviceConfig($device_id): \SdkWhatsappWebMultiDevice\Model\ChatwootGetDeviceConfig200Response
```

Get a device's Chatwoot config

Returns the per-device Chatwoot routing config (API token masked).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure HTTP basic authorization: basicAuth
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()
              ->setUsername('YOUR_USERNAME')
              ->setPassword('YOUR_PASSWORD');


$apiInstance = new SdkWhatsappWebMultiDevice\Api\ChatwootApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$device_id = my-device-id; // string | Device ID (or WhatsApp JID) whose Chatwoot config is addressed

try {
    $result = $apiInstance->chatwootGetDeviceConfig($device_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ChatwootApi->chatwootGetDeviceConfig: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **device_id** | **string**| Device ID (or WhatsApp JID) whose Chatwoot config is addressed | |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\ChatwootGetDeviceConfig200Response**](../Model/ChatwootGetDeviceConfig200Response.md)

### Authorization

[basicAuth](../../README.md#basicAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `chatwootListConfigs()`

```php
chatwootListConfigs($limit, $offset): \SdkWhatsappWebMultiDevice\Model\ChatwootListConfigs200Response
```

List per-device Chatwoot configs

Lists stored per-device Chatwoot routing configurations in device ID order. This management route is available when CHATWOOT_ENABLED is true and requires no device selector. Each row includes a masked API token and a boolean indicating whether a per-device webhook secret is set.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure HTTP basic authorization: basicAuth
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()
              ->setUsername('YOUR_USERNAME')
              ->setPassword('YOUR_PASSWORD');


$apiInstance = new SdkWhatsappWebMultiDevice\Api\ChatwootApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$limit = 0; // int | Maximum number of matching items to return. Omit it or send 0 to return every item from `offset` onwards.
$offset = 0; // int | Number of matching items to skip.

try {
    $result = $apiInstance->chatwootListConfigs($limit, $offset);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ChatwootApi->chatwootListConfigs: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **limit** | **int**| Maximum number of matching items to return. Omit it or send 0 to return every item from &#x60;offset&#x60; onwards. | [optional] [default to 0] |
| **offset** | **int**| Number of matching items to skip. | [optional] [default to 0] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\ChatwootListConfigs200Response**](../Model/ChatwootListConfigs200Response.md)

### Authorization

[basicAuth](../../README.md#basicAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `chatwootSyncHistory()`

```php
chatwootSyncHistory($chatwoot_sync_history_request): \SdkWhatsappWebMultiDevice\Model\ChatwootSyncResponse
```

Sync message history to Chatwoot

Initiates a background sync of WhatsApp message history to Chatwoot. Messages from the configured number of days will be imported. This endpoint requires CHATWOOT_ENABLED=true in configuration.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure HTTP basic authorization: basicAuth
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()
              ->setUsername('YOUR_USERNAME')
              ->setPassword('YOUR_PASSWORD');


$apiInstance = new SdkWhatsappWebMultiDevice\Api\ChatwootApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$chatwoot_sync_history_request = new \SdkWhatsappWebMultiDevice\Model\ChatwootSyncHistoryRequest(); // \SdkWhatsappWebMultiDevice\Model\ChatwootSyncHistoryRequest

try {
    $result = $apiInstance->chatwootSyncHistory($chatwoot_sync_history_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ChatwootApi->chatwootSyncHistory: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **chatwoot_sync_history_request** | [**\SdkWhatsappWebMultiDevice\Model\ChatwootSyncHistoryRequest**](../Model/ChatwootSyncHistoryRequest.md)|  | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\ChatwootSyncResponse**](../Model/ChatwootSyncResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `chatwootSyncStatus()`

```php
chatwootSyncStatus($device_id): \SdkWhatsappWebMultiDevice\Model\ChatwootSyncStatusResponse
```

Get Chatwoot sync progress

Returns the current sync progress for a device

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure HTTP basic authorization: basicAuth
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()
              ->setUsername('YOUR_USERNAME')
              ->setPassword('YOUR_PASSWORD');


$apiInstance = new SdkWhatsappWebMultiDevice\Api\ChatwootApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$device_id = 'device_id_example'; // string | Device ID to check sync status for

try {
    $result = $apiInstance->chatwootSyncStatus($device_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ChatwootApi->chatwootSyncStatus: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **device_id** | **string**| Device ID to check sync status for | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\ChatwootSyncStatusResponse**](../Model/ChatwootSyncStatusResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `chatwootUpsertDeviceConfig()`

```php
chatwootUpsertDeviceConfig($device_id, $chatwoot_upsert_device_config_request): \SdkWhatsappWebMultiDevice\Model\ChatwootUpsertDeviceConfig200Response
```

Create or update a device's Chatwoot config

Routes this device's messages to its own Chatwoot destination (URL + account + inbox + token) instead of the global CHATWOOT_* env config. The URL is canonicalized and validated (http/https only, no embedded credentials, hosts resolving to private/loopback/link-local/metadata addresses are rejected unless allowlisted via CHATWOOT_ALLOWED_HOSTS). On update, an empty `api_token` — or the masked value echoed back from a GET — keeps the stored token. Changing the routing identity (url/account/inbox) is rejected with 409 once the config has linked conversations; delete and recreate the config to rebind. With `auto_create` and no `inbox_id`, GOWA reuses the API-channel inbox whose webhook points at this device's webhook URL or creates one, then stores its id and signing secret. Set CHATWOOT_WEBHOOK_URL to a public HTTP(S) URL. Supply a new token when provisioning on a different server. An explicit `inbox_id` always selects manual setup.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure HTTP basic authorization: basicAuth
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()
              ->setUsername('YOUR_USERNAME')
              ->setPassword('YOUR_PASSWORD');


$apiInstance = new SdkWhatsappWebMultiDevice\Api\ChatwootApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$device_id = my-device-id; // string | Device ID (or WhatsApp JID) whose Chatwoot config is addressed
$chatwoot_upsert_device_config_request = new \SdkWhatsappWebMultiDevice\Model\ChatwootUpsertDeviceConfigRequest(); // \SdkWhatsappWebMultiDevice\Model\ChatwootUpsertDeviceConfigRequest

try {
    $result = $apiInstance->chatwootUpsertDeviceConfig($device_id, $chatwoot_upsert_device_config_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ChatwootApi->chatwootUpsertDeviceConfig: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **device_id** | **string**| Device ID (or WhatsApp JID) whose Chatwoot config is addressed | |
| **chatwoot_upsert_device_config_request** | [**\SdkWhatsappWebMultiDevice\Model\ChatwootUpsertDeviceConfigRequest**](../Model/ChatwootUpsertDeviceConfigRequest.md)|  | |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\ChatwootUpsertDeviceConfig200Response**](../Model/ChatwootUpsertDeviceConfig200Response.md)

### Authorization

[basicAuth](../../README.md#basicAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `chatwootWebhook()`

```php
chatwootWebhook($x_chatwoot_signature, $x_chatwoot_timestamp, $secret, $body)
```

Chatwoot webhook endpoint

Receives webhook events from Chatwoot and sends messages to WhatsApp. Configure this URL in your Chatwoot inbox webhook settings.  When CHATWOOT_WEBHOOK_SECRET is set the request must prove knowledge of it. Recommended: Chatwoot's own signature, sent by Chatwoot when the API channel has a webhook secret — `X-Chatwoot-Timestamp` (unix seconds) and `X-Chatwoot-Signature: sha256=<hex HMAC-SHA256 of \"<timestamp>.<raw body>\">`. The timestamp must be within CHATWOOT_WEBHOOK_SIGNATURE_TOLERANCE (5m by default) of the server clock. Also accepted: `X-Hub-Signature-256` (HMAC-SHA256 of the raw body), the secret in `X-Chatwoot-Webhook-Secret` or `X-Gowa-Chatwoot-Secret`, or the `secret` query parameter (discouraged: the secret then appears in URLs and logs).  The secret that applies is the secret of the device the payload is routed to: that device config's `webhook_secret` when it has one (the global secret is then not accepted for it), CHATWOOT_WEBHOOK_SECRET otherwise and when no device resolves. A Chatwoot-signed request that was already accepted (answered 2xx) inside the tolerance window is acknowledged with 200 and not acted on again. One that was answered with any other status is not remembered, so sending the identical request again is handled.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure HTTP basic authorization: basicAuth
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()
              ->setUsername('YOUR_USERNAME')
              ->setPassword('YOUR_PASSWORD');


$apiInstance = new SdkWhatsappWebMultiDevice\Api\ChatwootApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$x_chatwoot_signature = 'x_chatwoot_signature_example'; // string | Chatwoot signature: sha256=<hex HMAC-SHA256 of \"<timestamp>.<raw body>\" keyed with the webhook secret>
$x_chatwoot_timestamp = 'x_chatwoot_timestamp_example'; // string | Unix time (seconds) the webhook was signed at
$secret = 'secret_example'; // string | The webhook secret. Discouraged; prefer the signature headers.
$body = array('key' => new \stdClass); // object

try {
    $apiInstance->chatwootWebhook($x_chatwoot_signature, $x_chatwoot_timestamp, $secret, $body);
} catch (Exception $e) {
    echo 'Exception when calling ChatwootApi->chatwootWebhook: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **x_chatwoot_signature** | **string**| Chatwoot signature: sha256&#x3D;&lt;hex HMAC-SHA256 of \&quot;&lt;timestamp&gt;.&lt;raw body&gt;\&quot; keyed with the webhook secret&gt; | [optional] |
| **x_chatwoot_timestamp** | **string**| Unix time (seconds) the webhook was signed at | [optional] |
| **secret** | **string**| The webhook secret. Discouraged; prefer the signature headers. | [optional] |
| **body** | **object**|  | [optional] |

### Return type

void (empty response body)

### Authorization

[basicAuth](../../README.md#basicAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
