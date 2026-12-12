# SdkWhatsappWebMultiDevice\SendApi

Send Message (Text/Image/File/Video).

All URIs are relative to http://localhost:3000, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**cancelScheduledSend()**](SendApi.md#cancelScheduledSend) | **POST** /send/schedules/{schedule_id}/cancel | Cancel a scheduled send |
| [**getScheduledSend()**](SendApi.md#getScheduledSend) | **GET** /send/schedules/{schedule_id} | Get a scheduled send |
| [**listScheduledSends()**](SendApi.md#listScheduledSends) | **GET** /send/schedules | List scheduled sends |
| [**pauseScheduledSend()**](SendApi.md#pauseScheduledSend) | **POST** /send/schedules/{schedule_id}/pause | Pause a scheduled send |
| [**resumeScheduledSend()**](SendApi.md#resumeScheduledSend) | **POST** /send/schedules/{schedule_id}/resume | Resume a paused scheduled send |
| [**sendAudio()**](SendApi.md#sendAudio) | **POST** /send/audio | Send Audio |
| [**sendChatPresence()**](SendApi.md#sendChatPresence) | **POST** /send/chat-presence | Send chat presence (typing indicator) |
| [**sendContact()**](SendApi.md#sendContact) | **POST** /send/contact | Send Contact |
| [**sendFile()**](SendApi.md#sendFile) | **POST** /send/file | Send File |
| [**sendImage()**](SendApi.md#sendImage) | **POST** /send/image | Send Image |
| [**sendInteractive()**](SendApi.md#sendInteractive) | **POST** /send/interactive | Send an experimental interactive message |
| [**sendLink()**](SendApi.md#sendLink) | **POST** /send/link | Send Link |
| [**sendLocation()**](SendApi.md#sendLocation) | **POST** /send/location | Send Location |
| [**sendMessage()**](SendApi.md#sendMessage) | **POST** /send/message | Send Message |
| [**sendPoll()**](SendApi.md#sendPoll) | **POST** /send/poll | Send Poll / Vote |
| [**sendPresence()**](SendApi.md#sendPresence) | **POST** /send/presence | Send presence status |
| [**sendSticker()**](SendApi.md#sendSticker) | **POST** /send/sticker | Send Sticker |
| [**sendVideo()**](SendApi.md#sendVideo) | **POST** /send/video | Send Video |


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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\SendApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$schedule_id = 'schedule_id_example'; // string | Schedule ID returned as `schedule_id` by a scheduled send
$x_device_id = my-device-id; // string | Device identifier for multi-device support. Required when multiple devices are registered. If only one device is registered, it will be used as the default. Can also be provided as `device_id` query parameter.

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
| **x_device_id** | **string**| Device identifier for multi-device support. Required when multiple devices are registered. If only one device is registered, it will be used as the default. Can also be provided as &#x60;device_id&#x60; query parameter. | [optional] |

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\SendApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$schedule_id = 'schedule_id_example'; // string | Schedule ID returned as `schedule_id` by a scheduled send
$x_device_id = my-device-id; // string | Device identifier for multi-device support. Required when multiple devices are registered. If only one device is registered, it will be used as the default. Can also be provided as `device_id` query parameter.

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
| **x_device_id** | **string**| Device identifier for multi-device support. Required when multiple devices are registered. If only one device is registered, it will be used as the default. Can also be provided as &#x60;device_id&#x60; query parameter. | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\ScheduleResponse**](../Model/ScheduleResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\SendApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$x_device_id = my-device-id; // string | Device identifier for multi-device support. Required when multiple devices are registered. If only one device is registered, it will be used as the default. Can also be provided as `device_id` query parameter.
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
| **x_device_id** | **string**| Device identifier for multi-device support. Required when multiple devices are registered. If only one device is registered, it will be used as the default. Can also be provided as &#x60;device_id&#x60; query parameter. | [optional] |
| **status** | **string**| Only schedules in this status | [optional] |
| **search** | **string**| Match the recipient or the message text | [optional] |
| **message_type** | **string**| Only this kind of scheduled send | [optional] |
| **limit** | **int**| Maximum number of matching items to return. | [optional] [default to 25] |
| **offset** | **int**| Number of matching items to skip. | [optional] [default to 0] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\ScheduleListResponse**](../Model/ScheduleListResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\SendApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$schedule_id = 'schedule_id_example'; // string | Schedule ID returned as `schedule_id` by a scheduled send
$x_device_id = my-device-id; // string | Device identifier for multi-device support. Required when multiple devices are registered. If only one device is registered, it will be used as the default. Can also be provided as `device_id` query parameter.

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
| **x_device_id** | **string**| Device identifier for multi-device support. Required when multiple devices are registered. If only one device is registered, it will be used as the default. Can also be provided as &#x60;device_id&#x60; query parameter. | [optional] |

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\SendApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$schedule_id = 'schedule_id_example'; // string | Schedule ID returned as `schedule_id` by a scheduled send
$x_device_id = my-device-id; // string | Device identifier for multi-device support. Required when multiple devices are registered. If only one device is registered, it will be used as the default. Can also be provided as `device_id` query parameter.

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
| **x_device_id** | **string**| Device identifier for multi-device support. Required when multiple devices are registered. If only one device is registered, it will be used as the default. Can also be provided as &#x60;device_id&#x60; query parameter. | [optional] |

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\SendApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$x_device_id = my-device-id; // string | Device identifier for multi-device support. Required when multiple devices are registered. If only one device is registered, it will be used as the default. Can also be provided as `device_id` query parameter.
$idempotency_key = order-1042-confirmation; // string | Makes an immediate send safe to repeat. GOWA derives the WhatsApp message id from the key (1-255 printable ASCII characters) and the sending account, so a repeat with the same key returns the first send's `message_id` without sending again. The id is not the key itself. Reusing a key for a send to a different recipient within the 24-hour memory window returns 409 IDEMPOTENCY_KEY_REUSED. Remembered in memory for 24 hours and, with chat storage on, in the message history. For scheduled sends, the key is scoped to the device slot. Repeating the key for the same recipient returns the original `schedule_id` and times while the schedule is retained, even after a restart or cancellation. Changing the recipient returns 409 IDEMPOTENCY_KEY_REUSED. Use a fresh key for each new schedule.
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
| **x_device_id** | **string**| Device identifier for multi-device support. Required when multiple devices are registered. If only one device is registered, it will be used as the default. Can also be provided as &#x60;device_id&#x60; query parameter. | [optional] |
| **idempotency_key** | **string**| Makes an immediate send safe to repeat. GOWA derives the WhatsApp message id from the key (1-255 printable ASCII characters) and the sending account, so a repeat with the same key returns the first send&#39;s &#x60;message_id&#x60; without sending again. The id is not the key itself. Reusing a key for a send to a different recipient within the 24-hour memory window returns 409 IDEMPOTENCY_KEY_REUSED. Remembered in memory for 24 hours and, with chat storage on, in the message history. For scheduled sends, the key is scoped to the device slot. Repeating the key for the same recipient returns the original &#x60;schedule_id&#x60; and times while the schedule is retained, even after a restart or cancellation. Changing the recipient returns 409 IDEMPOTENCY_KEY_REUSED. Use a fresh key for each new schedule. | [optional] |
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

[basicAuth](../../README.md#basicAuth)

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

Send typing indicator to start or stop showing that you are composing a message. Presence cannot be scheduled; schedule fields (scheduled_at, timezone, recurrence, ...) are rejected with 400.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure HTTP basic authorization: basicAuth
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()
              ->setUsername('YOUR_USERNAME')
              ->setPassword('YOUR_PASSWORD');


$apiInstance = new SdkWhatsappWebMultiDevice\Api\SendApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$send_chat_presence_request = new \SdkWhatsappWebMultiDevice\Model\SendChatPresenceRequest(); // \SdkWhatsappWebMultiDevice\Model\SendChatPresenceRequest
$x_device_id = my-device-id; // string | Device identifier for multi-device support. Required when multiple devices are registered. If only one device is registered, it will be used as the default. Can also be provided as `device_id` query parameter.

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
| **x_device_id** | **string**| Device identifier for multi-device support. Required when multiple devices are registered. If only one device is registered, it will be used as the default. Can also be provided as &#x60;device_id&#x60; query parameter. | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\SendResponse**](../Model/SendResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth)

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\SendApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$x_device_id = my-device-id; // string | Device identifier for multi-device support. Required when multiple devices are registered. If only one device is registered, it will be used as the default. Can also be provided as `device_id` query parameter.
$idempotency_key = order-1042-confirmation; // string | Makes an immediate send safe to repeat. GOWA derives the WhatsApp message id from the key (1-255 printable ASCII characters) and the sending account, so a repeat with the same key returns the first send's `message_id` without sending again. The id is not the key itself. Reusing a key for a send to a different recipient within the 24-hour memory window returns 409 IDEMPOTENCY_KEY_REUSED. Remembered in memory for 24 hours and, with chat storage on, in the message history. For scheduled sends, the key is scoped to the device slot. Repeating the key for the same recipient returns the original `schedule_id` and times while the schedule is retained, even after a restart or cancellation. Changing the recipient returns 409 IDEMPOTENCY_KEY_REUSED. Use a fresh key for each new schedule.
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
| **x_device_id** | **string**| Device identifier for multi-device support. Required when multiple devices are registered. If only one device is registered, it will be used as the default. Can also be provided as &#x60;device_id&#x60; query parameter. | [optional] |
| **idempotency_key** | **string**| Makes an immediate send safe to repeat. GOWA derives the WhatsApp message id from the key (1-255 printable ASCII characters) and the sending account, so a repeat with the same key returns the first send&#39;s &#x60;message_id&#x60; without sending again. The id is not the key itself. Reusing a key for a send to a different recipient within the 24-hour memory window returns 409 IDEMPOTENCY_KEY_REUSED. Remembered in memory for 24 hours and, with chat storage on, in the message history. For scheduled sends, the key is scoped to the device slot. Repeating the key for the same recipient returns the original &#x60;schedule_id&#x60; and times while the schedule is retained, even after a restart or cancellation. Changing the recipient returns 409 IDEMPOTENCY_KEY_REUSED. Use a fresh key for each new schedule. | [optional] |
| **send_contact_request** | [**\SdkWhatsappWebMultiDevice\Model\SendContactRequest**](../Model/SendContactRequest.md)|  | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\SendResponse**](../Model/SendResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth)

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\SendApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$x_device_id = my-device-id; // string | Device identifier for multi-device support. Required when multiple devices are registered. If only one device is registered, it will be used as the default. Can also be provided as `device_id` query parameter.
$idempotency_key = order-1042-confirmation; // string | Makes an immediate send safe to repeat. GOWA derives the WhatsApp message id from the key (1-255 printable ASCII characters) and the sending account, so a repeat with the same key returns the first send's `message_id` without sending again. The id is not the key itself. Reusing a key for a send to a different recipient within the 24-hour memory window returns 409 IDEMPOTENCY_KEY_REUSED. Remembered in memory for 24 hours and, with chat storage on, in the message history. For scheduled sends, the key is scoped to the device slot. Repeating the key for the same recipient returns the original `schedule_id` and times while the schedule is retained, even after a restart or cancellation. Changing the recipient returns 409 IDEMPOTENCY_KEY_REUSED. Use a fresh key for each new schedule.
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
| **x_device_id** | **string**| Device identifier for multi-device support. Required when multiple devices are registered. If only one device is registered, it will be used as the default. Can also be provided as &#x60;device_id&#x60; query parameter. | [optional] |
| **idempotency_key** | **string**| Makes an immediate send safe to repeat. GOWA derives the WhatsApp message id from the key (1-255 printable ASCII characters) and the sending account, so a repeat with the same key returns the first send&#39;s &#x60;message_id&#x60; without sending again. The id is not the key itself. Reusing a key for a send to a different recipient within the 24-hour memory window returns 409 IDEMPOTENCY_KEY_REUSED. Remembered in memory for 24 hours and, with chat storage on, in the message history. For scheduled sends, the key is scoped to the device slot. Repeating the key for the same recipient returns the original &#x60;schedule_id&#x60; and times while the schedule is retained, even after a restart or cancellation. Changing the recipient returns 409 IDEMPOTENCY_KEY_REUSED. Use a fresh key for each new schedule. | [optional] |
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

[basicAuth](../../README.md#basicAuth)

### HTTP request headers

- **Content-Type**: `multipart/form-data`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `sendImage()`

```php
sendImage($x_device_id, $idempotency_key, $scheduled_at, $timezone, $recurrence, $weekdays, $day_of_month, $end_at, $occurrence_limit, $phone, $caption, $mentions, $reply_message_id, $view_once, $image, $image_url, $compress, $hd, $duration, $is_forwarded, $allow_reshare): \SdkWhatsappWebMultiDevice\Model\SendResponse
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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\SendApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$x_device_id = my-device-id; // string | Device identifier for multi-device support. Required when multiple devices are registered. If only one device is registered, it will be used as the default. Can also be provided as `device_id` query parameter.
$idempotency_key = order-1042-confirmation; // string | Makes an immediate send safe to repeat. GOWA derives the WhatsApp message id from the key (1-255 printable ASCII characters) and the sending account, so a repeat with the same key returns the first send's `message_id` without sending again. The id is not the key itself. Reusing a key for a send to a different recipient within the 24-hour memory window returns 409 IDEMPOTENCY_KEY_REUSED. Remembered in memory for 24 hours and, with chat storage on, in the message history. For scheduled sends, the key is scoped to the device slot. Repeating the key for the same recipient returns the original `schedule_id` and times while the schedule is retained, even after a restart or cancellation. Changing the recipient returns 409 IDEMPOTENCY_KEY_REUSED. Use a fresh key for each new schedule.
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
$allow_reshare = True; // bool | Show the reshare button to status viewers. Requires `phone` to be `status@broadcast`; GOWA rejects the field for any other recipient.

try {
    $result = $apiInstance->sendImage($x_device_id, $idempotency_key, $scheduled_at, $timezone, $recurrence, $weekdays, $day_of_month, $end_at, $occurrence_limit, $phone, $caption, $mentions, $reply_message_id, $view_once, $image, $image_url, $compress, $hd, $duration, $is_forwarded, $allow_reshare);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SendApi->sendImage: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **x_device_id** | **string**| Device identifier for multi-device support. Required when multiple devices are registered. If only one device is registered, it will be used as the default. Can also be provided as &#x60;device_id&#x60; query parameter. | [optional] |
| **idempotency_key** | **string**| Makes an immediate send safe to repeat. GOWA derives the WhatsApp message id from the key (1-255 printable ASCII characters) and the sending account, so a repeat with the same key returns the first send&#39;s &#x60;message_id&#x60; without sending again. The id is not the key itself. Reusing a key for a send to a different recipient within the 24-hour memory window returns 409 IDEMPOTENCY_KEY_REUSED. Remembered in memory for 24 hours and, with chat storage on, in the message history. For scheduled sends, the key is scoped to the device slot. Repeating the key for the same recipient returns the original &#x60;schedule_id&#x60; and times while the schedule is retained, even after a restart or cancellation. Changing the recipient returns 409 IDEMPOTENCY_KEY_REUSED. Use a fresh key for each new schedule. | [optional] |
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
| **allow_reshare** | **bool**| Show the reshare button to status viewers. Requires &#x60;phone&#x60; to be &#x60;status@broadcast&#x60;; GOWA rejects the field for any other recipient. | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\SendResponse**](../Model/SendResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth)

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

Immediate-only REST send for native-flow buttons, selection lists, location requests, and carousels. Not supported by scheduled sends or MCP. Uses an unofficial protocol; API success does not guarantee recipient rendering or delivery. Accepts individual user or group recipients only. Provide either buttons or cards. Overall HTTP body limits also apply.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure HTTP basic authorization: basicAuth
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()
              ->setUsername('YOUR_USERNAME')
              ->setPassword('YOUR_PASSWORD');


$apiInstance = new SdkWhatsappWebMultiDevice\Api\SendApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$interactive_send_request = {"phone":"628123456789","body":"Confirm your order?","buttons":[{"name":"quick_reply","params":{"display_text":"Confirm","id":"confirm"}}]}; // \SdkWhatsappWebMultiDevice\Model\InteractiveSendRequest
$x_device_id = my-device-id; // string | Device identifier for multi-device support. Required when multiple devices are registered. If only one device is registered, it will be used as the default. Can also be provided as `device_id` query parameter.
$idempotency_key = order-1042-confirmation; // string | Makes an immediate send safe to repeat. GOWA derives the WhatsApp message id from the key (1-255 printable ASCII characters) and the sending account, so a repeat with the same key returns the first send's `message_id` without sending again. The id is not the key itself. Reusing a key for a send to a different recipient within the 24-hour memory window returns 409 IDEMPOTENCY_KEY_REUSED. Remembered in memory for 24 hours and, with chat storage on, in the message history. For scheduled sends, the key is scoped to the device slot. Repeating the key for the same recipient returns the original `schedule_id` and times while the schedule is retained, even after a restart or cancellation. Changing the recipient returns 409 IDEMPOTENCY_KEY_REUSED. Use a fresh key for each new schedule.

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
| **x_device_id** | **string**| Device identifier for multi-device support. Required when multiple devices are registered. If only one device is registered, it will be used as the default. Can also be provided as &#x60;device_id&#x60; query parameter. | [optional] |
| **idempotency_key** | **string**| Makes an immediate send safe to repeat. GOWA derives the WhatsApp message id from the key (1-255 printable ASCII characters) and the sending account, so a repeat with the same key returns the first send&#39;s &#x60;message_id&#x60; without sending again. The id is not the key itself. Reusing a key for a send to a different recipient within the 24-hour memory window returns 409 IDEMPOTENCY_KEY_REUSED. Remembered in memory for 24 hours and, with chat storage on, in the message history. For scheduled sends, the key is scoped to the device slot. Repeating the key for the same recipient returns the original &#x60;schedule_id&#x60; and times while the schedule is retained, even after a restart or cancellation. Changing the recipient returns 409 IDEMPOTENCY_KEY_REUSED. Use a fresh key for each new schedule. | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\SendResponse**](../Model/SendResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth)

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

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure HTTP basic authorization: basicAuth
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()
              ->setUsername('YOUR_USERNAME')
              ->setPassword('YOUR_PASSWORD');


$apiInstance = new SdkWhatsappWebMultiDevice\Api\SendApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$x_device_id = my-device-id; // string | Device identifier for multi-device support. Required when multiple devices are registered. If only one device is registered, it will be used as the default. Can also be provided as `device_id` query parameter.
$idempotency_key = order-1042-confirmation; // string | Makes an immediate send safe to repeat. GOWA derives the WhatsApp message id from the key (1-255 printable ASCII characters) and the sending account, so a repeat with the same key returns the first send's `message_id` without sending again. The id is not the key itself. Reusing a key for a send to a different recipient within the 24-hour memory window returns 409 IDEMPOTENCY_KEY_REUSED. Remembered in memory for 24 hours and, with chat storage on, in the message history. For scheduled sends, the key is scoped to the device slot. Repeating the key for the same recipient returns the original `schedule_id` and times while the schedule is retained, even after a restart or cancellation. Changing the recipient returns 409 IDEMPOTENCY_KEY_REUSED. Use a fresh key for each new schedule.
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
| **x_device_id** | **string**| Device identifier for multi-device support. Required when multiple devices are registered. If only one device is registered, it will be used as the default. Can also be provided as &#x60;device_id&#x60; query parameter. | [optional] |
| **idempotency_key** | **string**| Makes an immediate send safe to repeat. GOWA derives the WhatsApp message id from the key (1-255 printable ASCII characters) and the sending account, so a repeat with the same key returns the first send&#39;s &#x60;message_id&#x60; without sending again. The id is not the key itself. Reusing a key for a send to a different recipient within the 24-hour memory window returns 409 IDEMPOTENCY_KEY_REUSED. Remembered in memory for 24 hours and, with chat storage on, in the message history. For scheduled sends, the key is scoped to the device slot. Repeating the key for the same recipient returns the original &#x60;schedule_id&#x60; and times while the schedule is retained, even after a restart or cancellation. Changing the recipient returns 409 IDEMPOTENCY_KEY_REUSED. Use a fresh key for each new schedule. | [optional] |
| **send_link_request** | [**\SdkWhatsappWebMultiDevice\Model\SendLinkRequest**](../Model/SendLinkRequest.md)|  | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\SendResponse**](../Model/SendResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth)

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\SendApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$x_device_id = my-device-id; // string | Device identifier for multi-device support. Required when multiple devices are registered. If only one device is registered, it will be used as the default. Can also be provided as `device_id` query parameter.
$idempotency_key = order-1042-confirmation; // string | Makes an immediate send safe to repeat. GOWA derives the WhatsApp message id from the key (1-255 printable ASCII characters) and the sending account, so a repeat with the same key returns the first send's `message_id` without sending again. The id is not the key itself. Reusing a key for a send to a different recipient within the 24-hour memory window returns 409 IDEMPOTENCY_KEY_REUSED. Remembered in memory for 24 hours and, with chat storage on, in the message history. For scheduled sends, the key is scoped to the device slot. Repeating the key for the same recipient returns the original `schedule_id` and times while the schedule is retained, even after a restart or cancellation. Changing the recipient returns 409 IDEMPOTENCY_KEY_REUSED. Use a fresh key for each new schedule.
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
| **x_device_id** | **string**| Device identifier for multi-device support. Required when multiple devices are registered. If only one device is registered, it will be used as the default. Can also be provided as &#x60;device_id&#x60; query parameter. | [optional] |
| **idempotency_key** | **string**| Makes an immediate send safe to repeat. GOWA derives the WhatsApp message id from the key (1-255 printable ASCII characters) and the sending account, so a repeat with the same key returns the first send&#39;s &#x60;message_id&#x60; without sending again. The id is not the key itself. Reusing a key for a send to a different recipient within the 24-hour memory window returns 409 IDEMPOTENCY_KEY_REUSED. Remembered in memory for 24 hours and, with chat storage on, in the message history. For scheduled sends, the key is scoped to the device slot. Repeating the key for the same recipient returns the original &#x60;schedule_id&#x60; and times while the schedule is retained, even after a restart or cancellation. Changing the recipient returns 409 IDEMPOTENCY_KEY_REUSED. Use a fresh key for each new schedule. | [optional] |
| **send_location_request** | [**\SdkWhatsappWebMultiDevice\Model\SendLocationRequest**](../Model/SendLocationRequest.md)|  | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\SendResponse**](../Model/SendResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth)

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

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure HTTP basic authorization: basicAuth
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()
              ->setUsername('YOUR_USERNAME')
              ->setPassword('YOUR_PASSWORD');


$apiInstance = new SdkWhatsappWebMultiDevice\Api\SendApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$x_device_id = my-device-id; // string | Device identifier for multi-device support. Required when multiple devices are registered. If only one device is registered, it will be used as the default. Can also be provided as `device_id` query parameter.
$idempotency_key = order-1042-confirmation; // string | Makes an immediate send safe to repeat. GOWA derives the WhatsApp message id from the key (1-255 printable ASCII characters) and the sending account, so a repeat with the same key returns the first send's `message_id` without sending again. The id is not the key itself. Reusing a key for a send to a different recipient within the 24-hour memory window returns 409 IDEMPOTENCY_KEY_REUSED. Remembered in memory for 24 hours and, with chat storage on, in the message history. For scheduled sends, the key is scoped to the device slot. Repeating the key for the same recipient returns the original `schedule_id` and times while the schedule is retained, even after a restart or cancellation. Changing the recipient returns 409 IDEMPOTENCY_KEY_REUSED. Use a fresh key for each new schedule.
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
| **x_device_id** | **string**| Device identifier for multi-device support. Required when multiple devices are registered. If only one device is registered, it will be used as the default. Can also be provided as &#x60;device_id&#x60; query parameter. | [optional] |
| **idempotency_key** | **string**| Makes an immediate send safe to repeat. GOWA derives the WhatsApp message id from the key (1-255 printable ASCII characters) and the sending account, so a repeat with the same key returns the first send&#39;s &#x60;message_id&#x60; without sending again. The id is not the key itself. Reusing a key for a send to a different recipient within the 24-hour memory window returns 409 IDEMPOTENCY_KEY_REUSED. Remembered in memory for 24 hours and, with chat storage on, in the message history. For scheduled sends, the key is scoped to the device slot. Repeating the key for the same recipient returns the original &#x60;schedule_id&#x60; and times while the schedule is retained, even after a restart or cancellation. Changing the recipient returns 409 IDEMPOTENCY_KEY_REUSED. Use a fresh key for each new schedule. | [optional] |
| **send_message_request** | [**\SdkWhatsappWebMultiDevice\Model\SendMessageRequest**](../Model/SendMessageRequest.md)|  | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\SendResponse**](../Model/SendResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth)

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

Send Poll / Vote

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure HTTP basic authorization: basicAuth
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()
              ->setUsername('YOUR_USERNAME')
              ->setPassword('YOUR_PASSWORD');


$apiInstance = new SdkWhatsappWebMultiDevice\Api\SendApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$send_poll_request = new \SdkWhatsappWebMultiDevice\Model\SendPollRequest(); // \SdkWhatsappWebMultiDevice\Model\SendPollRequest
$x_device_id = my-device-id; // string | Device identifier for multi-device support. Required when multiple devices are registered. If only one device is registered, it will be used as the default. Can also be provided as `device_id` query parameter.
$idempotency_key = order-1042-confirmation; // string | Makes an immediate send safe to repeat. GOWA derives the WhatsApp message id from the key (1-255 printable ASCII characters) and the sending account, so a repeat with the same key returns the first send's `message_id` without sending again. The id is not the key itself. Reusing a key for a send to a different recipient within the 24-hour memory window returns 409 IDEMPOTENCY_KEY_REUSED. Remembered in memory for 24 hours and, with chat storage on, in the message history. For scheduled sends, the key is scoped to the device slot. Repeating the key for the same recipient returns the original `schedule_id` and times while the schedule is retained, even after a restart or cancellation. Changing the recipient returns 409 IDEMPOTENCY_KEY_REUSED. Use a fresh key for each new schedule.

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
| **x_device_id** | **string**| Device identifier for multi-device support. Required when multiple devices are registered. If only one device is registered, it will be used as the default. Can also be provided as &#x60;device_id&#x60; query parameter. | [optional] |
| **idempotency_key** | **string**| Makes an immediate send safe to repeat. GOWA derives the WhatsApp message id from the key (1-255 printable ASCII characters) and the sending account, so a repeat with the same key returns the first send&#39;s &#x60;message_id&#x60; without sending again. The id is not the key itself. Reusing a key for a send to a different recipient within the 24-hour memory window returns 409 IDEMPOTENCY_KEY_REUSED. Remembered in memory for 24 hours and, with chat storage on, in the message history. For scheduled sends, the key is scoped to the device slot. Repeating the key for the same recipient returns the original &#x60;schedule_id&#x60; and times while the schedule is retained, even after a restart or cancellation. Changing the recipient returns 409 IDEMPOTENCY_KEY_REUSED. Use a fresh key for each new schedule. | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\SendResponse**](../Model/SendResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth)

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\SendApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$send_presence_request = new \SdkWhatsappWebMultiDevice\Model\SendPresenceRequest(); // \SdkWhatsappWebMultiDevice\Model\SendPresenceRequest
$x_device_id = my-device-id; // string | Device identifier for multi-device support. Required when multiple devices are registered. If only one device is registered, it will be used as the default. Can also be provided as `device_id` query parameter.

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
| **x_device_id** | **string**| Device identifier for multi-device support. Required when multiple devices are registered. If only one device is registered, it will be used as the default. Can also be provided as &#x60;device_id&#x60; query parameter. | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\SendResponse**](../Model/SendResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth)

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\SendApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$x_device_id = my-device-id; // string | Device identifier for multi-device support. Required when multiple devices are registered. If only one device is registered, it will be used as the default. Can also be provided as `device_id` query parameter.
$idempotency_key = order-1042-confirmation; // string | Makes an immediate send safe to repeat. GOWA derives the WhatsApp message id from the key (1-255 printable ASCII characters) and the sending account, so a repeat with the same key returns the first send's `message_id` without sending again. The id is not the key itself. Reusing a key for a send to a different recipient within the 24-hour memory window returns 409 IDEMPOTENCY_KEY_REUSED. Remembered in memory for 24 hours and, with chat storage on, in the message history. For scheduled sends, the key is scoped to the device slot. Repeating the key for the same recipient returns the original `schedule_id` and times while the schedule is retained, even after a restart or cancellation. Changing the recipient returns 409 IDEMPOTENCY_KEY_REUSED. Use a fresh key for each new schedule.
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
| **x_device_id** | **string**| Device identifier for multi-device support. Required when multiple devices are registered. If only one device is registered, it will be used as the default. Can also be provided as &#x60;device_id&#x60; query parameter. | [optional] |
| **idempotency_key** | **string**| Makes an immediate send safe to repeat. GOWA derives the WhatsApp message id from the key (1-255 printable ASCII characters) and the sending account, so a repeat with the same key returns the first send&#39;s &#x60;message_id&#x60; without sending again. The id is not the key itself. Reusing a key for a send to a different recipient within the 24-hour memory window returns 409 IDEMPOTENCY_KEY_REUSED. Remembered in memory for 24 hours and, with chat storage on, in the message history. For scheduled sends, the key is scoped to the device slot. Repeating the key for the same recipient returns the original &#x60;schedule_id&#x60; and times while the schedule is retained, even after a restart or cancellation. Changing the recipient returns 409 IDEMPOTENCY_KEY_REUSED. Use a fresh key for each new schedule. | [optional] |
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

[basicAuth](../../README.md#basicAuth)

### HTTP request headers

- **Content-Type**: `multipart/form-data`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `sendVideo()`

```php
sendVideo($x_device_id, $idempotency_key, $scheduled_at, $timezone, $recurrence, $weekdays, $day_of_month, $end_at, $occurrence_limit, $phone, $caption, $mentions, $reply_message_id, $view_once, $video, $video_url, $compress, $hd, $gif_playback, $duration, $is_forwarded, $allow_reshare): \SdkWhatsappWebMultiDevice\Model\SendResponse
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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\SendApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$x_device_id = my-device-id; // string | Device identifier for multi-device support. Required when multiple devices are registered. If only one device is registered, it will be used as the default. Can also be provided as `device_id` query parameter.
$idempotency_key = order-1042-confirmation; // string | Makes an immediate send safe to repeat. GOWA derives the WhatsApp message id from the key (1-255 printable ASCII characters) and the sending account, so a repeat with the same key returns the first send's `message_id` without sending again. The id is not the key itself. Reusing a key for a send to a different recipient within the 24-hour memory window returns 409 IDEMPOTENCY_KEY_REUSED. Remembered in memory for 24 hours and, with chat storage on, in the message history. For scheduled sends, the key is scoped to the device slot. Repeating the key for the same recipient returns the original `schedule_id` and times while the schedule is retained, even after a restart or cancellation. Changing the recipient returns 409 IDEMPOTENCY_KEY_REUSED. Use a fresh key for each new schedule.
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
$allow_reshare = True; // bool | Show the reshare button to status viewers. Requires `phone` to be `status@broadcast`; GOWA rejects the field for any other recipient.

try {
    $result = $apiInstance->sendVideo($x_device_id, $idempotency_key, $scheduled_at, $timezone, $recurrence, $weekdays, $day_of_month, $end_at, $occurrence_limit, $phone, $caption, $mentions, $reply_message_id, $view_once, $video, $video_url, $compress, $hd, $gif_playback, $duration, $is_forwarded, $allow_reshare);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SendApi->sendVideo: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **x_device_id** | **string**| Device identifier for multi-device support. Required when multiple devices are registered. If only one device is registered, it will be used as the default. Can also be provided as &#x60;device_id&#x60; query parameter. | [optional] |
| **idempotency_key** | **string**| Makes an immediate send safe to repeat. GOWA derives the WhatsApp message id from the key (1-255 printable ASCII characters) and the sending account, so a repeat with the same key returns the first send&#39;s &#x60;message_id&#x60; without sending again. The id is not the key itself. Reusing a key for a send to a different recipient within the 24-hour memory window returns 409 IDEMPOTENCY_KEY_REUSED. Remembered in memory for 24 hours and, with chat storage on, in the message history. For scheduled sends, the key is scoped to the device slot. Repeating the key for the same recipient returns the original &#x60;schedule_id&#x60; and times while the schedule is retained, even after a restart or cancellation. Changing the recipient returns 409 IDEMPOTENCY_KEY_REUSED. Use a fresh key for each new schedule. | [optional] |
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
| **allow_reshare** | **bool**| Show the reshare button to status viewers. Requires &#x60;phone&#x60; to be &#x60;status@broadcast&#x60;; GOWA rejects the field for any other recipient. | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\SendResponse**](../Model/SendResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth)

### HTTP request headers

- **Content-Type**: `multipart/form-data`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
