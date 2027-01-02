# AppInfo200ResponseResults

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**version** | **string** |  | [optional]
**os** | **string** |  | [optional]
**base_path** | **string** |  | [optional]
**statics_require_auth** | **bool** | When true, /statics requires authentication. While any device has a key, use the signed URL from REST and send the same Authorization header. Older servers omit this field. | [optional] [default to false]
**max_file_size** | **int** | Max document upload size in bytes | [optional]
**max_video_size** | **int** | Max video upload size in bytes | [optional]
**max_image_size** | **int** | Max image upload size in bytes | [optional]
**chatwoot_enabled** | **bool** | Whether Chatwoot integration routes are registered | [optional]
**remove_avatar** | **bool** | Supports removing the selected account&#39;s profile photo. | [optional]
**newsletter_management** | **bool** | Supports creating channels and muting or unmuting their notifications. | [optional]
**profile_about** | **bool** | Supports editing profile About text. | [optional]
**group_membership_settings** | **bool** | Supports member add mode and join approval changes. | [optional]
**poll_vote** | **bool** | Supports voting on stored polls. | [optional]
**chat_mute** | **bool** | Supports muting and unmuting chats. | [optional]
**delete_chat** | **bool** | Supports deleting a chat and its local history. | [optional]
**privacy_update** | **bool** | Supports changing privacy settings with POST /user/my/privacy. | [optional]
**video_note** | **bool** | Supports &#x60;as_note&#x60; on POST /send/video. | [optional]
**group_status** | **bool** | Supports &#x60;as_group_status&#x60; on POST /send/message, /send/image and /send/video. | [optional]
**status_styling** | **bool** | Supports colors and fonts for text statuses. | [optional]
**custom_link_preview** | **bool** | Supports custom titles, descriptions and thumbnail URLs. | [optional]
**blast_sends** | **bool** | Whether the REST Blast endpoints are available. Use this to enable Blast in the dashboard. | [optional]
**scheduled_sends** | **bool** | Whether send endpoints accept schedule fields and the /send/schedules routes exist | [optional]
**device_proxy** | **bool** | Whether devices accept their own proxy (proxy_url on POST /devices and the /devices/{device_id}/proxy routes). Absent before v10. | [optional]
**device_api_keys** | **bool** | Whether administrators can issue Device API keys. True only with complete APP_BASIC_AUTH credentials and APP_STATICS_REQUIRE_AUTH&#x3D;true. Older servers omit this field. | [optional]
**login_code_body** | **bool** | Whether the pairing phone number can be sent in the request body. | [optional]
**ws_events** | **bool** | Whether /ws accepts an events query parameter and sends the selected webhook events. Older servers omit this field. | [optional]
**chatwoot_device_auto_create** | **bool** | Whether PUT /devices/{device_id}/chatwoot/config can use auto_create and inbox_name in place of inbox_id. True only when Chatwoot is enabled and CHATWOOT_WEBHOOK_URL gives an absolute HTTP(S) webhook URL. Unrelated to the CHATWOOT_AUTO_CREATE setting. | [optional]
**labels** | **bool** | Whether the /labels routes, POST /chat/{chat_jid}/label, the label_id chat filter and chat labels are available. Older servers omit this field. | [optional]
**voip** | [**\SdkWhatsappWebMultiDevice\Model\AppInfo200ResponseResultsVoip**](AppInfo200ResponseResultsVoip.md) |  | [optional]
**voice_calls** | **bool** | Direct voice controls and browser audio are available on this server. Each device must also meet the proxy and login requirements. | [optional] [default to false]
**video_calls** | **bool** | The server and verified worker support experimental 1:1 browser video. A missing or false flag means video is unavailable. | [optional] [default to false]
**call_media** | **bool** | Playback and recording are available for opted-in calls. | [optional] [default to false]
**webhook_headers** | **bool** | Whether device webhooks accept webhook_headers and several comma-separated URLs. Absent before v10. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
