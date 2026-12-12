# DeviceAddResponseResults

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** |  | [optional]
**display_name** | **string** |  | [optional]
**state** | **string** |  | [optional]
**jid** | **string** |  | [optional]
**created_at** | **\DateTime** |  | [optional]
**webhook_url** | **string** | Device-specific webhook URL echoed when provided on create | [optional]
**proxy_url** | **string** | Device proxy URL with credentials masked, when configured. | [optional]
**webhook_secret_set** | **bool** | Whether a device signing secret is configured. | [optional]
**webhook_headers_set** | **bool** | Whether device-specific headers are configured. | [optional]
**webhook_events** | **string** | Device-specific event whitelist echoed when provided on create | [optional]
**webhook_insecure_skip_verify** | **bool** | Device-specific TLS verification setting echoed when provided on create | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
