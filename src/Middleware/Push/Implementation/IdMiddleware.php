<?php

declare(strict_types=1);

namespace Yiisoft\Queue\Middleware\Push\Implementation;

use Yiisoft\Queue\Message\IdData;
use Yiisoft\Queue\Message\Message;
use Yiisoft\Queue\Middleware\Push\PushHandlerInterface;
use Yiisoft\Queue\Middleware\Push\PushMiddlewareInterface;

/**
 * A middleware for message ID setting.
 */
final class IdMiddleware implements PushMiddlewareInterface
{
    public function processPush(Message $message, PushHandlerInterface $handler): Message
    {
        $data = IdData::fromMessage($message);

        if ($data->id === null) {
            return $handler->handlePush(
                $message->withMeta(new IdData(uniqid('yii3-message-', true))),
            );
        }

        return $handler->handlePush($message);
    }
}
