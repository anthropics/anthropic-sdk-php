<?php

namespace Tests\Core\SecureFs;

use PHPUnit\Framework\Attributes\CoversNothing;

/**
 * @internal
 */
#[CoversNothing]
final class SecureFsPortableTest extends SecureFsTest
{
    protected const ANCHORING = false;
}
