<?php

declare(strict_types=1);

namespace Yiisoft\Queue\Middleware\Push;

use Yiisoft\Queue\Message\Message;
use Yiisoft\Queue\Worker\WorkerInterface;

/**
 * @internal
 */
final class SynchronousPushHandler implements PushHandlerInterface
{
    public function __construct(
        private readonly WorkerInterface $worker,
        private readonly string $queueName,
    ) {}

    public function handlePush(Message $message): Message
    {
        $this->worker->process($message, $this->queueName);

        return $message;
    }
}
