<?php

declare(strict_types=1);

namespace Yiisoft\Queue\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Yiisoft\Queue\Message\IdEnvelope;
use Yiisoft\Queue\Message\GenericMessage;

final class EnvelopeTest extends TestCase
{
    public function testEnvelopeStack(): void
    {
        $message = new GenericMessage('handler', 'test');
        $envelope = new IdEnvelope($message, 'test-id');

        $this->assertEquals('test', $envelope->getPayload());
        $this->assertEquals('test-id', $envelope->getMeta()[IdEnvelope::META_ID]);
    }

    public function testEnvelopeDuplicates(): void
    {
        $message = new GenericMessage('handler', 'test');
        $envelope = new IdEnvelope($message, 'test-id-1');
        $envelope = new IdEnvelope($envelope, 'test-id-2');
        $envelope = new IdEnvelope($envelope, 'test-id-3');

        $this->assertEquals('test', $envelope->getPayload());
        $this->assertEquals('test-id-3', $envelope->getMeta()[IdEnvelope::META_ID]);
    }
}
