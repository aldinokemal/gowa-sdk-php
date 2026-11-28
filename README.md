# GOWA PHP SDK

This API is used for sending whatsapp via API.

Device scoping:
- Send `X-Device-Id` on all device-scoped REST calls.
- WebSocket: connect to `/ws?device_id=<id>`.



## Installation & Usage

### Requirements

PHP 8.1 and later.

### Composer

Install the SDK with [Composer](https://getcomposer.org/). Use the SDK version that matches your GOWA server release.

```bash
composer require aldinokemal/gowa-sdk-php
```

The Composer package moved from `aldinokemal/sdk-php-whatsapp-web-multidevice`. The PHP namespace remains `SdkWhatsappWebMultiDevice`. Remove the old package requirement and any custom repository for it when migrating. Use named arguments for media send methods if your code used positional arguments with the old development package. New API options changed the generated argument order.

### npm

Projects that distribute dependencies through npm can install the PHP source package and use Composer to install its PHP runtime dependencies.

```bash
npm install @aldinokemal2104/gowa-sdk-php
composer --working-dir=node_modules/@aldinokemal2104/gowa-sdk-php install --no-dev
```

Load `node_modules/@aldinokemal2104/gowa-sdk-php/vendor/autoload.php` from PHP. For JavaScript and TypeScript, install [`@aldinokemal2104/gowa-sdk-node`](https://www.npmjs.com/package/@aldinokemal2104/gowa-sdk-node).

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


$apiInstance = new SdkWhatsappWebMultiDevice\Api\AppApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->appDevices();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AppApi->appDevices: ', $e->getMessage(), PHP_EOL;
}

```

## Releasing

The [Release PHP SDK workflow](.github/workflows/release.yml) regenerates the Composer package from the OpenAPI file in a published GOWA tag. It verifies the source commit, lints PHP, installs the runtime dependencies, and checks generated requests locally. The SDK's Git tag matches the GOWA tag. Packagist reads the version from that tag.

The GitHub workflow needs permission to update the default branch and create tags. To enable automatic indexing, set both `PACKAGIST_USERNAME` and `PACKAGIST_API_TOKEN` in the SDK repository's Actions secrets using a Packagist maintainer account. If automatic indexing fails, rerun the same tag to retry. With both secrets unset, the workflow creates the Git tag and a maintainer can select **Update** on the [Packagist package page](https://packagist.org/packages/aldinokemal/gowa-sdk-php) to index it.

To authorize npm publication, add a GitHub Actions [trusted publisher](https://docs.npmjs.com/trusted-publishers/) for `@aldinokemal2104/gowa-sdk-php` with owner `aldinokemal`, repository `gowa-sdk-php`, and workflow `release.yml`. Enable direct publishing. If the npm package must exist before you can configure its trusted publisher, download the `npm-tarball` artifact from a successful validation run. Publish it once from a maintainer's local npm session with `npm publish ./gowa-sdk-php.tgz --access public`, then configure trusted publishing for subsequent versions.

Pull requests that change the release files validate against the latest stable GOWA release. To validate a specific tag and build the tarball, start **Release PHP SDK** from **Actions**, enter a published GOWA tag, and leave publishing disabled. Run it on the default branch with publishing enabled to backfill a version in both registries. When a Composer tag already exists, the npm build uses its verified source files.

The old [Packagist listing](https://packagist.org/packages/aldinokemal/sdk-php-whatsapp-web-multidevice) points to a development branch. The last development snapshot under that package name is [commit `d8689d1`](https://github.com/aldinokemal/gowa-sdk-php/commit/d8689d19649f5ce3de086ef70c5a2c305e6c58dd).

## API Endpoints

All URIs are relative to *http://localhost:3000*

Class | Method | HTTP request | Description
------------ | ------------- | ------------- | -------------
*AppApi* | [**appDevices**](docs/Api/AppApi.md#appdevices) | **GET** /app/devices | Get list connected devices
*AppApi* | [**appInfo**](docs/Api/AppApi.md#appinfo) | **GET** /app/info | Get server metadata
*AppApi* | [**appLogin**](docs/Api/AppApi.md#applogin) | **GET** /app/login | Login to whatsapp server
*AppApi* | [**appLoginWithCode**](docs/Api/AppApi.md#apploginwithcode) | **GET** /app/login-with-code | Login with pairing code
*AppApi* | [**appLogout**](docs/Api/AppApi.md#applogout) | **GET** /app/logout | Logout the active device (keeps the device slot)
*AppApi* | [**appMetrics**](docs/Api/AppApi.md#appmetrics) | **GET** /app/metrics | Get server health metrics
*AppApi* | [**appPasskeyConfirm**](docs/Api/AppApi.md#apppasskeyconfirm) | **POST** /app/passkey/confirm | Confirm the passkey pairing code
*AppApi* | [**appPasskeyResponse**](docs/Api/AppApi.md#apppasskeyresponse) | **POST** /app/passkey/response | Submit the WebAuthn assertion for passkey pairing
*AppApi* | [**appPasskeyStatus**](docs/Api/AppApi.md#apppasskeystatus) | **GET** /app/passkey | Get pending passkey pairing state
*AppApi* | [**appReconnect**](docs/Api/AppApi.md#appreconnect) | **GET** /app/reconnect | Reconnecting to whatsapp server
*AppApi* | [**appStatus**](docs/Api/AppApi.md#appstatus) | **GET** /app/status | Get connection status
*AppApi* | [**health**](docs/Api/AppApi.md#health) | **GET** /health | Health check
*CallApi* | [**listCallLogs**](docs/Api/CallApi.md#listcalllogs) | **GET** /call/logs | Get list of call logs
*CallApi* | [**rejectCall**](docs/Api/CallApi.md#rejectcall) | **POST** /call/reject | Reject an incoming call
*ChatApi* | [**archiveChat**](docs/Api/ChatApi.md#archivechat) | **POST** /chat/{chat_jid}/archive | Archive or unarchive a chat
*ChatApi* | [**getChatMessages**](docs/Api/ChatApi.md#getchatmessages) | **GET** /chat/{chat_jid}/messages | Get messages from a specific chat
*ChatApi* | [**listChats**](docs/Api/ChatApi.md#listchats) | **GET** /chats | Get list of chats
*ChatApi* | [**pinChat**](docs/Api/ChatApi.md#pinchat) | **POST** /chat/{chat_jid}/pin | Pin or unpin a chat
*ChatApi* | [**requestChatHistory**](docs/Api/ChatApi.md#requestchathistory) | **POST** /chat/{chat_jid}/history | Request older chat history from the phone
*ChatApi* | [**setDisappearingTimer**](docs/Api/ChatApi.md#setdisappearingtimer) | **POST** /chat/{chat_jid}/disappearing | Set disappearing messages timer
*ChatwootApi* | [**chatwootDeleteDeviceConfig**](docs/Api/ChatwootApi.md#chatwootdeletedeviceconfig) | **DELETE** /devices/{device_id}/chatwoot/config | Delete a device&#39;s Chatwoot config
*ChatwootApi* | [**chatwootDeviceWebhook**](docs/Api/ChatwootApi.md#chatwootdevicewebhook) | **POST** /chatwoot/webhook/{device_id} | Per-device Chatwoot webhook endpoint
*ChatwootApi* | [**chatwootGetDeviceConfig**](docs/Api/ChatwootApi.md#chatwootgetdeviceconfig) | **GET** /devices/{device_id}/chatwoot/config | Get a device&#39;s Chatwoot config
*ChatwootApi* | [**chatwootListConfigs**](docs/Api/ChatwootApi.md#chatwootlistconfigs) | **GET** /chatwoot/configs | List per-device Chatwoot configs
*ChatwootApi* | [**chatwootSyncHistory**](docs/Api/ChatwootApi.md#chatwootsynchistory) | **POST** /chatwoot/sync | Sync message history to Chatwoot
*ChatwootApi* | [**chatwootSyncStatus**](docs/Api/ChatwootApi.md#chatwootsyncstatus) | **GET** /chatwoot/sync/status | Get Chatwoot sync progress
*ChatwootApi* | [**chatwootUpsertDeviceConfig**](docs/Api/ChatwootApi.md#chatwootupsertdeviceconfig) | **PUT** /devices/{device_id}/chatwoot/config | Create or update a device&#39;s Chatwoot config
*ChatwootApi* | [**chatwootWebhook**](docs/Api/ChatwootApi.md#chatwootwebhook) | **POST** /chatwoot/webhook | Chatwoot webhook endpoint
*DeviceApi* | [**addDevice**](docs/Api/DeviceApi.md#adddevice) | **POST** /devices | Add a new device
*DeviceApi* | [**getDevice**](docs/Api/DeviceApi.md#getdevice) | **GET** /devices/{device_id} | Get device info
*DeviceApi* | [**getDeviceStatus**](docs/Api/DeviceApi.md#getdevicestatus) | **GET** /devices/{device_id}/status | Get device connection status
*DeviceApi* | [**getDeviceWebhook**](docs/Api/DeviceApi.md#getdevicewebhook) | **GET** /devices/{device_id}/webhook | Get device webhook configuration
*DeviceApi* | [**listDevices**](docs/Api/DeviceApi.md#listdevices) | **GET** /devices | List all devices
*DeviceApi* | [**loginDevice**](docs/Api/DeviceApi.md#logindevice) | **GET** /devices/{device_id}/login | Login a device with QR code
*DeviceApi* | [**loginDeviceWithCode**](docs/Api/DeviceApi.md#logindevicewithcode) | **POST** /devices/{device_id}/login/code | Login a device with pairing code
*DeviceApi* | [**logoutDevice**](docs/Api/DeviceApi.md#logoutdevice) | **POST** /devices/{device_id}/logout | Logout device
*DeviceApi* | [**reconnectDevice**](docs/Api/DeviceApi.md#reconnectdevice) | **POST** /devices/{device_id}/reconnect | Reconnect device
*DeviceApi* | [**removeDevice**](docs/Api/DeviceApi.md#removedevice) | **DELETE** /devices/{device_id} | Remove a device
*DeviceApi* | [**updateDeviceWebhook**](docs/Api/DeviceApi.md#updatedevicewebhook) | **PATCH** /devices/{device_id}/webhook | Set device webhook configuration
*GroupApi* | [**addParticipantToGroup**](docs/Api/GroupApi.md#addparticipanttogroup) | **POST** /group/participants | Adding more participants to group
*GroupApi* | [**approveGroupParticipantRequest**](docs/Api/GroupApi.md#approvegroupparticipantrequest) | **POST** /group/participant-requests/approve | Approve participant request to join group
*GroupApi* | [**createGroup**](docs/Api/GroupApi.md#creategroup) | **POST** /group | Create group and add participant
*GroupApi* | [**demoteParticipantToMember**](docs/Api/GroupApi.md#demoteparticipanttomember) | **POST** /group/participants/demote | Demote participants to member
*GroupApi* | [**exportGroupParticipants**](docs/Api/GroupApi.md#exportgroupparticipants) | **GET** /group/participants/export | Export group participants as CSV
*GroupApi* | [**getGroupInfoFromLink**](docs/Api/GroupApi.md#getgroupinfofromlink) | **GET** /group/info-from-link | Get group information from invitation link
*GroupApi* | [**getGroupParticipantRequests**](docs/Api/GroupApi.md#getgroupparticipantrequests) | **GET** /group/participant-requests | Get list of participant requests to join group
*GroupApi* | [**getGroupParticipants**](docs/Api/GroupApi.md#getgroupparticipants) | **GET** /group/participants | Get list of participants in a group
*GroupApi* | [**groupInfo**](docs/Api/GroupApi.md#groupinfo) | **GET** /group/info | Group Info
*GroupApi* | [**groupInviteLink**](docs/Api/GroupApi.md#groupinvitelink) | **GET** /group/invite-link | Group Invite Link
*GroupApi* | [**joinGroupWithLink**](docs/Api/GroupApi.md#joingroupwithlink) | **POST** /group/join-with-link | Join group with link
*GroupApi* | [**leaveGroup**](docs/Api/GroupApi.md#leavegroup) | **POST** /group/leave | Leave group
*GroupApi* | [**promoteParticipantToAdmin**](docs/Api/GroupApi.md#promoteparticipanttoadmin) | **POST** /group/participants/promote | Promote participants to admin
*GroupApi* | [**rejectGroupParticipantRequest**](docs/Api/GroupApi.md#rejectgroupparticipantrequest) | **POST** /group/participant-requests/reject | Reject participant request to join group
*GroupApi* | [**removeParticipantFromGroup**](docs/Api/GroupApi.md#removeparticipantfromgroup) | **POST** /group/participants/remove | Remove participants from group
*GroupApi* | [**setGroupAnnounce**](docs/Api/GroupApi.md#setgroupannounce) | **POST** /group/announce | Set group announce mode
*GroupApi* | [**setGroupLocked**](docs/Api/GroupApi.md#setgrouplocked) | **POST** /group/locked | Set group locked status
*GroupApi* | [**setGroupName**](docs/Api/GroupApi.md#setgroupname) | **POST** /group/name | Set group name
*GroupApi* | [**setGroupPhoto**](docs/Api/GroupApi.md#setgroupphoto) | **POST** /group/photo | Set group photo
*GroupApi* | [**setGroupTopic**](docs/Api/GroupApi.md#setgrouptopic) | **POST** /group/topic | Set group topic
*MessageApi* | [**deleteMessage**](docs/Api/MessageApi.md#deletemessage) | **POST** /message/{message_id}/delete | Delete Message
*MessageApi* | [**downloadMessageMedia**](docs/Api/MessageApi.md#downloadmessagemedia) | **GET** /message/{message_id}/download | Download media from message
*MessageApi* | [**forwardMessage**](docs/Api/MessageApi.md#forwardmessage) | **POST** /message/{message_id}/forward | Forward Message
*MessageApi* | [**markMessagePlayed**](docs/Api/MessageApi.md#markmessageplayed) | **POST** /message/{message_id}/played | Mark an audio message as played
*MessageApi* | [**reactMessage**](docs/Api/MessageApi.md#reactmessage) | **POST** /message/{message_id}/reaction | Send reaction to message
*MessageApi* | [**readMessage**](docs/Api/MessageApi.md#readmessage) | **POST** /message/{message_id}/read | Mark as read message
*MessageApi* | [**revokeMessage**](docs/Api/MessageApi.md#revokemessage) | **POST** /message/{message_id}/revoke | Revoke Message
*MessageApi* | [**starMessage**](docs/Api/MessageApi.md#starmessage) | **POST** /message/{message_id}/star | Star message
*MessageApi* | [**unstarMessage**](docs/Api/MessageApi.md#unstarmessage) | **POST** /message/{message_id}/unstar | Unstar message
*MessageApi* | [**updateMessage**](docs/Api/MessageApi.md#updatemessage) | **POST** /message/{message_id}/update | Edit message by message ID before 15 minutes
*NewsletterApi* | [**downloadNewsletterMessageMedia**](docs/Api/NewsletterApi.md#downloadnewslettermessagemedia) | **GET** /newsletter/messages/{server_id}/download | Download media from a newsletter message
*NewsletterApi* | [**followNewsletter**](docs/Api/NewsletterApi.md#follownewsletter) | **POST** /newsletter/follow | Follow newsletter
*NewsletterApi* | [**getNewsletterInfo**](docs/Api/NewsletterApi.md#getnewsletterinfo) | **GET** /newsletter/info | Get newsletter (channel) metadata
*NewsletterApi* | [**getNewsletterMessageUpdates**](docs/Api/NewsletterApi.md#getnewslettermessageupdates) | **GET** /newsletter/message-updates | Get newsletter message counters
*NewsletterApi* | [**getNewsletterMessages**](docs/Api/NewsletterApi.md#getnewslettermessages) | **GET** /newsletter/messages | Get latest newsletter (channel) messages
*NewsletterApi* | [**listNewsletterLiveUpdates**](docs/Api/NewsletterApi.md#listnewsletterliveupdates) | **GET** /newsletter/live-updates | List live updates subscriptions of the device
*NewsletterApi* | [**searchNewsletterDirectory**](docs/Api/NewsletterApi.md#searchnewsletterdirectory) | **GET** /newsletter/directory | Browse or search the public channel directory
*NewsletterApi* | [**subscribeNewsletterLiveUpdates**](docs/Api/NewsletterApi.md#subscribenewsletterliveupdates) | **POST** /newsletter/live-updates | Subscribe to newsletter live updates
*NewsletterApi* | [**unfollowNewsletter**](docs/Api/NewsletterApi.md#unfollownewsletter) | **POST** /newsletter/unfollow | Unfollow newsletter
*NewsletterApi* | [**unsubscribeNewsletterLiveUpdates**](docs/Api/NewsletterApi.md#unsubscribenewsletterliveupdates) | **DELETE** /newsletter/live-updates | Stop renewing newsletter live updates
*SendApi* | [**cancelScheduledSend**](docs/Api/SendApi.md#cancelscheduledsend) | **POST** /send/schedules/{schedule_id}/cancel | Cancel a scheduled send
*SendApi* | [**getScheduledSend**](docs/Api/SendApi.md#getscheduledsend) | **GET** /send/schedules/{schedule_id} | Get a scheduled send
*SendApi* | [**listScheduledSends**](docs/Api/SendApi.md#listscheduledsends) | **GET** /send/schedules | List scheduled sends
*SendApi* | [**pauseScheduledSend**](docs/Api/SendApi.md#pausescheduledsend) | **POST** /send/schedules/{schedule_id}/pause | Pause a scheduled send
*SendApi* | [**resumeScheduledSend**](docs/Api/SendApi.md#resumescheduledsend) | **POST** /send/schedules/{schedule_id}/resume | Resume a paused scheduled send
*SendApi* | [**sendAudio**](docs/Api/SendApi.md#sendaudio) | **POST** /send/audio | Send Audio
*SendApi* | [**sendChatPresence**](docs/Api/SendApi.md#sendchatpresence) | **POST** /send/chat-presence | Send chat presence (typing indicator)
*SendApi* | [**sendContact**](docs/Api/SendApi.md#sendcontact) | **POST** /send/contact | Send Contact
*SendApi* | [**sendFile**](docs/Api/SendApi.md#sendfile) | **POST** /send/file | Send File
*SendApi* | [**sendImage**](docs/Api/SendApi.md#sendimage) | **POST** /send/image | Send Image
*SendApi* | [**sendInteractive**](docs/Api/SendApi.md#sendinteractive) | **POST** /send/interactive | Send an experimental interactive message
*SendApi* | [**sendLink**](docs/Api/SendApi.md#sendlink) | **POST** /send/link | Send Link
*SendApi* | [**sendLocation**](docs/Api/SendApi.md#sendlocation) | **POST** /send/location | Send Location
*SendApi* | [**sendMessage**](docs/Api/SendApi.md#sendmessage) | **POST** /send/message | Send Message
*SendApi* | [**sendPoll**](docs/Api/SendApi.md#sendpoll) | **POST** /send/poll | Send Poll / Vote
*SendApi* | [**sendPresence**](docs/Api/SendApi.md#sendpresence) | **POST** /send/presence | Send presence status
*SendApi* | [**sendSticker**](docs/Api/SendApi.md#sendsticker) | **POST** /send/sticker | Send Sticker
*SendApi* | [**sendVideo**](docs/Api/SendApi.md#sendvideo) | **POST** /send/video | Send Video
*UserApi* | [**userAvatar**](docs/Api/UserApi.md#useravatar) | **GET** /user/avatar | User Avatar
*UserApi* | [**userBusinessProfile**](docs/Api/UserApi.md#userbusinessprofile) | **GET** /user/business-profile | Get Business Profile Information
*UserApi* | [**userChangeAvatar**](docs/Api/UserApi.md#userchangeavatar) | **POST** /user/avatar | User Change Avatar
*UserApi* | [**userChangePushName**](docs/Api/UserApi.md#userchangepushname) | **POST** /user/pushname | User Change Push Name
*UserApi* | [**userCheck**](docs/Api/UserApi.md#usercheck) | **GET** /user/check | Check if user is on WhatsApp
*UserApi* | [**userInfo**](docs/Api/UserApi.md#userinfo) | **GET** /user/info | User Info
*UserApi* | [**userMyContacts**](docs/Api/UserApi.md#usermycontacts) | **GET** /user/my/contacts | Get list of user contacts
*UserApi* | [**userMyContactsDetailed**](docs/Api/UserApi.md#usermycontactsdetailed) | **GET** /user/my/contacts/detailed | Get list of user contacts with every contact name separate
*UserApi* | [**userMyGroups**](docs/Api/UserApi.md#usermygroups) | **GET** /user/my/groups | User My List Groups
*UserApi* | [**userMyNewsletter**](docs/Api/UserApi.md#usermynewsletter) | **GET** /user/my/newsletters | User My List Groups
*UserApi* | [**userMyPrivacy**](docs/Api/UserApi.md#usermyprivacy) | **GET** /user/my/privacy | User My Privacy Setting
*UserApi* | [**userSubscribePresence**](docs/Api/UserApi.md#usersubscribepresence) | **POST** /user/presence/subscribe | Subscribe to contact presence

## Models

- [AddDeviceRequest](docs/Model/AddDeviceRequest.md)
- [AppInfo200Response](docs/Model/AppInfo200Response.md)
- [AppInfo200ResponseResults](docs/Model/AppInfo200ResponseResults.md)
- [AppMetrics200Response](docs/Model/AppMetrics200Response.md)
- [AppMetrics200ResponseResults](docs/Model/AppMetrics200ResponseResults.md)
- [AppMetrics200ResponseResultsDevices](docs/Model/AppMetrics200ResponseResultsDevices.md)
- [AppMetrics200ResponseResultsSystem](docs/Model/AppMetrics200ResponseResultsSystem.md)
- [AppMetrics200ResponseResultsSystemFilesystem](docs/Model/AppMetrics200ResponseResultsSystemFilesystem.md)
- [AppMetrics200ResponseResultsSystemFoldersValue](docs/Model/AppMetrics200ResponseResultsSystemFoldersValue.md)
- [AppMetrics200ResponseResultsSystemMemory](docs/Model/AppMetrics200ResponseResultsSystemMemory.md)
- [AppStatus200Response](docs/Model/AppStatus200Response.md)
- [AppStatus200ResponseResults](docs/Model/AppStatus200ResponseResults.md)
- [ApproveGroupParticipantRequestRequest](docs/Model/ApproveGroupParticipantRequestRequest.md)
- [ArchiveChatRequest](docs/Model/ArchiveChatRequest.md)
- [ArchiveChatResponse](docs/Model/ArchiveChatResponse.md)
- [ArchiveChatResponseResults](docs/Model/ArchiveChatResponseResults.md)
- [BusinessProfileResponse](docs/Model/BusinessProfileResponse.md)
- [BusinessProfileResponseResults](docs/Model/BusinessProfileResponseResults.md)
- [BusinessProfileResponseResultsBusinessHoursInner](docs/Model/BusinessProfileResponseResultsBusinessHoursInner.md)
- [BusinessProfileResponseResultsCategoriesInner](docs/Model/BusinessProfileResponseResultsCategoriesInner.md)
- [CallLog](docs/Model/CallLog.md)
- [CallLogCallMetadata](docs/Model/CallLogCallMetadata.md)
- [CallLogListResponse](docs/Model/CallLogListResponse.md)
- [CallLogListResponseResults](docs/Model/CallLogListResponseResults.md)
- [CallLogListResponseResultsPagination](docs/Model/CallLogListResponseResultsPagination.md)
- [Chat](docs/Model/Chat.md)
- [ChatListResponse](docs/Model/ChatListResponse.md)
- [ChatListResponseResults](docs/Model/ChatListResponseResults.md)
- [ChatListResponseResultsPagination](docs/Model/ChatListResponseResultsPagination.md)
- [ChatMessage](docs/Model/ChatMessage.md)
- [ChatMessagesResponse](docs/Model/ChatMessagesResponse.md)
- [ChatMessagesResponseResults](docs/Model/ChatMessagesResponseResults.md)
- [ChatMessagesResponseResultsPagination](docs/Model/ChatMessagesResponseResultsPagination.md)
- [ChatReaction](docs/Model/ChatReaction.md)
- [ChatwootDeleteDeviceConfig200Response](docs/Model/ChatwootDeleteDeviceConfig200Response.md)
- [ChatwootDeleteDeviceConfig200ResponseResults](docs/Model/ChatwootDeleteDeviceConfig200ResponseResults.md)
- [ChatwootDeviceConfig](docs/Model/ChatwootDeviceConfig.md)
- [ChatwootGetDeviceConfig200Response](docs/Model/ChatwootGetDeviceConfig200Response.md)
- [ChatwootListConfigs200Response](docs/Model/ChatwootListConfigs200Response.md)
- [ChatwootSyncHistory409Response](docs/Model/ChatwootSyncHistory409Response.md)
- [ChatwootSyncHistory409ResponseResults](docs/Model/ChatwootSyncHistory409ResponseResults.md)
- [ChatwootSyncHistoryRequest](docs/Model/ChatwootSyncHistoryRequest.md)
- [ChatwootSyncResponse](docs/Model/ChatwootSyncResponse.md)
- [ChatwootSyncResponseResults](docs/Model/ChatwootSyncResponseResults.md)
- [ChatwootSyncStatusResponse](docs/Model/ChatwootSyncStatusResponse.md)
- [ChatwootSyncStatusResponseResults](docs/Model/ChatwootSyncStatusResponseResults.md)
- [ChatwootUpsertDeviceConfig200Response](docs/Model/ChatwootUpsertDeviceConfig200Response.md)
- [ChatwootUpsertDeviceConfigRequest](docs/Model/ChatwootUpsertDeviceConfigRequest.md)
- [CreateGroupRequest](docs/Model/CreateGroupRequest.md)
- [CreateGroupResponse](docs/Model/CreateGroupResponse.md)
- [CreateGroupResponseResults](docs/Model/CreateGroupResponseResults.md)
- [DeviceAddResponse](docs/Model/DeviceAddResponse.md)
- [DeviceAddResponseResults](docs/Model/DeviceAddResponseResults.md)
- [DeviceInfo](docs/Model/DeviceInfo.md)
- [DeviceInfoResponse](docs/Model/DeviceInfoResponse.md)
- [DeviceListResponse](docs/Model/DeviceListResponse.md)
- [DeviceLoginResponse](docs/Model/DeviceLoginResponse.md)
- [DeviceLoginResponseResults](docs/Model/DeviceLoginResponseResults.md)
- [DeviceLoginWithCodeResponse](docs/Model/DeviceLoginWithCodeResponse.md)
- [DeviceLoginWithCodeResponseResults](docs/Model/DeviceLoginWithCodeResponseResults.md)
- [DeviceResponse](docs/Model/DeviceResponse.md)
- [DeviceResponseResultsInner](docs/Model/DeviceResponseResultsInner.md)
- [DeviceStatusResponse](docs/Model/DeviceStatusResponse.md)
- [DeviceStatusResponseResults](docs/Model/DeviceStatusResponseResults.md)
- [DownloadMessageMedia200Response](docs/Model/DownloadMessageMedia200Response.md)
- [DownloadMessageMedia200ResponseResults](docs/Model/DownloadMessageMedia200ResponseResults.md)
- [ErrorBadRequest](docs/Model/ErrorBadRequest.md)
- [ErrorForbidden](docs/Model/ErrorForbidden.md)
- [ErrorInternalServer](docs/Model/ErrorInternalServer.md)
- [ErrorNotFound](docs/Model/ErrorNotFound.md)
- [ErrorUnauthorized](docs/Model/ErrorUnauthorized.md)
- [FollowNewsletterRequest](docs/Model/FollowNewsletterRequest.md)
- [ForwardMessageRequest](docs/Model/ForwardMessageRequest.md)
- [GenericResponse](docs/Model/GenericResponse.md)
- [GetDeviceWebhook200Response](docs/Model/GetDeviceWebhook200Response.md)
- [GetDeviceWebhook200ResponseResults](docs/Model/GetDeviceWebhook200ResponseResults.md)
- [GetGroupInviteLinkResponse](docs/Model/GetGroupInviteLinkResponse.md)
- [GetGroupInviteLinkResponseResults](docs/Model/GetGroupInviteLinkResponseResults.md)
- [GroupInfoFromLinkResponse](docs/Model/GroupInfoFromLinkResponse.md)
- [GroupInfoFromLinkResponseResults](docs/Model/GroupInfoFromLinkResponseResults.md)
- [GroupInfoResponse](docs/Model/GroupInfoResponse.md)
- [GroupParticipantItem](docs/Model/GroupParticipantItem.md)
- [GroupParticipantRequestItem](docs/Model/GroupParticipantRequestItem.md)
- [GroupParticipantRequestListResponse](docs/Model/GroupParticipantRequestListResponse.md)
- [GroupParticipantsResponse](docs/Model/GroupParticipantsResponse.md)
- [GroupParticipantsResult](docs/Model/GroupParticipantsResult.md)
- [InteractiveCarouselCard](docs/Model/InteractiveCarouselCard.md)
- [InteractiveNativeFlowButton](docs/Model/InteractiveNativeFlowButton.md)
- [InteractiveSendRequest](docs/Model/InteractiveSendRequest.md)
- [JoinGroupWithLinkRequest](docs/Model/JoinGroupWithLinkRequest.md)
- [JoinedGroupParticipant](docs/Model/JoinedGroupParticipant.md)
- [LeaveGroupRequest](docs/Model/LeaveGroupRequest.md)
- [LoginResponse](docs/Model/LoginResponse.md)
- [LoginResponseResults](docs/Model/LoginResponseResults.md)
- [LoginWithCodeResponse](docs/Model/LoginWithCodeResponse.md)
- [LoginWithCodeResponseResults](docs/Model/LoginWithCodeResponseResults.md)
- [ManageParticipantRequest](docs/Model/ManageParticipantRequest.md)
- [ManageParticipantResponse](docs/Model/ManageParticipantResponse.md)
- [ManageParticipantResponseResultsInner](docs/Model/ManageParticipantResponseResultsInner.md)
- [MarkMessagePlayedRequest](docs/Model/MarkMessagePlayedRequest.md)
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
- [PasskeyStatusResponse](docs/Model/PasskeyStatusResponse.md)
- [PasskeyStatusResponseResults](docs/Model/PasskeyStatusResponseResults.md)
- [PasskeyStatusResponseResultsChallenge](docs/Model/PasskeyStatusResponseResultsChallenge.md)
- [PasskeyStatusResponseResultsChallengeAllowCredentialsInner](docs/Model/PasskeyStatusResponseResultsChallengeAllowCredentialsInner.md)
- [PinChatRequest](docs/Model/PinChatRequest.md)
- [PinChatResponse](docs/Model/PinChatResponse.md)
- [PinChatResponseResults](docs/Model/PinChatResponseResults.md)
- [ReactMessageRequest](docs/Model/ReactMessageRequest.md)
- [ReadMessageRequest](docs/Model/ReadMessageRequest.md)
- [RejectCallRequest](docs/Model/RejectCallRequest.md)
- [RejectGroupParticipantRequestRequest](docs/Model/RejectGroupParticipantRequestRequest.md)
- [RequestChatHistoryRequest](docs/Model/RequestChatHistoryRequest.md)
- [RequestChatHistoryResponse](docs/Model/RequestChatHistoryResponse.md)
- [RequestChatHistoryResponseResults](docs/Model/RequestChatHistoryResponseResults.md)
- [RevokeMessageRequest](docs/Model/RevokeMessageRequest.md)
- [Schedule](docs/Model/Schedule.md)
- [ScheduleListResponse](docs/Model/ScheduleListResponse.md)
- [ScheduleListResponseResults](docs/Model/ScheduleListResponseResults.md)
- [ScheduleListResponseResultsPagination](docs/Model/ScheduleListResponseResultsPagination.md)
- [ScheduleOptions](docs/Model/ScheduleOptions.md)
- [ScheduleResponse](docs/Model/ScheduleResponse.md)
- [SendChatPresenceRequest](docs/Model/SendChatPresenceRequest.md)
- [SendContactRequest](docs/Model/SendContactRequest.md)
- [SendLinkRequest](docs/Model/SendLinkRequest.md)
- [SendLocationRequest](docs/Model/SendLocationRequest.md)
- [SendMessageRequest](docs/Model/SendMessageRequest.md)
- [SendPollRequest](docs/Model/SendPollRequest.md)
- [SendPresenceRequest](docs/Model/SendPresenceRequest.md)
- [SendResponse](docs/Model/SendResponse.md)
- [SendResponseResults](docs/Model/SendResponseResults.md)
- [SetDisappearingTimerRequest](docs/Model/SetDisappearingTimerRequest.md)
- [SetDisappearingTimerResponse](docs/Model/SetDisappearingTimerResponse.md)
- [SetDisappearingTimerResponseResults](docs/Model/SetDisappearingTimerResponseResults.md)
- [SetGroupAnnounceRequest](docs/Model/SetGroupAnnounceRequest.md)
- [SetGroupLockedRequest](docs/Model/SetGroupLockedRequest.md)
- [SetGroupNameRequest](docs/Model/SetGroupNameRequest.md)
- [SetGroupPhotoResponse](docs/Model/SetGroupPhotoResponse.md)
- [SetGroupPhotoResponseResults](docs/Model/SetGroupPhotoResponseResults.md)
- [SetGroupTopicRequest](docs/Model/SetGroupTopicRequest.md)
- [UnfollowNewsletterRequest](docs/Model/UnfollowNewsletterRequest.md)
- [UpdateDeviceWebhook200Response](docs/Model/UpdateDeviceWebhook200Response.md)
- [UpdateDeviceWebhook200ResponseResults](docs/Model/UpdateDeviceWebhook200ResponseResults.md)
- [UpdateDeviceWebhookRequest](docs/Model/UpdateDeviceWebhookRequest.md)
- [UpdateMessageRequest](docs/Model/UpdateMessageRequest.md)
- [UserAvatarResponse](docs/Model/UserAvatarResponse.md)
- [UserAvatarResponseResults](docs/Model/UserAvatarResponseResults.md)
- [UserChangePushNameRequest](docs/Model/UserChangePushNameRequest.md)
- [UserCheckResponse](docs/Model/UserCheckResponse.md)
- [UserCheckResponseResults](docs/Model/UserCheckResponseResults.md)
- [UserGroupResponse](docs/Model/UserGroupResponse.md)
- [UserGroupResponseResults](docs/Model/UserGroupResponseResults.md)
- [UserInfoResponse](docs/Model/UserInfoResponse.md)
- [UserInfoResponseResults](docs/Model/UserInfoResponseResults.md)
- [UserInfoResponseResultsDevicesInner](docs/Model/UserInfoResponseResultsDevicesInner.md)
- [UserMyGroupItem](docs/Model/UserMyGroupItem.md)
- [UserPrivacyResponse](docs/Model/UserPrivacyResponse.md)
- [UserPrivacyResponseResults](docs/Model/UserPrivacyResponseResults.md)
- [UserSubscribePresence200Response](docs/Model/UserSubscribePresence200Response.md)
- [UserSubscribePresence200ResponseResults](docs/Model/UserSubscribePresence200ResponseResults.md)
- [UserSubscribePresenceRequest](docs/Model/UserSubscribePresenceRequest.md)
- [WebAuthnAssertion](docs/Model/WebAuthnAssertion.md)
- [WebAuthnAssertionResponse](docs/Model/WebAuthnAssertionResponse.md)

## Authorization

Authentication schemes defined for the API:
### basicAuth

- **Type**: HTTP basic authentication

## Tests

To run the tests, use:

```bash
composer install
vendor/bin/phpunit
```

## Author



## About this package

This PHP package is automatically generated by the [OpenAPI Generator](https://openapi-generator.tech) project:

- API version: `9.7.0`
    - Generator version: `7.27.0`
- Build package: `org.openapitools.codegen.languages.PhpClientCodegen`
