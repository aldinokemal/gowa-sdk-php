# UpdateMessageRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**phone** | **string** | Phone number with country code |
**message** | **string** | New message to send |
**link** | **string** | Optional URL. When set, the edit is sent with a rich link preview (title, description, thumbnail) like /send/link. Appended to the message if not already present. On a channel (@newsletter) the edit replaces the whole post, including any image. | [optional]
**media_type** | **string** | Set when message_id is an image or document message; the edit replaces its caption. WhatsApp ignores a plain-text edit of a media message. Rejected when it differs from the stored message&#39;s type. Cannot be combined with link. Optional for channels (@newsletter), where an edit copies the original message from one of the channel&#39;s latest 100 messages and replaces only its text or caption. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
