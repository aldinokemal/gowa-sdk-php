# VoiceCallDetailsMedia

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**relay_port** | **int** | Relay port that completed the handshake | [optional]
**codec** | **string** | Outbound audio codec | [optional]
**packets_sent** | **int** | Audio and video RTP packets sent |
**packets_received** | **int** | Authenticated RTP packets received |
**auth_failures** | **int** | Media packets that failed authentication |
**unknown_payloads** | **int** | Authenticated RTP packets with an unsupported payload type |
**late_audio** | **int** | Audio dropped as late or duplicate |
**decode_failures** | **int** | Audio packets the codec could not decode |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
