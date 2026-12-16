# SendLinkRequest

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
**phone** | **string** | Phone number with country code | [optional]
**link** | **string** | Link to send | [optional]
**preview_title** | **string** | A nonempty preview field replaces automatic metadata. Leave all three empty or omit them for automatic previews. | [optional]
**preview_description** | **string** | Description for a custom link preview. | [optional]
**preview_thumbnail_url** | **string** | Public HTTP or HTTPS URL for a JPEG, PNG or WebP thumbnail. URLs with user information require HTTPS. | [optional]
**caption** | **string** | Caption to send | [optional]
**is_forwarded** | **bool** | Whether this is a forwarded message | [optional]
**duration** | **int** | Disappearing message duration in seconds. Allowed values: 0 (no expiry), 86400 (24h), 604800 (7d), 7776000 (90d). | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
