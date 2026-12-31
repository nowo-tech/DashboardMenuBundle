# Upgrading

## Table of contents

- [Unreleased](#unreleased)
- [To 2.32.1](#to-2321)
- [To 2.32.0](#to-2320)
  - [Runtime settings (REQ-RUNTIME-004, 2.32.0)](#runtime-settings-req-runtime-004-2320)
- [To 2.31.2](#to-2312)
- [To 2.31.1](#to-2311)
- [To 2.31.0](#to-2310)
- [To 2.30.0](#to-2300)
- [To 2.29.2](#to-2292)
- [To 2.29.1](#to-2291)
- [To 2.29.0](#to-2290)
- [To 2.28.1](#to-2281)
- [To 2.28.0](#to-2280)
- [To 2.27.0](#to-2270)
- [To 2.26.0](#to-2260)
- [To 2.25.0](#to-2250)
- [To 2.24.1](#to-2241)
- [To 2.24.0](#to-2240)
- [To 2.23.0](#to-2230)
- [To 2.22.2](#to-2222)
- [To 2.22.1](#to-2221)
- [To 2.22.0](#to-2220)
- [To 2.21.1](#to-2211)
- [To 2.21.0](#to-2210)
- [To 2.20.0](#to-2200)
- [To 2.19.0](#to-2190)
- [To 2.19.0](#to-2190-1)
- [To 2.18.0](#to-2180)
- [To 2.17.0](#to-2170)
- [To 2.17.0](#to-2170-1)
- [To 2.16.0](#to-2160)
- [To 2.15.0](#to-2150)
- [To 2.14.2](#to-2142)
- [To 2.14.1](#to-2141)
- [To 2.14.0](#to-2140)
- [To 2.13.1](#to-2131)
- [To 2.13.0](#to-2130)
  - [Dashboard requires form CSRF protection at compile time](#dashboard-requires-form-csrf-protection-at-compile-time)
- [To 2.12.0](#to-2120)
- [To 2.11.2](#to-2112)
- [To 2.11.1](#to-2111)
- [To 2.11.0](#to-2110)
- [To 2.10.0](#to-2100)
- [To 2.10.0](#to-2100-1)
- [To 2.9.3](#to-293)
- [To 2.9.2](#to-292)
- [To 2.9.1](#to-291)
- [To 2.9.0](#to-290)
  - [Item labels as locale tabs](#item-labels-as-locale-tabs)
- [To 2.8.1](#to-281)
- [To 2.8.0](#to-280)
- [To 2.7.0](#to-270)
  - [Template contract](#template-contract)
  - [Deprecated configuration](#deprecated-configuration)
- [To 2.6.0](#to-260)
- [To 2.5.1](#to-251)
- [To 2.5.0](#to-250)
- [To 2.4.1](#to-241)
- [To 2.4.0](#to-240)
- [To 2.3.2](#to-232)
- [To 2.3.1](#to-231)
- [To 2.3.0](#to-230)
- [To 2.2.4](#to-224)
- [To 2.2.3](#to-223)
- [To 2.2.2](#to-222)
- [To 2.2.1](#to-221)
- [To 2.2.0](#to-220)
- [To 2.1.14](#to-2114)
- [From 2.1.12 to 2.1.13](#from-2112-to-2113)
- [From 2.1.11 to 2.1.12](#from-2111-to-2112)
- [From 2.1.10 to 2.1.11](#from-2110-to-2111)
- [From 2.1.9 to 2.1.10](#from-219-to-2110)
- [From 2.1.8 to 2.1.9](#from-218-to-219)
- [From 2.1.7 to 2.1.8](#from-217-to-218)
- [From 2.1.6 to 2.1.7](#from-216-to-217)
- [From 2.1.5 to 2.1.6](#from-215-to-216)
- [From 2.1.4 to 2.1.5](#from-214-to-215)
- [From 2.1.3 to 2.1.4](#from-213-to-214)
- [From 2.1.1 to 2.1.2](#from-211-to-212)
- [From 2.1.0 to 2.1.1](#from-210-to-211)
  - [Request memo for `findOneByCodeAndContext` (FrankenPHP-safe)](#request-memo-for-findonebycodeandcontext-frankenphp-safe)
- [From 2.0.x to 2.1.0](#from-20x-to-210)
  - [Optional: custom “current” menu matchers](#optional-custom-current-menu-matchers)
- [From 2.0.0 to 2.0.1](#from-200-to-201)
  - [Twig Extra Bundle (REQ-TWIG-004)](#twig-extra-bundle-req-twig-004)
  - [Maintainers](#maintainers)
- [From 1.0.x to 2.0.0](#from-10x-to-200)
  - [Breaking / migration (FormKit + UiKit)](#breaking--migration-formkit--uikit)
  - [Maintainers / local demos](#maintainers--local-demos)
- [From 1.0.4 to 1.0.5](#from-104-to-105)
- [From 1.0.3 to 1.0.4](#from-103-to-104)
- [From 1.0.2 to 1.0.3](#from-102-to-103)
- [From 1.0.1 to 1.0.2](#from-101-to-102)
- [From 1.0.0 to 1.0.1](#from-100-to-101)
  - [Optional host integration (REQ-UI-001 / REQ-ASSETS-004)](#optional-host-integration-req-ui-001--req-assets-004)
- [From 0.3.x to 1.0.0](#from-03x-to-100)
- [From 0.3.49 to 0.3.50](#from-0349-to-0350)
- [From 0.3.48 to 0.3.49](#from-0348-to-0349)
- [From 0.3.47 to 0.3.48](#from-0347-to-0348)
  - [Security / dashboard access (REQ-UI-002)](#security--dashboard-access-req-ui-002)
  - [Tooling / CI (maintainers)](#tooling--ci-maintainers)
- [From 0.3.46 to 0.3.47](#from-0346-to-0347)
- [From 0.3.45 to 0.3.46](#from-0345-to-0346)
- [From 0.3.44 to 0.3.45](#from-0344-to-0345)
- [From 0.3.43 to 0.3.44](#from-0343-to-0344)
- [From 0.3.42 to 0.3.43](#from-0342-to-0343)
- [From 0.3.41 to 0.3.42](#from-0341-to-0342)
- [From 0.3.40 to 0.3.41](#from-0340-to-0341)
- [From 0.3.39 to 0.3.40](#from-0339-to-0340)
- [From 0.3.38 to 0.3.39](#from-0338-to-0339)
- [From 0.3.37 to 0.3.38](#from-0337-to-0338)
- [From 0.3.36 to 0.3.37](#from-0336-to-0337)
- [From 0.3.35 to 0.3.36](#from-0335-to-0336)
- [From 0.3.34 to 0.3.35](#from-0334-to-0335)
- [From 0.3.33 to 0.3.34](#from-0333-to-0334)
- [From 0.3.32 to 0.3.33](#from-0332-to-0333)
- [From 0.3.31 to 0.3.32](#from-0331-to-0332)
- [From 0.3.30 to 0.3.31](#from-0330-to-0331)
- [From 0.3.29 to 0.3.30](#from-0329-to-0330)
- [From 0.3.28 to 0.3.29](#from-0328-to-0329)
- [From 0.3.27 to 0.3.28](#from-0327-to-0328)
- [From 0.3.26 to 0.3.27](#from-0326-to-0327)
- [From 0.3.25 to 0.3.26](#from-0325-to-0326)
- [From 0.3.24 to 0.3.25](#from-0324-to-0325)
- [From 0.3.22 to 0.3.23](#from-0322-to-0323)
- [From 0.3.23 to 0.3.24](#from-0323-to-0324)
- [From 0.3.21 to 0.3.22](#from-0321-to-0322)
- [From 0.3.20 to 0.3.21](#from-0320-to-0321)
- [From 0.3.18 to 0.3.19](#from-0318-to-0319)
- [From 0.3.19 to 0.3.20](#from-0319-to-0320)
- [From 0.3.17 to 0.3.18](#from-0317-to-0318)
- [From 0.3.16 to 0.3.17](#from-0316-to-0317)
- [From 0.3.15 to 0.3.16](#from-0315-to-0316)
- [From 0.3.14 to 0.3.15](#from-0314-to-0315)
- [From 0.3.13 to 0.3.14](#from-0313-to-0314)
- [From 0.3.12 to 0.3.13](#from-0312-to-0313)
- [From 0.3.11 to 0.3.12](#from-0311-to-0312)
- [From 0.3.10 to 0.3.11](#from-0310-to-0311)
- [From 0.3.9 to 0.3.10](#from-039-to-0310)
- [From 0.3.8 to 0.3.9](#from-038-to-039)
- [From 0.3.7 to 0.3.8](#from-037-to-038)
- [From 0.3.6 to 0.3.7](#from-036-to-037)
- [From 0.3.5 to 0.3.6](#from-035-to-036)
- [From 0.3.4 to 0.3.5](#from-034-to-035)
- [From 0.3.3 to 0.3.4](#from-033-to-034)
- [From 0.3.2 to 0.3.3](#from-032-to-033)
- [From 0.3.1 to 0.3.2](#from-031-to-032)
- [From 0.3.0 to 0.3.1](#from-030-to-031)
- [From 0.2.x to 0.3.0](#from-02x-to-030)
- [From 0.1.x to 0.3.0](#from-01x-to-030)
- [From 0.0.1 to 0.1.0](#from-001-to-010)
- [0.0.1 (first release)](#001-first-release)

## Unreleased

## To 2.32.1

From **2.32.0**:

```bash
composer update nowo-tech/dashboard-menu-bundle
```

From **2.32.0**. No database schema change. Nothing to do when the options below are unset, literals or a `%parameter%` that
holds a literal.

**`security.allow_unauthenticated` as an environment variable** (`%env(bool:NAME)%`), directly or through a parameter: the
build now stops with `"nowo_dashboard_menu.security.allow_unauthenticated" must be a literal true or false`. The option counted as
`true` whatever the variable said: the dashboard did not ask your roles or your `security.access_checker`.
Remove the option, or write the value in the environment that needs it:

```yaml
when@dev:
    nowo_dashboard_menu:
        security:
            allow_unauthenticated: true # local demos only
```

**`web_ui.enabled` (and its alias `dashboard.enabled`) as an environment variable** now stops the build too, with
`"nowo_dashboard_menu.web_ui.enabled" must be a literal true or false`. Until now it counted as `true`: the dashboard
pages stayed on also with the variable at `0`. If you meant to turn them off, write `false`; per environment, use
`when@<env>`. With NowoUiKitBundle registered, a variable or a `%parameter%` in `dashboard.enabled` already stopped the
build, with another message.

**Users without the right role get 403 from the dashboard from now on. Check the menus for changes you do not know.** Clear and warm up the cache of each environment before you deploy.

**`strict_permission_checker` as an environment variable** now follows the variable at run time. Until now it counted as `true`,
or the build stopped with `Environment variables "bool:NAME" are never used`. The variable must exist in every environment;
empty text, or text that is not a boolean, counts as `false`: a menu whose checker cannot
be resolved then hides its items with permission keys and logs an error, instead of an exception.

## To 2.32.0

From **2.31.2**:

```bash
composer update nowo-tech/dashboard-menu-bundle
```

### Runtime settings (REQ-RUNTIME-004, 2.32.0)

Nothing is required: without any change `dashboard.pagination.per_page` comes from the configuration as in 2.31.

To serve it from the database, install `nowo-tech/instance-settings-bundle` `^1.25` and set:

```yaml
nowo_dashboard_menu:
    runtime_settings:
        source: instance_settings
```

The `dashboard_menu` section then holds the `per_page` field; a field left empty keeps the configured value. To use your own store, alias `Nowo\DashboardMenuBundle\Settings\DashboardMenuConfigProviderInterface` to your service. See [CONFIGURATION](CONFIGURATION.md#runtime-settings-req-runtime-004).

## To 2.31.2

From **2.31.1**:

```bash
composer update nowo-tech/dashboard-menu-bundle
```

## To 2.31.1

From **2.31.0**:

```bash
composer update nowo-tech/dashboard-menu-bundle
```

## To 2.31.0

From **2.30.0**:

```bash
composer update nowo-tech/dashboard-menu-bundle
```

## To 2.30.0

From **2.29.2**:

```bash
composer update nowo-tech/dashboard-menu-bundle
```

```bash
composer update nowo-tech/dashboard-menu-bundle nowo-tech/ui-kit-bundle
```

- **Lazy dialogs: one confirm dialog per table.** `nowo-tech/ui-kit-bundle` must be `^2.68`. The menu detail items table
  prints ONE shared confirm dialog (`nowo-dashboard-menu-item-confirm`) and the menus list one more
  (`nowo-ui-table-confirm`) instead of one `<dialog>` per row. Check host tests and overrides that rely on the per-row
  markup:
  - a row Delete toggle's `data-nowo-confirm-target` is the shared id, not `confirmId()`; the row's POST form (target +
    CSRF) sits hidden next to its toggle (`data-nowo-confirm-form` names it) instead of inside a per-row dialog;
  - an override of `show.html.twig` (`web_ui.templates.show`) that re-renders the items table should pass
    `confirm_shared: {id: …, row: loop.index}` to `row_actions` and include `nowo_ui_partial('confirm_shared')` once;
  - a host override of the UiKit `action`, `row_actions` or `menu` partials must handle and forward `confirm_shared`
    (UiKit 2.68), or the toggles open nothing;
  - the bundle now prepends `nowo_ui_kit.theme.bundles.NowoDashboardMenuBundle.partials.table:
    '@NowoDashboardMenuBundle/ui/_table.html.twig'` (it extends your global `table` partial). To keep the per-row
    dialogs on the menus list, set that key to your own partial or to `'@NowoUiKitBundle/partials/_table.html.twig'`.
- **Dialog fragments: `X-Nowo-Dialog: 1` replaces `?_modal=1`.** `dashboard.js` sends the UiKit remote dialog header
  (and no longer appends `?_modal=1`); the controller still answers `?_modal=1` with the fragment but triggers a
  deprecation (removed in 3.0). A host script that loads a dashboard form fragment itself should send
  `X-Nowo-Dialog: 1`. Responses carry `Vary: X-Nowo-Dialog`.

## To 2.29.2

From **2.29.1**:

```bash
composer update nowo-tech/dashboard-menu-bundle
```

## To 2.29.1

From **2.29.0**:

```bash
composer update nowo-tech/dashboard-menu-bundle
```

- **Form actions order.** With UiKit **2.66.1** the full-page forms put the primary first again, then Cancel (UiKit's
  default `theme.form_actions_order: primary_first`). Hosts that want Cancel first in the page forms set
  `nowo_ui_kit.theme.form_actions_order: cancel_first`. The dialog forms keep Cancel first either way.

## To 2.29.0

From **2.28.1**:

```bash
composer update nowo-tech/dashboard-menu-bundle
```

## To 2.28.1

From **2.28.0**:

```bash
composer update nowo-tech/dashboard-menu-bundle
```

## To 2.28.0

From **2.27.0**:

```bash
composer update nowo-tech/dashboard-menu-bundle
```

## To 2.27.0

From **2.26.0**:

```bash
composer update nowo-tech/dashboard-menu-bundle
```

## To 2.26.0

From **2.25.0**:

```bash
composer update nowo-tech/dashboard-menu-bundle
```

Next minor (**2.26.0**), from **2.25.0**: nothing is required. `menu_layout` (footer slot and collapsible sections) is
opt-in and empty by default, so the markup of existing menus is unchanged. To use it, see
[USAGE.md — Footer slot and collapsible sections](USAGE.md#footer-slot-and-collapsible-sections); hosts that already
include `_menu_collapse_script.html.twig` get the section script with no further step (it is part of
`menu-collapse.js`; run `assets:install` after updating).

## To 2.25.0

From **2.24.1**:

```bash
composer update nowo-tech/dashboard-menu-bundle
```

- New built asset `js/autocomplete.js` and rebuilt `dashboard.js` / `stimulus-live.js`: re-run `assets:install`.
- No configuration change: `autocomplete_bootstrap` keeps its default and meaning, but nothing is loaded from esm.sh or
  jsDelivr any more, so the CSP no longer needs those origins for the dashboard. The Tom Select stylesheets come from
  UiKit 2.60 (`bundles/nowouikit/css/vendor/tom-select.default.min.css`).

## To 2.24.1

From **2.24.0**:

```bash
composer update nowo-tech/dashboard-menu-bundle
```

## To 2.24.0

From **2.23.0**:

```bash
composer update nowo-tech/dashboard-menu-bundle
```

Schema change (REQ-RUNTIME-003 rule 4). **Deploy order: run the migration first, then deploy the code.** The migration is
backward compatible (new columns with a default, a nullable column, a unique index that allows NULLs), so the old code
keeps working on the migrated schema; the new code selects the new columns, so on an unmigrated database every menu
render and dashboard page fails. Generate the migration with
`bin/console nowo_dashboard_menu:generate-migration --update` (it only adds what is missing), review it and run it, or
apply the SQL yourself (MySQL / MariaDB; with a table prefix, use your table names):

```sql
ALTER TABLE dashboard_menu ADD edit_version INT DEFAULT 1 NOT NULL;
ALTER TABLE dashboard_menu_item ADD edit_version INT DEFAULT 1 NOT NULL, ADD submit_token VARCHAR(64) DEFAULT NULL;
CREATE UNIQUE INDEX uniq_menu_item_submit_token ON dashboard_menu_item (submit_token);
```

PostgreSQL: `ALTER TABLE dashboard_menu_item ADD edit_version INT DEFAULT 1 NOT NULL, ADD submit_token VARCHAR(64) DEFAULT NULL;`
works as is. Existing rows start at version 1 and `submit_token` NULL (the unique index allows many NULLs). There is no
data to repair and no configuration change.

- **Edit forms refuse a stale save.** The menu and item edit forms carry a hidden `_base_version`; a save from a form
  older than the stored row shows "changed by someone else" and stores nothing. A form that was open during the deploy
  has no version, so its first save is refused the same way (reload the page). If you override the dashboard form
  templates and render the fields one by one, render the whole form (or `_base_version` and `_submit_token`), otherwise
  every edit of that page is refused and a double submit is not detected.
- **Moving or re-indexing items also makes an open edit form stale.** Every change of an item's parent or position
  (drag and drop, move up / down, re-index, an edit that moves it) bumps its `edit_version`, because the config form
  posts the parent and the icon form the position and a stale one would write the old value back.
- **New items get a one-time token.** A form posted twice creates one item. Items created by the import, the copy and
  host code have no token.
- If you saved `Menu` / `MenuItem` rows with your own SQL, set `edit_version` to a value that is not lower than the one
  stored (or leave it): only the dashboard forms read it.

## To 2.23.0

From **2.22.2**:

```bash
composer update nowo-tech/dashboard-menu-bundle
```

Concurrency (REQ-RUNTIME-003), a minor release; see [CONCURRENCY.md](CONCURRENCY.md).

- **New dependency:** `nowo-tech/transaction-doctrine` ^1.6 (and `nowo-tech/transaction-contract`). Registering its
  Symfony bundle (`Nowo\TransactionDoctrine\Symfony\NowoTransactionDoctrineBundle`) is optional; it adds the request
  commit watermark (`CONFLICT_002` when the host committed earlier in the request) and one shared `conflict_response`.
- **409 instead of 500 on lock conflicts.** A deadlock, lock wait timeout or serialization failure on a dashboard route
  or the Live item form now answers 409 with `X-Conflict-Code` (`CONFLICT_001` + `Retry-After`, or `CONFLICT_002`).
  To answer 503 instead, set `nowo_dashboard_menu.conflict_response.status: 503` (or transaction-doctrine's
  `conflict_response.status`). Branded error pages: the status comes through the host's error page as an
  `HttpException`.
- **LogicException on unflushed host edits.** With the menu entities on the host's entity manager, a dashboard write,
  a Live save and `MenuImporter::import()` throw `LogicException` (`DashboardMenuTransaction::HOST_PENDING_MESSAGE`)
  when that manager has pending changes on other entities. Flush or clear your own changes before calling
  `MenuImporter::import()` (pending changes on `Menu` / `MenuItem` are fine: they are flushed by the unit).
- **`MenuImporter::import()`** is one transaction for the whole payload. A concurrent create of the same code and
  context rolls the whole import back and returns `MenuImporter::CONCURRENT_CREATE_ERROR`; a lock conflict throws
  `Nowo\TransactionContract\TransientStorageFailure` (nothing imported).
- **Lock waits.** Item-tree writes lock the menu row. Set a lock wait for the web role so a held lock fails fast
  (`innodb_lock_wait_timeout`, PostgreSQL `lock_timeout`).
- Constructors: `MenuDashboardController`, `ItemFormLiveComponent` and `MenuImporter` take optional `$transaction`
  (and `$conflictAnswer`) arguments at the end; DI wires them. Direct construction without them still works (a unit on
  the given entity manager, 409 with Retry-After 1).

## To 2.22.2

From **2.22.1**:

```bash
composer update nowo-tech/dashboard-menu-bundle
```

## To 2.22.1

From **2.22.0**:

```bash
composer update nowo-tech/dashboard-menu-bundle
```

Targets **2.22.1** (patch). From **2.22.0**:

```bash
composer update nowo-tech/dashboard-menu-bundle
```

- **`exclude_route_prefixes` vetoes the area by path too.** If a kit is mounted under another area's path (for
  example `/organizations/{uuid}/api-studio/…` under `preferences.path_prefixes: [/organizations]`), list its route
  prefixes in that area's `exclude_route_prefixes` and the page falls through to the next rule (other areas' paths,
  then `route_prefixes`, then `area_default`):

  ```yaml
  nowo_dashboard_menu:
      areas:
          preferences:
              path_prefixes: [/account, /organizations]
              exclude_route_prefixes: [nowo_api_studio_, api_studio_]
  ```

  Check your existing exclude lists: a route they name no longer gets that area even when its path is under the area
  `path_prefixes` (that was the 2.22.0 behaviour). Areas are navigation only; this never changes who may open a page,
  so keep protecting the routes with `access_control` or voters.
- **`//` paths.** A path whose first segment is empty (`//developer/x`, `/es//developer/x`) no longer matches
  `path_prefixes`; it resolves by route name, then `area_default`.
- **`area_locale_pattern` must be anchored at both ends** (`^…$` or `\A…\z`, no top-level `|`, `D` modifier). Wrap
  alternatives in a group: `/^(?:es|fr)$/D`, not `/^es|fr$/D`. An unanchored pattern now fails the container build.

## To 2.22.0

From **2.21.1**:

```bash
composer update nowo-tech/dashboard-menu-bundle
```

Target **2.22.0**, from **2.21.1**: no breaking change, no configuration change required. Areas, the hub and the
configured current-item rules are opt-in; without `areas`, `current_routes` and `hub` the rendered output is unchanged.

Moving a host's own area code to the bundle (e.g. a `…SectionResolver` + `…Hub` + one route-prefix matcher per menu):

1. Declare the areas under `nowo_dashboard_menu.areas` (menu, label, icon, home_route, roles, path_prefixes,
   route_prefixes, exclude_route_prefixes) and `area_default` (it must name a declared area; names are normalised,
   `my-area` is `my_area`). Check `area_locale_pattern` against your locale segment (valid regex with the `D` modifier).
   **Areas are navigation, not authorization:** `roles` only decide which areas are listed. They never protect a
   route and do not filter the area menu or hub cards, so keep (or add) `access_control` rules or voters on the
   routes of every role-gated area.
2. Replace the host resolver in Twig with `dashboard_menu_area()` (`.menu`, `.label`, `.homeRoute`, `.name`) and the
   role checks of the area switcher with `dashboard_menu_areas()` / `dashboard_menu_area_granted()`.
   `dashboard_menu_area()` resolves by path / route and ignores grants: render the sidebar with
   `{% if area and dashboard_menu_area_granted(area) %}`, or set `area_fallback_when_denied: true` to get the default
   (or first granted) area instead of a denied one. The default `false` keeps the previous behaviour.
3. Move each `AbstractRoutePrefixMenuCurrentMatcher` subclass map to `areas.<name>.current_routes` (or `current_routes`
   for every menu) and delete the subclass. Rules with a trailing `_` keep their meaning (plain prefix match).
4. Replace the hub walker with `{% include '@NowoDashboardMenuBundle/hub.html.twig' with {menu_code: '…'} %}` or a
   loop over `dashboard_menu_hub('…')`; move per-card extras to `hub.cards` and badge counts to a
   `MenuHubBadgeProviderInterface` service. Differences from a typical host walker: links without a route (external
   URLs) also become cards, and top-level links outside sections are gathered under an unlabelled heading. The hub
   respects the menu `depth_limit` like the sidebar. Badge counts must be scoped to the current user (the provider runs
   for every viewer who can see the card).

## To 2.21.1

From **2.21.0**:

```bash
composer update nowo-tech/dashboard-menu-bundle
```

No configuration change. Worker mode (audits NX CR1–CR3 and OB): a second MAIN request handled in-process inside
another main request (`HttpKernel::handle()` with `MAIN_REQUEST` from a controller) no longer clears the own manager,
neither at its start nor at its in-process `kernel.terminate`; the outer request keeps its entities and clears at its
own end. This supersedes the "To 2.21.0" note below. A Messenger worker run in-process inside a message handler no longer
clears the outer message's manager either; in hosts with Messenger, DoctrineBundle's own subscriber still clears every
manager after each message, so only the bundle's pending state is protected there, not the identity map.

Behaviour change for nested main requests: code that relied on such a nested request detaching the outer request's
entities (the old "judged outermost" behaviour) must now clear the bundle's manager itself; the clear at the outer
request's start and end is unchanged. Audit OB2-L1: when host code leaves the `RequestStack` unbalanced (a push
without a pop) and a later request throws out of `HttpKernel::handle()`, the next requests still clear the own
manager at their start and end (before, they could stop clearing for the rest of the worker's life).

## To 2.21.0

Target **2.21.0**, from **2.20.0** (no configuration change):

```bash
composer update nowo-tech/dashboard-menu-bundle
```

- **Standard host (no `doctrine.entity_manager`)**: nothing changes. The host's manager is never cleared by the
  bundle; the menu memos are now also emptied at the Messenger message and outermost console command boundaries.
- **`doctrine.entity_manager` set to a dedicated manager** (not the host default): the bundle now clears that manager
  at the outermost request / message / command boundaries (REQ-RUNTIME-002 rule 4). Do not keep `Menu` / `MenuItem`
  entities of that manager across requests, messages or commands: re-read them (they are detached after the
  boundary). Unflushed changes made on that manager outside the bundle are discarded at the end of the outermost unit,
  so flush them inside the unit that made them. Nested commands, and requests / messages run from a command or a
  handler, keep the outer unit's entities. A second MAIN request handled in-process from a controller (`HttpKernel::handle()` with `MAIN_REQUEST`, outside any command or message) is judged outermost and clears the manager at its start and end, detaching the outer request's entities; use a sub-request there (`SUB_REQUEST`, `render(controller(...))`), which shares the main request's unit.
  The option must name a manager dedicated to the bundle (mapping only the menu entities): a manager that also maps
  host entities would have them detached at every boundary.
- **`doctrine.entity_manager` naming the host default**: nothing changes (the bundle never clears it).
- `DashboardMenuWorkerStateSubscriber` gained an optional last constructor argument (`UnitOfWorkBoundaries`); a host
  that builds it by hand keeps working (without the tracker every console boundary empties the memos).

## To 2.20.0

From **2.19.0**:

```bash
composer update nowo-tech/dashboard-menu-bundle
```

Target **2.20.0**, from **2.19.0**:

```bash
composer update nowo-tech/dashboard-menu-bundle
```

Nothing to change. `MenuRequestContextFactory::fromRequest(Request)` is now a supported public API (it was
`@internal`). If your tests or edge code build a `MenuRequestContext` by hand from a request, you can replace that with:

```php
use Nowo\DashboardMenuBundle\Service\MenuRequestContextFactory;

$context = MenuRequestContextFactory::fromRequest($request); // same route, scalar route params, path, locale, query, host
```

`MenuRequestContextFactory::droppedValues()` and `permissionContext()` remain internal.

## To 2.19.0

From **2.18.0**:

```bash
composer update nowo-tech/dashboard-menu-bundle
```

## To 2.19.0

**Behaviour change (security hardening, audit MN-D-M1):** a menu whose configured permission checker cannot be
resolved (typo, removed service, a service implementing no checker port, an unknown id from an imported file) no longer
falls back to allow-all: items with permission keys are hidden, keyless items stay visible, an error is logged and the
profiler shows the fallback; with the new option `strict_permission_checker: true` (default false) a `LogicException`
is thrown instead. Menus with no checker still allow everything. Fix the menu's checker in the
dashboard (or its id in your import file) if items disappear after the upgrade. `MenuImporter` now refuses a menu that
names an unknown checker or an ambiguous label, and stores the service id of a checker named by its label. A host service implementing several variants of one port is reported in the container build
log (the oldest variant is the one called).

From **2.18.0**: no configuration or schema change; existing checkers, link resolvers, current matchers and menu code
resolvers keep working and receive the same values. Their interfaces are deprecated (Symfony's debug class loader
reports a class that implements one in `dev`) and removed in **3.0.0**.

| Deprecated (removed in 3.0.0) | Replacement |
|---|---|
| `MenuPermissionCheckerInterface::canView(MenuItem, mixed)` / `MenuItemViewPermissionCheckerInterface::canViewItem(MenuItemView, mixed)` | `MenuItemContextPermissionCheckerInterface::canViewItemFor(MenuItemView, MenuPermissionContext)` |
| `MenuLinkResolverInterface::resolveHref(MenuItem, ?Request, mixed)` / `MenuItemViewLinkResolverInterface::resolveItemHref(MenuItemView, ?Request, mixed)` | `MenuItemContextLinkResolverInterface::resolveItemHrefFor(MenuItemView, ?MenuRequestContext, MenuPermissionContext)` |
| `MenuCurrentMatcherInterface::isCurrent(MenuItem, Request, string)` / `MenuItemViewCurrentMatcherInterface::isCurrentItem(MenuItemView, Request, string)` | `MenuItemContextCurrentMatcherInterface::isCurrentItemFor(MenuItemView, MenuRequestContext, string)` |
| `MenuCodeResolverInterface::resolveMenuCode(Request, string)` (alias on `MenuCodeResolverInterface`) | `MenuCodeContextResolverInterface::resolveMenuCodeFor(MenuRequestContext, string)` (alias on `MenuCodeContextResolverInterface`) |

Migration, one service at a time:

1. Implement the new interface and move the logic: `$item->getPermissionKeys() ?? []` → `$item->permissionKeys`,
   `$item->isUnanimous()` → `$item->unanimous`, `$item->getRouteName()` → `$item->routeName`;
   `$request->attributes->get('_route')` → `$request->route`, `_route_params` → `$request->routeParams` /
   `routeParam()`, `$request->getPathInfo()` → `$request->path`, `$request->getLocale()` → `$request->locale`,
   `$request->query->all()` → `$request->query`.
2. A `mixed` permission context becomes `MenuPermissionContext`: the default (the current request) is
   `$context->request`; an array you passed to `dashboard_menu_tree(code, {...})` is `$context->attributes` (plain values
   only; pass ids, not objects); a scalar is `$context->attributes['value']`; any other object becomes an **empty**
   context (dropped values are logged as a warning in debug). Deny keyed items when an attribute your rule needs is
   missing (`! $context->hasAttribute('tenant')` → false).
3. Remove the old interface. While a class implements both, the bundle keeps calling the old method.
4. Menu code resolver: alias `Nowo\DashboardMenuBundle\Service\MenuCodeContextResolverInterface` to your service and
   drop the alias on `MenuCodeResolverInterface`.
5. Subclasses of `AbstractRoutePrefixMenuCurrentMatcher` need no change. Unknown permission keys stay the checker's
   decision: return false for them (the bundled `PermissionKeyAwareMenuPermissionChecker` hides every keyed item).

## To 2.18.0

From **2.17.0**: no configuration or schema change for standard hosts.

- **Optional `doctrine.entity_manager`**: maps the menu entities on that manager only (declare it under
  `doctrine.orm.entity_managers`) and makes the bundle use it everywhere. Move the two menu tables to its connection (or
  point it at the same database). The raw read path selects snake_case columns: keep the underscore naming strategy
  (the Flex default) on that manager.
- **New `MenuTreeBuiltEvent`** from `loadTreeView()`, and **`loadMenuView()`** / `MenuView`.
- Code that replaced the dashboard controller, the importer or the Live Component and relied on the default manager now
  receives `nowo_dashboard_menu.entity_manager` (the same object in a standard host).
- The versioned menu API path is a separate change (API versioning track).

## To 2.17.0

From **2.16.0**:

```bash
composer update nowo-tech/dashboard-menu-bundle
```

## To 2.17.0

From **2.16.0**:

```bash
composer update nowo-tech/dashboard-menu-bundle
```

No breaking change; nothing to do. The entity ports (`MenuPermissionCheckerInterface`, `MenuLinkResolverInterface`,
`MenuCurrentMatcherInterface`) and `loadTree()` are unchanged and not deprecated.

Optional: write new adapters against the view ports so they never import the `MenuItem` entity:

```php
use Nowo\DashboardMenuBundle\Model\MenuItemView;
use Nowo\DashboardMenuBundle\Service\MenuItemViewPermissionCheckerInterface;

final class DomainMenuPermissionChecker implements MenuItemViewPermissionCheckerInterface
{
    public function canViewItem(MenuItemView $item, mixed $context = null): bool
    {
        // $item->permissionKeys, $item->routeName, $item->menuCode … are plain values
    }
}
```

They are auto-tagged like the entity ports; a menu that already selects a checker by service id keeps working when you
switch the class. If one class implements both interfaces, the entity method is the one called. Outside Twig, use
`MenuTreeLoader::loadTreeView()` for a tree of `MenuNodeView` DTOs.

Adapters written against the view ports need `nowo-tech/dashboard-menu-bundle: ^2.17`: on 2.16 a checker that
implements only `MenuItemViewPermissionCheckerInterface` is not accepted and the menu falls back to allow-all.

Hardening: the `href` returned by a link resolver (string result) and the `href` of dynamic child rows now go through
the same scheme allowlist as external URLs (`http`, `https`, `mailto`, `tel`, relative). A `javascript:`, `data:` or
`vbscript:` value renders as `#`, as an external URL already did. `MenuItemView::$externalUrl` / `$runtimeHref` and
`MenuNodeView::$href` apply the same allowlist (null when refused).

## To 2.16.0

From **2.15.0**:

```bash
composer update nowo-tech/dashboard-menu-bundle
```

No breaking change. `menu_collapse.nested_default` defaults to `expanded` (2.15.0 markup). To start with the nested groups closed except the current branch, and without remembering the state:

```yaml
nowo_dashboard_menu:
    menu_collapse:
        nested_default: current   # expanded (default) | collapsed | current
        storage_key: ''           # or null: no localStorage persistence
```

Toggles of closed groups now carry Bootstrap's `collapsed` class; style chevrons with `.menu-nested-toggle.collapsed` / `[aria-expanded="false"]`.

## To 2.15.0

From **2.14.2**:

```bash
composer update nowo-tech/dashboard-menu-bundle
```

## To 2.14.2

From **2.14.1**:

```bash
composer update nowo-tech/dashboard-menu-bundle
```

## To 2.14.1

From **2.14.0**:

```bash
composer update nowo-tech/dashboard-menu-bundle
```

No action needed. `MenuType` and `MenuItemType` are now FormKit Types bound to the `dashboard_menu` profile
(REQ-TWIG-005 rule 11); their names, fields, CSRF settings and rendered markup are unchanged. `nowo-tech/form-kit-bundle`
was already a required dependency; override the dashboard form options through `nowo_form_kit.profiles.dashboard_menu`
(see [CONFIGURATION.md](CONFIGURATION.md#formkit-profile-dashboard_menu)).

## To 2.14.0

From **2.13.1**:

```bash
composer update nowo-tech/dashboard-menu-bundle
```

## To 2.13.1

From **2.13.0**:

```bash
composer update nowo-tech/dashboard-menu-bundle
```

## To 2.13.0

From **2.12.0**:

```bash
composer update nowo-tech/dashboard-menu-bundle
```

### Dashboard requires form CSRF protection at compile time

With `web_ui.enabled: true` the container no longer compiles without form CSRF protection (`LogicException`: "requires CSRF protection"). Standard Flex hosts (`symfony/security-csrf` installed, `framework.csrf_protection` enabled, `framework.form.csrf_protection` not disabled) need no change. Otherwise enable `framework.csrf_protection: true` — also in the `test` environment of functional suites that enable the dashboard — or keep `web_ui.enabled: false`.

## To 2.12.0

From **2.11.2**:

```bash
composer update nowo-tech/dashboard-menu-bundle
```

- **Overridden menu / item form templates:** if you override `dashboard/_menu_form_fields.html.twig`, `dashboard/_item_form_fields.html.twig` or `components/ItemFormLiveComponent.html.twig`, replace the raw `<input type="hidden" name="_section" value="{{ _section_focus }}">` with `{% if form._section is defined %}{{ form_widget(form._section) }}{% endif %}`. The old field keeps working (the controller still reads a top-level `_section`), but `form_end` now also renders the form's own `_section` child, so keep only one. No configuration change.

## To 2.11.2

From **2.11.1**:

```bash
composer update nowo-tech/dashboard-menu-bundle
```

- **Permission checkers registered by class name are now auto-tagged.** If your checker implements `MenuPermissionCheckerInterface` and is loaded through a resource (`App\:` in `services.yaml`), it now appears in the permission-checker choices and is actually used by the menus that select it. Before, it was silently replaced by `AllowAllMenuPermissionChecker`: review menus that use it, since items hidden by permission keys will now be hidden.
- The automatic label is the `DASHBOARD_LABEL` constant, the `#[PermissionCheckerLabel]` attribute or, failing both, the service id (the FQCN). Workarounds that tag the checker explicitly in `services.yaml` keep working and keep their label; you can remove them once you rely on the auto-tag.

## To 2.11.1

From **2.11.0**:

```bash
composer update nowo-tech/dashboard-menu-bundle
```

No configuration change. If your application worked around the leaked routes (for example a compiler pass filtering `routing.loader.attribute.services`, or route exclusions for `Nowo\DashboardMenuBundle\Controller\`), remove it: the bundle now keeps its controllers out of `routing.controllers`. Import `@NowoDashboardMenuBundle/Resources/config/routes_dashboard.yaml` (with your prefix) to mount the dashboard.

## To 2.11.0

From **2.10.0**:

```bash
composer update nowo-tech/dashboard-menu-bundle
```

## To 2.10.0

From **2.9.3**:

```bash
composer update nowo-tech/dashboard-menu-bundle
```

## To 2.10.0

From **2.9.x**:

```bash
composer update nowo-tech/dashboard-menu-bundle
```

No breaking change: without `web_ui.index.intro` the menus list renders as in 2.9 (title only).

**Retire an index override that only adds an intro.** If your app sets `web_ui.templates.index` to a template that
re-renders `nowo_ui_page_header` just to add an intro under the title (e.g. `templates/kit/dashboard_menu_index.html.twig`),
delete the template and its `web_ui.templates.index` line, then configure the intro:

```yaml
# config/packages/nowo_dashboard_menu.yaml
nowo_dashboard_menu:
    web_ui:
        index:
            intro: admin.hub.menus_hint   # your key (or text); the bundle ships dashboard.menus_intro
            intro_domain: messages        # default NowoDashboardMenuBundle
```

The intro is rendered by the UiKit page header partial (`page_intro` slot), with the header actions in the toolbar as
before.

## To 2.9.3

From **2.9.2**:

```bash
composer update nowo-tech/dashboard-menu-bundle
```

## To 2.9.2

From **2.9.1**:

```bash
composer update nowo-tech/dashboard-menu-bundle
```

## To 2.9.1

From **2.9.0**:

```bash
composer update nowo-tech/dashboard-menu-bundle
```

## To 2.9.0

From **2.8.1**:

```bash
composer update nowo-tech/dashboard-menu-bundle
```

### Item labels as locale tabs

- Composer: `nowo-tech/form-kit-bundle` **^2.13** and `nowo-tech/ui-kit-bundle` **^2.5.1**.
- **Templates**: `dashboard/_item_form_fields.html.twig` and `components/ItemFormLiveComponent.html.twig` no longer
  print the `div.nowo-dashboard-menu-locales` grid of `label_<locale>` rows; they include
  `@NowoFormKitBundle/form/_locale_tabs.html.twig` (see [TEMPLATES](TEMPLATES.md)). New DOM ids: tab
  `tab-nowo-dashboard-menu-item-labels-<locale>`, panel `tab-nowo-dashboard-menu-item-labels-<locale>-panel`. Input
  names and ids (`menu_item[basic][label_es]`, `menu_item_basic_label_es`) are unchanged; E2E tests that type into a
  locale other than the open one must click its tab first (`#tab-nowo-dashboard-menu-item-labels-es`). Template
  overrides keep working; copy the include to get the tabs.
- The `nowo-dashboard-menu-locales` CSS class is gone; the new layout class is `nowo-dashboard-menu-rows`. The item
  form container, sections and wrappers use `--nowo-ui-form-row-gap`; set that token (or `.nowo-dashboard-menu-rows`
  rules) to change the spacing.
- Live component: `MenuItemBasicType` adds `data-model` to the `label_<locale>` inputs when the new option
  `live_model` is true (the component sets it on `MenuItemType`). Host Live components that build `MenuItemType`
  themselves should pass `'live_model' => true`. `MenuItemBasicType` takes a second constructor argument
  `$defaultLocale` (service wiring updated).
- No data-model change: translations stay in `MenuItem::$translations`; values of locales that are not configured are
  kept.

## To 2.8.1

From **2.8.0**:

```bash
composer update nowo-tech/dashboard-menu-bundle
```

## To 2.8.0

From **2.7.0**:

```bash
composer update nowo-tech/dashboard-menu-bundle
```

Requires UiKit **^2.2** (`composer require nowo-tech/ui-kit-bundle:^2.2`). No configuration change. What hosts may
notice:

- **Full item page, configuration section** (Live component): the page has no scaffold `<form>` any more — the
  component renders its own form and saves through its Live `save` action (same as the dialog), then redirects to the
  menu. Overrides of `dashboard/item_form.html.twig` that relied on `form` (the shell `FormView`) in live mode get
  `form: null`; pass `cancelHref` instead of `embedded: true` to the component.
- UiKit 2.2 default theme: small uppercase table headers, striped rows, row actions on one line, subtle badges, muted
  help text (UiKit UPGRADING "Template contract (2.2)").

## To 2.7.0

From **2.6.0**:

```bash
composer update nowo-tech/dashboard-menu-bundle
```

From **2.6.0** — dashboard pages on the UiKit 2.1 page contract (REQ-UI-003). Minor release: the 1.x keys keep working (deprecated, bridged). The public menu rendering (`menu.html.twig`, `dashboard_menu_tree()`, `dashboard_menu_config()`) is unchanged.

### Template contract

What hosts may notice:

| 2.6 | 2.7 |
| --- | --- |
| `dashboard/layout.html.twig` (Bootstrap / Tailwind / Foundation from CDNs) and `dashboard/base.html.twig` | **removed**: pages render in `nowo_ui_kit.layouts.admin` (or `web_ui.layout_template`). Point it to a layout (or a one-file bridge) that renders the UiKit canonical blocks — see UiKit `PAGE_CONTRACT.md` "Example: host integration" and `demo/symfony8/templates/layouts/admin.html.twig` |
| Host layout set in `dashboard.layout_template` (or an override of `templates/bundles/NowoDashboardMenuBundle/dashboard/layout.html.twig`) that renders `nowo_dashboard_menu_content` | still works through `dashboard/_legacy_layout.html.twig` (deprecation at runtime); the bridge fills `nowo_dashboard_menu_content`, `stylesheets`, `javascripts` and `dashboard_title` |
| `index.html.twig` (list / table switch, own toolbar, `_pagination`) | extends `@NowoUiKit/page/list.html.twig`; fills `nowo_ui_list_row` |
| `show.html.twig` (own header, `_menu_properties`, items table) | extends `@NowoUiKit/page/show.html.twig`; properties / CSS classes are detail sections, the items table renders in `nowo_ui_show_after` (`nowo_dashboard_menu_items`, `nowo_dashboard_menu_item_cells`) |
| `menu_form.html.twig`, `item_form.html.twig`, `copy_menu.html.twig`, `import.html.twig` (rarely reached) | `page/form` pages, linked from every opener (no-JS fallback) |
| `_*_partial.html.twig` modal bodies fetched without query | dialog fragments, fetched with `?_modal=1` (without it the route renders the page) |
| Bootstrap modals (`modal fade`, `data-bs-toggle`), `_modal.html.twig`, `_menu_dashboard_modals.html.twig`, `#modal-*` ids | UiKit dialogs `nowo-dashboard-menu-dialog-{menu,copy,item,import}`; openers carry `data-nowo-dashboard-menu-dialog` |
| Delete modals with `#form-delete-confirm` and `data-token` buttons | UiKit confirm dialogs (one per row, CSRF `FormView`, same token ids `delete_menu_<id>`, `delete_item_<id>`) |
| Blocks `dashboard_page_header`, `dashboard_header_actions`, `dashboard_header_links`, `dashboard_header_title`, `dashboard_search`, `dashboard_toolbar`, `dashboard_menus*`, `dashboard_menu_row_actions`, `dashboard_empty_state`, `dashboard_pagination`, `dashboard_new_menu_modal`, `dashboard_menu_properties`, `dashboard_items_table`, `dashboard_item_row_actions`, `dashboard_item_cells`, `dashboard_sortable*`, `dashboard_modal_*`, `nowo_dashboard_menu_config_island` | removed — use the scaffold data blocks, `nowo_dashboard_menu_items` / `nowo_dashboard_menu_item_cells` (show), `nowo_dashboard_menu_sortable` / `_header` (reorder) or the theme |
| Twig context `menus`, `pagination` (array), `menu_delete_tokens`, `modal_classes`, `item_move_up_forms`… | `page` (`ListPage` / `ShowPage` / `FormPage`), `dialogs`; show: `item_rows`, `item_columns`; reorder: `header`, `items_tree`, `reorder_form` |
| `nowo_dashboard_menu_header_actions` (layout placement), `window.dashboardMenuI18n` inline script | header actions live in `nowo_ui_page_header`; translations in the JSON config island |
| Row actions: bundle SVG icons, actions column first on the items table | UiKit row actions (`nowo_ui_kit.row_actions_display`), actions column last |
| Form field classes from the form types (`mb-1`, `form-check`…) | from the FormKit `dashboard_menu` profile only |

### Deprecated configuration

| Key | Replacement | Behaviour until 3.0 |
| --- | --- | --- |
| `dashboard.enabled` | `web_ui.enabled` | mapped |
| `dashboard.path_prefix` | `web_ui.path_prefix` (+ your routing prefix) | mapped |
| `dashboard.layout_template` | `web_ui.layout_template` (null = UiKit layout) | mapped; the 1.x default `@NowoDashboardMenuBundle/dashboard/layout.html.twig` means null; a layout without `nowo_ui_content` is bridged |
| `dashboard.css_framework`, `dashboard.icon_set` | `nowo_ui_kit.css_framework`, `nowo_ui_kit.icon_set` | seeded into UiKit when set here and not in `nowo_ui_kit` |
| `dashboard.ui.classes.*` | `nowo_ui_kit.theme.bundles.NowoDashboardMenuBundle.classes.<slot>` | bridged with `framework_defaults: false` (mapping below) |
| `dashboard.ui.partials.pagination` | `nowo_ui_kit.theme.bundles.NowoDashboardMenuBundle.partials.pagination` | bridged (receives UiKit's pagination input) |
| `dashboard.ui.templates.<page>` | `web_ui.templates.<page>` | mapped (`index`, `show`, `show_items_reorder`, `*_partial`); 1.x blocks inside those overrides no longer exist |
| `dashboard.ui.row_action_display` | `nowo_ui_kit.row_actions_display` | applied to the dashboard row actions |
| `dashboard.ui.header_action_variants` | — | applied (`ghost` → neutral) |
| `dashboard.ui.form_themes` | FormKit `dashboard_menu` profile | applied as `FormPage::formThemes` |
| `dashboard.ui.include_ui_kit_css`, `header_actions_in_layout`, `index_view`, `actions_column`, `region_attribute`, `partials.modal`, `partials.row_action_inner`, `templates.modals` | — | no effect (pages carry `data-testid` / `data-nowo-ui-region`) |
| `DashboardUiConfig`, globals `nowo_dashboard_menu_ui`, `nowo_dashboard_layout_template`, `dashboard_menu_ui_class()` | the UiKit theme | kept, unused by the pages |

`dashboard.ui.classes` → slot: `button_primary` → `btn_primary`; `button_secondary` → `btn_secondary`; `button_danger` → `btn_danger`; `button_link` → `btn_link`; `page_header`, `toolbar`, `empty`, `muted`, `table_wrap`, `table`, `table_row`, `row_actions`, `row_action_disabled` → same name; `search_form` → `filters`; `search_input` → `input`; `info_panel` → `detail_list`; `badge` → `badge_neutral`; `table_header_row` → `table_head_row`; `row_action` → `action`; `row_action_danger` → `action_danger`; `sortable_panel` → `card`; `sortable_header` → `card_header`; `sortable_body` → `card_body`; `modal_form` → `form`; `modal_actions` → `form_actions`. No slot (dropped): `button_ghost`, `button_small`, `inline_form`, `empty_action`, `badge_base`, `badge_type`, `badge_unanimous`, `badge_non_unanimous`, `list`, `list_item`, `modal_loading`, `modal_content`, `modal_section`, `modal_message`.

## To 2.6.0

From **2.5.1** — nested menu collapse without Bootstrap JS (opt-in). No breaking changes; default markup is unchanged.

```bash
composer update nowo-tech/dashboard-menu-bundle
php bin/console assets:install   # publishes public/bundles/nowodashboardmenu/js/menu-collapse.js
```

Optional, for hosts that render collapsible menus without Bootstrap's JavaScript (or that polyfilled it themselves):

1. Enable the root attributes: `nowo_dashboard_menu.menu_collapse: { enabled: true, storage_key: <your key> }` (or per include `menuCollapse: true`, or put `data-dashboard-menu-collapse="<code>"` on your own wrapper).
2. Include the script once per page: `{{ include('@NowoDashboardMenuBundle/_menu_collapse_script.html.twig') }}` (or import `initMenuCollapse` from `src/Resources/assets/src/menu-collapse.ts` in your bundle).
3. Without Bootstrap CSS, hide closed panels: `.collapse:not(.show) { display: none; }`; gate transitions on `.is-nav-collapse-ready`.
4. Remove your own polyfill. A store written as `{ "<menu code>": { "<panel id>": bool } }` (e.g. the host application's `beacon.navCollapse`) is read as is when you reuse its key.

With Bootstrap JS loaded, keep `mode: auto` (Bootstrap toggles, the script only syncs ARIA / remembers state) or set `mode: always` to let the script own the toggles. See [USAGE.md — Nested collapse without Bootstrap JS](USAGE.md#nested-collapse-without-bootstrap-js).

## To 2.5.1

From **2.5.0** — container compiles in dev when the profiler is disabled

```bash
composer update nowo-tech/dashboard-menu-bundle
```

- No breaking changes. No application upgrade steps.

## To 2.5.0

From **2.4.1** — complete translations for 24 locales, api.enabled/path_prefix wired, configuration docs.

```bash
composer update nowo-tech/dashboard-menu-bundle
```

- `nowo_dashboard_menu.api` is now honoured: with `api.enabled: false` the `nowo_dashboard_menu_api` route is no longer registered (remove any `path('nowo_dashboard_menu_api')` calls or keep the API enabled), and a custom `api.path_prefix` now changes the URL. Hosts that import `@NowoDashboardMenuBundle/Resources/config/routes.yaml` need no change; hosts that declared the API route by hand can switch to that import.

## To 2.4.1

From **2.4.0** — no breaking changes; default markup is unchanged.

```bash
composer update nowo-tech/dashboard-menu-bundle
```

- Optional: hosts that string-replaced `nowo_dashboard_menu_header_actions` to repaint one header button (e.g. "Edit menu" from primary to ghost) can drop the `|replace` and configure it instead:

```yaml
nowo_dashboard_menu:
    dashboard:
        ui:
            header_action_variants:
                edit_menu: secondary   # or ghost (classes.button_ghost, else ui.btn('ghost'))
```

## To 2.4.0

From **2.3.2** — security: dashboard fails closed, safe external URL schemes.

```bash
composer update nowo-tech/dashboard-menu-bundle
```

- **Behaviour change:** `security.access_roles: []` without a custom `access_checker` now denies everyone; to rely on the firewall only use e.g. `[IS_AUTHENTICATED_FULLY]`.
- With `dashboard.enabled: false` the imported dashboard routes return 404.
- Menu `externalUrl` values with schemes other than http/https/mailto/tel render as `#`, are dropped on import, and the form only accepts http/https.

## To 2.3.2

From **2.3.1** — no breaking changes.

```bash
composer update nowo-tech/dashboard-menu-bundle
bin/console assets:install
```

- `dashboard.js` changed: re-run `assets:install`.
- If your app ships Symfony UX Autocomplete and its own Tom Select styles (or a strict CSP without jsDelivr / esm.sh), set `nowo_dashboard_menu.dashboard.autocomplete_bootstrap: false`. Apps that relied on the bundle loading UX Autocomplete need no change.

## To 2.3.1

From **2.3.0** — dependency refresh and repository maintenance.

```bash
composer update nowo-tech/dashboard-menu-bundle
```

- No breaking changes. No application upgrade steps.

## To 2.3.0

No action required: every new option is opt-in and the default dashboard markup is unchanged (only the item permission badges, "No permission keys" and "Pos" are now translated in non-English locales).

```bash
composer update nowo-tech/dashboard-menu-bundle
php bin/console cache:clear
```

If you copied dashboard pages into `templates/bundles/NowoDashboardMenuBundle/` only to change the chrome, you can now delete them and use `nowo_dashboard_menu.dashboard.ui` instead (see [USAGE — Customising the admin chrome](USAGE.md#customising-the-admin-chrome)):

- `dashboard/base.html.twig` copied to stop the second `nowo-ui.css` → `ui.include_ui_kit_css: false`.
- Page header / CTAs moved into your layout → `ui.header_actions_in_layout: true` and print `nowo_dashboard_menu_header_actions` in the layout.
- Button / table / badge / panel classes → `ui.classes.*`; list as a table → `ui.index_view: table`; actions column at the end → `ui.actions_column: last`; text row actions → `ui.row_action_display: text`.
- Modal markup (`<dialog>`, footers) → `ui.partials.modal` + `ui.classes.modal_*`; pagination → `ui.partials.pagination`.
- Anything else → `ui.templates.<page>` pointing to a template that extends the bundle page and overrides a block.

If you keep page copies, re-diff them: the bundle templates were split into blocks (ids, `data-*` hooks, routes and form variables are unchanged). The `dashboard/_menu_dashboard_modals.html.twig` and index "new menu" modal now render through `dashboard/_modal.html.twig` (same markup).

The legacy `window.__nowoDashboardMenuConfig` fallback in `dashboard.js` is kept in 2.x (its removal moves to 3.0).

## To 2.2.4

No action required. Menu hrefs no longer load the whole route collection at runtime (big win under PHP-FPM).

- Branches whose database children are all hidden by the permission checker are now pruned, as documented in [USAGE](USAGE.md). If you relied on an empty parent link or section still rendering, give it a standalone purpose (no children) or adjust your permission checker.
- The tree cache key prefix changed (`nowo_dashboard_menu.tree.v2.`); old entries simply expire. With menu writes invalidating per menu code, a longer `cache.ttl` (e.g. 3600) on a shared pool (Redis) is safe.

## To 2.2.3

No action required. Hosts that overrode `dashboard/show.html.twig` or `dashboard/menu_form.html.twig` only to fix the untranslated Yes/No, the `Label (xx)` header or the English form title / submit can delete those overrides.

## To 2.2.2

No action required. Inline blocks now emit `nonce` from the request attribute `csp_nonce` (see [Security — CSP](SECURITY.md#content-security-policy-csp)). If you overrode `dashboard/show.html.twig`, `dashboard/show_items_reorder.html.twig` or the layout `dashboard_head` block **only** to add the nonce, you can drop the override; otherwise add the nonce to the inline `<style>`/`<script>` in your copy (`{% set _csp_nonce = app.request ? app.request.attributes.get('csp_nonce')|default('') : '' %}` then `<style{% if _csp_nonce %} nonce="{{ _csp_nonce }}"{% endif %}>`).

## To 2.2.1

From **2.2.0** — dependency updates only.

```bash
composer update nowo-tech/dashboard-menu-bundle
```

No breaking changes. **No application upgrade steps.**

## To 2.2.0

From **2.1.14** — CSP-safe JSON config island replaces inline `window.__nowoDashboardMenuConfig` scripts.

```bash
composer update nowo-tech/dashboard-menu-bundle
php bin/console assets:install --symlink
php bin/console cache:clear
```

- Dashboard pages now render `<script type="application/json" id="nowo-dashboard-menu-config">{...}</script>`; `dashboard.js` reads it (fallback: legacy `window.__nowoDashboardMenuConfig`, removed in 2.3.0).
- If you override `dashboard/*.html.twig` templates that set `window.__nowoDashboardMenuConfig`, move that data into a top-level `{% set nowo_dashboard_menu_page_config = { ... } %}` (outside blocks); it is merged into the island by `base.html.twig`. Overriding block `nowo_dashboard_menu_config_island` is also supported.
- Re-publish/update assets so the new `dashboard.js` is served. A strict `script-src` CSP can now allow the island without `'unsafe-inline'` for config (the `window.dashboardMenuI18n` inline script in `layout.html.twig` is unchanged).
- You can remove any host subscriber that rewrites the dashboard-menu inline config script.

## To 2.1.14

From **2.1.13** — REQ-CS-008 Igor FrankenPHP worker audit (igor-php require-dev, igor.json, make igor).

```bash
composer update nowo-tech/dashboard-menu-bundle
php bin/console cache:clear
```

- No application upgrade steps for require-dev Igor tooling (REQ-CS-008). Consumers do not pull `igor-php/igor-php` transitively.

This document describes breaking changes and upgrade notes between versions. Sections are ordered from newest to oldest.

## From 2.1.12 to 2.1.13

No breaking API changes. FrankenPHP worker mode with **`reset_kernel: false`** (no `services_resetter`) is supported for **bundle-owned** state:

- `DashboardMenuWorkerStateSubscriber` clears menu / cache-version / href memos (and optional dev collectors) on every main request.
- A **closed** menu EntityManager is reset by name for the next request.
- `MenuUrlResolver` memos hrefs per `Request` (`WeakMap`); items without id are not memoized.

**Host responsibilities** when the resetter is off:

1. Clear the Doctrine **identity map** between requests (the bundle does not clear an open manager).
2. Use a **shared** PSR-6 pool for `nowo_dashboard_menu.cache.pool` across workers (e.g. Redis; APCu/array are per process).

Custom checkers, link resolvers, current matchers, and menu-code resolvers must stay stateless or implement `ResetInterface`.

```bash
composer update nowo-tech/dashboard-menu-bundle
php bin/console cache:clear
```

Details: [FRANKENPHP-WORKER-AUDIT.md](FRANKENPHP-WORKER-AUDIT.md).

## From 2.1.11 to 2.1.12

No breaking changes. Auto-tagging of `MenuPermissionCheckerInterface` and `MenuLinkResolverInterface` now skips **deprecated** service definitions, without loading the class. A checker or resolver you marked deprecated disappears from the dashboard dropdown and from the tagged locator. Services you still tag yourself, and that are not deprecated, are unchanged.

Clear the cache after upgrade:

```bash
composer update nowo-tech/dashboard-menu-bundle
php bin/console cache:clear
```

## From 2.1.10 to 2.1.11

Requires **Doctrine ORM 3.7+**. Mapping `OrderBy` and QueryBuilder sort directions now use `\SortDirection` (PHP 8.6 enum, polyfilled by `symfony/polyfill-php86` via ORM 3.7) instead of `"ASC"` / `"DESC"` strings.

Hosts on ORM 2.x or 3.0–3.6 must upgrade Doctrine first:

```bash
composer update doctrine/orm nowo-tech/dashboard-menu-bundle
```

**No application code changes** are required for the controller-forward href fix (`MenuUrlResolver` / `MenuExtension` prefer the main request). Upgrade the bundle and clear cache if you see stale Twig/DI.

## From 2.1.9 to 2.1.10

No breaking changes. `SearchQueryType` is now tagged `form.type` so FormKit injects `FormOptionsMerger` (dashboard `/admin/menus/` search no longer 500s when the host does not register the type).

Hosts that added a host `form.type` service for `Nowo\DashboardMenuBundle\Form\SearchQueryType` can remove that override after upgrading.

```bash
composer update nowo-tech/dashboard-menu-bundle
```

## From 2.1.8 to 2.1.9

No breaking changes. **No application upgrade steps.**

```bash
composer update nowo-tech/dashboard-menu-bundle
```

## From 2.1.7 to 2.1.8

**Do not change the PHP default checker.** `AllowAllMenuPermissionChecker` remains the fallback for menu **items** that have no checker stored (changing that would hide or break existing menus). The admin HTTP gate (`ROLE_ADMIN` / `allow_unauthenticated: false` under Flex `when@prod`) is separate and already strict.

**You must wire a checker per menu in the dashboard** for any menu that exposes sensitive links:

1. Open the dashboard menu editor.
2. Set **Permission checker** to `PermissionKeyAwareMenuPermissionChecker` (or your own `MenuPermissionCheckerInterface`).
3. Set permission keys on sensitive items.

`PermissionKeyAwareMenuPermissionChecker` is a **base example**: items **without** keys stay visible; items **with** keys are **always hidden** until you replace it with a checker that calls `isGranted()`. For real RBAC, copy the demo checker in `demo/symfony8`.

Optional YAML only filters the dropdown, it does **not** switch existing menus:

```yaml
nowo_dashboard_menu:
    permission_checker_choices:
        - Nowo\DashboardMenuBundle\Service\PermissionKeyAwareMenuPermissionChecker
        - Nowo\DashboardMenuBundle\Service\AllowAllMenuPermissionChecker
```

```bash
composer update nowo-tech/dashboard-menu-bundle
```

## From 2.1.6 to 2.1.7

Review Flex recipe `when@prod` security defaults and wire `PermissionKeyAwareMenuPermissionChecker` on menus with sensitive links.

```bash
composer update nowo-tech/dashboard-menu-bundle
```

## From 2.1.5 to 2.1.6

Review Flex recipe `security_nowo_dashboard_menu.yaml` after `composer update`.

```bash
composer update nowo-tech/dashboard-menu-bundle
```

## From 2.1.4 to 2.1.5

Review Flex recipe `security_nowo_dashboard_menu.yaml` access rules after install/update.

```bash
composer update nowo-tech/dashboard-menu-bundle
```

## From 2.1.3 to 2.1.4

No breaking changes. **No application upgrade steps.**

```bash
composer update nowo-tech/dashboard-menu-bundle
```

## From 2.1.1 to 2.1.2

No breaking changes. Demos only: Hot Reload Bundle `^1.4` (FrankenPHP Mercure/`hot_reload`, `dev`/`test`).

## From 2.1.0 to 2.1.1

### Request memo for `findOneByCodeAndContext` (FrankenPHP-safe)

No breaking changes and no host configuration required.

`MenuRepository::findOneByCodeAndContext` now memoizes results (including `null`) for the request lifetime and implements Symfony `ResetInterface` so FrankenPHP worker mode clears the memo between requests. Menu/item Doctrine writes clear the memo via `MenuCacheInvalidationSubscriber`.

Hosts that added a custom decorator / override only to dedupe that lookup can remove it after upgrading to **2.1.1**.

## From 2.0.x to 2.1.0

### Optional: custom “current” menu matchers

No breaking changes. The default path+query current detection is unchanged.

To highlight a sidebar item on child routes (e.g. menu route `admin_ops_defaults` while the page is `admin_ops_defaults_section`), implement `MenuCurrentMatcherInterface` (autoconfigured tag `nowo_dashboard_menu.current_matcher`) or extend `AbstractRoutePrefixMenuCurrentMatcher`. See [USAGE — Current item matchers](USAGE.md#current-item-matchers).

Hosts that previously post-processed the menu tree in Twig can remove that layer once matchers are registered as services.

## From 2.0.0 to 2.0.1

### Twig Extra Bundle (REQ-TWIG-004)

Hosts that render this bundle's Twig templates must install:

```bash
composer require twig/extra-bundle twig/string-extra
```

and enable `Twig\Extra\TwigExtraBundle\TwigExtraBundle`. Flex recipes usually register it automatically. The package now requires these dependencies in `composer.json`.

### Maintainers

- Package maintainers: `composer twig:lint` / `composer twig:fix` use `.twig-cs-fixer.php` over `src/` (and `templates/` when present).
- CI matrix is Symfony **7.4** / **8.0** / **8.1** only (PHP 8.2+; Symfony 8 requires PHP 8.4+).

## From 1.0.x to 2.0.0

### Breaking / migration (FormKit + UiKit)

Dashboard admin UI depends on **[UiKitBundle](https://github.com/nowo-tech/UiKitBundle)** (`^1.4`) and **[FormKitBundle](https://github.com/nowo-tech/FormKitBundle)** (`^2.0`). Symfony floor is **`^7.4 || ^8.0`** (Symfony 6.x is no longer supported). Prefer requiring `nowo-tech/dashboard-menu-bundle: ^2.0`.

1. Run `composer update nowo-tech/dashboard-menu-bundle` (pulls UiKit + FormKit). Register `NowoUiKitBundle` and `NowoFormKitBundle` if Flex does not. Prefer **DashboardMenu before** UiKit/FormKit in `bundles.php` so prepended kit defaults apply.
2. Run `php bin/console assets:install` so kit CSS is published under `public/bundles/nowouikit/`.
3. **Asset package rename for CSS:** replace `asset('css/nowo-ui.css', 'nowo_dashboard_menu')` with `asset('css/nowo-ui.css', 'nowo_ui_kit')`. Dashboard JS remains on `nowo_dashboard_menu`.
4. **Twig macros:** replace `@NowoDashboardMenuBundle/dashboard/_ui_macros.html.twig` with `@NowoUiKitBundle/macros/ui.html.twig`.
5. **Forms:** types use FormKit profile `dashboard_menu` (`#[FormKitConfig]`). Optional host stub: `config/packages/nowo_form_kit.yaml` (recipe). Do not hardcode Bootstrap field classes in Twig overrides for standard widgets.
6. **Optional:** set `nowo_ui_kit` / `nowo_form_kit` in the host. If unset, DashboardMenu seeds UiKit from `dashboard.css_framework` / `icon_set` and prepends the `dashboard_menu` FormKit profile.

```bash
composer require nowo-tech/dashboard-menu-bundle:^2.0
php bin/console assets:install
php bin/console cache:clear
```

### Maintainers / local demos

- **`demo/symfony7` removed.** Use `demo/symfony8` only (`make -C demo/symfony8 up`).

## From 1.0.4 to 1.0.5

No Doctrine schema or public API changes.

- Custom (`css_framework: custom`) modal overlay and `initNowoModals()` opener/`relatedTarget` behaviour; see [INSTALLATION.md](INSTALLATION.md) “Using css_framework: custom”.
- Run `php bin/console assets:install` after upgrade if you consume published dashboard/UiKit CSS assets.

## From 1.0.3 to 1.0.4

No Doctrine schema or public API changes.

- **`nowo-ui.css`:** hard-coded colours replaced with `--nowo-ui-*` custom properties (defaults match the previous slate/blue look). Hosts can remap under `.kit-admin` without forking Twig.
- Run `php bin/console assets:install` after upgrade.

```bash
composer update nowo-tech/dashboard-menu-bundle
php bin/console assets:install
```

## From 1.0.2 to 1.0.3

No intentional breaking changes to the public HTTP API, route names, schema, or configuration.

- **Dashboard list filter UX:** menus index search is a dedicated row (Filter + always-visible Clear filters), separate from the Export/Import/New toolbar. New translation keys `dashboard.filter` / `dashboard.clear_filters`; `dashboard.search` / `dashboard.clear` remain for BC.
- **Twig / CSS:** macros `search_form()` / `search_input()` and classes `.nowo-ui-search` / `.nowo-ui-search__input`. Hosts that override `dashboard/index.html.twig` may want to adopt the same layout.
- **Consumers:** `composer update nowo-tech/dashboard-menu-bundle:^1.0` then `php bin/console assets:install` (new CSS hooks). No config changes required.

## From 1.0.1 to 1.0.2

No intentional breaking changes to the public HTTP API, route names, schema, or configuration.

- **Patch release:** README FrankenPHP worker banner (REQ-DOCS-017); aggregate `demo/Makefile` gains `up` / `down` / `update-bundle` (REQ-MAKE-003); demo Symfony 7/8 Makefiles polish Compose V2 / `up` messaging.
- **Consumers:** no Composer or config changes required. Continue requiring `nowo-tech/dashboard-menu-bundle: ^1.0`.
- **Local demos:** from `demo/`, use `make up DEMO=symfony8` (or `make up-symfony8`); `make update-bundle-all` and `make release-check` behave as before.

## From 1.0.0 to 1.0.1

No intentional breaking changes. Default `css_framework` remains **`bootstrap5`**.

### Optional host integration (REQ-UI-001 / REQ-ASSETS-004)

```yaml
# config/packages/nowo_dashboard_menu.yaml
nowo_dashboard_menu:
    dashboard:
        enabled: true
        layout_template: 'base.html.twig'   # project chrome; must expose nowo_dashboard_menu_content (or use a bridge)
        css_framework: bootstrap5           # or: tailwind | foundation | custom | …
        icon_set: bootstrap-icons
```

- Twig globals: `nowo_dashboard_layout_template`, `nowo_dashboard_menu_css_framework`, `nowo_dashboard_menu_icon_set`.
- Bundle assets: `asset('css/nowo-ui.css', 'nowo_dashboard_menu')` / `asset('js/dashboard.js', 'nowo_dashboard_menu')` after `assets:install`. Requires `symfony/asset` (now a hard dependency of the package).
- If you **overrode** dashboard Twig with hard-coded Bootstrap only, consider adopting `_ui_macros.html.twig` / `base.html.twig` so `css_framework` switches without forking every page.
- Pages now extend `@NowoDashboardMenuBundle/dashboard/base.html.twig` (which extends your `layout_template`). Overrides of full pages should do the same if you want flashes/modals/`parent()` stacking.

## From 0.3.x to 1.0.0

No intentional breaking changes relative to **0.3.50** (public HTTP API, route names, schema, and config keys are unchanged).

- **First stable major:** From 1.0.0 onward, the documented public surface follows Semantic Versioning. Prefer requiring `nowo-tech/dashboard-menu-bundle: ^1.0`.
- **Composer:** replace `^0.3` (or other 0.x constraints) with `^1.0`, then `composer update nowo-tech/dashboard-menu-bundle`.
- **If you are not already on 0.3.50:** apply the intermediate notes below in order, especially [From 0.3.47 to 0.3.48](#from-0347-to-0348) (`security.access_roles` / default dashboard access).
- **Deprecated but still supported:** `dashboard.required_role` still maps to `security.access_roles`; migrate to the `security` node when convenient (see [SECURITY.md](SECURITY.md)).

## From 0.3.49 to 0.3.50

No intentional breaking changes to the public HTTP API or route names.

- **Patch release:** Makefiles prefer Compose V2 (`docker compose`) with V1 fallback (REQ-MAKE-010). No configuration or public API changes for consuming applications.
- **Local demos / CI:** if your environment only has the Compose V2 plugin, `make` targets now detect it automatically; classic `docker-compose` remains supported when the plugin is absent.

## From 0.3.48 to 0.3.49

No intentional breaking changes to the public HTTP API or route names.

- **Patch release:** optional monorepo Makefile includes for CI (REQ-MAKE-009) and an explicit class on `DashboardAccessSubscriber` DI registration. No configuration or public API changes for consuming applications.

## From 0.3.47 to 0.3.48

### Security / dashboard access (REQ-UI-002)

- Default dashboard access is now **`security.access_roles: [ROLE_ADMIN]`** (no longer “open” when `dashboard.required_role` was unset).
- Migrate:

```yaml
# Before
nowo_dashboard_menu:
    dashboard:
        required_role: ROLE_ADMIN

# After
nowo_dashboard_menu:
    security:
        access_roles: [ROLE_ADMIN]
        allow_unauthenticated: false
```

- Without SecurityBundle and with `dashboard.enabled: true`, compilation fails unless `security.allow_unauthenticated: true` (demos only).
- `dashboard.required_role` still works but is deprecated; prefer `security.access_roles`.
- `ImportExportRateLimiter` now requires `Psr\Clock\ClockInterface` (FrameworkBundle `clock` service is registered by the extension when missing).

### Tooling / CI (maintainers)

- Coverage gate: `make coverage-check` fails under **99%** lines (see [COVERAGE.md](COVERAGE.md)).
- `make release-check` includes `check-open-prs` and `demo-smoke` where applicable.

## From 0.3.46 to 0.3.47

No intentional breaking changes to the public HTTP API or route names.

- **Patch release:** PHPStan clean-up (empty baseline), FrankenPHP PHPStan rulesets for maintainers, and lockfile bumps. No configuration or public API changes for consuming applications.
- **Contributors:** `make phpstan` now also loads `nowo-tech/phpstan-frankenphp` classic/worker rules via `phpstan.neon.dist`. Run `composer update` (or `make install`) so the new dev dependency is present before local static analysis.

## From 0.3.45 to 0.3.46

No intentional breaking changes to the public HTTP API or route names.

- **Patch release:** demo-only FrankenPHP mode switch (`FRANKENPHP_MODE`) and docs. No configuration or public API changes for consuming applications.
- **Local demos:** FrankenPHP mode is no longer implied by `APP_ENV=dev`. Set **`FRANKENPHP_MODE=classic`** or **`worker`** in `demo/symfony7/.env` / `demo/symfony8/.env` (default `worker`), then recreate the container (`docker compose up -d` / `make up`). See [DEMO-FRANKENPHP.md](DEMO-FRANKENPHP.md).

## From 0.3.44 to 0.3.45

No intentional breaking changes to the public HTTP API or route names.

- **Patch release:** CI Composer platform fix for Symfony 8.1 (`platform.php` 8.4.1), GitHub Actions version bumps, and lockfile maintenance. No configuration or public API changes for consuming applications.

## From 0.3.43 to 0.3.44

No intentional breaking changes to the public HTTP API or route names.

- **Patch release:** repository governance (REQ-GIT-001 / Code of Conduct), CI hygiene job, PHPUnit coverage exclusions for dashboard/heavy surfaces, and demo `reference.php` CS Fixer alignment. No configuration or public API changes for consuming applications.
- **Contributors:** run `make setup-hooks` once per clone so `.githooks/commit-msg` strips Cursor co-author trailers. See [`GITHUB_CI.md`](GITHUB_CI.md).
- **Coverage gate:** if you consume this repo’s PHPUnit Clover configuration as a template, note the expanded `<exclude>` list in `phpunit.xml.dist`; runtime behaviour of the bundle is unchanged.

## From 0.3.42 to 0.3.43

No intentional breaking changes to the public HTTP API or route names.

- **Menu tree cache:** when `nowo_dashboard_menu.cache.pool` is configured, menu/item writes now invalidate cached trees immediately via a version counter (no app changes required). You can raise `cache.ttl` in production if you relied on short TTL only for freshness.
- **Twig (`menu.html.twig`):** decorated trees from `dashboard_menu_tree()` now include `node.href` on link/service nodes. Custom templates that only call `dashboard_menu_href(item)` still work; passing a tree through `CurrentRouteTreeDecorator` is unchanged for integrators building trees manually.
- **FrankenPHP / long-lived workers:** `MenuUrlResolver` and `MenuTreeCacheInvalidator` implement Symfony `ResetInterface` so per-request memoization is cleared between requests.
- **Demos:** dependency lockfile bumps and `reference.php` stub tweaks only; production apps are unaffected unless you copy demo files verbatim.

## From 0.3.41 to 0.3.42

No intentional breaking changes to the public HTTP API or route names.

- **Patch release:** demo-only maintenance — Symfony 8 demo dependency bump (8.1.1), `reference.php` stub alignment, and Makefile defaults for `update-deps`. No bundle source, configuration, or public API changes for consuming applications.

## From 0.3.40 to 0.3.41

No intentional breaking changes to the public HTTP API or route names.

- **Patch release:** CI matrix (Symfony 7.4 / 8.1), spec-kit and CodeRabbit tooling for maintainers, translation refreshes, dependency bumps, and `composer.json` homepage/support URL correction. No configuration or public API changes for consuming applications.
- **Spec Kit / `.specify/`:** optional maintainer workflow only; not required to install or run the bundle in production apps.

## From 0.3.39 to 0.3.40

No intentional breaking changes to the public HTTP API or route names.

- **Doctrine ORM:** the `Menu` entity only changes **PHP mapping attributes** for the existing unique index (`uniq_menu_code_context`). No migration is required. If you copied the old `#[ORM\Table(..., uniqueConstraints: [...])]` pattern into a forked entity, mirror the bundle’s use of **`#[ORM\UniqueConstraint]`** on the class to avoid the same deprecation on Doctrine ORM 3.x.
- **Demos:** Symfony 7/8 demo Compose files now set **`dns`** on the PHP service for reliability on some Docker/WSL setups; production apps are unaffected.

## From 0.3.38 to 0.3.39

No intentional breaking changes to the public HTTP API or route names.

- **Composer / Symfony UX:** the bundle now requires **`symfony/ux-autocomplete` `^2.33 || ^3.0`** and **`symfony/ux-live-component` `^2.32 || ^3.0`**. Your application can require **Symfony UX 3.x** for those packages without this bundle blocking Composer. Other dependencies (for example libraries that still require **`symfony/ux-twig-component` ^2.x** only) may continue to prevent a full UX 3 stack until they widen their constraints.
- **Twig overrides (REQ-TWIG-001):** if you override templates under **`templates/bundles/NowoDashboardMenuBundle/`**, the compiler pass **prepends** that path, then adds the bundle’s views, so app overrides should consistently take precedence. If you depended on the previous registration order, verify any custom templates still resolve as expected.

## From 0.3.37 to 0.3.38

No intentional breaking changes to the public HTTP API or route names.

- **Twig overrides (`menu.html.twig`):** if you forked the bundle template, sync the **section** branch: collapsible sections with children now emit `<a class="… menu-section-label-link">` + chevron `button` (same pattern as link rows). Non-collapsible / leaf section headings remain `<span>`. If your CSS targets only `span` for section titles, extend selectors for `a.menu-section-label-link`.
- **App CSS:** when you style `.dashboard-menu-tree a` globally (padding, hover), add rules for `a.menu-section-label-link` if section headings should stay visually “plain” (see demos `templates/base.html.twig` for an example).
- **Import modal / custom JS:** the bundle dashboard appends `?_modal=1` to the import URL on modal open. If you reimplemented modal loading, pass `_modal` on GET or include the hidden `_modal` field on POST so the controller returns the partial template.
- **Tests:** import-related controller tests that simulated modal mode should send `_modal` in the POST body (not `_partial` in the query).

## From 0.3.36 to 0.3.37

No intentional breaking changes to the public HTTP API or route names.

- **Database:** new nullable columns (e.g. `link_resolver` on menu items, `section_collapsible`, menu CSS class fields). Run `bin/console nowo_dashboard_menu:generate-migration` (or your own migration) against the bundle schema and migrate before using the new features in production.
- **Config:** optional `menu_link_resolver_choices` (service id => label) when you register `MenuLinkResolverInterface` implementations; auto-tagging applies tag `nowo_dashboard_menu.menu_link_resolver` when enabled.
- **Custom `MenuItemBasicType` service:** if you copied the bundle definition, remove the `$translator: '@translator'` argument — the type no longer accepts `TranslatorInterface`.
- **Internal PHP classes:** `MenuCrudController` and `MenuItemController` were removed (they were never wired by the bundle’s `routes_dashboard.yaml`). If you forked them, keep your copy in the app namespace.
- **Templates / integrations:** prefer `DashboardRoutes` (or the `dashboard_routes` map) for route names; `MenuDashboardController::ROUTE_*` still work as aliases.

## From 0.3.35 to 0.3.36

No breaking changes.

- **Patch release:** Twig spacing fix for the sortable reorder tree, internal CS/static-analysis cleanups (imports, `static` closures), and demo `reference.php` stub alignment. No configuration or public API changes.

## From 0.3.34 to 0.3.35

No breaking changes.

- **Dashboard URLs:** menu item **table** stays on `GET .../{id}`; **drag-and-drop reorder** is on `GET .../{id}/items/reorder` (route name `show_items_reorder`). Apply tree: `POST .../{id}/items/reorder-tree` (`items_reorder_tree`). Override templates can use `dashboard_routes.show_items_reorder` from the controller’s `getDashboardRoutes()` payload where the bundle already passes `dashboard_routes`.
- **Assets:** if you rebuild dashboard JavaScript from this bundle’s sources (fork or path repository), run `npm install` and `npm run build` at the bundle root so `dashboard.js` includes SortableJS.
- **Section items:** `section` rows must remain at **root** (no nested sections). Persisted trees that violate this will get a validation error when applying reorder; fix parent/positions in the dashboard or import before using the tree endpoint.

## From 0.3.33 to 0.3.34

No breaking changes.

- **Release/governance files:** repository now includes CODEOWNERS, PR template, SECURITY policy, and `sync-releases` workflow.
- **Makefile tooling:** new `validate-translations` target validates bundle translation YAML files via `.scripts/validate-translations.php`.
- **Demo env policy:** demos now include `.env.test`, documented `DEFAULT_URI` in `.env.example`, categorized `.gitignore` blocks, and release flow runs `update-bundle` before demo checks.
- **Coverage parser hardening:** `.scripts/php-coverage-percent.sh` now supports ANSI-colored PHPUnit output and keeps compatibility with `make test-coverage`.
- **Form input normalization:** `MenuItemIconType` now normalizes empty `position` as `'0'` at submit level to satisfy `IntegerType` reverse transform.

## From 0.3.32 to 0.3.33

No breaking changes.

- **Export payload shape:** menu/item exports now preserve declared keys and emit `null` when values are empty (instead of dropping keys).
- **Deterministic ordering:** exported associative objects are alphabetically sorted by key, including nested item objects.
- **Permission key export:** legacy `permissionKey` is no longer exported; canonical fields are `permissionKeys` and `isUnanimous`.

## From 0.3.31 to 0.3.32

No breaking changes.

- **Menu CSS classes by item type:** menus now support dedicated class settings for `section` and `divider` item types (`classSection`, `classDivider`) resolved from menu config and applied in Twig rendering.
- **Configuration options:** `dashboard.css_class_options` now includes `section` and `divider` option lists (demos and recipe include examples such as `navigation-header` for section).
- **Dashboard form:** menu config UI includes fields for the new section/divider class options.
- **Import/export and persistence:** JSON import/export includes `classSection`/`classDivider`; database schema includes nullable `class_section`/`class_divider` columns (migration generator `--update` can add them to existing installations).
- **Translations:** new config field labels/placeholders are available across bundle locales.
- **Export payload cleanup:** exported items no longer include legacy `permissionKey`; only `permissionKeys` and `isUnanimous` are exported. Import remains backward-compatible and still accepts `permissionKey`.
- **QA:** risky-test cases were converted into assertion-based tests; test + coverage + cs-fix/check + rector + phpstan are green.

## From 0.3.30 to 0.3.31

No breaking changes.

- **Import flow:** dashboard import now uses a normal POST submit path (no AJAX roundtrip), with flash-based error/success feedback after redirect.
- **Import validation:** top-level JSON format is validated before import execution; unsupported payload roots are rejected early with explicit messages.
- **Navigation after create/import:** successful create/import redirects return to referer/index instead of always opening the created menu detail page.
- **Base menu safeguards:** base-menu protections remain in place (no delete, immutable while base except unsetting the `base` flag), with UI actions aligned to backend constraints.
- **Dashboard item diagnostics:** item list now displays `permissionKeys` and unanimity badge in the Route/URL column.

## From 0.3.29 to 0.3.30

No breaking changes.

- **Base menu deletion:** dashboard no longer allows deleting menus marked as `base`.
- **Base menu edition policy:** base menus are now treated as immutable in dashboard edit flows; only unsetting the `base` flag is allowed. Any other submitted field changes are ignored while the menu remains base.
- **Dashboard actions:** base menus hide delete and configuration-edit actions in menu list/detail views to align UI with backend constraints.

## From 0.3.28 to 0.3.29

No breaking changes.

- **Item permissions UI/model:** item configuration now uses `permissionKeys` as a multiselect and `isUnanimous` to define aggregation mode.
- **Runtime compatibility:** `permissionKey` remains supported as a legacy single-key fallback; runtime reads `permissionKeys` first.
- **Import/export payloads:** item payloads include `permissionKeys` and `isUnanimous` (and keep `permissionKey` for compatibility with older integrations).
- **Dashboard JS autocomplete bootstrap:** bundle `dashboard.js` now self-registers Symfony UX Autocomplete and Tom Select CSS when Stimulus is available, so bundle dashboard views do not depend on app entrypoints for autocomplete initialization.
- **Demos:** Symfony 7/8 dashboard assets now register UX Autocomplete controller explicitly; Symfony 8 dashboard layout now includes Vite entrypoint tags in bundle override.

## From 0.3.27 to 0.3.28

No breaking changes.

- **Permission checker persistence:** dashboard menu configuration now stores checker service ids/FQCN (not labels) in `dashboard_menu.permission_checker`.
- **Legacy checker values:** runtime checker resolution now normalizes legacy label-based values to configured checker service ids before resolving services.
- **Profiler permission tab:** checker column now displays the resolved runtime checker with fallback indication; selected-label text was removed.
- **Profiler tab links:** collector tabs now persist in URL hash (`#nowo-dm-tab-*`) and restore the selected tab on refresh.

## From 0.3.26 to 0.3.27

No breaking changes.

- **Profiler configuration diagnostics:** the Dashboard menus collector now includes a richer "Configuration" panel with an explicit effective snapshot and raw merged config JSON.
- **Profiler permission diagnostics:** permission checks table supports sorting and combines selected/resolved checker details in a single column for faster troubleshooting.
- **Checker resolution internals:** checker services are resolved through the tagged locator (`nowo_dashboard_menu.permission_checker`) rather than the full service container.
- **Demos:** Symfony 7/8 fixtures now use both demo checkers in different menus to better demonstrate behaviour.

## From 0.3.25 to 0.3.26

No breaking changes.

- **Import replace behaviour:** replacing an existing menu now removes existing items using repository preloading before re-import. This prevents duplicate links/items when importing the same menu JSON repeatedly.
- **Export payload:** `permissionChecker` (menu) and `permissionKey` (item) are always present in exported JSON, including when their values are `null`.
- **Demo permission expressions:** demo checkers (Symfony 7/8) now support OR/AND with parentheses in `permissionKey` expressions (e.g. `authenticated|admin`, `(path:/admin|path:/operator)&authenticated`).
- **Demo fixtures/docs:** demos include expression examples in fixtures; USAGE documents syntax, precedence and examples.

## From 0.3.24 to 0.3.25

No breaking changes.

- **Dashboard import modal:** import submit now handles redirects reliably after successful `POST` + `302` responses, so the modal no longer appears stuck.
- **Dashboard item list:** rows are rendered in deterministic tree order using item `position` (sibling fallback by `id`), and the table displays each item position under its parent label.
- **Performance:** reduced N+1 risk in dashboard copy/export/edit flows:
  - copy uses a flat preloaded item list (two-pass clone),
  - descendant lookup for item edit uses preloaded items + BFS,
  - import clears link fields with an in-memory has-children map,
  - export-all loads all items in one query grouped by menu in memory.

## From 0.3.22 to 0.3.23

No breaking changes.

- **LiveComponent:** Fix item modal submit crash by avoiding modifications of submitted Form data; per-locale `label_{locale}` fields hydrate reliably.
- **Dashboard UI:** item modal icon field uses a plain text input so the stored icon string is always prefilled during LiveComponent editing.
- **Demos:** Asset build commands run inside the demo Docker container (`make assets` / `make ts-assets`) for consistent `pnpm` behaviour.

## From 0.3.23 to 0.3.24

No breaking changes.

- **Dashboard UI:** menu item labels are rendered using the locale-resolved `MenuItem::getLabelForLocale()` value.
- **Dashboard item forms:** “Add child” modal shows only `label` + per-locale translations (type fixed to Link) and hides icon/position fields.
- **Dashboard item forms:** icon identity editing uses a normal Symfony form (not LiveComponent) to ensure the icon-selector widget refreshes correctly.
- **Dashboard item forms:** label validation accepts either a non-empty base label or at least one non-empty translation; empty `position` values are normalized to `0`.

## From 0.3.21 to 0.3.22

No breaking changes.

- **Config:** new optional `dashboard.icon_size` to control the CSS size of rendered menu item icons (SVG width/height and legacy icon `font-size`).
- **Templates/overrides:** `item.label` is already resolved for the current locale by `MenuTreeLoader`; if you override `menu.html.twig`, prefer rendering `item.label` as-is (avoid an extra `|trans(...)`).

## From 0.3.20 to 0.3.21

No breaking changes.

- **Config/UI:** new `dashboard.item_span_active` option to optionally render an extra wrapper `<span>` around non-section items in `menu.html.twig`.
- **Config:** wrapper class is taken from the first non-empty value in `dashboard.css_class_options.span` (configure it in your `nowo_dashboard_menu.yaml`).

## From 0.3.18 to 0.3.19

No breaking changes.

## From 0.3.19 to 0.3.20

No breaking changes.

- **Config:** new `dashboard.id_options` to drive the dashboard menu form field `ulId` (dropdown vs plain text).
- **Menu entity:** added nullable `Menu.ulId` mapped to DB column `ul_id`. When set, the rendered menu root `<ul>` gets `id="..."`.
- **Database migration:** existing installations must add the nullable `ul_id` column. Use:
  - `php bin/console nowo_dashboard_menu:generate-migration --update`
  - then run the generated Doctrine migration (or apply the SQL manually).

## From 0.3.17 to 0.3.18

No breaking changes.

- **Dashboard UI spacing:** default CSS class options were updated (`gap-2` → `gap-1`) to improve spacing consistency in dashboard templates/components. If you depend on exact default class strings, re-check your expectations.

## From 0.3.16 to 0.3.17

No breaking changes.

- **CSRF:** dashboard item forms explicitly set `csrf_token_id` to `submit` to keep CSRF consistent across Symfony versions (controller + LiveComponent).
- **Dashboard templates:** autocomplete form theme is applied only when `Symfony\UX\Autocomplete` is available; overrides of `_item_form_partial.html.twig`, `item_form.html.twig` or `components/ItemFormLiveComponent.html.twig` should keep the same conditional if you rely on autocomplete.
- **Demo Symfony 7:** sessions + CSRF and `framework.property_info` are enabled to avoid config option errors on older Symfony versions.

## From 0.3.15 to 0.3.16

No breaking changes.

- **Config:** Optional `dashboard.permission_key_choices` (array of strings) to turn the item form permission key field into a select with autocomplete. Demos set it to match fixture keys (e.g. `['authenticated', 'admin', 'path:/']`).
- **Dashboard:** Route name and (when configured) permission key use the Symfony UX Autocomplete form theme; override templates can keep or replace the `form_theme` line.
- **Add child:** Parent ID is sent in the form action URL so the new item is saved as a child; the "Add child" button is disabled for section and divider items.
- **MenuItem:** `itemType` is now nullable (DB and entity); getter/setter handle null. No change needed unless you type-hint or reflect on the property.
- **Permission checkers:** Bundle and demo checkers are explicitly tagged so they appear in the dropdown; if you add a custom checker, tag it with `nowo_dashboard_menu.permission_checker` and optional `label`.
- **Docs:** Override and form-theme behaviour clarified in USAGE; `permission_key_choices` documented in CONFIGURATION.
- **Demo Symfony 7:** Frontend is TypeScript (see demo README: `make ts-assets` after fixing `assets/` ownership if needed).

## From 0.3.14 to 0.3.15

No breaking changes.

- **Dashboard:** Menu and item forms are split into **definition** (pencil) and **configuration** (gear). New menu / new item show only definition; after creation you can edit configuration via the gear button. Edit definition and edit configuration open separate modals with only the relevant fields.
- **Redirect:** After any successful dashboard action (create/update/delete menu or item, copy, import, move), the app redirects to the request **Referer** when it is same-origin; otherwise to the usual route.
- **Import:** The import form can be opened in a modal (AJAX) from the dashboard index; submission redirects to referer on success.
- **MenuItem:** The `label` property is now nullable (for divider items). If you extend or reflect on the entity, update type hints; the getter still returns a string (empty string when null).
- **Twig overrides:** If you override `_menu_form_partial.html.twig` or `_item_form_partial.html.twig`, ensure you handle `form.definition` / `form.config` (menu) and `form.basic` / `form.config` (item), and the `section_focus` variable for section-specific rendering.
- **Dockerfile:** The bundle Dockerfile now installs Node.js, npm and pnpm for building dashboard assets.

## From 0.3.13 to 0.3.14

No breaking changes.

## From 0.3.12 to 0.3.13

No breaking changes.

- New menu option **`nestedCollapsibleSections`**: when disabled, section-type items do not collapse their children (even if nested collapsible is on). Configurable in the menu form and in import JSON.
- Export/import includes `classSectionLabel` and `nestedCollapsibleSections`.
- New required dependency: `symfony/mime` (for the import form file validator).
- `ImportMenuType` constraints updated for Symfony 7/8 (named arguments).
- Sample JSON and UPGRADING doc order updated.

## From 0.3.11 to 0.3.12

No breaking changes.

- Demos now rely on Doctrine Migrations (instead of schema update) and ship a single "create tables" migration matching the current schema.
- The migration generator command supports `--update` to create ALTER migrations for existing installations.

## From 0.3.10 to 0.3.11

No breaking changes.

- The dashboard menu list shows the number of items per menu.
- The dashboard menu items table is more responsive (actions moved left, up/down stacked).
- New required dependency: `symfony/ux-autocomplete`.

## From 0.3.9 to 0.3.10

No breaking changes. Unit tests were updated after replacing `RegisterTwigNamespacePass` with `TwigPathsPass`.

## From 0.3.8 to 0.3.9

No breaking changes. The bundle now registers its Twig views via the compiler pass `TwigPathsPass` (replacing `RegisterTwigNamespacePass`). Application overrides in `templates/bundles/NowoDashboardMenuBundle/` continue to take precedence.

## From 0.3.7 to 0.3.8

No breaking changes. Dashboard export links (export one menu and "Export all") now open in a new browser tab.

## From 0.3.6 to 0.3.7

No breaking changes. New optional security options for sensitive environments:

- **`dashboard.required_role`** — When set (e.g. `ROLE_ADMIN`), all dashboard routes require this role. Requires Symfony SecurityBundle. Leave unset to keep using your app's `access_control` or firewall.
- **`dashboard.import_export_rate_limit`** — Optional rate limit for import and export (e.g. `{ limit: 10, interval: 60 }`). When exceeded, the app returns HTTP 429. Disabled by default.
- **`dashboard.import_max_bytes`** — Max size in bytes for JSON import uploads (default 2 MiB). Existing form validation remains; this adds a controller-level check.

Dashboard delete and move-up/move-down actions now validate CSRF and use POST for move actions; no change needed if you use the bundle's dashboard templates.

## From 0.3.5 to 0.3.6

No breaking changes. The bundle registers the Twig namespace `@NowoDashboardMenuBundle` in a way that keeps the standard override behaviour: templates in your app under `templates/bundles/NowoDashboardMenuBundle/` take precedence.

## From 0.3.4 to 0.3.5

- **Translation domain:** The bundle now uses the domain **NowoDashboardMenuBundle** (no longer `messages` or `validators`). Bundle files are `NowoDashboardMenuBundle.{locale}.yaml`. If you override bundle strings in your app, rename or create `translations/NowoDashboardMenuBundle.{locale}.yaml` (e.g. `NowoDashboardMenuBundle.en.yaml`) and use the same key structure (`dashboard.*`, `form.*`). Remove any app overrides under `messages.*` or `validators.*` that were only for this bundle.
- **Templates and translations override:** The extension no longer prepends paths; your app's `templates/bundles/NowoDashboardMenuBundle/` and translation files take precedence by default. No config change needed unless you relied on the previous prepend order.
- No other breaking changes.

## From 0.3.3 to 0.3.4

No breaking changes. New: dashboard **export/import** (JSON), config **`dashboard.layout_template`** to choose the Twig layout dashboard views extend (default unchanged), and **MenuUrlResolver** now fills missing route path params from the current request and adds a flash message on URL generation failure. Dashboard content block is now `content` (was `dashboard_body`); if you override the bundle's dashboard layout template, ensure it defines `{% block content %}`.

## From 0.3.2 to 0.3.3

No breaking changes. Permission checkers are now **auto-tagged**: any service implementing `MenuPermissionCheckerInterface` is included in the dashboard dropdown without adding the tag in `services.yaml`. Optionally set the label via the class constant `DASHBOARD_LABEL` or the attribute `#[PermissionCheckerLabel('...')]`. You can remove the manual tag from your checker service and, if you use service discovery (e.g. `App\Service\`: `resource: '../src/Service/'`), you do not need to register the checker explicitly.

## From 0.3.1 to 0.3.2

No breaking changes. `permission_checker_choices` now accepts a **list** of service IDs (to order/filter the dropdown) as well as the existing map (service id => label). The bundle includes a new checker: `PermissionKeyAwareMenuPermissionChecker` (structure example). Demos use the list format and are aligned.

## From 0.3.0 to 0.3.1

No breaking changes. New optional config: `permission_checker_choices` (service id => label map) to customize the "Permission checker" dropdown in the dashboard menu form. Demos updated (Symfony 7 has `DemoMenuPermissionChecker`; both demos show permission keys `path:/`, `authenticated`, `admin` in fixtures).

## From 0.2.x to 0.3.0

- **Restored support:** PHP 8.2 and 8.3, and Symfony 6.4 and 7, are supported again. You can downgrade from PHP 8.4 to 8.2 or use Symfony 6.4/7 if needed.
- **Optional dependency:** `nowo-tech/icon-selector-bundle` is no longer required. If you had it installed, it continues to work (dashboard icon field uses the selector). If you remove it, the icon field becomes a plain text input. To install it optionally: `composer require nowo-tech/icon-selector-bundle` (requires Symfony ^7.0 || ^8.0).

## From 0.1.x to 0.3.0

- **New:** Symfony 6.4 (LTS) is supported; requirements are PHP >= 8.2 &lt; 8.6, Symfony ^6.4 || ^7.0 || ^8.0.
- **Optional:** For the icon selector widget in the dashboard item form you can install `nowo-tech/icon-selector-bundle` (suggested; requires Symfony ^7.0 || ^8.0). Without it, the icon field is a text input.

## From 0.0.1 to 0.1.0

No breaking changes. New features: configurable cache for menu tree, `icon_library_prefix_map`, two-query SQL path in `MenuRepository::findMenuAndItemsRaw()`, Web Profiler panel "Dashboard menus", and Doctrine table quoting via `Platform::quoteSingleIdentifier()`. Optional: configure `cache.ttl` / `cache.pool` and `icon_library_prefix_map` in your config (see [CONFIGURATION](CONFIGURATION.md)).

## 0.0.1 (first release)

No upgrade path; this is the first stable release. Requirements: PHP >= 8.2 &lt; 8.6, Symfony ^6.4 || ^7.0 || ^8.0, Doctrine ORM ^2.13 || ^3.0. No Gedmo or Stof extensions are required.

Future breaking changes will be documented here (e.g. "From 0.x to 1.0").
