# # TokenTransferActivity

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**type** | **string** | Activity type | [optional]
**id** | **int** | Internal TzKT id.   **[sortable]** | [optional]
**level** | **int** | Level of the block, at which the token transfer was made.   **[sortable]** | [optional]
**timestamp** | **\DateTime** | Timestamp of the block, at which the token transfer was made. | [optional]
**token** | [**\Tzkt\Model\TokenTransferActivityAllOfToken**](TokenTransferActivityAllOfToken.md) |  |
**from** | [**\Tzkt\Model\TokenTransferActivityAllOfFrom**](TokenTransferActivityAllOfFrom.md) |  | [optional]
**from_entrypoint** | **string** | Address entrypoint, specified when sending tokens. | [optional]
**to** | [**\Tzkt\Model\TokenTransferActivityAllOfTo**](TokenTransferActivityAllOfTo.md) |  | [optional]
**to_entrypoint** | **string** | Address entrypoint, specified when sending tokens. | [optional]
**amount** | **string** | Amount of tokens transferred (raw value, not divided by &#x60;decimals&#x60;).   **[sortable]** | [optional]
**transaction_id** | **int** | Internal TzKT id of the transaction operation, caused the token transfer. | [optional]
**origination_id** | **int** | Internal TzKT id of the origination operation, caused the token transfer. | [optional]
**migration_id** | **int** | Internal TzKT id of the migration operation, caused the token transfer. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
