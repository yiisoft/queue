<?php

declare(strict_types=1);

namespace Yiisoft\Queue\Debug;

use Yiisoft\Queue\QueueConsumerInterface;

final class QueueConsumerDecorator implements QueueConsumerInterface
{
    public function __construct(
        private readonly QueueConsumerInterface $queue,
        // Kept to preserve the constructor signature used by the debug wiring. Consumer-related collection
        // is currently done in QueueWorkerInterfaceProxy, so the collector is intentionally not read here.
        private readonly QueueCollector $collector, // @phpstan-ignore property.onlyWritten (kept for debug wiring compatibility)
    ) {}

    public function run(int $max = 0): int
    {
        return $this->queue->run($max);
    }

    public function listen(): void
    {
        $this->queue->listen();
    }
}
