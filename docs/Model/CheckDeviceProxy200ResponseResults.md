# CheckDeviceProxy200ResponseResults

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**proxy_url** | **string** | Tested proxy with credentials masked; empty for a direct connection | [optional]
**reachable** | **bool** |  | [optional]
**status_code** | **int** | HTTP status WhatsApp Web answered with | [optional]
**latency_ms** | **int** |  | [optional]
**error** | **string** | Why the check failed, one of: host not found, timed out, connection refused, proxy refused the credentials, TLS handshake failed, connection failed | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
