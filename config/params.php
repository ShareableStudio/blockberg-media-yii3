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

return [
    'blockberg/media-yii3' => [
        // The address of the library; the route is named "blockberg/media".
        'path' => '/blockberg-media',

        // Middlewares of the route: name => class. The library checks a CSRF token itself.
        'middlewares' => [],

        // A permission of the application, asked with CurrentUser::can(). A rule gets the parameters "permission" and
        // "path". Without it everything is refused.
        'permission' => null,

        // The folder with the files, and its address. Aliases are resolved.
        'folder' => '@public/uploads',
        'url' => '@baseUrl/uploads',

        // Any other option of Blockberg\Media\Config, for example 'slugNames' => true.
        // Floes are named by their class and made by the container: 'floes' => [App\Media\DatedNames::class].
        'options' => [],
    ],
];
