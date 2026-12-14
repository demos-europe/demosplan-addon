<?php

declare(strict_types=1);

namespace DemosEurope\DemosplanAddon\Exception;

use DemosEurope\DemosplanAddon\Contracts\Exceptions\TagImportHeaderExceptionInterface;
use Exception;

/**
 * Thrown if the header row of an imported tag file contains unknown column titles or no valid title at all.
 * The import is aborted before anything was persisted.
 */
class TagImportHeaderException extends Exception implements TagImportHeaderExceptionInterface
{
    /**
     * @param array<string, string|null> $unknownColumnTitles unknown title => closest valid title or null
     * @param list<string>               $validColumnTitles
     */
    public function __construct(
        private readonly array $unknownColumnTitles,
        private readonly array $validColumnTitles,
        private readonly bool $noValidColumnTitles,
    ) {
        parent::__construct('Tag import header validation failed, unknown column(s): '
            .implode(', ', array_keys($unknownColumnTitles)));
    }

    public function getUnknownColumnTitles(): array
    {
        return $this->unknownColumnTitles;
    }

    public function getValidColumnTitles(): array
    {
        return $this->validColumnTitles;
    }

    public function hasNoValidColumnTitles(): bool
    {
        return $this->noValidColumnTitles;
    }
}
