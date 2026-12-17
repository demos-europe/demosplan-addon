<?php

declare(strict_types=1);

namespace DemosEurope\DemosplanAddon\Contracts\Exceptions;

/**
 * Thrown if the header row (first row) of an imported tag file contains invalid column titles.
 *
 * Core and addons validate the headers of the file they parse. They throw their own exception implementing this
 * interface, so that the caller can show one consistent message, independent of who validated the file.
 */
interface TagImportHeaderExceptionInterface extends \Throwable
{
    /**
     * The unknown titles, as written in the file, each with the closest valid title or null if none is similar.
     *
     * @return array<string, string|null>
     */
    public function getUnknownColumnTitles(): array;

    /**
     * All column titles that are valid for the importing side, to show them to the user.
     *
     * @return list<string>
     */
    public function getValidColumnTitles(): array;

    /**
     * True if none of the titles of the header row is valid (or the header row is empty).
     */
    public function hasNoValidColumnTitles(): bool;
}
