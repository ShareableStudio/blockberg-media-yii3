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

use Blockberg\Media\Yii3\MediaAction;
use Yiisoft\Http\Method;
use Yiisoft\Router\Route;

/** @var array $params */

$settings = $params['blockberg/media-yii3'];

return [
    Route::methods([Method::GET, Method::POST], $settings['path'])
        ->middleware(...array_values(array_filter($settings['middlewares'])))
        ->action([MediaAction::class, 'handle'])
        ->name('blockberg/media'),
];
