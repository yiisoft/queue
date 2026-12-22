<?php

declare(strict_types=1);

namespace Yiisoft\Queue\Middleware\Push;

use Yiisoft\Queue\Adapter\AdapterInterface;
use Yiisoft\Queue\Message\Envelope;
use Yiisoft\Queue\Message\MessageInterface;

/**
 * @internal
 */
final class AdapterPushHandler implements PushHandlerInterface
{
    public function __construct(
        private readonly AdapterInterface $adapter,
    ) {}

    public function handlePush(Envelope|MessageInterface $message): MessageInterface
    {
        if ($message instanceof Envelope) {
            $message = $message->toMessage();
        }

        return $this->adapter->push($message);
    }
}
