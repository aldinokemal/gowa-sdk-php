# ChatMessage

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** | Message ID | [optional]
**chat_jid** | **string** | Chat JID this message belongs to | [optional]
**sender_jid** | **string** | Sender JID | [optional]
**sender_display_name** | **string** | Human-readable sender label resolved dynamically when this response is produced, not stored with the message. For other senders, it prefers the saved contact full name, then the stored contact push name, business name, JID user part, and raw JID. For the active account, it prefers the device display name (falling back to the stored account push name), account JID user part, account JID, sender JID user part, and raw sender JID. A contact rename can therefore change the label returned for historical messages. &#x60;sender_jid&#x60; remains the stable sender identifier. | [optional]
**content** | **string** | Message text content | [optional]
**timestamp** | **\DateTime** | Message timestamp | [optional]
**is_from_me** | **bool** | Whether this message was sent by the current user | [optional]
**media_type** | **string** | Type of media (image, video, audio, document, etc.). Value &#x60;call&#x60; indicates a stored incoming call log. | [optional]
**reactions** | [**\SdkWhatsappWebMultiDevice\Model\ChatReaction[]**](ChatReaction.md) | Emoji reactions attached to this message | [optional]
**call_metadata** | **string** | JSON string with call details when media_type is &#x60;call&#x60;. Omitted when not applicable (matches Go json omitempty). | [optional]
**referral_metadata** | **string** | JSON string with Meta Ads referral/attribution details when the message originated from a Click-to-WhatsApp ad. Omitted when not applicable (matches Go json omitempty). | [optional]
**context_metadata** | **string** | JSON string containing the replied-to message ID when reply context is known, &#x60;\&quot;is_group_status\&quot;:true&#x60; for a status posted to the group, and &#x60;association&#x60; (&#x60;{type, parent_id}&#x60;) when the message belongs to another one, such as a motion photo&#39;s clip or an HD copy. Captured from live, sent, and history-sync messages. Omitted when none applies, including older stored rows until they are reingested with context. | [optional]
**filename** | **string** | Original filename for media messages | [optional]
**url** | **string** | Media file URL | [optional]
**file_length** | **int** | File size in bytes for media messages | [optional]
**created_at** | **\DateTime** | Record creation timestamp | [optional]
**updated_at** | **\DateTime** | Record last update timestamp | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
