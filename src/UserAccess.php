<?php

/**
 * This file is part of Blockberg Media.
 *
 * @copyright 2026 Shareable.Studio
 * @author    Yang <yang@shareable.studio>
 * @link      https://blockberg.dev
 * @license   MIT (see LICENSE)
 */

declare(strict_types=1);

namespace Blockberg\Media\Yii3;

use Blockberg\Media\Access\Access;
use Blockberg\Media\Access\Permission;
use Blockberg\Media\Storage\StoragePath;
use Yiisoft\User\CurrentUser;

/**
 * Asks for a permission of the application, with the permission and the path as parameters for its rules.
 */
final class UserAccess implements Access
{
    public function __construct(
        private readonly CurrentUser $user,
        private readonly string $permission,
    ) {
    }

    public function allows(Permission $permission, StoragePath $path): bool
    {
        return $this->user->can($this->permission, ['permission' => $permission, 'path' => $path]);
    }
}
