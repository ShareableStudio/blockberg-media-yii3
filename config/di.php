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

use Blockberg\Media\Yii3\ConfigFactory;
use Blockberg\Media\Yii3\ParamsConfigFactory;

/** @var array $params */

return [
    // An application that needs more, such as a folder for each user, gives its own ConfigFactory.
    ConfigFactory::class => [
        'class' => ParamsConfigFactory::class,
        '__construct()' => ['settings' => $params['blockberg/media-yii3']],
    ],
];
