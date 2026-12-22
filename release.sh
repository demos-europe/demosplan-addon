#!/usr/bin/env bash
#
# Releases a new version of the demosplan-addon base package.
#
# Usage: ./release.sh <version>    e.g. ./release.sh v0.91
#
# - turns the "## UNRELEASED" section of CHANGELOG.md into the new version
# - sets the version in composer.json
# - commits both files as "Prepare release <version>"
# - creates the annotated tag <version>
# - pushes the commit and the tag to origin
#
# Run it on a clean, up to date main branch.

set -euo pipefail

readonly CHANGELOG_FILE="CHANGELOG.md"
readonly COMPOSER_FILE="composer.json"
readonly RELEASE_BRANCH="main"
readonly REMOTE="origin"

die() {
    echo "Error: $*" >&2
    exit 1
}

trap 'echo "Release aborted. Check \"git status\" before running the script again." >&2' ERR

release_version="${1:-}"

[[ -n "$release_version" ]] || die "Usage: $0 <version> (e.g. $0 v0.91)"
[[ "$release_version" =~ ^v[0-9]+\.[0-9]+(\.[0-9]+)?$ ]] \
    || die "Version \"$release_version\" does not match the tag format, e.g. v0.91"

command -v jq > /dev/null || die "jq is required"

cd "$(git rev-parse --show-toplevel)"

[[ "$(git symbolic-ref --short HEAD)" == "$RELEASE_BRANCH" ]] || die "Run this on the $RELEASE_BRANCH branch"
[[ -z "$(git status --porcelain)" ]] || die "The working tree is not clean"

git pull --ff-only "$REMOTE" "$RELEASE_BRANCH"
git fetch --tags "$REMOTE"

if git rev-parse --quiet --verify "refs/tags/$release_version" > /dev/null; then
    die "Tag $release_version already exists"
fi

grep -qE '^## UNRELEASED[[:space:]]*$' "$CHANGELOG_FILE" || die "$CHANGELOG_FILE has no \"## UNRELEASED\" section"

# Count the entries between "## UNRELEASED" and the next heading
entry_count=$(awk '
    /^## UNRELEASED[[:space:]]*$/ { found = 1; next }
    found && /^## /               { exit }
    found && NF                   { count++ }
    END                           { print count + 0 }
' "$CHANGELOG_FILE")
[[ "$entry_count" -gt 0 ]] || die "The UNRELEASED section of $CHANGELOG_FILE is empty"

release_date=$(date +"%Y-%m-%d")

head -n 20 "$CHANGELOG_FILE"
echo
read -r -p "Release $release_version ($release_date) with the changelog above? (y/n): " choice
[[ "$choice" == "y" ]] || { echo "Aborted."; exit 0; }

tmp_file=$(mktemp)
trap 'rm -f "$tmp_file"' EXIT

# Insert the version heading below "## UNRELEASED", so the existing entries belong to the new version.
# Write back with cat to keep the file permissions.
awk -v heading="## $release_version ($release_date)" '
    { print }
    /^## UNRELEASED[[:space:]]*$/ { print ""; print heading }
' "$CHANGELOG_FILE" > "$tmp_file"
cat "$tmp_file" > "$CHANGELOG_FILE"

jq --arg version "$release_version" '.version = $version' "$COMPOSER_FILE" > "$tmp_file"
cat "$tmp_file" > "$COMPOSER_FILE"

git add -- "$CHANGELOG_FILE" "$COMPOSER_FILE"
git commit -m "Prepare release $release_version"
git tag -a "$release_version" -m "Release $release_version"
echo "Release commit and tag $release_version created."

git push "$REMOTE" "$RELEASE_BRANCH" \
    || die "Pushing $RELEASE_BRANCH failed. The commit and the tag exist locally, push them manually."
git push "$REMOTE" "$release_version" \
    || die "Pushing the tag failed. Run: git push $REMOTE $release_version"

echo "Released $release_version: pushed $RELEASE_BRANCH and the tag to $REMOTE."
