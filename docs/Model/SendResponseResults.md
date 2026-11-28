# SendResponseResults

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**message_id** | **string** | Omitted for scheduled sends | [optional]
**status** | **string** |  | [optional]
**schedule_id** | **string** | Scheduled sends only. Use it with the /send/schedules routes. | [optional]
**scheduled_at** | **\DateTime** | Scheduled sends only. The first send time. | [optional]
**next_run_at** | **\DateTime** | Scheduled sends only. When the worker sends next. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
