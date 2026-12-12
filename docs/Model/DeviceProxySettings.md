# DeviceProxySettings

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**device_id** | **string** |  | [optional]
**proxy_url** | **string** | The device&#39;s own proxy with credentials masked; empty when it uses the global proxy. | [optional]
**effective_proxy_url** | **string** | What the connection uses, the device proxy, else WHATSAPP_PROXY, else empty (direct). Credentials masked. | [optional]
**reconnected** | **bool** | True when a connected device was reconnected to apply a change. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
