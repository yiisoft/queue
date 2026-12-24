<?php

declare(strict_types=1);

namespace Yiisoft\Queue\Middleware\FailureHandling;

use Throwable;
use Yiisoft\Queue\Message\Message;

final class FailureHandlingRequest
{
    public function __construct(
        private Message $message,
        private Throwable $exception,
        private string $queueName,
    ) {}

    public function getMessage(): Message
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

    public function withMessage(Message $message): self
    {
        $instance = clone $this;
        $instance->message = $message;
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
