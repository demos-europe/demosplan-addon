# demosPlan addon base package

> Base package to create Addons for demosPlan

```bash
composer require demos-europe/demosplan-addon
```

# Release

To release a new version, run on a clean `main` branch:

```bash
./release.sh <version>    # e.g. ./release.sh v0.91
```

It turns the `## UNRELEASED` section of `CHANGELOG.md` into the new version, sets the version in
`composer.json`, commits both, creates an annotated tag and pushes the commit and the tag to `origin`.

Afterwards raise the `demos-europe/demosplan-addon` constraint in demosplan-core and in the addons
that need the new version.
