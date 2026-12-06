..  _development:

=================
Development Guide
=================

This page describes how to set up the repository, run the tests and render
the documentation. The quality tools are described in
:ref:`Code Quality <code-quality>`, the workflow for changes in
:ref:`Contributing <contributing>`.

..  contents:: Table of Contents
    :local:
    :depth: 1

..  _development-setup:

Setup
=====

..  code-block:: bash

    git clone https://github.com/dwenzel/t3extension_tools.git
    cd t3extension_tools
    composer install

The supported TYPO3 and PHP versions are listed in
:ref:`Requirements <installation-requirements>`.

The tests are in :file:`Tests/Unit/` and :file:`Tests/Functional/`, the
PHPUnit configurations in :file:`Tests/Build/UnitTests.xml` and
:file:`Tests/Build/FunctionalTests.xml`. The functional tests use the fixture
extensions in :file:`Tests/Functional/Fixtures/Extensions/`: ``test_plugins``
for plugins, ``test_examples`` for the command and upgrade wizard traits.
The examples of the :ref:`developer guide <developer>` are copied from these
fixtures; ``DocumentationExamplesTest`` fails if an example differs from its
fixture file.

..  _development-running-the-tests:

Running the Tests
=================

Unit and functional tests run with a local PHP, DDEV is not needed. The
functional tests use SQLite (``pdo_sqlite``, set as default in
:file:`Tests/Build/FunctionalTests.xml`), as most jobs of the ``Tests``
workflow; the job ``functional-tests-mariadb`` runs them against MariaDB
10.11. The test scripts target the TYPO3 version installed by Composer. The
repository has no :file:`composer.lock`, so ``composer install`` installs
TYPO3 14.3; for TYPO3 13.4 run
``composer update -W --with typo3/cms-core:^13.4``.

Optionally the tests run in the `DDEV <https://ddev.readthedocs.io/>`__
environment of the repository (PHP 8.4). The functional tests use SQLite there
as well, unless ``typo3DatabaseDriver`` is set (see below); then they use the
MariaDB service ``db`` of DDEV.

To run the functional tests against another database, set the environment
variables ``typo3DatabaseDriver`` (for example ``mysqli`` or ``pdo_pgsql``),
``typo3DatabaseHost``, ``typo3DatabasePort``, ``typo3DatabaseName``,
``typo3DatabaseUsername`` and ``typo3DatabasePassword``. Without
``typo3DatabaseDriver`` the other variables have no effect and SQLite is used.
The job ``functional-tests-mariadb`` sets these variables in
:file:`.github/workflows/tests.yml`. Tests that need MySQL or MariaDB are
skipped on other databases.

Against MariaDB in a Docker container:

..  code-block:: bash

    docker run -d --rm --name t3et-mariadb \
        -e MARIADB_ROOT_PASSWORD=root -p 3306:3306 mariadb:10.11

    typo3DatabaseDriver=mysqli \
    typo3DatabaseHost=127.0.0.1 typo3DatabasePort=3306 \
    typo3DatabaseName=func_test \
    typo3DatabaseUsername=root typo3DatabasePassword=root \
        composer test:functional

    docker stop t3et-mariadb

The testing framework creates a database for each test case, so the user
needs the privilege to create databases. Wait until the container accepts
connections before the tests start.

In DDEV the other variables are set in :file:`.ddev/config.yaml` (host ``db``,
user ``root``, password ``root``), only the driver is needed:

..  code-block:: bash

    ddev exec typo3DatabaseDriver=mysqli composer test:functional

Prerequisites
-------------

*   PHP 8.3 or 8.4 with the extension ``pdo_sqlite``, and Composer; runs
    against MariaDB need the extension ``mysqli`` as well
*   or DDEV and Docker (PHP and Composer run inside the container)

With DDEV install the dependencies inside the container:

..  code-block:: bash

    ddev start
    ddev composer install

Run the tests
-------------

