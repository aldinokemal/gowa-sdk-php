# BlocklistItem

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**lid** | **string** | Blocklist entry JID as identified by WhatsApp. This can be a phone JID. |
**pn** | **string** | Phone JID when supplied by WhatsApp. | [optional]
**active** | **bool** | True when WhatsApp explicitly marks the entry active. Null denotes unknown activity because whatsmeow maps both false and a missing attribute to false. Only true confirms an active block. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
