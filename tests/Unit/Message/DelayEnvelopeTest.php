<?php

declare(strict_types=1);

namespace Yiisoft\Queue\Tests\Unit\Message;

use PHPUnit\Framework\TestCase;
use Yiisoft\Queue\Message\DelayEnvelope;
use Yiisoft\Queue\Message\GenericMessage;
use Yiisoft\Queue\Message\IdEnvelope;

final class DelayEnvelopeTest extends TestCase
{
    public function testDelayEnvelope(): void
    {
        $message = new GenericMessage('test', ['data' => 'value']);
        $delayEnvelope = new DelayEnvelope($message, 300.5);
        $envelopeMessage = $delayEnvelope->toMessage();

        self::assertInstanceOf(GenericMessage::class, $envelopeMessage);
        self::assertSame('test', $envelopeMessage->getType());
        self::assertSame(['data' => 'value'], $envelopeMessage->getPayload());
        self::assertSame(300.5, $delayEnvelope->getDelaySeconds());
        self::assertSame(
            [DelayEnvelope::META_DELAY_SECONDS => 300.5],
            $envelopeMessage->getMeta(),
        );
    }

    public function testFromMessage(): void
    {
        $delayEnvelope = DelayEnvelope::fromMessage(
            (new GenericMessage('test', ['data' => 'value']))
                ->withMeta([DelayEnvelope::META_DELAY_SECONDS => 150]),
        );

        self::assertSame(150.0, $delayEnvelope->getDelaySeconds());
        self::assertSame('test', $delayEnvelope->getType());
        self::assertSame(['data' => 'value'], $delayEnvelope->getPayload());
        self::assertSame(150.0, $delayEnvelope->getMeta()[DelayEnvelope::META_DELAY_SECONDS]);
    }

    public function testFromMessageWithoutDelay(): void
    {
        $message = new GenericMessage('test', ['data' => 'value']);
        $delayEnvelope = DelayEnvelope::fromMessage($message);

        self::assertSame(0.0, $delayEnvelope->getDelaySeconds());
    }

    public function testConstructorAcceptsEnvelope(): void
    {
        $message = new GenericMessage('test', ['data' => 'value']);
        $delayEnvelope = new DelayEnvelope(
            new IdEnvelope($message, 'test-id'),
            150.0,
        );

        self::assertSame('test-id', $delayEnvelope->getMeta()[IdEnvelope::META_ID]);
        self::assertSame(150.0, $delayEnvelope->getMeta()[DelayEnvelope::META_DELAY_SECONDS]);
    }

    public function testFromMessageAcceptsEnvelope(): void
    {
        $message = new GenericMessage('test', ['data' => 'value']);
        $delayEnvelope = new DelayEnvelope($message, 150.0);

        $restored = DelayEnvelope::fromMessage($delayEnvelope);

        self::assertSame(150.0, $restored->getDelaySeconds());
    }
}
