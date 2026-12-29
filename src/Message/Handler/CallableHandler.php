<?php

declare(strict_types=1);

namespace Yiisoft\Queue\Message\Handler;

use Yiisoft\Queue\Message\Message;

/**
 * Handles a message by invoking the given callable.
 *
 * @internal
 */
final class CallableHandler implements HandlerInterface
{
    /**
     * @param callable(Message): void $handler Callable invoked to handle a message.
     */
    public function __construct(
        private readonly mixed $handler,
    ) {}

    public function handle(Message $message): void
    {
        ($this->handler)($message);
    }
}
