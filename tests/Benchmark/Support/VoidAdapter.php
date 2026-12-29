<?php

declare(strict_types=1);

namespace Yiisoft\Queue\Tests\Benchmark\Support;

use InvalidArgumentException;
use RuntimeException;
use Yiisoft\Queue\Adapter\AdapterInterface;
use Yiisoft\Queue\Message\Serializer\MessageSerializer;
use Yiisoft\Queue\MessageStatus;
use Yiisoft\Queue\Message\IdData;
use Yiisoft\Queue\Message\Message;

final class VoidAdapter implements AdapterInterface
{
    /**
     * @var string A serialized message
     */
    public string $message;

    public function __construct(private readonly MessageSerializer $serializer) {}

    public function runExisting(callable $handlerCallback): void
    {
        $handlerCallback($this->serializer->unserialize($this->message));
    }

    public function status(int|string $id): MessageStatus
    {
        throw new InvalidArgumentException();
    }

    public function push(Message $message): Message
    {
        $this->serializer->serialize($message);

        return $message->withMeta(new IdData(1));
    }

    public function subscribe(callable $handlerCallback): void
    {
        throw new RuntimeException('Method is not implemented');
    }
}
