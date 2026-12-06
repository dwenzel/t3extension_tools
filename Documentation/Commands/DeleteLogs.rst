..  _commands-delete-logs:

==================================
Delete log files (``delete-logs``)
==================================

The command ``t3extension-tools:delete-logs`` deletes files in one directory
whose name matches a regular expression and which are older than a given
number of days. It can be run on the command line and as a scheduler task.

..  _commands-delete-logs-usage:

Usage
=====

..  code-block:: bash

    vendor/bin/typo3 t3extension-tools:delete-logs [<age> [<directory> [<pattern>]]]

The arguments are positional. To pass a pattern, the age and the directory
must be given as well.

..  _commands-delete-logs-arguments:

Arguments
=========

..  list-table::
    :header-rows: 1
    :widths: 15 15 70

    *   - Argument
        - Default
        - Description

    *   - ``age``
        - ``90``
        - Minimum age in full days. A file is deleted if it is older than this
          number of days; a file of exactly this age is kept. Must be a whole
          number of ``0`` or more.

    *   - ``directory``
        - ``var/log``
        - Directory that contains the files, see
          :ref:`commands-delete-logs-directory`. Subdirectories are not
          searched.

    *   - ``pattern``
        - (none)
        - Regular expression including delimiters, e.g. ``/\.log$/``. It is
          matched against the file name only, not against the path.
          Although the argument is optional for the console, the command
          stops with exit code ``2`` if it is missing.

Only files and links to files are deleted. Directories whose name matches the
pattern are skipped. A link is deleted itself, not its target.

..  _commands-delete-logs-directory:

Directory
=========

The ``directory`` argument is resolved as follows:

*   A relative path that starts with ``var/``, and ``var`` itself, is relative
    to the TYPO3 ``var`` path. This is :file:`var` in a Composer installation
    and :file:`typo3temp/var` in a legacy installation. For example,
    ``var/log`` (the default) is :file:`var/log` and ``var/log/archive`` is
    :file:`var/log/archive` of a Composer installation.
*   Any other relative path is relative to the public directory, e.g.
    ``fileadmin/logs`` is :file:`public/fileadmin/logs`.
*   An absolute path is used as it is.

A trailing slash makes no difference: ``var/log/`` is the same as ``var/log``.

A path that starts with ``var/`` must stay inside the ``var`` path: ``.`` and
``..`` are resolved against it, so ``var/log/../cache`` is the same as
``var/cache``. A path that leads out of it, e.g. ``var/..`` or
``var/../fileadmin``, is rejected with ``Invalid log file path`` and exit code
``1``.

``var`` alone is the whole ``var`` directory. Only the files directly in it
that match the pattern are deleted; subdirectories like :file:`cache` or
:file:`log` and their content are not touched.

Before version 7.1, only ``var/log`` was relative to the ``var`` path, and
other paths starting with ``var/`` were relative to the public directory, see
:ref:`upgrade-7-1-delete-logs-var-paths`.

The resolved path must be inside the project directory or inside one of the
paths in :php:`$GLOBALS['TYPO3_CONF_VARS']['BE']['lockRootPath']`, and the
directory must exist. Otherwise the command stops with
``Invalid log file path`` and exit code ``1``. A relative path that leads out
of the public directory, e.g. ``..`` or ``fileadmin/../..``, is always
rejected, also if ``lockRootPath`` contains the public directory or one of its
parents. Use an absolute path for such a directory, see
:ref:`upgrade-7-1-delete-logs-parent-paths`.

The check compares path strings, as TYPO3 does. A symbolic link to a
directory inside an allowed path is followed, even if its target is outside
of the allowed paths.

..  _commands-delete-logs-age:

How the age of a file is determined
===================================

*   If the pattern starts with ``^[0-9]{4}-[0-9]{2}-[0-9]{2}`` right after the
    delimiter (any delimiter), the date at the beginning of the file name
    (``yyyy-mm-dd``) is used. The age is the number of days between this date
    and today; a file dated today or in the future has the age ``0``.
