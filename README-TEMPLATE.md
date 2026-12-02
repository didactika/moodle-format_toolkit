# Setting up a repo created from this template

This file is a one-time checklist for whoever creates a new repository from
`template-moodle-plugin`. Work through it before the first real release,
then delete this file (or fold whatever is still relevant into the plugin's
real README -- your call).

## 1. Fill in `version.php`

Four fields drive everything else in this template; do not skip any of them:

- `$plugin->component` -- `<type>_<name>`, e.g. `local_servicemanager`,
  `mod_forum`. Must match the folder Moodle installs this plugin into.
  `release.yml` derives the release zip's filename and its internal folder
  name from this value (see the comment in that step).
- `$plugin->version` -- an integer `YYYYMMDDXX` with no quotes and no suffix
  (`2026101100`). `YYYYMMDD` is the date the branch (the line) was created and
  **stays fixed for it**; only the 2-digit counter `XX` goes up, and only when a
  change must reach the sites (an upgrade step, a new web service, a new table).
  A newer line starts at a later date than every number of the older one, so
  Moodle always upgrades towards the newer line. `release.yml` refuses a version
  that is not ten digits.
- `$plugin->release` -- `X.Y.Z-m<LLL>`: the delivery (semantic versioning, the
  same for the lines that ship the same changes) and the lowest Moodle version of
  the line (`1.1.0-m405`, `1.1.0-m503`). `release.yml` refuses any other form.
- `$plugin->requires` -- the lowest Moodle core version this plugin installs
  on, expressed as Moodle core's own `version.php` integer -- not one of the
  branch codes used by `$plugin->supported`. These are two different
  numbering systems; see the comment in `version.php`.
- `$plugin->supported` -- the list of Moodle versions (as integer branch
  codes: `405` = 4.5, `502` = 5.2, ...) this plugin is tested against. See
  the next section -- **this is the only place that list lives.**

