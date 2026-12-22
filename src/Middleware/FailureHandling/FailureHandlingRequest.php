<?php

declare(strict_types=1);

namespace Yiisoft\Queue\Middleware\FailureHandling;

use Throwable;
use Yiisoft\Queue\Message\Envelope;
use Yiisoft\Queue\Message\MessageInterface;

/**
 * Request passed through the failure handling middleware pipeline.
 */
final class FailureHandlingRequest
{
    public function __construct(
        private MessageInterface $message,
        private Throwable $exception,
        private string $queueName,
    ) {}

    public function getMessage(): MessageInterface
    {
        return $this->message;
    }

    public function getException(): Throwable
    {
        return $this->exception;
    }

    /** Logical name of the queue which executed the message. */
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

    public function withException(Throwable $exception): self
    {
        $instance = clone $this;
        $instance->exception = $exception;
        return $instance;
    }

    public function withQueueName(string $queueName): self
    {
        $instance = clone $this;
        $instance->queueName = $queueName;
        return $instance;
    }
}
