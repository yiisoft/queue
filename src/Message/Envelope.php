<?php

declare(strict_types=1);

namespace Yiisoft\Queue\Message;

use LogicException;

/**
 * Base class for envelopes that add or read metadata of a message.
 *
 * An envelope wraps a {@see MessageInterface} and exposes typed accessors for its own metadata.
 * {@see toMessage()} returns the wrapped message with the envelope metadata merged into it.
 *
 * @template TMeta of MessageMeta
 *
 * @phpstan-import-type MessageMeta from MessageInterface
 * @phpstan-import-type MessagePayload from MessageInterface
 */
abstract class Envelope
{
    /**
     * @var Envelope<*>|MessageInterface
     */
    private Envelope|MessageInterface $originalMessage;

    /**
     * @var TMeta
     */
    private array $originalMeta;

    private ?MessageInterface $message = null;

    /**
     * @var TMeta|null
     */
    private ?array $meta = null;

    /**
     * @param Envelope<*>|MessageInterface $message
     * @param TMeta $meta
     */
    public function __construct(Envelope|MessageInterface $message, array $meta)
    {
        $this->originalMessage = $message;
        $this->originalMeta = $meta;
    }

    /**
     * Creates an envelope for the given message, restoring the envelope's own parameters from the message metadata.
     *
     * @param Envelope<*>|MessageInterface $message The message or envelope to create an envelope for.
     */
    abstract public static function fromMessage(Envelope|MessageInterface $message): static;

    /**
     * Returns the wrapped message with the envelope metadata merged into it.
     *
     * @return MessageInterface A message carrying both its own and the envelope metadata.
     */
    final public function toMessage(): MessageInterface
    {
        return $this->normalize();
    }

    /**
     * Returns the type of the wrapped message.
     *
     * @return non-empty-string
     */
    final public function getType(): string
    {
        return $this->normalize()->getType();
    }

    /**
     * Returns the payload of the wrapped message.
     *
     * @return MessagePayload
     */
    final public function getPayload(): bool|int|float|string|array|null
    {
        return $this->normalize()->getPayload();
    }

    /**
     * Returns the wrapped message metadata with the envelope metadata merged in.
     *
     * @return TMeta
     */
    final public function getMeta(): array
    {
        if ($this->meta === null) {
            $this->normalize();
        }
        return $this->meta;
    }

    /**
     * Normalizes an envelope to a message carrying its metadata, returning messages unchanged.
     *
     * @param Envelope<*>|MessageInterface $message
     */
    final public static function normalizeMessage(Envelope|MessageInterface $message): MessageInterface
    {
        return $message instanceof Envelope ? $message->toMessage() : $message;
    }

    /**
     * @phpstan-assert !null $this->message
     * @phpstan-assert !null $this->meta
     */
    private function normalize(): MessageInterface
    {
        if ($this->message !== null) {
            return $this->message;
        }

        $message = self::normalizeMessage($this->originalMessage);

        /** @var TMeta $mergedMeta */
        $mergedMeta = array_merge($message->getMeta(), $this->originalMeta);

        $this->meta = $mergedMeta;
        $this->message = $message->withMeta($mergedMeta);

        return $this->message;
    }
}
