<?php

declare(strict_types=1);

namespace Yiisoft\Queue\Message;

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
    private ?MessageInterface $normalizedMessage = null;

    /**
     * @var TMeta|null
     */
    private ?array $normalizedMeta = null;

    /**
     * @param Envelope<*>|MessageInterface $message
     * @param TMeta $meta
     */
    public function __construct(
        private readonly self|MessageInterface $message,
        protected readonly array $meta,
    ) {}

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
        if ($this->normalizedMeta === null) {
            $this->normalize();
        }
        return $this->normalizedMeta;
    }

    /**
     * @phpstan-assert !null $this->normalizedMessage
     * @phpstan-assert !null $this->normalizedMeta
     */
    private function normalize(): MessageInterface
    {
        if ($this->normalizedMessage !== null) {
            return $this->normalizedMessage;
        }

        $message = $this->message;
        $metas = [$this->meta];
        while ($message instanceof Envelope) {
            if ($message->normalizedMessage !== null) {
                $message = $message->normalizedMessage;
                break;
            }
            $metas[] = $message->meta;
            $message = $message->message;
        }
        /** @var TMeta $mergedMeta */
        $mergedMeta = array_merge($message->getMeta(), ...array_reverse($metas));

        $this->normalizedMeta = $mergedMeta;
        $this->normalizedMessage = $message->withMeta($mergedMeta);

        return $this->normalizedMessage;
    }
}
