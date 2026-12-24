<?php

declare(strict_types=1);

namespace Yiisoft\Queue\Message;

use function is_array;

/**
 * Base implementation of a queue message providing metadata storage.
 *
 * @phpstan-type MessagePayload = scalar|null|array<scalar|null|MessagePayload>
 * @phpstan-type MessageMeta = array<string, MessagePayload>
 */
abstract class Message
{
    /**
     * @var MessageMeta
     */
    private array $meta = [];

    /**
     * Creates a new message instance from the given type and payload data.
     *
     * @param non-empty-string $type Message type. Must be a non-empty string.
     * @param MessagePayload $payload Message payload data. Must contain only `null`, scalars (`bool`, `int`, `float`,
     * `string`), or arrays composed of the same types recursively.
     *
     * @return static Instance of the called class with the given type and payload.
     */
    abstract public static function fromPayload(string $type, bool|int|float|string|array|null $payload): static;

    /**
     * Returns message type.
     *
     * @return non-empty-string Message type. Always a non-empty string.
     */
    abstract public function getType(): string;

    /**
     * Returns payload data.
     *
     * @return MessagePayload Payload data containing only `null`, scalars (`bool`, `int`, `float`, `string`), or arrays
     * composed of the same types recursively.
     */
    abstract public function getPayload(): bool|int|float|string|array|null;

    /**
     * Returns message metadata: timings, attempt count, metrics, etc. Keys are always strings.
     *
     * @return MessageMeta Metadata containing only `null`, scalars (`bool`, `int`, `float`, `string`), or arrays
     * composed of the same types recursively.
     */
    final public function getMeta(): array
    {
        return $this->meta;
    }

    /**
     * Returns a new instance with the given metadata or with metadata built by the given enricher.
     *
     * @param MessageMeta|MessageMetaEnricherInterface $meta Metadata containing only `null`, scalars (`bool`, `int`,
     * `float`, `string`), or arrays composed of the same types recursively, or an enricher that builds the metadata
     * from the current metadata and the message.
     *
     * @return static New instance with the resulting metadata.
     */
    final public function withMeta(array|MessageMetaEnricherInterface $meta): static
    {
        $new = clone $this;
        $new->meta = is_array($meta) ? $meta : $meta->enrich($this->meta, $this);
        return $new;
    }
}
