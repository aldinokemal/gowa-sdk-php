# GetDeviceWebhook200ResponseResults

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**device_id** | **string** | The device ID | [optional]
**webhook_url** | **string** | The configured webhook URL (empty if not set) | [optional]
**webhook_secret** | **string** | Secret used to sign payloads for this device webhook | [optional]
**webhook_events** | **string** | Comma-separated event whitelist for this device webhook | [optional]
**webhook_insecure_skip_verify** | **bool** | Whether TLS verification is skipped for this device webhook | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
