<?php

declare(strict_types=1);

namespace Yiisoft\Queue\Message\Serializer;

use Yiisoft\Queue\Message\MessageInterface;

/**
 * Encodes and decodes a data array to and from a string.
 *
 * @phpstan-import-type MessagePayload from MessageInterface
 * @phpstan-import-type MessageMeta from MessageInterface
 */
interface MessageEncoderInterface
{
    /**
     * Encodes a data array into a string representation.
     *
     * @param array{type: non-empty-string, payload: MessagePayload, meta: MessageMeta} $data Data to encode. Contains
     * only scalars, nulls, and arrays — no objects or resources including array contents.
     *
     * @return string Encoded string.
     *
     * @throws MessageSerializerException If encoding fails.
     */
    public function encode(array $data): string;

    /**
     * Decodes a string representation back into a value.
     *
     * @param string $value Encoded string.
     *
     * @return mixed Decoded data.
     *
     * @throws MessageSerializerException If decoding fails.
     */
    public function decode(string $value): mixed;
}
