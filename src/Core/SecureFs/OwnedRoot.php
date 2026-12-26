<?php

declare(strict_types=1);

namespace Anthropic\Core\SecureFs;

/**
 * A root this process created. Only such a root can delete itself.
 *
 * @internal
 */
final class OwnedRoot extends Root
{
    /** Removes the directory and everything in it. */
    public function destroy(): void
    {
        $floor = $this->state->floor;
        $name = $floor[count($floor) - 1];
        $parent = $this->state->withFloor(array_slice($floor, 0, -1));
        $remove = static function (Dir $dir) use ($name): void {
            if (Os::DIR !== (Os::lstat($dir->at($name))['mode'] & Os::TYPE)) {
                throw new SecureFsException(ErrorCode::NotADirectory, '');
            }
            Lookup::removeEntry($dir, $name);
        };

        try {
            Lookup::lookup($parent, [$name], '', $remove, followLeaf: false, changes: true);
        } catch (SecureFsException $e) {
            Lookup::absent($e) || throw $e;
        }
    }
}
