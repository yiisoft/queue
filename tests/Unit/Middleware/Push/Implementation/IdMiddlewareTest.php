<?php

declare(strict_types=1);

namespace Yiisoft\Queue\Tests\Unit\Middleware\Push\Implementation;

use PHPUnit\Framework\TestCase;
use Yiisoft\Queue\Message\Envelope;
use Yiisoft\Queue\Message\GenericMessage;
use Yiisoft\Queue\Message\IdEnvelope;
use Yiisoft\Queue\Message\MessageInterface;
use Yiisoft\Queue\Middleware\Push\Implementation\IdMiddleware;
use Yiisoft\Queue\Middleware\Push\PushHandlerInterface;

final class IdMiddlewareTest extends TestCase
{
    public function testWithId(): void
    {
        $message = (new GenericMessage('test', null))->withMeta([IdEnvelope::META_ID => 'test-id']);
        $handler = $this->createMock(PushHandlerInterface::class);

        $handler->expects($this->once())
            ->method('handlePush')
            ->willReturnCallback(
                static fn(Envelope|MessageInterface $message): MessageInterface => $message instanceof Envelope ? $message->toMessage() : $message,
            );

        $middleware = new IdMiddleware();
        $result = $middleware->processPush($message, $handler);

        $this->assertSame($message, $result);
        $this->assertNotInstanceOf(IdEnvelope::class, $result);
        $this->assertEquals('test-id', $result->getMeta()[IdEnvelope::META_ID]);
        $this->assertSame($message->getPayload(), $result->getPayload());
        $this->assertSame($message->getType(), $result->getType());
    }

    public function testWithoutId(): void
    {
        $message = new GenericMessage('test', null);
        $handler = $this->createMock(PushHandlerInterface::class);

        $handler->expects($this->once())
            ->method('handlePush')
            ->willReturnCallback(
                static fn(Envelope|MessageInterface $message): MessageInterface => $message instanceof Envelope ? $message->toMessage() : $message,
            );

        $middleware = new IdMiddleware();
        $result = $middleware->processPush($message, $handler);

        $this->assertInstanceOf(GenericMessage::class, $result);
        $this->assertNotInstanceOf(IdEnvelope::class, $result);
        $this->assertNotSame($message, $result);
        $this->assertNotEmpty($result->getMeta()[IdEnvelope::META_ID] ?? null);
        $this->assertSame($message->getPayload(), $result->getPayload());
        $this->assertSame($message->getType(), $result->getType());
    }

    public function testWithEmptyId(): void
    {
        $message = (new GenericMessage('test', null))->withMeta([IdEnvelope::META_ID => '']);
        $handler = $this->createMock(PushHandlerInterface::class);

        $handler->expects($this->once())
            ->method('handlePush')
            ->willReturnCallback(
                static fn(Envelope|MessageInterface $message): MessageInterface => $message instanceof Envelope ? $message->toMessage() : $message,
            );

        $middleware = new IdMiddleware();
        $result = $middleware->processPush($message, $handler);

        $this->assertInstanceOf(GenericMessage::class, $result);
        $this->assertNotInstanceOf(IdEnvelope::class, $result);
        $this->assertNotSame($message, $result);
        $this->assertNotEmpty($result->getMeta()[IdEnvelope::META_ID] ?? null);
        $this->assertNotSame('', $result->getMeta()[IdEnvelope::META_ID]);
        $this->assertSame($message->getPayload(), $result->getPayload());
        $this->assertSame($message->getType(), $result->getType());
    }
}
