<?php

declare(strict_types=1);

namespace Yiisoft\Queue\Stubs;

use Yiisoft\Queue\Message\Message;
use Yiisoft\Queue\Worker\WorkerInterface;

/**
 * Stub worker that does nothing.
 */
final class StubWorker implements WorkerInterface
{
    public function process(Message $message, string $queueName): void {}
}
