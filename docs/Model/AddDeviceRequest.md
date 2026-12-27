# AddDeviceRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**device_id** | **string** | Optional custom device ID. If not provided, one will be generated. | [optional]
**webhook_url** | **string** | Optional device-specific webhook URL, or several http(s) URLs separated by commas. If set, events for this device will be sent here instead of the global webhook. | [optional]
**webhook_secret** | **string** | Optional secret used to sign device-specific webhook payloads (HMAC). | [optional]
**webhook_events** | **string** | Optional comma-separated list of event names to forward to the device-specific webhook. An empty value inherits the global event filter. An empty global filter allows all events except device.qr, which is sent only when listed. | [optional]
**webhook_insecure_skip_verify** | **bool** | Optional. Skip TLS certificate verification when delivering to the device-specific webhook. | [optional]
**webhook_headers** | **array<string,string>** | Extra headers sent to this device&#39;s webhook URLs only. Content-Type, Content-Length, Host, Transfer-Encoding, Connection, X-Hub-Signature-256 and X-Webhook-* are refused. | [optional]
**proxy_url** | **string** | Optional outbound proxy for this device&#39;s WhatsApp connection (socks5, http or https). Empty uses WHATSAPP_PROXY. The response masks credentials. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
