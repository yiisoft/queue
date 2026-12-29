<?php

declare(strict_types=1);

namespace Yiisoft\Queue\Stubs;

use Yiisoft\Queue\Message\Message;
use Yiisoft\Queue\MessageStatus;
use Yiisoft\Queue\QueueProducerInterface;

final class StubQueueProducer implements QueueProducerInterface
{
    public function __construct(private string $queueName = 'default') {}

    public function push(Message $message): Message
    {
        return $message;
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