..  code-block:: bash

    # Unit tests
    composer test:unit

    # Functional tests
    composer test:functional

    # Both suites
    composer test

Run a single test class or method with the matching PHPUnit configuration:

..  code-block:: bash

    .Build/bin/phpunit -c Tests/Build/UnitTests.xml --filter DeleteLogsTest
    .Build/bin/phpunit -c Tests/Build/FunctionalTests.xml --filter ExtensionLoadedTest

With DDEV prefix the commands with ``ddev`` (``ddev composer test``,
``ddev exec .Build/bin/phpunit ...``).

Coverage
--------

Coverage needs PCOV or Xdebug. PCOV is installed in the DDEV web container;
with Xdebug set ``XDEBUG_MODE=coverage``. Each command prints a text summary
and writes an HTML report to :file:`.Build/log/coverage/html/unit/` or
:file:`.Build/log/coverage/html/functional/`:

..  code-block:: bash

    composer test:coverage:unit
    composer test:coverage:functional

    # with Xdebug
    XDEBUG_MODE=coverage composer test:coverage:unit

    # with DDEV
    ddev composer test:coverage:unit
    ddev composer test:coverage:functional

``composer test:coverage`` (HTML) and ``composer test:coverage-clover``
(:file:`clover.xml`) run the unit tests with coverage as well and write to
:file:`.Build/log/coverage/`.

``composer test:coverage:check`` runs the unit and the functional tests with
coverage, merges both Clover reports and fails if the combined line coverage
is below the threshold (see :ref:`Coverage threshold <code-quality-coverage>`).
It lists the files below the threshold and sets ``XDEBUG_MODE=coverage``
itself:

..  code-block:: bash

    composer test:coverage:check

    # with DDEV
    ddev composer test:coverage:check

Cleanup
-------

The testing framework does not remove the instance folders it creates. The
SQLite databases are stored there too. Remove them when they pile up:

..  code-block:: bash

    rm -rf .Build/Web/typo3temp/var/tests

Troubleshooting
---------------

*   **could not find driver**: the PHP extension ``pdo_sqlite`` is missing.
*   **No code coverage driver available**: run the coverage through the
    ``test:coverage:*`` scripts inside DDEV, where PCOV is available. Outside
    DDEV install PCOV or Xdebug and set ``XDEBUG_MODE=coverage``.
*   **No tests executed**: the test scripts fail on an empty suite. Check the
    ``<directory>`` paths in :file:`Tests/Build/UnitTests.xml` and
    :file:`Tests/Build/FunctionalTests.xml`.
*   **Unable to determine path to entry script**: the web root
    :file:`.Build/Web` is missing or empty. Run ``composer install`` to
    recreate it, then run the tests again. DDEV creates an empty
    :file:`.Build/Web` itself, so ``ddev start`` works before the first
    install.

..  _development-rendering-the-documentation:

Rendering the Documentation
===========================

The documentation in :file:`Documentation/` is written in reStructuredText and
rendered with the TYPO3 render-guides, as on docs.typo3.org. To render it
locally into :file:`Documentation-GENERATED-temp/`:

..  code-block:: bash

    docker run --rm --pull always --user "$(id -u):$(id -g)" \
        -v "$(pwd)":/project \
        ghcr.io/typo3-documentation/render-guides:latest --config=Documentation

The workflow ``documentation.yml`` renders with ``--minimal-test``, which fails
on warnings such as unresolved references. It runs on changes in
:file:`Documentation/`, of :file:`composer.json` and of the workflow itself.

The workflow uses a fixed version of the image (``render-guides:0.47.5``), so
that a new release does not break the check unnoticed; docs.typo3.org renders
with the current release. To update it, look up the newest tag in the
`releases of render-guides <https://github.com/TYPO3-Documentation/render-guides/releases>`__,
render locally with that tag and ``--minimal-test``, fix any new warnings and
change the tag in :file:`.github/workflows/documentation.yml`.
