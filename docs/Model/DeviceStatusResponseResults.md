# DeviceStatusResponseResults

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**device_id** | **string** |  | [optional]
**is_connected** | **bool** |  | [optional]
**is_logged_in** | **bool** |  | [optional]
**jid** | **string** | WhatsApp JID of the paired account; empty until the device is paired | [optional]
**is_business** | **bool** | True when the logged-in account has a WhatsApp Business platform identifier or a non-blank business name from pairing. False before login or when neither signal is available. A false value alone does not prove the account is personal. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
