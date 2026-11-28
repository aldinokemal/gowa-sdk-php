# ChatwootUpsertDeviceConfigRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**chatwoot_url** | **string** |  |
**account_id** | **int** |  |
**inbox_id** | **int** |  |
**api_token** | **string** | Chatwoot agent/bot API token. Required on create; empty (or the masked value) keeps the stored token on update. | [optional]
**webhook_secret** | **string** | Webhook secret of this inbox&#39;s API channel. When set it protects every webhook routed to this device (on &#x60;/chatwoot/webhook/{device_id}&#x60; and on the shared &#x60;/chatwoot/webhook&#x60;) instead of CHATWOOT_WEBHOOK_SECRET. Omit to keep the stored value; send an empty string to remove it. Never returned by the API. | [optional]
**enabled** | **bool** |  | [optional] [default to true]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
