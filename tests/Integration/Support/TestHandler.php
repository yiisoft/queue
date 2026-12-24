<?php

declare(strict_types=1);

namespace Yiisoft\Queue\Tests\Integration\Support;

use Yiisoft\Queue\Message\Handler\HandlerInterface;
use Yiisoft\Queue\Message\Message;

final class TestHandler implements HandlerInterface
{
    public function __construct(public array $messagesProcessed = []) {}

    public function handle(Message $message): void
    {
        $this->messagesProcessed[] = $message->getPayload();
    }
}
