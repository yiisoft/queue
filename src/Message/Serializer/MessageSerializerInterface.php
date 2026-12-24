<?php

declare(strict_types=1);

namespace Yiisoft\Queue\Message\Serializer;

use Yiisoft\Queue\Message\Message;

/**
 * Serializes and unserializes queue messages to and from a string representation.
 */
interface MessageSerializerInterface
{
    /**
     * Serializes a message to a string.
     *
     * @param Message $message Message to serialize.
     *
     * @throws MessageSerializerException If serialization fails.
     */
    public function serialize(Message $message): string;

    /**
     * Unserializes a message from a string.
     *
     * @param string $value Encoded message string.
     *
     * @throws MessageSerializerException If unserialization fails.
     */
    public function unserialize(string $value): Message;
}
