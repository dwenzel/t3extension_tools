..  _contributing:

============
Contributing
============

The full description is in
`CONTRIBUTING.md <https://github.com/dwenzel/t3extension_tools/blob/main/CONTRIBUTING.md>`__.
This chapter summarises it.

..  _contributing-branching-model:

Branching model
===============

*   ``main`` is the default branch and holds the newest major version. Changes
    go through pull requests; direct pushes, force-pushes and deleting the
    branch are blocked. Maintainers merge pull requests after the checks have
    passed.
*   Older major versions get ``support/{major}.x`` branches (e.g.
    ``support/6.x``) if a fix is needed for them. They follow the same
    convention as ``main``.
*   All work happens in feature branches named after the issue:
    ``feature/{issue-number}-{title-in-kebab-case}``.
*   There are no ``develop`` or ``master`` branches. The former ``develop``
    branch is kept as the tag ``archive/develop``.

..  _contributing-workflow:

Workflow
========

#.  Create or pick a GitHub issue.
#.  Create a feature branch from ``main`` (or from the support branch).
#.  Make the change, including tests.
#.  Run ``composer lint && composer sca:php && composer test``.
#.  Open a pull request and reference the issue (``Closes #12``).
#.  By convention, a maintainer merges the pull request after the checks have
    passed and it has been reviewed.

Commit messages start with one of the tags ``[FEATURE]`` ``[TASK]``
``[BUGFIX]`` ``[DOC]`` ``[CI]`` ``[SECURITY]`` ``[RELEASE]``. Breaking changes
are prefixed with ``[!!!]``. The commit subjects become the entries of the
``ChangeLog``, which is written in the release pull request.

..  _contributing-releases:

Releases
========

#.  A release pull request (``[RELEASE] Release of t3extension_tools x.y.z``)
    adds the version block to ``ChangeLog`` and sets the version in
    :file:`composer.json` (``extra.typo3/cms.version``) and
    :file:`ext_emconf.php`.
#.  The release pull request is merged with a merge commit, and the merge
    commit is tagged with ``x.y.z`` (no prefix).
#.  The tag starts ``release.yml`` (GitHub release, Packagist) and
    ``publish-ter.yml`` (TER upload, needs the secret ``TYPO3_API_TOKEN``).
    Both check that the tag matches the versions in :file:`composer.json` and
    :file:`ext_emconf.php`.

..  _contributing-tests:

Tests and quality tools
=======================

..  list-table::
    :header-rows: 1

    *   - Command
        - Purpose

    *   - ``composer test:unit``
        - Unit tests

    *   - ``composer test:functional``
        - Functional tests, on SQLite by default

    *   - ``composer test:coverage:unit``
        - Unit tests with coverage (PCOV or Xdebug)

    *   - ``composer test:coverage:functional``
        - Functional tests with coverage

    *   - ``composer lint`` / ``composer fix``
        - Check / fix coding standards

    *   - ``composer sca:php``
        - PHPStan

See :ref:`Development <development-running-the-tests>` for running the tests
with a local PHP or in DDEV.

..  toctree::
    :titlesonly:

    Development
    CodeQuality
