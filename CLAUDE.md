# RIMS (Raperind Motor)

A Yii 1.1 (PHP) web app for managing a vehicle workshop/dealer business:
branches, employees, inventory, service/transactions, accounting, and
reporting. No package manager — dependencies are vendored directly under
`protected/vendors/` and `protected/extensions/`.

## Running it

The Yii 1.1 **framework itself is not in this repo**. `index.php` expects it
as a sibling directory: `../yii/framework/yii.php` relative to the project
root. Clone/copy Yii 1.1 framework files into a `yii/` folder next to this
project before serving it.

Serve over Apache (or any PHP web server) with the project root as docroot;
`.htaccess` handles URL rewriting to `index.php`. There's no CLI dev server
workflow — this is a classic mod_rewrite + PHP-FPM/mod_php deployment.

Database: MySQL, configured in `protected/config/database.php`
(`tablePrefix` is `rims_`). Point it at a local MySQL instance with the
`raperind_db` schema before running anything that touches the DB.

A `yiic` console app config exists at `protected/config/console.php`; the
one custom command is `protected/commands/AbsentCommand.php`.

## Testing

`protected/tests/` contains Selenium-driven functional tests
(`protected/tests/functional/SiteTest.php`) run via an old Yii `yiit`
test harness + PHPUnit (`protected/tests/phpunit.xml`), not a modern
PHPUnit setup. `bootstrap.php` points at `../../../rims/framework/yiit.php`,
which doesn't match this checkout's layout — expect to fix that path (and
have a Selenium server running) before tests will execute. There is no
other automated test suite and no CI config in this repo.

## Code organization

- `index.php` — front controller; loads `protected/config/main.php`.
- `protected/config/` — `main.php` (app config, modules, imports),
  `database.php` (DB connection), `console.php`/`test.php`.
- `protected/controllers/`, `protected/models/`, `protected/views/` — core
  app MVC (site, login, user, stock opname, etc.).
- `protected/modules/` — feature modules, each with its own
  `controllers/views/models` (some share the app-level models instead):
  - `master` — master data (branches, employees, products, vehicles, pricelists, etc.) — the largest module.
  - `transaction`, `frontDesk`, `accounting`, `report` — business transactions, front-desk ops, accounting, reporting.
  - `user`, `rights`, `srbac` — authentication and role-based access control (RBAC). `rights`/`srbac` are vendored Yii extensions wired in as modules.
  - `vinfast` — Vinfast-brand-specific functionality.
- `protected/extensions/`, `protected/vendors/` — third-party Yii
  extensions and libraries (PHPExcel, mpdf/html2pdf, fullcalendar, image
  processing, combobox, etc.) checked into the repo.
- `css/`, `js/`, `images/`, `uploads/` — static assets and user uploads.

## Conventions

- Controllers extend `Controller` (`protected/components/Controller.php`),
  use `public $layout` for the module's layout, and implement
  `filters()` returning `array('access')` plus a `filterAccess($filterChain)`
  method that checks `Yii::app()->user->checkAccess('<permission>')` per
  action — permission names follow `<module><Entity><Action>`, e.g.
  `masterBranchCreate`, `masterBranchEdit`, `masterBranchApproval`.
  Failed checks redirect to `/site/login`.
- Models are generated Yii `CActiveRecord` classes (`@property` doc blocks
  listing columns) mapped to tables via `{{tableName}}` with the
  `rims_` prefix applied by `tablePrefix`.
- Soft-delete/audit columns are standard on most tables:
  `is_deleted`, `user_id_created/updated/deleted/approved/rejected`,
  `created_datetime`/`updated_datetime`/etc., plus an `is_approved`
  approval workflow on many entities — follow this pattern for new tables.
- Module/view folder names are camelCase matching the controller's base
  name (e.g. `views/branch/`, `views/employeeAttendance/`).

## Security note

`protected/config/database.php` is committed to the repo with real-looking
DB credentials. Treat it as sensitive; don't echo its contents into logs,
commits, or chat, and consider rotating those credentials and removing the
file from git tracking going forward.
