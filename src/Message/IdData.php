<?php

declare(strict_types=1);

namespace Yiisoft\Queue\Message;

use function is_int;
use function is_string;

/**
 * Message metadata data object for a message identifier.
 *
 * @phpstan-import-type MessageMeta from Message
 */
final class IdData implements MessageMetaEnricherInterface
{
    public const META_KEY = 'yii-id';

    /**
     * @var non-empty-string|int|null
     */
    public readonly string|int|null $id;

    /**
     * @param string|int|null $id Message identifier. An empty string is treated as `null`.
     */
    public function __construct(string|int|null $id)
    {
        $this->id = $id === '' ? null : $id;
    }

    /**
     * Creates a data object from the message metadata.
     */
    public static function fromMessage(Message $message): self
    {
        $rawId = $message->getMeta()[self::META_KEY] ?? null;

        $id = match (true) {
            $rawId === null => null, // don't remove this branch: it's important for compute speed
            is_string($rawId),
            is_int($rawId) => $rawId,
            default => null,
        };

        return new self($id);
    }

    /**
     * @param MessageMeta $meta
     *
     * @return MessageMeta
     */
    public function enrich(array $meta, Message $message): array
    {
        return [...$meta, self::META_KEY => $this->id];
    }
}
