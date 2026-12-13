# StartVoiceCallRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**target** | **string** | International phone number, phone JID or LID for one person |
**test_tone** | **bool** | Play two short beeps after acceptance. Mutually exclusive with browser_audio and media_control. | [optional] [default to false]
**browser_audio** | **bool** | Request a one-use audio_token and attach the browser within 15 seconds. Mutually exclusive with test_tone. | [optional] [default to false]
**media_control** | **bool** | Request a private media_token for playback and recording. May be used with browser_audio. | [optional] [default to false]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
