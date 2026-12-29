<?php

declare(strict_types=1);

namespace Yiisoft\Queue\Tests\Unit\Middleware\Push\Implementation;

use PHPUnit\Framework\TestCase;
use Yiisoft\Queue\Message\IdData;
use Yiisoft\Queue\Message\GenericMessage;
use Yiisoft\Queue\Middleware\Push\Implementation\IdMiddleware;
use Yiisoft\Queue\Middleware\Push\PushHandlerInterface;

final class IdMiddlewareTest extends TestCase
{
    public function testWithId(): void
    {
        $message = (new GenericMessage('test', null))->withMeta([IdData::META_KEY => 'test-id']);
        $handler = $this->createMock(PushHandlerInterface::class);

        $handler->expects($this->once())
            ->method('handlePush')
            ->willReturnArgument(0);

        $middleware = new IdMiddleware();
        $result = $middleware->processPush($message, $handler);

        $this->assertSame($message, $result);
        $this->assertEquals('test-id', $result->getMeta()[IdData::META_KEY]);
        $this->assertSame($message->getPayload(), $result->getPayload());
        $this->assertSame($message->getType(), $result->getType());
    }

    public function testWithoutId(): void
    {
        $message = new GenericMessage('test', null);
        $handler = $this->createMock(PushHandlerInterface::class);

        $handler->expects($this->once())
            ->method('handlePush')
            ->willReturnArgument(0);

        $middleware = new IdMiddleware();
        $result = $middleware->processPush($message, $handler);

        $this->assertInstanceOf(GenericMessage::class, $result);
        $this->assertNotSame($message, $result);
        $this->assertNotEmpty($result->getMeta()[IdData::META_KEY] ?? null);
        $this->assertSame($message->getPayload(), $result->getPayload());
        $this->assertSame($message->getType(), $result->getType());
    }

    public function testWithEmptyId(): void
    {
        $message = (new GenericMessage('test', null))->withMeta([IdData::META_KEY => '']);
        $handler = $this->createMock(PushHandlerInterface::class);

        $handler->expects($this->once())
            ->method('handlePush')
            ->willReturnArgument(0);

        $middleware = new IdMiddleware();
        $result = $middleware->processPush($message, $handler);

        $this->assertInstanceOf(GenericMessage::class, $result);
        $this->assertNotSame($message, $result);
        $this->assertNotEmpty($result->getMeta()[IdData::META_KEY] ?? null);
        $this->assertNotSame('', $result->getMeta()[IdData::META_KEY]);
        $this->assertSame($message->getPayload(), $result->getPayload());
        $this->assertSame($message->getType(), $result->getType());
    }
}
