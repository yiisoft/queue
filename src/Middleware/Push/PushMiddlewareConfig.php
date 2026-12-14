<?php

declare(strict_types=1);

namespace Yiisoft\Queue\Middleware\Push;

/**
 * Holds the push middleware factory and the list of common middleware definitions
 * applied to queues.
 */
final class PushMiddlewareConfig
{
    /**
     * @param PushMiddlewareFactoryInterface<mixed> $middlewareFactory Factory used to instantiate middleware from definitions.
     * @param mixed[] $commonMiddlewareDefinitions Middleware definitions.
     */
    public function __construct(
        public readonly PushMiddlewareFactoryInterface $middlewareFactory,
        public readonly array $commonMiddlewareDefinitions = [],
    ) {}
}
