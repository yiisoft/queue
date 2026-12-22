<?php

declare(strict_types=1);

namespace Yiisoft\Queue\Stubs;

use Yiisoft\Queue\Message\Envelope;
use Yiisoft\Queue\Message\MessageInterface;
use Yiisoft\Queue\MessageStatus;
use Yiisoft\Queue\QueueProducerInterface;

/**
 * Stub queue producer.
 */
final class StubQueueProducer implements QueueProducerInterface
{
    public function __construct(private string $queueName = 'default') {}

    public function push(Envelope|MessageInterface $message): MessageInterface
    {
        return $message instanceof Envelope ? $message->toMessage() : $message;
    }

    public function status(string|int $id): MessageStatus
    {
        return MessageStatus::DONE;
    }

    public function getQueueName(): string
    {
        return $this->queueName;
    }
}
