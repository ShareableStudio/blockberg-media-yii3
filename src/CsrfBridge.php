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

use Blockberg\Media\Security\Csrf;
use Yiisoft\Csrf\CsrfTokenInterface;

/**
 * Yii's own token, so one header satisfies its middleware and the library.
 */
final class CsrfBridge implements Csrf
{
    public function __construct(
        private readonly CsrfTokenInterface $token,
    ) {
    }

    public function token(): string
    {
        return $this->token->getValue();
    }

    public function check(string $token): bool
    {
        return $token !== '' && $this->token->validate($token);
    }
}
