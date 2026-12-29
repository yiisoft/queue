<?php

declare(strict_types=1);

namespace Yiisoft\Queue\Middleware\Push;

use Yiisoft\Queue\Message\Envelope;
use Yiisoft\Queue\Message\MessageInterface;

/**
 * Handles a message in the push middleware pipeline.
 */
interface PushHandlerInterface
{
    /**
     * Passes the message or envelope to the next handler in the pipeline.
     *
     * An envelope is converted to a message with its metadata merged before further processing.
     *
     * @param Envelope<*>|MessageInterface $message The message or envelope to handle.
     */
    public function handlePush(Envelope|MessageInterface $message): MessageInterface;
}
