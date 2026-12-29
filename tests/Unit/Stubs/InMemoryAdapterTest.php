<?php

declare(strict_types=1);

namespace Yiisoft\Queue\Tests\Unit\Stubs;

use PHPUnit\Framework\TestCase;
use Yiisoft\Queue\Message\IdData;
use Yiisoft\Queue\Message\GenericMessage;
use Yiisoft\Queue\Message\Message;
use Yiisoft\Queue\MessageStatus;
use Yiisoft\Queue\Stubs\InMemoryAdapter;

final class InMemoryAdapterTest extends TestCase
{
    public function testPush(): void
    {
        $adapter = new InMemoryAdapter();

        $message1 = $adapter->push(new GenericMessage('test', 'a'));
        $message2 = $adapter->push(new GenericMessage('test', 'b'));
        $message3 = $adapter->push(new GenericMessage('test', 'c'));

        $this->assertSame(0, IdData::fromMessage($message1)->id);
        $this->assertSame('a', $message1->getPayload());
        $this->assertSame(1, IdData::fromMessage($message2)->id);
        $this->assertSame('b', $message2->getPayload());
        $this->assertSame(2, IdData::fromMessage($message3)->id);
        $this->assertSame('c', $message3->getPayload());
    }

    public function testStatusWaitingForPushedMessage(): void
    {
        $adapter = new InMemoryAdapter();
        $message = $adapter->push(new GenericMessage('test', null));

        $this->assertSame(MessageStatus::WAITING, $adapter->status(IdData::fromMessage($message)->id));
    }

    public function testStatusDoneAfterProcessing(): void
    {
        $adapter = new InMemoryAdapter();
        $message = $adapter->push(new GenericMessage('test', null));

        $adapter->runExisting(static fn() => true);

        $this->assertSame(MessageStatus::DONE, $adapter->status(IdData::fromMessage($message)->id));
    }

    public function testStatusNotFoundForNonExistentId(): void
    {
        $adapter = new InMemoryAdapter();

        $this->assertSame(MessageStatus::NOT_FOUND, $adapter->status(99));
    }

    public function testStatusNotFoundForNegativeId(): void
    {
        $adapter = new InMemoryAdapter();

        $this->assertSame(MessageStatus::NOT_FOUND, $adapter->status(-1));
    }

    public function testStatusAcceptsStringId(): void
    {
        $adapter = new InMemoryAdapter();
        $message = $adapter->push(new GenericMessage('test', null));

        $this->assertSame(
            MessageStatus::WAITING,
            $adapter->status((string) IdData::fromMessage($message)->id),
        );
    }

    public function testRunExistingProcessesAllMessages(): void
    {
        $adapter = new InMemoryAdapter();
        $adapter->push(new GenericMessage('test', 'a'));
        $adapter->push(new GenericMessage('test', 'b'));
        $adapter->push(new GenericMessage('test', 'c'));

        $processed = [];
        $adapter->runExisting(
            static function (Message $message) use (&$processed): bool {
                $processed[] = $message->getPayload();
                return true;
            },
        );

        $this->assertSame(['a', 'b', 'c'], $processed);
    }

    public function testRunExistingStopsWhenHandlerReturnsFalse(): void
    {
        $adapter = new InMemoryAdapter();
        $adapter->push(new GenericMessage('test', 'a'));
        $adapter->push(new GenericMessage('test', 'b'));
        $adapter->push(new GenericMessage('test', 'c'));

        $processed = [];
        $adapter->runExisting(
            static function (Message $message) use (&$processed): bool {
                $processed[] = $message->getPayload();
                return false;
            },
        );

        $this->assertSame(['a'], $processed);
    }

    public function testRunExistingOnEmptyQueue(): void
    {
        $adapter = new InMemoryAdapter();

        $called = false;
        $adapter->runExisting(static function () use (&$called): bool {
            $called = true;
            return true;
        });

        $this->assertFalse($called);
    }

    public function testRunExistingDoesNotReprocessMessages(): void
    {
        $adapter = new InMemoryAdapter();
        $adapter->push(new GenericMessage('test', 'x'));

        $count = 0;
        $handler = static function () use (&$count): bool {
            $count++;
            return true;
        };
        $adapter->runExisting($handler);
        $adapter->runExisting($handler);

        $this->assertSame(1, $count);
    }

    public function testIdContinuesAfterProcessing(): void
    {
        $adapter = new InMemoryAdapter();
        $adapter->push(new GenericMessage('test', null));
        $adapter->runExisting(static fn() => true);

        $message = $adapter->push(new GenericMessage('test', null));

        $this->assertSame(1, IdData::fromMessage($message)->id);
        $this->assertSame(MessageStatus::WAITING, $adapter->status(IdData::fromMessage($message)->id));
    }

    public function testSubscribeProcessesExistingMessages(): void
    {
        $adapter = new InMemoryAdapter();
        $adapter->push(new GenericMessage('test', 'a'));
        $adapter->push(new GenericMessage('test', 'b'));

        $processed = [];
        $adapter->subscribe(
            static function (Message $message) use (&$processed): bool {
                $processed[] = $message->getPayload();
                return true;
            },
        );

        $this->assertSame(['a', 'b'], $processed);
    }
}
