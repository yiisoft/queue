<?php

declare(strict_types=1);

namespace Yiisoft\Queue\Middleware\FailureHandling;

use Yiisoft\Arrays\ArrayHelper;
use Yiisoft\Queue\Message\Message;
use Yiisoft\Queue\Message\MessageMetaEnricherInterface;

use function array_key_exists;
use function is_array;

/**
 * Message metadata data object for failure handling.
 *
 * @phpstan-import-type MessagePayload from Message
 * @phpstan-import-type MessageMeta from Message
 *
 * @phpstan-type FailureMeta = array<string, MessagePayload>
 */
final class FailureData implements MessageMetaEnricherInterface
{
    public const META_KEY = 'yii-failure';

    /**
     * @param FailureMeta $failureMeta
     */
    public function __construct(
        public readonly array $failureMeta = [],
    ) {}

    /**
     * Creates a data object from the message metadata.
     */
    public static function fromMessage(Message $message): self
    {
        return new self(self::getFailureMetaFromMeta($message->getMeta()));
    }

    /**
     * @template TDefault
     *
     * @param TDefault $default
     *
     * @return MessagePayload|TDefault
     */
    public function getValue(string $key, mixed $default = null): mixed
    {
        return $this->failureMeta[$key] ?? $default;
    }

    /**
     * @param MessageMeta $meta
     *
     * @return MessageMeta
     */
    public function enrich(array $meta, Message $message): array
    {
        /** @var FailureMeta $merged */
        $merged = ArrayHelper::merge(
            self::getFailureMetaFromMeta($meta),
            $this->failureMeta,
        );

        return [
            ...$meta,
            self::META_KEY => $merged,
        ];
    }

    /**
     * @param MessageMeta $meta
     *
     * @return FailureMeta
     */
    private static function getFailureMetaFromMeta(array $meta): array
    {
        if (array_key_exists(self::META_KEY, $meta)) {
            $result = $meta[self::META_KEY];
            /** @var FailureMeta $result */
            return is_array($result) ? $result : [];
        }
        return [];
    }
}
