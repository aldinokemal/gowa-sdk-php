# SdkWhatsappWebMultiDevice\SendApi

Send Message (Text/Image/File/Video).

All URIs are relative to http://localhost:3000, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**cancelBlast()**](SendApi.md#cancelBlast) | **POST** /send/blasts/{id}/cancel | Cancel a Blast |
| [**cancelScheduledSend()**](SendApi.md#cancelScheduledSend) | **POST** /send/schedules/{schedule_id}/cancel | Cancel a scheduled send |
| [**createBlast()**](SendApi.md#createBlast) | **POST** /send/blasts | Create a Blast |
| [**getBlast()**](SendApi.md#getBlast) | **GET** /send/blasts/{id} | Get a Blast |
| [**getScheduledSend()**](SendApi.md#getScheduledSend) | **GET** /send/schedules/{schedule_id} | Get a scheduled send |
| [**listBlastRecipients()**](SendApi.md#listBlastRecipients) | **GET** /send/blasts/{id}/recipients | List Blast recipients |
| [**listBlasts()**](SendApi.md#listBlasts) | **GET** /send/blasts | List Blasts |
| [**listScheduledSends()**](SendApi.md#listScheduledSends) | **GET** /send/schedules | List scheduled sends |
| [**pauseBlast()**](SendApi.md#pauseBlast) | **POST** /send/blasts/{id}/pause | Pause a Blast |
| [**pauseScheduledSend()**](SendApi.md#pauseScheduledSend) | **POST** /send/schedules/{schedule_id}/pause | Pause a scheduled send |
| [**previewBlast()**](SendApi.md#previewBlast) | **POST** /send/blasts/preview | Preview a Blast |
| [**resumeBlast()**](SendApi.md#resumeBlast) | **POST** /send/blasts/{id}/resume | Resume a Blast |
| [**resumeScheduledSend()**](SendApi.md#resumeScheduledSend) | **POST** /send/schedules/{schedule_id}/resume | Resume a paused scheduled send |
| [**sendAudio()**](SendApi.md#sendAudio) | **POST** /send/audio | Send Audio |
| [**sendChatPresence()**](SendApi.md#sendChatPresence) | **POST** /send/chat-presence | Send chat presence (typing indicator) |
| [**sendContact()**](SendApi.md#sendContact) | **POST** /send/contact | Send Contact |
| [**sendFile()**](SendApi.md#sendFile) | **POST** /send/file | Send File |
| [**sendImage()**](SendApi.md#sendImage) | **POST** /send/image | Send Image |
| [**sendInteractive()**](SendApi.md#sendInteractive) | **POST** /send/interactive | Send an experimental interactive message |
| [**sendInteractiveReply()**](SendApi.md#sendInteractiveReply) | **POST** /send/interactive-reply | Answer a received list, buttons, template or native-flow message (experimental) |
| [**sendLink()**](SendApi.md#sendLink) | **POST** /send/link | Send Link |
| [**sendLocation()**](SendApi.md#sendLocation) | **POST** /send/location | Send Location |
| [**sendMessage()**](SendApi.md#sendMessage) | **POST** /send/message | Send Message |
| [**sendPoll()**](SendApi.md#sendPoll) | **POST** /send/poll | Create a poll |
| [**sendPresence()**](SendApi.md#sendPresence) | **POST** /send/presence | Send presence status |
| [**sendSticker()**](SendApi.md#sendSticker) | **POST** /send/sticker | Send Sticker |
| [**sendVideo()**](SendApi.md#sendVideo) | **POST** /send/video | Send Video |


## `cancelBlast()`

```php
cancelBlast($id, $x_device_id): \SdkWhatsappWebMultiDevice\Model\BlastSummaryResponse
```

Cancel a Blast

Cancels a queued, running, or paused Blast and marks pending rows cancelled immediately. A row already marked `sending` can still finish, even if its attachment is still uploading. Poll the summary until `sending` reaches zero.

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\SendApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string | ID returned in the Blast summary.
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.

try {
    $result = $apiInstance->cancelBlast($id, $x_device_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SendApi->cancelBlast: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| ID returned in the Blast summary. | |
| **x_device_id** | **string**| Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the &#x60;device_id&#x60; query parameter. Use &#x60;%20&#x60; for a space and &#x60;%2B&#x60; for a plus in both the header and query. A raw &#x60;+&#x60; in the header means a space on existing REST routes and a literal plus on &#x60;/send/blasts&#x60; and its subroutes. Query strings always interpret a raw &#x60;+&#x60; as a space. | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\BlastSummaryResponse**](../Model/BlastSummaryResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`, `text/plain`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `cancelScheduledSend()`

```php
cancelScheduledSend($schedule_id, $x_device_id): \SdkWhatsappWebMultiDevice\Model\GenericResponse
```

Cancel a scheduled send

Cancels an active, paused, or failed schedule so it never sends again. Its stored media is removed.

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\SendApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$schedule_id = 'schedule_id_example'; // string | Schedule ID returned as `schedule_id` by a scheduled send
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.

try {
    $result = $apiInstance->cancelScheduledSend($schedule_id, $x_device_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SendApi->cancelScheduledSend: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **schedule_id** | **string**| Schedule ID returned as &#x60;schedule_id&#x60; by a scheduled send | |
| **x_device_id** | **string**| Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the &#x60;device_id&#x60; query parameter. Use &#x60;%20&#x60; for a space and &#x60;%2B&#x60; for a plus in both the header and query. A raw &#x60;+&#x60; in the header means a space on existing REST routes and a literal plus on &#x60;/send/blasts&#x60; and its subroutes. Query strings always interpret a raw &#x60;+&#x60; as a space. | [optional] |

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

## `createBlast()`

```php
createBlast($recipients_csv, $name, $message_type, $x_device_id, $idempotency_key, $sender_ref, $template, $interval_seconds, $scheduled_at, $timezone, $image, $video, $file): \SdkWhatsappWebMultiDevice\Model\BlastSummaryResponse
```

Create a Blast

Queue a one-time Blast to private WhatsApp recipients who have consented to receive the message. The server revalidates the entire request and rejects it if any row is invalid or if there are no valid recipients. Sends start when due and the original account is online. The original CSV file is discarded after processing. Pass the `sender_ref` returned by a full preview to require the same sending account. Without it, direct REST creation uses the account paired at submission time.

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\SendApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$recipients_csv = '/path/to/file.txt'; // \SplFileObject
$name = 'name_example'; // string
$message_type = 'message_type_example'; // string
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.
$idempotency_key = sdk-blast-appointments-01; // string | Omit this header or send it once with 1 to 255 printable ASCII characters. Empty or repeated headers return 400 INVALID_IDEMPOTENCY_KEY. Retrying the same request with the same key, account and slot returns the stored Blast even after a restart, cancellation or the scheduled time. Deleting the slot clears this record and invalidates old Blast IDs and sender references even if you reuse the alias. An unpaired slot returns 409 DEVICE_NOT_READY. Reusing the key in that slot with different content or a different paired account returns 409 IDEMPOTENCY_KEY_REUSED.
$sender_ref = 'sender_ref_example'; // string | Optional sender check. Copy `results.sender_ref` from the full preview unchanged.
$template = 'template_example'; // string
$interval_seconds = 2; // int
$scheduled_at = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Future RFC 3339 start time through year 9999 UTC. Omit to queue for sending now.
$timezone = 'timezone_example'; // string
$image = '/path/to/file.txt'; // \SplFileObject
$video = '/path/to/file.txt'; // \SplFileObject
$file = '/path/to/file.txt'; // \SplFileObject

try {
    $result = $apiInstance->createBlast($recipients_csv, $name, $message_type, $x_device_id, $idempotency_key, $sender_ref, $template, $interval_seconds, $scheduled_at, $timezone, $image, $video, $file);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SendApi->createBlast: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **recipients_csv** | **\SplFileObject****\SplFileObject**|  | |
| **name** | **string**|  | |
| **message_type** | **string**|  | |
| **x_device_id** | **string**| Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the &#x60;device_id&#x60; query parameter. Use &#x60;%20&#x60; for a space and &#x60;%2B&#x60; for a plus in both the header and query. A raw &#x60;+&#x60; in the header means a space on existing REST routes and a literal plus on &#x60;/send/blasts&#x60; and its subroutes. Query strings always interpret a raw &#x60;+&#x60; as a space. | [optional] |
| **idempotency_key** | **string**| Omit this header or send it once with 1 to 255 printable ASCII characters. Empty or repeated headers return 400 INVALID_IDEMPOTENCY_KEY. Retrying the same request with the same key, account and slot returns the stored Blast even after a restart, cancellation or the scheduled time. Deleting the slot clears this record and invalidates old Blast IDs and sender references even if you reuse the alias. An unpaired slot returns 409 DEVICE_NOT_READY. Reusing the key in that slot with different content or a different paired account returns 409 IDEMPOTENCY_KEY_REUSED. | [optional] |
| **sender_ref** | **string**| Optional sender check. Copy &#x60;results.sender_ref&#x60; from the full preview unchanged. | [optional] |
| **template** | **string**|  | [optional] |
| **interval_seconds** | **int**|  | [optional] [default to 2] |
| **scheduled_at** | **\DateTime**| Future RFC 3339 start time through year 9999 UTC. Omit to queue for sending now. | [optional] |
| **timezone** | **string**|  | [optional] |
| **image** | **\SplFileObject****\SplFileObject**|  | [optional] |
| **video** | **\SplFileObject****\SplFileObject**|  | [optional] |
| **file** | **\SplFileObject****\SplFileObject**|  | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\BlastSummaryResponse**](../Model/BlastSummaryResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

### HTTP request headers

- **Content-Type**: `multipart/form-data`
- **Accept**: `application/json`, `text/plain`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getBlast()`

```php
getBlast($id, $x_device_id): \SdkWhatsappWebMultiDevice\Model\BlastSummaryResponse
```

Get a Blast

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\SendApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string | ID returned in the Blast summary.
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.

try {
    $result = $apiInstance->getBlast($id, $x_device_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SendApi->getBlast: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| ID returned in the Blast summary. | |
| **x_device_id** | **string**| Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the &#x60;device_id&#x60; query parameter. Use &#x60;%20&#x60; for a space and &#x60;%2B&#x60; for a plus in both the header and query. A raw &#x60;+&#x60; in the header means a space on existing REST routes and a literal plus on &#x60;/send/blasts&#x60; and its subroutes. Query strings always interpret a raw &#x60;+&#x60; as a space. | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\BlastSummaryResponse**](../Model/BlastSummaryResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`, `text/plain`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getScheduledSend()`

```php
getScheduledSend($schedule_id, $x_device_id): \SdkWhatsappWebMultiDevice\Model\ScheduleResponse
```

Get a scheduled send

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\SendApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$schedule_id = 'schedule_id_example'; // string | Schedule ID returned as `schedule_id` by a scheduled send
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.

try {
    $result = $apiInstance->getScheduledSend($schedule_id, $x_device_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SendApi->getScheduledSend: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **schedule_id** | **string**| Schedule ID returned as &#x60;schedule_id&#x60; by a scheduled send | |
| **x_device_id** | **string**| Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the &#x60;device_id&#x60; query parameter. Use &#x60;%20&#x60; for a space and &#x60;%2B&#x60; for a plus in both the header and query. A raw &#x60;+&#x60; in the header means a space on existing REST routes and a literal plus on &#x60;/send/blasts&#x60; and its subroutes. Query strings always interpret a raw &#x60;+&#x60; as a space. | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\ScheduleResponse**](../Model/ScheduleResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listBlastRecipients()`

```php
listBlastRecipients($id, $x_device_id, $status, $limit, $offset): \SdkWhatsappWebMultiDevice\Model\BlastRecipientListResponse
```

List Blast recipients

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\SendApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string | ID returned in the Blast summary.
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.
$status = new \SdkWhatsappWebMultiDevice\Model\\SdkWhatsappWebMultiDevice\Model\BlastRecipientStatus(); // \SdkWhatsappWebMultiDevice\Model\BlastRecipientStatus | Filter by recipient status.
$limit = 25; // int | Maximum number of matching items to return.
$offset = 0; // int | Number of matching items to skip.

try {
    $result = $apiInstance->listBlastRecipients($id, $x_device_id, $status, $limit, $offset);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SendApi->listBlastRecipients: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| ID returned in the Blast summary. | |
| **x_device_id** | **string**| Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the &#x60;device_id&#x60; query parameter. Use &#x60;%20&#x60; for a space and &#x60;%2B&#x60; for a plus in both the header and query. A raw &#x60;+&#x60; in the header means a space on existing REST routes and a literal plus on &#x60;/send/blasts&#x60; and its subroutes. Query strings always interpret a raw &#x60;+&#x60; as a space. | [optional] |
| **status** | [**\SdkWhatsappWebMultiDevice\Model\BlastRecipientStatus**](../Model/.md)| Filter by recipient status. | [optional] |
| **limit** | **int**| Maximum number of matching items to return. | [optional] [default to 25] |
| **offset** | **int**| Number of matching items to skip. | [optional] [default to 0] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\BlastRecipientListResponse**](../Model/BlastRecipientListResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`, `text/plain`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listBlasts()`

```php
listBlasts($x_device_id, $status, $limit, $offset): \SdkWhatsappWebMultiDevice\Model\BlastListResponse
```

List Blasts

Lists Blasts for the selected device slot.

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\SendApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.
$status = new \SdkWhatsappWebMultiDevice\Model\\SdkWhatsappWebMultiDevice\Model\BlastStatus(); // \SdkWhatsappWebMultiDevice\Model\BlastStatus | Filter by Blast status.
$limit = 25; // int | Maximum number of matching items to return.
$offset = 0; // int | Number of matching items to skip.

try {
    $result = $apiInstance->listBlasts($x_device_id, $status, $limit, $offset);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SendApi->listBlasts: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **x_device_id** | **string**| Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the &#x60;device_id&#x60; query parameter. Use &#x60;%20&#x60; for a space and &#x60;%2B&#x60; for a plus in both the header and query. A raw &#x60;+&#x60; in the header means a space on existing REST routes and a literal plus on &#x60;/send/blasts&#x60; and its subroutes. Query strings always interpret a raw &#x60;+&#x60; as a space. | [optional] |
| **status** | [**\SdkWhatsappWebMultiDevice\Model\BlastStatus**](../Model/.md)| Filter by Blast status. | [optional] |
| **limit** | **int**| Maximum number of matching items to return. | [optional] [default to 25] |
| **offset** | **int**| Number of matching items to skip. | [optional] [default to 0] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\BlastListResponse**](../Model/BlastListResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`, `text/plain`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listScheduledSends()`

```php
listScheduledSends($x_device_id, $status, $search, $message_type, $limit, $offset): \SdkWhatsappWebMultiDevice\Model\ScheduleListResponse
```

List scheduled sends

Lists the device's scheduled sends. Upcoming schedules come first (soonest next run first), followed by finished ones, newest first.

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\SendApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.
$status = 'status_example'; // string | Only schedules in this status
$search = 'search_example'; // string | Match the recipient or the message text
$message_type = 'message_type_example'; // string | Only this kind of scheduled send
$limit = 25; // int | Maximum number of matching items to return.
$offset = 0; // int | Number of matching items to skip.

try {
    $result = $apiInstance->listScheduledSends($x_device_id, $status, $search, $message_type, $limit, $offset);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SendApi->listScheduledSends: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **x_device_id** | **string**| Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the &#x60;device_id&#x60; query parameter. Use &#x60;%20&#x60; for a space and &#x60;%2B&#x60; for a plus in both the header and query. A raw &#x60;+&#x60; in the header means a space on existing REST routes and a literal plus on &#x60;/send/blasts&#x60; and its subroutes. Query strings always interpret a raw &#x60;+&#x60; as a space. | [optional] |
| **status** | **string**| Only schedules in this status | [optional] |
| **search** | **string**| Match the recipient or the message text | [optional] |
| **message_type** | **string**| Only this kind of scheduled send | [optional] |
| **limit** | **int**| Maximum number of matching items to return. | [optional] [default to 25] |
| **offset** | **int**| Number of matching items to skip. | [optional] [default to 0] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\ScheduleListResponse**](../Model/ScheduleListResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `pauseBlast()`

```php
pauseBlast($id, $x_device_id): \SdkWhatsappWebMultiDevice\Model\BlastSummaryResponse
```

Pause a Blast

Pauses a queued or running Blast. A send already in flight can finish. Once due, a paused Blast at the head of the queue blocks the next due Blast in the same slot until it is resumed or cancelled.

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\SendApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string | ID returned in the Blast summary.
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.

try {
    $result = $apiInstance->pauseBlast($id, $x_device_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SendApi->pauseBlast: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| ID returned in the Blast summary. | |
| **x_device_id** | **string**| Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the &#x60;device_id&#x60; query parameter. Use &#x60;%20&#x60; for a space and &#x60;%2B&#x60; for a plus in both the header and query. A raw &#x60;+&#x60; in the header means a space on existing REST routes and a literal plus on &#x60;/send/blasts&#x60; and its subroutes. Query strings always interpret a raw &#x60;+&#x60; as a space. | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\BlastSummaryResponse**](../Model/BlastSummaryResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`, `text/plain`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `pauseScheduledSend()`

```php
pauseScheduledSend($schedule_id, $x_device_id): \SdkWhatsappWebMultiDevice\Model\GenericResponse
```

Pause a scheduled send

Stops an active schedule from sending until it is resumed. Only an active schedule can be paused.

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\SendApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$schedule_id = 'schedule_id_example'; // string | Schedule ID returned as `schedule_id` by a scheduled send
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.

try {
    $result = $apiInstance->pauseScheduledSend($schedule_id, $x_device_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SendApi->pauseScheduledSend: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **schedule_id** | **string**| Schedule ID returned as &#x60;schedule_id&#x60; by a scheduled send | |
| **x_device_id** | **string**| Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the &#x60;device_id&#x60; query parameter. Use &#x60;%20&#x60; for a space and &#x60;%2B&#x60; for a plus in both the header and query. A raw &#x60;+&#x60; in the header means a space on existing REST routes and a literal plus on &#x60;/send/blasts&#x60; and its subroutes. Query strings always interpret a raw &#x60;+&#x60; as a space. | [optional] |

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

## `previewBlast()`

```php
previewBlast($recipients_csv, $x_device_id, $name, $message_type, $template, $interval_seconds, $scheduled_at, $timezone, $image, $video, $file): \SdkWhatsappWebMultiDevice\Model\BlastPreviewResponse
```

Preview a Blast

Check the CSV and discover template variables, or validate the full Blast request before creating it. Send only `recipients_csv` for the initial check. This mode uses the default interval and returns an empty `previews` array. A full preview renders the first three valid rows at most and validates every row, including rows outside the preview. Preview checks the number format without contacting WhatsApp or storing the upload. Before confirming consent, compare the full preview's `sender_ref` with the selected device's value from `GET /devices?include_sender_ref=true` or `GET /devices/{device_id}`. If either is missing or they differ, refresh the device and preview again. GOWA checks that it can decode images or extract a video frame.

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\SendApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$recipients_csv = '/path/to/file.txt'; // \SplFileObject | Comma-delimited UTF-8 CSV, up to 10 MiB. A UTF-8 BOM and quoted multiline fields are accepted. A `phone` header is required. Use international private numbers with 4 to 15 digits, a nonzero first digit and an optional leading plus. Duplicate digit strings are invalid. Limits are 100,000 recipient rows, 256 columns, and 256 KiB per record.
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.
$name = 'name_example'; // string | Blast name. Required for a full preview and for creation.
$message_type = 'message_type_example'; // string | Required for a full preview and for creation.
$template = 'template_example'; // string | Required for text, optional caption for media. Refer to CSV headers using `{{name}}` or `{{phone}}`. Substitution runs once for each recipient. The template and each rendered message are limited to 64 KiB. The total rendered content is limited to 32 MiB.
$interval_seconds = 56; // int | Minimum seconds before the next attempt (default 2), measured from the end of the previous attempt, including failures. That attempt's interval applies even if the next Blast uses a different interval. The sending account shares this timing across Blasts and sibling slots.
$scheduled_at = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Future RFC 3339 start time through year 9999 UTC. Omit to queue for sending now.
$timezone = 'timezone_example'; // string | IANA timezone required when scheduling a Blast.
$image = '/path/to/file.txt'; // \SplFileObject | One shared upload, required for image Blasts.
$video = '/path/to/file.txt'; // \SplFileObject | One shared upload, required for video Blasts.
$file = '/path/to/file.txt'; // \SplFileObject | One shared upload, required for file Blasts.

try {
    $result = $apiInstance->previewBlast($recipients_csv, $x_device_id, $name, $message_type, $template, $interval_seconds, $scheduled_at, $timezone, $image, $video, $file);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SendApi->previewBlast: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **recipients_csv** | **\SplFileObject****\SplFileObject**| Comma-delimited UTF-8 CSV, up to 10 MiB. A UTF-8 BOM and quoted multiline fields are accepted. A &#x60;phone&#x60; header is required. Use international private numbers with 4 to 15 digits, a nonzero first digit and an optional leading plus. Duplicate digit strings are invalid. Limits are 100,000 recipient rows, 256 columns, and 256 KiB per record. | |
| **x_device_id** | **string**| Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the &#x60;device_id&#x60; query parameter. Use &#x60;%20&#x60; for a space and &#x60;%2B&#x60; for a plus in both the header and query. A raw &#x60;+&#x60; in the header means a space on existing REST routes and a literal plus on &#x60;/send/blasts&#x60; and its subroutes. Query strings always interpret a raw &#x60;+&#x60; as a space. | [optional] |
| **name** | **string**| Blast name. Required for a full preview and for creation. | [optional] |
| **message_type** | **string**| Required for a full preview and for creation. | [optional] |
| **template** | **string**| Required for text, optional caption for media. Refer to CSV headers using &#x60;{{name}}&#x60; or &#x60;{{phone}}&#x60;. Substitution runs once for each recipient. The template and each rendered message are limited to 64 KiB. The total rendered content is limited to 32 MiB. | [optional] |
| **interval_seconds** | **int**| Minimum seconds before the next attempt (default 2), measured from the end of the previous attempt, including failures. That attempt&#39;s interval applies even if the next Blast uses a different interval. The sending account shares this timing across Blasts and sibling slots. | [optional] |
| **scheduled_at** | **\DateTime**| Future RFC 3339 start time through year 9999 UTC. Omit to queue for sending now. | [optional] |
| **timezone** | **string**| IANA timezone required when scheduling a Blast. | [optional] |
| **image** | **\SplFileObject****\SplFileObject**| One shared upload, required for image Blasts. | [optional] |
| **video** | **\SplFileObject****\SplFileObject**| One shared upload, required for video Blasts. | [optional] |
| **file** | **\SplFileObject****\SplFileObject**| One shared upload, required for file Blasts. | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\BlastPreviewResponse**](../Model/BlastPreviewResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

### HTTP request headers

- **Content-Type**: `multipart/form-data`
- **Accept**: `application/json`, `text/plain`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `resumeBlast()`

```php
resumeBlast($id, $x_device_id): \SdkWhatsappWebMultiDevice\Model\BlastSummaryResponse
```

Resume a Blast

Resumes a paused Blast for the original sending account.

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\SendApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string | ID returned in the Blast summary.
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.

try {
    $result = $apiInstance->resumeBlast($id, $x_device_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SendApi->resumeBlast: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| ID returned in the Blast summary. | |
| **x_device_id** | **string**| Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the &#x60;device_id&#x60; query parameter. Use &#x60;%20&#x60; for a space and &#x60;%2B&#x60; for a plus in both the header and query. A raw &#x60;+&#x60; in the header means a space on existing REST routes and a literal plus on &#x60;/send/blasts&#x60; and its subroutes. Query strings always interpret a raw &#x60;+&#x60; as a space. | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\BlastSummaryResponse**](../Model/BlastSummaryResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`, `text/plain`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `resumeScheduledSend()`

```php
resumeScheduledSend($schedule_id, $x_device_id): \SdkWhatsappWebMultiDevice\Model\GenericResponse
```

Resume a paused scheduled send

Makes a paused schedule active again. Only a paused schedule can be resumed. A recurring schedule whose next run passed while paused continues at its next slot, or completes if none is left; an overdue one-time schedule sends right away.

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\SendApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$schedule_id = 'schedule_id_example'; // string | Schedule ID returned as `schedule_id` by a scheduled send
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.

try {
    $result = $apiInstance->resumeScheduledSend($schedule_id, $x_device_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SendApi->resumeScheduledSend: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **schedule_id** | **string**| Schedule ID returned as &#x60;schedule_id&#x60; by a scheduled send | |
| **x_device_id** | **string**| Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the &#x60;device_id&#x60; query parameter. Use &#x60;%20&#x60; for a space and &#x60;%2B&#x60; for a plus in both the header and query. A raw &#x60;+&#x60; in the header means a space on existing REST routes and a literal plus on &#x60;/send/blasts&#x60; and its subroutes. Query strings always interpret a raw &#x60;+&#x60; as a space. | [optional] |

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

## `sendAudio()`

```php
sendAudio($x_device_id, $idempotency_key, $scheduled_at, $timezone, $recurrence, $weekdays, $day_of_month, $end_at, $occurrence_limit, $phone, $audio, $audio_url, $ptt, $reply_message_id, $is_forwarded, $duration): \SdkWhatsappWebMultiDevice\Model\SendResponse
```

Send Audio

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\SendApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.
$idempotency_key = order-1042-confirmation; // string | Omit this header or send it once. For compatibility, one empty value counts as omitted and identical nonempty values count as one key. Conflicting values or repeated empty headers return 400 INVALID_IDEMPOTENCY_KEY. Makes an immediate send safe to repeat. GOWA derives the WhatsApp message id from the key (1-255 printable ASCII characters) and the sending account, so a repeat with the same key returns the first send's `message_id` without sending again. The id is not the key itself. Reusing a key for a send to a different recipient within the 24-hour memory window returns 409 IDEMPOTENCY_KEY_REUSED. Remembered in memory for 24 hours and, with chat storage on, in the message history. For scheduled sends, the key is scoped to the device slot. Repeating the key for the same recipient returns the original `schedule_id` and times while the schedule is retained, even after a restart or cancellation. Changing the recipient returns 409 IDEMPOTENCY_KEY_REUSED. Use a fresh key for each new schedule.
$scheduled_at = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | RFC3339 time of the first send. Must be in the future. The first send always happens at this time, even if it falls outside `weekdays` or `day_of_month`; those set the repeats that follow.
$timezone = 'timezone_example'; // string | IANA timezone used to compute recurring runs. Required when scheduled_at is set.
$recurrence = 'once'; // string | How often to repeat the send
$weekdays = array(56); // int[] | Days to send on, 0=Sunday through 6=Saturday. Required when recurrence is weekly.
$day_of_month = 56; // int | Day of the month to send on, clamped to the month's last day. Required when recurrence is monthly.
$end_at = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Recurring only. No sends happen after this time; must be after scheduled_at.
$occurrence_limit = 56; // int | Recurring only. Stop after this many sends.
$phone = 'phone_example'; // string | Phone number with country code
$audio = '/path/to/file.txt'; // \SplFileObject | Audio to send
$audio_url = 'audio_url_example'; // string | Supply exactly one of `audio` or `audio_url`. The URL must use HTTP or HTTPS. Both sources use the `max_file_size` limit from `/app/info`.
$ptt = True; // bool | Send as a WhatsApp voice note. When true, ffmpeg is required to transcode to OGG Opus.
$reply_message_id = 'reply_message_id_example'; // string | Message ID that you want reply
$is_forwarded = True; // bool | Whether this is a forwarded message
$duration = 56; // int | Disappearing message duration in seconds. Allowed values: 0 (no expiry), 86400 (24h), 604800 (7d), 7776000 (90d).

try {
    $result = $apiInstance->sendAudio($x_device_id, $idempotency_key, $scheduled_at, $timezone, $recurrence, $weekdays, $day_of_month, $end_at, $occurrence_limit, $phone, $audio, $audio_url, $ptt, $reply_message_id, $is_forwarded, $duration);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SendApi->sendAudio: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **x_device_id** | **string**| Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the &#x60;device_id&#x60; query parameter. Use &#x60;%20&#x60; for a space and &#x60;%2B&#x60; for a plus in both the header and query. A raw &#x60;+&#x60; in the header means a space on existing REST routes and a literal plus on &#x60;/send/blasts&#x60; and its subroutes. Query strings always interpret a raw &#x60;+&#x60; as a space. | [optional] |
| **idempotency_key** | **string**| Omit this header or send it once. For compatibility, one empty value counts as omitted and identical nonempty values count as one key. Conflicting values or repeated empty headers return 400 INVALID_IDEMPOTENCY_KEY. Makes an immediate send safe to repeat. GOWA derives the WhatsApp message id from the key (1-255 printable ASCII characters) and the sending account, so a repeat with the same key returns the first send&#39;s &#x60;message_id&#x60; without sending again. The id is not the key itself. Reusing a key for a send to a different recipient within the 24-hour memory window returns 409 IDEMPOTENCY_KEY_REUSED. Remembered in memory for 24 hours and, with chat storage on, in the message history. For scheduled sends, the key is scoped to the device slot. Repeating the key for the same recipient returns the original &#x60;schedule_id&#x60; and times while the schedule is retained, even after a restart or cancellation. Changing the recipient returns 409 IDEMPOTENCY_KEY_REUSED. Use a fresh key for each new schedule. | [optional] |
| **scheduled_at** | **\DateTime**| RFC3339 time of the first send. Must be in the future. The first send always happens at this time, even if it falls outside &#x60;weekdays&#x60; or &#x60;day_of_month&#x60;; those set the repeats that follow. | [optional] |
| **timezone** | **string**| IANA timezone used to compute recurring runs. Required when scheduled_at is set. | [optional] |
| **recurrence** | **string**| How often to repeat the send | [optional] [default to &#39;once&#39;] |
| **weekdays** | [**int[]**](../Model/int.md)| Days to send on, 0&#x3D;Sunday through 6&#x3D;Saturday. Required when recurrence is weekly. | [optional] |
| **day_of_month** | **int**| Day of the month to send on, clamped to the month&#39;s last day. Required when recurrence is monthly. | [optional] |
| **end_at** | **\DateTime**| Recurring only. No sends happen after this time; must be after scheduled_at. | [optional] |
| **occurrence_limit** | **int**| Recurring only. Stop after this many sends. | [optional] |
| **phone** | **string**| Phone number with country code | [optional] |
| **audio** | **\SplFileObject****\SplFileObject**| Audio to send | [optional] |
| **audio_url** | **string**| Supply exactly one of &#x60;audio&#x60; or &#x60;audio_url&#x60;. The URL must use HTTP or HTTPS. Both sources use the &#x60;max_file_size&#x60; limit from &#x60;/app/info&#x60;. | [optional] |
| **ptt** | **bool**| Send as a WhatsApp voice note. When true, ffmpeg is required to transcode to OGG Opus. | [optional] |
| **reply_message_id** | **string**| Message ID that you want reply | [optional] |
| **is_forwarded** | **bool**| Whether this is a forwarded message | [optional] |
| **duration** | **int**| Disappearing message duration in seconds. Allowed values: 0 (no expiry), 86400 (24h), 604800 (7d), 7776000 (90d). | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\SendResponse**](../Model/SendResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

### HTTP request headers

- **Content-Type**: `multipart/form-data`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `sendChatPresence()`

```php
sendChatPresence($send_chat_presence_request, $x_device_id): \SdkWhatsappWebMultiDevice\Model\SendResponse
```

Send chat presence (typing indicator)

Show that you are typing (`start`) or recording audio (`recording`), or clear either indicator (`stop`). Presence cannot be scheduled; a request with `scheduled_at` is rejected with 400.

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\SendApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$send_chat_presence_request = new \SdkWhatsappWebMultiDevice\Model\SendChatPresenceRequest(); // \SdkWhatsappWebMultiDevice\Model\SendChatPresenceRequest
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.

try {
    $result = $apiInstance->sendChatPresence($send_chat_presence_request, $x_device_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SendApi->sendChatPresence: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **send_chat_presence_request** | [**\SdkWhatsappWebMultiDevice\Model\SendChatPresenceRequest**](../Model/SendChatPresenceRequest.md)|  | |
| **x_device_id** | **string**| Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the &#x60;device_id&#x60; query parameter. Use &#x60;%20&#x60; for a space and &#x60;%2B&#x60; for a plus in both the header and query. A raw &#x60;+&#x60; in the header means a space on existing REST routes and a literal plus on &#x60;/send/blasts&#x60; and its subroutes. Query strings always interpret a raw &#x60;+&#x60; as a space. | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\SendResponse**](../Model/SendResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `sendContact()`

```php
sendContact($x_device_id, $idempotency_key, $send_contact_request): \SdkWhatsappWebMultiDevice\Model\SendResponse
```

Send Contact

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\SendApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.
$idempotency_key = order-1042-confirmation; // string | Omit this header or send it once. For compatibility, one empty value counts as omitted and identical nonempty values count as one key. Conflicting values or repeated empty headers return 400 INVALID_IDEMPOTENCY_KEY. Makes an immediate send safe to repeat. GOWA derives the WhatsApp message id from the key (1-255 printable ASCII characters) and the sending account, so a repeat with the same key returns the first send's `message_id` without sending again. The id is not the key itself. Reusing a key for a send to a different recipient within the 24-hour memory window returns 409 IDEMPOTENCY_KEY_REUSED. Remembered in memory for 24 hours and, with chat storage on, in the message history. For scheduled sends, the key is scoped to the device slot. Repeating the key for the same recipient returns the original `schedule_id` and times while the schedule is retained, even after a restart or cancellation. Changing the recipient returns 409 IDEMPOTENCY_KEY_REUSED. Use a fresh key for each new schedule.
$send_contact_request = new \SdkWhatsappWebMultiDevice\Model\SendContactRequest(); // \SdkWhatsappWebMultiDevice\Model\SendContactRequest

try {
    $result = $apiInstance->sendContact($x_device_id, $idempotency_key, $send_contact_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SendApi->sendContact: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **x_device_id** | **string**| Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the &#x60;device_id&#x60; query parameter. Use &#x60;%20&#x60; for a space and &#x60;%2B&#x60; for a plus in both the header and query. A raw &#x60;+&#x60; in the header means a space on existing REST routes and a literal plus on &#x60;/send/blasts&#x60; and its subroutes. Query strings always interpret a raw &#x60;+&#x60; as a space. | [optional] |
| **idempotency_key** | **string**| Omit this header or send it once. For compatibility, one empty value counts as omitted and identical nonempty values count as one key. Conflicting values or repeated empty headers return 400 INVALID_IDEMPOTENCY_KEY. Makes an immediate send safe to repeat. GOWA derives the WhatsApp message id from the key (1-255 printable ASCII characters) and the sending account, so a repeat with the same key returns the first send&#39;s &#x60;message_id&#x60; without sending again. The id is not the key itself. Reusing a key for a send to a different recipient within the 24-hour memory window returns 409 IDEMPOTENCY_KEY_REUSED. Remembered in memory for 24 hours and, with chat storage on, in the message history. For scheduled sends, the key is scoped to the device slot. Repeating the key for the same recipient returns the original &#x60;schedule_id&#x60; and times while the schedule is retained, even after a restart or cancellation. Changing the recipient returns 409 IDEMPOTENCY_KEY_REUSED. Use a fresh key for each new schedule. | [optional] |
| **send_contact_request** | [**\SdkWhatsappWebMultiDevice\Model\SendContactRequest**](../Model/SendContactRequest.md)|  | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\SendResponse**](../Model/SendResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `sendFile()`

```php
sendFile($x_device_id, $idempotency_key, $scheduled_at, $timezone, $recurrence, $weekdays, $day_of_month, $end_at, $occurrence_limit, $phone, $caption, $mentions, $reply_message_id, $file, $file_url, $is_forwarded, $duration): \SdkWhatsappWebMultiDevice\Model\SendResponse
```

Send File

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\SendApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.
$idempotency_key = order-1042-confirmation; // string | Omit this header or send it once. For compatibility, one empty value counts as omitted and identical nonempty values count as one key. Conflicting values or repeated empty headers return 400 INVALID_IDEMPOTENCY_KEY. Makes an immediate send safe to repeat. GOWA derives the WhatsApp message id from the key (1-255 printable ASCII characters) and the sending account, so a repeat with the same key returns the first send's `message_id` without sending again. The id is not the key itself. Reusing a key for a send to a different recipient within the 24-hour memory window returns 409 IDEMPOTENCY_KEY_REUSED. Remembered in memory for 24 hours and, with chat storage on, in the message history. For scheduled sends, the key is scoped to the device slot. Repeating the key for the same recipient returns the original `schedule_id` and times while the schedule is retained, even after a restart or cancellation. Changing the recipient returns 409 IDEMPOTENCY_KEY_REUSED. Use a fresh key for each new schedule.
$scheduled_at = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | RFC3339 time of the first send. Must be in the future. The first send always happens at this time, even if it falls outside `weekdays` or `day_of_month`; those set the repeats that follow.
$timezone = 'timezone_example'; // string | IANA timezone used to compute recurring runs. Required when scheduled_at is set.
$recurrence = 'once'; // string | How often to repeat the send
$weekdays = array(56); // int[] | Days to send on, 0=Sunday through 6=Saturday. Required when recurrence is weekly.
$day_of_month = 56; // int | Day of the month to send on, clamped to the month's last day. Required when recurrence is monthly.
$end_at = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Recurring only. No sends happen after this time; must be after scheduled_at.
$occurrence_limit = 56; // int | Recurring only. Stop after this many sends.
$phone = 'phone_example'; // string | Phone number with country code
$caption = 'caption_example'; // string | Caption to send
$mentions = array('mentions_example'); // string[] | List of phone numbers to mention (ghost mentions - no @ required in caption). `@phone` in the caption is also mentioned. Use special keyword \\\"@everyone\\\" to mention all group participants. Send one `mentions` form field per entry.
$reply_message_id = 'reply_message_id_example'; // string | Message ID that you want reply
$file = '/path/to/file.txt'; // \SplFileObject | File to send
$file_url = 'file_url_example'; // string | Supply exactly one of `file` or `file_url`. The URL must use HTTP or HTTPS. Both sources use the `max_file_size` limit from `/app/info`.
$is_forwarded = True; // bool | Whether this is a forwarded message
$duration = 56; // int | Disappearing message duration in seconds. Allowed values: 0 (no expiry), 86400 (24h), 604800 (7d), 7776000 (90d).

try {
    $result = $apiInstance->sendFile($x_device_id, $idempotency_key, $scheduled_at, $timezone, $recurrence, $weekdays, $day_of_month, $end_at, $occurrence_limit, $phone, $caption, $mentions, $reply_message_id, $file, $file_url, $is_forwarded, $duration);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SendApi->sendFile: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **x_device_id** | **string**| Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the &#x60;device_id&#x60; query parameter. Use &#x60;%20&#x60; for a space and &#x60;%2B&#x60; for a plus in both the header and query. A raw &#x60;+&#x60; in the header means a space on existing REST routes and a literal plus on &#x60;/send/blasts&#x60; and its subroutes. Query strings always interpret a raw &#x60;+&#x60; as a space. | [optional] |
| **idempotency_key** | **string**| Omit this header or send it once. For compatibility, one empty value counts as omitted and identical nonempty values count as one key. Conflicting values or repeated empty headers return 400 INVALID_IDEMPOTENCY_KEY. Makes an immediate send safe to repeat. GOWA derives the WhatsApp message id from the key (1-255 printable ASCII characters) and the sending account, so a repeat with the same key returns the first send&#39;s &#x60;message_id&#x60; without sending again. The id is not the key itself. Reusing a key for a send to a different recipient within the 24-hour memory window returns 409 IDEMPOTENCY_KEY_REUSED. Remembered in memory for 24 hours and, with chat storage on, in the message history. For scheduled sends, the key is scoped to the device slot. Repeating the key for the same recipient returns the original &#x60;schedule_id&#x60; and times while the schedule is retained, even after a restart or cancellation. Changing the recipient returns 409 IDEMPOTENCY_KEY_REUSED. Use a fresh key for each new schedule. | [optional] |
| **scheduled_at** | **\DateTime**| RFC3339 time of the first send. Must be in the future. The first send always happens at this time, even if it falls outside &#x60;weekdays&#x60; or &#x60;day_of_month&#x60;; those set the repeats that follow. | [optional] |
| **timezone** | **string**| IANA timezone used to compute recurring runs. Required when scheduled_at is set. | [optional] |
| **recurrence** | **string**| How often to repeat the send | [optional] [default to &#39;once&#39;] |
| **weekdays** | [**int[]**](../Model/int.md)| Days to send on, 0&#x3D;Sunday through 6&#x3D;Saturday. Required when recurrence is weekly. | [optional] |
| **day_of_month** | **int**| Day of the month to send on, clamped to the month&#39;s last day. Required when recurrence is monthly. | [optional] |
| **end_at** | **\DateTime**| Recurring only. No sends happen after this time; must be after scheduled_at. | [optional] |
| **occurrence_limit** | **int**| Recurring only. Stop after this many sends. | [optional] |
| **phone** | **string**| Phone number with country code | [optional] |
| **caption** | **string**| Caption to send | [optional] |
| **mentions** | [**string[]**](../Model/string.md)| List of phone numbers to mention (ghost mentions - no @ required in caption). &#x60;@phone&#x60; in the caption is also mentioned. Use special keyword \\\&quot;@everyone\\\&quot; to mention all group participants. Send one &#x60;mentions&#x60; form field per entry. | [optional] |
| **reply_message_id** | **string**| Message ID that you want reply | [optional] |
| **file** | **\SplFileObject****\SplFileObject**| File to send | [optional] |
| **file_url** | **string**| Supply exactly one of &#x60;file&#x60; or &#x60;file_url&#x60;. The URL must use HTTP or HTTPS. Both sources use the &#x60;max_file_size&#x60; limit from &#x60;/app/info&#x60;. | [optional] |
| **is_forwarded** | **bool**| Whether this is a forwarded message | [optional] |
| **duration** | **int**| Disappearing message duration in seconds. Allowed values: 0 (no expiry), 86400 (24h), 604800 (7d), 7776000 (90d). | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\SendResponse**](../Model/SendResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

### HTTP request headers

- **Content-Type**: `multipart/form-data`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `sendImage()`

```php
sendImage($x_device_id, $idempotency_key, $scheduled_at, $timezone, $recurrence, $weekdays, $day_of_month, $end_at, $occurrence_limit, $phone, $caption, $mentions, $reply_message_id, $view_once, $image, $image_url, $compress, $hd, $duration, $is_forwarded, $allow_reshare, $as_group_status): \SdkWhatsappWebMultiDevice\Model\SendResponse
```

Send Image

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\SendApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.
$idempotency_key = order-1042-confirmation; // string | Omit this header or send it once. For compatibility, one empty value counts as omitted and identical nonempty values count as one key. Conflicting values or repeated empty headers return 400 INVALID_IDEMPOTENCY_KEY. Makes an immediate send safe to repeat. GOWA derives the WhatsApp message id from the key (1-255 printable ASCII characters) and the sending account, so a repeat with the same key returns the first send's `message_id` without sending again. The id is not the key itself. Reusing a key for a send to a different recipient within the 24-hour memory window returns 409 IDEMPOTENCY_KEY_REUSED. Remembered in memory for 24 hours and, with chat storage on, in the message history. For scheduled sends, the key is scoped to the device slot. Repeating the key for the same recipient returns the original `schedule_id` and times while the schedule is retained, even after a restart or cancellation. Changing the recipient returns 409 IDEMPOTENCY_KEY_REUSED. Use a fresh key for each new schedule.
$scheduled_at = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | RFC3339 time of the first send. Must be in the future. The first send always happens at this time, even if it falls outside `weekdays` or `day_of_month`; those set the repeats that follow.
$timezone = 'timezone_example'; // string | IANA timezone used to compute recurring runs. Required when scheduled_at is set.
$recurrence = 'once'; // string | How often to repeat the send
$weekdays = array(56); // int[] | Days to send on, 0=Sunday through 6=Saturday. Required when recurrence is weekly.
$day_of_month = 56; // int | Day of the month to send on, clamped to the month's last day. Required when recurrence is monthly.
$end_at = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Recurring only. No sends happen after this time; must be after scheduled_at.
$occurrence_limit = 56; // int | Recurring only. Stop after this many sends.
$phone = 'phone_example'; // string | Phone number with country code
$caption = 'caption_example'; // string | Caption to send
$mentions = array('mentions_example'); // string[] | List of phone numbers to mention (ghost mentions - no @ required in caption). `@phone` in the caption is also mentioned. Use special keyword \\\"@everyone\\\" to mention all group participants. Send one `mentions` form field per entry.
$reply_message_id = 'reply_message_id_example'; // string | Message ID that you want reply
$view_once = True; // bool | View once
$image = '/path/to/file.txt'; // \SplFileObject | Image to send
$image_url = 'image_url_example'; // string | Supply exactly one of `image` or `image_url`. The URL must use HTTP or HTTPS. Both sources use the `max_image_size` limit from `/app/info`. A supported image MIME type is sufficient for URLs without a filename extension.
$compress = True; // bool | Compress image
$hd = True; // bool | Send a high-definition image rendition (maximum edge 2560px). Overrides compress when true.
$duration = 56; // int | Disappearing message duration in seconds. Allowed values: 0 (no expiry), 86400 (24h), 604800 (7d), 7776000 (90d).
$is_forwarded = True; // bool | Whether this is a forwarded message
$allow_reshare = True; // bool | Show the reshare button to status viewers. Requires `phone` to be `status@broadcast` or `as_group_status`; GOWA rejects the field for an ordinary message.
$as_group_status = True; // bool | Post as a status of the group in `phone` instead of a chat message. Only members of that group can see it, and it expires after 24 hours. Requires a group JID and cannot be combined with `duration`, `reply_message_id` or `view_once`. In a group where only admins can send messages, the account must be an admin. Otherwise GOWA answers 403 with `GROUP_ADMIN_REQUIRED`. Check `group_status` in `/app/info` first; older servers ignore this field and send an ordinary message to the group.

try {
    $result = $apiInstance->sendImage($x_device_id, $idempotency_key, $scheduled_at, $timezone, $recurrence, $weekdays, $day_of_month, $end_at, $occurrence_limit, $phone, $caption, $mentions, $reply_message_id, $view_once, $image, $image_url, $compress, $hd, $duration, $is_forwarded, $allow_reshare, $as_group_status);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SendApi->sendImage: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **x_device_id** | **string**| Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the &#x60;device_id&#x60; query parameter. Use &#x60;%20&#x60; for a space and &#x60;%2B&#x60; for a plus in both the header and query. A raw &#x60;+&#x60; in the header means a space on existing REST routes and a literal plus on &#x60;/send/blasts&#x60; and its subroutes. Query strings always interpret a raw &#x60;+&#x60; as a space. | [optional] |
| **idempotency_key** | **string**| Omit this header or send it once. For compatibility, one empty value counts as omitted and identical nonempty values count as one key. Conflicting values or repeated empty headers return 400 INVALID_IDEMPOTENCY_KEY. Makes an immediate send safe to repeat. GOWA derives the WhatsApp message id from the key (1-255 printable ASCII characters) and the sending account, so a repeat with the same key returns the first send&#39;s &#x60;message_id&#x60; without sending again. The id is not the key itself. Reusing a key for a send to a different recipient within the 24-hour memory window returns 409 IDEMPOTENCY_KEY_REUSED. Remembered in memory for 24 hours and, with chat storage on, in the message history. For scheduled sends, the key is scoped to the device slot. Repeating the key for the same recipient returns the original &#x60;schedule_id&#x60; and times while the schedule is retained, even after a restart or cancellation. Changing the recipient returns 409 IDEMPOTENCY_KEY_REUSED. Use a fresh key for each new schedule. | [optional] |
| **scheduled_at** | **\DateTime**| RFC3339 time of the first send. Must be in the future. The first send always happens at this time, even if it falls outside &#x60;weekdays&#x60; or &#x60;day_of_month&#x60;; those set the repeats that follow. | [optional] |
| **timezone** | **string**| IANA timezone used to compute recurring runs. Required when scheduled_at is set. | [optional] |
| **recurrence** | **string**| How often to repeat the send | [optional] [default to &#39;once&#39;] |
| **weekdays** | [**int[]**](../Model/int.md)| Days to send on, 0&#x3D;Sunday through 6&#x3D;Saturday. Required when recurrence is weekly. | [optional] |
| **day_of_month** | **int**| Day of the month to send on, clamped to the month&#39;s last day. Required when recurrence is monthly. | [optional] |
| **end_at** | **\DateTime**| Recurring only. No sends happen after this time; must be after scheduled_at. | [optional] |
| **occurrence_limit** | **int**| Recurring only. Stop after this many sends. | [optional] |
| **phone** | **string**| Phone number with country code | [optional] |
| **caption** | **string**| Caption to send | [optional] |
| **mentions** | [**string[]**](../Model/string.md)| List of phone numbers to mention (ghost mentions - no @ required in caption). &#x60;@phone&#x60; in the caption is also mentioned. Use special keyword \\\&quot;@everyone\\\&quot; to mention all group participants. Send one &#x60;mentions&#x60; form field per entry. | [optional] |
| **reply_message_id** | **string**| Message ID that you want reply | [optional] |
| **view_once** | **bool**| View once | [optional] |
| **image** | **\SplFileObject****\SplFileObject**| Image to send | [optional] |
| **image_url** | **string**| Supply exactly one of &#x60;image&#x60; or &#x60;image_url&#x60;. The URL must use HTTP or HTTPS. Both sources use the &#x60;max_image_size&#x60; limit from &#x60;/app/info&#x60;. A supported image MIME type is sufficient for URLs without a filename extension. | [optional] |
| **compress** | **bool**| Compress image | [optional] |
| **hd** | **bool**| Send a high-definition image rendition (maximum edge 2560px). Overrides compress when true. | [optional] |
| **duration** | **int**| Disappearing message duration in seconds. Allowed values: 0 (no expiry), 86400 (24h), 604800 (7d), 7776000 (90d). | [optional] |
| **is_forwarded** | **bool**| Whether this is a forwarded message | [optional] |
| **allow_reshare** | **bool**| Show the reshare button to status viewers. Requires &#x60;phone&#x60; to be &#x60;status@broadcast&#x60; or &#x60;as_group_status&#x60;; GOWA rejects the field for an ordinary message. | [optional] |
| **as_group_status** | **bool**| Post as a status of the group in &#x60;phone&#x60; instead of a chat message. Only members of that group can see it, and it expires after 24 hours. Requires a group JID and cannot be combined with &#x60;duration&#x60;, &#x60;reply_message_id&#x60; or &#x60;view_once&#x60;. In a group where only admins can send messages, the account must be an admin. Otherwise GOWA answers 403 with &#x60;GROUP_ADMIN_REQUIRED&#x60;. Check &#x60;group_status&#x60; in &#x60;/app/info&#x60; first; older servers ignore this field and send an ordinary message to the group. | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\SendResponse**](../Model/SendResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

### HTTP request headers

- **Content-Type**: `multipart/form-data`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `sendInteractive()`

```php
sendInteractive($interactive_send_request, $x_device_id, $idempotency_key): \SdkWhatsappWebMultiDevice\Model\SendResponse
```

Send an experimental interactive message

Send native-flow buttons, selection lists, location requests or carousels immediately over REST or with the MCP tool `whatsapp_send` and `type: \"interactive\"`. Scheduling is unsupported. This unofficial protocol does not guarantee delivery or rendering. Choose an individual or group recipient and supply either buttons or cards. The HTTP body size limit still applies.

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\SendApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$interactive_send_request = {"phone":"628123456789","body":"Confirm your order?","buttons":[{"name":"quick_reply","params":{"display_text":"Confirm","id":"confirm"}}]}; // \SdkWhatsappWebMultiDevice\Model\InteractiveSendRequest
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.
$idempotency_key = order-1042-confirmation; // string | Omit this header or send it once. For compatibility, one empty value counts as omitted and identical nonempty values count as one key. Conflicting values or repeated empty headers return 400 INVALID_IDEMPOTENCY_KEY. Makes an immediate send safe to repeat. GOWA derives the WhatsApp message id from the key (1-255 printable ASCII characters) and the sending account, so a repeat with the same key returns the first send's `message_id` without sending again. The id is not the key itself. Reusing a key for a send to a different recipient within the 24-hour memory window returns 409 IDEMPOTENCY_KEY_REUSED. Remembered in memory for 24 hours and, with chat storage on, in the message history. For scheduled sends, the key is scoped to the device slot. Repeating the key for the same recipient returns the original `schedule_id` and times while the schedule is retained, even after a restart or cancellation. Changing the recipient returns 409 IDEMPOTENCY_KEY_REUSED. Use a fresh key for each new schedule.

try {
    $result = $apiInstance->sendInteractive($interactive_send_request, $x_device_id, $idempotency_key);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SendApi->sendInteractive: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **interactive_send_request** | [**\SdkWhatsappWebMultiDevice\Model\InteractiveSendRequest**](../Model/InteractiveSendRequest.md)|  | |
| **x_device_id** | **string**| Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the &#x60;device_id&#x60; query parameter. Use &#x60;%20&#x60; for a space and &#x60;%2B&#x60; for a plus in both the header and query. A raw &#x60;+&#x60; in the header means a space on existing REST routes and a literal plus on &#x60;/send/blasts&#x60; and its subroutes. Query strings always interpret a raw &#x60;+&#x60; as a space. | [optional] |
| **idempotency_key** | **string**| Omit this header or send it once. For compatibility, one empty value counts as omitted and identical nonempty values count as one key. Conflicting values or repeated empty headers return 400 INVALID_IDEMPOTENCY_KEY. Makes an immediate send safe to repeat. GOWA derives the WhatsApp message id from the key (1-255 printable ASCII characters) and the sending account, so a repeat with the same key returns the first send&#39;s &#x60;message_id&#x60; without sending again. The id is not the key itself. Reusing a key for a send to a different recipient within the 24-hour memory window returns 409 IDEMPOTENCY_KEY_REUSED. Remembered in memory for 24 hours and, with chat storage on, in the message history. For scheduled sends, the key is scoped to the device slot. Repeating the key for the same recipient returns the original &#x60;schedule_id&#x60; and times while the schedule is retained, even after a restart or cancellation. Changing the recipient returns 409 IDEMPOTENCY_KEY_REUSED. Use a fresh key for each new schedule. | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\SendResponse**](../Model/SendResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `sendInteractiveReply()`

```php
sendInteractiveReply($send_interactive_reply_request, $x_device_id, $idempotency_key): \SdkWhatsappWebMultiDevice\Model\SendResponse
```

Answer a received list, buttons, template or native-flow message (experimental)

Submit a selection to a WhatsApp bot. This experimental REST endpoint sends immediately. Scheduling and MCP are unsupported. A successful response confirms submission only. The bot may ignore the choice.  The original message must be stored for the sending device in the recipient's chat. The reply quotes its stored text and inherits the chat's disappearing-message timer. Retry with the same Idempotency-Key to retrieve a completed send even if the original menu has since been deleted.  For quick replies, use the webhook button’s reply_kind as kind. Use list for a row, buttons for a reply button, template for a template button or native_flow for a version 3 native-flow response. For quick_reply and single_select, a nonempty string in params_json.id takes precedence over selected_id. The final params_json object must fit within 8192 UTF-8 bytes.  The contributor verified list replies against a live bot. The buttons, template and native_flow replies have only been tested with local message fixtures.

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\SendApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$send_interactive_reply_request = {"phone":"6281234567890","reply_message_id":"3EB0B430B6F8F1D0E053AC120E0A9E5C","kind":"list","selected_id":"2","title":"Sales","description":"Quotes and orders"}; // \SdkWhatsappWebMultiDevice\Model\SendInteractiveReplyRequest
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.
$idempotency_key = order-1042-confirmation; // string | Omit this header or send it once. For compatibility, one empty value counts as omitted and identical nonempty values count as one key. Conflicting values or repeated empty headers return 400 INVALID_IDEMPOTENCY_KEY. Makes an immediate send safe to repeat. GOWA derives the WhatsApp message id from the key (1-255 printable ASCII characters) and the sending account, so a repeat with the same key returns the first send's `message_id` without sending again. The id is not the key itself. Reusing a key for a send to a different recipient within the 24-hour memory window returns 409 IDEMPOTENCY_KEY_REUSED. Remembered in memory for 24 hours and, with chat storage on, in the message history. For scheduled sends, the key is scoped to the device slot. Repeating the key for the same recipient returns the original `schedule_id` and times while the schedule is retained, even after a restart or cancellation. Changing the recipient returns 409 IDEMPOTENCY_KEY_REUSED. Use a fresh key for each new schedule.

try {
    $result = $apiInstance->sendInteractiveReply($send_interactive_reply_request, $x_device_id, $idempotency_key);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SendApi->sendInteractiveReply: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **send_interactive_reply_request** | [**\SdkWhatsappWebMultiDevice\Model\SendInteractiveReplyRequest**](../Model/SendInteractiveReplyRequest.md)|  | |
| **x_device_id** | **string**| Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the &#x60;device_id&#x60; query parameter. Use &#x60;%20&#x60; for a space and &#x60;%2B&#x60; for a plus in both the header and query. A raw &#x60;+&#x60; in the header means a space on existing REST routes and a literal plus on &#x60;/send/blasts&#x60; and its subroutes. Query strings always interpret a raw &#x60;+&#x60; as a space. | [optional] |
| **idempotency_key** | **string**| Omit this header or send it once. For compatibility, one empty value counts as omitted and identical nonempty values count as one key. Conflicting values or repeated empty headers return 400 INVALID_IDEMPOTENCY_KEY. Makes an immediate send safe to repeat. GOWA derives the WhatsApp message id from the key (1-255 printable ASCII characters) and the sending account, so a repeat with the same key returns the first send&#39;s &#x60;message_id&#x60; without sending again. The id is not the key itself. Reusing a key for a send to a different recipient within the 24-hour memory window returns 409 IDEMPOTENCY_KEY_REUSED. Remembered in memory for 24 hours and, with chat storage on, in the message history. For scheduled sends, the key is scoped to the device slot. Repeating the key for the same recipient returns the original &#x60;schedule_id&#x60; and times while the schedule is retained, even after a restart or cancellation. Changing the recipient returns 409 IDEMPOTENCY_KEY_REUSED. Use a fresh key for each new schedule. | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\SendResponse**](../Model/SendResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `sendLink()`

```php
sendLink($x_device_id, $idempotency_key, $send_link_request): \SdkWhatsappWebMultiDevice\Model\SendResponse
```

Send Link

Supply phone, link and caption. GOWA fetches page metadata when all three preview fields are empty or omitted. Any nonempty preview field skips page lookup and uses only the supplied preview values.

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\SendApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.
$idempotency_key = order-1042-confirmation; // string | Omit this header or send it once. For compatibility, one empty value counts as omitted and identical nonempty values count as one key. Conflicting values or repeated empty headers return 400 INVALID_IDEMPOTENCY_KEY. Makes an immediate send safe to repeat. GOWA derives the WhatsApp message id from the key (1-255 printable ASCII characters) and the sending account, so a repeat with the same key returns the first send's `message_id` without sending again. The id is not the key itself. Reusing a key for a send to a different recipient within the 24-hour memory window returns 409 IDEMPOTENCY_KEY_REUSED. Remembered in memory for 24 hours and, with chat storage on, in the message history. For scheduled sends, the key is scoped to the device slot. Repeating the key for the same recipient returns the original `schedule_id` and times while the schedule is retained, even after a restart or cancellation. Changing the recipient returns 409 IDEMPOTENCY_KEY_REUSED. Use a fresh key for each new schedule.
$send_link_request = new \SdkWhatsappWebMultiDevice\Model\SendLinkRequest(); // \SdkWhatsappWebMultiDevice\Model\SendLinkRequest

try {
    $result = $apiInstance->sendLink($x_device_id, $idempotency_key, $send_link_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SendApi->sendLink: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **x_device_id** | **string**| Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the &#x60;device_id&#x60; query parameter. Use &#x60;%20&#x60; for a space and &#x60;%2B&#x60; for a plus in both the header and query. A raw &#x60;+&#x60; in the header means a space on existing REST routes and a literal plus on &#x60;/send/blasts&#x60; and its subroutes. Query strings always interpret a raw &#x60;+&#x60; as a space. | [optional] |
| **idempotency_key** | **string**| Omit this header or send it once. For compatibility, one empty value counts as omitted and identical nonempty values count as one key. Conflicting values or repeated empty headers return 400 INVALID_IDEMPOTENCY_KEY. Makes an immediate send safe to repeat. GOWA derives the WhatsApp message id from the key (1-255 printable ASCII characters) and the sending account, so a repeat with the same key returns the first send&#39;s &#x60;message_id&#x60; without sending again. The id is not the key itself. Reusing a key for a send to a different recipient within the 24-hour memory window returns 409 IDEMPOTENCY_KEY_REUSED. Remembered in memory for 24 hours and, with chat storage on, in the message history. For scheduled sends, the key is scoped to the device slot. Repeating the key for the same recipient returns the original &#x60;schedule_id&#x60; and times while the schedule is retained, even after a restart or cancellation. Changing the recipient returns 409 IDEMPOTENCY_KEY_REUSED. Use a fresh key for each new schedule. | [optional] |
| **send_link_request** | [**\SdkWhatsappWebMultiDevice\Model\SendLinkRequest**](../Model/SendLinkRequest.md)|  | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\SendResponse**](../Model/SendResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `sendLocation()`

```php
sendLocation($x_device_id, $idempotency_key, $send_location_request): \SdkWhatsappWebMultiDevice\Model\SendResponse
```

Send Location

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\SendApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.
$idempotency_key = order-1042-confirmation; // string | Omit this header or send it once. For compatibility, one empty value counts as omitted and identical nonempty values count as one key. Conflicting values or repeated empty headers return 400 INVALID_IDEMPOTENCY_KEY. Makes an immediate send safe to repeat. GOWA derives the WhatsApp message id from the key (1-255 printable ASCII characters) and the sending account, so a repeat with the same key returns the first send's `message_id` without sending again. The id is not the key itself. Reusing a key for a send to a different recipient within the 24-hour memory window returns 409 IDEMPOTENCY_KEY_REUSED. Remembered in memory for 24 hours and, with chat storage on, in the message history. For scheduled sends, the key is scoped to the device slot. Repeating the key for the same recipient returns the original `schedule_id` and times while the schedule is retained, even after a restart or cancellation. Changing the recipient returns 409 IDEMPOTENCY_KEY_REUSED. Use a fresh key for each new schedule.
$send_location_request = new \SdkWhatsappWebMultiDevice\Model\SendLocationRequest(); // \SdkWhatsappWebMultiDevice\Model\SendLocationRequest

try {
    $result = $apiInstance->sendLocation($x_device_id, $idempotency_key, $send_location_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SendApi->sendLocation: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **x_device_id** | **string**| Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the &#x60;device_id&#x60; query parameter. Use &#x60;%20&#x60; for a space and &#x60;%2B&#x60; for a plus in both the header and query. A raw &#x60;+&#x60; in the header means a space on existing REST routes and a literal plus on &#x60;/send/blasts&#x60; and its subroutes. Query strings always interpret a raw &#x60;+&#x60; as a space. | [optional] |
| **idempotency_key** | **string**| Omit this header or send it once. For compatibility, one empty value counts as omitted and identical nonempty values count as one key. Conflicting values or repeated empty headers return 400 INVALID_IDEMPOTENCY_KEY. Makes an immediate send safe to repeat. GOWA derives the WhatsApp message id from the key (1-255 printable ASCII characters) and the sending account, so a repeat with the same key returns the first send&#39;s &#x60;message_id&#x60; without sending again. The id is not the key itself. Reusing a key for a send to a different recipient within the 24-hour memory window returns 409 IDEMPOTENCY_KEY_REUSED. Remembered in memory for 24 hours and, with chat storage on, in the message history. For scheduled sends, the key is scoped to the device slot. Repeating the key for the same recipient returns the original &#x60;schedule_id&#x60; and times while the schedule is retained, even after a restart or cancellation. Changing the recipient returns 409 IDEMPOTENCY_KEY_REUSED. Use a fresh key for each new schedule. | [optional] |
| **send_location_request** | [**\SdkWhatsappWebMultiDevice\Model\SendLocationRequest**](../Model/SendLocationRequest.md)|  | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\SendResponse**](../Model/SendResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `sendMessage()`

```php
sendMessage($x_device_id, $idempotency_key, $send_message_request): \SdkWhatsappWebMultiDevice\Model\SendResponse
```

Send Message

Send text to a phone or chat. Only a status (phone status@broadcast or as_group_status) accepts background_color, text_color and font.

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\SendApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.
$idempotency_key = order-1042-confirmation; // string | Omit this header or send it once. For compatibility, one empty value counts as omitted and identical nonempty values count as one key. Conflicting values or repeated empty headers return 400 INVALID_IDEMPOTENCY_KEY. Makes an immediate send safe to repeat. GOWA derives the WhatsApp message id from the key (1-255 printable ASCII characters) and the sending account, so a repeat with the same key returns the first send's `message_id` without sending again. The id is not the key itself. Reusing a key for a send to a different recipient within the 24-hour memory window returns 409 IDEMPOTENCY_KEY_REUSED. Remembered in memory for 24 hours and, with chat storage on, in the message history. For scheduled sends, the key is scoped to the device slot. Repeating the key for the same recipient returns the original `schedule_id` and times while the schedule is retained, even after a restart or cancellation. Changing the recipient returns 409 IDEMPOTENCY_KEY_REUSED. Use a fresh key for each new schedule.
$send_message_request = new \SdkWhatsappWebMultiDevice\Model\SendMessageRequest(); // \SdkWhatsappWebMultiDevice\Model\SendMessageRequest

try {
    $result = $apiInstance->sendMessage($x_device_id, $idempotency_key, $send_message_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SendApi->sendMessage: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **x_device_id** | **string**| Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the &#x60;device_id&#x60; query parameter. Use &#x60;%20&#x60; for a space and &#x60;%2B&#x60; for a plus in both the header and query. A raw &#x60;+&#x60; in the header means a space on existing REST routes and a literal plus on &#x60;/send/blasts&#x60; and its subroutes. Query strings always interpret a raw &#x60;+&#x60; as a space. | [optional] |
| **idempotency_key** | **string**| Omit this header or send it once. For compatibility, one empty value counts as omitted and identical nonempty values count as one key. Conflicting values or repeated empty headers return 400 INVALID_IDEMPOTENCY_KEY. Makes an immediate send safe to repeat. GOWA derives the WhatsApp message id from the key (1-255 printable ASCII characters) and the sending account, so a repeat with the same key returns the first send&#39;s &#x60;message_id&#x60; without sending again. The id is not the key itself. Reusing a key for a send to a different recipient within the 24-hour memory window returns 409 IDEMPOTENCY_KEY_REUSED. Remembered in memory for 24 hours and, with chat storage on, in the message history. For scheduled sends, the key is scoped to the device slot. Repeating the key for the same recipient returns the original &#x60;schedule_id&#x60; and times while the schedule is retained, even after a restart or cancellation. Changing the recipient returns 409 IDEMPOTENCY_KEY_REUSED. Use a fresh key for each new schedule. | [optional] |
| **send_message_request** | [**\SdkWhatsappWebMultiDevice\Model\SendMessageRequest**](../Model/SendMessageRequest.md)|  | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\SendResponse**](../Model/SendResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `sendPoll()`

```php
sendPoll($send_poll_request, $x_device_id, $idempotency_key): \SdkWhatsappWebMultiDevice\Model\SendResponse
```

Create a poll

Create a new poll. To vote on an existing poll or withdraw a vote, use POST /message/{message_id}/poll-vote with the original poll ID.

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\SendApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$send_poll_request = new \SdkWhatsappWebMultiDevice\Model\SendPollRequest(); // \SdkWhatsappWebMultiDevice\Model\SendPollRequest
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.
$idempotency_key = order-1042-confirmation; // string | Omit this header or send it once. For compatibility, one empty value counts as omitted and identical nonempty values count as one key. Conflicting values or repeated empty headers return 400 INVALID_IDEMPOTENCY_KEY. Makes an immediate send safe to repeat. GOWA derives the WhatsApp message id from the key (1-255 printable ASCII characters) and the sending account, so a repeat with the same key returns the first send's `message_id` without sending again. The id is not the key itself. Reusing a key for a send to a different recipient within the 24-hour memory window returns 409 IDEMPOTENCY_KEY_REUSED. Remembered in memory for 24 hours and, with chat storage on, in the message history. For scheduled sends, the key is scoped to the device slot. Repeating the key for the same recipient returns the original `schedule_id` and times while the schedule is retained, even after a restart or cancellation. Changing the recipient returns 409 IDEMPOTENCY_KEY_REUSED. Use a fresh key for each new schedule.

try {
    $result = $apiInstance->sendPoll($send_poll_request, $x_device_id, $idempotency_key);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SendApi->sendPoll: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **send_poll_request** | [**\SdkWhatsappWebMultiDevice\Model\SendPollRequest**](../Model/SendPollRequest.md)|  | |
| **x_device_id** | **string**| Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the &#x60;device_id&#x60; query parameter. Use &#x60;%20&#x60; for a space and &#x60;%2B&#x60; for a plus in both the header and query. A raw &#x60;+&#x60; in the header means a space on existing REST routes and a literal plus on &#x60;/send/blasts&#x60; and its subroutes. Query strings always interpret a raw &#x60;+&#x60; as a space. | [optional] |
| **idempotency_key** | **string**| Omit this header or send it once. For compatibility, one empty value counts as omitted and identical nonempty values count as one key. Conflicting values or repeated empty headers return 400 INVALID_IDEMPOTENCY_KEY. Makes an immediate send safe to repeat. GOWA derives the WhatsApp message id from the key (1-255 printable ASCII characters) and the sending account, so a repeat with the same key returns the first send&#39;s &#x60;message_id&#x60; without sending again. The id is not the key itself. Reusing a key for a send to a different recipient within the 24-hour memory window returns 409 IDEMPOTENCY_KEY_REUSED. Remembered in memory for 24 hours and, with chat storage on, in the message history. For scheduled sends, the key is scoped to the device slot. Repeating the key for the same recipient returns the original &#x60;schedule_id&#x60; and times while the schedule is retained, even after a restart or cancellation. Changing the recipient returns 409 IDEMPOTENCY_KEY_REUSED. Use a fresh key for each new schedule. | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\SendResponse**](../Model/SendResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `sendPresence()`

```php
sendPresence($send_presence_request, $x_device_id): \SdkWhatsappWebMultiDevice\Model\SendResponse
```

Send presence status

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\SendApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$send_presence_request = new \SdkWhatsappWebMultiDevice\Model\SendPresenceRequest(); // \SdkWhatsappWebMultiDevice\Model\SendPresenceRequest
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.

try {
    $result = $apiInstance->sendPresence($send_presence_request, $x_device_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SendApi->sendPresence: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **send_presence_request** | [**\SdkWhatsappWebMultiDevice\Model\SendPresenceRequest**](../Model/SendPresenceRequest.md)|  | |
| **x_device_id** | **string**| Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the &#x60;device_id&#x60; query parameter. Use &#x60;%20&#x60; for a space and &#x60;%2B&#x60; for a plus in both the header and query. A raw &#x60;+&#x60; in the header means a space on existing REST routes and a literal plus on &#x60;/send/blasts&#x60; and its subroutes. Query strings always interpret a raw &#x60;+&#x60; as a space. | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\SendResponse**](../Model/SendResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `sendSticker()`

```php
sendSticker($x_device_id, $idempotency_key, $scheduled_at, $timezone, $recurrence, $weekdays, $day_of_month, $end_at, $occurrence_limit, $phone, $sticker, $sticker_url, $duration, $reply_message_id, $is_forwarded): \SdkWhatsappWebMultiDevice\Model\SendResponse
```

Send Sticker

Send an image as a WebP sticker. Animated GIF uploads and GIF URLs are converted using FFmpeg and webpmux. Single-frame GIFs produce static stickers. GIF input is limited to the configured image byte limit, 300 frames and 40 million cumulative canvas pixels. Animated WebP stickers must be 512×512 pixels, under 500 KiB and at most 10 seconds long.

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\SendApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.
$idempotency_key = order-1042-confirmation; // string | Omit this header or send it once. For compatibility, one empty value counts as omitted and identical nonempty values count as one key. Conflicting values or repeated empty headers return 400 INVALID_IDEMPOTENCY_KEY. Makes an immediate send safe to repeat. GOWA derives the WhatsApp message id from the key (1-255 printable ASCII characters) and the sending account, so a repeat with the same key returns the first send's `message_id` without sending again. The id is not the key itself. Reusing a key for a send to a different recipient within the 24-hour memory window returns 409 IDEMPOTENCY_KEY_REUSED. Remembered in memory for 24 hours and, with chat storage on, in the message history. For scheduled sends, the key is scoped to the device slot. Repeating the key for the same recipient returns the original `schedule_id` and times while the schedule is retained, even after a restart or cancellation. Changing the recipient returns 409 IDEMPOTENCY_KEY_REUSED. Use a fresh key for each new schedule.
$scheduled_at = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | RFC3339 time of the first send. Must be in the future. The first send always happens at this time, even if it falls outside `weekdays` or `day_of_month`; those set the repeats that follow.
$timezone = 'timezone_example'; // string | IANA timezone used to compute recurring runs. Required when scheduled_at is set.
$recurrence = 'once'; // string | How often to repeat the send
$weekdays = array(56); // int[] | Days to send on, 0=Sunday through 6=Saturday. Required when recurrence is weekly.
$day_of_month = 56; // int | Day of the month to send on, clamped to the month's last day. Required when recurrence is monthly.
$end_at = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Recurring only. No sends happen after this time; must be after scheduled_at.
$occurrence_limit = 56; // int | Recurring only. Stop after this many sends.
$phone = 'phone_example'; // string | Phone number with country code
$sticker = '/path/to/file.txt'; // \SplFileObject | Sticker image file (jpg/jpeg/png/webp/gif)
$sticker_url = 'sticker_url_example'; // string | Supply exactly one of `sticker` or `sticker_url`. The URL must use HTTP or HTTPS. Both sources use the `max_image_size` limit from `/app/info`. A supported image MIME type is sufficient for URLs without a filename extension.
$duration = 56; // int | Disappearing message duration in seconds. Allowed values: 0 (no expiry), 86400 (24h), 604800 (7d), 7776000 (90d).
$reply_message_id = 'reply_message_id_example'; // string | Message ID that you want reply
$is_forwarded = True; // bool | Whether this is a forwarded sticker

try {
    $result = $apiInstance->sendSticker($x_device_id, $idempotency_key, $scheduled_at, $timezone, $recurrence, $weekdays, $day_of_month, $end_at, $occurrence_limit, $phone, $sticker, $sticker_url, $duration, $reply_message_id, $is_forwarded);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SendApi->sendSticker: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **x_device_id** | **string**| Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the &#x60;device_id&#x60; query parameter. Use &#x60;%20&#x60; for a space and &#x60;%2B&#x60; for a plus in both the header and query. A raw &#x60;+&#x60; in the header means a space on existing REST routes and a literal plus on &#x60;/send/blasts&#x60; and its subroutes. Query strings always interpret a raw &#x60;+&#x60; as a space. | [optional] |
| **idempotency_key** | **string**| Omit this header or send it once. For compatibility, one empty value counts as omitted and identical nonempty values count as one key. Conflicting values or repeated empty headers return 400 INVALID_IDEMPOTENCY_KEY. Makes an immediate send safe to repeat. GOWA derives the WhatsApp message id from the key (1-255 printable ASCII characters) and the sending account, so a repeat with the same key returns the first send&#39;s &#x60;message_id&#x60; without sending again. The id is not the key itself. Reusing a key for a send to a different recipient within the 24-hour memory window returns 409 IDEMPOTENCY_KEY_REUSED. Remembered in memory for 24 hours and, with chat storage on, in the message history. For scheduled sends, the key is scoped to the device slot. Repeating the key for the same recipient returns the original &#x60;schedule_id&#x60; and times while the schedule is retained, even after a restart or cancellation. Changing the recipient returns 409 IDEMPOTENCY_KEY_REUSED. Use a fresh key for each new schedule. | [optional] |
| **scheduled_at** | **\DateTime**| RFC3339 time of the first send. Must be in the future. The first send always happens at this time, even if it falls outside &#x60;weekdays&#x60; or &#x60;day_of_month&#x60;; those set the repeats that follow. | [optional] |
| **timezone** | **string**| IANA timezone used to compute recurring runs. Required when scheduled_at is set. | [optional] |
| **recurrence** | **string**| How often to repeat the send | [optional] [default to &#39;once&#39;] |
| **weekdays** | [**int[]**](../Model/int.md)| Days to send on, 0&#x3D;Sunday through 6&#x3D;Saturday. Required when recurrence is weekly. | [optional] |
| **day_of_month** | **int**| Day of the month to send on, clamped to the month&#39;s last day. Required when recurrence is monthly. | [optional] |
| **end_at** | **\DateTime**| Recurring only. No sends happen after this time; must be after scheduled_at. | [optional] |
| **occurrence_limit** | **int**| Recurring only. Stop after this many sends. | [optional] |
| **phone** | **string**| Phone number with country code | [optional] |
| **sticker** | **\SplFileObject****\SplFileObject**| Sticker image file (jpg/jpeg/png/webp/gif) | [optional] |
| **sticker_url** | **string**| Supply exactly one of &#x60;sticker&#x60; or &#x60;sticker_url&#x60;. The URL must use HTTP or HTTPS. Both sources use the &#x60;max_image_size&#x60; limit from &#x60;/app/info&#x60;. A supported image MIME type is sufficient for URLs without a filename extension. | [optional] |
| **duration** | **int**| Disappearing message duration in seconds. Allowed values: 0 (no expiry), 86400 (24h), 604800 (7d), 7776000 (90d). | [optional] |
| **reply_message_id** | **string**| Message ID that you want reply | [optional] |
| **is_forwarded** | **bool**| Whether this is a forwarded sticker | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\SendResponse**](../Model/SendResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

### HTTP request headers

- **Content-Type**: `multipart/form-data`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `sendVideo()`

```php
sendVideo($x_device_id, $idempotency_key, $scheduled_at, $timezone, $recurrence, $weekdays, $day_of_month, $end_at, $occurrence_limit, $phone, $caption, $mentions, $reply_message_id, $view_once, $video, $video_url, $compress, $hd, $gif_playback, $duration, $is_forwarded, $allow_reshare, $as_note, $as_group_status): \SdkWhatsappWebMultiDevice\Model\SendResponse
```

Send Video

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\SendApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.
$idempotency_key = order-1042-confirmation; // string | Omit this header or send it once. For compatibility, one empty value counts as omitted and identical nonempty values count as one key. Conflicting values or repeated empty headers return 400 INVALID_IDEMPOTENCY_KEY. Makes an immediate send safe to repeat. GOWA derives the WhatsApp message id from the key (1-255 printable ASCII characters) and the sending account, so a repeat with the same key returns the first send's `message_id` without sending again. The id is not the key itself. Reusing a key for a send to a different recipient within the 24-hour memory window returns 409 IDEMPOTENCY_KEY_REUSED. Remembered in memory for 24 hours and, with chat storage on, in the message history. For scheduled sends, the key is scoped to the device slot. Repeating the key for the same recipient returns the original `schedule_id` and times while the schedule is retained, even after a restart or cancellation. Changing the recipient returns 409 IDEMPOTENCY_KEY_REUSED. Use a fresh key for each new schedule.
$scheduled_at = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | RFC3339 time of the first send. Must be in the future. The first send always happens at this time, even if it falls outside `weekdays` or `day_of_month`; those set the repeats that follow.
$timezone = 'timezone_example'; // string | IANA timezone used to compute recurring runs. Required when scheduled_at is set.
$recurrence = 'once'; // string | How often to repeat the send
$weekdays = array(56); // int[] | Days to send on, 0=Sunday through 6=Saturday. Required when recurrence is weekly.
$day_of_month = 56; // int | Day of the month to send on, clamped to the month's last day. Required when recurrence is monthly.
$end_at = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Recurring only. No sends happen after this time; must be after scheduled_at.
$occurrence_limit = 56; // int | Recurring only. Stop after this many sends.
$phone = 'phone_example'; // string | Phone number with country code
$caption = 'caption_example'; // string | Caption to send
$mentions = array('mentions_example'); // string[] | List of phone numbers to mention (ghost mentions - no @ required in caption). `@phone` in the caption is also mentioned. Use special keyword \\\"@everyone\\\" to mention all group participants. Send one `mentions` form field per entry.
$reply_message_id = 'reply_message_id_example'; // string | Message ID that you want reply
$view_once = True; // bool | View once
$video = '/path/to/file.txt'; // \SplFileObject | Video to send
$video_url = 'video_url_example'; // string | Supply exactly one of `video` or `video_url`. The URL must use HTTP or HTTPS. Both sources use the `max_video_size` limit from `/app/info`.
$compress = True; // bool | Compress video
$hd = True; // bool | Send an H.264 8-bit YUV 4:2:0 high-definition video rendition at CRF 23, capped at 1280x1280 while preserving aspect ratio and avoiding upscaling. Overrides compress when true.
$gif_playback = True; // bool | Display video as GIF (looping, silent, autoplay)
$duration = 56; // int | Disappearing message duration in seconds. Allowed values: 0 (no expiry), 86400 (24h), 604800 (7d), 7776000 (90d).
$is_forwarded = True; // bool | Whether this is a forwarded message
$allow_reshare = True; // bool | Show the reshare button to status viewers. Requires `phone` to be `status@broadcast` or `as_group_status`; GOWA rejects the field for an ordinary message.
$as_note = True; // bool | Send as a round video note. Cannot be combined with `caption`, `view_once` or `gif_playback`, or sent to a channel or `status@broadcast`. Check `video_note` in `/app/info` first; older servers ignore this field and send a regular video.
$as_group_status = True; // bool | Post as a status of the group in `phone` instead of a chat message. Only members of that group can see it, and it expires after 24 hours. Requires a group JID and cannot be combined with `duration`, `reply_message_id`, `view_once` or `as_note`. In a group where only admins can send messages, the account must be an admin. Otherwise GOWA answers 403 with `GROUP_ADMIN_REQUIRED`. Check `group_status` in `/app/info` first; older servers ignore this field and send an ordinary message to the group.

try {
    $result = $apiInstance->sendVideo($x_device_id, $idempotency_key, $scheduled_at, $timezone, $recurrence, $weekdays, $day_of_month, $end_at, $occurrence_limit, $phone, $caption, $mentions, $reply_message_id, $view_once, $video, $video_url, $compress, $hd, $gif_playback, $duration, $is_forwarded, $allow_reshare, $as_note, $as_group_status);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SendApi->sendVideo: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **x_device_id** | **string**| Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the &#x60;device_id&#x60; query parameter. Use &#x60;%20&#x60; for a space and &#x60;%2B&#x60; for a plus in both the header and query. A raw &#x60;+&#x60; in the header means a space on existing REST routes and a literal plus on &#x60;/send/blasts&#x60; and its subroutes. Query strings always interpret a raw &#x60;+&#x60; as a space. | [optional] |
| **idempotency_key** | **string**| Omit this header or send it once. For compatibility, one empty value counts as omitted and identical nonempty values count as one key. Conflicting values or repeated empty headers return 400 INVALID_IDEMPOTENCY_KEY. Makes an immediate send safe to repeat. GOWA derives the WhatsApp message id from the key (1-255 printable ASCII characters) and the sending account, so a repeat with the same key returns the first send&#39;s &#x60;message_id&#x60; without sending again. The id is not the key itself. Reusing a key for a send to a different recipient within the 24-hour memory window returns 409 IDEMPOTENCY_KEY_REUSED. Remembered in memory for 24 hours and, with chat storage on, in the message history. For scheduled sends, the key is scoped to the device slot. Repeating the key for the same recipient returns the original &#x60;schedule_id&#x60; and times while the schedule is retained, even after a restart or cancellation. Changing the recipient returns 409 IDEMPOTENCY_KEY_REUSED. Use a fresh key for each new schedule. | [optional] |
| **scheduled_at** | **\DateTime**| RFC3339 time of the first send. Must be in the future. The first send always happens at this time, even if it falls outside &#x60;weekdays&#x60; or &#x60;day_of_month&#x60;; those set the repeats that follow. | [optional] |
| **timezone** | **string**| IANA timezone used to compute recurring runs. Required when scheduled_at is set. | [optional] |
| **recurrence** | **string**| How often to repeat the send | [optional] [default to &#39;once&#39;] |
| **weekdays** | [**int[]**](../Model/int.md)| Days to send on, 0&#x3D;Sunday through 6&#x3D;Saturday. Required when recurrence is weekly. | [optional] |
| **day_of_month** | **int**| Day of the month to send on, clamped to the month&#39;s last day. Required when recurrence is monthly. | [optional] |
| **end_at** | **\DateTime**| Recurring only. No sends happen after this time; must be after scheduled_at. | [optional] |
| **occurrence_limit** | **int**| Recurring only. Stop after this many sends. | [optional] |
| **phone** | **string**| Phone number with country code | [optional] |
| **caption** | **string**| Caption to send | [optional] |
| **mentions** | [**string[]**](../Model/string.md)| List of phone numbers to mention (ghost mentions - no @ required in caption). &#x60;@phone&#x60; in the caption is also mentioned. Use special keyword \\\&quot;@everyone\\\&quot; to mention all group participants. Send one &#x60;mentions&#x60; form field per entry. | [optional] |
| **reply_message_id** | **string**| Message ID that you want reply | [optional] |
| **view_once** | **bool**| View once | [optional] |
| **video** | **\SplFileObject****\SplFileObject**| Video to send | [optional] |
| **video_url** | **string**| Supply exactly one of &#x60;video&#x60; or &#x60;video_url&#x60;. The URL must use HTTP or HTTPS. Both sources use the &#x60;max_video_size&#x60; limit from &#x60;/app/info&#x60;. | [optional] |
| **compress** | **bool**| Compress video | [optional] |
| **hd** | **bool**| Send an H.264 8-bit YUV 4:2:0 high-definition video rendition at CRF 23, capped at 1280x1280 while preserving aspect ratio and avoiding upscaling. Overrides compress when true. | [optional] |
| **gif_playback** | **bool**| Display video as GIF (looping, silent, autoplay) | [optional] |
| **duration** | **int**| Disappearing message duration in seconds. Allowed values: 0 (no expiry), 86400 (24h), 604800 (7d), 7776000 (90d). | [optional] |
| **is_forwarded** | **bool**| Whether this is a forwarded message | [optional] |
| **allow_reshare** | **bool**| Show the reshare button to status viewers. Requires &#x60;phone&#x60; to be &#x60;status@broadcast&#x60; or &#x60;as_group_status&#x60;; GOWA rejects the field for an ordinary message. | [optional] |
| **as_note** | **bool**| Send as a round video note. Cannot be combined with &#x60;caption&#x60;, &#x60;view_once&#x60; or &#x60;gif_playback&#x60;, or sent to a channel or &#x60;status@broadcast&#x60;. Check &#x60;video_note&#x60; in &#x60;/app/info&#x60; first; older servers ignore this field and send a regular video. | [optional] |
| **as_group_status** | **bool**| Post as a status of the group in &#x60;phone&#x60; instead of a chat message. Only members of that group can see it, and it expires after 24 hours. Requires a group JID and cannot be combined with &#x60;duration&#x60;, &#x60;reply_message_id&#x60;, &#x60;view_once&#x60; or &#x60;as_note&#x60;. In a group where only admins can send messages, the account must be an admin. Otherwise GOWA answers 403 with &#x60;GROUP_ADMIN_REQUIRED&#x60;. Check &#x60;group_status&#x60; in &#x60;/app/info&#x60; first; older servers ignore this field and send an ordinary message to the group. | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\SendResponse**](../Model/SendResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

### HTTP request headers

- **Content-Type**: `multipart/form-data`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
