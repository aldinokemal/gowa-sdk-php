# VoiceCallDetails

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**end_reason** | **string** | Why the call ended. Set once it has ended. Treat a new value like unknown. Known values are local_hangup, local_reject, no_answer, no_media, browser_disconnected, signaling_failed, worker_failed, peer_ended, declined, server_error, relay_refused, relay_timeout, media_lost, unsupported_media and unknown. | [optional]
**end_code** | **string** | WhatsApp&#39;s own reason or error code, when there is one | [optional]
**media** | [**\SdkWhatsappWebMultiDevice\Model\VoiceCallDetailsMedia**](VoiceCallDetailsMedia.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
