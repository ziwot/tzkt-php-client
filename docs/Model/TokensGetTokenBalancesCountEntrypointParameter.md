# # TokensGetTokenBalancesCountEntrypointParameter

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**eq** | **string** | **Equal** filter mode (optional, i.e. &#x60;param.eq&#x3D;123&#x60; is the same as &#x60;param&#x3D;123&#x60;). \\ Specify a UTF8 string to get items where the specified field is equal to the specified value.  Example: &#x60;?entrypoint&#x3D;abc&#x60;. | [optional]
**ne** | **string** | **Not equal** filter mode. \\ Specify a UTF8 string to get items where the specified field is not equal to the specified value.  Example: &#x60;?entrypoint.ne&#x3D;abc&#x60;. | [optional]
**in** | **string[]** | **In list** (any of) filter mode. \\ Specify a comma-separated list of UTF8 strings to get items where the specified field is equal to one of the specified values.  Example: &#x60;?entrypoint.in&#x3D;bla,bal,abl&#x60;. | [optional]
**ni** | **string[]** | **Not in list** (none of) filter mode. \\ Specify a comma-separated list of UTF8 strings to get items where the specified field is not equal to all the specified values.  Example: &#x60;?entrypoint.ni&#x3D;bla,bal,abl&#x60;. | [optional]
**null** | **bool** | **Is null** filter mode. \\ Use this mode to get items where the specified field is null or not.  Example: &#x60;?entrypoint.null&#x60; or &#x60;?entrypoint.null&#x3D;false&#x60;. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
