<?php

declare(strict_types=1);

namespace Yiisoft\Queue\Tests\Unit\Message;

use PHPUnit\Framework\TestCase;
use Yiisoft\Queue\Message\DelayData;
use Yiisoft\Queue\Message\GenericMessage;

final class DelayDataTest extends TestCase
{
    public function testConstructor(): void
    {
        $data = new DelayData(300.5);

        $this->assertSame(300.5, $data->delaySeconds);
    }

    public function testFromMessage(): void
    {
        $message = $this->createMessage([DelayData::META_KEY => 150]);

        $this->assertSame(150.0, DelayData::fromMessage($message)->delaySeconds);
    }

    public function testFromMessageWithoutDelay(): void
    {
        $message = $this->createMessage();

        $this->assertSame(0.0, DelayData::fromMessage($message)->delaySeconds);
    }

    public function testFromMessageWithInvalidDelayType(): void
    {
        $message = $this->createMessage([DelayData::META_KEY => ['invalid']]);

        $this->assertSame(0.0, DelayData::fromMessage($message)->delaySeconds);
    }

    public function testEnrich(): void
    {
        $message = $this->createMessage(['other' => 'value']);

        $result = $message->withMeta(new DelayData(300.5));

        $this->assertSame(['other' => 'value', DelayData::META_KEY => 300.5], $result->getMeta());
        $this->assertSame(['other' => 'value'], $message->getMeta());
    }

    /**
     * @param array<string, mixed> $meta
     */
    private function createMessage(array $meta = []): GenericMessage
    {
        return (new GenericMessage('test-handler', ['test-data']))->withMeta($meta);
    }
}
