# VoiceCallResponseResults

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**call_id** | **string** |  | [optional]
**peer_jid** | **string** | JID of the other participant | [optional]
**audio_token** | **string** | Only returned on start or answer with browser_audio enabled. Never logged or returned by status. | [optional] [readonly]
**media_token** | **string** | Returned only on start or answer with media_control enabled. Use as X-Call-Token. | [optional] [readonly]
**playing** | **bool** | Audio clip queued or playing | [optional] [default to false]
**recording** | **bool** | Currently capturing both channels | [optional] [default to false]
**recording_ready** | **bool** | The completed WAV is available to the media token holder | [optional] [default to false]
**direction** | **string** |  | [optional]
**state** | **string** | Connecting means acceptance. Active means decoded audio has reached GOWA. |
**received_frames** | **int** | Decoded audio frames delivered after acceptance |
**audio_detected** | **bool** | A sample exceeded 1% of full scale. Background noise can also trigger this. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
