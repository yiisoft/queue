<?php

declare(strict_types=1);

namespace Yiisoft\Queue\Middleware\Push;

use Yiisoft\Queue\Adapter\AdapterInterface;
use Yiisoft\Queue\Message\Message;

/**
 * @internal
 */
final class AdapterPushHandler implements PushHandlerInterface
{
    public function __construct(
        private readonly AdapterInterface $adapter,
    ) {}

    public function handlePush(Message $message): Message
    {
        return $this->adapter->push($message);
    }
}
