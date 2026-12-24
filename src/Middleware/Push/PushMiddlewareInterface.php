<?php

declare(strict_types=1);

namespace Yiisoft\Queue\Middleware\Push;

use Yiisoft\Queue\Message\Message;

interface PushMiddlewareInterface
{
    public function processPush(Message $message, PushHandlerInterface $handler): Message;
}
