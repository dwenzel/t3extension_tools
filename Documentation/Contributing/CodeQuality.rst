..  _code-quality:

============
Code Quality
============

The quality tools are development dependencies and run through Composer
scripts defined in :file:`composer.json`. Their configuration files are in the
root of the repository; the files are the reference, this page only summarises
them. The tests are described in
:ref:`Running the Tests <development-running-the-tests>`.

..  _code-quality-tools:

Tools
=====

..  list-table::
    :header-rows: 1

    *   - Tool
        - Configuration
        - Check
        - Fix

    *   - Composer Normalize
        - :file:`composer.json`
        - ``composer lint:composer``
        - ``composer fix:composer``

    *   - EditorConfig
        - :file:`.editorconfig`
        - ``composer lint:editorconfig``
        - ``composer fix:editorconfig``

    *   - PHP-CS-Fixer
        - :file:`.php-cs-fixer.dist.php`
        - ``composer lint:php``
        - ``composer fix:php``

    *   - TYPO3 Rector
        - :file:`rector.php`
        - ``composer lint:rector``
        - ``composer fix:rector``

    *   - TYPO3 Fractor
        - :file:`fractor.php`
        - ``composer lint:fractor``
        - ``composer fix:fractor``

    *   - PHPStan
        - :file:`phpstan.neon`
        - ``composer sca:php``
        - \-

``composer lint`` runs the five checks above in this order, ``composer fix``
applies the five fixes. ``composer sca`` runs PHPStan;
``composer test:phpstan`` is an alias of ``composer sca:php``. The checks to
run before a pull request are listed in :ref:`contributing-workflow`.

..  _code-quality-configuration:

Configuration
=============

PHP-CS-Fixer
    The rule set of ``typo3/coding-standards`` plus ``declare_strict_types``.
    Checks :file:`Classes/`, :file:`Configuration/`, :file:`Tests/` and
    :file:`ext_localconf.php`, except the fixtures in
    :file:`Tests/Unit/Fixtures/NonStrict/`.

PHPStan
    Level 6 for :file:`Classes/` and :file:`Tests/`. The Composer script sets
    a memory limit of 1 GB.

TYPO3 Rector
    PHP 8.3, the sets ``Typo3SetList::CODE_QUALITY``,
    ``Typo3SetList::GENERAL`` and ``Typo3LevelSetList::UP_TO_TYPO3_13``, the
    rule ``AddVoidReturnTypeWhereNoReturnRector`` and the version constraints
    of :file:`ext_emconf.php` (``ExtEmConfRector``). Checks :file:`Classes/`,
    :file:`Tests/`, :file:`ext_emconf.php` and :file:`ext_localconf.php`.

TYPO3 Fractor
    TypoScript in :file:`Configuration/` and :file:`Resources/`, set
    ``Typo3LevelSetList::UP_TO_TYPO3_13``, indentation with 2 spaces.

EditorConfig
    UTF-8, LF line endings and a final newline for all files. Indentation
    with 4 spaces by default, with 2 spaces for YAML, JSON, TypoScript and
    TS/JS, with tabs for NEON, XLF and SQL.

..  _code-quality-coverage:

Coverage threshold
    The line coverage of :file:`Classes/`, unit and functional tests
    combined, must be at least 95 %. A line counts as covered if one of the
    two suites covers it. ``composer test:coverage:check`` writes a Clover
    report per suite to :file:`.Build/log/coverage/`, and
    :file:`Tests/Build/check-coverage.php` merges them, lists the files below
    the threshold and fails below it. The threshold is defined only as the
    first argument of the script in the Composer script
    ``test:coverage:check``; change it there and on this page.

    CI measures with the latest TYPO3 version allowed by
    :file:`composer.json`. Code that runs only on another TYPO3 version
    (for example the FlexForm registration for TYPO3 13 in
    :php:`PluginRegistrar::register()`) is covered by the tests of the other
    TYPO3 version, but not counted. Deprecated example classes are counted;
    their few uncovered lines are within the margin.

A single file or directory can be checked with the binaries in
:file:`.Build/bin/`, for example:

..  code-block:: bash

    .Build/bin/php-cs-fixer fix --dry-run --diff Classes/Service/PluginRegistrar.php
    .Build/bin/phpstan analyse --memory-limit=1G Classes/Service

..  _code-quality-ci:

Continuous Integration
======================

The workflows in :file:`.github/workflows/` run on pushes to ``main``,
``feature/**`` and ``support/**`` and on pull requests into ``main`` and
``support/**``, unless noted otherwise. They install the development
dependencies (``composer install`` without ``--no-dev``), since the tools are
development dependencies.

..  list-table::
    :header-rows: 1

    *   - Workflow
        - Checks

    *   - :file:`ci.yml`
        - Quality gate (``composer validate --strict``, normalize,
          PHP-CS-Fixer, PHPStan, Rector, Fractor, EditorConfig, unit tests,
          ``composer audit``), unit tests on PHP 8.3 and 8.4, tool and
          configuration checks, outdated dependencies

    *   - :file:`tests.yml`
        - Unit and functional tests (SQLite) for TYPO3 13.4 and 14.3 on PHP 8.3
          and 8.4; functional tests on MariaDB 10.11 (service container) for
          TYPO3 13.4 and 14.3 on PHP 8.4; combined unit and functional test
          coverage (PHP 8.3, SQLite, latest TYPO3 version allowed by
          :file:`composer.json`) with a minimum line coverage
          (see :ref:`Coverage threshold <code-quality-coverage>`)

    *   - :file:`code-quality.yml`
        - PHP-CS-Fixer, PHPStan, Rector, Fractor, EditorConfig

    *   - :file:`static-analysis.yml`
        - PHPStan

    *   - :file:`composer-validate.yml`
        - ``composer validate --strict``, normalize and audit

    *   - :file:`typo3-compatibility.yml`
        - Rector checks against TYPO3 13.4 and 14.3, extension scanner

    *   - :file:`documentation.yml`
        - Renders the documentation with ``--minimal-test``; only on changes
          in :file:`Documentation/`, :file:`composer.json` or the workflow
          (see :ref:`development-rendering-the-documentation`)

    *   - :file:`release.yml`
        - On version tags: version check, GitHub release, Packagist update

    *   - :file:`publish-ter.yml`
        - On version tags or manually: publish to the TER

..  _code-quality-resources:

Resources
=========

*   `TYPO3 Coding Guidelines <https://docs.typo3.org/m/typo3/reference-coreapi/main/en-us/CodingGuidelines/>`__
*   `PHP-CS-Fixer <https://cs.symfony.com/>`__
*   `PHPStan <https://phpstan.org/user-guide/getting-started>`__
*   `TYPO3 Rector <https://github.com/sabbelasichon/typo3-rector>`__
*   `TYPO3 Fractor <https://github.com/andreaswolf/fractor>`__
