# AddDeviceRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**device_id** | **string** | Optional custom device ID. If not provided, one will be generated. | [optional]
**webhook_url** | **string** | Optional device-specific webhook URL. If set, events for this device will be sent here instead of the global webhook. | [optional]
**webhook_secret** | **string** | Optional secret used to sign device-specific webhook payloads (HMAC). | [optional]
**webhook_events** | **string** | Optional comma-separated list of event names to forward to the device-specific webhook. Empty means all events. | [optional]
**webhook_insecure_skip_verify** | **bool** | Optional. Skip TLS certificate verification when delivering to the device-specific webhook. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
