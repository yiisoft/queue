<?php

declare(strict_types=1);

namespace Yiisoft\Queue\Middleware\Consume;

use Yiisoft\Queue\Middleware\InvalidMiddlewareDefinitionException;
use Yiisoft\Queue\Middleware\MiddlewareFactory;

/**
 * Creates a middleware based on the definition provided.
 *
 * @template-extends MiddlewareFactory<ConsumeMiddlewareInterface>
 */
final class ConsumeMiddlewareFactory extends MiddlewareFactory implements ConsumeMiddlewareFactoryInterface
{
    /**
     * @param ConsumeMiddlewareInterface|callable|mixed[]|string $middlewareDefinition Middleware definition in one of
     * the following formats:
     *
     * - A middleware object.
     * - A name of a middleware class. The middleware instance will be obtained from container and executed.
     * - A callable with `function(ServerRequestInterface $request, RequestHandlerInterface $handler):
     *     ResponseInterface` signature.
     * - A controller handler action in format `[TestController::class, 'index']`. `TestController` instance will
     *   be created and `index()` method will be executed.
     * - A function returning a middleware. The middleware returned will be executed.
     *
     * For handler action and callable
     * typed parameters are automatically injected using dependency injection container.
     * Current request and handler could be obtained by type-hinting for {@see ServerRequestInterface}
     * and {@see RequestHandlerInterface}.
     *
     * @throws InvalidMiddlewareDefinitionException
     *
     * @return ConsumeMiddlewareInterface
     */
    public function createConsumeMiddleware(
        ConsumeMiddlewareInterface|callable|array|string $middlewareDefinition,
    ): ConsumeMiddlewareInterface {
        if ($middlewareDefinition instanceof ConsumeMiddlewareInterface) {
            return $middlewareDefinition;
        }

        $middleware = $this->create($middlewareDefinition);

        if (!$middleware instanceof ConsumeMiddlewareInterface) {
            throw new InvalidMiddlewareDefinitionException($middlewareDefinition);
        }

        return $middleware;
    }

    protected function getInterfaceName(): string
    {
        return ConsumeMiddlewareInterface::class;
    }

    protected function wrapMiddleware(callable $callback): ConsumeMiddlewareInterface
    {
        return new class ($callback) implements ConsumeMiddlewareInterface {
            /**
             * @var callable
             */
            private $callback;

            public function __construct(callable $callback)
            {
                $this->callback = $callback;
            }

            public function processConsume(ConsumeRequest $request, ConsumeHandlerInterface $handler): ConsumeRequest
            {
                $response = ($this->callback)($request, $handler);
                if ($response instanceof ConsumeRequest) {
                    return $response;
                }

                if ($response instanceof ConsumeMiddlewareInterface) {
                    return $response->processConsume($request, $handler);
                }

                throw new InvalidMiddlewareDefinitionException($this->callback);
            }
        };
    }
}
