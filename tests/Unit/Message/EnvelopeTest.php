<?php

declare(strict_types=1);

namespace Yiisoft\Queue\Tests\Unit\Message;

use PHPUnit\Framework\TestCase;
use Yiisoft\Queue\Message\DelayEnvelope;
use Yiisoft\Queue\Message\Envelope;
use Yiisoft\Queue\Message\GenericMessage;
use Yiisoft\Queue\Message\IdEnvelope;

final class EnvelopeTest extends TestCase
{
    public function testGetMessageContainsMergedMeta(): void
    {
        $message = (new GenericMessage('test', 'payload'))->withMeta(['existing' => 'value']);
        $envelope = new IdEnvelope($message, 'test-id');

        $envelopeMessage = $envelope->toMessage();

        self::assertInstanceOf(GenericMessage::class, $envelopeMessage);
        self::assertSame(
            ['existing' => 'value', IdEnvelope::META_ID => 'test-id'],
            $envelopeMessage->getMeta(),
        );
        self::assertSame('test-id', IdEnvelope::fromMessage($envelopeMessage)->getId());
    }

    public function testConstructorAcceptsEnvelope(): void
    {
        $message = new GenericMessage('test', 'payload');
        $idEnvelope = new IdEnvelope($message, 'test-id');

        $delayEnvelope = new DelayEnvelope($idEnvelope, 5.0);

        self::assertInstanceOf(GenericMessage::class, $delayEnvelope->toMessage());
        self::assertSame('payload', $delayEnvelope->getPayload());
        self::assertSame(
            [IdEnvelope::META_ID => 'test-id', DelayEnvelope::META_DELAY_SECONDS => 5.0],
            $delayEnvelope->getMeta(),
        );
    }

    public function testReadAccessors(): void
    {
        $message = (new GenericMessage('test', ['data' => 'value']))->withMeta(['existing' => 'value']);
        $envelope = new IdEnvelope($message, 'test-id');

        self::assertSame('test', $envelope->getType());
        self::assertSame(['data' => 'value'], $envelope->getPayload());
        self::assertSame(
            ['existing' => 'value', IdEnvelope::META_ID => 'test-id'],
            $envelope->getMeta(),
        );
    }

    public function testNormalizeMessage(): void
    {
        $message = new GenericMessage('test', 'payload');
        $envelope = new IdEnvelope($message, 'test-id');

        self::assertSame($message, Envelope::normalizeMessage($message));

        $normalized = Envelope::normalizeMessage($envelope);
        self::assertInstanceOf(GenericMessage::class, $normalized);
        self::assertSame('test-id', $normalized->getMeta()[IdEnvelope::META_ID]);
    }
}
