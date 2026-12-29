<?php

declare(strict_types=1);

namespace Yiisoft\Queue\Tests\Unit\Middleware\Push;

use PHPUnit\Framework\TestCase;
use Yiisoft\Queue\Message\Envelope;
use Yiisoft\Queue\Message\GenericMessage;
use Yiisoft\Queue\Message\IdEnvelope;
use Yiisoft\Queue\Middleware\Push\AdapterPushHandler;
use Yiisoft\Queue\Stubs\InMemoryAdapter;

final class AdapterPushHandlerTest extends TestCase
{
    public function testHandlePushUsesAdapter(): void
    {
        $adapter = new InMemoryAdapter();
        $handler = new AdapterPushHandler($adapter);
        $message = new GenericMessage('handler', 'data');

        $handler->handlePush($message);

        self::assertSame([$message], $adapter->getMessagesList());
    }

    public function testHandlePushAcceptsEnvelope(): void
    {
        $adapter = new InMemoryAdapter();
        $handler = new AdapterPushHandler($adapter);
        $message = new GenericMessage('handler', 'data');

        $result = $handler->handlePush(new IdEnvelope($message, 'test-id'));

        $storedMessage = $adapter->getMessagesList()[0];
        self::assertSame('test-id', IdEnvelope::fromMessage($storedMessage)->getId());
        self::assertNotInstanceOf(Envelope::class, $result);
        self::assertSame('handler', $result->getType());
        self::assertSame('data', $result->getPayload());
    }
}
