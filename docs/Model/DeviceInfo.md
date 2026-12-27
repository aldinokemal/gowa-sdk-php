# DeviceInfo

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** |  | [optional]
**phone_number** | **string** |  | [optional]
**display_name** | **string** |  | [optional]
**state** | **string** |  | [optional]
**jid** | **string** |  | [optional]
**sender_ref** | **string** | Opaque reference to the confirmed sending account in this slot. Matches the full Blast preview and survives restarts. Omitted when the sender is unconfirmed. Deleting the slot invalidates the reference. | [optional]
**api_key_scopes** | **string[]** |  | [optional]
**created_at** | **\DateTime** | Slot creation time, preserved across server restarts. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
