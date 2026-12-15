# NewsletterMediaDownloadResponseResults

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**server_id** | **int** |  | [optional]
**message_id** | **string** |  | [optional]
**status** | **string** |  | [optional]
**media_type** | **string** |  | [optional]
**mime_type** | **string** |  | [optional]
**filename** | **string** |  | [optional]
**file_path** | **string** | Relative GOWA path under statics/media for local or S3 storage. Use file_url to fetch the file. | [optional]
**file_url** | **string** | URL for the saved file under /statics. Send Basic Auth when /app/info reports statics_require_auth as true. | [optional]
**file_size** | **int** |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
