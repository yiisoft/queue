# Message metadata and data objects

Messages carry metadata for timings, attempt counts, identifiers, and other auxiliary values.
Metadata is accessible through `Message::getMeta()` and immutable `Message::withMeta()`. It is a plain
`array<string, scalar|null|array>` and is the only auxiliary data that survives serialization, so it works across
adapters and applications.

## Data objects

Instead of working with raw metadata keys directly, use data objects (DTOs). A data object:

- owns its metadata key;
- reads and normalizes its value from a message via `fromMessage(Message $message)`;
- implements `Yiisoft\Queue\Message\MessageMetaEnricherInterface` to add its value to message metadata.

```php
use Yiisoft\Queue\Message\IdData;

$message = $message->withMeta(new IdData('abc'));
$id = IdData::fromMessage($message)->id;
```

`Message::withMeta()` accepts either a complete metadata array or a `MessageMetaEnricherInterface` instance. When an
enricher is passed, it receives the current metadata and the message itself:

```php
namespace Yiisoft\Queue\Message;

interface MessageMetaEnricherInterface
{
    /**
     * @param MessageMeta $meta
     * @return MessageMeta
     */
    public function enrich(array $meta, Message $message): array;
}
```

The returned array replaces the message metadata completely, so enrichers merge their own keys into the incoming
`$meta` and keep unrelated keys intact. The message itself is never modified: `withMeta()` returns a new instance.

## Built-in data objects

### IdData

`Yiisoft\Queue\Message\IdData` owns the message identifier under the `IdData::META_KEY` (`"yii-id"`) key. It is used
to carry the adapter-provided message ID through the message lifecycle.

```php
use Yiisoft\Queue\Message\IdData;

$id = IdData::fromMessage($pushedMessage)->id;
$message = $message->withMeta(new IdData($id));
```

An empty string ID is normalized to `null`, and invalid metadata values are read as `null`.

### DelayData

`Yiisoft\Queue\Message\DelayData` owns the delivery delay in seconds under the `DelayData::META_KEY` (`"yii-delay"`)
key. Adapters that support delayed delivery use it to schedule the message; adapters that don't support delaying ignore
the delay data and process the message in queue order.

```php
use Yiisoft\Queue\Message\DelayData;

$message = $message->withMeta(new DelayData(5 * 60)); // 5 minutes delay
```

### FailureData

`Yiisoft\Queue\Middleware\FailureHandling\FailureData` owns failure-handling metadata under the
`FailureData::META_KEY` (`"yii-failure"`) key. Its `enrich()` deep-merges the new failure metadata with the failure
metadata already present on the message, so values accumulated by earlier failure-handling middlewares are preserved.

See [Errors and retryable messages](error-handling.md) for error handling concepts and
[Message metadata and serialization](message-meta-internals.md) for details on how failure metadata is merged.
