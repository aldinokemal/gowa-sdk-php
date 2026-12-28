# ChatwootDeviceConfig

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**device_id** | **string** |  | [optional]
**device_jid** | **string** | WhatsApp JID of the device; stamped automatically at login (empty before pairing) | [optional]
**chatwoot_url** | **string** |  | [optional]
**account_id** | **int** |  | [optional]
**inbox_id** | **int** |  | [optional]
**api_token** | **string** | An empty token stays empty. A set token is masked as **** with a four-character suffix for tokens longer than four characters. | [optional]
**enabled** | **bool** |  | [optional]
**webhook_url** | **string** | URL to set on this device&#39;s Chatwoot inbox so agent replies route back to this device | [optional]
**webhook_secret_set** | **bool** | Whether this device has its own webhook secret (the secret itself is never returned) | [optional]
**sign_msg** | **bool** | This device&#39;s agent signature setting, or null while CHATWOOT_SIGN_MSG applies | [optional]
**sign_delimiter** | **string** | This device&#39;s signature delimiter, or null while CHATWOOT_SIGN_DELIMITER applies | [optional]
**inbox_created** | **bool** | Only on a PUT with &#x60;auto_create&#x60; that resolved the inbox; true when a new inbox was created | [optional]
**created_at** | **\DateTime** |  | [optional]
**updated_at** | **\DateTime** |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
