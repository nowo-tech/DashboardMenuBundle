# Configuration

## Table of contents

- [Structure](#structure)
- [Root options](#root-options)
  - [project](#project)
  - [doctrine](#doctrine)
  - [conflict_response](#conflict_response)
  - [cache](#cache)
  - [icon_library_prefix_map](#icon_library_prefix_map)
  - [locales and default_locale](#locales-and-default_locale)
  - [strict_permission_checker](#strict_permission_checker)
  - [areas](#areas)
  - [area_default, area_locale_pattern, area_fallback_when_denied, area_access_checker](#area_default-area_locale_pattern-area_fallback_when_denied-area_access_checker)
  - [current_routes](#current_routes)
  - [hub](#hub)
  - [permission_checker_choices](#permission_checker_choices)
  - [menu_link_resolver_choices](#menu_link_resolver_choices)
  - [api](#api)
  - [menu_collapse](#menu_collapse)
  - [menu_layout](#menu_layout)
  - [web_ui](#web_ui)
  - [dashboard](#dashboard)
  - [css_class_options](#css_class_options)
- [FormKit profile (`dashboard_menu`)](#formkit-profile-dashboard_menu)
- [Security (dashboard admin access)](#security-dashboard-admin-access)
- [Per-menu options (database)](#per-menu-options-database)
- [Example](#example)
- [Symfony UX Icons and icon prefix map](#symfony-ux-icons-and-icon-prefix-map)
- [Collapsible menus](#collapsible-menus)
- [Runtime settings (REQ-RUNTIME-004)](#runtime-settings-req-runtime-004)
  - [Served by the port (may come from the database)](#served-by-the-port-may-come-from-the-database)
  - [Every setting](#every-setting)
  - [Serving it from the database](#serving-it-from-the-database)

## Structure

Menus are **defined in the database** (dashboard at `/admin/menus` or fixtures): code, name, optional context (JSON), icon, CSS classes, permission checker, depth limit, collapsible options. In YAML you configure only **global** options:

- **project** (optional): Identifier when multiple apps share the same DB.
- **doctrine**: DBAL connection name and table prefix for menu entities.
- **cache**: Tree cache (TTL and pool) to avoid N+1 and repeated DB hits.
- **icon_library_prefix_map**: Map full icon library names to short prefixes (e.g. `bootstrap-icons` → `bi`) for rendering.
- **locales** / **default_locale**: Enabled locales for menu item labels and fallback.
- **permission_checker_choices** (optional): List of service IDs (to order/filter) and/or map (service id → label) for the dashboard menu form dropdown; merged with tagged permission checkers.
- **areas** / **area_default** / **area_locale_pattern** / **area_access_checker** (2.22, opt-in): application areas (own sidebar menu, home page, visibility, request → area rules).
- **current_routes** (2.22): current-item rules by route prefix (also per area).
- **hub** (2.22): hub pages built from an area menu tree (card extras, test ids).
- **api**: Enable JSON API and path prefix.
- **menu_collapse** (2.6.0, opt-in): nested collapse without Bootstrap JS (`js/menu-collapse.js`).
- **dashboard**: Enable admin CRUD, path prefix, route exclude patterns, pagination, modals, CSS class options, icon selector script, configurable step for re-indexing item positions.

## Root options

### project

| Option    | Default | Description |
|-----------|---------|-------------|
| `project` | `null`  | Optional project identifier (e.g. when the same DB holds several apps). |

### doctrine

| Option         | Default   | Description |
|----------------|-----------|-------------|
| `connection`   | `default` | Doctrine DBAL connection name for menu entities. |
| `table_prefix` | `''`      | Prefix for table names (`dashboard_menu`, `dashboard_menu_item`). Empty = no prefix. |
| `entity_manager` | `null` | **2.18.** Doctrine entity manager the menu entities are mapped on (e.g. a dedicated `dashboard_menu` manager). Mapped on that manager only, also when the default manager has `auto_mapping: true` or a default metadata driver (DoctrineBundle 3.4 `auto_discover_entities`; fixed in Unreleased); the dashboard, importer, Live Component, migration command and recovery reset use it. Unknown manager = build error. `null` = the manager that maps the entities (unchanged). Keep the underscore naming strategy on it. **Must name a manager dedicated to the bundle** (mapping only the menu entities): when it is not the host's default manager the bundle clears it at every outermost request / message / command boundary, so any host entity mapped on it would be detached and its unflushed changes discarded. Naming the host's default manager is allowed and never cleared. |

```yaml
nowo_dashboard_menu:
    doctrine:
        connection: default
        table_prefix: ''   # or e.g. 'app_'
        entity_manager: null   # 2.18: e.g. dashboard_menu (dedicated manager)
```

**Generating a migration**

To create the menu tables with the configured **connection** and **table_prefix**, use the bundle command (recommended instead of `doctrine:schema:update` when you use a custom connection or prefix):

```bash
php bin/console nowo_dashboard_menu:generate-migration
```

By default this writes a migration file into the `migrations/` directory. Options:

- `--path=src/Migrations` — directory where to write the file
- `--namespace=App\Migrations` — PHP namespace for the migration class (default: `DoctrineMigrations`)
- `--dump` — only print the SQL without writing a file (useful if you do not use Doctrine Migrations)

If you use a non-default **connection**, run the migration with that connection:

```bash
php bin/console doctrine:migrations:migrate --conn=YOUR_CONNECTION
```

The generated migration uses `Doctrine\Migrations\AbstractMigration`; your project must have `doctrine/doctrine-migrations-bundle` (or `doctrine/migrations`) to run it. Otherwise use `--dump` and run the SQL manually.

### conflict_response

**2.23 (REQ-RUNTIME-003).** Answer of a lock conflict (deadlock, lock wait timeout, serialization failure) on the
dashboard routes and the Live item form: an `HttpException` rendered by your error page, with
`X-Conflict-Code: CONFLICT_001` and `Retry-After` (nothing committed) or `CONFLICT_002` without `Retry-After` (part of
the request committed). Details: [CONCURRENCY.md](CONCURRENCY.md).

| Option | Default | Description |
|--------|---------|-------------|
| `status` | `null` | `409` or `503`. `null` = `nowo_transaction_doctrine.conflict_response.status` when that bundle is registered, else `409`. |
| `retry_after` | `null` | Seconds of `Retry-After` on a `CONFLICT_001` answer (integer >= 0). `null` = transaction-doctrine's value, else `1`. |

```yaml
nowo_dashboard_menu:
    conflict_response:
        status: 503        # hosts that answer "busy" as 503
        retry_after: 2
```

### cache

Tree cache stores the raw menu + items result per (menuCode, locale, contextSets). Reduces DB queries and avoids N+1 when the same menu is rendered multiple times.

| Option | Default       | Description |
|--------|---------------|-------------|
| `ttl`  | `60`          | Time-to-live in seconds. Minimum `0` (values below 60 are allowed; `0` means immediate expiry when the item is saved, so entries are typically not reused on later requests). |
| `pool` | `cache.app`   | PSR-6 cache pool name. Set to `null` or empty to disable tree cache. |

```yaml
nowo_dashboard_menu:
    cache:
        ttl: 60
        pool: cache.app
```

### icon_library_prefix_map

Maps full icon library names to short prefixes so the template can pass the correct identifier to `ux_icon()` (e.g. Symfony UX Icons expects `bi:house` when using Bootstrap Icons). Keys are library names (the part before `:` in the icon string); values are the short prefix.

| Example key (YAML)      | Value | Effect on icon string                |
|-------------------------|-------|--------------------------------------|
| `bootstrap-icons`       | `bi`  | `bootstrap-icons:house` → `bi:house` |

Config keys may be normalized (e.g. `bootstrap-icons` becomes `bootstrap_icons`); the bundle accepts both when resolving.

```yaml
nowo_dashboard_menu:
    icon_library_prefix_map:
        bootstrap-icons: bi
```

### locales and default_locale

| Option           | Default | Description |
|------------------|---------|-------------|
| `locales`        | `[]`    | List of enabled locales for menu item labels (e.g. `['en', 'es', 'fr']`). When empty, the request locale is used as-is. When set, the request locale is used only if in this list; otherwise `default_locale` or the first locale is used. |
| `default_locale` | `null`  | Fallback when the request locale is not in `locales`. If null, the first entry in `locales` is used. |

`locales` can also be a parameter or env var holding the list, so the host keeps a single locale list:

```yaml
parameters:
    app.locales: ['en', 'es']

nowo_dashboard_menu:
    locales: '%app.locales%'            # or '%kernel.enabled_locales%' (framework.enabled_locales)
    # locales: '%env(json:APP_LOCALES)%' # APP_LOCALES='["en","es"]' (or '%env(csv:APP_LOCALES)%' with APP_LOCALES=en,es)
```

Parameters are resolved when the container is built (`nowo_dashboard_menu.locales` holds the resolved list). An env
var is read at runtime: the locale resolver, the item form locale tabs, the dashboard and the profiler panel receive the
list through a factory, and when `default_locale` is null the first env locale is the default (the
`nowo_dashboard_menu.default_locale_resolved` parameter keeps the `en` fallback). Values are trimmed and de-duplicated.


### strict_permission_checker

Default `false`. A menu whose configured permission checker cannot be resolved hides its items with permission keys
(keyless items stay), logs an error and shows the fallback in the profiler. Set `true` to throw a `LogicException`
instead (useful in CI; not recommended in production, where a typo would break every page that renders the menu).

```yaml
nowo_dashboard_menu:
    strict_permission_checker: false
```

### areas

Default `{}` (no areas; nothing changes). Application areas, keyed by name, in priority order for route-name matching.
Area names are normalised like any Symfony configuration key (`my-area` becomes `my_area`): use that spelling in
`area_default`, `dashboard_menu_area_granted()` and `MenuAreaResolver::get()`, or just avoid dashes.
See [Usage → Areas and hub pages](USAGE.md#areas-and-hub-pages).

| Key | Default | Description |
| --- | --- | --- |
| `menu` | the area name | Menu code of the area sidebar. |
| `label` | `null` | Label or translation key (the host template translates it). |
| `icon` | `null` | Icon name, e.g. `tabler:shield-cog`. |
| `home_route` | `null` | Route of the area home page (its hub). Never shown as a hub card. |
| `roles` | `[]` | `isGranted()` attributes (roles or voter attributes; subject: the `MenuArea`). Any one grants the area; empty = every user. **Navigation only, not authorization:** `roles` decide which areas are listed (`dashboard_menu_areas()`, `dashboard_menu_area_granted()`); they never protect a route and do not filter the area menu tree or the hub cards (per-item permission keys do). Protect the area routes with `access_control` or voters. |
| `path_prefixes` | `[]` | Path prefixes (`/developer`), matched on whole segments; the longest match wins and decides before route names (but after the `exclude_route_prefixes` veto). A path starting with an empty segment (`//developer`) matches no prefix. |
| `route_prefixes` | `[]` | Route name prefixes of the area pages outside its paths (kit pages). Areas are tried in configuration order. |
| `exclude_route_prefixes` | `[]` | Route name prefixes that never belong to the area, neither by `path_prefixes` nor by `route_prefixes` (2.22.1: also at the path step). Use it for a kit mounted under the area paths, e.g. `[nowo_api_studio_]` for `/organizations/{uuid}/api-studio/…`. |
| `current_routes` | `{}` | Current-item rules for the links of this area menu: item route => request route prefixes (a string is a one-item list). |

```yaml
nowo_dashboard_menu:
    areas:
        development:
            menu: administration
            label: nav.admin
            roles: [ROLE_DEVELOPER]
            home_route: admin_hub
            path_prefixes: [/developer]
            route_prefixes: [admin_, nowo_http_log_]
            current_routes:
                admin_storage: admin_storage
        preferences:
            path_prefixes: [/account, /organizations]
            exclude_route_prefixes: [nowo_api_studio_, api_studio_]   # API Studio keeps the default sidebar
```

Precedence for a routed request: **exclude veto → path → route → default**. An area whose `exclude_route_prefixes`
match the route name is skipped at both the path and the route step; among the others the longest `path_prefixes`
match wins, then the first area (configuration order) with a matching `route_prefixes` entry, then `area_default`.
Areas are navigation only: they choose the sidebar, they never authorize a request.

### area_default, area_locale_pattern, area_fallback_when_denied, area_access_checker

- `area_default` (default `null`): name of the area of requests no rule matches and of requests without a route. It
  must be one of the declared areas (checked when the container builds).
- `area_fallback_when_denied` (default `false`): when `true`, `dashboard_menu_area()` never returns an area the user is
  not granted: it falls back to the default area (when granted), else to the first granted area, else `null`. With
  `false` the area is resolved by path / route only, so guard the sidebar with `dashboard_menu_area_granted(area)`.
- `area_locale_pattern` (default `'/^[a-z]{2}(?:[_-][A-Za-z]{2})?$/D'`): regex of a leading locale path segment skipped
  when matching `path_prefixes` (`/es/developer` matches `/developer`). `null` when your paths have no locale segment.
  It must be a valid regular expression with the `D` modifier, anchored at both ends (`^` or `\A` first, `$` or `\z`
  last, no top-level `|`: write `/^(?:es|fr)$/D`), checked when the container builds (2.22.1), because an unanchored
  pattern would strip real segments. The path is URL-decoded before matching.
- `area_access_checker` (default `null`): service id of a `MenuAreaAccessCheckerInterface` deciding which areas a user
  may see; `null` = `RoleMenuAreaAccessChecker` (any of the area `roles` granted; without SecurityBundle an area with
  roles is never granted).

### current_routes

Default `{}`. Current-item rules for every menu: menu item route => request route prefixes. A link stays current (and
its branch open) while the request route starts with one of them; ORed with the built-in path match and the other
matchers. Per-area rules go under `areas.<name>.current_routes`. The matcher is registered only when a rule exists.

```yaml
nowo_dashboard_menu:
    current_routes:
        nowo_manual_index: [nowo_manual_]
```

### hub

Hub pages (`dashboard_menu_hub()`, `@NowoDashboardMenuBundle/hub.html.twig`).

| Key | Default | Description |
| --- | --- | --- |
| `exclude_routes` | `[]` | Routes never shown as cards, besides every `areas.*.home_route`. |
| `testid_prefix` | `dashboard-menu-hub-` | Prefix of the default card `data-testid` (prefix + route with dashes). |
| `cards` | `{}` | Card extras by menu item route: `intro` (text or translation key), `testid`, `tour` (`data-tour`), `badge` (key resolved by a `MenuHubBadgeProviderInterface`). |

```yaml
nowo_dashboard_menu:
    hub:
        testid_prefix: 'admin-'
        cards:
            admin_users: { intro: admin.hub.users, testid: admin-users, tour: admin-users }
            nowo_legal_kit_admin_index: { intro: admin.hub.legal_pages, badge: legal_outdated }
```

### permission_checker_choices

Services shown in the dashboard "Permission checker" dropdown when creating/editing a Menu. Any service whose class implements `MenuItemContextPermissionCheckerInterface` (or a deprecated `MenuPermissionCheckerInterface` / `MenuItemViewPermissionCheckerInterface`) is **automatically** tagged and included (no need to add the tag in `services.yaml`). The dropdown label for auto-discovered checkers can be set with the class constant `DASHBOARD_LABEL` or the attribute `#[PermissionCheckerLabel('...')]`; if unset, the service id is used. This option adds or orders them and optionally overrides labels.

You can use either format:

- **List:** ordered service IDs (FQCN). Labels come from the service tag unless overridden in a map.
- **Map:** service id → display label. Use to override labels or to define order (map keys define order).

| Option                      | Default | Description |
|-----------------------------|---------|-------------|
| `permission_checker_choices` | `[]`    | List of service IDs, or map (service id => label). Merged with tagged services; list defines order; map overrides labels. |

**List format (order; labels from tags):**

```yaml
nowo_dashboard_menu:
    permission_checker_choices:
        - Nowo\DashboardMenuBundle\Service\AllowAllMenuPermissionChecker   # Allow all (no filter)
        - App\Service\MyPermissionChecker                                  # By role and path
```

**Map format (custom labels and order):**

```yaml
nowo_dashboard_menu:
    permission_checker_choices:
        Nowo\DashboardMenuBundle\Service\AllowAllMenuPermissionChecker: 'Allow all'
        App\Service\MyPermissionChecker: 'By role and path'
```

The bundle also provides `PermissionKeyAwareMenuPermissionChecker` (structure example: items with a permission key are hidden unless you extend or replace with your own logic).

### menu_link_resolver_choices

Services shown in the menu item form "Link resolver" dropdown (item type **Service**, runtime URL). Any service implementing `MenuItemContextLinkResolverInterface` (or a deprecated `MenuLinkResolverInterface` / `MenuItemViewLinkResolverInterface`) is **automatically** tagged `nowo_dashboard_menu.menu_link_resolver` and listed. The label is, in order: the tag attribute `label`, the class constant `DASHBOARD_LABEL`, the attribute `#[MenuLinkResolverLabel('...')]`, or the service id.

| Option | Default | Description |
|--------|---------|-------------|
| `menu_link_resolver_choices` | `[]` | Ordered list of resolver service ids. Listed (tagged) resolvers appear first in this order; the remaining tagged resolvers follow. Ids that are not tagged resolvers are ignored. With an empty list the dropdown is sorted by service id. Legacy `{order: [...]}` and map formats are normalized to this list (map keys are used). |

```yaml
nowo_dashboard_menu:
    menu_link_resolver_choices:
        - App\Menu\AccountLinksResolver
        - App\Menu\HelpCenterResolver
```

When no resolver is registered, the item form shows a free-text field for the service id.

### api

The JSON API route `nowo_dashboard_menu_api` is declared with `#[Route]` on `MenuApiController` and registered when you import `@NowoDashboardMenuBundle/Resources/config/routes.yaml` (route loader type `nowo_dashboard_menu_api`, which imports the attribute route and prepends `path_prefix`).

| Option        | Default      | Description        |
|---------------|--------------|--------------------|
| `enabled`     | `true`       | Register the JSON API route. When `false` the route is not registered (requests 404 and `path('nowo_dashboard_menu_api')` is unavailable). |
| `path_prefix` | `/api/menu`  | Path prefix for the API route: `GET {path_prefix}/{code}`. Leading/trailing slashes are normalized (`menus/` → `/menus/{code}`). |

```yaml
nowo_dashboard_menu:
    api:
        enabled: true
        path_prefix: /internal/menus   # GET /internal/menus/sidebar
```

### menu_collapse

Since **2.6.0**. Makes the menu's Bootstrap collapse markup (`data-bs-toggle="collapse"`, `.collapse` / `.collapse.show`) work without Bootstrap's JavaScript, through the bundle script `public/js/menu-collapse.js`. Opt-in: with the defaults the menu markup is unchanged. See [USAGE.md — Nested collapse without Bootstrap JS](USAGE.md#nested-collapse-without-bootstrap-js).

| Option        | Default                          | Description |
|---------------|----------------------------------|-------------|
| `enabled`     | `false`                          | `menu.html.twig` adds `data-dashboard-menu-collapse="<code>"` (+ `-mode`, `-storage-key`, `-branch-class`) to the menu root (the `.dashboard-menu-collapsible` wrapper when the menu is collapsible, else the root `<ul>`). Per include: `menuCollapse: true\|false`. |
| `mode`        | `auto`                           | `auto`: while Bootstrap Collapse JS is loaded (`window.bootstrap.Collapse` or the jQuery plugin) the script does not toggle (Bootstrap does — no double toggle); it still restores / remembers the state and syncs ARIA. `always`: the script owns the toggles (removes their `data-bs-toggle`, so Bootstrap ignores them). Per include: `menuCollapseMode`. |
| `storage_key` | `nowo.dashboardMenu.navCollapse` | `localStorage` key, value `{ "<menu code>": { "<panel id>": true\|false } }`. `""` (or `null`, normalised to `""`) disables persistence: the script neither reads nor writes `localStorage`. Per include: `menuCollapseStorageKey`. |
| `nested_default` | `expanded` | Since **2.16.0**. Initial state of the nested collapsible groups (`nested_collapsible` / collapsible sections) rendered by `menu.html.twig`: `expanded` (every group open, the 2.15 markup), `collapsed` (every group closed: `<div class="collapse">`, toggle `aria-expanded="false"` + Bootstrap's `collapsed` class), `current` (open only the groups whose branch contains the current item, the others closed). Applies to the markup whether or not `enabled` is true (Bootstrap JS or the bundle script). Per menu: `dashboard_menu_config('sidebar')\|merge({nested_default: 'current'})`; per include: `menuCollapseNestedDefault`. With `enabled`, the panels of the current branch carry `data-dashboard-menu-collapse-current` and the script never restores them closed. |

```yaml
nowo_dashboard_menu:
    menu_collapse:
        enabled: true
        mode: auto            # auto | always
        storage_key: app.navCollapse
        nested_default: expanded   # expanded | collapsed | current
```

Nested groups closed by default, opened only along the current item, nothing remembered between pages (copy-paste):

```yaml
nowo_dashboard_menu:
    menu_collapse:
        enabled: true          # data attributes for js/menu-collapse.js (omit when Bootstrap JS handles the toggles)
        nested_default: current
        storage_key: ''        # '' or null = no localStorage persistence
```

The Twig global `nowo_dashboard_menu_collapse` exposes the resolved values (`enabled`, `mode`, `storage_key`, `nested_default`); `dashboard_menu_config()` also returns `nested_default`.

### menu_layout

Since **2.26.0**. Per menu code, an opt-in footer slot and per-section collapse. Default: empty (markup unchanged). See
[USAGE.md — Footer slot and collapsible sections](USAGE.md#footer-slot-and-collapsible-sections).

| Option (under `menu_layout.<menu code>`) | Default | Description |
|---|---|---|
| `footer` | `[]` | List of selectors (`id`, `route`, `label`; at least one) of top-level items pinned in the footer slot (`menu_footer.html.twig`) and removed from `menu.html.twig`. |
| `sections` | `[]` | List of selectors (`id`, `label`; plus `collapsible` default `true`, `collapsed` default `false`) of sections rendered with a collapse toggle. |
| `storage_key` | `nowo.dashboardMenu.sectionCollapse` | `localStorage` key of the remembered choices (`"<menu code>:<section id>": collapsed`). `""` disables persistence. |

```yaml
nowo_dashboard_menu:
    menu_layout:
        sidebar:
            footer:   [{ route: app_help }]
            sections: [{ label: Tools, collapsed: true }]
```

### web_ui

*Since 2.7 (REQ-UI-003).* The admin dashboard pages extend the UiKit scaffolds (list, show, form) and render inside
`nowo_ui_kit.layouts.admin`. CSS stack, icon set, row-action display and every class / attribute / partial come from
`nowo_ui_kit` (theme once in `nowo_ui_kit.theme`, per-bundle exception `nowo_ui_kit.theme.bundles.NowoDashboardMenuBundle`).
Pages, blocks and view models: [TEMPLATES.md](TEMPLATES.md).

| Option | Default | Description |
| --- | --- | --- |
| `enabled` | `false` | Enable the dashboard routes (import `routes_dashboard.yaml`); when `false` they answer 404. Literal value only: `%env(...)%` is refused. Replaces `dashboard.enabled`. |
| `path_prefix` | `/admin/menus` | The prefix you import `routes_dashboard.yaml` with (informational; lock it in `security.access_control`). Replaces `dashboard.path_prefix`. |
| `layout_template` | `null` | Layout the scaffolds extend instead of `nowo_ui_kit.layouts.admin`. Must render the UiKit canonical blocks (`nowo_ui_content`…). A 1.x layout that renders `nowo_dashboard_menu_content` is wrapped in a deprecated bridge. Replaces `dashboard.layout_template`. |
| `header_actions` | `buttons` | *(opt-in)* `buttons`: one button per header action. `page_actions`: the header actions of the menus list, menu and reorder pages are items of UiKit's page-actions menu (split header, no filled primary button); a host compact header reads the same `PageHeader::$actions`. UiKit 2.21+. |
| `index.intro` | `null` | *(2.10+)* Intro paragraph under the menus list title, rendered by the UiKit page header (`header.intro`, theme slot `page_intro`). Translation key (or text) of `index.intro_domain`; the bundle ships `dashboard.menus_intro` (31 locales). `null` / blank = no intro. |
| `index.intro_domain` | `NowoDashboardMenuBundle` | *(2.10+)* Translation domain of `index.intro` (e.g. `messages` for host copy). |
| `templates` | `{}` | Per-page override (page => template): `index`, `show`, `show_items_reorder`, `menu_form`, `item_form`, `copy_menu`, `import`, `menu_form_partial`, `item_form_partial`, `item_form_live`, `copy_menu_partial`, `import_partial`. Prefer a thin `{% extends '@!NowoDashboardMenuBundle/…' %}` overriding a data block. |

```yaml
nowo_ui_kit:
    layouts:
        admin: 'layouts/admin.html.twig'   # your layout or a one-file bridge rendering the canonical blocks
nowo_dashboard_menu:
    web_ui:
        enabled: true
        path_prefix: /admin/menus
        index:
            intro: dashboard.menus_intro      # or a host key + intro_domain: messages
```

### dashboard

Options for the admin dashboard (list, create, edit, copy menus and manage items).

| Option                        | Default        | Description |
|-------------------------------|----------------|-------------|
| `enabled`                     | *(deprecated)* | **Deprecated (2.7)** alias of `web_ui.enabled`. |
| `layout_template`             | *(deprecated)* | **Deprecated (2.7)** alias of `web_ui.layout_template`; the 1.x default `@NowoDashboardMenuBundle/dashboard/layout.html.twig` (removed) maps to `null` (UiKit layout). |
| `css_framework`               | `bootstrap5`   | **Deprecated (2.7)**: the pages follow `nowo_ui_kit.css_framework`. When set here (and not under `nowo_ui_kit`) it is seeded into UiKit; it also picks the FormKit `dashboard_menu` profile classes. Twig global `nowo_dashboard_menu_css_framework` kept. |
| `icon_set`                    | `bootstrap-icons` | **Deprecated (2.7)**: row-action icons follow `nowo_ui_kit.icon_set` (seeded from this value when set here only). |
| `path_prefix`                 | *(deprecated)* | **Deprecated** alias of `web_ui.path_prefix`. Set the dashboard URL prefix in your app routing when importing `routes_dashboard.yaml` (e.g. in `config/routes.yaml` or the recipe’s `config/routes_nowo_dashboard_menu.yaml`). |
| `route_name_exclude_patterns`  | `[]`           | Regex patterns to hide route names from the route selector (e.g. `['^_', '^web_profiler']`). |
| `pagination.enabled`         | `true`         | Paginate the menus list. |
| `pagination.per_page`        | `20`           | Menus per page. Since 2.32 it can be served at runtime, see [Runtime settings](#runtime-settings-req-runtime-004). |
| `position_step`              | `100`          | Gap used by the dashboard “Re-index positions” action: within each sibling group (same parent), positions become `step`, `2*step`, `3*step`, … in current sort order. |
| `modals`                      | see below      | Dialog sizes (UiKit `dialog` partial): `menu_form` (menu + import dialogs), `copy`, `item_form`: `normal`, `lg`, `xl`. `delete` is unused since 2.7 (UiKit confirm dialog). |
| `ui`                          | see below      | **Deprecated (2.7)** 1.x admin chrome hooks. `classes.*` and `partials.pagination` are bridged into `nowo_ui_kit.theme.bundles.NowoDashboardMenuBundle`, `templates.*` mapped to `web_ui.templates`, `row_action_display` / `header_action_variants` / `form_themes` still applied, the rest has no effect. Mapping: [UPGRADING](UPGRADING.md#deprecated-configuration). |
| `css_class_options`           | (defaults)     | Arrays of CSS class choices shown as dropdowns when editing a menu. `section` / `divider` (and `span`) also provide rendering defaults. See [css_class_options](#css_class_options). |
| `icon_selector_script_url`   | `null`         | Optional URL of the icon-selector script (e.g. with `nowo-tech/icon-selector-bundle`). When set, the item form can show an icon selector. |
| `stimulus_script_url`        | *(see below)*  | URL of the Stimulus script for the Live Component form in the item modal (e.g. `bundles/nowodashboardmenu/js/stimulus-live.js`). The bundle needs `window.Stimulus` (or `$$stimulusApp$$` / `__stimulusApp__`) to connect controllers in the modal. Set to `null` only if your layout loads Stimulus and exposes it on `window` before the modal is opened. If you override the dashboard layout, include the script tag when this is set (same as the bundle layout). Dashboard autocomplete bootstrap in `dashboard.js` also relies on Stimulus availability to auto-register UX Autocomplete when needed. |
| `permission_key_choices`     | `[]`           | Optional list of permission keys (strings) for the menu item form. The field is rendered as a multiselect (`permissionKeys`) with autocomplete. Keys can be translated with `form.menu_item_type.permission_keys.choice.{key}` (use `path__` for `path:/`). |
| `id_options`                | `[]`           | Optional list of HTML id values for the root `<ul>` of each rendered menu. When non-empty, the menu form renders `ulId` as a dropdown (autocomplete-enabled); otherwise it becomes a plain text input. |
| `icon_size`               | `1em`          | CSS size used to render menu item icons (applied to SVG via width/height and to legacy icons via `font-size`). Example: `16px`, `1.2em`. |
| `autocomplete_bootstrap`   | `true`        | When `true`, `dashboard.js` registers Symfony UX Autocomplete if the host Stimulus app has not registered the controller: the controller is the bundle's own built `js/autocomplete.js` (served from the bundle assets, no CDN) and the Tom Select stylesheets are UiKit's local ones (`css/vendor/tom-select.default.min.css`, needs UiKit 2.60). Set `false` when the app ships UX Autocomplete and its own Tom Select styles. The script never re-registers a controller the host already registered (2.3.2). |
| `item_span_active`         | `false`       | When `true`, non-section items are wrapped in an extra `<span>` in `menu.html.twig` (those wrapper lines are otherwise omitted). The wrapper `<span>` class comes from the first non-empty choice in `dashboard.css_class_options.span`. |
| `nested_group_display`     | `collapsible` | `collapsible` \| `link_row` (2.15.0). `link_row`: a collapsible section nested in another item (depth > 1) renders as one `<button>` toggle row in the link style (icon, label, chevron on the right) instead of a heading link plus chevron button. See [Menu render options](USAGE.md#menu-render-options-link-row-groups-dotted-links-chevron-icon). |
| `group_children_marker`    | `none`        | `none` \| `dot` (2.15.0). `dot`: links whose parent is a (non-flattened) section show an empty `<span class="menu-group-dot">` instead of their icon. |
| `toggle_icon`              | `null`        | UX icon name (`prefix:name`, e.g. `tabler:chevron-down`) of every expand / collapse chevron in `menu.html.twig` (2.15.0); `null` keeps the inline SVG triangle. |
| `group_classes`            | see description | Classes of the markup added by `link_row` / `dot` (2.15.0): `toggle` (`menu-group-toggle`), `label` (`menu-group-label`), `chevron` (`menu-group-chevron`), `dot` (`menu-group-dot`). |
| `import_max_bytes`           | `2097152` (2 MiB) | Maximum size in bytes for JSON import uploads. Reduces DoS risk from very large files. |
| `required_role`              | *(deprecated)* | **DEPRECATED** — use `security.access_roles`. Still accepted for BC and mapped to a one-element role list. |
| `import_export_rate_limit`   | disabled      | Rate limit for import and export actions. When set, use `limit` (requests per window) and `interval` (seconds). E.g. `{ limit: 10, interval: 60 }` = 10 requests per minute per user/IP. Set to `false` or omit to disable. |

**Modal defaults:** `menu_form: normal`, `copy: normal`, `item_form: lg`, `delete: normal`.

**`ui` defaults (deprecated):**

```yaml
ui:
    include_ui_kit_css: true
    header_actions_in_layout: false
    index_view: list            # list | table
    actions_column: first       # first | last
    row_action_display: null    # null | icon | text | icon_text
    region_attribute: null      # e.g. data-testid
    header_action_variants: {}  # action => primary|secondary|ghost|danger|link, e.g. { edit_menu: secondary }
                                # actions: export_all, import, new_menu, export, copy, edit_menu, edit_config,
                                # reindex_positions, check_parent_cycles, add_item
    form_themes: []
    classes: {}                 # button_primary, button_secondary, button_danger, button_link, button_ghost, button_small, page_header,
                                # toolbar, search_form, search_input, info_panel, inline_form, empty, empty_action, muted,
                                # badge, badge_base, badge_type, badge_unanimous, badge_non_unanimous, list, list_item,
                                # table_wrap, table, table_header_row, table_row, row_actions, row_action, row_action_danger,
                                # row_action_disabled, sortable_panel, sortable_header, sortable_body, modal_loading,
                                # modal_form, modal_content, modal_section, modal_message, modal_actions (null = UiKit default)
    partials:
        pagination: '@NowoDashboardMenuBundle/dashboard/_pagination.html.twig'
        row_action_inner: '@NowoDashboardMenuBundle/dashboard/_row_action_inner.html.twig'
        modal: '@NowoDashboardMenuBundle/dashboard/_modal.html.twig'
    templates:                  # index, show, show_items_reorder, menu_form_partial, item_form_partial,
                                # copy_menu_partial, import_partial, modals (bundle templates by default)
```

### css_class_options

`dashboard.css_class_options.<key>` is a list of class strings offered as dropdown choices for the matching **Menu** CSS field in the dashboard (an empty string `''` in the list offers "no class"). The value saved on the menu entity is what renders; when the field is empty the fallback below applies. Only `section`, `divider` and `span` read a rendering default from these lists; for every other key the list is just the set of dropdown choices.

| Key | Menu field | Applies to | When the menu field is empty |
|-----|------------|------------|------------------------------|
| `menu` | `classMenu` | Root `<ul>` | `dashboard-menu` |
| `item` | `classItem` | Every `<li>` | No class |
| `link` | `classLink` | Every `<a>` | No class |
| `children` | `classChildren` | Nested `<ul>` | No class |
| `section_children` | `classSectionChildren` | First-level `<ul>` under an item of type `section` (e.g. flat, no indent) | Same as `children` |
| `section_child_item` | `classSectionChildItem` | `<li>` of links and dividers that are direct children of a section | Same as `item` |
| `section_child_link` | `classSectionChildLink` | `<a>` of links that are direct children of a section | Same as `link` |
| `section_label` | `classSectionLabel` | `<span>` label of section items | `menu-section-label` |
| `section` | `classSection` | `<li>` of items of type `section` | **First non-empty entry of `css_class_options.section`** (default `menu-section`) |
| `divider` | `classDivider` | `<li>` of items of type `divider` | **First non-empty entry of `css_class_options.divider`** (default `menu-divider`) |
| `span` | — | Wrapper `<span>` of non-section labels when `item_span_active: true` | First non-empty entry of `css_class_options.span` |
| `current` | `classCurrent` | `<a>` of the current route | `active` |
| `branch_expanded` | `classBranchExpanded` | `<li>` whose branch contains the current route | `active-branch` |
| `has_children` | `classHasChildren` | `<li>` with children | No class |
| `expanded` / `collapsed` | `classExpanded` / `classCollapsed` | `<li>` whose children block is open / closed (collapsible menus) | No class |

```yaml
nowo_dashboard_menu:
    dashboard:
        css_class_options:
            section: [navigation-header, menu-section, '']
            divider: [dropdown-divider, menu-divider, '']
            section_children: ['nav flex-column list-unstyled ps-0', 'nav flex-column ms-2', '']
            section_child_item: ['nav-item ms-0', '']
            section_child_link: ['nav-link d-flex align-items-center ps-0', '']
            section_label: [navigation-header-text, '']
```

With the example above, menus that leave **Class section** / **Class divider** empty render sections with `navigation-header` and dividers with `dropdown-divider`.

## FormKit profile (`dashboard_menu`)

Every dashboard form type (menu, menu item and their sections, copy, import, search, row actions, sortable tree) is a
FormKit Type: `#[FormKitConfig('dashboard_menu')]` + `FormOptionsTrait` (REQ-TWIG-005 rule 11). The bundle prepends
`nowo_form_kit.profiles.dashboard_menu` (translation domain `NowoDashboardMenuBundle`,
`convention_requires_translation: true`, field classes for the resolved CSS stack: UiKit `css_framework`, else the
deprecated `dashboard.css_framework`) and `nowo_form_kit.css_framework` when the host has not set them. It never
changes the host `default_profile`. To override, define the same profile key; host values are never overwritten:

```yaml
nowo_form_kit:
    profiles:
        dashboard_menu:
            alias: dashboard_menu
            translation_domain: NowoDashboardMenuBundle
            convention_requires_translation: true
            defaults:
                attr: { class: 'form-control' }
                row_attr: { class: 'mb-3' }
```

## Security (dashboard admin access)

Canonical REQ-UI-002 keys under `nowo_dashboard_menu.security`:

| Option | Default | Description |
| --- | --- | --- |
| `access_roles` | `[ROLE_ADMIN]` | User must be granted **at least one** role for dashboard CRUD. Empty list **denies** access (fail-closed) unless `access_checker` is set; to rely on the firewall only, use e.g. `[IS_AUTHENTICATED_FULLY]`. |
| `access_checker` | `null` | Optional service id implementing `DashboardMenuAccessCheckerInterface`. |
| `allow_unauthenticated` | `false` | **DEV/DEMO only.** When `true`, dashboard may load without SecurityBundle / login. Production **MUST** keep `false`. Literal `true` or `false`, or a `%parameter%` that holds one: it is read while the container is built, so `%env(bool:NAME)%` is refused. Use `when@dev` or `config/packages/dev/` to set it per environment. |

```yaml
nowo_dashboard_menu:
    security:
        access_roles: [ROLE_ADMIN]
        # access_checker: App\Security\DashboardMenuAccessChecker
        allow_unauthenticated: false
    dashboard:
        enabled: true
        path_prefix: /admin/menus  # lock with host security.access_control
```

## Per-menu options (database)

Each **Menu** entity in the database can override:

- **Name**, **code**, **context** (JSON), **icon**
- **CSS classes**: classMenu, classItem, classLink, classChildren, classCurrent, classBranchExpanded, classHasChildren, classExpanded, classCollapsed
- **Permission checker**: service id of a `MenuItemContextPermissionCheckerInterface` implementation (or a deprecated checker interface)
- **Depth limit**: max depth to render (null = unlimited)
- **Collapsible**, **collapsible_expanded**, **nested_collapsible**
- **Root `<ul>` id:** `ulId` (rendered as the `id` attribute when set)

These are set when creating or editing the menu in the dashboard (or via fixtures). There is no per-menu YAML override; the bundle merges entity values with internal defaults when loading the tree.

## Example

```yaml
# config/packages/nowo_dashboard_menu.yaml
nowo_dashboard_menu:
    project: my_app
    doctrine:
        connection: default
        table_prefix: ''
    cache:
        ttl: 60
        pool: cache.app
    icon_library_prefix_map:
        bootstrap-icons: bi
    locales: ['es', 'en', 'fr']
    default_locale: 'en'
    api:
        enabled: true
        path_prefix: /api/menu
    web_ui:
        enabled: true
        path_prefix: /admin/menus  # same prefix as the routes_dashboard.yaml import
        # layout_template: null    # null = nowo_ui_kit.layouts.admin
    dashboard:
        # Prefix is set in config/routes.yaml when importing routes_dashboard.yaml (e.g. prefix: /admin/menus).
        route_name_exclude_patterns: ['^_', '^web_profiler']
        pagination:
            enabled: true
            per_page: 20
        modals:
            menu_form: normal
            copy: normal
            item_form: lg
            delete: normal
```

## Symfony UX Icons and icon prefix map

For SVG icons (e.g. Heroicons, Bootstrap Icons) install [Symfony UX Icons](https://symfony.com/bundles/ux-icons/current/index.html):

```bash
composer require symfony/ux-icons
```

Then set the **icon** on each MenuItem in the dashboard (e.g. `bootstrap-icons:house`). Configure `icon_library_prefix_map` so the bundle converts that to the short form expected by your setup (e.g. `bi:house`). The default map includes `bootstrap-icons: bi`. When `use_ux_icons` is false (or you don’t use UX Icons), the template can still output a `<span data-icon="...">` for custom styling.

## Collapsible menus

Set **collapsible** on the Menu entity (in the dashboard) to wrap the menu in a block with a toggle button and collapsible content. The template uses Bootstrap 5–compatible markup (`data-bs-toggle="collapse"`, `data-bs-target`, class `collapse` / `collapse show`). Load Bootstrap’s collapse JS, or (2.6.0) enable [`menu_collapse`](#menu_collapse) and include the bundle script `js/menu-collapse.js` instead.

- **collapsible_expanded**: open by default (true) or collapsed (false).
- **nested_collapsible**: when true, each item with children gets a toggle; children are inside a collapse. The branch stays open when the current route is in that branch.

The toggle button uses the menu’s **name** (or code) as label and a span with class `dashboard-menu-toggle-icon` for an optional chevron. Example CSS:

```css
.dashboard-menu-toggle-icon::after { content: "▾"; }
.dashboard-menu-toggle[aria-expanded="false"] .dashboard-menu-toggle-icon::after { content: "▸"; }
```

## Runtime settings (REQ-RUNTIME-004)

Since 2.32.0 `dashboard.pagination.per_page` can be served by one port, `Nowo\DashboardMenuBundle\Settings\DashboardMenuConfigProviderInterface::current(): DashboardMenuConfig`. The consumer (`MenuDashboardController`) asks it on every request, never when the container is built, so a value saved in the database applies to the next request without a cache clear or a worker restart (FrankenPHP worker mode, no kernel reset). `DashboardMenuConfig` validates every value: a provider is never trusted. The same list is exposed in code as `DashboardMenuSettings::SETTINGS` / `settings()`, and `DashboardMenuSettings::runtimeKeys()` lists the keys the port serves; a test keeps the table below in step with the configuration tree (every key is listed).

**Classification (REQ-RUNTIME-004 rule 6).** Only a plain display or business value is DB-capable: `per_page` (menus per page in the menu dashboard list). Everything else is env-only, read when the container is built and never from the database: resource limits, timeouts, rate limits and batch sizes; security controls (access, tenancy, encryption, data integrity or deletion); compile-time wiring (whether a service, listener, route, mapping or class exists, which class or service is used); and the UI values (labels, classes, templates, icons, locales), kept env-only for now. The bundle owns no secret that a database could hold.

### Served by the port (may come from the database)

| Key | Type and range | Default | Secret | Env-only | An invalid value |
| --- | --- | --- | --- | --- | --- |
| `per_page` (Instance Settings field of the `dashboard_menu` section; configuration `dashboard.pagination.per_page`) | int, 1..500 | the configured value | no | no | clamped (a stored `0` becomes `1`, so a stored value can never switch pagination off); a stored non-integer means no override |

An empty field keeps the configured value. A stored value replaces `dashboard.pagination.per_page` on every request; a configured `0` or a disabled pagination is never re-enabled or disabled by it where that is a separate env-only switch.

### Every setting

`Env-only` = read when the container is built, never from the database.

| Key | Type | Default | Secret | Env-only | Class and why |
| --- | --- | --- | --- | --- | --- |
| `api.enabled` | bool | `true` | no | yes | security control (access, tenancy, encryption, data integrity or deletion) |
| `api.path_prefix` | string | `/api/menu` | no | yes | compile-time wiring: whether a service, listener, route, mapping or class exists, or which one |
| `area_access_checker` | string | - | no | yes | security control (access, tenancy, encryption, data integrity or deletion) |
| `area_default` | string | - | no | yes | compile-time wiring: whether a service, listener, route, mapping or class exists, or which one |
| `area_fallback_when_denied` | bool | `false` | no | yes | security control (access, tenancy, encryption, data integrity or deletion) |
| `area_locale_pattern` | string | `/^[a-z]{2}(?:[_-][A-Za-z]{2})?$/D` | no | yes | compile-time wiring: whether a service, listener, route, mapping or class exists, or which one |
| `areas.*.current_routes.*` | list | `[]` | no | yes | compile-time wiring: whether a service, listener, route, mapping or class exists, or which one |
| `areas.*.exclude_route_prefixes` | list | `[]` | no | yes | compile-time wiring: whether a service, listener, route, mapping or class exists, or which one |
| `areas.*.home_route` | string | - | no | yes | compile-time wiring: whether a service, listener, route, mapping or class exists, or which one |
| `areas.*.icon` | string | - | no | yes | UI value kept env-only for now (owner question) |
| `areas.*.label` | string | - | no | yes | UI value kept env-only for now (owner question) |
| `areas.*.menu` | string | - | no | yes | compile-time wiring: whether a service, listener, route, mapping or class exists, or which one |
| `areas.*.path_prefixes` | list | `[]` | no | yes | compile-time wiring: whether a service, listener, route, mapping or class exists, or which one |
| `areas.*.roles` | list | `[]` | no | yes | security control (access, tenancy, encryption, data integrity or deletion) |
| `areas.*.route_prefixes` | list | `[]` | no | yes | compile-time wiring: whether a service, listener, route, mapping or class exists, or which one |
| `cache.pool` | string | `cache.app` | no | yes | compile-time wiring: whether a service, listener, route, mapping or class exists, or which one |
| `cache.ttl` | int | `60` | no | yes | resource limit / timeout / rate limit / batch size |
| `conflict_response.retry_after` | string | - | no | yes | resource limit / timeout / rate limit / batch size |
| `conflict_response.status` | string | - | no | yes | security control (access, tenancy, encryption, data integrity or deletion) |
| `current_routes.*` | list | `[]` | no | yes | compile-time wiring: whether a service, listener, route, mapping or class exists, or which one |
| `dashboard.autocomplete_bootstrap` | bool | `true` | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.css_class_options.branch_expanded` | list | `["active-branch", "active-branch-has-children", ""]` | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.css_class_options.children` | list | `["nav flex-column ms-2", "nav flex-column", "dropdown-menu"]` | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.css_class_options.collapsed` | list | `["collapsed", ""]` | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.css_class_options.current` | list | `["active", ""]` | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.css_class_options.divider` | list | `["menu-divider", ""]` | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.css_class_options.expanded` | list | `["expanded", ""]` | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.css_class_options.has_children` | list | `["dropdown", "has-children", ""]` | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.css_class_options.item` | list | `["nav-item", "dropdown-item", ""]` | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.css_class_options.link` | list | `["nav-link", "dropdown-item", "nav-link link-secondary"]` | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.css_class_options.menu` | list | `["nav flex-column", "nav flex-row", "dropdown-menu dropdown-menu-end", "nav flex-wrap gap-1"]` | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.css_class_options.section` | list | `["menu-section", "navigation-header", ""]` | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.css_class_options.section_child_item` | list | `["nav-item ms-0", "nav-item", ""]` | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.css_class_options.section_child_link` | list | `["nav-link d-flex align-items-center ps-0", "nav-link py-0 d-flex align-items-center menu-title text-truncate ps-0", "nav-link", ""]` | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.css_class_options.section_children` | list | `["nav flex-column list-unstyled ps-0", "nav flex-column ms-2", "nav flex-column", ""]` | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.css_class_options.section_label` | list | `["menu-section-label", ""]` | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.css_class_options.span` | list | `["d-flex align-items-center flex-nowrap", ""]` | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.css_framework` | string | `bootstrap5` | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.enabled` | bool | - | no | yes | security control (access, tenancy, encryption, data integrity or deletion) |
| `dashboard.group_children_marker` | enum | `none` | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.group_classes.chevron` | string | `menu-group-chevron` | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.group_classes.dot` | string | `menu-group-dot` | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.group_classes.label` | string | `menu-group-label` | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.group_classes.toggle` | string | `menu-group-toggle` | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.icon_selector_script_url` | string | - | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.icon_set` | string | `bootstrap-icons` | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.icon_size` | string | `1em` | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.id_options` | list | `[]` | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.import_export_rate_limit.enabled` | bool | `true` | no | yes | resource limit / timeout / rate limit / batch size |
| `dashboard.import_export_rate_limit.interval` | int | `60` | no | yes | resource limit / timeout / rate limit / batch size |
| `dashboard.import_export_rate_limit.limit` | int | `10` | no | yes | resource limit / timeout / rate limit / batch size |
| `dashboard.import_max_bytes` | int | `2097152` | no | yes | resource limit / timeout / rate limit / batch size |
| `dashboard.item_span_active` | bool | `false` | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.layout_template` | string | - | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.modals.copy` | string | `normal` | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.modals.delete` | string | `normal` | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.modals.item_form` | string | `lg` | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.modals.menu_form` | string | `normal` | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.nested_group_display` | enum | `collapsible` | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.pagination.enabled` | bool | `true` | no | yes | resource limit / timeout / rate limit / batch size |
| `dashboard.pagination.per_page` | int | `20` | no | **no** | display / business value (DB-capable) (DB-capable) |
| `dashboard.path_prefix` | string | - | no | yes | compile-time wiring: whether a service, listener, route, mapping or class exists, or which one |
| `dashboard.permission_key_choices` | list | `[]` | no | yes | security control (access, tenancy, encryption, data integrity or deletion) |
| `dashboard.position_step` | int | `100` | no | yes | resource limit / timeout / rate limit / batch size |
| `dashboard.required_role` | string | - | no | yes | security control (access, tenancy, encryption, data integrity or deletion) |
| `dashboard.route_name_exclude_patterns` | list | `[]` | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.stimulus_script_url` | string | - | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.toggle_icon` | string | - | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.ui.actions_column` | enum | `first` | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.ui.classes.badge` | string | - | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.ui.classes.badge_base` | string | - | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.ui.classes.badge_non_unanimous` | string | - | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.ui.classes.badge_type` | string | - | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.ui.classes.badge_unanimous` | string | - | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.ui.classes.button_danger` | string | - | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.ui.classes.button_ghost` | string | - | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.ui.classes.button_link` | string | - | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.ui.classes.button_primary` | string | - | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.ui.classes.button_secondary` | string | - | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.ui.classes.button_small` | string | - | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.ui.classes.empty` | string | - | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.ui.classes.empty_action` | string | - | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.ui.classes.info_panel` | string | - | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.ui.classes.inline_form` | string | - | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.ui.classes.list` | string | - | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.ui.classes.list_item` | string | - | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.ui.classes.modal_actions` | string | - | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.ui.classes.modal_content` | string | - | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.ui.classes.modal_form` | string | - | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.ui.classes.modal_loading` | string | - | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.ui.classes.modal_message` | string | - | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.ui.classes.modal_section` | string | - | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.ui.classes.muted` | string | - | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.ui.classes.page_header` | string | - | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.ui.classes.row_action` | string | - | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.ui.classes.row_action_danger` | string | - | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.ui.classes.row_action_disabled` | string | - | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.ui.classes.row_actions` | string | - | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.ui.classes.search_form` | string | - | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.ui.classes.search_input` | string | - | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.ui.classes.sortable_body` | string | - | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.ui.classes.sortable_header` | string | - | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.ui.classes.sortable_panel` | string | - | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.ui.classes.table` | string | - | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.ui.classes.table_header_row` | string | - | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.ui.classes.table_row` | string | - | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.ui.classes.table_wrap` | string | - | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.ui.classes.toolbar` | string | - | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.ui.form_themes` | list | `[]` | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.ui.header_action_variants` | list | `[]` | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.ui.header_actions_in_layout` | bool | `false` | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.ui.include_ui_kit_css` | bool | `true` | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.ui.index_view` | enum | `list` | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.ui.partials.modal` | string | `@NowoDashboardMenuBundle/dashboard/_modal.html.twig` | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.ui.partials.pagination` | string | `@NowoDashboardMenuBundle/dashboard/_pagination.html.twig` | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.ui.partials.row_action_inner` | string | `@NowoDashboardMenuBundle/dashboard/_row_action_inner.html.twig` | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.ui.region_attribute` | string | - | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.ui.row_action_display` | enum | - | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.ui.templates.copy_menu_partial` | string | `@NowoDashboardMenuBundle/dashboard/_copy_menu_partial.html.twig` | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.ui.templates.import_partial` | string | `@NowoDashboardMenuBundle/dashboard/_import_partial.html.twig` | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.ui.templates.index` | string | `@NowoDashboardMenuBundle/dashboard/index.html.twig` | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.ui.templates.item_form_partial` | string | `@NowoDashboardMenuBundle/dashboard/_item_form_partial.html.twig` | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.ui.templates.menu_form_partial` | string | `@NowoDashboardMenuBundle/dashboard/_menu_form_partial.html.twig` | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.ui.templates.modals` | string | `@NowoDashboardMenuBundle/dashboard/_menu_dashboard_modals.html.twig` | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.ui.templates.show` | string | `@NowoDashboardMenuBundle/dashboard/show.html.twig` | no | yes | UI value kept env-only for now (owner question) |
| `dashboard.ui.templates.show_items_reorder` | string | `@NowoDashboardMenuBundle/dashboard/show_items_reorder.html.twig` | no | yes | UI value kept env-only for now (owner question) |
| `default_locale` | string | - | no | yes | UI value kept env-only for now (owner question) |
| `doctrine.connection` | string | `default` | no | yes | compile-time wiring: whether a service, listener, route, mapping or class exists, or which one |
| `doctrine.entity_manager` | string | - | no | yes | compile-time wiring: whether a service, listener, route, mapping or class exists, or which one |
| `doctrine.table_prefix` | string | `''` | no | yes | compile-time wiring: whether a service, listener, route, mapping or class exists, or which one |
| `hub.cards.*.badge` | string | - | no | yes | UI value kept env-only for now (owner question) |
| `hub.cards.*.intro` | string | - | no | yes | UI value kept env-only for now (owner question) |
| `hub.cards.*.testid` | string | - | no | yes | UI value kept env-only for now (owner question) |
| `hub.cards.*.tour` | string | - | no | yes | UI value kept env-only for now (owner question) |
| `hub.exclude_routes` | list | `[]` | no | yes | UI value kept env-only for now (owner question) |
| `hub.testid_prefix` | string | `dashboard-menu-hub-` | no | yes | UI value kept env-only for now (owner question) |
| `icon_library_prefix_map` | list | `{"bootstrap-icons": "bi"}` | no | yes | UI value kept env-only for now (owner question) |
| `locales` | string | `[]` | no | yes | UI value kept env-only for now (owner question) |
| `menu_collapse.enabled` | bool | `false` | no | yes | UI value kept env-only for now (owner question) |
| `menu_collapse.mode` | enum | `auto` | no | yes | UI value kept env-only for now (owner question) |
| `menu_collapse.nested_default` | enum | `expanded` | no | yes | UI value kept env-only for now (owner question) |
| `menu_collapse.storage_key` | string | `nowo.dashboardMenu.navCollapse` | no | yes | UI value kept env-only for now (owner question) |
| `menu_layout.*.footer.*.id` | int | - | no | yes | UI value kept env-only for now (owner question) |
| `menu_layout.*.footer.*.label` | string | - | no | yes | UI value kept env-only for now (owner question) |
| `menu_layout.*.footer.*.route` | string | - | no | yes | UI value kept env-only for now (owner question) |
| `menu_layout.*.sections.*.collapsed` | bool | `false` | no | yes | UI value kept env-only for now (owner question) |
| `menu_layout.*.sections.*.collapsible` | bool | `true` | no | yes | UI value kept env-only for now (owner question) |
| `menu_layout.*.sections.*.id` | int | - | no | yes | UI value kept env-only for now (owner question) |
| `menu_layout.*.sections.*.label` | string | - | no | yes | UI value kept env-only for now (owner question) |
| `menu_layout.*.sections.*.route` | string | - | no | yes | UI value kept env-only for now (owner question) |
| `menu_layout.*.storage_key` | string | `nowo.dashboardMenu.sectionCollapse` | no | yes | UI value kept env-only for now (owner question) |
| `menu_link_resolver_choices` | list | `[]` | no | yes | compile-time wiring: whether a service, listener, route, mapping or class exists, or which one |
| `permission_checker_choices` | list | `[]` | no | yes | security control (access, tenancy, encryption, data integrity or deletion) |
| `project` | string | - | no | yes | compile-time wiring: whether a service, listener, route, mapping or class exists, or which one |
| `security.access_checker` | string | - | no | yes | security control (access, tenancy, encryption, data integrity or deletion) |
| `security.access_roles` | list | `["ROLE_ADMIN"]` | no | yes | security control (access, tenancy, encryption, data integrity or deletion) |
| `security.allow_unauthenticated` | bool | `false` | no | yes | security control (access, tenancy, encryption, data integrity or deletion) |
| `strict_permission_checker` | bool | `false` | no | yes | security control (access, tenancy, encryption, data integrity or deletion) |
| `web_ui.enabled` | bool | `false` | no | yes | compile-time wiring: whether a service, listener, route, mapping or class exists, or which one |
| `web_ui.header_actions` | enum | `buttons` | no | yes | UI value kept env-only for now (owner question) |
| `web_ui.index.intro` | string | - | no | yes | UI value kept env-only for now (owner question) |
| `web_ui.index.intro_domain` | string | `NowoDashboardMenuBundle` | no | yes | UI value kept env-only for now (owner question) |
| `web_ui.layout_template` | string | - | no | yes | UI value kept env-only for now (owner question) |
| `web_ui.path_prefix` | string | `/admin/menus` | no | yes | compile-time wiring: whether a service, listener, route, mapping or class exists, or which one |
| `web_ui.templates` | list | `[]` | no | yes | UI value kept env-only for now (owner question) |
| `runtime_settings.source` | enum | `config` | no | yes | compile-time wiring: whether a service, listener, route, mapping or class exists, or which one |

### Serving it from the database

- **Do nothing**: the configuration serves the value, exactly as before.
- **Instance Settings** (`nowo-tech/instance-settings-bundle` `^1.25` installed and enabled):

  ```yaml
  nowo_dashboard_menu:
      runtime_settings:
          source: instance_settings
  ```

  The `dashboard_menu` section appears in the settings admin (translated). A field left empty keeps the configured value; a stored value outside 1..500 is clamped and a non-integer is ignored; a store that cannot be read falls back to the configuration (the warning carries the exception class only). Without the bundle the build fails.
- **Your own store**: alias the port to your service (no other override is needed):

  ```yaml
  services:
      Nowo\DashboardMenuBundle\Settings\DashboardMenuConfigProviderInterface: '@App\Settings\DbDashboardMenuConfigProvider'
  ```

  Return a `DashboardMenuConfig`; it validates the values again. Keep the implementation worker-safe: no memo across requests, or reset it on `kernel.reset`.
