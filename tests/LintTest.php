<?php

// File system access goes through `src/Core/SecureFs` and processes through `src/Core/SecureProcess`.
// A ban sees a function that a class under `src` calls by name, and not `new SplFileObject`, backticks or `require`.

// A ban parses all of `src`, which takes more than PHP's default limit of 128 MB.
ini_set('memory_limit', -1);

arch('file system access goes through Core\SecureFs', function (): void {
    // The common functions that take a path, and not those that take an open file or only the text of a path.
    expect([
        'chgrp', 'chmod', 'chown', 'copy', 'dir', 'disk_free_space', 'disk_total_space', 'diskfreespace', 'file',
        'file_exists', 'file_get_contents', 'file_put_contents', 'fileatime', 'filectime', 'filegroup', 'fileinode',
        'filemtime', 'fileowner', 'fileperms', 'filesize', 'filetype', 'finfo_file', 'fopen', 'glob', 'hash_file',
        'hash_hmac_file', 'is_dir', 'is_executable', 'is_file', 'is_link', 'is_readable', 'is_writable', 'is_writeable',
        'lchgrp', 'lchown', 'link', 'linkinfo', 'lstat', 'md5_file', 'mime_content_type', 'mkdir', 'move_uploaded_file',
        'opendir', 'parse_ini_file', 'readfile', 'readlink', 'realpath', 'rename', 'rmdir', 'scandir', 'sha1_file',
        'stat', 'symlink', 'tempnam', 'tmpfile', 'touch', 'unlink',
    ])->not->toBeUsed()->ignoring([
        'Anthropic\Core\SecureFs\\',
        // It reads `/proc`, and looks programs up on the `PATH`.
        'Anthropic\Core\SecureProcess\\',
    ]);
});

arch('processes are started through Core\SecureProcess', function (): void {
    // The functions that start, replace or signal a process.
    expect(['exec', 'passthru', 'pcntl_exec', 'pcntl_fork', 'popen', 'posix_kill', 'proc_open', 'shell_exec', 'system'])
        ->not->toBeUsed()->ignoring('Anthropic\Core\SecureProcess\\')
    ;
});

arch('a ban sees the calls of the classes that it ignores', function (): void {
    expect(['fopen', 'proc_open'])->toBeUsedIn('Anthropic\Core');
});
