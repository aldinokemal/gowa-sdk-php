# BlastPreview

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**sender_ref** | **string** | Opaque reference to the sending account in this slot. Only a full preview on a paired slot returns it. It grants no access. | [optional]
**total** | **int** |  |
**valid** | **int** |  |
**invalid** | **int** |  |
**estimated_duration_seconds** | **int** | Minimum estimate from intervals alone, calculated as &#x60;max(0, valid - 1) * interval_seconds&#x60;. |
**variables** | **string[]** | CSV headers available as template variables, including phone. |
**previews** | [**\SdkWhatsappWebMultiDevice\Model\BlastPreviewPreviewsInner[]**](BlastPreviewPreviewsInner.md) | Rendered messages for the first valid rows. Empty for a CSV-only preview. |
**errors** | [**\SdkWhatsappWebMultiDevice\Model\BlastPreviewErrorsInner[]**](BlastPreviewErrorsInner.md) | First 20 row errors. All invalid rows count toward &#x60;invalid&#x60;. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
