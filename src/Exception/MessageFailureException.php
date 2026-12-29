<?php

declare(strict_types=1);

namespace Yiisoft\Queue\Exception;

use RuntimeException;
use Throwable;
use Yiisoft\Queue\Message\Message;
use Yiisoft\Queue\Message\IdData;

use function sprintf;

final class MessageFailureException extends RuntimeException
{
    public function __construct(
        private readonly Message $queueMessage,
        Throwable $previous,
    ) {
        $messageId = IdData::fromMessage($queueMessage)->id;
        $exceptionMessage = sprintf(
            "Processing of message %s is stopped because of an exception:\n%s",
            $messageId === null ? 'without ID' : "#$messageId",
            $previous->getMessage(),
        );

        parent::__construct($exceptionMessage, 0, $previous);
    }

    public function getQueueMessage(): Message
    {
        return $this->queueMessage;
    }
}