Also fill in `@copyright`/`@author` in the file's docblock and set
`$plugin->maturity` (`MATURITY_ALPHA` while unstable, `MATURITY_STABLE` once
you'd recommend it for production).

## 2. Add `lang/en/<component>.php`

This template does not ship one, and Moodle requires it: `moodle-plugin-ci
validate` fails immediately with "Failed to find required file:
lang/en/<component>.php" without it -- confirmed the hard way, building the
first plugin from this template. Create it with at least the mandatory
`pluginname` string:

```php
<?php
defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'REPLACE-ME';
```

Match the component name from step 1 exactly -- `lang/en/local_servicemanager.php`
for `local_servicemanager`, not `lang/en/servicemanager.php` or anything else.

## 3. Declaring which Moodle versions this plugin supports

`$plugin->supported` in `version.php` is the single source of truth. Do not
also list Moodle versions anywhere in `ci.yml` -- there is nowhere left to
put them:

- `ci.yml`'s `setup` job reads `$plugin->supported` directly and builds the
  `php x moodle-branch x database` test matrix from it, so adding or
  dropping a Moodle version is a one-line change in `version.php` alone.
- `$plugin->supported` is a range, `[lowest, highest]`, and the matrix holds every
  Moodle version of `MOODLE_PHP_TABLE` between the two, both included, each with
  the PHP versions Moodle supports for it. `[405, 502]` tests 4.5, 5.0, 5.1 and
  5.2, not only the two ends.
- The only other input is `MOODLE_PHP_TABLE`, a small table inside that same
  `setup` job mapping each Moodle version to the PHP versions it supports.
  That is a fact about Moodle, not about this plugin, so it changes only
  when a new Moodle version ships (roughly twice a year) -- see the comment
  above the table in `ci.yml` for its source and the date it was last
  checked, and extend it (never guess) before adding a newer Moodle version
  to `$plugin->supported`.
- If you add a version to `$plugin->supported` with no matching row in
  `MOODLE_PHP_TABLE`, the `setup` job fails loudly instead of silently
  testing the wrong (or no) PHP versions for it.

This is a deliberate design choice: the previous, more obvious approach --
declaring supported Moodle versions in the matrix, in an `exclude:` list,
*and* in `version.php`, with a comment tying them together -- is what this
template replaces, because those three declarations drift out of sync in
practice and nothing catches it when they do.

## 4. Branch scheme: `main` plus every `MOODLE_XXX_STABLE` this template ships

- `main` is the newest line (and the default branch) and the one whose release is
  always the latest. There is no `develop`.
- **Each older line has one `MOODLE_<LLL>_STABLE` branch**, where `<LLL>` is the lowest
  Moodle version the line supports (`MOODLE_400_STABLE` for 4.0 to 5.2). The newest line
  lives on `main` alone, with no stable branch of its own for now; when a newer line is
  born, the line that was on `main` gets its `MOODLE_<LLL>_STABLE` then. A line is
  created only when executable work needs it (a Moodle version the older line cannot
  carry), never one per Moodle release and never empty.
- **Every change goes in by a pull request from a dedicated branch** (`feat/...`,
  `fix/...`, `chore/...`), one pull request per line: a fix that applies to two lines
  is ported with a pull request to each. **`main` and every `MOODLE_*_STABLE` are
  protected:** no direct pushes and `CI complete` as the required status check.
  `ci.yml` already triggers on pushes and pull requests targeting any of them.
- Each line keeps its own `$plugin->release` and `$plugin->version`, see below.

### When a new line is needed

1. Add a row for the new Moodle version to `MOODLE_PHP_TABLE` in `ci.yml` (its PHP
   compatibility range -- see the comment above that table).
2. Cut `MOODLE_<LLL>_STABLE` for the line that was on `main` from the commit where the
   new line starts, and set `$plugin->requires` of the new line (on `main`) to that
   version's own GA build number from `https://moodledev.io/general/releases/<x.y>`
   (do not guess it).
3. Set `$plugin->supported` of each line to what it really supports, and
   `$plugin->version` of the new line to a date later than every number of the older
   line, counter `00`. The release is the same `X.Y.Z` with its own `-m<LLL>`.
4. If the plugin needs anything specific to that Moodle version, it goes on the line
   that needs it, not on the others.
5. Add `$plugin->incompatible` (the branch number) only to a line that is known not
   to work from that Moodle on.

This is the same operation the org would do to **this template itself** to
keep it current for the next plugin created from it -- see
`.claude/proposal/06-plantillas-org.md` if you're maintaining the template
rather than a plugin built from it.

## 5. Publishing a release

**The latest release is always the one of `main`.** A release published from a
`MOODLE_XXX_STABLE` branch is created with `--latest=false`, and every run of
`release.yml` ends by marking the release that `main` declares in
`version.php` as the latest, so a backport that is published after it never takes
the badge. The workflow also runs on every change to `version.php` and can be
started by hand from the Actions tab.

There is no publish step to configure or credentials to set up. Bump
`$plugin->release` in `version.php` by hand (e.g. `1.2.0-m405`) on whichever
branch is finishing a release -- `main`, or a `MOODLE_XXX_STABLE` backporting
a fix to an older Moodle version -- as part of the same commit/PR that
finishes it, and add a matching `## [1.2.0-m405]` section to that branch's own
`CHANGELOG.md`. `release.yml` takes it from there: on every push to `main`
or any `MOODLE_XXX_STABLE` branch that touches `version.php`, it checks
whether a `v<release>` tag already exists, and if not, tags the commit,
builds the plugin zip, and publishes a GitHub Release with that zip attached
and the matching `CHANGELOG.md` section as the release notes.

The `-m<LLL>` ending keeps the releases of two lines from ever colliding, so the same
`X.Y.Z` can be published by each line.

It is idempotent -- editing `version.php` for an unrelated reason, or
re-running the workflow, does nothing if the tag already exists.

Keep an `## [Unreleased]` section at the top of `CHANGELOG.md` between
releases; `release.yml` only extracts a section that already exists, and
falls back to a generic one-line note if it can't find one for the release
being published.

## 6. What you do NOT need to add here

- `SECURITY.md`, `CONTRIBUTING.md`, `CODE_OF_CONDUCT.md` -- inherited
  automatically from the organization's `.github` repo as long as this repo
  doesn't have its own. Adding a local copy would silently stop that
  inheritance.
- `codeql.yml` -- code scanning is configured at the organization level via
  the default setup API, not a per-repo workflow.
- `dependabot.yml` and the workflows in `.github/workflows/` -- these do
  **not** inherit from `.github`, which is exactly why this template already
  includes them for you.
- **No GitHub Environments, and no tag/release structure to protect.**
  Unlike the org's npm packages, a Moodle plugin is not published to any
  registry and nothing is deployed anywhere -- the zip attached to each
  GitHub Release is the only artifact this repo ever produces, and it needs
  no environment to represent it.

## Other files this template includes, and why

- `.gitattributes` -- marks `.github/`, `.gitignore` and `.gitattributes`
  themselves as `export-ignore`, so `release.yml`'s `git archive` step ships
  a clean plugin zip without CI/VCS-only files inside it.
- `.gitignore` -- ignores non-English language packs (`lang/*` except
  `lang/en/`). Once this plugin is registered in the Moodle plugins
  directory, translations are managed by Moodle's own AMOS translation
  system, not by this repository.
- `CHANGELOG.md` -- starts with just `## [Unreleased]`. This is required for
  the very first release to work at all: see step 5.
- `.github/dependabot.yml` -- `github-actions` updates are active by
  default; the `composer` ecosystem is present but commented out, since most
  Moodle plugins have no `composer.json` of their own. Uncomment it if this
  plugin adds one.
