# Envelopes

An *envelope* is a typed helper that adds or reads metadata of a message.

An envelope extends the abstract `Yiisoft\Queue\Message\Envelope`.

## How an envelope behaves

An envelope wraps a message and provides typed access to its own metadata entries (for example, `getId()` in an ID
envelope). It also exposes read-only `getType()` and `getPayload()` methods delegating to the wrapped message, and
`getMeta()` returning the wrapped message metadata with the envelope metadata merged in.

`toMessage()` returns the wrapped message with the envelope metadata merged into it. The result is a regular
`MessageInterface` instance that can be pushed, serialized, or passed to a handler.

```php
use Yiisoft\Queue\Message\DelayEnvelope;
use Yiisoft\Queue\Message\GenericMessage;

$message = new GenericMessage('my-type', null);
$delayedMessage = (new DelayEnvelope($message, 5 * 60))->toMessage();
```

## Creating envelopes

To wrap a message into an envelope, use either the envelope constructor or:

- `Envelope::fromMessage(Envelope|MessageInterface $message): static`, which restores the envelope's own parameters
  from the message metadata.

Both accept either a message or another envelope; an envelope is converted via `toMessage()` first.

## Built-in envelopes

### IdEnvelope

`Yiisoft\Queue\Message\IdEnvelope` adds a message identifier into metadata under the `IdEnvelope::META_ID` key (`"yii-id"`).

This envelope is used to read and write the adapter-provided message ID in the message metadata.

### FailureEnvelope

`Yiisoft\Queue\Middleware\FailureHandling\FailureEnvelope` stores failure-handling metadata.

See [Errors and retryable messages](error-handling.md) for error handling concepts and [Envelope metadata and serialization](envelopes-metadata-internals.md) for details on how failure metadata is merged.

## Normalizing envelopes

`Envelope::normalizeMessage(Envelope|MessageInterface $message): MessageInterface` returns a message unchanged or
converts an envelope via `toMessage()`.

Entry points that explicitly accept envelopes, such as `QueueProducerInterface::push()`,
`PushHandlerInterface::handlePush()`, `ConsumeRequest::withMessage()`, and `FailureHandlingRequest::withMessage()`,
use it to convert them before further processing.
