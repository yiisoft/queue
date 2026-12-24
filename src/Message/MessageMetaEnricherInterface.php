<?php

declare(strict_types=1);

namespace Yiisoft\Queue\Message;

/**
 * Enriches message metadata with the data the object provides.
 *
 * @phpstan-import-type MessageMeta from Message
 */
interface MessageMetaEnricherInterface
{
    /**
     * Returns the message metadata with the data of this object added to it.
     *
     * @param MessageMeta $meta Current message metadata.
     * @param Message $message Message the metadata belongs to.
     *
     * @return MessageMeta New message metadata.
     */
    public function enrich(array $meta, Message $message): array;
}
