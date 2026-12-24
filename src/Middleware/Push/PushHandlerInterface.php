<?php

declare(strict_types=1);

namespace Yiisoft\Queue\Middleware\Push;

use Yiisoft\Queue\Message\Message;

interface PushHandlerInterface
{
    public function handlePush(Message $message): Message;
}
