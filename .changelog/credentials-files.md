refactor(credentials): read credential and config files through the internal file system module

A credentials file is now refused with an `AnthropicException` if anyone but its owner can access it, which used to be a warning, or if it belongs to another user who is not root. So are a config file and an `active_config` that other users can change. A profile name may now contain any character that a file name may, as in `a..b`. `HOME` must be an absolute path. A `..` in a path is resolved before symlinks, and a path can no longer be a stream wrapper URL such as `phar://`.
