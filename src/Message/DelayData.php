<?php

declare(strict_types=1);

namespace Yiisoft\Queue\Message;

use function is_array;

/**
 * Message metadata data object for a message delay.
 *
 * @phpstan-import-type MessageMeta from Message
 */
final class DelayData implements MessageMetaEnricherInterface
{
    public const META_KEY = 'yii-delay';

    /**
     * @param float $delaySeconds Delay in seconds.
     */
    public function __construct(
        public readonly float $delaySeconds,
    ) {}

    /**
     * Creates a data object from the message metadata.
     */
    public static function fromMessage(Message $message): self
    {
        $raw = $message->getMeta()[self::META_KEY] ?? null;

        return new self(is_array($raw) ? 0.0 : (float) $raw);
    }

    /**
     * @param MessageMeta $meta
     *
     * @return MessageMeta
     */
    public function enrich(array $meta, Message $message): array
    {
        return [...$meta, self::META_KEY => $this->delaySeconds];
    }
}
