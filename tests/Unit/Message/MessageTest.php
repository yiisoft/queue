<?php

declare(strict_types=1);

namespace Yiisoft\Queue\Tests\Unit\Message;

use PHPUnit\Framework\TestCase;
use Yiisoft\Queue\Message\GenericMessage;
use Yiisoft\Queue\Message\Message;
use Yiisoft\Queue\Message\MessageMetaEnricherInterface;

final class MessageTest extends TestCase
{
    public function testWithMetaArray(): void
    {
        $message = new GenericMessage('test', 'payload');

        $result = $message->withMeta(['id' => 1]);

        $this->assertSame(['id' => 1], $result->getMeta());
        $this->assertSame([], $message->getMeta());
    }

    public function testWithMetaEnricher(): void
    {
        $message = (new GenericMessage('test', 'payload'))->withMeta(['id' => 1]);

        $enricher = new class implements MessageMetaEnricherInterface {
            public ?array $receivedMeta = null;
            public ?Message $receivedMessage = null;

            public function enrich(array $meta, Message $message): array
            {
                $this->receivedMeta = $meta;
                $this->receivedMessage = $message;

                return [...$meta, 'enriched' => true];
            }
        };

        $result = $message->withMeta($enricher);

        $this->assertSame(['id' => 1], $enricher->receivedMeta);
        $this->assertSame($message, $enricher->receivedMessage);
        $this->assertSame(['id' => 1, 'enriched' => true], $result->getMeta());
        $this->assertSame(['id' => 1], $message->getMeta());
    }
}
