<?php

declare(strict_types=1);

namespace Yiisoft\Queue;

use Yiisoft\Queue\Message\Message;

/** Produces messages and obtains their delivery status. */
interface QueueProducerInterface
{
    /** Pushes a message and returns its possibly enriched representation. */
    public function push(Message $message): Message;

    /** Returns the status of a message ID. */
    public function status(string|int $id): MessageStatus;

    /** Returns the logical queue name. */
    public function getQueueName(): string;
}
