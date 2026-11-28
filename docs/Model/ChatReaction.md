# ChatReaction

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**emoji** | **string** | Emoji used in the reaction | [optional]
**sender_jid** | **string** | JID of the user who reacted | [optional]
**sender_display_name** | **string** | Human-readable sender label resolved dynamically when this response is produced, not stored with the reaction. For other senders, it prefers the saved contact full name, then the stored contact push name, business name, JID user part, and raw JID. For the active account, it prefers the device display name (falling back to the stored account push name), account JID user part, account JID, sender JID user part, and raw sender JID. A contact rename can therefore change the label returned for historical reactions. &#x60;sender_jid&#x60; remains the stable sender identifier. | [optional]
**is_from_me** | **bool** | Whether the reaction was made by the current user | [optional]
**timestamp** | **\DateTime** | When the reaction was received | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
