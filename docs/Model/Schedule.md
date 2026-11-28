# Schedule

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** |  | [optional]
**message_type** | **string** |  | [optional]
**phone** | **string** |  | [optional]
**summary** | **string** | Short preview of the message | [optional]
**status** | **string** | - &#x60;active&#x60;: waiting for its next run - &#x60;running&#x60;: claimed by the worker and sending - &#x60;paused&#x60;: held until resumed - &#x60;completed&#x60;: no runs left - &#x60;failed&#x60;: gave up after retries or a validation error - &#x60;cancelled&#x60;: cancelled by the user | [optional]
**scheduled_at** | **\DateTime** |  | [optional]
**next_run_at** | **\DateTime** | Omitted when no run is left | [optional]
**timezone** | **string** |  | [optional]
**recurrence** | **string** |  | [optional]
**weekdays** | **int[]** |  | [optional]
**day_of_month** | **int** |  | [optional]
**end_at** | **\DateTime** |  | [optional]
**occurrence_limit** | **int** |  | [optional]
**occurrence_count** | **int** | Number of successful sends so far | [optional]
**attempts** | **int** | Failed attempts for the current run | [optional]
**last_run_at** | **\DateTime** |  | [optional]
**last_message_id** | **string** |  | [optional]
**last_error** | **string** |  | [optional]
**created_at** | **\DateTime** |  | [optional]
**updated_at** | **\DateTime** |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
