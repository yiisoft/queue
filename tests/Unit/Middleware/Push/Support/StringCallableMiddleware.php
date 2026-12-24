<?php

declare(strict_types=1);

namespace Yiisoft\Queue\Tests\Unit\Middleware\Push\Support;

use Yiisoft\Queue\Message\GenericMessage;
use Yiisoft\Queue\Message\Message;

final class StringCallableMiddleware
{
    public static function handle(Message $message): Message
    {
        return new GenericMessage('test', 'String callable data');
    }
}
