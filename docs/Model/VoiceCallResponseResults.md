# VoiceCallResponseResults

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**call_id** | **string** |  | [optional]
**peer_jid** | **string** | JID of the other participant | [optional]
**video** | **bool** | Whether this call or incoming offer includes video | [optional] [default to false]
**audio_token** | **string** | Only returned on start or answer with browser_audio enabled. Never logged or returned by status. | [optional] [readonly]
**video_token** | **string** | Only returned on start or answer with video enabled. Send once as the first text message on /call/video. | [optional] [readonly]
**media_token** | **string** | Returned only on start or answer with media_control enabled. Use as X-Call-Token. | [optional] [readonly]
**playing** | **bool** | Audio clip queued or playing | [optional] [default to false]
**recording** | **bool** | Currently capturing both channels | [optional] [default to false]
**recording_ready** | **bool** | The completed WAV is available to the media token holder | [optional] [default to false]
**direction** | **string** |  | [optional]
**state** | **string** | Connecting means acceptance. Active means GOWA has received decoded audio or an H.264 access unit. |
**received_frames** | **int** | Decoded audio frames delivered after acceptance |
**received_video_frames** | **int** | Received H.264 access units. This count does not confirm browser decoding or display. | [optional]
**audio_detected** | **bool** | A sample exceeded 1% of full scale. Background noise can also trigger this. |
**details** | [**\SdkWhatsappWebMultiDevice\Model\VoiceCallDetails**](VoiceCallDetails.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
