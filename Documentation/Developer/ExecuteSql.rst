..  _developer-execute-sql:

===================
Executing SQL Files
===================

``ExecuteSqlTrait`` implements ``execute()`` of a console command: it
executes an SQL file on a database connection of TYPO3. The statements are
executed one by one through Doctrine DBAL, no database client binary is
needed. The changes since 6.x are listed in
:ref:`Upgrade from 6.x to 7.x <upgrade-7-execute-sql-trait>`.

..  contents:: Table of Contents
    :local:
    :depth: 1

..  _developer-execute-sql-constants:

Required constants
==================

The command class must define these constants. The trait reads them without
a check, so a missing constant ends the command with a PHP error.

..  list-table::
    :header-rows: 1

    *   - Constant
        - Meaning

    *   - ``SQL_FILE_PATH``
        - Path of the SQL file, absolute or in ``EXT:`` notation. Read by
          ``getSqlFilePath()``
    *   - ``OPTION_CONNECTION``
        - Name of the option that holds the connection name. The command must
          define this option, usually with ``ConnectionOption``
          (``ConnectionOption::NAME``, default ``Default``)
    *   - ``MESSAGE_STARTING``
        - Printed as a comment before the connection is checked
    *   - ``MESSAGE_SUCCESS``
        - Printed after all statements were executed
    *   - ``ERROR_MISSING_CONNECTION``
        - Printed if the connection name is not configured in TYPO3
    *   - ``ERROR_SQL_EXECUTION_FAILED``
        - Printed with the message of the database if a statement fails

``ConfigureTrait`` needs ``MESSAGE_DESCRIPTION_COMMAND`` and
``MESSAGE_HELP_COMMAND`` in addition, see
:ref:`developer-commands-configure-trait`. Scalar values of the message
constants are converted to string.

The trait reads ``SQL_FILE_PATH`` with ``static::``, the other constants
with ``self::``: they are taken from the class that uses the trait, a
subclass cannot change them.

..  _developer-execute-sql-example:

Example
=======

The trait uses ``InitializeTrait``, which creates the ``SymfonyStyle`` for
the output in ``initialize()``. It also defines the constructor
``__construct(?string $name = null)``. ``ConfigureTrait`` and
``OptionAwareTrait`` add the option ``--connection``:

..  example-source: Tests/Functional/Fixtures/Extensions/test_examples/Classes/Command/ExecuteSqlCommand.php

..  code-block:: php
    :caption: Command class

    namespace DWenzel\T3extensionTools\TestExamples\Command;

    use DWenzel\T3extensionTools\Command\Option\ConnectionOption;
    use DWenzel\T3extensionTools\Command\OptionAwareInterface;
    use DWenzel\T3extensionTools\Traits\Command\ConfigureTrait;
    use DWenzel\T3extensionTools\Traits\Command\ExecuteSqlTrait;
    use DWenzel\T3extensionTools\Traits\Command\OptionAwareTrait;
    use Symfony\Component\Console\Command\Command;

    /**
     * Executes the SQL file of the fixture extension with ExecuteSqlTrait.
     */
    class ExecuteSqlCommand extends Command implements OptionAwareInterface
    {
        use ConfigureTrait;
        use ExecuteSqlTrait;
        use OptionAwareTrait;

        public const string SQL_FILE_PATH = 'EXT:test_examples/Resources/Private/SQL/example.sql';
        public const string OPTION_CONNECTION = ConnectionOption::NAME;
        public const string MESSAGE_DESCRIPTION_COMMAND = 'Executes an SQL file';
        public const string MESSAGE_HELP_COMMAND = 'Executes the SQL file of the fixture extension';
        public const string MESSAGE_STARTING = 'Executing the SQL file...';
        public const string MESSAGE_SUCCESS = 'The SQL file was executed.';
        public const string ERROR_MISSING_CONNECTION = 'No database connection with this name found.';
        public const string ERROR_SQL_EXECUTION_FAILED = 'Execution of SQL statement failed';

        /**
         * @var string[]
         */
        protected static array $optionsToConfigure = [
            ConnectionOption::class,
        ];
    }

..  example-source: Tests/Functional/Fixtures/Extensions/test_examples/Configuration/Services.yaml

..  code-block:: yaml
    :caption: Configuration/Services.yaml

    DWenzel\T3extensionTools\TestExamples\Command\ExecuteSqlCommand:
      tags:
        - name: 'console.command'
          command: 'test-examples:execute-sql'
          description: 'Execute the SQL file of the fixture extension'
          schedulable: false

