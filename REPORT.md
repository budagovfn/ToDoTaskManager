# Task Manager: technical report

Author: Farhad Nizami Budagov
Public URL: https://budagovfn.alwaysdata.net/taskmanager/

**Technical choices.** The application is written in plain PHP 8 with MySQL, without any framework. MySQLi is used for database access, Chart.js for the charts, and HTML5 with CSS Grid and Flexbox for a responsive layout. JavaScript only adds comfort (automatic status saving, delete confirmation, charts).

**Architecture.** Each page (`index.php`, `tasks.php`, `taskForm.php`, `statistics.php`) reads its data through the functions of `includes/queries.php`, which return objects of the classes `Task`, `Priority`, `Status`, `Type`, `Category` and `Tag`. Every change goes through `taskAction.php`, which validates the data, runs the query and redirects, so refreshing a page never sends a form twice.

**Database.** The table `task` is linked to `priority`, `status`, `type` and `category` by foreign keys. A task can have several tags and a tag can belong to several tasks, so this many-to-many relationship is stored in the junction table `task_tag`. Filters, sorting, counts and monthly statistics are calculated by SQL (`JOIN`, `COUNT`, `GROUP BY`).

**Security measures.** All values are sent through prepared statements, and sort columns come from a fixed list, which prevents SQL injection. All text is escaped with `htmlspecialchars` against XSS. Every form is validated on the server. The browser receives random codes kept in the PHP session instead of task ids. Database errors are logged and never shown to visitors, and `config.php` with the password is excluded from Git.

**Good development practices.** Shared parts of the pages are separate include files, a task and its tags are saved in one transaction, and the SQL scripts recreate the whole database. The pages use semantic HTML, labels for all fields and tables that become cards on phones.

**Original features.** Eisenhower-style priorities (urgency and importance), free-text tags created when a task is saved, overdue and upcoming tasks on the dashboard, an archive, completion dates set automatically, CSV export of the filtered list and a print layout.
