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

use Blockberg\Media\Config;

/**
 * Makes the settings of the library for each request. The container keeps what it makes, and a worker serves many
 * users with it: a `Config` in the container would give the folder of the first user to all of them.
 */
interface ConfigFactory
{
    public function create(): Config;
}
