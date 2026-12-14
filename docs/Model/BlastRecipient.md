# BlastRecipient

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**row** | **int** | The physical CSV line where the row starts. |
**phone** | **string** | International phone number normalized to digits. |
**message** | **string** | Rendered message or caption. |
**status** | [**\SdkWhatsappWebMultiDevice\Model\BlastRecipientStatus**](BlastRecipientStatus.md) |  |
**message_id** | **string** | WhatsApp message ID, when available. | [optional]
**last_error** | **string** | Most recent recipient error, when present. | [optional]
**sent_at** | **\DateTime** | UTC time on the GOWA server when the send finished with a WhatsApp acknowledgement. Only present for &#x60;sent&#x60; rows. Delivery and read receipts are separate. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