``vendor/bin/typo3 test-examples:execute-sql`` executes the file on the
connection ``Default``, ``--connection=Other`` on the connection ``Other``.

To compute the path of the file, override ``getSqlFilePath()``. To read the
SQL from another source, override ``readSqlFile(string $path): ?string``;
``null`` means the file is missing.

The functional test ``Tests/Functional/Command/ExecuteSqlCommandTest.php``
covers this command and the exit codes, the unit test
``Tests/Unit/Traits/Command/ExecuteSqlTraitTest.php`` the splitting of the
statements.

..  _developer-execute-sql-exit-codes:

Execution and exit codes
========================

#.  The command prints ``MESSAGE_STARTING``.
#.  If the connection name is not configured in TYPO3, it prints
    ``ERROR_MISSING_CONNECTION`` and returns ``1_641_390_076``.
#.  If the SQL file is missing or not readable, it prints an error with the
    path and returns ``1_795_339_730``. The file is read only now, not when
    the command is constructed.
#.  It splits the file into statements (see below) and executes them in their
    order. If a statement fails, it prints ``ERROR_SQL_EXECUTION_FAILED``
    and the message of the database and returns ``1_641_390_086``. Execution
    stops at the failing statement; statements executed before it are not
    rolled back.
#.  Otherwise it prints ``MESSAGE_SUCCESS`` and returns ``0``.

The exit codes are the values returned by the command, e.g. by
``Command::run()``. A process exit status is limited to 0-255: the TYPO3
command line (``vendor/bin/typo3``) and Symfony's ``Application`` with
auto exit return ``255`` for any larger value, so a shell sees ``255`` for
all three errors. Tell them apart by the error message, or call
``Command::run()`` in PHP to get the full value.

..  _developer-execute-sql-format:

Supported SQL
=============

The trait splits the file into statements itself
(``splitSqlStatements()``). On MySQL and MariaDB connections it follows the
MySQL syntax, on other connections the SQL standard:

*   A statement ends with ``;`` outside of quotes and comments. Statements may
    span several lines, and several statements may be on one line. Empty
    statements are skipped.
*   ``'...'``, ``"..."`` and ```...``` are copied unchanged, so a ``;`` or
    comment marker inside them does not end the statement. A quote inside is
    escaped by doubling it; on MySQL and MariaDB connections also by a
    backslash (not inside ```...```).
*   Comments up to the end of the line, also after a statement:

    *   MySQL and MariaDB: ``#``, and ``--`` followed by whitespace, a control
        character or the end of the input. ``--`` at the start of a line
        (after optional whitespace) is a comment as well, e.g. a line of
        dashes. Otherwise ``1--1`` stays an expression, as in MySQL. The
        line-start rule applies anywhere in the file, also inside a
        statement: in ``SELECT 1\n--1;`` the second line is removed as a
        comment, while the ``mysql`` client would send ``SELECT 1 --1``. This
        is a documented limit.
    *   Other platforms: ``--`` always. ``#`` is an ordinary character (e.g.
        the PostgreSQL operators ``#`` and ``#>>``), so do not use ``#``
        comments there.

*   ``/* ... */`` comments are removed anywhere. MySQL executable comments and
    optimizer hints (``/*! ... */``, ``/*+ ... */``) are kept and sent to the
    database.
*   Not supported: client commands of the ``mysql`` CLI (``DELIMITER``,
    ``SOURCE``, ``\G``, ...), so stored procedures or triggers with custom
    delimiters cannot be created this way; PostgreSQL dollar-quoted strings
    (``$$ ... $$``) and escape strings (``E'...'``); the MySQL SQL mode
    ``NO_BACKSLASH_ESCAPES``. Statements containing them may be split or
    merged wrongly.

The SQL itself must suit the platform of the connection. The SQL file of the
example:

..  example-source: Tests/Functional/Fixtures/Extensions/test_examples/Resources/Private/SQL/example.sql

..  code-block:: sql
    :caption: Resources/Private/SQL/example.sql

    -- SQL file of the fixture command
    DROP TABLE IF EXISTS tx_t3extensiontools_fixture;
    CREATE TABLE tx_t3extensiontools_fixture (uid INT PRIMARY KEY, title VARCHAR(255));
    INSERT INTO tx_t3extensiontools_fixture VALUES (1, 'example');
