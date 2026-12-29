<?php

declare(strict_types=1);

namespace Yiisoft\Queue\Tests\Unit\Middleware\FailureHandling;

use PHPUnit\Framework\TestCase;
use Yiisoft\Queue\Message\GenericMessage;
use Yiisoft\Queue\Middleware\FailureHandling\FailureData;

final class FailureDataTest extends TestCase
{
    public function testFromMessageWithExistingMeta(): void
    {
        $existingMeta = ['attempt' => 1];
        $message = $this->createMessage([FailureData::META_KEY => $existingMeta]);

        $data = FailureData::fromMessage($message);

        $this->assertSame($existingMeta, $data->failureMeta);
    }

    public function testFromMessageWithoutMeta(): void
    {
        $message = $this->createMessage();

        $this->assertSame([], FailureData::fromMessage($message)->failureMeta);
    }

    public function testFromMessageWithInvalidMeta(): void
    {
        $message = $this->createMessage([FailureData::META_KEY => 'invalid']);

        $this->assertSame([], FailureData::fromMessage($message)->failureMeta);
    }

    public function testGetValue(): void
    {
        $data = new FailureData(['attempt' => 2]);

        $this->assertSame(2, $data->getValue('attempt', 0));
        $this->assertSame(0, $data->getValue('missing', 0));
        $this->assertNull($data->getValue('missing'));
    }

    public function testEnrichAddsMeta(): void
    {
        $message = $this->createMessage();
        $meta = ['attempt' => 1, 'error' => 'Test error'];

        $result = $message->withMeta(new FailureData($meta));

        $this->assertSame([FailureData::META_KEY => $meta], $result->getMeta());
    }

    public function testEnrichMergesWithExistingMeta(): void
    {
        $existingMeta = ['attempt' => 1, 'firstError' => 'First error'];
        $message = $this->createMessage([
            'other' => 'value',
            FailureData::META_KEY => $existingMeta,
        ]);
        $newMeta = ['attempt' => 2, 'lastError' => 'Last error'];

        $result = $message->withMeta(new FailureData($newMeta));

        $this->assertSame([
            'other' => 'value',
            FailureData::META_KEY => [
                'attempt' => 2,
                'firstError' => 'First error',
                'lastError' => 'Last error',
            ],
        ], $result->getMeta());
        $this->assertSame([
            'other' => 'value',
            FailureData::META_KEY => $existingMeta,
        ], $message->getMeta());
    }

    /**
     * @param array<string, mixed> $meta
     */
    private function createMessage(array $meta = []): GenericMessage
    {
        return (new GenericMessage('test-handler', ['test-data']))->withMeta($meta);
    }
}
