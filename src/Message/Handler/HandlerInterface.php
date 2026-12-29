<?php

declare(strict_types=1);

namespace Yiisoft\Queue\Message\Handler;

use Yiisoft\Queue\Message\Message;

/**
 * Handles a message.
 */
interface HandlerInterface
{
    /**
     * Handle the given message.
     */
    public function handle(Message $message): void;
}
