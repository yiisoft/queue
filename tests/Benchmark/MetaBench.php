<?php

declare(strict_types=1);

namespace Yiisoft\Queue\Tests\Benchmark;

use Generator;
use PhpBench\Attributes\ParamProviders;
use Yiisoft\Queue\Message\IdData;
use Yiisoft\Queue\Message\GenericMessage;
use Yiisoft\Queue\Message\Message;
use Yiisoft\Queue\Middleware\FailureHandling\FailureData;

final class MetaBench
{
    /**
     * Create metadata as an array and read its value from an array.
     */
    public function benchArrayRead(): void
    {
        $message = (new GenericMessage('foo', 'bar'))->withMeta([IdData::META_KEY => 1]);
        $id = $message->getMeta()[IdData::META_KEY];
    }

    /**
     * Create metadata as a data object and read its value immediately.
     */
    public function benchDataRead(): void
    {
        $message = (new GenericMessage('foo', 'bar'))->withMeta(new IdData(1));
        $id = IdData::fromMessage($message)->id;
    }

    /**
     * Create metadata as an array and read its value from a data object.
     */
    public function benchDataReadRestored(): void
    {
        $data = IdData::fromMessage((new GenericMessage('foo', 'bar'))->withMeta([IdData::META_KEY => 1]));
        $id = $data->id;
    }

    public function provideDataStack(): Generator
    {
        $config = [1 => 'one', 5 => 'five', 15 => 'fifteen'];
        $message = (new GenericMessage('foo', 'bar'))->withMeta(new IdData(1));

        for ($i = 1; $i <= max(...array_keys($config)); $i++) {
            if (isset($config[$i])) {
                yield $config[$i] => ['message' => $message];
            }
            $message = $message->withMeta(new FailureData(["fail$i" => "fail$i"]));
        }
    }

    /**
     * Read metadata value from a data object restored from a message with meta of different depth
     *
     * @param array{message: Message} $params
     */
    #[ParamProviders('provideDataStack')]
    public function benchDataReadFromStack(array $params): void
    {
        $id = IdData::fromMessage($params['message'])->id;
    }

    public function provideDataStackCounts(): Generator
    {
        yield 'one' => [1];
        yield 'three' => [3];
        yield 'fifteen' => [15];
    }

    /**
     * Create metadata stack with the given depth
     *
     * @param array{0: int} $params
     */
    #[ParamProviders('provideDataStackCounts')]
    public function benchDataStackCreation(array $params): void
    {
        $message = new GenericMessage('foo', 'bar');
        for ($i = 0; $i < $params[0]; $i++) {
            $message = $message->withMeta(new FailureData(["fail$i" => "fail$i"]));
        }
    }

    /**
     * Create a metadata array with the given elements count
     *
     * @param array{0: int} $params
     */
    #[ParamProviders('provideDataStackCounts')]
    public function benchMetaArrayCreation(array $params): void
    {
        $meta = [FailureData::META_KEY => []];
        for ($i = 0; $i < $params[0]; $i++) {
            $meta[FailureData::META_KEY]["fail$i"] = "fail$i";
        }
        $message = (new GenericMessage('foo', 'bar'))->withMeta($meta);
    }
}
