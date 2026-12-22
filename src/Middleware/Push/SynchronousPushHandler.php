<?php

declare(strict_types=1);

namespace Yiisoft\Queue\Middleware\Push;

use Yiisoft\Queue\Message\Envelope;
use Yiisoft\Queue\Message\MessageInterface;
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

    public function handlePush(Envelope|MessageInterface $message): MessageInterface
    {
        if ($message instanceof Envelope) {
            $message = $message->toMessage();
        }

        $this->worker->process($message, $this->queueName);

        return $message;
    }
}
