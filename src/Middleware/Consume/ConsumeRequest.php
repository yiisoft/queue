<?php

declare(strict_types=1);

namespace Yiisoft\Queue\Middleware\Consume;

use Yiisoft\Queue\Message\Envelope;
use Yiisoft\Queue\Message\MessageInterface;

/**
 * Request passed through the consume middleware pipeline.
 */
final class ConsumeRequest
{
    public function __construct(private MessageInterface $message, private string $queueName) {}

    public function getMessage(): MessageInterface
    {
        return $this->message;
    }

    /** Logical name of the queue currently executing this message. */
    public function getQueueName(): string
    {
        return $this->queueName;
    }

    /**
     * Returns a new request with the given message or envelope.
     *
     * An envelope is converted to a message with its metadata merged.
     *
     * @param Envelope<*>|MessageInterface $message The message or envelope to use.
     */
    public function withMessage(Envelope|MessageInterface $message): self
    {
        $instance = clone $this;
        $instance->message = $message instanceof Envelope ? $message->toMessage() : $message;
        return $instance;
    }

    public function withQueueName(string $queueName): self
    {
        $instance = clone $this;
        $instance->queueName = $queueName;
        return $instance;
    }
}
