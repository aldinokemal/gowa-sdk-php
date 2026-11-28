# UpdateDeviceWebhookRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**webhook_url** | **string** | Custom webhook URL to use for this device. Set to empty string to clear. |
**webhook_secret** | **string** | Optional secret used to sign payloads for this device webhook. | [optional]
**webhook_events** | **string** | Optional comma-separated event whitelist for this device webhook. Empty means all events. | [optional]
**webhook_insecure_skip_verify** | **bool** | Optional. Skip TLS certificate verification for this device webhook. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
