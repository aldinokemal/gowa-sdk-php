# UpdateDeviceWebhookRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**webhook_url** | **string** | Custom webhook URL for this device, or several http(s) URLs separated by commas. Set to empty string to clear. | [optional]
**webhook_secret** | **string** | Optional secret used to sign payloads for this device webhook. | [optional]
**webhook_events** | **string** | Optional comma-separated event whitelist for this device webhook. An empty value inherits the global event filter. An empty global filter allows all events except device.qr, which is sent only when listed. | [optional]
**webhook_insecure_skip_verify** | **bool** | Optional. Skip TLS certificate verification for this device webhook. | [optional]
**webhook_headers** | **array<string,string>** | Extra headers sent to this device&#39;s webhook URLs only. Content-Type, Content-Length, Host, Transfer-Encoding, Connection, X-Hub-Signature-256 and X-Webhook-* are refused. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
