# ForwardMessageRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**scheduled_at** | **\DateTime** | RFC3339 time of the first send. Must be in the future. The first send always happens at this time, even if it falls outside &#x60;weekdays&#x60; or &#x60;day_of_month&#x60;; those set the repeats that follow. | [optional]
**timezone** | **string** | IANA timezone used to compute recurring runs. Required when scheduled_at is set. | [optional]
**recurrence** | **string** | How often to repeat the send | [optional] [default to 'once']
**weekdays** | **int[]** | Days to send on, 0&#x3D;Sunday through 6&#x3D;Saturday. Required when recurrence is weekly. | [optional]
**day_of_month** | **int** | Day of the month to send on, clamped to the month&#39;s last day. Required when recurrence is monthly. | [optional]
**end_at** | **\DateTime** | Recurring only. No sends happen after this time; must be after scheduled_at. | [optional]
**occurrence_limit** | **int** | Recurring only. Stop after this many sends. | [optional]
**phone** | **string** | Destination phone number or group JID |
**duration** | **int** | Optional disappearing message duration override (0, 86400, 604800, 7776000) | [optional]
**force_reupload** | **bool** | Skip media reference reuse and re-upload media before sending | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
