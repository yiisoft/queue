<?php

declare(strict_types=1);

namespace Yiisoft\Queue\Middleware;

use Psr\Container\ContainerExceptionInterface;
use Psr\Container\ContainerInterface;
use Yiisoft\Definitions\ArrayDefinition;
use Yiisoft\Definitions\Exception\InvalidConfigException;
use Yiisoft\Definitions\Helpers\DefinitionValidator;

use function is_array;
use function is_string;

/**
 * @template T of object
 *
 * @phpstan-import-type ArrayDefinitionConfig from ArrayDefinition
 *
 * @internal
 */
abstract class MiddlewareFactory
{
    private readonly CallableFactory $callableFactory;

    /**
     * @param ContainerInterface $container Container used to resolve middleware.
     * @param ContainerInterface|null $callableDependencyContainer Container used to resolve callable middleware
     * dependencies. If not set, the main container is used.
     */
    public function __construct(
        protected readonly ContainerInterface $container,
        ?ContainerInterface $callableDependencyContainer = null,
    ) {
        $this->callableFactory = new CallableFactory($container, $callableDependencyContainer);
    }

    /**
     * @param callable|mixed[]|string $definition Middleware definition in one of the following formats:
     *
     * @return T Middleware instance
     * @throws InvalidMiddlewareDefinitionException
     * @throws ContainerExceptionInterface
     */
    protected function create(callable|array|string $definition): object
    {
        try {
            $callable = $this->callableFactory->create($definition);

            return $this->wrapMiddleware($callable);
        } catch (InvalidCallableConfigurationException) {
            // Not a callable, try internal checks
        }

        if (is_string($definition)) {
            return $this->getFromContainer($definition);
        }

        if (is_array($definition)) {
            return $this->tryGetFromArrayDefinition($definition)
                ?? throw new InvalidMiddlewareDefinitionException($definition);
        }

        throw new InvalidMiddlewareDefinitionException($definition);
    }

    /**
     * @return class-string<T> Required interface FQCN
     */
    abstract protected function getInterfaceName(): string;

    /**
     * @param callable $callback Callable to wrap
     * @return T Wrapped middleware
     */
    abstract protected function wrapMiddleware(callable $callback): object;

    /**
     * @return T
     * @throws InvalidMiddlewareDefinitionException
     */
    private function getFromContainer(string $definition): object
    {
        $interface = $this->getInterfaceName();

        if ($this->container->has($definition)) {
            /** @var object $middleware */
            $middleware = $this->container->get($definition);
            if (is_subclass_of($middleware, $interface)) {
                /** @var T */
                return $middleware;
            }
        }

        throw new InvalidMiddlewareDefinitionException($definition);
    }

    /**
     * @param mixed[] $definition
     *
     * @throws InvalidMiddlewareDefinitionException
     *
     * @return T|null
     */
    private function tryGetFromArrayDefinition(array $definition): ?object
    {
        $interface = $this->getInterfaceName();

        try {
            DefinitionValidator::validateArrayDefinition($definition);
            /** @var ArrayDefinitionConfig $definition */

            $middleware = ArrayDefinition::fromConfig($definition)->resolve($this->container);
            if (is_subclass_of($middleware, $interface)) {
                /** @var T */
                return $middleware;
            }

            return null;
        } catch (InvalidConfigException) {
        }

        return null;
    }
}
