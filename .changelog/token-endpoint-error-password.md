fix(credentials): keep a base URL's password out of token endpoint errors

A token endpoint URL that holds an `@` is left out of the `Token endpoint URL must use HTTPS` error. `Token exchange request failed` and `Refresh token request failed` also leave out the HTTP client's reason when that URL or the reason itself holds an `@`, as a reason that quotes a proxy URL can. The reason is still on the previous exception. A URL that the PSR-17 request factory can't parse now fails with the same `OAuthException`, and the factory's `InvalidArgumentException` is its previous exception.
