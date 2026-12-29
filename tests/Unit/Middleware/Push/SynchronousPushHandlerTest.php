<?php

declare(strict_types=1);

namespace Yiisoft\Queue\Tests\Unit\Middleware\Push;

use PHPUnit\Framework\TestCase;
use Yiisoft\Queue\Message\Envelope;
use Yiisoft\Queue\Message\GenericMessage;
use Yiisoft\Queue\Message\IdEnvelope;
use Yiisoft\Queue\Message\MessageInterface;
use Yiisoft\Queue\Middleware\Push\SynchronousPushHandler;
use Yiisoft\Queue\Worker\WorkerInterface;

final class SynchronousPushHandlerTest extends TestCase
{
    public function testHandlePushAcceptsEnvelope(): void
    {
        $processedMessage = null;
        $worker = $this->createMock(WorkerInterface::class);
        $worker->expects($this->once())
            ->method('process')
            ->willReturnCallback(
                static function (MessageInterface $message) use (&$processedMessage): void {
                    $processedMessage = $message;
                },
            );
        $handler = new SynchronousPushHandler($worker, 'test-queue');
        $message = new GenericMessage('handler', 'data');

        $result = $handler->handlePush(new IdEnvelope($message, 'test-id'));

        $this->assertInstanceOf(GenericMessage::class, $processedMessage);
        $this->assertSame('test-id', IdEnvelope::fromMessage($processedMessage)->getId());
        $this->assertSame($processedMessage, $result);
        $this->assertNotInstanceOf(Envelope::class, $result);
    }
}
