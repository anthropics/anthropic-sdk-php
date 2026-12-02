fix(bedrock): report a missing `aws/aws-sdk-php` when a stream starts, not while it is read

A Bedrock client needs `aws/aws-sdk-php`, with its `bedrock-runtime` service, to decode a streamed response. When the package is not installed, or that service was removed with `Aws\Script\Composer\Composer::removeUnusedServices`, the exception now comes from the call that starts the stream, such as `createStream()`, instead of from the first iteration over the stream. Its class and message are unchanged.
