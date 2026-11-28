# SdkWhatsappWebMultiDevice\CallApi

Call management (reject incoming calls)

All URIs are relative to http://localhost:3000, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**listCallLogs()**](CallApi.md#listCallLogs) | **GET** /call/logs | Get list of call logs |
| [**rejectCall()**](CallApi.md#rejectCall) | **POST** /call/reject | Reject an incoming call |


## `listCallLogs()`

```php
listCallLogs($x_device_id, $limit, $offset, $chat_jid): \SdkWhatsappWebMultiDevice\Model\CallLogListResponse
```

Get list of call logs

List the incoming calls recorded for the current device, newest first.  Calls are captured by the `call.offer` handler, so the log covers incoming calls that arrived while the device was connected. Outgoing calls, call duration and answered/ended outcomes are not tracked yet.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure HTTP basic authorization: basicAuth
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()
              ->setUsername('YOUR_USERNAME')
              ->setPassword('YOUR_PASSWORD');


$apiInstance = new SdkWhatsappWebMultiDevice\Api\CallApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$x_device_id = my-device-id; // string | Device identifier for multi-device support. Required when multiple devices are registered. If only one device is registered, it will be used as the default. Can also be provided as `device_id` query parameter.
$limit = 25; // int | Maximum number of call logs to return
$offset = 0; // int | Number of call logs to skip (for pagination)
$chat_jid = 6289685028129@s.whatsapp.net; // string | Only return calls belonging to this chat JID

try {
    $result = $apiInstance->listCallLogs($x_device_id, $limit, $offset, $chat_jid);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CallApi->listCallLogs: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **x_device_id** | **string**| Device identifier for multi-device support. Required when multiple devices are registered. If only one device is registered, it will be used as the default. Can also be provided as &#x60;device_id&#x60; query parameter. | [optional] |
| **limit** | **int**| Maximum number of call logs to return | [optional] [default to 25] |
| **offset** | **int**| Number of call logs to skip (for pagination) | [optional] [default to 0] |
| **chat_jid** | **string**| Only return calls belonging to this chat JID | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\CallLogListResponse**](../Model/CallLogListResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `rejectCall()`

```php
rejectCall($reject_call_request, $x_device_id): \SdkWhatsappWebMultiDevice\Model\GenericResponse
```

Reject an incoming call

Programmatically reject a specific incoming call. This endpoint allows selective call rejection based on your application logic (e.g., time-of-day rules, caller whitelists, agent availability).  The call must still be ringing — rejection will fail if the call has already ended or been answered.  This is complementary to the auto-reject feature (`WHATSAPP_AUTO_REJECT_CALL=true`) which rejects all incoming calls globally. Use this API for fine-grained control.  **Required fields from webhook:** - `caller_jid`: Use `payload.from` from the `call.offer` webhook event - `call_id`: Use `payload.call_id` from the `call.offer` webhook event

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure HTTP basic authorization: basicAuth
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()
              ->setUsername('YOUR_USERNAME')
              ->setPassword('YOUR_PASSWORD');


$apiInstance = new SdkWhatsappWebMultiDevice\Api\CallApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$reject_call_request = new \SdkWhatsappWebMultiDevice\Model\RejectCallRequest(); // \SdkWhatsappWebMultiDevice\Model\RejectCallRequest
$x_device_id = my-device-id; // string | Device identifier for multi-device support. Required when multiple devices are registered. If only one device is registered, it will be used as the default. Can also be provided as `device_id` query parameter.

try {
    $result = $apiInstance->rejectCall($reject_call_request, $x_device_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CallApi->rejectCall: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **reject_call_request** | [**\SdkWhatsappWebMultiDevice\Model\RejectCallRequest**](../Model/RejectCallRequest.md)|  | |
| **x_device_id** | **string**| Device identifier for multi-device support. Required when multiple devices are registered. If only one device is registered, it will be used as the default. Can also be provided as &#x60;device_id&#x60; query parameter. | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\GenericResponse**](../Model/GenericResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
