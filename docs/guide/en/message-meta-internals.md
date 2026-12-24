# Message metadata and serialization

This document explains how message metadata is built and what survives serialization.

For basic metadata usage and data objects, see [Message metadata](message-meta.md).

## Metadata enrichment

Every `withMeta()` call returns a new message with a new metadata array; the original message is left untouched.
Passing a `MessageMetaEnricherInterface` instance applies its data to the current metadata, so enrichers chain
naturally and later values take precedence for the same key:

```php
use Yiisoft\Queue\Message\DelayData;
use Yiisoft\Queue\Message\GenericMessage;
use Yiisoft\Queue\Message\IdData;

$message = (new GenericMessage('my-type', null))
    ->withMeta(new IdData(7))
    ->withMeta(new DelayData(3.5));

$message->getMeta(); // ['yii-id' => 7, 'yii-delay' => 3.5]
```

The message class itself, its `getType()`, and its `getPayload()` are unchanged by `withMeta()`.

## Serialization

`Yiisoft\Queue\Message\Serializer\MessageSerializer` writes three keys — `type`, `payload` and `meta` — and restores a
message by resolving the class from `type` and applying `withMeta()`. Data objects are not serialized themselves: their
values live in the metadata and can be read back through the matching data object:

```php
IdData::fromMessage($message)->id;
DelayData::fromMessage($message)->delaySeconds;
```

## FailureData metadata merging

`Yiisoft\Queue\Middleware\FailureHandling\FailureData` stores failure-handling metadata under the
`FailureData::META_KEY` key (`"yii-failure"`).

Its `enrich()` deep-merges the failure metadata already present on the message with the metadata being added, so
values accumulated by earlier failure-handling middlewares are preserved rather than overwritten.