*   If the file name does not start with a valid date, or the pattern does not
    start as described, the modification time of the file is used. The age is
    the number of full 24-hour periods since the last modification.

For example, with the pattern
``/^[0-9]{4}-[0-9]{2}-[0-9]{2}_requests\.log$/`` the file
:file:`2020-01-01_requests.log` is deleted with an age of ``30`` even if it was
modified today. With the pattern ``/\.log$/`` the same file is deleted only if
it was not modified for more than 30 days.

..  _commands-delete-logs-exit-codes:

Exit codes
==========

..  list-table::
    :header-rows: 1
    :widths: 10 90

    *   - Code
        - Meaning

    *   - ``0``
        - Success. The number of deleted files is reported, e.g.
          ``2 file(s) successfully deleted`` (also ``0`` files).

    *   - ``1``
        - The directory is not allowed or does not exist
          (``Invalid log file path``), or at least one file could not be
          deleted (``Could not delete file``). In the latter case the other
          files are still processed.

    *   - ``2``
        - Invalid input: the pattern is missing
          (``Parameter "pattern" must not be omitted``), the pattern is not a
          valid regular expression, or the age is not a whole number of ``0``
          or more. Nothing is deleted.

Errors of the console itself also end with exit code ``1``, e.g. an unknown
option or too many arguments. A negative age like ``-1`` is read as an option
and fails this way.

..  _commands-delete-logs-examples:

Examples
========

Delete files ending in :file:`.log` in :file:`var/log` that were not modified
for more than 90 days:

..  code-block:: bash

    vendor/bin/typo3 t3extension-tools:delete-logs 90 var/log '/\.log$/'

Delete the TYPO3 deprecation log if it was not written to for more than 30
days:

..  code-block:: bash

    vendor/bin/typo3 t3extension-tools:delete-logs 30 var/log '/^typo3_deprecations_[0-9a-z]{10}\.log$/'

Delete files with a date prefix in the name that are older than one year,
based on the date in the name:

..  code-block:: bash

    vendor/bin/typo3 t3extension-tools:delete-logs 365 fileadmin/logs '/^[0-9]{4}-[0-9]{2}-[0-9]{2}_requests\.log$/'

Delete files in a subdirectory of :file:`var/log`:

..  code-block:: bash

    vendor/bin/typo3 t3extension-tools:delete-logs 14 var/log/archive '/\.log$/'

Use an absolute path for a directory outside of the public directory and the
``var`` path, e.g. a directory listed in ``lockRootPath``:

..  code-block:: bash

    vendor/bin/typo3 t3extension-tools:delete-logs 14 /srv/shared/logs '/\.log$/'

Put the pattern in single quotes so that the shell does not interpret
characters like ``$`` or ``\``.

..  _commands-delete-logs-scheduler:

Scheduler
=========

The command is registered with ``schedulable: true``. With the system
extension ``scheduler`` installed it can be run regularly. The steps differ
between the TYPO3 versions.

TYPO3 13.4:

#.  Create a new task in the :guilabel:`Scheduler` module and choose the task
    type :guilabel:`Execute console commands`.
#.  Select ``t3extension-tools:delete-logs`` as command, set the frequency,
    e.g. once a day, and save the task.
#.  Open the task again. The fields for ``age``, ``directory`` and ``pattern``
    are shown only now. Fill them in and save.

TYPO3 14.3:

#.  Create a new task in the :guilabel:`Scheduler` module and choose the task
    type ``t3extension-tools:delete-logs`` in the group ``t3extension-tools``.
    Each schedulable command is a task type of its own.
#.  Fill in the fields for ``age``, ``directory`` and ``pattern``.
#.  Set the frequency on the :guilabel:`Timing` tab, e.g. once a day, and save.

In both versions the fields are filled with the defaults. The pattern must not
be empty; enter it without quotes, e.g. ``/\.log$/``. With an empty pattern
the task fails on every run.

The scheduler needs a cron job that runs ``vendor/bin/typo3 scheduler:run``.
Alternatively, call the command itself from a cron job, as in the
:ref:`examples <commands-delete-logs-examples>`.
