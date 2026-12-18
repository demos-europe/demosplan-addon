<?php

declare(strict_types=1);

namespace DemosEurope\DemosplanAddon\Contracts\Events;

/**
 * Batch variant of {@see GetTopicalTagRelationEventInterface}: asks for the topical state of many tags at once,
 * so the answering addon can look them up in one query instead of one event and one query per tag.
 *
 * Tags the answering addon knows nothing about are left out of the result. The dispatcher decides how to treat
 * them; the single tag event counts such tags as topical.
 */
interface GetTopicalTagRelationsEventInterface
{
    /**
     * @return list<string>
     */
    public function getTagIds(): array;

    /**
     * @return array<string, bool> tag id => is topical, only for the tags that got an answer
     */
    public function getIsTopicalByTagId(): array;

    /**
     * @param array<string, bool> $isTopicalByTagId tag id => is topical
     */
    public function setIsTopicalByTagId(array $isTopicalByTagId): void;
}
