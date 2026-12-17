# ChatwootUpsertDeviceConfigRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**chatwoot_url** | **string** |  |
**account_id** | **int** |  |
**inbox_id** | **int** | Required unless &#x60;auto_create&#x60; is true. | [optional]
**auto_create** | **bool** | Find or create this device&#39;s API-channel inbox when &#x60;inbox_id&#x60; is omitted. A config already bound on the same server and account keeps its inbox. | [optional] [default to false]
**inbox_name** | **string** | Name for an inbox created by &#x60;auto_create&#x60;. Defaults to &#x60;WhatsApp &lt;number&gt;&#x60;. | [optional]
**api_token** | **string** | Required on create and when provisioning on a different server. Otherwise an empty or masked value keeps the stored token. Creating an inbox and reading its signing secret require administrator access. | [optional]
**webhook_secret** | **string** | Webhook secret of this inbox&#39;s API channel. When set it protects every webhook routed to this device (on &#x60;/chatwoot/webhook/{device_id}&#x60; and on the shared &#x60;/chatwoot/webhook&#x60;) instead of CHATWOOT_WEBHOOK_SECRET. Omit to keep an existing binding&#39;s secret or use the resolved inbox secret during automatic setup. If Chatwoot omits that secret, supply it explicitly or the save fails with CHATWOOT_UNAUTHORIZED. An empty string clears the device secret and requires a configured global secret during automatic setup. Never returned by the API. | [optional]
**enabled** | **bool** |  | [optional] [default to true]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
