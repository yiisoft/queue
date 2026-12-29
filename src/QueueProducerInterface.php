<?php

declare(strict_types=1);

namespace Yiisoft\Queue;

use Yiisoft\Queue\Message\Envelope;
use Yiisoft\Queue\Message\MessageInterface;

/**
 * Produces messages and obtains their delivery status.
 */
interface QueueProducerInterface
{
    /**
     * Pushes a message or an envelope to the queue and returns its possibly enriched message representation.
     *
     * An envelope is converted to a message with its metadata merged before the push pipeline runs.
     *
     * @param Envelope<*>|MessageInterface $message The message or envelope to push.
     */
    public function push(Envelope|MessageInterface $message): MessageInterface;

    /** Returns the status of a message ID. */
    public function status(string|int $id): MessageStatus;

    /** Returns the logical queue name. */
    public function getQueueName(): string;
}
