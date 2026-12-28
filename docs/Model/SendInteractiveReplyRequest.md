# SendInteractiveReplyRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**phone** | **string** |  |
**reply_message_id** | **string** | ID of the received business message, up to 128 UTF-8 bytes |
**kind** | **string** | button and template_button (as reported in webhook interactive_reply.kind) are aliases of buttons and template |
**selected_id** | **string** | Row or button ID, required for list, buttons and template. Up to 512 UTF-8 bytes. | [optional]
**title** | **string** | Visible text of the chosen option, up to 1024 UTF-8 bytes |
**description** | **string** | List row description, up to 1024 UTF-8 bytes (list only) | [optional]
**index** | **int** | Template button position (template only) | [optional]
**name** | **string** | Button name, required for native_flow. Up to 128 UTF-8 bytes. | [optional]
**params_json** | **string** | Native-flow response parameters as a JSON object string (native_flow only), up to 8192 UTF-8 bytes. For quick_reply and single_select, provide params_json.id or selected_id. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
