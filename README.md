# GOWA PHP SDK

For devices without a key, use the server's authentication settings and select
the device with `X-Device-Id` on REST requests or `/ws?device_id=<id>` on WebSockets.

## Installation & Usage

### Requirements

PHP 8.1 and later.

### Composer

Install the SDK with [Composer](https://getcomposer.org/). For new SDK releases, select the version matching your server's OpenAPI `info.version`. The legacy package `9.11.0` contains OpenAPI `9.7.0`. Pin new OpenAPI-based versions explicitly while their numbers sort below `9.11.0`.

```bash
composer require aldinokemal/gowa-sdk-php
```

The Composer package moved from `aldinokemal/sdk-php-whatsapp-web-multidevice`. The PHP namespace remains `SdkWhatsappWebMultiDevice`. Remove the old package requirement and any custom repository for it when migrating. Use named arguments for media send methods if your code used positional arguments with the old development package. New API options changed the generated argument order.

From OpenAPI 10.9.0, `addParticipantToGroup()` takes an optional idempotency key before the body. Calls in the old order still work.

## Group statuses in OpenAPI 10.12.0

Check `results.group_status` in `GET /app/info` before posting a group status.
Older servers ignore `as_group_status` and send an ordinary group message.
Use the group JID as `phone`. For text, set `'as_group_status' => true` in the
`SendMessageRequest` model. For media, pass `as_group_status: true` to
`sendImage()` or `sendVideo()`. Leave `as_note` unset for a video status.
Existing positional calls can still end with the content type.

## Interactive replies and Chatwoot signatures in OpenAPI 10.11.0

Once published, install this version with `composer require aldinokemal/gowa-sdk-php:10.11.0`.

To answer a list stored in the same chat on the selected device, pass the
request body first, then the device ID and an optional idempotency key.
Device keys need both `whatsapp:read` and `whatsapp:send`.

```php
$reply = new \SdkWhatsappWebMultiDevice\Model\SendInteractiveReplyRequest([
    'phone' => $phone,
    'reply_message_id' => $menuMessageId,
    'kind' => 'list',
    'selected_id' => $rowId,
    'title' => $rowTitle,
]);
$response = $send->sendInteractiveReply($reply, 'sales', $idempotencyKey);
```

This experimental method sends immediately. A successful response confirms
submission. The bot may still ignore the selection. On HTTP 503 with
`RECIPIENT_LOOKUP_FAILED`, retry with backoff and the same idempotency key.

GOWA measures reply fields in UTF-8 bytes. Use `strlen()` to check sizes.
For `native_flow`, pass `params_json` as a JSON object encoded as a string.
The final object must fit in 8192 bytes, including any ID GOWA adds.

In `ChatwootUpsertDeviceConfigRequest`, set `sign_msg` to `true` to prefix
agent replies with the agent's name. Set `sign_delimiter` to the text between
the name and the reply. Omit either field to keep its device setting or pass
`null` to restore the global default for that field.

## Device API keys and video notes in OpenAPI 10.10.0

Install this version with `composer require aldinokemal/gowa-sdk-php:10.10.0`.

Use Basic Auth for administration. Call `$devices->listDevices(include_api_key_scopes: true)`
to include each active key's permissions. For WhatsApp operations on a keyed device,
pass the key to `$config->setAccessToken($deviceKey)`. The key selects the device.
Never put it in a URL.

The audio and video upgrade builders keep the order `($device_id, $call_id)`.
With a key, you can omit the device by using `call_id: $callId`.

Use administrator Basic Auth for `GET /app/info`. Device keys cannot access
this route. Check `results.video_note` before using `as_note: true` in
`sendVideo()`. Existing positional calls to `listDevices()` and `sendVideo()`
can still end with the content type.

## Chat labels and notifications in OpenAPI 10.7.0

Use named arguments to filter chats and request their label IDs independently.
With a configured `ChatApi` instance, these calls select the same device.

```php
$page = $chats->listChats(x_device_id: 'sales', label_id: '5', include_labels: true);
$history = $chats->getChatMessages($jid, x_device_id: 'sales', include_labels: true);
```

Both reads omit label IDs by default. Existing calls that pass `application/json`
as the seventh argument to `listChats()` or the tenth to `getChatMessages()`
still work. When passing label options by position, the content type moves to
the ninth and eleventh arguments respectively.

When renaming a label, omit `color` to keep its current color. In a
`MuteChatRequest`, set `muted` to `false` to unmute. Set it to `true` and
omit `duration_seconds` to mute indefinitely.

## Account and messaging methods in OpenAPI 10.5.0

Use a client generated from OpenAPI 10.5.0 or later. The 10.4.0
package predates these methods. With a configured `MessageApi` instance, pass
the original poll ID, the body and the device ID in that order.

```php
$selection = new \SdkWhatsappWebMultiDevice\Model\VoteInPollRequest([
    'phone' => '120363025246125486@g.us',
    'options' => ['Sushi'],
]);
$vote = $messages->voteInPoll($pollID, $selection, 'sales');
```

Use an empty array to withdraw. Read the vote ID with
`$vote->getResults()?->getMessageId()`. Device status exposes
`$status->getResults()?->getIsBusiness()`. False can mean missing metadata or no login.

The [v10 guide](https://docs.gowaoss.dev/advanced/migrate-to-v10) covers
profile About, group member permissions, status colors and fonts, custom
link previews and chat deletion. For `sendMessage()` and `sendLink()`, pass
the device ID first, then the idempotency key or `null`, then the body.
`ChatApi::deleteChat()` removes the account's conversation and local chat history.

## CSV Blast in OpenAPI 10.3.0

Blast requires a client generated from OpenAPI 10.3.0 or later and a server
advertising `blast_sends` in `GET /app/info`. Pass a `SplFileObject` for
`recipients_csv`. With `SendApi` and `previewBlast()`, use only the CSV and
`x_device_id` to discover columns. Then preview the complete request and
check its `sender_ref` against `GET /devices/{device_id}` before confirming
consent. The default device list omits this field for older clients.
Pass that reference to `createBlast` and reuse the same `idempotency_key`
only for an identical retry. See the [Blast guide](https://docs.gowaoss.dev/examples/scheduled-sends#gowa-blast).

## Profile photo and channel management in v10.6.0

Check `GET /app/info` before showing these actions. When `results.remove_avatar`
is true, `$users->userRemoveAvatar('sales')` removes the selected account's
profile photo. It takes no phone number or file.

When `results.newsletter_management` is true, pass a `CreateNewsletterRequest`
with a nonblank `name` and optional `description` to
`$response = $channels->createNewsletter($request, 'sales')`. Use the returned
`$response->getResults()->getId()` as `newsletter_id` in a
`FollowNewsletterRequest` for `muteNewsletter()` or `unmuteNewsletter()`.
Pass the device ID as the second argument to both methods.

## Chatwoot configuration in v10.6.0

To find or create an inbox for a device, set `auto_create` to true and omit
`inbox_id` in `chatwootUpsertDeviceConfig`. An explicit inbox ID keeps
manual setup. See the [Chatwoot guide](https://docs.gowaoss.dev/integrations/chatwoot#one-inbox-per-device).

## Experimental video calls

Use the SDK for OpenAPI 10.6.0 with a video-capable worker.
Check `results.video_calls` in `GET /app/info` first. Before answering, check
`results.video` and `results.call_id` in `GET /call/status` on the same device.
Leave the test tone off.

For a ringing video offer, set `call_id`, `browser_audio` and `video` on
`AnswerVoiceCallRequest` and pass it to `$calls->answerVoiceCall($request, $deviceId)`.
For outgoing video, pass `target` and the same two enabled flags on a
`StartVoiceCallRequest` to `$calls->startVoiceCall($request, $deviceId)`.

The SDK handles REST control. Use a separate WebSocket client for
`/call/audio` and `/call/video`. Attach both within 15 seconds using the same
device and call ID. Send each single-use token (`audio_token` or `video_token`)
as its socket's first text message within 5 seconds of opening. Keep the
tokens out of URLs and logs. The optional `received_video_frames` counter
tracks incoming H.264 frames at the server.

## Voice calls in v10.2.0

Use the v10.2.0 client with a compatible server. Check the selected device
with `$calls->getVoiceCallStatus(x_device_id: "desk")`. The server must have
`WHATSAPP_VOIP_ENABLED=true` for voice control. Send the media token only
with commands for the originating call and device. Real-time audio needs a
WebSocket client. See the [voice guide](https://docs.gowaoss.dev/examples/voice-calls).

### Manual Installation

Download the files and include `autoload.php`:

```php
<?php
require_once('/path/to/SdkWhatsappWebMultiDevice/vendor/autoload.php');
```

## Getting Started

Please follow the [installation procedure](#installation--usage) and then run the following:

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

try {
    $result = $apiInstance->listDevices(limit: 25, offset: 0);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DeviceApi->listDevices: ', $e->getMessage(), PHP_EOL;
}

```

## Releasing

The [Release PHP SDK workflow](.github/workflows/release.yml) regenerates the Composer package from the OpenAPI file in a published GOWA tag. It verifies the source commit, lints PHP, installs the runtime dependencies, and checks generated requests locally. The SDK Git tag follows `info.version`, and Packagist reads the Composer
version from that tag. The generated commit records which GOWA source was used.
A GOWA release that uses an already covered OpenAPI version skips publication.
If an OpenAPI version collides with a legacy tag, advance it to an unused version.

The GitHub workflow needs permission to update the default branch and create tags. To enable automatic indexing, set both `PACKAGIST_USERNAME` and `PACKAGIST_API_TOKEN` in the SDK repository's Actions secrets using a Packagist maintainer account and its SAFE API token. If automatic indexing fails, rerun the same tag to retry. With both secrets unset, the workflow creates the Git tag and a maintainer can select **Update** on the [Packagist package page](https://packagist.org/packages/aldinokemal/gowa-sdk-php) to index it.

Pull requests that change the release files validate against the latest stable GOWA release. To validate a specific tag, start **Release PHP SDK** from **Actions**, enter a published GOWA tag, and leave publishing disabled. Enable publishing on the default branch to publish or retry a version.

The old [Packagist listing](https://packagist.org/packages/aldinokemal/sdk-php-whatsapp-web-multidevice) points to a development branch. The last development snapshot under that package name is [commit `d8689d1`](https://github.com/aldinokemal/gowa-sdk-php/commit/d8689d19649f5ce3de086ef70c5a2c305e6c58dd).

## API Endpoints

All URIs are relative to *http://localhost:3000*

Class | Method | HTTP request | Description
------------ | ------------- | ------------- | -------------
*AppApi* | [**appInfo**](docs/Api/AppApi.md#appinfo) | **GET** /app/info | Get server metadata
*AppApi* | [**appMetrics**](docs/Api/AppApi.md#appmetrics) | **GET** /app/metrics | Get server health metrics
*AppApi* | [**health**](docs/Api/AppApi.md#health) | **GET** /health | Health check
*AppApi* | [**prometheusMetrics**](docs/Api/AppApi.md#prometheusmetrics) | **GET** /metrics | Prometheus metrics
*CallApi* | [**answerVoiceCall**](docs/Api/CallApi.md#answervoicecall) | **POST** /call/answer | Answer a ringing 1:1 voice call (beta)
*CallApi* | [**controlCallMedia**](docs/Api/CallApi.md#controlcallmedia) | **POST** /call/media | Play audio or control recording on an opted-in call (beta)
*CallApi* | [**downloadCallRecording**](docs/Api/CallApi.md#downloadcallrecording) | **GET** /call/recording | Download the completed recording as stereo WAV (beta)
*CallApi* | [**getVoiceCallStatus**](docs/Api/CallApi.md#getvoicecallstatus) | **GET** /call/status | Inspect the current or last ended voice call (beta)
*CallApi* | [**hangupVoiceCall**](docs/Api/CallApi.md#hangupvoicecall) | **POST** /call/hangup | End an answered call or cancel an outgoing call (beta)
*CallApi* | [**listCallLogs**](docs/Api/CallApi.md#listcalllogs) | **GET** /call/logs | Get list of call logs
*CallApi* | [**openCallVideo**](docs/Api/CallApi.md#opencallvideo) | **GET** /call/video | Upgrade to a bidirectional video WebSocket (experimental)
*CallApi* | [**openVoiceCallAudio**](docs/Api/CallApi.md#openvoicecallaudio) | **GET** /call/audio | Upgrade to a bidirectional voice WebSocket (beta)
*CallApi* | [**rejectCall**](docs/Api/CallApi.md#rejectcall) | **POST** /call/reject | Reject an incoming call
*CallApi* | [**startVoiceCall**](docs/Api/CallApi.md#startvoicecall) | **POST** /call/start | Start a 1:1 voice call (beta)
*ChatApi* | [**archiveChat**](docs/Api/ChatApi.md#archivechat) | **POST** /chat/{chat_jid}/archive | Archive or unarchive a chat
*ChatApi* | [**createLabel**](docs/Api/ChatApi.md#createlabel) | **POST** /labels | Create a label
*ChatApi* | [**deleteChat**](docs/Api/ChatApi.md#deletechat) | **POST** /chat/{chat_jid}/delete | Delete a chat
*ChatApi* | [**deleteLabel**](docs/Api/ChatApi.md#deletelabel) | **DELETE** /labels/{label_id} | Delete a label
*ChatApi* | [**getChatMessages**](docs/Api/ChatApi.md#getchatmessages) | **GET** /chat/{chat_jid}/messages | Get messages from a specific chat
*ChatApi* | [**labelChat**](docs/Api/ChatApi.md#labelchat) | **POST** /chat/{chat_jid}/label | Add or remove a label on a chat
*ChatApi* | [**listChats**](docs/Api/ChatApi.md#listchats) | **GET** /chats | Get list of chats
*ChatApi* | [**listLabels**](docs/Api/ChatApi.md#listlabels) | **GET** /labels | List labels
*ChatApi* | [**markChatAsRead**](docs/Api/ChatApi.md#markchatasread) | **POST** /chat/{chat_jid}/read | Mark a chat as read or unread
*ChatApi* | [**muteChat**](docs/Api/ChatApi.md#mutechat) | **POST** /chat/{chat_jid}/mute | Mute or unmute a chat
*ChatApi* | [**pinChat**](docs/Api/ChatApi.md#pinchat) | **POST** /chat/{chat_jid}/pin | Pin or unpin a chat
*ChatApi* | [**requestChatHistory**](docs/Api/ChatApi.md#requestchathistory) | **POST** /chat/{chat_jid}/history | Request older chat history from the phone
*ChatApi* | [**setDisappearingTimer**](docs/Api/ChatApi.md#setdisappearingtimer) | **POST** /chat/{chat_jid}/disappearing | Set disappearing messages timer
*ChatApi* | [**updateLabel**](docs/Api/ChatApi.md#updatelabel) | **PATCH** /labels/{label_id} | Rename or recolor a label
*ChatwootApi* | [**chatwootDeleteDeviceConfig**](docs/Api/ChatwootApi.md#chatwootdeletedeviceconfig) | **DELETE** /devices/{device_id}/chatwoot/config | Delete a device&#39;s Chatwoot config
*ChatwootApi* | [**chatwootDeviceWebhook**](docs/Api/ChatwootApi.md#chatwootdevicewebhook) | **POST** /chatwoot/webhook/{device_id} | Per-device Chatwoot webhook endpoint
*ChatwootApi* | [**chatwootGetDeviceConfig**](docs/Api/ChatwootApi.md#chatwootgetdeviceconfig) | **GET** /devices/{device_id}/chatwoot/config | Get a device&#39;s Chatwoot config
*ChatwootApi* | [**chatwootListConfigs**](docs/Api/ChatwootApi.md#chatwootlistconfigs) | **GET** /chatwoot/configs | List per-device Chatwoot configs
*ChatwootApi* | [**chatwootSyncHistory**](docs/Api/ChatwootApi.md#chatwootsynchistory) | **POST** /chatwoot/sync | Sync message history to Chatwoot
*ChatwootApi* | [**chatwootSyncStatus**](docs/Api/ChatwootApi.md#chatwootsyncstatus) | **GET** /chatwoot/sync/status | Get Chatwoot sync progress
*ChatwootApi* | [**chatwootUpsertDeviceConfig**](docs/Api/ChatwootApi.md#chatwootupsertdeviceconfig) | **PUT** /devices/{device_id}/chatwoot/config | Create or update a device&#39;s Chatwoot config
*ChatwootApi* | [**chatwootWebhook**](docs/Api/ChatwootApi.md#chatwootwebhook) | **POST** /chatwoot/webhook | Chatwoot webhook endpoint
*DeviceApi* | [**addDevice**](docs/Api/DeviceApi.md#adddevice) | **POST** /devices | Add a new device
*DeviceApi* | [**checkDeviceProxy**](docs/Api/DeviceApi.md#checkdeviceproxy) | **POST** /devices/{device_id}/proxy/check | Check device proxy
*DeviceApi* | [**devicePasskeyConfirm**](docs/Api/DeviceApi.md#devicepasskeyconfirm) | **POST** /devices/{device_id}/passkey/confirm | Confirm the passkey pairing code
*DeviceApi* | [**devicePasskeyResponse**](docs/Api/DeviceApi.md#devicepasskeyresponse) | **POST** /devices/{device_id}/passkey/response | Submit the WebAuthn assertion for passkey pairing
*DeviceApi* | [**devicePasskeyStatus**](docs/Api/DeviceApi.md#devicepasskeystatus) | **GET** /devices/{device_id}/passkey | Get pending passkey pairing state
*DeviceApi* | [**generateDeviceApiKey**](docs/Api/DeviceApi.md#generatedeviceapikey) | **POST** /devices/{device_id}/api-key | Generate the first API key for a registered device
*DeviceApi* | [**getDevice**](docs/Api/DeviceApi.md#getdevice) | **GET** /devices/{device_id} | Get device info
*DeviceApi* | [**getDeviceProxy**](docs/Api/DeviceApi.md#getdeviceproxy) | **GET** /devices/{device_id}/proxy | Get device proxy
*DeviceApi* | [**getDeviceStatus**](docs/Api/DeviceApi.md#getdevicestatus) | **GET** /devices/{device_id}/status | Get device connection status
*DeviceApi* | [**getDeviceWebhook**](docs/Api/DeviceApi.md#getdevicewebhook) | **GET** /devices/{device_id}/webhook | Get device webhook configuration
*DeviceApi* | [**listDevices**](docs/Api/DeviceApi.md#listdevices) | **GET** /devices | List registered devices
*DeviceApi* | [**loginDevice**](docs/Api/DeviceApi.md#logindevice) | **GET** /devices/{device_id}/login | Login a device with QR code
*DeviceApi* | [**loginDeviceWithCode**](docs/Api/DeviceApi.md#logindevicewithcode) | **POST** /devices/{device_id}/login/code | Login a device with pairing code
*DeviceApi* | [**logoutDevice**](docs/Api/DeviceApi.md#logoutdevice) | **POST** /devices/{device_id}/logout | Logout device
*DeviceApi* | [**openDeviceWebSocket**](docs/Api/DeviceApi.md#opendevicewebsocket) | **GET** /ws | Subscribe to one device&#39;s events over WebSocket
*DeviceApi* | [**reconnectDevice**](docs/Api/DeviceApi.md#reconnectdevice) | **POST** /devices/{device_id}/reconnect | Reconnect device
*DeviceApi* | [**removeDevice**](docs/Api/DeviceApi.md#removedevice) | **DELETE** /devices/{device_id} | Remove a device
*DeviceApi* | [**revokeDeviceApiKey**](docs/Api/DeviceApi.md#revokedeviceapikey) | **DELETE** /devices/{device_id}/api-key | Revoke the device&#39;s API key and restore Basic Auth
*DeviceApi* | [**rotateDeviceApiKey**](docs/Api/DeviceApi.md#rotatedeviceapikey) | **POST** /devices/{device_id}/api-key/rotate | Replace an active Device API key
*DeviceApi* | [**setDeviceProxy**](docs/Api/DeviceApi.md#setdeviceproxy) | **PUT** /devices/{device_id}/proxy | Set device proxy
*DeviceApi* | [**updateDeviceWebhook**](docs/Api/DeviceApi.md#updatedevicewebhook) | **PATCH** /devices/{device_id}/webhook | Set device webhook configuration
*GroupApi* | [**addParticipantToGroup**](docs/Api/GroupApi.md#addparticipanttogroup) | **POST** /group/participants | Adding more participants to group
*GroupApi* | [**approveGroupParticipantRequest**](docs/Api/GroupApi.md#approvegroupparticipantrequest) | **POST** /group/participant-requests/approve | Approve participant request to join group
*GroupApi* | [**createGroup**](docs/Api/GroupApi.md#creategroup) | **POST** /group | Create group and add participant
*GroupApi* | [**demoteParticipantToMember**](docs/Api/GroupApi.md#demoteparticipanttomember) | **POST** /group/participants/demote | Demote participants to member
*GroupApi* | [**exportGroupParticipants**](docs/Api/GroupApi.md#exportgroupparticipants) | **GET** /group/participants/export | Export all group participants as CSV
*GroupApi* | [**getGroupInfoFromLink**](docs/Api/GroupApi.md#getgroupinfofromlink) | **GET** /group/info-from-link | Get group information from invitation link
*GroupApi* | [**getGroupParticipantRequests**](docs/Api/GroupApi.md#getgroupparticipantrequests) | **GET** /group/participant-requests | List pending requests to join a group
*GroupApi* | [**getGroupParticipants**](docs/Api/GroupApi.md#getgroupparticipants) | **GET** /group/participants | List group participants
*GroupApi* | [**groupInfo**](docs/Api/GroupApi.md#groupinfo) | **GET** /group/info | Group Info
*GroupApi* | [**groupInviteLink**](docs/Api/GroupApi.md#groupinvitelink) | **GET** /group/invite-link | Group Invite Link
*GroupApi* | [**joinGroupWithLink**](docs/Api/GroupApi.md#joingroupwithlink) | **POST** /group/join-with-link | Join group with link
*GroupApi* | [**leaveGroup**](docs/Api/GroupApi.md#leavegroup) | **POST** /group/leave | Leave group
*GroupApi* | [**promoteParticipantToAdmin**](docs/Api/GroupApi.md#promoteparticipanttoadmin) | **POST** /group/participants/promote | Promote participants to admin
*GroupApi* | [**rejectGroupParticipantRequest**](docs/Api/GroupApi.md#rejectgroupparticipantrequest) | **POST** /group/participant-requests/reject | Reject participant request to join group
*GroupApi* | [**removeParticipantFromGroup**](docs/Api/GroupApi.md#removeparticipantfromgroup) | **POST** /group/participants/remove | Remove participants from group
*GroupApi* | [**setGroupAnnounce**](docs/Api/GroupApi.md#setgroupannounce) | **POST** /group/announce | Set group announce mode
*GroupApi* | [**setGroupJoinApproval**](docs/Api/GroupApi.md#setgroupjoinapproval) | **POST** /group/join-approval | Set group join approval
*GroupApi* | [**setGroupLocked**](docs/Api/GroupApi.md#setgrouplocked) | **POST** /group/locked | Set group locked status
*GroupApi* | [**setGroupMemberAddMode**](docs/Api/GroupApi.md#setgroupmemberaddmode) | **POST** /group/member-add-mode | Set group member add mode
*GroupApi* | [**setGroupName**](docs/Api/GroupApi.md#setgroupname) | **POST** /group/name | Set group name
*GroupApi* | [**setGroupPhoto**](docs/Api/GroupApi.md#setgroupphoto) | **POST** /group/photo | Set group photo
*GroupApi* | [**setGroupTopic**](docs/Api/GroupApi.md#setgrouptopic) | **POST** /group/topic | Set group topic
*MessageApi* | [**deleteMessage**](docs/Api/MessageApi.md#deletemessage) | **POST** /message/{message_id}/delete | Delete Message
*MessageApi* | [**downloadMessageMedia**](docs/Api/MessageApi.md#downloadmessagemedia) | **GET** /message/{message_id}/download | Download media from message
*MessageApi* | [**forwardMessage**](docs/Api/MessageApi.md#forwardmessage) | **POST** /message/{message_id}/forward | Forward Message
*MessageApi* | [**markMessagePlayed**](docs/Api/MessageApi.md#markmessageplayed) | **POST** /message/{message_id}/played | Mark an audio message as played
*MessageApi* | [**pinMessage**](docs/Api/MessageApi.md#pinmessage) | **POST** /message/{message_id}/pin | Pin message
*MessageApi* | [**reactMessage**](docs/Api/MessageApi.md#reactmessage) | **POST** /message/{message_id}/reaction | Send reaction to message
*MessageApi* | [**readMessage**](docs/Api/MessageApi.md#readmessage) | **POST** /message/{message_id}/read | Mark as read message
*MessageApi* | [**revokeMessage**](docs/Api/MessageApi.md#revokemessage) | **POST** /message/{message_id}/revoke | Revoke Message
*MessageApi* | [**starMessage**](docs/Api/MessageApi.md#starmessage) | **POST** /message/{message_id}/star | Star message
*MessageApi* | [**unpinMessage**](docs/Api/MessageApi.md#unpinmessage) | **POST** /message/{message_id}/unpin | Unpin message
*MessageApi* | [**unstarMessage**](docs/Api/MessageApi.md#unstarmessage) | **POST** /message/{message_id}/unstar | Unstar message
*MessageApi* | [**updateMessage**](docs/Api/MessageApi.md#updatemessage) | **POST** /message/{message_id}/update | Edit message by message ID before 15 minutes
*MessageApi* | [**voteInPoll**](docs/Api/MessageApi.md#voteinpoll) | **POST** /message/{message_id}/poll-vote | Vote in a poll
*NewsletterApi* | [**createNewsletter**](docs/Api/NewsletterApi.md#createnewsletter) | **POST** /newsletter/create | Create newsletter
*NewsletterApi* | [**downloadNewsletterMessageMedia**](docs/Api/NewsletterApi.md#downloadnewslettermessagemedia) | **GET** /newsletter/messages/{server_id}/download | Download media from a newsletter message
*NewsletterApi* | [**followNewsletter**](docs/Api/NewsletterApi.md#follownewsletter) | **POST** /newsletter/follow | Follow newsletter
*NewsletterApi* | [**getNewsletterInfo**](docs/Api/NewsletterApi.md#getnewsletterinfo) | **GET** /newsletter/info | Get newsletter (channel) metadata
*NewsletterApi* | [**getNewsletterMessageUpdates**](docs/Api/NewsletterApi.md#getnewslettermessageupdates) | **GET** /newsletter/message-updates | Get newsletter message counters
*NewsletterApi* | [**getNewsletterMessages**](docs/Api/NewsletterApi.md#getnewslettermessages) | **GET** /newsletter/messages | Get latest newsletter (channel) messages
*NewsletterApi* | [**listNewsletterLiveUpdates**](docs/Api/NewsletterApi.md#listnewsletterliveupdates) | **GET** /newsletter/live-updates | List newsletter live-update subscriptions
*NewsletterApi* | [**muteNewsletter**](docs/Api/NewsletterApi.md#mutenewsletter) | **POST** /newsletter/mute | Mute newsletter
*NewsletterApi* | [**searchNewsletterDirectory**](docs/Api/NewsletterApi.md#searchnewsletterdirectory) | **GET** /newsletter/directory | Browse or search the public channel directory
*NewsletterApi* | [**subscribeNewsletterLiveUpdates**](docs/Api/NewsletterApi.md#subscribenewsletterliveupdates) | **POST** /newsletter/live-updates | Subscribe to newsletter live updates
*NewsletterApi* | [**unfollowNewsletter**](docs/Api/NewsletterApi.md#unfollownewsletter) | **POST** /newsletter/unfollow | Unfollow newsletter
*NewsletterApi* | [**unmuteNewsletter**](docs/Api/NewsletterApi.md#unmutenewsletter) | **POST** /newsletter/unmute | Unmute newsletter
*NewsletterApi* | [**unsubscribeNewsletterLiveUpdates**](docs/Api/NewsletterApi.md#unsubscribenewsletterliveupdates) | **DELETE** /newsletter/live-updates | Stop renewing newsletter live updates
*SendApi* | [**cancelBlast**](docs/Api/SendApi.md#cancelblast) | **POST** /send/blasts/{id}/cancel | Cancel a Blast
*SendApi* | [**cancelScheduledSend**](docs/Api/SendApi.md#cancelscheduledsend) | **POST** /send/schedules/{schedule_id}/cancel | Cancel a scheduled send
*SendApi* | [**createBlast**](docs/Api/SendApi.md#createblast) | **POST** /send/blasts | Create a Blast
*SendApi* | [**getBlast**](docs/Api/SendApi.md#getblast) | **GET** /send/blasts/{id} | Get a Blast
*SendApi* | [**getScheduledSend**](docs/Api/SendApi.md#getscheduledsend) | **GET** /send/schedules/{schedule_id} | Get a scheduled send
*SendApi* | [**listBlastRecipients**](docs/Api/SendApi.md#listblastrecipients) | **GET** /send/blasts/{id}/recipients | List Blast recipients
*SendApi* | [**listBlasts**](docs/Api/SendApi.md#listblasts) | **GET** /send/blasts | List Blasts
*SendApi* | [**listScheduledSends**](docs/Api/SendApi.md#listscheduledsends) | **GET** /send/schedules | List scheduled sends
*SendApi* | [**pauseBlast**](docs/Api/SendApi.md#pauseblast) | **POST** /send/blasts/{id}/pause | Pause a Blast
*SendApi* | [**pauseScheduledSend**](docs/Api/SendApi.md#pausescheduledsend) | **POST** /send/schedules/{schedule_id}/pause | Pause a scheduled send
*SendApi* | [**previewBlast**](docs/Api/SendApi.md#previewblast) | **POST** /send/blasts/preview | Preview a Blast
*SendApi* | [**resumeBlast**](docs/Api/SendApi.md#resumeblast) | **POST** /send/blasts/{id}/resume | Resume a Blast
*SendApi* | [**resumeScheduledSend**](docs/Api/SendApi.md#resumescheduledsend) | **POST** /send/schedules/{schedule_id}/resume | Resume a paused scheduled send
*SendApi* | [**sendAudio**](docs/Api/SendApi.md#sendaudio) | **POST** /send/audio | Send Audio
*SendApi* | [**sendChatPresence**](docs/Api/SendApi.md#sendchatpresence) | **POST** /send/chat-presence | Send chat presence (typing indicator)
*SendApi* | [**sendContact**](docs/Api/SendApi.md#sendcontact) | **POST** /send/contact | Send Contact
*SendApi* | [**sendFile**](docs/Api/SendApi.md#sendfile) | **POST** /send/file | Send File
*SendApi* | [**sendImage**](docs/Api/SendApi.md#sendimage) | **POST** /send/image | Send Image
*SendApi* | [**sendInteractive**](docs/Api/SendApi.md#sendinteractive) | **POST** /send/interactive | Send an experimental interactive message
*SendApi* | [**sendInteractiveReply**](docs/Api/SendApi.md#sendinteractivereply) | **POST** /send/interactive-reply | Answer a received list, buttons, template or native-flow message (experimental)
*SendApi* | [**sendLink**](docs/Api/SendApi.md#sendlink) | **POST** /send/link | Send Link
*SendApi* | [**sendLocation**](docs/Api/SendApi.md#sendlocation) | **POST** /send/location | Send Location
*SendApi* | [**sendMessage**](docs/Api/SendApi.md#sendmessage) | **POST** /send/message | Send Message
*SendApi* | [**sendPoll**](docs/Api/SendApi.md#sendpoll) | **POST** /send/poll | Create a poll
*SendApi* | [**sendPresence**](docs/Api/SendApi.md#sendpresence) | **POST** /send/presence | Send presence status
*SendApi* | [**sendSticker**](docs/Api/SendApi.md#sendsticker) | **POST** /send/sticker | Send Sticker
*SendApi* | [**sendVideo**](docs/Api/SendApi.md#sendvideo) | **POST** /send/video | Send Video
*UserApi* | [**userAvatar**](docs/Api/UserApi.md#useravatar) | **GET** /user/avatar | User Avatar
*UserApi* | [**userBlock**](docs/Api/UserApi.md#userblock) | **POST** /user/block | Block a user
*UserApi* | [**userBusinessProfile**](docs/Api/UserApi.md#userbusinessprofile) | **GET** /user/business-profile | Get Business Profile Information
*UserApi* | [**userChangeAbout**](docs/Api/UserApi.md#userchangeabout) | **POST** /user/about | Update profile About
*UserApi* | [**userChangeAvatar**](docs/Api/UserApi.md#userchangeavatar) | **POST** /user/avatar | User Change Avatar
*UserApi* | [**userChangePrivacy**](docs/Api/UserApi.md#userchangeprivacy) | **POST** /user/my/privacy | Change a privacy setting
*UserApi* | [**userChangePushName**](docs/Api/UserApi.md#userchangepushname) | **POST** /user/pushname | User Change Push Name
*UserApi* | [**userCheck**](docs/Api/UserApi.md#usercheck) | **GET** /user/check | Check if user is on WhatsApp
*UserApi* | [**userInfo**](docs/Api/UserApi.md#userinfo) | **GET** /user/info | User Info
*UserApi* | [**userLid**](docs/Api/UserApi.md#userlid) | **GET** /user/lid | Look up a contact&#39;s LID and phone number
*UserApi* | [**userMyBlocklist**](docs/Api/UserApi.md#usermyblocklist) | **GET** /user/my/blocklist | Get the account&#39;s block list
*UserApi* | [**userMyContacts**](docs/Api/UserApi.md#usermycontacts) | **GET** /user/my/contacts | List contacts
*UserApi* | [**userMyContactsDetailed**](docs/Api/UserApi.md#usermycontactsdetailed) | **GET** /user/my/contacts/detailed | Get list of user contacts with every contact name separate
*UserApi* | [**userMyGroups**](docs/Api/UserApi.md#usermygroups) | **GET** /user/my/groups | List joined groups
*UserApi* | [**userMyNewsletter**](docs/Api/UserApi.md#usermynewsletter) | **GET** /user/my/newsletters | List followed newsletters
*UserApi* | [**userMyPrivacy**](docs/Api/UserApi.md#usermyprivacy) | **GET** /user/my/privacy | User My Privacy Setting
*UserApi* | [**userRemoveAvatar**](docs/Api/UserApi.md#userremoveavatar) | **DELETE** /user/avatar | Remove profile photo
*UserApi* | [**userSubscribePresence**](docs/Api/UserApi.md#usersubscribepresence) | **POST** /user/presence/subscribe | Subscribe to contact presence
*UserApi* | [**userUnblock**](docs/Api/UserApi.md#userunblock) | **POST** /user/unblock | Unblock a user

## Models

- [AddDeviceRequest](docs/Model/AddDeviceRequest.md)
- [AnswerVoiceCallRequest](docs/Model/AnswerVoiceCallRequest.md)
- [AppInfo200Response](docs/Model/AppInfo200Response.md)
- [AppInfo200ResponseResults](docs/Model/AppInfo200ResponseResults.md)
- [AppInfo200ResponseResultsVoip](docs/Model/AppInfo200ResponseResultsVoip.md)
- [AppMetrics200Response](docs/Model/AppMetrics200Response.md)
- [AppMetrics200ResponseResults](docs/Model/AppMetrics200ResponseResults.md)
- [AppMetrics200ResponseResultsDevices](docs/Model/AppMetrics200ResponseResultsDevices.md)
- [AppMetrics200ResponseResultsSystem](docs/Model/AppMetrics200ResponseResultsSystem.md)
- [AppMetrics200ResponseResultsSystemFilesystem](docs/Model/AppMetrics200ResponseResultsSystemFilesystem.md)
- [AppMetrics200ResponseResultsSystemFoldersValue](docs/Model/AppMetrics200ResponseResultsSystemFoldersValue.md)
- [AppMetrics200ResponseResultsSystemMemory](docs/Model/AppMetrics200ResponseResultsSystemMemory.md)
- [ApproveGroupParticipantRequestRequest](docs/Model/ApproveGroupParticipantRequestRequest.md)
- [ArchiveChatRequest](docs/Model/ArchiveChatRequest.md)
- [ArchiveChatResponse](docs/Model/ArchiveChatResponse.md)
- [ArchiveChatResponseResults](docs/Model/ArchiveChatResponseResults.md)
- [BlastConflictError](docs/Model/BlastConflictError.md)
- [BlastListResponse](docs/Model/BlastListResponse.md)
- [BlastListResponseAllOfResults](docs/Model/BlastListResponseAllOfResults.md)
- [BlastPagination](docs/Model/BlastPagination.md)
- [BlastPreview](docs/Model/BlastPreview.md)
- [BlastPreviewErrorsInner](docs/Model/BlastPreviewErrorsInner.md)
- [BlastPreviewPreviewsInner](docs/Model/BlastPreviewPreviewsInner.md)
- [BlastPreviewResponse](docs/Model/BlastPreviewResponse.md)
- [BlastRecipient](docs/Model/BlastRecipient.md)
- [BlastRecipientListResponse](docs/Model/BlastRecipientListResponse.md)
- [BlastRecipientListResponseAllOfResults](docs/Model/BlastRecipientListResponseAllOfResults.md)
- [BlastRecipientStatus](docs/Model/BlastRecipientStatus.md)
- [BlastStatus](docs/Model/BlastStatus.md)
- [BlastSuccess](docs/Model/BlastSuccess.md)
- [BlastSummary](docs/Model/BlastSummary.md)
- [BlastSummaryResponse](docs/Model/BlastSummaryResponse.md)
- [BlastValidationError](docs/Model/BlastValidationError.md)
- [BlockRequest](docs/Model/BlockRequest.md)
- [BlocklistItem](docs/Model/BlocklistItem.md)
- [BlocklistResponse](docs/Model/BlocklistResponse.md)
- [BlocklistResponseResults](docs/Model/BlocklistResponseResults.md)
- [BusinessProfileResponse](docs/Model/BusinessProfileResponse.md)
- [BusinessProfileResponseResults](docs/Model/BusinessProfileResponseResults.md)
- [BusinessProfileResponseResultsBusinessHoursInner](docs/Model/BusinessProfileResponseResultsBusinessHoursInner.md)
- [BusinessProfileResponseResultsCategoriesInner](docs/Model/BusinessProfileResponseResultsCategoriesInner.md)
- [CallLog](docs/Model/CallLog.md)
- [CallLogCallMetadata](docs/Model/CallLogCallMetadata.md)
- [CallLogListResponse](docs/Model/CallLogListResponse.md)
- [CallLogListResponseResults](docs/Model/CallLogListResponseResults.md)
- [CallMediaCommand](docs/Model/CallMediaCommand.md)
- [Chat](docs/Model/Chat.md)
- [ChatListResponse](docs/Model/ChatListResponse.md)
- [ChatListResponseResults](docs/Model/ChatListResponseResults.md)
- [ChatMessage](docs/Model/ChatMessage.md)
- [ChatMessagesResponse](docs/Model/ChatMessagesResponse.md)
- [ChatMessagesResponseResults](docs/Model/ChatMessagesResponseResults.md)
- [ChatReaction](docs/Model/ChatReaction.md)
- [ChatwootDeleteDeviceConfig200Response](docs/Model/ChatwootDeleteDeviceConfig200Response.md)
- [ChatwootDeleteDeviceConfig200ResponseResults](docs/Model/ChatwootDeleteDeviceConfig200ResponseResults.md)
- [ChatwootDeviceConfig](docs/Model/ChatwootDeviceConfig.md)
- [ChatwootGetDeviceConfig200Response](docs/Model/ChatwootGetDeviceConfig200Response.md)
- [ChatwootListConfigs200Response](docs/Model/ChatwootListConfigs200Response.md)
- [ChatwootListConfigs200ResponseResults](docs/Model/ChatwootListConfigs200ResponseResults.md)
- [ChatwootSyncHistory409Response](docs/Model/ChatwootSyncHistory409Response.md)
- [ChatwootSyncHistory409ResponseResults](docs/Model/ChatwootSyncHistory409ResponseResults.md)
- [ChatwootSyncHistoryRequest](docs/Model/ChatwootSyncHistoryRequest.md)
- [ChatwootSyncResponse](docs/Model/ChatwootSyncResponse.md)
- [ChatwootSyncResponseResults](docs/Model/ChatwootSyncResponseResults.md)
- [ChatwootSyncStatusResponse](docs/Model/ChatwootSyncStatusResponse.md)
- [ChatwootSyncStatusResponseResults](docs/Model/ChatwootSyncStatusResponseResults.md)
- [ChatwootUpsertDeviceConfig200Response](docs/Model/ChatwootUpsertDeviceConfig200Response.md)
- [ChatwootUpsertDeviceConfigRequest](docs/Model/ChatwootUpsertDeviceConfigRequest.md)
- [CheckDeviceProxy200Response](docs/Model/CheckDeviceProxy200Response.md)
- [CheckDeviceProxy200ResponseResults](docs/Model/CheckDeviceProxy200ResponseResults.md)
- [CheckDeviceProxyRequest](docs/Model/CheckDeviceProxyRequest.md)
- [CreateGroupRequest](docs/Model/CreateGroupRequest.md)
- [CreateGroupResponse](docs/Model/CreateGroupResponse.md)
- [CreateGroupResponseResults](docs/Model/CreateGroupResponseResults.md)
- [CreateLabelRequest](docs/Model/CreateLabelRequest.md)
- [CreateNewsletterRequest](docs/Model/CreateNewsletterRequest.md)
- [DeleteMessageRequest](docs/Model/DeleteMessageRequest.md)
- [DeviceAddResponse](docs/Model/DeviceAddResponse.md)
- [DeviceAddResponseResults](docs/Model/DeviceAddResponseResults.md)
- [DeviceApiKeyRequest](docs/Model/DeviceApiKeyRequest.md)
- [DeviceInfo](docs/Model/DeviceInfo.md)
- [DeviceInfoResponse](docs/Model/DeviceInfoResponse.md)
- [DeviceListResponse](docs/Model/DeviceListResponse.md)
- [DeviceListResponseResults](docs/Model/DeviceListResponseResults.md)
- [DeviceLoginResponse](docs/Model/DeviceLoginResponse.md)
- [DeviceLoginResponseResults](docs/Model/DeviceLoginResponseResults.md)
- [DeviceLoginWithCodeResponse](docs/Model/DeviceLoginWithCodeResponse.md)
- [DeviceLoginWithCodeResponseResults](docs/Model/DeviceLoginWithCodeResponseResults.md)
- [DeviceProxySettings](docs/Model/DeviceProxySettings.md)
- [DeviceStatusResponse](docs/Model/DeviceStatusResponse.md)
- [DeviceStatusResponseResults](docs/Model/DeviceStatusResponseResults.md)
- [DeviceWebhookResponse](docs/Model/DeviceWebhookResponse.md)
- [DeviceWebhookResponseResults](docs/Model/DeviceWebhookResponseResults.md)
- [DownloadMessageMedia200Response](docs/Model/DownloadMessageMedia200Response.md)
- [DownloadMessageMedia200ResponseResults](docs/Model/DownloadMessageMedia200ResponseResults.md)
- [ErrorBadRequest](docs/Model/ErrorBadRequest.md)
- [ErrorConflict](docs/Model/ErrorConflict.md)
- [ErrorForbidden](docs/Model/ErrorForbidden.md)
- [ErrorInternalServer](docs/Model/ErrorInternalServer.md)
- [ErrorNotFound](docs/Model/ErrorNotFound.md)
- [ErrorSendLimited](docs/Model/ErrorSendLimited.md)
- [ErrorSendLimitedResults](docs/Model/ErrorSendLimitedResults.md)
- [ErrorUnauthorized](docs/Model/ErrorUnauthorized.md)
- [FollowNewsletterRequest](docs/Model/FollowNewsletterRequest.md)
- [ForwardMessageRequest](docs/Model/ForwardMessageRequest.md)
- [GenerateDeviceApiKey200Response](docs/Model/GenerateDeviceApiKey200Response.md)
- [GenerateDeviceApiKey200ResponseResults](docs/Model/GenerateDeviceApiKey200ResponseResults.md)
- [GenericResponse](docs/Model/GenericResponse.md)
- [GetDeviceProxy200Response](docs/Model/GetDeviceProxy200Response.md)
- [GetGroupInviteLinkResponse](docs/Model/GetGroupInviteLinkResponse.md)
- [GetGroupInviteLinkResponseResults](docs/Model/GetGroupInviteLinkResponseResults.md)
- [GroupInfoFromLinkResponse](docs/Model/GroupInfoFromLinkResponse.md)
- [GroupInfoFromLinkResponseResults](docs/Model/GroupInfoFromLinkResponseResults.md)
- [GroupInfoResponse](docs/Model/GroupInfoResponse.md)
- [GroupInfoResponseResults](docs/Model/GroupInfoResponseResults.md)
- [GroupParticipantItem](docs/Model/GroupParticipantItem.md)
- [GroupParticipantRequestItem](docs/Model/GroupParticipantRequestItem.md)
- [GroupParticipantRequestListResponse](docs/Model/GroupParticipantRequestListResponse.md)
- [GroupParticipantRequestListResponseResults](docs/Model/GroupParticipantRequestListResponseResults.md)
- [GroupParticipantsResponse](docs/Model/GroupParticipantsResponse.md)
- [GroupParticipantsResult](docs/Model/GroupParticipantsResult.md)
- [HangupVoiceCallRequest](docs/Model/HangupVoiceCallRequest.md)
- [InteractiveCarouselCard](docs/Model/InteractiveCarouselCard.md)
- [InteractiveNativeFlowButton](docs/Model/InteractiveNativeFlowButton.md)
- [InteractiveSendRequest](docs/Model/InteractiveSendRequest.md)
- [JoinGroupWithLinkRequest](docs/Model/JoinGroupWithLinkRequest.md)
- [Label](docs/Model/Label.md)
- [LabelChatRequest](docs/Model/LabelChatRequest.md)
- [LabelChatResponse](docs/Model/LabelChatResponse.md)
- [LabelChatResponseResults](docs/Model/LabelChatResponseResults.md)
- [LabelListResponse](docs/Model/LabelListResponse.md)
- [LabelListResponseResults](docs/Model/LabelListResponseResults.md)
- [LabelResponse](docs/Model/LabelResponse.md)
- [LeaveGroupRequest](docs/Model/LeaveGroupRequest.md)
- [LoginDeviceWithCodeRequest](docs/Model/LoginDeviceWithCodeRequest.md)
- [ManageParticipantRequest](docs/Model/ManageParticipantRequest.md)
- [ManageParticipantResponse](docs/Model/ManageParticipantResponse.md)
- [ManageParticipantResponseResultsInner](docs/Model/ManageParticipantResponseResultsInner.md)
- [MarkChatAsReadRequest](docs/Model/MarkChatAsReadRequest.md)
- [MarkChatAsReadResponse](docs/Model/MarkChatAsReadResponse.md)
- [MarkChatAsReadResponseResults](docs/Model/MarkChatAsReadResponseResults.md)
- [MarkMessagePlayedRequest](docs/Model/MarkMessagePlayedRequest.md)
- [MuteChatRequest](docs/Model/MuteChatRequest.md)
- [MuteChatResponse](docs/Model/MuteChatResponse.md)
- [MuteChatResponseResults](docs/Model/MuteChatResponseResults.md)
- [MyBlocklistResponse](docs/Model/MyBlocklistResponse.md)
- [MyBlocklistResponseResults](docs/Model/MyBlocklistResponseResults.md)
- [MyListContacts](docs/Model/MyListContacts.md)
- [MyListContactsDetailed](docs/Model/MyListContactsDetailed.md)
- [MyListContactsDetailedResponse](docs/Model/MyListContactsDetailedResponse.md)
- [MyListContactsDetailedResponseResults](docs/Model/MyListContactsDetailedResponseResults.md)
- [MyListContactsResponse](docs/Model/MyListContactsResponse.md)
- [MyListContactsResponseResults](docs/Model/MyListContactsResponseResults.md)
- [Newsletter](docs/Model/Newsletter.md)
- [NewsletterDirectoryResponse](docs/Model/NewsletterDirectoryResponse.md)
- [NewsletterDirectoryResponseResults](docs/Model/NewsletterDirectoryResponseResults.md)
- [NewsletterInfoResponse](docs/Model/NewsletterInfoResponse.md)
- [NewsletterLiveUpdatesListResponse](docs/Model/NewsletterLiveUpdatesListResponse.md)
- [NewsletterLiveUpdatesListResponseResults](docs/Model/NewsletterLiveUpdatesListResponseResults.md)
- [NewsletterLiveUpdatesResponse](docs/Model/NewsletterLiveUpdatesResponse.md)
- [NewsletterLiveUpdatesSubscription](docs/Model/NewsletterLiveUpdatesSubscription.md)
- [NewsletterMediaDownloadResponse](docs/Model/NewsletterMediaDownloadResponse.md)
- [NewsletterMediaDownloadResponseResults](docs/Model/NewsletterMediaDownloadResponseResults.md)
- [NewsletterMessage](docs/Model/NewsletterMessage.md)
- [NewsletterMessageUpdatesResponse](docs/Model/NewsletterMessageUpdatesResponse.md)
- [NewsletterMessageUpdatesResponseResults](docs/Model/NewsletterMessageUpdatesResponseResults.md)
- [NewsletterMessagesResponse](docs/Model/NewsletterMessagesResponse.md)
- [NewsletterMessagesResponseResults](docs/Model/NewsletterMessagesResponseResults.md)
- [NewsletterResponse](docs/Model/NewsletterResponse.md)
- [NewsletterResponseResults](docs/Model/NewsletterResponseResults.md)
- [NewsletterState](docs/Model/NewsletterState.md)
- [NewsletterThreadMetadata](docs/Model/NewsletterThreadMetadata.md)
- [NewsletterThreadMetadataDescription](docs/Model/NewsletterThreadMetadataDescription.md)
- [NewsletterThreadMetadataName](docs/Model/NewsletterThreadMetadataName.md)
- [NewsletterThreadMetadataPicture](docs/Model/NewsletterThreadMetadataPicture.md)
- [NewsletterThreadMetadataPreview](docs/Model/NewsletterThreadMetadataPreview.md)
- [NewsletterThreadMetadataSettings](docs/Model/NewsletterThreadMetadataSettings.md)
- [NewsletterThreadMetadataSettingsReactionCodes](docs/Model/NewsletterThreadMetadataSettingsReactionCodes.md)
- [NewsletterViewerMetadata](docs/Model/NewsletterViewerMetadata.md)
- [OffsetPagination](docs/Model/OffsetPagination.md)
- [ParticipantAddRequest](docs/Model/ParticipantAddRequest.md)
- [PasskeyStatusResponse](docs/Model/PasskeyStatusResponse.md)
- [PasskeyStatusResponseResults](docs/Model/PasskeyStatusResponseResults.md)
- [PasskeyStatusResponseResultsChallenge](docs/Model/PasskeyStatusResponseResultsChallenge.md)
- [PasskeyStatusResponseResultsChallengeAllowCredentialsInner](docs/Model/PasskeyStatusResponseResultsChallengeAllowCredentialsInner.md)
- [PinChatRequest](docs/Model/PinChatRequest.md)
- [PinChatResponse](docs/Model/PinChatResponse.md)
- [PinChatResponseResults](docs/Model/PinChatResponseResults.md)
- [PinMessageRequest](docs/Model/PinMessageRequest.md)
- [PollVoteResponse](docs/Model/PollVoteResponse.md)
- [PollVoteResponseResults](docs/Model/PollVoteResponseResults.md)
- [ReactMessageRequest](docs/Model/ReactMessageRequest.md)
- [ReadMessageRequest](docs/Model/ReadMessageRequest.md)
- [RejectCall504Response](docs/Model/RejectCall504Response.md)
- [RejectCallRequest](docs/Model/RejectCallRequest.md)
- [RejectGroupParticipantRequestRequest](docs/Model/RejectGroupParticipantRequestRequest.md)
- [RequestChatHistoryRequest](docs/Model/RequestChatHistoryRequest.md)
- [RequestChatHistoryResponse](docs/Model/RequestChatHistoryResponse.md)
- [RequestChatHistoryResponseResults](docs/Model/RequestChatHistoryResponseResults.md)
- [RevokeDeviceApiKey200Response](docs/Model/RevokeDeviceApiKey200Response.md)
- [RevokeDeviceApiKey200ResponseResults](docs/Model/RevokeDeviceApiKey200ResponseResults.md)
- [RevokeMessageRequest](docs/Model/RevokeMessageRequest.md)
- [Schedule](docs/Model/Schedule.md)
- [ScheduleListResponse](docs/Model/ScheduleListResponse.md)
- [ScheduleListResponseResults](docs/Model/ScheduleListResponseResults.md)
- [ScheduleOptions](docs/Model/ScheduleOptions.md)
- [ScheduleResponse](docs/Model/ScheduleResponse.md)
- [SendChatPresenceRequest](docs/Model/SendChatPresenceRequest.md)
- [SendContactRequest](docs/Model/SendContactRequest.md)
- [SendInteractiveReplyRequest](docs/Model/SendInteractiveReplyRequest.md)
- [SendLinkRequest](docs/Model/SendLinkRequest.md)
- [SendLocationRequest](docs/Model/SendLocationRequest.md)
- [SendMessageRequest](docs/Model/SendMessageRequest.md)
- [SendPollRequest](docs/Model/SendPollRequest.md)
- [SendPresenceRequest](docs/Model/SendPresenceRequest.md)
- [SendResponse](docs/Model/SendResponse.md)
- [SendResponseResults](docs/Model/SendResponseResults.md)
- [SetDeviceProxy200Response](docs/Model/SetDeviceProxy200Response.md)
- [SetDeviceProxyRequest](docs/Model/SetDeviceProxyRequest.md)
- [SetDisappearingTimerRequest](docs/Model/SetDisappearingTimerRequest.md)
- [SetDisappearingTimerResponse](docs/Model/SetDisappearingTimerResponse.md)
- [SetDisappearingTimerResponseResults](docs/Model/SetDisappearingTimerResponseResults.md)
- [SetGroupAnnounceRequest](docs/Model/SetGroupAnnounceRequest.md)
- [SetGroupJoinApprovalRequest](docs/Model/SetGroupJoinApprovalRequest.md)
- [SetGroupLockedRequest](docs/Model/SetGroupLockedRequest.md)
- [SetGroupMemberAddModeRequest](docs/Model/SetGroupMemberAddModeRequest.md)
- [SetGroupNameRequest](docs/Model/SetGroupNameRequest.md)
- [SetGroupPhotoResponse](docs/Model/SetGroupPhotoResponse.md)
- [SetGroupPhotoResponseResults](docs/Model/SetGroupPhotoResponseResults.md)
- [SetGroupTopicRequest](docs/Model/SetGroupTopicRequest.md)
- [StarMessageRequest](docs/Model/StarMessageRequest.md)
- [StartVoiceCallRequest](docs/Model/StartVoiceCallRequest.md)
- [UnfollowNewsletterRequest](docs/Model/UnfollowNewsletterRequest.md)
- [UpdateDeviceWebhookRequest](docs/Model/UpdateDeviceWebhookRequest.md)
- [UpdateLabelRequest](docs/Model/UpdateLabelRequest.md)
- [UpdateMessageRequest](docs/Model/UpdateMessageRequest.md)
- [UserAvatarResponse](docs/Model/UserAvatarResponse.md)
- [UserAvatarResponseResults](docs/Model/UserAvatarResponseResults.md)
- [UserChangeAboutRequest](docs/Model/UserChangeAboutRequest.md)
- [UserChangePrivacyRequest](docs/Model/UserChangePrivacyRequest.md)
- [UserChangePushNameRequest](docs/Model/UserChangePushNameRequest.md)
- [UserCheck503Response](docs/Model/UserCheck503Response.md)
- [UserCheckResponse](docs/Model/UserCheckResponse.md)
- [UserCheckResponseResults](docs/Model/UserCheckResponseResults.md)
- [UserGroupResponse](docs/Model/UserGroupResponse.md)
- [UserGroupResponseResults](docs/Model/UserGroupResponseResults.md)
- [UserInfoResponse](docs/Model/UserInfoResponse.md)
- [UserInfoResponseResults](docs/Model/UserInfoResponseResults.md)
- [UserInfoResponseResultsDataInner](docs/Model/UserInfoResponseResultsDataInner.md)
- [UserInfoResponseResultsDataInnerDevicesInner](docs/Model/UserInfoResponseResultsDataInnerDevicesInner.md)
- [UserLIDResponse](docs/Model/UserLIDResponse.md)
- [UserLIDResponseResults](docs/Model/UserLIDResponseResults.md)
- [UserMyGroupItem](docs/Model/UserMyGroupItem.md)
- [UserPrivacyResponse](docs/Model/UserPrivacyResponse.md)
- [UserPrivacyResponseResults](docs/Model/UserPrivacyResponseResults.md)
- [UserSubscribePresence200Response](docs/Model/UserSubscribePresence200Response.md)
- [UserSubscribePresence200ResponseResults](docs/Model/UserSubscribePresence200ResponseResults.md)
- [UserSubscribePresenceRequest](docs/Model/UserSubscribePresenceRequest.md)
- [VoiceCallDetails](docs/Model/VoiceCallDetails.md)
- [VoiceCallDetailsMedia](docs/Model/VoiceCallDetailsMedia.md)
- [VoiceCallResponse](docs/Model/VoiceCallResponse.md)
- [VoiceCallResponseResults](docs/Model/VoiceCallResponseResults.md)
- [VoteInPollRequest](docs/Model/VoteInPollRequest.md)
- [WebAuthnAssertion](docs/Model/WebAuthnAssertion.md)
- [WebAuthnAssertionResponse](docs/Model/WebAuthnAssertionResponse.md)

## Authorization

Authentication schemes defined for the API:
### basicAuth

- **Type**: HTTP basic authentication

### deviceBearer

- **Type**: Bearer authentication (Device API key)

## Tests

To run the tests, use:

```bash
composer install
vendor/bin/phpunit
```

## Author



## About this package

This PHP package is automatically generated by the [OpenAPI Generator](https://openapi-generator.tech) project:

- API version: `10.11.0`
    - Generator version: `7.27.0`
- Build package: `org.openapitools.codegen.languages.PhpClientCodegen`
