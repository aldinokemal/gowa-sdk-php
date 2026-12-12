# DeviceWebhookResponseResults

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**device_id** | **string** |  | [optional]
**webhook_url** | **string** | Device webhook URLs separated by commas. Empty means global delivery. | [optional]
**webhook_secret_set** | **bool** | Whether a device signing secret is configured. Its value is never returned. | [optional]
**webhook_headers_set** | **bool** | Whether device-specific headers are configured. Their values are never returned. | [optional]
**webhook_events** | **string** |  | [optional]
**webhook_insecure_skip_verify** | **bool** |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
