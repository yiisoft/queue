<?php

declare(strict_types=1);

namespace Yiisoft\Queue\Tests\App;

use Yiisoft\Queue\Message\Message;
use RuntimeException;

final class FakeHandler
{
    public static array $processedMessages = [];

    public function __construct()
    {
        self::$processedMessages = [];
    }

    public function __invoke(Message $message): void
    {
        self::$processedMessages[] = $message;
    }

    public function handle(Message $message): void
    {
        self::$processedMessages[] = $message;
    }

    public static function staticHandle(Message $message): void
    {
        self::$processedMessages[] = $message;
    }

    public function handleWithException(Message $message): never
    {
        throw new RuntimeException('Test exception');
    }
}
