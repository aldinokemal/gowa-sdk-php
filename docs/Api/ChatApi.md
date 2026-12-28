# SdkWhatsappWebMultiDevice\ChatApi

Chat conversations and messaging

All URIs are relative to http://localhost:3000, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**archiveChat()**](ChatApi.md#archiveChat) | **POST** /chat/{chat_jid}/archive | Archive or unarchive a chat |
| [**createLabel()**](ChatApi.md#createLabel) | **POST** /labels | Create a label |
| [**deleteChat()**](ChatApi.md#deleteChat) | **POST** /chat/{chat_jid}/delete | Delete a chat |
| [**deleteLabel()**](ChatApi.md#deleteLabel) | **DELETE** /labels/{label_id} | Delete a label |
| [**getChatMessages()**](ChatApi.md#getChatMessages) | **GET** /chat/{chat_jid}/messages | Get messages from a specific chat |
| [**labelChat()**](ChatApi.md#labelChat) | **POST** /chat/{chat_jid}/label | Add or remove a label on a chat |
| [**listChats()**](ChatApi.md#listChats) | **GET** /chats | Get list of chats |
| [**listLabels()**](ChatApi.md#listLabels) | **GET** /labels | List labels |
| [**markChatAsRead()**](ChatApi.md#markChatAsRead) | **POST** /chat/{chat_jid}/read | Mark a chat as read or unread |
| [**muteChat()**](ChatApi.md#muteChat) | **POST** /chat/{chat_jid}/mute | Mute or unmute a chat |
| [**pinChat()**](ChatApi.md#pinChat) | **POST** /chat/{chat_jid}/pin | Pin or unpin a chat |
| [**requestChatHistory()**](ChatApi.md#requestChatHistory) | **POST** /chat/{chat_jid}/history | Request older chat history from the phone |
| [**setDisappearingTimer()**](ChatApi.md#setDisappearingTimer) | **POST** /chat/{chat_jid}/disappearing | Set disappearing messages timer |
| [**updateLabel()**](ChatApi.md#updateLabel) | **PATCH** /labels/{label_id} | Rename or recolor a label |


## `archiveChat()`

```php
archiveChat($chat_jid, $x_device_id, $archive_chat_request): \SdkWhatsappWebMultiDevice\Model\ArchiveChatResponse
```

Archive or unarchive a chat

Archive or unarchive a chat conversation. Archived chats are hidden from the main chat list.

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\ChatApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$chat_jid = 6289685028129@s.whatsapp.net; // string | Chat JID (e.g., phone@s.whatsapp.net for individual or groupid@g.us for group). Percent-encoded values (e.g., groupid%40g.us) are accepted.
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.
$archive_chat_request = new \SdkWhatsappWebMultiDevice\Model\ArchiveChatRequest(); // \SdkWhatsappWebMultiDevice\Model\ArchiveChatRequest

try {
    $result = $apiInstance->archiveChat($chat_jid, $x_device_id, $archive_chat_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ChatApi->archiveChat: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **chat_jid** | **string**| Chat JID (e.g., phone@s.whatsapp.net for individual or groupid@g.us for group). Percent-encoded values (e.g., groupid%40g.us) are accepted. | |
| **x_device_id** | **string**| Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the &#x60;device_id&#x60; query parameter. Use &#x60;%20&#x60; for a space and &#x60;%2B&#x60; for a plus in both the header and query. A raw &#x60;+&#x60; in the header means a space on existing REST routes and a literal plus on &#x60;/send/blasts&#x60; and its subroutes. Query strings always interpret a raw &#x60;+&#x60; as a space. | [optional] |
| **archive_chat_request** | [**\SdkWhatsappWebMultiDevice\Model\ArchiveChatRequest**](../Model/ArchiveChatRequest.md)|  | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\ArchiveChatResponse**](../Model/ArchiveChatResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createLabel()`

```php
createLabel($create_label_request, $x_device_id): \SdkWhatsappWebMultiDevice\Model\LabelResponse
```

Create a label

Creates a label after fetching newer label changes from WhatsApp. Its ID follows the highest label ID WhatsApp knows, deleted labels included. A label created on another device at the same moment can receive the same ID. Labels are a WhatsApp Business feature; WhatsApp may reject them on other accounts.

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\ChatApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$create_label_request = new \SdkWhatsappWebMultiDevice\Model\CreateLabelRequest(); // \SdkWhatsappWebMultiDevice\Model\CreateLabelRequest
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.

try {
    $result = $apiInstance->createLabel($create_label_request, $x_device_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ChatApi->createLabel: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_label_request** | [**\SdkWhatsappWebMultiDevice\Model\CreateLabelRequest**](../Model/CreateLabelRequest.md)|  | |
| **x_device_id** | **string**| Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the &#x60;device_id&#x60; query parameter. Use &#x60;%20&#x60; for a space and &#x60;%2B&#x60; for a plus in both the header and query. A raw &#x60;+&#x60; in the header means a space on existing REST routes and a literal plus on &#x60;/send/blasts&#x60; and its subroutes. Query strings always interpret a raw &#x60;+&#x60; as a space. | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\LabelResponse**](../Model/LabelResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `deleteChat()`

```php
deleteChat($chat_jid, $x_device_id): \SdkWhatsappWebMultiDevice\Model\GenericResponse
```

Delete a chat

Delete this chat for the selected account across linked devices. After WhatsApp accepts the request, GOWA removes local history through the last stored message. Downloaded files, call records and scheduled sends remain, as do the copies of sent messages that the session database keeps for resend requests. Other participants keep their copies.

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\ChatApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$chat_jid = 'chat_jid_example'; // string | User, LID or group JID. Percent encoding is accepted.
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.

try {
    $result = $apiInstance->deleteChat($chat_jid, $x_device_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ChatApi->deleteChat: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **chat_jid** | **string**| User, LID or group JID. Percent encoding is accepted. | |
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

## `deleteLabel()`

```php
deleteLabel($label_id, $x_device_id): \SdkWhatsappWebMultiDevice\Model\GenericResponse
```

Delete a label

Deletes the label in WhatsApp and removes it and its chat associations from the lists. Built-in lists such as UNREAD, and lists that WhatsApp marks as immutable, return 400.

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\ChatApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$label_id = 5; // string | Label ID from GET /labels.
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.

try {
    $result = $apiInstance->deleteLabel($label_id, $x_device_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ChatApi->deleteLabel: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **label_id** | **string**| Label ID from GET /labels. | |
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

## `getChatMessages()`

```php
getChatMessages($chat_jid, $x_device_id, $limit, $offset, $start_time, $end_time, $media_only, $is_from_me, $search, $include_labels): \SdkWhatsappWebMultiDevice\Model\ChatMessagesResponse
```

Get messages from a specific chat

Retrieve messages from a specific chat conversation with filtering options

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\ChatApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$chat_jid = 6289685028129@s.whatsapp.net; // string | Chat JID (e.g., phone@s.whatsapp.net for individual or groupid@g.us for group). Percent-encoded values (e.g., groupid%40g.us) are accepted.
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.
$limit = 25; // int | Maximum number of matching items to return.
$offset = 0; // int | Number of matching items to skip.
$start_time = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Filter messages from this timestamp (ISO 8601 format)
$end_time = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Filter messages until this timestamp (ISO 8601 format)
$media_only = false; // bool | Set to `true` to return only messages with media, excluding call logs. Omit this filter or set it to `false` to include all message types.
$is_from_me = True; // bool | Set to `true` for sent messages or `false` for received messages. Omit this filter to include both. The filters apply together, so `media_only=true&is_from_me=false` returns only received media messages.
$search = 'search_example'; // string | Search messages by content text
$include_labels = True; // bool | Include label IDs in each chat or in chat_info. Off by default. Filtering by label_id does not enable this option.

try {
    $result = $apiInstance->getChatMessages($chat_jid, $x_device_id, $limit, $offset, $start_time, $end_time, $media_only, $is_from_me, $search, $include_labels);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ChatApi->getChatMessages: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **chat_jid** | **string**| Chat JID (e.g., phone@s.whatsapp.net for individual or groupid@g.us for group). Percent-encoded values (e.g., groupid%40g.us) are accepted. | |
| **x_device_id** | **string**| Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the &#x60;device_id&#x60; query parameter. Use &#x60;%20&#x60; for a space and &#x60;%2B&#x60; for a plus in both the header and query. A raw &#x60;+&#x60; in the header means a space on existing REST routes and a literal plus on &#x60;/send/blasts&#x60; and its subroutes. Query strings always interpret a raw &#x60;+&#x60; as a space. | [optional] |
| **limit** | **int**| Maximum number of matching items to return. | [optional] [default to 25] |
| **offset** | **int**| Number of matching items to skip. | [optional] [default to 0] |
| **start_time** | **\DateTime**| Filter messages from this timestamp (ISO 8601 format) | [optional] |
| **end_time** | **\DateTime**| Filter messages until this timestamp (ISO 8601 format) | [optional] |
| **media_only** | **bool**| Set to &#x60;true&#x60; to return only messages with media, excluding call logs. Omit this filter or set it to &#x60;false&#x60; to include all message types. | [optional] [default to false] |
| **is_from_me** | **bool**| Set to &#x60;true&#x60; for sent messages or &#x60;false&#x60; for received messages. Omit this filter to include both. The filters apply together, so &#x60;media_only&#x3D;true&amp;is_from_me&#x3D;false&#x60; returns only received media messages. | [optional] |
| **search** | **string**| Search messages by content text | [optional] |
| **include_labels** | **bool**| Include label IDs in each chat or in chat_info. Off by default. Filtering by label_id does not enable this option. | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\ChatMessagesResponse**](../Model/ChatMessagesResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `labelChat()`

```php
labelChat($chat_jid, $label_chat_request, $x_device_id): \SdkWhatsappWebMultiDevice\Model\LabelChatResponse
```

Add or remove a label on a chat

Adds a label to a chat or removes it through an app state update, so the change reaches the phone and the other linked devices. Removal clears both the phone number and LID form of the chat, since the phone may have labeled either one. The label must be in GET /labels with type NONE, CUSTOM or PREDEFINED; built-in lists such as UNREAD return 400.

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\ChatApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$chat_jid = 6289685028129@s.whatsapp.net; // string | Chat JID (e.g., phone@s.whatsapp.net for individual or groupid@g.us for group). Percent-encoded values (e.g., groupid%40g.us) are accepted.
$label_chat_request = new \SdkWhatsappWebMultiDevice\Model\LabelChatRequest(); // \SdkWhatsappWebMultiDevice\Model\LabelChatRequest
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.

try {
    $result = $apiInstance->labelChat($chat_jid, $label_chat_request, $x_device_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ChatApi->labelChat: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **chat_jid** | **string**| Chat JID (e.g., phone@s.whatsapp.net for individual or groupid@g.us for group). Percent-encoded values (e.g., groupid%40g.us) are accepted. | |
| **label_chat_request** | [**\SdkWhatsappWebMultiDevice\Model\LabelChatRequest**](../Model/LabelChatRequest.md)|  | |
| **x_device_id** | **string**| Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the &#x60;device_id&#x60; query parameter. Use &#x60;%20&#x60; for a space and &#x60;%2B&#x60; for a plus in both the header and query. A raw &#x60;+&#x60; in the header means a space on existing REST routes and a literal plus on &#x60;/send/blasts&#x60; and its subroutes. Query strings always interpret a raw &#x60;+&#x60; as a space. | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\LabelChatResponse**](../Model/LabelChatResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listChats()`

```php
listChats($x_device_id, $limit, $offset, $search, $has_media, $archived, $label_id, $include_labels): \SdkWhatsappWebMultiDevice\Model\ChatListResponse
```

Get list of chats

Retrieve a list of chat conversations with their basic information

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\ChatApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.
$limit = 25; // int | Maximum number of matching items to return.
$offset = 0; // int | Number of matching items to skip.
$search = 'search_example'; // string | Search chats by name
$has_media = false; // bool | Filter chats that contain media messages
$archived = True; // bool | Filter by archived status. true = archived only, false = non-archived only. Omit to return all chats.
$label_id = 'label_id_example'; // string | Only chats carrying this label (see GET /labels). Only chats already in chat storage are listed.
$include_labels = True; // bool | Include label IDs in each chat or in chat_info. Off by default. Filtering by label_id does not enable this option.

try {
    $result = $apiInstance->listChats($x_device_id, $limit, $offset, $search, $has_media, $archived, $label_id, $include_labels);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ChatApi->listChats: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **x_device_id** | **string**| Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the &#x60;device_id&#x60; query parameter. Use &#x60;%20&#x60; for a space and &#x60;%2B&#x60; for a plus in both the header and query. A raw &#x60;+&#x60; in the header means a space on existing REST routes and a literal plus on &#x60;/send/blasts&#x60; and its subroutes. Query strings always interpret a raw &#x60;+&#x60; as a space. | [optional] |
| **limit** | **int**| Maximum number of matching items to return. | [optional] [default to 25] |
| **offset** | **int**| Number of matching items to skip. | [optional] [default to 0] |
| **search** | **string**| Search chats by name | [optional] |
| **has_media** | **bool**| Filter chats that contain media messages | [optional] [default to false] |
| **archived** | **bool**| Filter by archived status. true &#x3D; archived only, false &#x3D; non-archived only. Omit to return all chats. | [optional] |
| **label_id** | **string**| Only chats carrying this label (see GET /labels). Only chats already in chat storage are listed. | [optional] |
| **include_labels** | **bool**| Include label IDs in each chat or in chat_info. Off by default. Filtering by label_id does not enable this option. | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\ChatListResponse**](../Model/ChatListResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listLabels()`

```php
listLabels($x_device_id, $limit, $offset): \SdkWhatsappWebMultiDevice\Model\LabelListResponse
```

List labels

Lists the account's labels from local storage. GOWA reads them from WhatsApp once after each start and after full app state syncs, and keeps them current from label events. WhatsApp keeps its chat lists (Unread, Favorites, Groups, ...) in the same place, so they are listed too; `type` tells them apart.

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\ChatApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.
$limit = 0; // int | Maximum number of matching items to return. Omit it or send 0 to return every item from `offset` onwards.
$offset = 0; // int | Number of matching items to skip.

try {
    $result = $apiInstance->listLabels($x_device_id, $limit, $offset);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ChatApi->listLabels: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **x_device_id** | **string**| Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the &#x60;device_id&#x60; query parameter. Use &#x60;%20&#x60; for a space and &#x60;%2B&#x60; for a plus in both the header and query. A raw &#x60;+&#x60; in the header means a space on existing REST routes and a literal plus on &#x60;/send/blasts&#x60; and its subroutes. Query strings always interpret a raw &#x60;+&#x60; as a space. | [optional] |
| **limit** | **int**| Maximum number of matching items to return. Omit it or send 0 to return every item from &#x60;offset&#x60; onwards. | [optional] [default to 0] |
| **offset** | **int**| Number of matching items to skip. | [optional] [default to 0] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\LabelListResponse**](../Model/LabelListResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `markChatAsRead()`

```php
markChatAsRead($chat_jid, $mark_chat_as_read_request, $x_device_id): \SdkWhatsappWebMultiDevice\Model\MarkChatAsReadResponse
```

Mark a chat as read or unread

Set the chat-level read flag, like \"Mark as unread\" and \"Mark as read\" in WhatsApp. The change is sent as an app state update, so it reaches the phone and the other linked devices. No read receipts are sent; use /message/{message_id}/read for that.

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\ChatApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$chat_jid = 6289685028129@s.whatsapp.net; // string | Chat JID (e.g., phone@s.whatsapp.net for individual or groupid@g.us for group). Percent-encoded values (e.g., groupid%40g.us) are accepted.
$mark_chat_as_read_request = new \SdkWhatsappWebMultiDevice\Model\MarkChatAsReadRequest(); // \SdkWhatsappWebMultiDevice\Model\MarkChatAsReadRequest
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.

try {
    $result = $apiInstance->markChatAsRead($chat_jid, $mark_chat_as_read_request, $x_device_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ChatApi->markChatAsRead: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **chat_jid** | **string**| Chat JID (e.g., phone@s.whatsapp.net for individual or groupid@g.us for group). Percent-encoded values (e.g., groupid%40g.us) are accepted. | |
| **mark_chat_as_read_request** | [**\SdkWhatsappWebMultiDevice\Model\MarkChatAsReadRequest**](../Model/MarkChatAsReadRequest.md)|  | |
| **x_device_id** | **string**| Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the &#x60;device_id&#x60; query parameter. Use &#x60;%20&#x60; for a space and &#x60;%2B&#x60; for a plus in both the header and query. A raw &#x60;+&#x60; in the header means a space on existing REST routes and a literal plus on &#x60;/send/blasts&#x60; and its subroutes. Query strings always interpret a raw &#x60;+&#x60; as a space. | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\MarkChatAsReadResponse**](../Model/MarkChatAsReadResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `muteChat()`

```php
muteChat($chat_jid, $mute_chat_request, $x_device_id): \SdkWhatsappWebMultiDevice\Model\MuteChatResponse
```

Mute or unmute a chat

Mute a chat for 8 hours, 1 week or always, or unmute it. The change is sent as an app state update, so it reaches the phone and the other linked devices.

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\ChatApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$chat_jid = 6289685028129@s.whatsapp.net; // string | Chat JID (e.g., phone@s.whatsapp.net for individual or groupid@g.us for group). Percent-encoded values (e.g., groupid%40g.us) are accepted.
$mute_chat_request = new \SdkWhatsappWebMultiDevice\Model\MuteChatRequest(); // \SdkWhatsappWebMultiDevice\Model\MuteChatRequest
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.

try {
    $result = $apiInstance->muteChat($chat_jid, $mute_chat_request, $x_device_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ChatApi->muteChat: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **chat_jid** | **string**| Chat JID (e.g., phone@s.whatsapp.net for individual or groupid@g.us for group). Percent-encoded values (e.g., groupid%40g.us) are accepted. | |
| **mute_chat_request** | [**\SdkWhatsappWebMultiDevice\Model\MuteChatRequest**](../Model/MuteChatRequest.md)|  | |
| **x_device_id** | **string**| Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the &#x60;device_id&#x60; query parameter. Use &#x60;%20&#x60; for a space and &#x60;%2B&#x60; for a plus in both the header and query. A raw &#x60;+&#x60; in the header means a space on existing REST routes and a literal plus on &#x60;/send/blasts&#x60; and its subroutes. Query strings always interpret a raw &#x60;+&#x60; as a space. | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\MuteChatResponse**](../Model/MuteChatResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `pinChat()`

```php
pinChat($chat_jid, $x_device_id, $pin_chat_request): \SdkWhatsappWebMultiDevice\Model\PinChatResponse
```

Pin or unpin a chat

Pin or unpin a chat conversation to the top of the chat list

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\ChatApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$chat_jid = 6289685028129@s.whatsapp.net; // string | Chat JID (e.g., phone@s.whatsapp.net for individual or groupid@g.us for group). Percent-encoded values (e.g., groupid%40g.us) are accepted.
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.
$pin_chat_request = new \SdkWhatsappWebMultiDevice\Model\PinChatRequest(); // \SdkWhatsappWebMultiDevice\Model\PinChatRequest

try {
    $result = $apiInstance->pinChat($chat_jid, $x_device_id, $pin_chat_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ChatApi->pinChat: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **chat_jid** | **string**| Chat JID (e.g., phone@s.whatsapp.net for individual or groupid@g.us for group). Percent-encoded values (e.g., groupid%40g.us) are accepted. | |
| **x_device_id** | **string**| Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the &#x60;device_id&#x60; query parameter. Use &#x60;%20&#x60; for a space and &#x60;%2B&#x60; for a plus in both the header and query. A raw &#x60;+&#x60; in the header means a space on existing REST routes and a literal plus on &#x60;/send/blasts&#x60; and its subroutes. Query strings always interpret a raw &#x60;+&#x60; as a space. | [optional] |
| **pin_chat_request** | [**\SdkWhatsappWebMultiDevice\Model\PinChatRequest**](../Model/PinChatRequest.md)|  | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\PinChatResponse**](../Model/PinChatResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `requestChatHistory()`

```php
requestChatHistory($chat_jid, $x_device_id, $request_chat_history_request): \SdkWhatsappWebMultiDevice\Model\RequestChatHistoryResponse
```

Request older chat history from the phone

Asks the phone for older messages of a chat on demand (what WhatsApp Web does when you scroll up / \"load older messages\"). The request is anchored at the oldest message currently stored by GOWA for that chat, so the chat must already have at least one stored message. The phone answers asynchronously with a history sync event that gets persisted into chat storage; this endpoint only confirms the request was sent, it does not return the older messages directly.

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\ChatApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$chat_jid = 6289685028129@s.whatsapp.net; // string | Chat JID (e.g., phone@s.whatsapp.net for individual or groupid@g.us for group). Percent-encoded values (e.g., groupid%40g.us) are accepted.
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.
$request_chat_history_request = new \SdkWhatsappWebMultiDevice\Model\RequestChatHistoryRequest(); // \SdkWhatsappWebMultiDevice\Model\RequestChatHistoryRequest

try {
    $result = $apiInstance->requestChatHistory($chat_jid, $x_device_id, $request_chat_history_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ChatApi->requestChatHistory: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **chat_jid** | **string**| Chat JID (e.g., phone@s.whatsapp.net for individual or groupid@g.us for group). Percent-encoded values (e.g., groupid%40g.us) are accepted. | |
| **x_device_id** | **string**| Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the &#x60;device_id&#x60; query parameter. Use &#x60;%20&#x60; for a space and &#x60;%2B&#x60; for a plus in both the header and query. A raw &#x60;+&#x60; in the header means a space on existing REST routes and a literal plus on &#x60;/send/blasts&#x60; and its subroutes. Query strings always interpret a raw &#x60;+&#x60; as a space. | [optional] |
| **request_chat_history_request** | [**\SdkWhatsappWebMultiDevice\Model\RequestChatHistoryRequest**](../Model/RequestChatHistoryRequest.md)|  | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\RequestChatHistoryResponse**](../Model/RequestChatHistoryResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `setDisappearingTimer()`

```php
setDisappearingTimer($chat_jid, $x_device_id, $set_disappearing_timer_request): \SdkWhatsappWebMultiDevice\Model\SetDisappearingTimerResponse
```

Set disappearing messages timer

Set or disable disappearing messages for a chat. Valid timer values are 0 (off), 86400 (24h), 604800 (7d), 7776000 (90d).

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\ChatApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$chat_jid = 6289685028129@s.whatsapp.net; // string | Chat JID (e.g., phone@s.whatsapp.net for individual or groupid@g.us for group). Percent-encoded values (e.g., groupid%40g.us) are accepted.
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.
$set_disappearing_timer_request = new \SdkWhatsappWebMultiDevice\Model\SetDisappearingTimerRequest(); // \SdkWhatsappWebMultiDevice\Model\SetDisappearingTimerRequest

try {
    $result = $apiInstance->setDisappearingTimer($chat_jid, $x_device_id, $set_disappearing_timer_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ChatApi->setDisappearingTimer: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **chat_jid** | **string**| Chat JID (e.g., phone@s.whatsapp.net for individual or groupid@g.us for group). Percent-encoded values (e.g., groupid%40g.us) are accepted. | |
| **x_device_id** | **string**| Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the &#x60;device_id&#x60; query parameter. Use &#x60;%20&#x60; for a space and &#x60;%2B&#x60; for a plus in both the header and query. A raw &#x60;+&#x60; in the header means a space on existing REST routes and a literal plus on &#x60;/send/blasts&#x60; and its subroutes. Query strings always interpret a raw &#x60;+&#x60; as a space. | [optional] |
| **set_disappearing_timer_request** | [**\SdkWhatsappWebMultiDevice\Model\SetDisappearingTimerRequest**](../Model/SetDisappearingTimerRequest.md)|  | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\SetDisappearingTimerResponse**](../Model/SetDisappearingTimerResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateLabel()`

```php
updateLabel($label_id, $update_label_request, $x_device_id): \SdkWhatsappWebMultiDevice\Model\LabelResponse
```

Rename or recolor a label

Changes the fields that are sent and keeps the label's other WhatsApp settings. Built-in lists such as UNREAD, and lists that WhatsApp marks as immutable, return 400.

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\ChatApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$label_id = 5; // string | Label ID from GET /labels.
$update_label_request = new \SdkWhatsappWebMultiDevice\Model\UpdateLabelRequest(); // \SdkWhatsappWebMultiDevice\Model\UpdateLabelRequest
$x_device_id = my-device-id; // string | Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the `device_id` query parameter. Use `%20` for a space and `%2B` for a plus in both the header and query. A raw `+` in the header means a space on existing REST routes and a literal plus on `/send/blasts` and its subroutes. Query strings always interpret a raw `+` as a space.

try {
    $result = $apiInstance->updateLabel($label_id, $update_label_request, $x_device_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ChatApi->updateLabel: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **label_id** | **string**| Label ID from GET /labels. | |
| **update_label_request** | [**\SdkWhatsappWebMultiDevice\Model\UpdateLabelRequest**](../Model/UpdateLabelRequest.md)|  | |
| **x_device_id** | **string**| Device API keys select their slot automatically. Explicit selectors must resolve to that slot. For Basic Auth, specify a device when multiple devices are registered. The only registered device is the default. The header takes precedence over the &#x60;device_id&#x60; query parameter. Use &#x60;%20&#x60; for a space and &#x60;%2B&#x60; for a plus in both the header and query. A raw &#x60;+&#x60; in the header means a space on existing REST routes and a literal plus on &#x60;/send/blasts&#x60; and its subroutes. Query strings always interpret a raw &#x60;+&#x60; as a space. | [optional] |

### Return type

[**\SdkWhatsappWebMultiDevice\Model\LabelResponse**](../Model/LabelResponse.md)

### Authorization

[basicAuth](../../README.md#basicAuth), [deviceBearer](../../README.md#deviceBearer)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
