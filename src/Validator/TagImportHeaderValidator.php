<?php

declare(strict_types=1);

namespace DemosEurope\DemosplanAddon\Validator;

use DemosEurope\DemosplanAddon\Exception\TagImportHeaderException;

/**
 * Validates the header row (first row) of an imported tag file and locates its columns by their title.
 * Shared by core and addons that parse tag files, so both report the same errors.
 * The valid titles of an addon are the core titles plus its own, e.g. the isTopical column.
 *
 * Titles are compared trimmed, without a leading UTF-8 BOM and case-insensitive.
 */
class TagImportHeaderValidator
{
    public const TITLE_ASSIGNEE = 'Bearbeiter*in';
    public const TITLE_BOILERPLATE = 'Textbausteininhalt';
    public const TITLE_DESCRIPTION = 'Beschreibung';
    public const TITLE_TAG = 'Schlagwortname';
    public const TITLE_TOPIC = 'Thema';
    public const TITLE_USE_BOILERPLATE = 'Textbaustein (ja/nein)';

    /**
     * An unknown title is only suggested as a typo of a valid one up to this distance ...
     */
    private const MIN_SUGGESTION_DISTANCE = 2;

    /**
     * ... or up to this share of the length of the valid title, whichever is larger.
     */
    private const SUGGESTION_DISTANCE_RATIO = 0.3;

    /**
     * @return list<string>
     */
    public function getCoreTitles(): array
    {
        return [
            self::TITLE_TOPIC,
            self::TITLE_TAG,
            self::TITLE_ASSIGNEE,
            self::TITLE_DESCRIPTION,
            self::TITLE_USE_BOILERPLATE,
            self::TITLE_BOILERPLATE,
        ];
    }

    /**
     * Empty header cells (e.g. from trailing separators) are ignored.
     *
     * @param array<int, mixed> $columnTitles the cells of the header row
     * @param list<string>      $validTitles
     *
     * @throws TagImportHeaderException if a title is unknown or no title is valid
     */
    public function assertValid(array $columnTitles, array $validTitles): void
    {
        $validByNormalizedTitle = [];
        foreach ($validTitles as $validTitle) {
            $validByNormalizedTitle[$this->normalize($validTitle)] = $validTitle;
        }

        $unknownTitles = [];
        $hasValidTitle = false;
        foreach ($columnTitles as $columnTitle) {
            $displayTitle = $this->clean((string) $columnTitle);
            if ('' === $displayTitle) {
                continue;
            }

            if (isset($validByNormalizedTitle[$this->normalize($displayTitle)])) {
                $hasValidTitle = true;
                continue;
            }

            $unknownTitles[$displayTitle] = $this->findClosestTitle($displayTitle, $validTitles);
        }

        if (!$hasValidTitle || [] !== $unknownTitles) {
            throw new TagImportHeaderException($unknownTitles, $validTitles, !$hasValidTitle);
        }
    }

    /**
     * @param array<int, mixed> $columnTitles
     *
     * @return int|null index of the first column with the given title or null if the file has none
     */
    public function findColumnIndex(array $columnTitles, string $title): ?int
    {
        $normalizedTitle = $this->normalize($title);
        foreach ($columnTitles as $index => $columnTitle) {
            if ($this->normalize((string) $columnTitle) === $normalizedTitle) {
                return $index;
            }
        }

        return null;
    }

    /**
     * @param list<string> $validTitles
     */
    private function findClosestTitle(string $unknownTitle, array $validTitles): ?string
    {
        $normalizedUnknownTitle = $this->normalize($unknownTitle);
        $closestTitle = null;
        $closestDistance = PHP_INT_MAX;

        foreach ($validTitles as $validTitle) {
            $normalizedValidTitle = $this->normalize($validTitle);
            $distance = levenshtein($normalizedUnknownTitle, $normalizedValidTitle);
            $maxDistance = max(
                self::MIN_SUGGESTION_DISTANCE,
                (int) floor(mb_strlen($normalizedValidTitle) * self::SUGGESTION_DISTANCE_RATIO)
            );

            if ($distance <= $maxDistance && $distance < $closestDistance) {
                $closestTitle = $validTitle;
                $closestDistance = $distance;
            }
        }

        return $closestTitle;
    }

    private function normalize(string $title): string
    {
        return mb_strtolower($this->clean($title));
    }

    private function clean(string $title): string
    {
        return trim(str_replace("\xEF\xBB\xBF", '', $title));
    }
}
