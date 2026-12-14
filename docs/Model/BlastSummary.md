# BlastSummary

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** |  |
**name** | **string** |  |
**message_type** | **string** |  |
**interval_seconds** | **int** |  |
**scheduled_at** | **\DateTime** | Scheduled start time, or creation time when queued to send now. |
**created_at** | **\DateTime** |  |
**updated_at** | **\DateTime** |  |
**status** | [**\SdkWhatsappWebMultiDevice\Model\BlastStatus**](BlastStatus.md) |  |
**total** | **int** |  |
**pending** | **int** |  |
**sending** | **int** |  |
**sent** | **int** |  |
**failed** | **int** |  |
**unknown** | **int** |  |
**cancelled** | **int** |  |
**last_error** | **string** | Most recent error associated with the Blast, when present. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
