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

use Blockberg\Media\Access\DenyAll;
use Blockberg\Media\Config;
use Psr\Container\ContainerInterface;
use Psr\EventDispatcher\EventDispatcherInterface;
use Yiisoft\Aliases\Aliases;
use Yiisoft\Csrf\CsrfTokenInterface;
use Yiisoft\User\CurrentUser;

/**
 * The settings from the params of the application.
 *
 * @internal
 */
final class ParamsConfigFactory implements ConfigFactory
{
    /**
     * @param array{permission: ?string, folder: string, url: string, options: array<string, mixed>} $settings
     */
    public function __construct(
        private readonly array $settings,
        private readonly Aliases $aliases,
        private readonly CurrentUser $user,
        private readonly CsrfTokenInterface $token,
        private readonly EventDispatcherInterface $events,
        private readonly ContainerInterface $container,
    ) {
    }

    public function create(): Config
    {
        $permission = $this->settings['permission'];

        $floes = array_map(
            fn (mixed $floe): mixed => is_string($floe) ? $this->container->get($floe) : $floe,
            $this->settings['options']['floes'] ?? [],
        );

        return new Config(...['floes' => $floes] + $this->settings['options'] + [
            'folder' => $this->aliases->get($this->settings['folder']),
            'url' => $this->aliases->get($this->settings['url']),
            'access' => $permission === null ? new DenyAll() : new UserAccess($this->user, $permission),
            'csrf' => new CsrfBridge($this->token),
            'events' => $this->events,
        ]);
    }
}
