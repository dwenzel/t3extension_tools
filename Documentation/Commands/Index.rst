..  _commands:

========
Commands
========

The extension registers these console commands:

..  list-table::
    :header-rows: 1

    *   - Command
        - Description
        - Scheduler

    *   - ``t3extension-tools:example``
        - Example command showing usage patterns: executes the example SQL
          file. Deprecated since 7.1, will be removed in 8.0, see
          :ref:`upgrade-7-1-example-command`.
        - No

    *   - ``t3extension-tools:delete-logs``
        - Schedulable log cleanup command
        - Yes

Run them with the TYPO3 command line, e.g.:

..  code-block:: bash

    vendor/bin/typo3 t3extension-tools:delete-logs --help

The changes of ``t3extension-tools:delete-logs`` in 7.0 are described in
:ref:`Upgrade from 6.x to 7.x <upgrade-7-delete-logs>`. How to write your own
commands with the argument and option classes is described in
:ref:`Interfaces and traits <developer-command-system>`.

Site administrators find the arguments, scheduler setup and examples of
``t3extension-tools:delete-logs`` in :ref:`commands-delete-logs`.

..  toctree::
    :titlesonly:

    DeleteLogs
