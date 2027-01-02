# RevokeMessageRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**phone** | **string** | Phone number with country code, group JID, or &#x60;status@broadcast&#x60; to delete a status post | [optional]
**as_group_status** | **bool** | The message is a status posted to the group in &#x60;phone&#x60;. Only needed when it may no longer be in chat storage, and ignored when it is. Requires a group JID. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
