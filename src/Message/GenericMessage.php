<?php

declare(strict_types=1);

namespace Yiisoft\Queue\Message;

use InvalidArgumentException;

/**
 * A general-purpose immutable {@see MessageInterface} implementation that holds a message type and its payload data.
 *
 * Prefer creating custom message classes that better express your domain.
 *
 * @phpstan-import-type MessagePayload from MessageInterface
 */
final class GenericMessage extends Message
{
    /**
     * @param non-empty-string $type A message type used to resolve the handler. Must be a non-empty string.
     * @param MessagePayload $payload Message payload data. Must contain only `null`, scalars (`bool`, `int`, `float`,
     * `string`), or arrays composed of the same types recursively.
     */
    public function __construct(
        private readonly string $type,
        private readonly bool|int|float|string|array|null $payload,
    ) {
        if ($this->type === '') {
            throw new InvalidArgumentException('Message type must be a non-empty string.');
        }
    }

    public static function fromPayload(string $type, bool|int|float|string|array|null $payload): static
    {
        return new self($type, $payload);
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getPayload(): bool|int|float|string|array|null
    {
        return $this->payload;
    }
}
