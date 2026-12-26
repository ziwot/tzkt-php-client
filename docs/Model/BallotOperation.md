# # BallotOperation

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**type** | **string** | Type of the operation, &#x60;ballot&#x60; - is used to vote for a proposal in a given voting cycle | [optional]
**id** | **int** | Unique ID of the operation, stored in the TzKT indexer database | [optional]
**level** | **int** | The height of the block from the genesis block, in which the operation was included | [optional]
**timestamp** | **\DateTime** | Datetime of the block, in which the operation was included (ISO 8601, e.g. &#x60;2020-02-20T02:40:57Z&#x60;) | [optional]
**block** | **string** | Hash of the block, in which the operation was included |
**hash** | **string** | Hash of the operation |
**period** | [**\Tzkt\Model\BallotOperationAllOfPeriod**](BallotOperationAllOfPeriod.md) |  |
**proposal** | [**\Tzkt\Model\BallotOperationAllOfProposal**](BallotOperationAllOfProposal.md) |  |
**delegate** | [**\Tzkt\Model\BallotOperationAllOfDelegate**](BallotOperationAllOfDelegate.md) |  |
**voting_power** | **int** | Baker&#39;s voting power | [optional]
**vote** | **string** | Vote, given in the ballot (&#x60;yay&#x60;, &#x60;nay&#x60;, or &#x60;pass&#x60;) |
**quote** | [**\Tzkt\Model\BallotOperationAllOfQuote**](BallotOperationAllOfQuote.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
