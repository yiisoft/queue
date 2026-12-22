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
    public function __construct(Envelope|MessageInterface $message, array $failureMeta = [])
    {
        /** @phpstan-ignore assign.propertyType */
        $this->failureMeta = $failureMeta === []
            ? self::getFailureMetaFromMessage($message)
            : ArrayHelper::merge(
                self::getFailureMetaFromMessage($message),
                $failureMeta,
            );

        /** @phpstan-ignore argument.type */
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
     * @template TDefault
     *
     * @param TDefault $default
     *
     * @return MessagePayload|TDefault
     */
    public function getFailureMetaValue(string $key, mixed $default = null): mixed
    {
        return $this->failureMeta[$key] ?? $default;
    }

    public static function fromMessage(Envelope|MessageInterface $message): static
    {
        return new self($message);
    }

    /**
     * @param Envelope<*>|MessageInterface $message
     *
     * @return FailureMeta
     */
    private static function getFailureMetaFromMessage(Envelope|MessageInterface $message): array
    {
        $meta = $message->getMeta();
        if (array_key_exists(self::META_FAILURE, $meta)) {
            $result = $meta[self::META_FAILURE];
            /** @var FailureMeta $result */
            return is_array($result) ? $result : [];
        }
        return [];
    }
}
