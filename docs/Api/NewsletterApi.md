# SdkWhatsappWebMultiDevice\NewsletterApi

newsletter setting

All URIs are relative to http://localhost:3000, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**createNewsletter()**](NewsletterApi.md#createNewsletter) | **POST** /newsletter/create | Create newsletter |
| [**downloadNewsletterMessageMedia()**](NewsletterApi.md#downloadNewsletterMessageMedia) | **GET** /newsletter/messages/{server_id}/download | Download media from a newsletter message |
| [**followNewsletter()**](NewsletterApi.md#followNewsletter) | **POST** /newsletter/follow | Follow newsletter |
| [**getNewsletterInfo()**](NewsletterApi.md#getNewsletterInfo) | **GET** /newsletter/info | Get newsletter (channel) metadata |
| [**getNewsletterMessageUpdates()**](NewsletterApi.md#getNewsletterMessageUpdates) | **GET** /newsletter/message-updates | Get newsletter message counters |
| [**getNewsletterMessages()**](NewsletterApi.md#getNewsletterMessages) | **GET** /newsletter/messages | Get latest newsletter (channel) messages |
| [**listNewsletterLiveUpdates()**](NewsletterApi.md#listNewsletterLiveUpdates) | **GET** /newsletter/live-updates | List newsletter live-update subscriptions |
| [**muteNewsletter()**](NewsletterApi.md#muteNewsletter) | **POST** /newsletter/mute | Mute newsletter |
| [**searchNewsletterDirectory()**](NewsletterApi.md#searchNewsletterDirectory) | **GET** /newsletter/directory | Browse or search the public channel directory |
| [**subscribeNewsletterLiveUpdates()**](NewsletterApi.md#subscribeNewsletterLiveUpdates) | **POST** /newsletter/live-updates | Subscribe to newsletter live updates |
| [**unfollowNewsletter()**](NewsletterApi.md#unfollowNewsletter) | **POST** /newsletter/unfollow | Unfollow newsletter |
| [**unmuteNewsletter()**](NewsletterApi.md#unmuteNewsletter) | **POST** /newsletter/unmute | Unmute newsletter |
| [**unsubscribeNewsletterLiveUpdates()**](NewsletterApi.md#unsubscribeNewsletterLiveUpdates) | **DELETE** /newsletter/live-updates | Stop renewing newsletter live updates |


## `createNewsletter()`

```php
createNewsletter($create_newsletter_request, $x_device_id): \SdkWhatsappWebMultiDevice\Model\NewsletterInfoResponse
```

Create newsletter

Create a channel owned by the selected account. The name cannot be blank. If WhatsApp requires acceptance of the channel terms, accept them in the WhatsApp app first.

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\NewsletterApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$create_newsletter_request = new \SdkWhatsappWebMultiDevice\Model\CreateNewsletterRequest(); // \SdkWhatsappWebMultiDevice\Model\CreateNewsletterRequest
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.

try {
    $result = $apiInstance->createNewsletter($create_newsletter_request, $x_device_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling NewsletterApi->createNewsletter: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_newsletter_request** | [**\SdkWhatsappWebMultiDevice\Model\CreateNewsletterRequest**](../Model/CreateNewsletterRequest.md)|  | |
| **x_device_id** | **string**| Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the &#x60;device_id&#x60; query parameter. Use &#x60;%20&#x60; for a space and &#x60;%2B&#x60; for a plus in both the header and query. A raw &#x60;+&#x60; in the header means a space on existing REST routes and a literal plus on &#x60;/send/blasts&#x60; and its subroutes. Query strings always interpret a raw &#x60;+&#x60; as a space. | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\NewsletterInfoResponse**](../Model/NewsletterInfoResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `downloadNewsletterMessageMedia()`

```php
downloadNewsletterMessageMedia($server_id, $newsletter_id, $x_device_id): \SdkWhatsappWebMultiDevice\Model\NewsletterMediaDownloadResponse
```

Download media from a newsletter message

Fetches one newsletter message directly from WhatsApp by server ID, saves its media to the configured local or S3 storage, and returns the saved file metadata and download URL. Supported media types are images, videos, video notes, audio, documents, and stickers.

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\NewsletterApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$server_id = 8872; // int | Newsletter message server ID returned by GET /newsletter/messages
$newsletter_id = 120363024512399999@newsletter; // string | Newsletter JID containing the message
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.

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
| **x_device_id** | **string**| Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the &#x60;device_id&#x60; query parameter. Use &#x60;%20&#x60; for a space and &#x60;%2B&#x60; for a plus in both the header and query. A raw &#x60;+&#x60; in the header means a space on existing REST routes and a literal plus on &#x60;/send/blasts&#x60; and its subroutes. Query strings always interpret a raw &#x60;+&#x60; as a space. | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\NewsletterMediaDownloadResponse**](../Model/NewsletterMediaDownloadResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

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

// Configure Bearer (Device API key) authorization: deviceBearer
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new SdkWhatsappWebMultiDevice\Api\NewsletterApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.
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
| **x_device_id** | **string**| Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the &#x60;device_id&#x60; query parameter. Use &#x60;%20&#x60; for a space and &#x60;%2B&#x60; for a plus in both the header and query. A raw &#x60;+&#x60; in the header means a space on existing REST routes and a literal plus on &#x60;/send/blasts&#x60; and its subroutes. Query strings always interpret a raw &#x60;+&#x60; as a space. | [optional] |
| **follow_newsletter_request** | [**\SdkWhatsappWebMultiDevice\Model\FollowNewsletterRequest**](../Model/FollowNewsletterRequest.md)|  | [optional] |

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

// Configure Bearer (Device API key) authorization: deviceBearer
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new SdkWhatsappWebMultiDevice\Api\NewsletterApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.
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
| **x_device_id** | **string**| Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the &#x60;device_id&#x60; query parameter. Use &#x60;%20&#x60; for a space and &#x60;%2B&#x60; for a plus in both the header and query. A raw &#x60;+&#x60; in the header means a space on existing REST routes and a literal plus on &#x60;/send/blasts&#x60; and its subroutes. Query strings always interpret a raw &#x60;+&#x60; as a space. | [optional] |
| **newsletter_id** | **string**|  | [optional] |
| **invite** | **string**| Channel invite link (https://whatsapp.com/channel/...) or just the code | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\NewsletterInfoResponse**](../Model/NewsletterInfoResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getNewsletterMessageUpdates()`

```php
getNewsletterMessageUpdates($newsletter_id, $after, $x_device_id, $count, $since): \SdkWhatsappWebMultiDevice\Model\NewsletterMessageUpdatesResponse
```

Get newsletter message counters

Returns only the counters (forwards and reactions per emoji) of the messages after `after`, without message content. Cheaper than re-fetching messages to refresh engagement. Does not require following. Pass `next_after` to `after` and keep `since` unchanged across pages. Continue until an empty page.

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\NewsletterApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$newsletter_id = 120363024512399999@newsletter; // string
$after = 56; // int | Exclusive lower bound on message server ID. Start with a known positive server ID.
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.
$count = 25; // int
$since = 56; // int | Unix timestamp in seconds for the update filter. Keep this value fixed during traversal.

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
| **after** | **int**| Exclusive lower bound on message server ID. Start with a known positive server ID. | |
| **x_device_id** | **string**| Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the &#x60;device_id&#x60; query parameter. Use &#x60;%20&#x60; for a space and &#x60;%2B&#x60; for a plus in both the header and query. A raw &#x60;+&#x60; in the header means a space on existing REST routes and a literal plus on &#x60;/send/blasts&#x60; and its subroutes. Query strings always interpret a raw &#x60;+&#x60; as a space. | [optional] |
| **count** | **int**|  | [optional] [default to 25] |
| **since** | **int**| Unix timestamp in seconds for the update filter. Keep this value fixed during traversal. | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\NewsletterMessageUpdatesResponse**](../Model/NewsletterMessageUpdatesResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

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

Fetches the latest messages posted in a newsletter (channel) directly from WhatsApp servers. Following the channel is not required. The server keeps roughly the last 30 days of posts; `views_count` is only reported to channel admins and is 0 otherwise. For older messages, use `next_before` as the next request's `before`. Continue after a short page. An empty page ends the traversal.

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\NewsletterApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$newsletter_id = 120363024512399999@newsletter; // string
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.
$count = 25; // int | Maximum number of messages in one page.
$before = 56; // int | Exclusive upper bound on message server ID. Omit on the first page.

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
| **x_device_id** | **string**| Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the &#x60;device_id&#x60; query parameter. Use &#x60;%20&#x60; for a space and &#x60;%2B&#x60; for a plus in both the header and query. A raw &#x60;+&#x60; in the header means a space on existing REST routes and a literal plus on &#x60;/send/blasts&#x60; and its subroutes. Query strings always interpret a raw &#x60;+&#x60; as a space. | [optional] |
| **count** | **int**| Maximum number of messages in one page. | [optional] [default to 25] |
| **before** | **int**| Exclusive upper bound on message server ID. Omit on the first page. | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\NewsletterMessagesResponse**](../Model/NewsletterMessagesResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listNewsletterLiveUpdates()`

```php
listNewsletterLiveUpdates($x_device_id, $limit, $offset): \SdkWhatsappWebMultiDevice\Model\NewsletterLiveUpdatesListResponse
```

List newsletter live-update subscriptions

Returns subscriptions registered for renewal on the selected device, ordered by channel JID. A subscription remains listed while renewal is retried, even if its previous grant has expired. The total counts these registrations.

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\NewsletterApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.
$limit = 0; // int | Maximum number of matching items to return. Omit it or send 0 to return every item from `offset` onwards.
$offset = 0; // int | Number of matching items to skip.

try {
    $result = $apiInstance->listNewsletterLiveUpdates($x_device_id, $limit, $offset);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling NewsletterApi->listNewsletterLiveUpdates: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **x_device_id** | **string**| Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the &#x60;device_id&#x60; query parameter. Use &#x60;%20&#x60; for a space and &#x60;%2B&#x60; for a plus in both the header and query. A raw &#x60;+&#x60; in the header means a space on existing REST routes and a literal plus on &#x60;/send/blasts&#x60; and its subroutes. Query strings always interpret a raw &#x60;+&#x60; as a space. | [optional] |
| **limit** | **int**| Maximum number of matching items to return. Omit it or send 0 to return every item from &#x60;offset&#x60; onwards. | [optional] [default to 0] |
| **offset** | **int**| Number of matching items to skip. | [optional] [default to 0] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\NewsletterLiveUpdatesListResponse**](../Model/NewsletterLiveUpdatesListResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `muteNewsletter()`

```php
muteNewsletter($follow_newsletter_request, $x_device_id): \SdkWhatsappWebMultiDevice\Model\GenericResponse
```

Mute newsletter

Mute notifications from a followed or owned channel.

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\NewsletterApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$follow_newsletter_request = new \SdkWhatsappWebMultiDevice\Model\FollowNewsletterRequest(); // \SdkWhatsappWebMultiDevice\Model\FollowNewsletterRequest
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.

try {
    $result = $apiInstance->muteNewsletter($follow_newsletter_request, $x_device_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling NewsletterApi->muteNewsletter: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **follow_newsletter_request** | [**\SdkWhatsappWebMultiDevice\Model\FollowNewsletterRequest**](../Model/FollowNewsletterRequest.md)|  | |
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

## `searchNewsletterDirectory()`

```php
searchNewsletterDirectory($x_device_id, $view, $search_text, $country_codes, $categories, $limit, $cursor): \SdkWhatsappWebMultiDevice\Model\NewsletterDirectoryResponse
```

Browse or search the public channel directory

Mirrors the \"Find channels\" screen of the official clients. Without `search_text` it browses a `view` and requires at least one country code; with `search_text` it searches channels by name (country codes are not supported by the search). While `has_more` is true, pass the opaque `next_cursor` back unchanged as `cursor`, preserving the device and all filters. Stop when `has_more` is false. Uses undocumented WhatsApp queries captured from WhatsApp Web, which may change without notice.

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\NewsletterApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.
$view = 'RECOMMENDED'; // string
$search_text = news; // string
$country_codes = ["ID"]; // string[] | ISO 3166-1 alpha-2 codes, repeated or comma separated. Required when browsing a view.
$categories = array('categories_example'); // string[]
$limit = 25; // int
$cursor = 'cursor_example'; // string | Opaque next_cursor from the previous page, URL-encoded as a query value.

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
| **x_device_id** | **string**| Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the &#x60;device_id&#x60; query parameter. Use &#x60;%20&#x60; for a space and &#x60;%2B&#x60; for a plus in both the header and query. A raw &#x60;+&#x60; in the header means a space on existing REST routes and a literal plus on &#x60;/send/blasts&#x60; and its subroutes. Query strings always interpret a raw &#x60;+&#x60; as a space. | [optional] |
| **view** | **string**|  | [optional] [default to &#39;RECOMMENDED&#39;] |
| **search_text** | **string**|  | [optional] |
| **country_codes** | [**string[]**](../Model/string.md)| ISO 3166-1 alpha-2 codes, repeated or comma separated. Required when browsing a view. | [optional] |
| **categories** | [**string[]**](../Model/string.md)|  | [optional] |
| **limit** | **int**|  | [optional] [default to 25] |
| **cursor** | **string**| Opaque next_cursor from the previous page, URL-encoded as a query value. | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\NewsletterDirectoryResponse**](../Model/NewsletterDirectoryResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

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

// Configure Bearer (Device API key) authorization: deviceBearer
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new SdkWhatsappWebMultiDevice\Api\NewsletterApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.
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
| **x_device_id** | **string**| Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the &#x60;device_id&#x60; query parameter. Use &#x60;%20&#x60; for a space and &#x60;%2B&#x60; for a plus in both the header and query. A raw &#x60;+&#x60; in the header means a space on existing REST routes and a literal plus on &#x60;/send/blasts&#x60; and its subroutes. Query strings always interpret a raw &#x60;+&#x60; as a space. | [optional] |
| **follow_newsletter_request** | [**\SdkWhatsappWebMultiDevice\Model\FollowNewsletterRequest**](../Model/FollowNewsletterRequest.md)|  | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\NewsletterLiveUpdatesResponse**](../Model/NewsletterLiveUpdatesResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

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

// Configure Bearer (Device API key) authorization: deviceBearer
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new SdkWhatsappWebMultiDevice\Api\NewsletterApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.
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
| **x_device_id** | **string**| Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the &#x60;device_id&#x60; query parameter. Use &#x60;%20&#x60; for a space and &#x60;%2B&#x60; for a plus in both the header and query. A raw &#x60;+&#x60; in the header means a space on existing REST routes and a literal plus on &#x60;/send/blasts&#x60; and its subroutes. Query strings always interpret a raw &#x60;+&#x60; as a space. | [optional] |
| **unfollow_newsletter_request** | [**\SdkWhatsappWebMultiDevice\Model\UnfollowNewsletterRequest**](../Model/UnfollowNewsletterRequest.md)|  | [optional] |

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

## `unmuteNewsletter()`

```php
unmuteNewsletter($follow_newsletter_request, $x_device_id): \SdkWhatsappWebMultiDevice\Model\GenericResponse
```

Unmute newsletter

Turn notifications from a followed or owned channel back on.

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\NewsletterApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$follow_newsletter_request = new \SdkWhatsappWebMultiDevice\Model\FollowNewsletterRequest(); // \SdkWhatsappWebMultiDevice\Model\FollowNewsletterRequest
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.

try {
    $result = $apiInstance->unmuteNewsletter($follow_newsletter_request, $x_device_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling NewsletterApi->unmuteNewsletter: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **follow_newsletter_request** | [**\SdkWhatsappWebMultiDevice\Model\FollowNewsletterRequest**](../Model/FollowNewsletterRequest.md)|  | |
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

// Configure Bearer (Device API key) authorization: deviceBearer
$config = SdkWhatsappWebMultiDevice\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new SdkWhatsappWebMultiDevice\Api\NewsletterApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$newsletter_id = 120363024512399999@newsletter; // string
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.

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
