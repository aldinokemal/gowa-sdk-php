# SendMessageRequest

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
**message** | **string** | Message to send | [optional]
**reply_message_id** | **string** | Message ID that you want reply | [optional]
**is_forwarded** | **bool** | Whether this is a forwarded message | [optional]
**duration** | **int** | Disappearing message duration in seconds. Allowed values: 0 (no expiry), 86400 (24h), 604800 (7d), 7776000 (90d). | [optional]
**mentions** | **string[]** | List of phone numbers to mention (ghost mentions - no @ required in message text). Use special keyword \&quot;@everyone\&quot; to mention all group participants. | [optional]
**background_color** | **string** | Background color of a text status. Requires &#x60;phone&#x60; to be &#x60;status@broadcast&#x60; or &#x60;as_group_status&#x60;. | [optional]
**text_color** | **string** | Text color of a text status. Requires &#x60;phone&#x60; to be &#x60;status@broadcast&#x60; or &#x60;as_group_status&#x60;. | [optional]
**font** | **string** | Font of a text status. Requires &#x60;phone&#x60; to be &#x60;status@broadcast&#x60; or &#x60;as_group_status&#x60;. | [optional]
**allow_reshare** | **bool** | Show the reshare button to status viewers. Requires &#x60;phone&#x60; to be &#x60;status@broadcast&#x60; or &#x60;as_group_status&#x60;; GOWA rejects the field for an ordinary message. | [optional]
**as_group_status** | **bool** | Post as a status of the group in &#x60;phone&#x60; instead of a chat message. Only members of that group can see it, and it expires after 24 hours. Requires a group JID and cannot be combined with &#x60;duration&#x60; or &#x60;reply_message_id&#x60;. In a group where only admins can send messages, the account must be an admin. Otherwise GOWA answers 403 with &#x60;GROUP_ADMIN_REQUIRED&#x60;. Check &#x60;group_status&#x60; in &#x60;/app/info&#x60; first; older servers ignore this field and send an ordinary message to the group. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
