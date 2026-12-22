<?php

declare(strict_types=1);

namespace Yiisoft\Queue\Middleware\FailureHandling;

use Yiisoft\Arrays\ArrayHelper;
use Yiisoft\Queue\Message\Envelope;
use Yiisoft\Queue\Message\MessageInterface;

use function array_key_exists;
use function is_array;

/**
 * @phpstan-import-type MessagePayload from MessageInterface
 *
 * @phpstan-type FailureMeta = array<string, MessagePayload>
 *
 * @extends Envelope<array{
 *     yii-failure: FailureMeta,
 *     ...<string, MessagePayload>
 * }>
 */
final class FailureEnvelope extends Envelope
{
    public const META_FAILURE = 'yii-failure';

    /**
     * @var FailureMeta
     */
    private array $failureMeta;

    /**
     * @param FailureMeta $failureMeta
     */
    public function __construct(MessageInterface $message, array $failureMeta = [])
    {
        /** @var FailureMeta $mergedFailureMeta */
        $mergedFailureMeta = $failureMeta === []
            ? self::getFailureMetaFromMessage($message)
            : ArrayHelper::merge(
                self::getFailureMetaFromMessage($message),
                $failureMeta,
            );
        $this->failureMeta = $mergedFailureMeta;

        parent::__construct($message, [
            self::META_FAILURE => $this->failureMeta,
        ]);
    }

    /**
     * @return FailureMeta
     */
    public function getFailureMeta(): array
    {
        return $this->failureMeta;
    }

    /**
     * @param MessagePayload $default
     *
     * @return MessagePayload
     */
    public function getFailureMetaValue(string $key, mixed $default = null): mixed
    {
        return $this->failureMeta[$key] ?? $default;
    }

    public static function fromMessage(MessageInterface $message): static
    {
        return new self(
            $message,
            self::getFailureMetaFromMessage($message),
        );
    }

    /**
     * @return FailureMeta
     */
    private static function getFailureMetaFromMessage(MessageInterface $message): array
    {
        $meta = $message->getMeta();
        if (array_key_exists(self::META_FAILURE, $meta)) {
            /** @var FailureMeta $result */
            $result = $meta[self::META_FAILURE];
            return is_array($result) ? $result : [];
        }
        return [];
    }
}
