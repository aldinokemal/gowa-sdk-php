# SdkWhatsappWebMultiDevice\CallApi

Incoming call logs, rejection and optional experimental voice and video controls

All URIs are relative to http://localhost:3000, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**answerVoiceCall()**](CallApi.md#answerVoiceCall) | **POST** /call/answer | Answer a ringing 1:1 voice call (beta) |
| [**controlCallMedia()**](CallApi.md#controlCallMedia) | **POST** /call/media | Play audio or control recording on an opted-in call (beta) |
| [**downloadCallRecording()**](CallApi.md#downloadCallRecording) | **GET** /call/recording | Download the completed recording as stereo WAV (beta) |
| [**getVoiceCallStatus()**](CallApi.md#getVoiceCallStatus) | **GET** /call/status | Inspect the current or last ended voice call (beta) |
| [**hangupVoiceCall()**](CallApi.md#hangupVoiceCall) | **POST** /call/hangup | End an answered call or cancel an outgoing call (beta) |
| [**listCallLogs()**](CallApi.md#listCallLogs) | **GET** /call/logs | Get list of call logs |
| [**openCallVideo()**](CallApi.md#openCallVideo) | **GET** /call/video | Upgrade to a bidirectional video WebSocket (experimental) |
| [**openVoiceCallAudio()**](CallApi.md#openVoiceCallAudio) | **GET** /call/audio | Upgrade to a bidirectional voice WebSocket (beta) |
| [**rejectCall()**](CallApi.md#rejectCall) | **POST** /call/reject | Reject an incoming call |
| [**startVoiceCall()**](CallApi.md#startVoiceCall) | **POST** /call/start | Start a 1:1 voice call (beta) |


## `answerVoiceCall()`

```php
answerVoiceCall($answer_voice_call_request, $x_device_id): \SdkWhatsappWebMultiDevice\Model\VoiceCallResponse
```

Answer a ringing 1:1 voice call (beta)

Requires WHATSAPP_VOIP_ENABLED=true. Use the call_id from the selected device's call.offer webhook or ringing status. Auto-reject takes precedence when enabled. Match video to the ringing call's video flag in /call/status. For a video offer, explicitly set video=true and browser_audio=true and attach both /call/audio and /call/video.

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\CallApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$answer_voice_call_request = new \SdkWhatsappWebMultiDevice\Model\AnswerVoiceCallRequest(); // \SdkWhatsappWebMultiDevice\Model\AnswerVoiceCallRequest
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.

try {
    $result = $apiInstance->answerVoiceCall($answer_voice_call_request, $x_device_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CallApi->answerVoiceCall: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **answer_voice_call_request** | [**\SdkWhatsappWebMultiDevice\Model\AnswerVoiceCallRequest**](../Model/AnswerVoiceCallRequest.md)|  | |
| **x_device_id** | **string**| Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the &#x60;device_id&#x60; query parameter. Use &#x60;%20&#x60; for a space and &#x60;%2B&#x60; for a plus in both the header and query. A raw &#x60;+&#x60; in the header means a space on existing REST routes and a literal plus on &#x60;/send/blasts&#x60; and its subroutes. Query strings always interpret a raw &#x60;+&#x60; as a space. | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\VoiceCallResponse**](../Model/VoiceCallResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `controlCallMedia()`

```php
controlCallMedia($x_call_token, $call_id, $action, $x_device_id, $audio, $consent): \SdkWhatsappWebMultiDevice\Model\VoiceCallResponse
```

Play audio or control recording on an opted-in call (beta)

Use the media_token from start or answer with media_control=true. Playback and recording only handle audio, including on video calls. Send play as multipart with one audio upload. Other actions accept JSON or multipart. Recording requires consent=true and starts after acceptance. A completed recording can be discarded even after hangup.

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\CallApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$x_call_token = 'x_call_token_example'; // string | Private media_token issued to this call's controller
$call_id = 'call_id_example'; // string
$action = 'action_example'; // string
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.
$audio = '/path/to/file.txt'; // \SplFileObject | Required for play. WAV or MP3, up to 8 MiB and 120 seconds.
$consent = True; // bool | Must be true for start_recording after everyone agrees.

try {
    $result = $apiInstance->controlCallMedia($x_call_token, $call_id, $action, $x_device_id, $audio, $consent);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CallApi->controlCallMedia: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **x_call_token** | **string**| Private media_token issued to this call&#39;s controller | |
| **call_id** | **string**|  | |
| **action** | **string**|  | |
| **x_device_id** | **string**| Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the &#x60;device_id&#x60; query parameter. Use &#x60;%20&#x60; for a space and &#x60;%2B&#x60; for a plus in both the header and query. A raw &#x60;+&#x60; in the header means a space on existing REST routes and a literal plus on &#x60;/send/blasts&#x60; and its subroutes. Query strings always interpret a raw &#x60;+&#x60; as a space. | [optional] |
| **audio** | **\SplFileObject****\SplFileObject**| Required for play. WAV or MP3, up to 8 MiB and 120 seconds. | [optional] |
| **consent** | **bool**| Must be true for start_recording after everyone agrees. | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\VoiceCallResponse**](../Model/VoiceCallResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

### HTTP request headers

- **Content-Type**: `multipart/form-data`, `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `downloadCallRecording()`

```php
downloadCallRecording($x_call_token, $call_id, $x_device_id): \SplFileObject
```

Download the completed recording as stereo WAV (beta)

The left channel is local audio and the right channel is the peer. One completed recording is held in memory per client for up to 10 minutes.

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\CallApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$x_call_token = 'x_call_token_example'; // string | Private media_token issued to this call's controller
$call_id = 'call_id_example'; // string
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.

try {
    $result = $apiInstance->downloadCallRecording($x_call_token, $call_id, $x_device_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CallApi->downloadCallRecording: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **x_call_token** | **string**| Private media_token issued to this call&#39;s controller | |
| **call_id** | **string**|  | |
| **x_device_id** | **string**| Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the &#x60;device_id&#x60; query parameter. Use &#x60;%20&#x60; for a space and &#x60;%2B&#x60; for a plus in both the header and query. A raw &#x60;+&#x60; in the header means a space on existing REST routes and a literal plus on &#x60;/send/blasts&#x60; and its subroutes. Query strings always interpret a raw &#x60;+&#x60; as a space. | [optional] |

### Return type

**\SplFileObject**

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `audio/wav`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getVoiceCallStatus()`

```php
getVoiceCallStatus($x_device_id): \SdkWhatsappWebMultiDevice\Model\VoiceCallResponse
```

Inspect the current or last ended voice call (beta)

Requires WHATSAPP_VOIP_ENABLED=true. Returns idle when no call is known. Check video before answering. Call state and media counters are cleared on device disconnect. Status never includes attach tokens.  Add the optional query `?details=true` to receive `results.details` with the end reason and media counters.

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\CallApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.

try {
    $result = $apiInstance->getVoiceCallStatus($x_device_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CallApi->getVoiceCallStatus: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **x_device_id** | **string**| Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the &#x60;device_id&#x60; query parameter. Use &#x60;%20&#x60; for a space and &#x60;%2B&#x60; for a plus in both the header and query. A raw &#x60;+&#x60; in the header means a space on existing REST routes and a literal plus on &#x60;/send/blasts&#x60; and its subroutes. Query strings always interpret a raw &#x60;+&#x60; as a space. | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\VoiceCallResponse**](../Model/VoiceCallResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `hangupVoiceCall()`

```php
hangupVoiceCall($hangup_voice_call_request, $x_device_id): \SdkWhatsappWebMultiDevice\Model\VoiceCallResponse
```

End an answered call or cancel an outgoing call (beta)

Requires WHATSAPP_VOIP_ENABLED=true. Use /call/reject for an unanswered incoming call.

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\CallApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$hangup_voice_call_request = new \SdkWhatsappWebMultiDevice\Model\HangupVoiceCallRequest(); // \SdkWhatsappWebMultiDevice\Model\HangupVoiceCallRequest
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.

try {
    $result = $apiInstance->hangupVoiceCall($hangup_voice_call_request, $x_device_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CallApi->hangupVoiceCall: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **hangup_voice_call_request** | [**\SdkWhatsappWebMultiDevice\Model\HangupVoiceCallRequest**](../Model/HangupVoiceCallRequest.md)|  | |
| **x_device_id** | **string**| Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the &#x60;device_id&#x60; query parameter. Use &#x60;%20&#x60; for a space and &#x60;%2B&#x60; for a plus in both the header and query. A raw &#x60;+&#x60; in the header means a space on existing REST routes and a literal plus on &#x60;/send/blasts&#x60; and its subroutes. Query strings always interpret a raw &#x60;+&#x60; as a space. | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\VoiceCallResponse**](../Model/VoiceCallResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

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

// Configure Bearer (Device API key) authorization: deviceBearer
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new SdkWhatsappWebMultiDevice\Api\CallApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.
$limit = 25; // int | Maximum number of matching items to return.
$offset = 0; // int | Number of matching items to skip.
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
| **x_device_id** | **string**| Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the &#x60;device_id&#x60; query parameter. Use &#x60;%20&#x60; for a space and &#x60;%2B&#x60; for a plus in both the header and query. A raw &#x60;+&#x60; in the header means a space on existing REST routes and a literal plus on &#x60;/send/blasts&#x60; and its subroutes. Query strings always interpret a raw &#x60;+&#x60; as a space. | [optional] |
| **limit** | **int**| Maximum number of matching items to return. | [optional] [default to 25] |
| **offset** | **int**| Number of matching items to skip. | [optional] [default to 0] |
| **chat_jid** | **string**| Only return calls belonging to this chat JID | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\CallLogListResponse**](../Model/CallLogListResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `openCallVideo()`

```php
openCallVideo($device_id, $call_id)
```

Upgrade to a bidirectional video WebSocket (experimental)

Use a WebSocket client. Generated HTTP methods only describe the upgrade request and cannot stream video. Requires a start or answer response with video=true and browser_audio=true. Attach within 15 seconds using the same device, call, authentication and trusted origin as /call/audio. Keep the audio socket open. Send the one-use video_token as the first text message within 5 seconds of upgrade. Wait for ready. When GOWA sends the text message keyframe, send a new IDR. After acceptance, send keyframe as text to request a new IDR from the peer. These requests are rate-limited. In both directions each binary message contains one orientation byte (0 to 3 clockwise quarter turns) followed by one H.264 Annex B access unit of at most 184320 bytes. Send at 15 fps after acceptance. Keep the socket open while the camera is paused and respond to WebSocket pings. Closing either socket ends the call.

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\CallApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$call_id = 'call_id_example'; // string
$device_id = 'device_id_example'; // string | Exact device slot that started or answered this call. With a Device API key, omit this parameter or supply the key's slot ID or a JID resolving to it.

try {
    $apiInstance->openCallVideo($device_id, $call_id);
} catch (Exception $e) {
    echo 'Exception when calling CallApi->openCallVideo: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **call_id** | **string**|  | |
| **device_id** | **string**| Exact device slot that started or answered this call. With a Device API key, omit this parameter or supply the key&#39;s slot ID or a JID resolving to it. | [optional] |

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

## `openVoiceCallAudio()`

```php
openVoiceCallAudio($device_id, $call_id)
```

Upgrade to a bidirectional voice WebSocket (beta)

Requires a start or answer response with browser_audio enabled. Use the dashboard WebSocket authentication and trusted origin rules. Send the one-use audio_token as the first text frame within 5 seconds. After the server replies ready, exchange binary mono PCM at 16 kHz, signed 16-bit little-endian. Send 960 samples (1920 bytes) per message. Closing the audio socket ends the call. See docs/voice-calls.md.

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\CallApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$call_id = 'call_id_example'; // string
$device_id = 'device_id_example'; // string | Exact device slot that started or answered this call. With a Device API key, omit this parameter or supply the key's slot ID or a JID resolving to it.

try {
    $apiInstance->openVoiceCallAudio($device_id, $call_id);
} catch (Exception $e) {
    echo 'Exception when calling CallApi->openVoiceCallAudio: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **call_id** | **string**|  | |
| **device_id** | **string**| Exact device slot that started or answered this call. With a Device API key, omit this parameter or supply the key&#39;s slot ID or a JID resolving to it. | [optional] |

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

## `rejectCall()`

```php
rejectCall($reject_call_request, $x_device_id): \SdkWhatsappWebMultiDevice\Model\GenericResponse
```

Reject an incoming call

Programmatically reject a specific incoming call. This endpoint allows selective call rejection based on your application logic (e.g., time-of-day rules, caller whitelists, agent availability).  The call must still be ringing — rejection will fail if the call has already ended or been answered. Skip a `call.offer` with `payload.is_call_ended`, because that call is already over.  This is complementary to the auto-reject feature (`WHATSAPP_AUTO_REJECT_CALL=true`) which rejects all ringing calls globally. Use this API for fine-grained control.  **Required fields from webhook:** - `caller_jid`: Use `payload.from` from the `call.offer` webhook event - `call_id`: Use `payload.call_id` from the `call.offer` webhook event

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\CallApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$reject_call_request = new \SdkWhatsappWebMultiDevice\Model\RejectCallRequest(); // \SdkWhatsappWebMultiDevice\Model\RejectCallRequest
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.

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
| **x_device_id** | **string**| Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the &#x60;device_id&#x60; query parameter. Use &#x60;%20&#x60; for a space and &#x60;%2B&#x60; for a plus in both the header and query. A raw &#x60;+&#x60; in the header means a space on existing REST routes and a literal plus on &#x60;/send/blasts&#x60; and its subroutes. Query strings always interpret a raw &#x60;+&#x60; as a space. | [optional] |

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

## `startVoiceCall()`

```php
startVoiceCall($start_voice_call_request, $x_device_id): \SdkWhatsappWebMultiDevice\Model\VoiceCallResponse
```

Start a 1:1 voice call (beta)

Requires WHATSAPP_VOIP_ENABLED=true and a direct connection. Only one call can run per device. A successful response does not guarantee acceptance or two-way audio. Check /call/status before retrying. When /app/info reports video_calls=true, set video=true and browser_audio=true to start with video. Attach both /call/audio and /call/video. A voice call cannot switch to video later.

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\CallApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$start_voice_call_request = new \SdkWhatsappWebMultiDevice\Model\StartVoiceCallRequest(); // \SdkWhatsappWebMultiDevice\Model\StartVoiceCallRequest
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.

try {
    $result = $apiInstance->startVoiceCall($start_voice_call_request, $x_device_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CallApi->startVoiceCall: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **start_voice_call_request** | [**\SdkWhatsappWebMultiDevice\Model\StartVoiceCallRequest**](../Model/StartVoiceCallRequest.md)|  | |
| **x_device_id** | **string**| Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the &#x60;device_id&#x60; query parameter. Use &#x60;%20&#x60; for a space and &#x60;%2B&#x60; for a plus in both the header and query. A raw &#x60;+&#x60; in the header means a space on existing REST routes and a literal plus on &#x60;/send/blasts&#x60; and its subroutes. Query strings always interpret a raw &#x60;+&#x60; as a space. | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\VoiceCallResponse**](../Model/VoiceCallResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
