<?php

declare(strict_types=1);

namespace Yiisoft\Queue\Tests\Unit\Middleware\Consume;

use Yiisoft\Queue\Message\GenericMessage;
use Yiisoft\Queue\Message\IdEnvelope;
use Yiisoft\Queue\Middleware\Consume\ConsumeRequest;
use Yiisoft\Queue\QueueProducerInterface;
use Yiisoft\Queue\Tests\TestCase;

final class ConsumeRequestTest extends TestCase
{
    public function testImmutable(): void
    {
        $message = new GenericMessage('test', 'test');
        $queue = $this->createMock(QueueProducerInterface::class);
        $consumeRequest = new ConsumeRequest($message, 'test-queue');

        $this->assertNotSame($consumeRequest, $consumeRequest->withMessage($message));
        $this->assertNotSame($consumeRequest, $consumeRequest->withQueueName('other-queue'));
    }

    public function testWithMessageAcceptsEnvelope(): void
    {
        $message = new GenericMessage('test', 'test');
        $consumeRequest = new ConsumeRequest($message, 'test-queue');

        $updated = $consumeRequest->withMessage(new IdEnvelope($message, 'test-id'));

        $this->assertInstanceOf(GenericMessage::class, $updated->getMessage());
        $this->assertSame('test-id', IdEnvelope::fromMessage($updated->getMessage())->getId());
        $this->assertSame($message, $consumeRequest->getMessage());
    }
}
