fix(client): raise APIConnectionException for more dropped connections

A connection that drops now raises `APIConnectionException` in these places too:

- A token request, for workload identity federation or with a refresh token. It raised `OAuthException` with status 0, or a plain `RuntimeException` with some HTTP clients, so code that catches `OAuthException` to handle a dropped connection has to catch `APIConnectionException`. A token request that is refused still raises `OAuthException` with its status, even when the body of the response is cut off.
- A Bedrock stream, which raised `APIStatusException` with the type `api_error`. An error that Bedrock sends in the stream keeps its type.
- A Bedrock `countTokens` call and a message that `RefusalFallbackMiddleware` reads, which raised a plain `RuntimeException` with some HTTP clients.
- A stream that `RefusalFallbackMiddleware` reads and that ends short of its `Content-Length`, which ended as if it were complete.
