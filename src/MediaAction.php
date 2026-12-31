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

use Blockberg\Media\MediaLibrary;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

/** @internal */
final class MediaAction implements RequestHandlerInterface
{
    public function __construct(
        private readonly ConfigFactory $configs,
    ) {
    }

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        return (new MediaLibrary($this->configs->create()))->handle($request);
    }
}
