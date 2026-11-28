# CallLog

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** | Stored record identifier (&#x60;call:&#x60; prefix plus the call id) | [optional]
**chat_jid** | **string** | Chat the call belongs to (group JID for group calls) | [optional]
**sender_jid** | **string** | JID of the caller | [optional]
**timestamp** | **\DateTime** | When the call offer was received | [optional]
**is_from_me** | **bool** | Always false today; only incoming calls are recorded | [optional]
**call_metadata** | [**\SdkWhatsappWebMultiDevice\Model\CallLogCallMetadata**](CallLogCallMetadata.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
