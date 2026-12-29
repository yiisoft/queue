<?php

declare(strict_types=1);

namespace Yiisoft\Queue\Tests\Unit\Message;

use PHPUnit\Framework\TestCase;
use Yiisoft\Queue\Message\GenericMessage;
use Yiisoft\Queue\Message\IdData;

final class IdDataTest extends TestCase
{
    public function testConstructorNormalizesEmptyString(): void
    {
        $this->assertNull((new IdData(''))->id);
        $this->assertSame('test-id', (new IdData('test-id'))->id);
        $this->assertSame(123, (new IdData(123))->id);
        $this->assertNull((new IdData(null))->id);
    }

    public function testFromMessageWithStringId(): void
    {
        $message = $this->createMessage([IdData::META_KEY => 'test-id']);

        $this->assertSame('test-id', IdData::fromMessage($message)->id);
    }

    public function testFromMessageWithIntId(): void
    {
        $message = $this->createMessage([IdData::META_KEY => 123]);

        $this->assertSame(123, IdData::fromMessage($message)->id);
    }

    public function testFromMessageWithNullId(): void
    {
        $message = $this->createMessage();

        $this->assertNull(IdData::fromMessage($message)->id);
    }

    public function testFromMessageWithEmptyStringId(): void
    {
        $message = $this->createMessage([IdData::META_KEY => '']);

        $this->assertNull(IdData::fromMessage($message)->id);
    }

    public function testFromMessageWithInvalidIdType(): void
    {
        $message = $this->createMessage([IdData::META_KEY => ['array-cannot-be-id']]);

        $this->assertNull(IdData::fromMessage($message)->id);
    }

    public function testEnrich(): void
    {
        $message = $this->createMessage(['other' => 'value']);

        $result = $message->withMeta(new IdData('test-id'));

        $this->assertSame(['other' => 'value', IdData::META_KEY => 'test-id'], $result->getMeta());
        $this->assertSame(['other' => 'value'], $message->getMeta());
    }

    public function testEnrichOverwritesExistingId(): void
    {
        $message = $this->createMessage([IdData::META_KEY => 'old-id']);

        $result = $message->withMeta(new IdData('new-id'));

        $this->assertSame([IdData::META_KEY => 'new-id'], $result->getMeta());
    }

    /**
     * @param array<string, mixed> $meta
     */
    private function createMessage(array $meta = []): GenericMessage
    {
        return (new GenericMessage('test-handler', ['test-data']))->withMeta($meta);
    }
}
