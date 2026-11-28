# GroupParticipantRequestItem

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**jid** | **string** | Requester&#39;s JID; often &#x60;@lid&#x60; until a phone mapping exists locally. | [optional]
**phone_number** | **string** | Digits from the resolved &#x60;@s.whatsapp.net&#x60; JID when LID→PN mapping is available. Empty when only &#x60;@lid&#x60; is known — the LID user part is not a phone number and must not be shown here. | [optional]
**display_name** | **string** | From saved contact, verified business name, or WhatsApp-supplied display (may be omitted when empty). | [optional]
**requested_at** | **\DateTime** |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
