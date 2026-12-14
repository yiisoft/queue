<?php

declare(strict_types=1);

namespace Yiisoft\Queue\Message;

/**
 * Represents a queue message with a type identifier, payload data, and metadata.
 *
 * @phpstan-type MessagePayload = scalar|null|array<scalar|null|MessagePayload>
 * @phpstan-type MessageMeta = array<string, MessagePayload>
 */
interface MessageInterface
{
    /**
     * Creates a new message instance from the given type and payload data.
     *
     * @param non-empty-string $type Message type. Must be a non-empty string.
     * @param MessagePayload $payload Message payload data. Must contain only `null`, scalars (`bool`, `int`, `float`,
     * `string`), or arrays composed of the same types recursively.
     *
     * @return static Instance of the called class with the given type and payload.
     */
    public static function fromPayload(string $type, bool|int|float|string|array|null $payload): static;

    /**
     * Returns message type.
     *
     * @return non-empty-string Message type. Always a non-empty string.
     */
    public function getType(): string;

    /**
     * Returns payload data.
     *
     * @return MessagePayload Payload data containing only `null`, scalars (`bool`, `int`, `float`, `string`), or arrays
     * composed of the same types recursively.
     */
    public function getPayload(): bool|int|float|string|array|null;

    /**
     * Returns message metadata: timings, attempt count, metrics, etc. Keys are always strings.
     *
     * @return MessageMeta Metadata containing only `null`, scalars (`bool`, `int`, `float`, `string`), or arrays
     * composed of the same types recursively.
     */
    public function getMeta(): array;

    /**
     * Returns a new instance with the given message metadata.
     *
     * @param MessageMeta $meta Metadata containing only `null`, scalars (`bool`, `int`, `float`, `string`), or arrays
     * composed of the same types recursively.
     *
     * @return static New instance with the given metadata.
     */
    public function withMeta(array $meta): static;
}
