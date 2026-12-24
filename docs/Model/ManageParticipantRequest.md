# ManageParticipantRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**group_id** | **string** |  | [optional]
**participants** | **string[]** |  | [optional]
**send_invite** | **bool** | Add only (&#x60;POST /group/participants&#x60;). Send a private invite message to each participant whose privacy settings refuse the add. Other participant actions reject it. | [optional] [default to false]
**invite_caption** | **string** | Add only, and requires &#x60;send_invite&#x60;. Invite message text. Defaults to \&quot;You have been invited to join this WhatsApp group.\&quot; | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
