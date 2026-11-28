# SdkWhatsappWebMultiDevice\NewsletterApi

newsletter setting

All URIs are relative to http://localhost:3000, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**downloadNewsletterMessageMedia()**](NewsletterApi.md#downloadNewsletterMessageMedia) | **GET** /newsletter/messages/{server_id}/download | Download media from a newsletter message |
| [**followNewsletter()**](NewsletterApi.md#followNewsletter) | **POST** /newsletter/follow | Follow newsletter |
| [**getNewsletterInfo()**](NewsletterApi.md#getNewsletterInfo) | **GET** /newsletter/info | Get newsletter (channel) metadata |
| [**getNewsletterMessageUpdates()**](NewsletterApi.md#getNewsletterMessageUpdates) | **GET** /newsletter/message-updates | Get newsletter message counters |
| [**getNewsletterMessages()**](NewsletterApi.md#getNewsletterMessages) | **GET** /newsletter/messages | Get latest newsletter (channel) messages |
| [**listNewsletterLiveUpdates()**](NewsletterApi.md#listNewsletterLiveUpdates) | **GET** /newsletter/live-updates | List live updates subscriptions of the device |
| [**searchNewsletterDirectory()**](NewsletterApi.md#searchNewsletterDirectory) | **GET** /newsletter/directory | Browse or search the public channel directory |
| [**subscribeNewsletterLiveUpdates()**](NewsletterApi.md#subscribeNewsletterLiveUpdates) | **POST** /newsletter/live-updates | Subscribe to newsletter live updates |
| [**unfollowNewsletter()**](NewsletterApi.md#unfollowNewsletter) | **POST** /newsletter/unfollow | Unfollow newsletter |
| [**unsubscribeNewsletterLiveUpdates()**](NewsletterApi.md#unsubscribeNewsletterLiveUpdates) | **DELETE** /newsletter/live-updates | Stop renewing newsletter live updates |


## `downloadNewsletterMessageMedia()`

```php
downloadNewsletterMessageMedia($server_id, $newsletter_id, $x_device_id): \SdkWhatsappWebMultiDevice\Model\NewsletterMediaDownloadResponse
```

Download media from a newsletter message

Fetches one newsletter message directly from WhatsApp by server ID, downloads its media to the server's statics directory, and returns the saved file metadata and public URL. Supported media types are images, videos, video notes, audio, documents, and stickers.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure HTTP basic authorization: basicAuth
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()
              ->setUsername('YOUR_USERNAME')
              ->setPassword('YOUR_PASSWORD');


$apiInstance = new SdkWhatsappWebMultiDevice\Api\NewsletterApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$server_id = 8872; // int | Newsletter message server ID returned by GET /newsletter/messages
$newsletter_id = 120363024512399999@newsletter; // string | Newsletter JID containing the message
$x_device_id = my-device-id; // string | Device identifier for multi-device support. Required when multiple devices are registered. If only one device is registered, it will be used as the default. Can also be provided as `device_id` query parameter.

try {
    $result = $apiInstance->downloadNewsletterMessageMedia($server_id, $newsletter_id, $x_device_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling NewsletterApi->downloadNewsletterMessageMedia: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **server_id** | **int**| Newsletter message server ID returned by GET /newsletter/messages | |
| **newsletter_id** | **string**| Newsletter JID containing the message | |
| **x_device_id** | **string**| Device identifier for multi-device support. Required when multiple devices are registered. If only one device is registered, it will be used as the default. Can also be provided as &#x60;device_id&#x60; query parameter. | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\NewsletterMediaDownloadResponse**](../Model/NewsletterMediaDownloadResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `followNewsletter()`

```php
followNewsletter($x_device_id, $follow_newsletter_request): \SdkWhatsappWebMultiDevice\Model\GenericResponse
```

Follow newsletter

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure HTTP basic authorization: basicAuth
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()
              ->setUsername('YOUR_USERNAME')
              ->setPassword('YOUR_PASSWORD');


$apiInstance = new SdkWhatsappWebMultiDevice\Api\NewsletterApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$x_device_id = my-device-id; // string | Device identifier for multi-device support. Required when multiple devices are registered. If only one device is registered, it will be used as the default. Can also be provided as `device_id` query parameter.
$follow_newsletter_request = new \SdkWhatsappWebMultiDevice\Model\FollowNewsletterRequest(); // \SdkWhatsappWebMultiDevice\Model\FollowNewsletterRequest

try {
    $result = $apiInstance->followNewsletter($x_device_id, $follow_newsletter_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling NewsletterApi->followNewsletter: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **x_device_id** | **string**| Device identifier for multi-device support. Required when multiple devices are registered. If only one device is registered, it will be used as the default. Can also be provided as &#x60;device_id&#x60; query parameter. | [optional] |
| **follow_newsletter_request** | [**\SdkWhatsappWebMultiDevice\Model\FollowNewsletterRequest**](../Model/FollowNewsletterRequest.md)|  | [optional] |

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

## `getNewsletterInfo()`

```php
getNewsletterInfo($x_device_id, $newsletter_id, $invite): \SdkWhatsappWebMultiDevice\Model\NewsletterInfoResponse
```

Get newsletter (channel) metadata

Returns the channel metadata (name, description, subscribers count, verification, picture, invite code, state). Provide exactly one of `newsletter_id` or `invite`. Neither requires following the channel; `viewer_metadata` is null when WhatsApp does not return viewer-specific metadata.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure HTTP basic authorization: basicAuth
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()
              ->setUsername('YOUR_USERNAME')
              ->setPassword('YOUR_PASSWORD');


$apiInstance = new SdkWhatsappWebMultiDevice\Api\NewsletterApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$x_device_id = my-device-id; // string | Device identifier for multi-device support. Required when multiple devices are registered. If only one device is registered, it will be used as the default. Can also be provided as `device_id` query parameter.
$newsletter_id = 120363024512399999@newsletter; // string
$invite = https://whatsapp.com/channel/0029Va4K0PZ5a245NkngBA2M; // string | Channel invite link (https://whatsapp.com/channel/...) or just the code

try {
    $result = $apiInstance->getNewsletterInfo($x_device_id, $newsletter_id, $invite);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling NewsletterApi->getNewsletterInfo: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **x_device_id** | **string**| Device identifier for multi-device support. Required when multiple devices are registered. If only one device is registered, it will be used as the default. Can also be provided as &#x60;device_id&#x60; query parameter. | [optional] |
| **newsletter_id** | **string**|  | [optional] |
| **invite** | **string**| Channel invite link (https://whatsapp.com/channel/...) or just the code | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\NewsletterInfoResponse**](../Model/NewsletterInfoResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getNewsletterMessageUpdates()`

```php
getNewsletterMessageUpdates($newsletter_id, $after, $x_device_id, $count, $since): \SdkWhatsappWebMultiDevice\Model\NewsletterMessagesResponse
```

Get newsletter message counters

Returns only the counters (forwards and reactions per emoji) of the messages after `after`, without message content. Cheaper than re-fetching messages to refresh engagement. Does not require following.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure HTTP basic authorization: basicAuth
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()
              ->setUsername('YOUR_USERNAME')
              ->setPassword('YOUR_PASSWORD');


$apiInstance = new SdkWhatsappWebMultiDevice\Api\NewsletterApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$newsletter_id = 120363024512399999@newsletter; // string
$after = 56; // int | Return updates for messages with a server ID greater than this one
$x_device_id = my-device-id; // string | Device identifier for multi-device support. Required when multiple devices are registered. If only one device is registered, it will be used as the default. Can also be provided as `device_id` query parameter.
$count = 50; // int
$since = 56; // int | Unix timestamp (seconds); only messages updated after it

try {
    $result = $apiInstance->getNewsletterMessageUpdates($newsletter_id, $after, $x_device_id, $count, $since);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling NewsletterApi->getNewsletterMessageUpdates: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **newsletter_id** | **string**|  | |
| **after** | **int**| Return updates for messages with a server ID greater than this one | |
| **x_device_id** | **string**| Device identifier for multi-device support. Required when multiple devices are registered. If only one device is registered, it will be used as the default. Can also be provided as &#x60;device_id&#x60; query parameter. | [optional] |
| **count** | **int**|  | [optional] [default to 50] |
| **since** | **int**| Unix timestamp (seconds); only messages updated after it | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\NewsletterMessagesResponse**](../Model/NewsletterMessagesResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getNewsletterMessages()`

```php
getNewsletterMessages($newsletter_id, $x_device_id, $count, $before): \SdkWhatsappWebMultiDevice\Model\NewsletterMessagesResponse
```

Get latest newsletter (channel) messages

Fetches the latest messages posted in a newsletter (channel) directly from WhatsApp servers. Following the channel is not required. The server keeps roughly the last 30 days of posts; `views_count` is only reported to channel admins and is 0 otherwise.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure HTTP basic authorization: basicAuth
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()
              ->setUsername('YOUR_USERNAME')
              ->setPassword('YOUR_PASSWORD');


$apiInstance = new SdkWhatsappWebMultiDevice\Api\NewsletterApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$newsletter_id = 120363024512399999@newsletter; // string
$x_device_id = my-device-id; // string | Device identifier for multi-device support. Required when multiple devices are registered. If only one device is registered, it will be used as the default. Can also be provided as `device_id` query parameter.
$count = 50; // int | Number of messages to return (default 50, max 100)
$before = 56; // int | Fetch messages older than this message server ID, used for pagination

try {
    $result = $apiInstance->getNewsletterMessages($newsletter_id, $x_device_id, $count, $before);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling NewsletterApi->getNewsletterMessages: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **newsletter_id** | **string**|  | |
| **x_device_id** | **string**| Device identifier for multi-device support. Required when multiple devices are registered. If only one device is registered, it will be used as the default. Can also be provided as &#x60;device_id&#x60; query parameter. | [optional] |
| **count** | **int**| Number of messages to return (default 50, max 100) | [optional] [default to 50] |
| **before** | **int**| Fetch messages older than this message server ID, used for pagination | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\NewsletterMessagesResponse**](../Model/NewsletterMessagesResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listNewsletterLiveUpdates()`

```php
listNewsletterLiveUpdates($x_device_id): \SdkWhatsappWebMultiDevice\Model\NewsletterLiveUpdatesListResponse
```

List live updates subscriptions of the device

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure HTTP basic authorization: basicAuth
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()
              ->setUsername('YOUR_USERNAME')
              ->setPassword('YOUR_PASSWORD');


$apiInstance = new SdkWhatsappWebMultiDevice\Api\NewsletterApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$x_device_id = my-device-id; // string | Device identifier for multi-device support. Required when multiple devices are registered. If only one device is registered, it will be used as the default. Can also be provided as `device_id` query parameter.

try {
    $result = $apiInstance->listNewsletterLiveUpdates($x_device_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling NewsletterApi->listNewsletterLiveUpdates: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **x_device_id** | **string**| Device identifier for multi-device support. Required when multiple devices are registered. If only one device is registered, it will be used as the default. Can also be provided as &#x60;device_id&#x60; query parameter. | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\NewsletterLiveUpdatesListResponse**](../Model/NewsletterLiveUpdatesListResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `searchNewsletterDirectory()`

```php
searchNewsletterDirectory($x_device_id, $view, $search_text, $country_codes, $categories, $limit, $cursor): \SdkWhatsappWebMultiDevice\Model\NewsletterDirectoryResponse
```

Browse or search the public channel directory

Mirrors the \"Find channels\" screen of the official clients. Without `search_text` it browses a `view` and requires at least one country code; with `search_text` it searches channels by name (country codes are not supported by the search). Paginate with `cursor` while `has_more` is true. Uses undocumented WhatsApp queries captured from WhatsApp Web, which may change without notice.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure HTTP basic authorization: basicAuth
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()
              ->setUsername('YOUR_USERNAME')
              ->setPassword('YOUR_PASSWORD');


$apiInstance = new SdkWhatsappWebMultiDevice\Api\NewsletterApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$x_device_id = my-device-id; // string | Device identifier for multi-device support. Required when multiple devices are registered. If only one device is registered, it will be used as the default. Can also be provided as `device_id` query parameter.
$view = 'RECOMMENDED'; // string
$search_text = news; // string
$country_codes = ["ID"]; // string[] | ISO 3166-1 alpha-2 codes, repeated or comma separated. Required when browsing a view.
$categories = array('categories_example'); // string[]
$limit = 20; // int
$cursor = 'cursor_example'; // string | next_cursor from the previous page

try {
    $result = $apiInstance->searchNewsletterDirectory($x_device_id, $view, $search_text, $country_codes, $categories, $limit, $cursor);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling NewsletterApi->searchNewsletterDirectory: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **x_device_id** | **string**| Device identifier for multi-device support. Required when multiple devices are registered. If only one device is registered, it will be used as the default. Can also be provided as &#x60;device_id&#x60; query parameter. | [optional] |
| **view** | **string**|  | [optional] [default to &#39;RECOMMENDED&#39;] |
| **search_text** | **string**|  | [optional] |
| **country_codes** | [**string[]**](../Model/string.md)| ISO 3166-1 alpha-2 codes, repeated or comma separated. Required when browsing a view. | [optional] |
| **categories** | [**string[]**](../Model/string.md)|  | [optional] |
| **limit** | **int**|  | [optional] [default to 20] |
| **cursor** | **string**| next_cursor from the previous page | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\NewsletterDirectoryResponse**](../Model/NewsletterDirectoryResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `subscribeNewsletterLiveUpdates()`

```php
subscribeNewsletterLiveUpdates($x_device_id, $follow_newsletter_request): \SdkWhatsappWebMultiDevice\Model\NewsletterLiveUpdatesResponse
```

Subscribe to newsletter live updates

Subscribes the device to live counter updates of a channel, delivered as `newsletter.message` webhooks. WhatsApp grants the subscription for a short duration (90 seconds observed); GOWA renews it before it expires and after reconnects until it is unsubscribed. Subscriptions are kept in memory and do not survive a restart.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure HTTP basic authorization: basicAuth
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()
              ->setUsername('YOUR_USERNAME')
              ->setPassword('YOUR_PASSWORD');


$apiInstance = new SdkWhatsappWebMultiDevice\Api\NewsletterApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$x_device_id = my-device-id; // string | Device identifier for multi-device support. Required when multiple devices are registered. If only one device is registered, it will be used as the default. Can also be provided as `device_id` query parameter.
$follow_newsletter_request = new \SdkWhatsappWebMultiDevice\Model\FollowNewsletterRequest(); // \SdkWhatsappWebMultiDevice\Model\FollowNewsletterRequest

try {
    $result = $apiInstance->subscribeNewsletterLiveUpdates($x_device_id, $follow_newsletter_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling NewsletterApi->subscribeNewsletterLiveUpdates: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **x_device_id** | **string**| Device identifier for multi-device support. Required when multiple devices are registered. If only one device is registered, it will be used as the default. Can also be provided as &#x60;device_id&#x60; query parameter. | [optional] |
| **follow_newsletter_request** | [**\SdkWhatsappWebMultiDevice\Model\FollowNewsletterRequest**](../Model/FollowNewsletterRequest.md)|  | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\NewsletterLiveUpdatesResponse**](../Model/NewsletterLiveUpdatesResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `unfollowNewsletter()`

```php
unfollowNewsletter($x_device_id, $unfollow_newsletter_request): \SdkWhatsappWebMultiDevice\Model\GenericResponse
```

Unfollow newsletter

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure HTTP basic authorization: basicAuth
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()
              ->setUsername('YOUR_USERNAME')
              ->setPassword('YOUR_PASSWORD');


$apiInstance = new SdkWhatsappWebMultiDevice\Api\NewsletterApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$x_device_id = my-device-id; // string | Device identifier for multi-device support. Required when multiple devices are registered. If only one device is registered, it will be used as the default. Can also be provided as `device_id` query parameter.
$unfollow_newsletter_request = new \SdkWhatsappWebMultiDevice\Model\UnfollowNewsletterRequest(); // \SdkWhatsappWebMultiDevice\Model\UnfollowNewsletterRequest

try {
    $result = $apiInstance->unfollowNewsletter($x_device_id, $unfollow_newsletter_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling NewsletterApi->unfollowNewsletter: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **x_device_id** | **string**| Device identifier for multi-device support. Required when multiple devices are registered. If only one device is registered, it will be used as the default. Can also be provided as &#x60;device_id&#x60; query parameter. | [optional] |
| **unfollow_newsletter_request** | [**\SdkWhatsappWebMultiDevice\Model\UnfollowNewsletterRequest**](../Model/UnfollowNewsletterRequest.md)|  | [optional] |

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

## `unsubscribeNewsletterLiveUpdates()`

```php
unsubscribeNewsletterLiveUpdates($newsletter_id, $x_device_id): \SdkWhatsappWebMultiDevice\Model\GenericResponse
```

Stop renewing newsletter live updates

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure HTTP basic authorization: basicAuth
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()
              ->setUsername('YOUR_USERNAME')
              ->setPassword('YOUR_PASSWORD');


$apiInstance = new SdkWhatsappWebMultiDevice\Api\NewsletterApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$newsletter_id = 120363024512399999@newsletter; // string
$x_device_id = my-device-id; // string | Device identifier for multi-device support. Required when multiple devices are registered. If only one device is registered, it will be used as the default. Can also be provided as `device_id` query parameter.

try {
    $result = $apiInstance->unsubscribeNewsletterLiveUpdates($newsletter_id, $x_device_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling NewsletterApi->unsubscribeNewsletterLiveUpdates: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **newsletter_id** | **string**|  | |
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
