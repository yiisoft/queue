<?php

declare(strict_types=1);

namespace Yiisoft\Queue\Message;

use function is_array;

/**
 * Delay envelope allows to set a delay for a message.
 *
 * @phpstan-import-type MessagePayload from MessageInterface
 *
 * @extends Envelope<array{
 *      yii-delay: float,
 *      ...<string, MessagePayload>
 *  }>
 */
final class DelayEnvelope extends Envelope
{
    public const META_DELAY_SECONDS = 'yii-delay';

    public function __construct(Envelope|MessageInterface $message, float $delaySeconds)
    {
        parent::__construct($message, [self::META_DELAY_SECONDS => $delaySeconds]);
    }

    public static function fromMessage(Envelope|MessageInterface $message): static
    {
        $raw = $message->getMeta()[self::META_DELAY_SECONDS] ?? null;
        return new self($message, is_array($raw) ? 0.0 : (float) $raw);
    }

    public function getDelaySeconds(): float
    {
        return $this->getMeta()[self::META_DELAY_SECONDS];
    }
}
