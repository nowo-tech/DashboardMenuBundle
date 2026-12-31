# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## Table of contents

- [[Unreleased]](#unreleased)
- [[2.32.1] - 2026-12-31](#2321---2026-12-31)
- [[2.32.0] - 2026-12-15](#2320---2026-12-15)
- [[2.31.2] - 2026-12-13](#2312---2026-12-13)
- [[2.31.1] - 2026-11-26](#2311---2026-11-26)
- [[2.31.0] - 2026-11-23](#2310---2026-11-23)
- [[2.30.0] - 2026-11-23](#2300---2026-11-23)
- [[2.29.2] - 2026-11-22](#2292---2026-11-22)
- [[2.29.1] - 2026-11-22](#2291---2026-11-22)
- [[2.29.0] - 2026-11-22](#2290---2026-11-22)
- [[2.28.1] - 2026-11-22](#2281---2026-11-22)
- [[2.28.0] - 2026-11-22](#2280---2026-11-22)
- [[2.27.0] - 2026-11-22](#2270---2026-11-22)
- [[2.26.0] - 2026-11-21](#2260---2026-11-21)
- [[2.25.0] - 2026-11-21](#2250---2026-11-21)
- [[2.24.1] - 2026-11-20](#2241---2026-11-20)
- [[2.24.0] - 2026-11-20](#2240---2026-11-20)
- [[2.23.0] - 2026-11-18](#2230---2026-11-18)
- [[2.22.2] - 2026-11-17](#2222---2026-11-17)
- [[2.22.1] - 2026-11-15](#2221---2026-11-15)
- [[2.22.0] - 2026-11-15](#2220---2026-11-15)
- [[2.21.1] - 2026-11-13](#2211---2026-11-13)
- [[2.21.0] - 2026-11-12](#2210---2026-11-12)
- [[2.20.0] - 2026-11-12](#2200---2026-11-12)
- [[2.19.0] - 2026-11-11](#2190---2026-11-11)
- [[2.18.0] - 2026-11-11](#2180---2026-11-11)
- [[2.17.0] - 2026-11-10](#2170---2026-11-10)
- [[2.16.0] - 2026-11-01](#2160---2026-11-01)
- [[2.15.0] - 2026-10-31](#2150---2026-10-31)
- [[2.14.2] - 2026-10-31](#2142---2026-10-31)
- [[2.14.1] - 2026-10-30](#2141---2026-10-30)
- [[2.14.0] - 2026-10-30](#2140---2026-10-30)
- [[2.13.1] - 2026-10-28](#2131---2026-10-28)
- [[2.13.0] - 2026-10-28](#2130---2026-10-28)
- [[2.12.0] - 2026-10-26](#2120---2026-10-26)
- [[2.11.2] - 2026-10-26](#2112---2026-10-26)
- [[2.11.1] - 2026-10-24](#2111---2026-10-24)
- [[2.11.0] - 2026-10-22](#2110---2026-10-22)
- [[2.10.0] - 2026-10-21](#2100---2026-10-21)
- [[2.9.3] - 2026-10-20](#293---2026-10-20)
- [[2.9.2] - 2026-10-20](#292---2026-10-20)
- [[2.9.1] - 2026-10-20](#291---2026-10-20)
- [[2.9.0] - 2026-10-19](#290---2026-10-19)
- [[2.8.1] - 2026-10-18](#281---2026-10-18)
- [[2.8.0] - 2026-10-18](#280---2026-10-18)
- [[2.7.0] - 2026-10-18](#270---2026-10-18)
- [[2.6.0] - 2026-10-13](#260---2026-10-13)
- [[2.5.1] - 2026-10-13](#251---2026-10-13)
- [[2.5.0] - 2026-10-13](#250---2026-10-13)
- [[2.4.1] - 2026-10-13](#241---2026-10-13)
- [[2.4.0] - 2026-10-13](#240---2026-10-13)
- [[2.3.2] - 2026-10-13](#232---2026-10-13)
- [[2.3.1] - 2026-10-13](#231---2026-10-13)
- [[2.3.0] - 2026-10-13](#230---2026-10-13)
- [[2.2.4] - 2026-10-10](#224---2026-10-10)
- [[2.2.3] - 2026-10-09](#223---2026-10-09)
- [[2.2.2] - 2026-10-09](#222---2026-10-09)
- [[2.2.1] - 2026-10-09](#221---2026-10-09)
- [[2.2.0] - 2026-10-07](#220---2026-10-07)
- [[2.1.14] - 2026-09-27](#2114---2026-09-27)
- [[2.1.13] - 2026-09-24](#2113---2026-09-24)
- [[2.1.12] - 2026-09-21](#2112---2026-09-21)
- [[2.1.11] - 2026-09-17](#2111---2026-09-17)
- [[2.1.10] - 2026-08-25](#2110---2026-08-25)
- [[2.1.9] - 2026-08-24](#219---2026-08-24)
- [[2.1.8] - 2026-08-20](#218---2026-08-20)
- [[2.1.7] - 2026-08-20](#217---2026-08-20)
- [[2.1.6] - 2026-08-19](#216---2026-08-19)
- [[2.1.5] - 2026-08-19](#215---2026-08-19)
- [[2.1.4] - 2026-08-19](#214---2026-08-19)
- [[2.1.2] - 2026-08-18](#212---2026-08-18)
- [[2.1.1] - 2026-08-10](#211---2026-08-10)
- [[2.1.0] - 2026-08-10](#210---2026-08-10)
- [[2.0.1] - 2026-08-04](#201---2026-08-04)
- [[2.0.0] - 2026-08-04](#200---2026-08-04)
- [[1.0.5] - 2026-08-01](#105---2026-08-01)
- [[1.0.4] - 2026-07-30](#104---2026-07-30)
- [[1.0.3] - 2026-07-30](#103---2026-07-30)
- [[1.0.2] - 2026-07-29](#102---2026-07-29)
- [[1.0.1] - 2026-07-29](#101---2026-07-29)
- [[1.0.0] - 2026-07-29](#100---2026-07-29)
- [[0.3.50] - 2026-07-29](#0350---2026-07-29)
- [[0.3.49] - 2026-07-29](#0349---2026-07-29)
- [[0.3.48] - 2026-07-29](#0348---2026-07-29)
- [[0.3.47] - 2026-07-24](#0347---2026-07-24)
- [[0.3.46] - 2026-07-22](#0346---2026-07-22)
- [[0.3.45] - 2026-07-20](#0345---2026-07-20)
- [[0.3.44] - 2026-07-20](#0344---2026-07-20)
- [[0.3.43] - 2026-07-14](#0343---2026-07-14)
- [[0.3.42] - 2026-07-09](#0342---2026-07-09)
- [[0.3.41] - 2026-07-09](#0341---2026-07-09)
- [[0.3.40] - 2026-04-15](#0340---2026-04-15)
- [[0.3.39] - 2026-04-13](#0339---2026-04-13)
- [[0.3.38] - 2026-04-07](#0338---2026-04-07)
- [[0.3.37] - 2026-04-06](#0337---2026-04-06)
- [[0.3.36] - 2026-04-01](#0336---2026-04-01)
- [[0.3.35] - 2026-04-01](#0335---2026-04-01)
- [[0.3.34] - 2026-03-31](#0334---2026-03-31)
- [[0.3.33] - 2026-03-24](#0333---2026-03-24)
- [[0.3.32] - 2026-03-24](#0332---2026-03-24)
- [[0.3.31] - 2026-03-24](#0331---2026-03-24)
- [[0.3.30] - 2026-03-24](#0330---2026-03-24)
- [[0.3.29] - 2026-03-23](#0329---2026-03-23)
- [[0.3.28] - 2026-03-23](#0328---2026-03-23)
- [[0.3.27] - 2026-03-23](#0327---2026-03-23)
- [[0.3.26] - 2026-03-23](#0326---2026-03-23)
- [[0.3.25] - 2026-03-20](#0325---2026-03-20)
- [[0.3.24] - 2026-03-20](#0324---2026-03-20)
- [[0.3.23] - 2026-03-20](#0323---2026-03-20)
- [[0.3.22] - 2026-03-20](#0322---2026-03-20)
- [[0.3.21] - 2026-03-20](#0321---2026-03-20)
- [[0.3.20] - 2026-03-20](#0320---2026-03-20)
- [[0.3.19] - 2026-03-20](#0319---2026-03-20)
- [[0.3.18] - 2026-03-20](#0318---2026-03-20)
- [[0.3.17] - 2026-03-19](#0317---2026-03-19)
- [[0.3.16] - 2026-03-20](#0316---2026-03-20)
- [[0.3.15] - 2026-03-16](#0315---2026-03-16)
- [[0.3.13] - 2026-03-18](#0313---2026-03-18)
- [[0.3.12] - 2026-03-18](#0312---2026-03-18)
- [[0.3.11] - 2026-03-18](#0311---2026-03-18)
- [[0.3.10] - 2026-03-18](#0310---2026-03-18)
- [[0.3.9] - 2026-03-19](#039---2026-03-19)
- [[0.3.8] - 2026-03-18](#038---2026-03-18)
- [[0.3.7] - 2026-03-18](#037---2026-03-18)
- [[0.3.6] - 2026-03-18](#036---2026-03-18)
- [[0.3.5] - 2026-03-18](#035---2026-03-18)
- [[0.3.4] - 2026-03-18](#034---2026-03-18)
- [[0.3.3] - 2026-03-17](#033---2026-03-17)
- [[0.3.2] - 2026-03-17](#032---2026-03-17)
- [[0.3.1] - 2026-03-17](#031---2026-03-17)
- [[0.3.0] - 2026-03-17](#030---2026-03-17)
- [[0.2.0] - 2026-03-18](#020---2026-03-18)
- [[0.1.0] - 2026-03-17](#010---2026-03-17)
- [[0.0.1] - 2026-03-10](#001---2026-03-10)

## [Unreleased]

## [2.32.1] - 2026-12-31

### Fixed

- **`security.allow_unauthenticated` takes a literal value.** It is read while the container is built, so the value of an
  environment variable (`%env(bool:NAME)%`) was not taken into account. The build now stops with a message that names the
  option. A literal, or a `%parameter%` that holds a literal, works as before. See [UPGRADING](UPGRADING.md#to-2321).
- **`web_ui.enabled` (and its alias `dashboard.enabled`) takes a literal value** for the same reason: with an
  environment variable the pages were always on. The build now stops with a message that names the option.
- **`strict_permission_checker` given as an environment variable** follows it at run time. Before, it counted as `true` or the
  build stopped.

## [2.32.0] - 2026-12-15

### Added

- Runtime settings through a provider port (REQ-RUNTIME-004): `Nowo\DashboardMenuBundle\Settings\DashboardMenuConfigProviderInterface::current(): DashboardMenuConfig` serves `dashboard.pagination.per_page`. `MenuDashboardController` asks it on every request, so a value saved in the database applies to the next request without a cache clear or a worker restart. `DashboardMenuConfig` clamps the value to 1..500 (a stored `0` becomes `1`) and ignores a value that is not an integer.
- `ConfiguredDashboardMenuConfigProvider` (default: no override, the configuration, the 2.31 behaviour) and, with the new env-only `runtime_settings.source: instance_settings`, `InstanceSettingsDashboardMenuConfigProvider` and the `dashboard_menu` Instance Settings section (all 31 locales). A host can alias the port to its own provider instead.
- `DashboardMenuSettings::SETTINGS` / `settings()` / `runtimeKeys()`: every configuration key with its type, default, secret flag, env-only flag and class; docs/CONFIGURATION.md has the full table. Classification: resource limits, rate limits, security controls, wiring and every UI value stay env-only.
- `conflict` with `nowo-tech/instance-settings-bundle` < 1.25 and a `suggest` entry for it.
- The consumer takes an optional trailing `?DashboardMenuConfigProviderInterface $settings` constructor argument; without it the configured value applies as before (no BC break).

### Changed

- Dependency updates (2026-12) and the code/test fixes the new tool versions require; no runtime change.

## [2.31.2] - 2026-12-13

### Changed

- PHP 8.6: `composer.json` allows PHP below 8.7 (was below 8.6). CI adds a forward-compatibility workflow with a
  PHP 8.6 cell and a Symfony 8.2 cell (stable Symfony 8.2.0).
- PHP 8.6: the dashboard's previous / next item map no longer uses null as an array offset (deprecated in PHP 8.6).
- Demo: Symfony 8.2.

## [2.31.1] - 2026-11-26

### Fixed

- The `📦 [name] script loaded` console banner now prints once per page, even when the script is loaded twice: per-name once-guard (a `Set` on `globalThis`) in `logger.ts`, with a Vitest test and rebuilt assets (REQ-ASSETS-005).

## [2.31.0] - 2026-11-23

### Changed

- **Console**: the script-loaded line of `dashboard.js` and `stimulus-live.js` now reads `📦 [dashboard-menu] script loaded, build: 2026-11-23 14:05 UTC`: a readable UTC build time instead of the opaque source hash. The time comes from the committed `build-info.json` (`{sourceHash, builtAt}`): the source hash stays the change detector, `builtAt` is reused while the sources are unchanged and renewed only when they change, so rebuilding unchanged sources never rewrites the committed assets (no wall-clock stamp, no git date).

- Igor 0.11: the `$_SERVER` environment fallback of `GoogleSyncTranslationsCommand` (a console command reading `GOOGLE_TRANSLATE_API_KEY`) is annotated `@igor-ignore` with the reason. No behaviour change.

### Added

- **Console**: quiet switch for the script-loaded line: `<html data-nowo-console="quiet">` or `globalThis.NOWO_CONSOLE = 'quiet'` prints nothing. The default is unchanged.

## [2.30.0] - 2026-11-23

### Changed

- Lazy dialogs (symfony-beacon rule 2026-11-23, "every dialog loads its content on demand"): the menu detail no longer prints one confirm `<dialog>` (title, message, POST form + CSRF) per item row. The items table prints ONE shared confirm dialog (UiKit 2.68 `confirm_shared`, id `nowo-dashboard-menu-item-confirm`) filled from the row's Delete toggle when it opens; each row keeps its own hidden POST form, target and CSRF token. The menus list follows through the new bundle `table` partial `@NowoDashboardMenuBundle/ui/_table.html.twig` (`DashboardWebUi::TABLE_PARTIAL`, prepended as `nowo_ui_kit.theme.bundles.NowoDashboardMenuBundle.partials.table`; it extends the host / kit `table` partial with `confirm_shared` on, a host value wins). Menu detail with 50 items: 53 dialogs → 4 (the three empty form dialog shells + the shared confirm), 444,801 → 391,762 bytes. CSRF, access checks and the REQ-RUNTIME-003 behaviour are unchanged. Requires `nowo-tech/ui-kit-bundle` `^2.68`.
- Dialog fragments use the UiKit remote dialog request header: `dashboard.js` fetches a form dialog with `X-Nowo-Dialog: 1` (`RemoteDialog::REQUEST_HEADER`) instead of appending `?_modal=1`, and every dashboard page answers `Vary: X-Nowo-Dialog`, so a cache never serves the fragment for the page URL. The header only selects the fragment on `GET`; it is not a security signal.

### Deprecated

- Loading a dashboard dialog fragment with the `?_modal=1` query parameter: it still works in 2.x (the controller triggers a deprecation) and is removed in 3.0. Send `X-Nowo-Dialog: 1` instead.

## [2.29.2] - 2026-11-22

### Fixed

- The copy-menu form showed the raw key `form.copy_menu_type.code.regex_message` instead of text when the code held a character outside letters, digits, `_` and `-`: Symfony translates constraint messages in the `validators` domain, and the text only existed in `NowoDashboardMenuBundle.<locale>.yaml`. It now ships in `validators.<locale>.yaml` for all 31 locales (text unchanged) and is removed from the bundle domain. **Overrides:** a host that overrode `form.copy_menu_type.code.regex_message` in `NowoDashboardMenuBundle.<locale>.yaml` never took effect on this message; put it in `validators.<locale>.yaml`. (The key lost its `validators` catalogue in 0.3.5, when `validators.*` was merged into the bundle domain.)

### Tests

- Regression test: every dotted literal passed as a constraint message in `src/` exists in the `validators` catalogue of every shipped locale, and the copy-menu form renders translated text for a bad code in each locale.

## [2.29.1] - 2026-11-22

### Changed

- **Form actions order follows UiKit again (UiKit 2.66.1, owner decision 2026-11-22):** the full pages (import, new /
  edit menu, new / edit item, copy) and the Live item form on its page (Cancel link) follow UiKit's
  `theme.form_actions_order`: from UiKit 2.66.1 the primary first, then Cancel (the 2.28 order), unless the host sets
  `form_actions_order: cancel_first`. The dialog fragments (`dashboard/_dialog_form_actions.html.twig`) and the Live
  item form in a dialog keep Cancel first (`order: 'cancel_first'`), whatever the option says. Still
  `nowo-tech/ui-kit-bundle` **^2.66**.
- Tests: the page contract test no longer hard-codes Cancel first; a new test checks the full pages in the stub
  theme's configured order and the dialog fragments Cancel first, on UiKit 2.66.0 and 2.66.1.

## [2.29.0] - 2026-11-22

### Changed

- **Form actions order (Beacon UX-017):** every form puts Cancel first, then the primary on the right, like the UiKit
  dialogs. The import, menu, item and copy forms render their actions through the UiKit `form_actions` partial: the
  dialog fragments (`dashboard/_dialog_form_actions.html.twig`) and the Live item form (Cancel link on the page, dialog
  close in a dialog). The full pages (import, new / edit menu, new / edit item, copy) get the order from the UiKit form
  scaffold. Requires `nowo-tech/ui-kit-bundle` **^2.66** (was ^2.60). The page contract test checks the order
  (`formActionsOrderChecked()`).

## [2.28.1] - 2026-11-22

### Fixed

- Translations: `dashboard.edit_menu`, `dashboard.edit_item` and `dashboard.edit` read "Ubah menu", "Ubah item" and "Ubah" (id), `dashboard.root` reads "— Hoofdniveau —" (nl), and `dashboard.position_short` reads "Pos." in de, es, fr, it, nl and pt. A new strict `TranslationCatalogueTest` (also covers `pt_BR`/`zh_CN`/`zh_TW`) fails on a non-en locale missing a key, on a non-en value identical to English (any length, placeholders included; values without letters are skipped) unless allow-listed per locale (brands, units, protocols, loanwords, true cognates), on a non-es value identical to the Spanish one (longer than 12 characters, different from English) unless allow-listed as genuinely shared, and on stale entries in either allow-list.

## [2.28.0] - 2026-11-22

### Added

- `web_ui.header_actions` (`buttons` | `page_actions`, default `buttons`): with `page_actions` the header actions of the menus list, the menu page and the reorder page (New menu, Import, Export, Copy, Edit, Add item…) are UiKit `View\Action` items of the square page-actions menu (the page header uses UiKit's split layout and no action stays a filled primary button), instead of a row of header buttons. The actions keep their kind, target, POST form and dialog opener (the legacy `headerActionVariant` mapping still applies to the variants it sets), and `PageHeader::$actions` is the same list a host compact header reads for its own page-actions menu. With the UiKit compact header and `nowo_ui_kit.header.compact_actions: bar` the option is a no-op for placement: UiKit leaves `header.actions` out of the page and the host fills its top-bar menu from `page.header.actions`, so no second page-actions menu is rendered. Needs UiKit 2.21+ (an older UiKit keeps the buttons). Nothing changes with the default. `Nowo\DashboardMenuBundle\View\HeaderActionsPlacement`, constructor argument `DashboardPages::$headerActions`.

## [2.27.0] - 2026-11-22

### Added

- Sidebar item badges (opt-in): `MenuBadgeProviderInterface::badge(string $itemKey): ?int`, registered with
  `#[AsMenuBadgeProvider(item: 'route_name')]` (autoconfigured) or the `nowo_dashboard_menu.menu_badge_provider` tag with an
  `item` attribute. `menu.html.twig` and `menu_footer.html.twig` render a `<span class="nowo-dashboard-menu__badge">` with
  the hub card `badge_warning` tokens and a translated `aria-label` (`dashboard.badge_pending`, added to all 31 locales)
  after the label of links whose route has a provider; null / 0 / a failure shows nothing. The provider is resolved
  lazily, at most once per item and request (memo on the main request, `ResetInterface`, safe with FrankenPHP worker mode
  and kernel reset off), never for items hidden by permissions or inside a collapsed `menu_layout` section; an exception
  is logged and the badge hidden. Twig function `dashboard_menu_item_badge()`. No provider, no change in the markup.

## [2.26.0] - 2026-11-21

### Added

- Footer slot: `nowo_dashboard_menu.menu_layout.<menu code>.footer` lists top-level items (selected by `route`, `label`
  or `id`; a section moves with its children) that `menu.html.twig` leaves out and the new `menu_footer.html.twig`
  renders in its own `<nav aria-label>` region, so a host can pin them (e.g. "Help") at the bottom of the sidebar
  outside the scrolling sections. Twig helpers `dashboard_menu_main()`, `dashboard_menu_footer()`.
- Per-section collapse: `menu_layout.<menu code>.sections` makes the selected sections collapsible
  (`collapsible`, `collapsed` default state). The header is a `<button aria-expanded aria-controls>`, the panel gets
  `hidden` when collapsed (the configured default is rendered server-side, no layout shift), and the person's choice is
  remembered in `localStorage` (key `menu_layout.<code>.storage_key`, entries `<menu code>:<section id>`, every access
  in try/catch, `""` disables it). A section holding the current item always opens on load. The script is the existing
  `public/js/menu-collapse.js`. New Vitest and PHPUnit coverage; everything is opt-in and the default markup is unchanged.

## [2.25.0] - 2026-11-21

### Added

- Menu render option `toggle_style` (`default` | `kit`, per include in `menuConfig`): `kit` renders the nested
  toggles, the link-row chevrons and a collapsible menu heading with UiKit's tree toggle (`nowo-ui-tree__toggle`,
  `nowo-ui-tree__disclosure`) and marks the panels `nowo-ui-collapse`, so hosts without Bootstrap get styled toggles
  (needs UiKit 2.60 CSS). The default markup is byte-identical. See [USAGE](USAGE.md).

### Changed

- The dashboard no longer loads code from a CDN. With `autocomplete_bootstrap: true` (default, unchanged) `dashboard.js`
  now imports the bundle's own built `js/autocomplete.js` (Symfony UX Autocomplete + Tom Select + Stimulus, pinned and
  bundled, served with `asset('js/autocomplete.js', 'nowo_dashboard_menu')`) instead of esm.sh; the same controller is
  registered under the same identifier, so widgets and events are identical, and a controller the host already
  registered is still never overridden. The default `js/stimulus-live.js` (Stimulus + Live controller) is bundled too
  instead of importing both from esm.sh. Vendored packages and licenses: [THIRD_PARTY](THIRD_PARTY.md).
- Run `assets:install` after upgrading (new file `js/autocomplete.js`); a strict CSP no longer needs esm.sh or jsDelivr.
- The bootstrapped Tom Select stylesheets now come from UiKit's asset package (`css/vendor/tom-select.default.min.css`
  + `css/nowo-ui-tom-select.css`, config island `tomSelectCssUrls`) instead of jsDelivr; absolute or protocol-relative
  URLs are refused.
- Requires `nowo-tech/ui-kit-bundle` `^2.60` (the vendored Tom Select theme, the tree toggle classes).
- Menu detail header: `edit_menu` defaults to the `secondary` variant, so `add_item` is the page's one primary action
  (`dashboard.header_action_variants.edit_menu: primary` restores it).
- Demo: runs inside UiKit's shared demo platform shell (`@NowoUiKit/demo_platform/layout.html.twig`); the home shows
  one rendered menu example at a time in UiKit tabs, with the kit toggles.

## [2.24.1] - 2026-11-20

### Changed

- Requires `nowo-tech/transaction-doctrine` ^1.8.1 (fixes GHSA-9wh3-m3m5-jffx and GHSA-65w2-9r4h-848g).
- Demo: aligned with UiKit (menus rendered with UiKit classes through one `_menu.html.twig` partial; the demo CSS is gone; FormKit `demo` profile).

### Fixed

- Configuration tree split so the bundle compiles on PHP 8.3+ thread stacks of 512 KiB (FrankenPHP Alpine images): `Configuration::getConfigTreeBuilder()` was one fluent chain that needed more than 512 KiB of stack to compile ("Maximum call stack size ... reached during compilation"). It is now built by one private method per section, with the same builder calls in the same order, so the tree, its defaults, validation and reference dumps are unchanged. A test compiles the sources and builds the tree under a 512 KiB stack.

## [2.24.0] - 2026-11-20

### Fixed

- **Moving an item to another parent with the config (gear) section lost the form's changes** (2.23.0 only; the write unit arrived in 2.23). The unit computes the change sets of the bound entities when it begins, and Doctrine keeps only the latest one, so the position the unit then appended to the new sibling group replaced the form's own changes: the new parent and the other fields of the section were not stored (only the position was). `item_edit` now calls `UnitOfWork::recomputeSingleEntityChangeSet()` right after setting the position, which merges it into the form's change set. Moves by drag and drop, move up / down, the import and every other write of the bundle were checked and are not affected: they only change entities inside the unit, after the first computation (nothing was bound before it), or bind before the unit and change nothing in it.
- **A form posted twice no longer creates two items** (REQ-RUNTIME-003 rule 4). The new-item form (dashboard, and the Live form for a new item) carries a one-time `_submit_token`; the item stores it in the unique `submit_token`. Inside the write unit, after the menu lock, a token already stored answers "Item already created" (a flash, nothing added), and a unique violation of the same key (a race the check cannot see) gets the same answer. No conflict code: it is a domain answer.
- **Field edits are no longer last-save-wins.** `dashboard_menu` and `dashboard_menu_item` get an `edit_version`. The edit forms (menu, item, and the Live item form) carry the version they were built from (`_base_version`, a LiveProp in the Live form), and the save compares it, inside the write unit with the row locked, to the stored version read from the database. A different one means another admin saved meanwhile: nothing is saved, the unsaved entity is dropped from the manager, the admin sees "changed by someone else" and the menu page shows the stored state (a domain answer, no `CONFLICT_*` code). Every change of an item's parent or position (drag and drop, move up / down, re-index, a move by edit) bumps the item's version too, so a form older than a tree write (the config form posts the parent, the icon form the position) cannot write the old value back; the import "replace" bumps the menu's. One version per row: saves of different sections of the same row by two admins are not merged, the second is refused as stale.
- The version is bumped together with the form's own changes, before the write unit starts: the unit computes the managed entities' change sets when it begins, and a change made after that would replace them.

### Added

- `Concurrency\EditVersion` (posted-version and token parsing, the stale check) and `Concurrency\StaleEditException`; `MenuRepository::storedEditVersion()`, `MenuItemRepository::storedEditVersion()` (read under `PESSIMISTIC_WRITE`) and `MenuItemRepository::submitTokenExists()`.
- Schema (see UPGRADING): `dashboard_menu.edit_version`, `dashboard_menu_item.edit_version`, `dashboard_menu_item.submit_token` with the unique index `uniq_menu_item_submit_token`; `nowo_dashboard_menu:generate-migration --update` adds them; the demo gets a migration.

### Tests

- `tests/Integration/Database/DatabaseConcurrencyTest.php` (group `database`, MySQL, MariaDB, PostgreSQL, two connections): a double submit of the new-item form while the first holds the menu (409 `CONFLICT_001`, then one item), a stale item edit and a stale menu edit (the other admin's save stays, a form read afterwards saves).

## [2.23.0] - 2026-11-18

### Added

- **Concurrency (REQ-RUNTIME-003):** every dashboard action, the Live item form save and every import run as ONE
  write unit (`Concurrency\DashboardMenuTransaction`, on `nowo-tech/transaction-doctrine` ^1.6, now a dependency):
  one transaction, flushed before the commit, nesting level repaired after a failure. See
  [CONCURRENCY.md](CONCURRENCY.md).
- Lock conflicts (deadlock, lock wait timeout, serialization failure) on the dashboard routes and the Live item form
  answer **409** with `X-Conflict-Code: CONFLICT_001` and `Retry-After` when nothing was committed, or
  `CONFLICT_002` without `Retry-After` when part of the request already was (transaction-doctrine's request watermark,
  `ConflictCode::forRequest()`). New option `conflict_response.status` (409 or 503) / `conflict_response.retry_after`;
  unset, they follow transaction-doctrine's `conflict_response` when that bundle is registered.
- `MenuRepository::lockForWrite()` (menu row `SELECT … FOR UPDATE`) and `MenuItemRepository::findAllForMenuForUpdate()`.
- `MenuImporter::CONCURRENT_CREATE_ERROR`, `MenuTreeCacheInvalidator::invalidatePendingAfterCommit()`.
- CI job **Databases (MySQL 8.4, MariaDB 11.4, PostgreSQL 16)** on DBAL 4 and DBAL 3: two-connection race tests
  (`tests/Integration/Database`, group `database`).
- `docs/CONCURRENCY.md`: write paths, codes, host options, residual risks.

### Changed

- Every write to a menu's item tree (append, move, reorder, re-index, delete, import replace) takes the menu row lock
  first, and the appended position (`MAX(position) + 1`) is read under it.
- On the host's entity manager, a dashboard write refuses to start with a `LogicException` when the manager has pending
  changes on entities that are not menu entities (they would otherwise be flushed inside the menu transaction).

### Fixed

- Import "replace" removed the old items and flushed before re-inserting the tree: a failure in between left the menu
  emptied or half imported. The whole import is now one transaction, and the replaced menu is locked first.
- Item create / edit / copy flushed several times without a transaction: a failure between the flushes left a
  half-saved state.
- Two concurrent appends to one sibling group could read the same `MAX(position)` and get the same position.
- A concurrent create of the same menu code and context answered a 500 (unique violation): it now answers the same
  form error as the pre-check (or the import error), with no conflict code.
- The menu tree cache could keep the old tree after a write: a reader between the flush and the commit cached it under
  the new version. The version is bumped again after the commit.
- A lock conflict on a dashboard write answered a 500.
- `MenuCacheInvalidationSubscriber` was never registered as a service (since 0.3.43): menu writes did not bump the tree
  cache version (the old tree was served until the cache TTL) and did not clear the code lookup memo of the request.
  It is now registered (every connection).

## [2.22.2] - 2026-11-17

### Added

- Vitest DOM tests for `dashboard.ts`, `stimulus-live.ts` and `menu-collapse-boot.ts`, a `frontend-tests` CI job and per-file coverage thresholds (REQ-TEST-003).
- PHP tests for the dashboard controller, Compiler passes, tree layout repository, tree loader dynamic children, Google sync command, form validators and configuration normalisation; every path is now measured (no `<exclude>` left in `phpunit.xml.dist`).

### Fixed

- `DashboardControllerTrait::redirectToRefererOr()` was dead code because `MenuDashboardController` declared an identical private method that shadowed it. The controller's duplicate is removed so the trait method (same behaviour, and the one the unit test covers) is the single implementation; the trait keeps the method, so hosts that use the trait are unaffected.

### Documentation

- Spec Kit baseline maps all 193 tracked `src/` files; `spec.md` gains FR-SEC-003, FR-PORT-001/002, FR-ORM-003, FR-MENU-009, FR-AREA-001 and FR-HUB-001 for 2.17–2.22 (REQ-SPECKIT-001/003).
- `docs/SECURITY.md`: scope and attack surface, threat model, secrets, logging policy and dependencies sections (REQ-SEC-001 / REQ-OBS-001).
- README: Symfony badge lists 7.4 | 8.0 | 8.1+, coverage figures match CI (PHP 99.47%), plain Usage link in the base Documentation list (REQ-DOCS-002/004, REQ-TEST-007); TOC fixes in CONFIGURATION / USAGE (REQ-DOCS-005).

### Changed (tooling)

- PHPStan: dropped the empty `phpstan-baseline.neon`; `ignoreErrors: []` in `phpstan.neon.dist` (REQ-CS-006).
- Tests: `@runInSeparateProcess` docblocks replaced by `#[RunInSeparateProcess]` (REQ-TEST-010).
- Dependabot: npm updates for the root and demo e2e manifests (REQ-GH-002).

## [2.22.1] - 2026-11-15

Targets **2.22.1** (patch).

### Fixed

- **Areas: `exclude_route_prefixes` now also vetoes an area at the path step.** In 2.22.0 the path step ran first and
  only the route-name step read `exclude_route_prefixes`, so a kit mounted under another area's path (Beacon: API
  Studio at `/organizations/{uuid}/api-studio/…` under `preferences.path_prefixes: [/account, /organizations]`)
  always got that area's sidebar; the `{uuid}` segment made a literal path prefix impossible. A route whose name
  matches an area's `exclude_route_prefixes` now never resolves to that area, by path or by route name: resolution
  goes on with the other areas' paths, then the route step, then `area_default`. Order: exclude veto → path → route →
  default. Routes that match no exclude list resolve exactly as before. Areas stay navigation only: this changes which
  sidebar is shown, never who may open a page (`access_control` / voters).
- **Areas: paths starting with an empty segment (QI-I7).** `//developer/x` (also `/%2Fdeveloper/x` and
  `/es//developer/x`) was collapsed by `trim()` and matched `/developer` by path, while the router and `access_control`
  do not see it as `/developer`. Such a path now matches no `path_prefixes` entry; the route step and `area_default`
  still apply. Inner double slashes (`/developer//x`) are unchanged.
- **`area_locale_pattern` must be anchored (QI-I6).** Besides compiling and carrying the `D` modifier, the pattern
  must start with `^` (or `\A`), end with an unescaped `$` (or `\z`) and have no top-level `|`; otherwise the container
  build fails with `InvalidConfigurationException`. An unanchored pattern such as `/[a-z]{2}/D` stripped real segments
  (`/developer/x` lost `developer` as a "locale"). The default pattern is unchanged.

## [2.22.0] - 2026-11-15

### Added

- **Areas (section resolver)**: `nowo_dashboard_menu.areas` declares application areas (e.g. Dashboard, Development,
  Organization, Preferences), each with its sidebar `menu`, `label`, `icon`, `home_route`, visibility `roles` and the
  rules that map a request to it (`path_prefixes` on whole segments, longest first, with an optional locale segment
  `area_locale_pattern`; then `route_prefixes` / `exclude_route_prefixes` in configuration order; then `area_default`).
  New `MenuArea` value object and `MenuAreaResolver` service (framework-free `MenuRequestContext` in). Twig:
  `dashboard_menu_area()`, `dashboard_menu_areas(grantedOnly = true)`, `dashboard_menu_area_granted(area)`.
- **Area visibility port**: `MenuAreaAccessCheckerInterface`; the default `RoleMenuAreaAccessChecker` grants an area when
  any of its roles is granted, calling `isGranted($role, $area)` so voter attributes work; `area_access_checker` points
  at your own service. Without SecurityBundle an area with roles is never granted.
- **Configured current-item rules**: `current_routes` (every menu) and `areas.<name>.current_routes` (that area menu
  only): item route => request route prefixes, so hosts no longer subclass `AbstractRoutePrefixMenuCurrentMatcher` per
  menu. `ConfiguredRouteMenuCurrentMatcher` is registered only when a rule exists.
- **Hub pages from the menu tree**: `MenuHubBuilder`, `dashboard_menu_hub(menuCode, permissionContext?, contextSets?)`
  and `@NowoDashboardMenuBundle/hub.html.twig` (UiKit theme slots; per-card partial `_hub_card.html.twig`) turn an area
  menu tree into headings (sections), groups (nested sections) and cards (links), so a hub and its sidebar show the same
  permission-filtered entries. Card extras by route (`hub.cards`: intro, testid, tour, badge) or from
  `MenuHubCardExtrasProviderInterface` services; badge counts from `MenuHubBadgeProviderInterface` services
  (`dashboard_menu_hub_badge(card)`). Value objects `MenuHubSection`, `MenuHubBlock`, `MenuHubCard`, `MenuHubCardExtras`.
- All of it is stateless (FrankenPHP worker mode with the kernel kept alive; a 1,000-request alternating test covers it).
  With the default configuration no area exists and the rendered menus are unchanged.
- **`area_fallback_when_denied`** (default `false`, behaviour unchanged): when true, `dashboard_menu_area()` never
  returns an area the user is not granted; it falls back to the default area (when granted), else to the first granted
  area, else null. The USAGE sidebar snippet now guards with `dashboard_menu_area_granted(area)`.
- **Validation**: `area_locale_pattern` must be a valid regex with the `D` modifier, and `area_default` must name a
  declared area; both fail at container build time with a clear message.
- **Docs**: areas are navigation, not authorization (`roles` never protect a route nor filter the area menu or hub
  cards; use `access_control` / voters); hub badge counts must be scoped to the current user; area names are
  normalised like any config key (`my-area` is `my_area`).

### Fixed

- The area resolver decodes the path (`rawurldecode`) before matching prefixes, like the router and `access_control`
  (`/%64eveloper/…` is `/developer/…`).
- The hub respects the menu `depth_limit` like the sidebar (top-level entries are depth 1), so both show the same
  entries.

### Changed

- docs: demo screenshots regenerated on the UiKit base style
- demo: opt into UiKit 2.51 `nowo_ui_kit.base_stylesheet`, use `nowo-ui-header__nav` for the masthead nav, screenshots regenerated with the themed shell

## [2.21.1] - 2026-11-13

### Fixed

- DoctrineBundle 3.4: bundle entities resolved to the default manager when a dedicated manager is configured.
  DoctrineBundle 3.4 `auto_discover_entities` (on by default for a manager without `mappings` and `auto_mapping`, with
  Symfony 7.3+ and doctrine/orm 3.6+) gives that manager's metadata driver chain a default attribute driver, which
  claims every `#[ORM\Entity]` class. With `doctrine.entity_manager` set, `getManagerForClass()` then answered the
  host's default manager, and the menu repositories queried its database ("no such table: dashboard_menu"). The
  compiler pass now also registers a driver that maps nothing for the menu entity namespace on every other manager
  (`ExcludedEntityNamespaceDriver`, only the public `addDriver()` of the `doctrine.orm.<manager>_metadata_driver`
  chain), so the entities resolve to the configured manager on DoctrineBundle 2.x, 3.3 and 3.4+. Affected in practice:
  2.18.0 to 2.21.0 (every release with `doctrine.entity_manager`; all allow `doctrine/doctrine-bundle` `^3.0`) with
  DoctrineBundle 3.4.0 or later.

### Changed

- Demo uses the UiKit base style (REQ-DEMO-014)

### Documentation

- Worker mode wording (audit NX, D1/D2): a second MAIN request handled in-process from a controller DOES clear the own
  manager (only commands, and requests / messages run from a command or a handler, keep the outer unit);
  `doctrine.entity_manager` must name a manager dedicated to the bundle. CHANGELOG 2.21.0, UPGRADING "To 2.21.0",
  CONFIGURATION and the subscriber docblock corrected. No code change.

### Fixed

- **Unit boundary tracker: per-worker message depth, request stack (audit NX CR1–CR3).** The tracker kept one
  process-wide "message in flight" flag and judged a main request outermost without looking at other main requests.
  A Messenger worker run in-process inside a message handler ended the outer message, so the inner worker's messages
  and a main request handled later by the outer handler cleared the outer unit (CR1); a main request handled
  in-process inside another main request cleared the outer one (CR2); a message skipped by a
  `WorkerMessageReceivedEvent` listener (`shouldHandle(false)`) stayed in flight until the worker stopped (CR3). It now
  keeps a stack of the running workers (`WorkerStartedEvent` / `WorkerRunningEvent` / `WorkerStoppedEvent`), each with
  its own message, and a stack of the main requests in flight, popped by their own `kernel.finish_request` /
  `kernel.terminate` (unbalanced events heal); a skipped message ends with its received event or at its worker's next
  `WorkerRunningEvent`. Message boundaries clear only outside another message. No configuration change.
  This supersedes the 2.21.0 / UPGRADING note: a second MAIN request handled in-process from a controller no longer
  clears the own manager at its start (nor, since audit OB, at its in-process `kernel.terminate`).
- **Unit boundary tracker: aborted worker runs, skip read, nested terminate (audit OB).** A Messenger run aborted by an
  exception thrown out of `Worker::run()` (a throwing received, handled or running listener) left its worker "in
  flight", so inside a long-running command every later worker's messages stopped clearing (OB-M1) and the worker stack
  grew with every aborted run (OB-L1); the tracker now holds weak references to the worker and to the received event of
  the message in flight, and drops a run as soon as either is gone. The `shouldHandle(false)` read at the end of a
  received event no longer ends an outer message when a listener already ended the skipped one (OB-L2). The
  `kernel.terminate` of a main request handled in-process inside another one no longer clears the outer request nor
  resets the tracker (OB-L3). Note: in hosts with Messenger, DoctrineBundle's own subscriber clears every manager after
  each message, so a worker run inside a handler keeps the bundle's pending events and memos, not the identity map.
  Audit OB2-L1: a main request also drops the requests left in flight when the oldest one is not the kernel's main
  request (host code left the `RequestStack` unbalanced, then a request threw out of `HttpKernel::handle()`), so the
  next requests keep clearing instead of never clearing again for the rest of the worker's life.

## [2.21.0] - 2026-11-12

Target **2.21.0** (minor; REQ-RUNTIME-002, FrankenPHP worker mode with kernel reset false). Without
`doctrine.entity_manager` the default behaviour is unchanged (the host's manager is never cleared).

### Added

- `Worker\DashboardMenuOwnEntityManagerSubscriber`: when `doctrine.entity_manager` names a manager that is not the
  host's default, the bundle clears that OWN manager (and recreates it when a failed flush closed it) at every
  OUTERMOST unit-of-work boundary: main request start / `kernel.terminate`, Messenger message received / handled /
  failed, outermost console command start / terminate. Nested units (a command run from another command, a handler
  or a controller; a request handled inside a command or a message) never clear the outer unit's manager; a second main
  request handled in-process from a controller does (see UPGRADING). A manager
  that is the host default is never cleared (rule 7).
- `Worker\UnitOfWorkBoundaries` (internal): outermost request / message / command tracker shared with
  PageBuilderKitBundle 1.15.1 (command frames keyed by Command and input, saved and restored message / request
  state, failing frames dropped before any flag write, request counter reset at a top-level `kernel.terminate`,
  `WorkerMessageSkipEvent`).
- Kept-alive kernel tests (`tests/Integration/Worker/WorkerKeptAliveKernelTest.php`): 1,000 requests through
  `http_kernel` (no services resetter) alternating two users with different permission outcomes, menu renamed behind
  Doctrine's back before every request, flat memory (4 MB margin); probes for throwing console terminate / error,
  Messenger received and `kernel.exception` listeners, self-recursive and unknown nested commands.

### Fixed

- The menu / cache-version / href memos and the dev collectors were emptied only at the main `kernel.request`: a
  long-running Messenger consumer or console command kept the menus and cache versions of the previous message.
  `DashboardMenuWorkerStateSubscriber` now also empties them when a message is received, handled or failed and when
  the outermost command starts and terminates.
- The bundle's own entity manager was never cleared in a kept-alive kernel, so menus loaded through the ORM could be
  served stale from its identity map in the next request (see Added).

### Changed

- `docs/FRANKENPHP-WORKER-AUDIT.md` refreshed for 2.21.0 (dedicated manager, console / Messenger boundaries, worker
  test).

## [2.20.0] - 2026-11-12

Target **2.20.0** (minor; no behaviour change).

### Changed

- `Service\MenuRequestContextFactory::fromRequest(Request): MenuRequestContext` is now a **supported public API**
  (the class is no longer `@internal`): hosts use it in their own HTTP edge code and in tests to build exactly the
  `MenuRequestContext` the bundle hands to the request-free ports, instead of calling the constructor by hand. Only
  this method joins the BC promise; `droppedValues()` and `permissionContext()` stay `@internal`. The context it builds
  is unchanged, and it is built per call (REQ-RUNTIME-002). Chosen over new named constructors on `MenuRequestContext`
  (which would put a Symfony `Request` in a value object, REQ-ARCH-001 rule 3) or a new test helper class (more API
  surface for the same result).

## [2.19.0] - 2026-11-11

Minor release (2.19.0): REQ-ARCH-001 rule 3. Every host port has a variant typed with bundle-owned value objects only;
the variants that take the HttpFoundation `Request` or a `mixed` permission context are deprecated (removed in 3.0.0).
Standard hosts need no change: their checkers, resolvers and matchers receive the same values as before.

### Added

- `Model\MenuRequestContext` (route, scalar route params, path, locale, query, host of the main request) and
  `Model\MenuPermissionContext` (`request` + plain `attributes`; replaces the `mixed` context).
- Ports: `MenuItemContextPermissionCheckerInterface::canViewItemFor(MenuItemView, MenuPermissionContext)`,
  `MenuItemContextLinkResolverInterface::resolveItemHrefFor(MenuItemView, ?MenuRequestContext, MenuPermissionContext)`,
  `MenuItemContextCurrentMatcherInterface::isCurrentItemFor(MenuItemView, MenuRequestContext, string)`,
  `MenuCodeContextResolverInterface::resolveMenuCodeFor(MenuRequestContext, string)`. Checkers and link resolvers are
  auto-tagged and offered in the dashboard dropdowns, matchers are autoconfigured, and the code resolver is chosen by
  aliasing its interface (`MenuCodeResolverPass`).
- `AllowAllMenuPermissionChecker`, `PermissionKeyAwareMenuPermissionChecker` (keyed items still hidden: deny by
  default), `DefaultMenuCodeResolver` and `AbstractRoutePrefixMenuCurrentMatcher` implement the new ports too; subclasses
  of the abstract matcher need no change.
- Tests: old-vs-new equivalence of every bundled implementation, precedence, the context-only checker used instead
  of the allow-all fallback, and a kernel test where a DDD host (value-object ports only, dedicated entity manager)
  and a standard host (deprecated ports) render the same tree (`tests/Integration/DddHost/`).
- USAGE: "Standard Symfony host" and "DDD host" sections (linked from the README); the permission-context table.

### Changed

- When a class implements several variants of one port, the bundle calls the oldest (entity, then `MenuItemView`,
  then value objects), as 2.17 already did for entity and view variants.
  The container build now logs a warning for such host services (compiler log, plus a silenced `E_USER_DEPRECATED`
  collected in debug; MN-D-L1, MN-D-I5).
- In debug, values dropped from a legacy permission context on the way to a value-object checker are logged as a
  warning (MN-D-L2).
- `AutoTagMenuLinkResolversPass` also tags link resolvers registered under their class name (resource loading), like
  the checker pass (MN-D-L3).

### Security

- A menu whose configured permission checker cannot be resolved (typo, removed service, a decorator implementing no
  checker port, an unknown id from an imported JSON) fell back to the allow-all checker, showing items with permission
  keys to everyone. It now uses a deny-keyed fallback (keyed items hidden, keyless items visible), logs an error and
  shows the fallback in the profiler; the new option `strict_permission_checker` (default false) throws a
  `LogicException` instead. `MenuImporter` refuses a menu naming an unknown checker or an ambiguous label and stores
  the service id of a checker named by its label (MN-D-L4, MN-D-I4). Menus with no checker
  configured keep the allow-all default. Pre-existing since 1.x (audit MN-D-M1, Medium; no advisory).
- `MenuRequestContext::__debugInfo()` redacts token-like query values (MN-D-I2).

### Deprecated

- `MenuPermissionCheckerInterface`, `MenuItemViewPermissionCheckerInterface`, `MenuLinkResolverInterface`,
  `MenuItemViewLinkResolverInterface`, `MenuCurrentMatcherInterface`, `MenuItemViewCurrentMatcherInterface`,
  `MenuCodeResolverInterface`, and the matching methods of the bundled implementations. Removed in 3.0.0; see
  [UPGRADING](UPGRADING.md#to-2190).

### Removed

- The "presentation ports, accepted by the architecture bar" note in USAGE (no such exception exists).

## [2.18.0] - 2026-11-11

New doctrine.entity_manager option used by every bundle writer and the item form component; MenuTreeBuiltEvent and a MenuView DTO. See [UPGRADING](https://github.com/nowo-tech/DashboardMenuBundle/blob/v2.18.0/docs/UPGRADING.md#to-2180).

### Added

- **`doctrine.entity_manager`** option: map the menu entities on a dedicated Doctrine entity manager only (also when the
  default manager has `auto_mapping: true`). The dashboard controller, the importer, the item form Live Component, the
  migration command and the closed-manager recovery use it; an unknown manager fails the build. Default `null`:
  unchanged.
- **`MenuTreeBuiltEvent`** (menu code, locale, `MenuNodeView` list; `setNodes()`): dispatched by
  `MenuTreeLoader::loadTreeView()`, so domain-driven entries can be added or removed without a `service` item.
- **`MenuView`** DTO and `MenuTreeLoader::loadMenuView()`: the render configuration of a menu without the `Menu` entity.
- Kernel tests for a standard host, two managers with `auto_mapping`, a host without `default_entity_manager`, an
  unknown manager and the recovery of the bundle manager only.

### Changed

- The dashboard controller, `MenuImporter`, `ItemFormLiveComponent` and the migration command get the manager of the
  menu entities (`nowo_dashboard_menu.entity_manager`) instead of the autowired default `EntityManagerInterface` /
  `doctrine.orm.entity_manager` (the same manager in a standard host).

## [2.17.0] - 2026-11-10

Target 2.17.0. Ports and tree without the `MenuItem` entity, for DDD / hexagonal hosts. See [UPGRADING](UPGRADING.md#to-2170).

### Added

- **`MenuItemView`** (`Nowo\DashboardMenuBundle\Model`): read-only scalar view of a menu item (id, menu id/code, parent id, item type, label and translations, position, link type, route name/params, external URL, link resolver, runtime href, permission keys, unanimous, icon, target blank), built with `MenuItemView::fromEntity()`.
- **View variants of the three item ports**, next to the entity ones (which stay): `MenuItemViewPermissionCheckerInterface::canViewItem(MenuItemView, mixed)`, `MenuItemViewLinkResolverInterface::resolveItemHref(MenuItemView, ?Request, mixed)` and `MenuItemViewCurrentMatcherInterface::isCurrentItem(MenuItemView, Request, string)`. They are auto-tagged and offered in the dashboard dropdowns exactly like the entity ports (labels from `DASHBOARD_LABEL` / attributes). When a class implements both, the entity port is called.
- **`MenuTreeLoader::loadTreeView()`**: the same tree as `loadTree()` as a list of immutable `MenuNodeView` (`item: MenuItemView`, `children`, `href`, `current`, `currentInBranch`); `MenuNodeView::listFromTree()` converts any `loadTree()` or decorated (`dashboard_menu_tree()`) tree.

### Security

- Link resolver results (string href) and dynamic child row hrefs go through the external URL scheme allowlist
  (`ExternalUrlPolicy`); a `javascript:` / `data:` / `vbscript:` value renders as `#` (audit KN-D-I1). The view DTOs
  apply the same policy to `externalUrl`, `runtimeHref` and `href` (KN-D-L1).

### Documentation

- USAGE: new section "Using it from a DDD / hexagonal application" (where the bundle sits in a hexagonal host, the ports, events and DTOs to build an anti-corruption layer on, and the known limitations).

## [2.16.0] - 2026-11-01

menu_collapse.nested_default (expanded|collapsed|current) for nested groups; storage_key null disables persistence See [UPGRADING](UPGRADING.md#to-2160).

### Added

- **`menu_collapse.nested_default`** (`expanded` | `collapsed` | `current`, default `expanded`): initial state of the nested collapsible groups rendered by `menu.html.twig`. `collapsed` renders every group closed (`<div class="collapse">`, toggle `aria-expanded="false"` with Bootstrap's `collapsed` class); `current` opens only the groups whose branch contains the current item (`hasCurrentInBranch`). Works with Bootstrap JS or the bundle script. Override per menu with `dashboard_menu_config(...)|merge({nested_default: ...})` or per include with `menuCollapseNestedDefault`; `dashboard_menu_config()` and the `nowo_dashboard_menu_collapse` global expose the resolved value. With the default the markup is byte-identical to 2.15.0.
- With `menu_collapse.enabled`, panels whose branch contains the current item carry `data-dashboard-menu-collapse-current`: `js/menu-collapse.js` never restores them closed from `localStorage` (also when `class_branch_expanded` is empty).
- `js/menu-collapse.js` keeps Bootstrap's `collapsed` class on toggles in sync with their panel.

### Changed

- `menu_collapse.storage_key: null` is accepted and disables persistence like `""` (it was rejected); the script neither reads nor writes `localStorage` then.

## [2.15.0] - 2026-10-31

Menu render options: nested_group_display (link_row), group_children_marker (dot), toggle_icon and group_classes; defaults keep the markup byte-identical. See [UPGRADING](UPGRADING.md#to-2150).

### Added

- **Menu render options** for `menu.html.twig` under `nowo_dashboard_menu.dashboard` (exposed by `dashboard_menu_config()` and overridable per include through `menuConfig`), so hosts no longer copy the template for a grouped sidebar: `nested_group_display` (`collapsible` default | `link_row`: a collapsible section nested in another item renders as one `<button>` toggle row in the link style — icon, label, chevron on the right, `class_branch_expanded` while the current item is inside), `group_children_marker` (`none` default | `dot`: links whose parent is a section show a dot `<span>` instead of their icon), `toggle_icon` (`null` default = inline SVG | a UX icon name `prefix:name` for every chevron) and `group_classes` (`toggle`, `label`, `chevron`, `dot`). With the defaults the markup is byte-identical to 2.14.2 (snapshot test against the 2.14.2 template). Demo: "Render options" card on the home page. See [Usage → Menu render options](USAGE.md#menu-render-options-link-row-groups-dotted-links-chevron-icon).

## [2.14.2] - 2026-10-31

Twig templates pass twig-cs-fixer (formatting only, rendered HTML unchanged); twig lint in CI and release-check. See [UPGRADING](UPGRADING.md#to-2142).

### Fixed

- **Twig lint clean:** the 6 pre-existing `twig-cs-fixer` errors (hash brace spacing) are fixed with no change to the rendered HTML; `make release-check` and CI now run `composer twig:lint`.

## [2.14.1] - 2026-10-30

Controllers no longer autoconfigured (REQ-SF-004 rule 7, no route change); menu form types are FormKit types (no markup change). See [UPGRADING](UPGRADING.md#to-2141).

### Changed

- **All page form types are FormKit Types (REQ-TWIG-005 rule 11):** the composing `MenuType` and `MenuItemType` now carry `#[FormKitConfig('dashboard_menu')]` + `FormOptionsTrait` like their section types; `DashboardActionType` (CSRF-only actions) and `SortableTreeType`, which only had the attribute, now also use `FormOptionsTrait`. Form names, field names, `_section` hidden child, methods, CSRF settings and the rendered markup are unchanged. A unit test asserts every `src/Form/*Type.php` is bound to the `dashboard_menu` profile.

### Fixed

- **Bundle routes stay opt-in (REQ-SF-004 rule 7):** `MenuApiController` and `MenuDashboardController` are registered with `autoconfigure: false` and explicit tags (`controller.service_arguments`, plus `container.service_subscriber` for the dashboard `AbstractController`); `#[AsController]` is removed. Symfony >= 7.3 therefore never tags them `routing.controller`, and a host's `controllers: { resource: routing.controllers }` cannot register the bundle routes; they only come from `routes.yaml` / `routes_dashboard.yaml` (prefix, `api` / `web_ui` switches). This replaces `ExcludeControllersFromRoutingPass`, which removed the tag after autoconfiguration. Route names and paths are unchanged. Regression test with a kernel whose routing is only `routing.controllers`.

## [2.14.0] - 2026-10-30

Attribute-declared JSON API route, canonical child loop in form templates, CI matrix 7.4/8.1 See [UPGRADING](UPGRADING.md#to-2140).

### Changed

- **Routing (REQ-SF-004):** the JSON API route `nowo_dashboard_menu_api` is now declared with `#[Route('/{code}', …)]` on `MenuApiController`. `MenuApiRouteLoader` only imports that attribute route (`type: attribute`) and prepends `api.path_prefix` (no route when `api.enabled` is false). Route name, path (`GET {api.path_prefix}/{code}`, default `/api/menu/{code}`), requirements and methods are unchanged; hosts keep importing `@NowoDashboardMenuBundle/Resources/config/routes.yaml`.
- **Twig (REQ-TWIG-003):** item and menu form fields keep their custom layout and then run the `{% for child in form %}{% if not child.rendered %}{{ form_row(child) }}{% endif %}{% endfor %}` loop: `_item_form_fields.html.twig`, `_menu_form_fields.html.twig` and `components/ItemFormLiveComponent.html.twig` (replaces `form_rest`). New FormType fields render automatically; in the menu dialog a section that is not shown as a fieldset now renders before the actions instead of after them (same order as the full page).

### CI

- **Symfony matrix (REQ-SF-002):** the Symfony 8.0 cell is dropped (end of maintenance, July 2026; its `^8.0` constraint installed 8.1 anyway). Matrix: Symfony 7.4 (PHP 8.2–8.5) and 8.1 (PHP 8.4–8.5). `composer.json` still allows `^8.0`.

## [2.13.1] - 2026-10-28

Security: menu API context sets are bounded and the request is passed as permission context. See [UPGRADING](UPGRADING.md#to-2131).

### Security

- **Menu JSON API hardening.** `/api/menu/{code}` accepted an unbounded `_context_sets` list from the query string:
  each distinct set is a new tree cache key and, when no menu matched, one query in the legacy fallback (an 8 KB URL
  meant 1 000+ queries and cache entries). It now accepts at most 8 sets of at most 16 scalar values and answers
  400 otherwise. The API also passes the `Request` as the permission context, like the Twig functions, so host
  permission checkers evaluate API and page menus the same way (it was `null`).
  The API is public by default (`api.enabled: true`): restrict `^/api/menu` with `access_control` when menus
  contain admin entries — see [SECURITY](SECURITY.md).

## [2.13.0] - 2026-10-28

Security: the admin UI refuses to compile without form CSRF protection (CsrfProtectionPass, fail closed). See [UPGRADING](UPGRADING.md#to-2130).

### Security

- CSRF fails closed: new `CsrfProtectionPass` makes the container refuse to compile when the dashboard (`web_ui.enabled: true`) is on and form CSRF protection is unavailable (`security.csrf.token_manager` or `form.type_extension.csrf` missing, or `framework.form.csrf_protection: false`). Before, the menu / item delete, move up/down, reindex, cycle check and copy actions (`DashboardActionType` declares its own CSRF options, checked by `assertSubmittedValidActionForm()`) and the CRUD / import forms accepted tokenless cross-site POSTs in that configuration. See [UPGRADING](UPGRADING.md#unreleased) and [SECURITY](SECURITY.md#dashboard-in-sensitive-environments).

## [2.12.0] - 2026-10-26

Form section focus rendered as a Form child instead of a raw hidden input (REQ-TWIG-005), check-no-raw-html-form in release-check, deterministic asset build id. See [UPGRADING](UPGRADING.md#to-2120).

### Changed

- REQ-TWIG-005: the focused section of the menu and item forms is no longer a raw `<input type="hidden" name="_section">` in `dashboard/_menu_form_fields`, `dashboard/_item_form_fields` and `components/ItemFormLiveComponent`. `MenuType` and `MenuItemType` add an unmapped `HiddenType` child `_section` whenever their `section` option is set (`MenuType::SECTION_FIELD`), the views render it with `form_widget(form._section)`, and `MenuDashboardController` reads it from the posted form (`menu[_section]` / `menu_item[_section]`), still accepting a top-level `_section` from overridden templates. See [UPGRADING](UPGRADING.md#unreleased).
- The asset build stamp (`__DASHBOARD_MENU_BUILD_TIME__`, `__STIMULUS_LIVE_BUILD_TIME__`) is a deterministic build id (hash of the TypeScript sources and `pnpm-lock.yaml`) instead of the build time, so rebuilding unchanged sources leaves the published JS byte-identical; the console line reads `build:` instead of `build time:`.

### Added

- `make check-no-raw-html-form` (`.scripts/check-no-raw-html-form.sh`), run by `make release-check`: fails on raw `<form>` / `<input>` / `<textarea>` / `<select>` in the bundle and demo Twig (REQ-TWIG-005, REQ-MAKE-002).

## [2.11.2] - 2026-10-26

Permission checkers registered by class name are auto-tagged instead of falling back to allow-all. See [UPGRADING](UPGRADING.md#to-2112).

### Fixed

- `AutoTagPermissionCheckersPass` skipped every definition whose service id equals its class name — the default with Symfony resource loading (`App\:` in `services.yaml`) — so host checkers implementing `MenuPermissionCheckerInterface` were never tagged `nowo_dashboard_menu.permission_checker`, were missing from the permission-checker locator, and `MenuTreeLoader` silently fell back to `AllowAllMenuPermissionChecker` (every item visible whatever its permission keys). The pass now uses the service id as the class when the definition has none and tags these definitions; abstract, synthetic, deprecated and `.instanceof.` definitions are still skipped, and an explicit tag keeps its label. See [UPGRADING](UPGRADING.md#unreleased).

## [2.11.1] - 2026-10-24

Bundle controllers kept out of the application's routing.controllers import. See [UPGRADING](UPGRADING.md#to-2111).

### Fixed

- The bundle controllers no longer leak into an application's `routing.controllers` import (the Symfony 7.3+ default `config/routes.yaml`). `#[Route]` autoconfiguration tagged them `routing.controller`, which mounted the dashboard at `/`, `/{id}`, `/menu/new`… even with the dashboard disabled. New `ExcludeControllersFromRoutingPass` clears that tag; the routes come only from `routes.yaml` / `routes_dashboard.yaml`.

## [2.11.0] - 2026-10-22

Dashboard controller without container lookups, google-sync --timeout, CI static analysis and demo smoke, coverage gate in test-coverage. See [UPGRADING](UPGRADING.md#to-2110).

### Changed

- `MenuDashboardController` no longer pulls services from the container: `show()` receives the `Request` (locale), and the manual-construction fallback builds `DashboardWebUi` without Twig instead of `$this->container->get('twig')` (REQ-SF-003, REQ-DI-001).
- `nowo_dashboard_menu:translations:google-sync` gains `--timeout` (seconds, default 20) for each Google Translate call, tested against an unresponsive endpoint and documented in USAGE (REQ-RUNTIME-001).
- php-cs-fixer imports fully-qualified names (`fully_qualified_strict_types.import_symbols`) (REQ-CS-001); CI runs PHPStan, Rector (dry run) and Igor (REQ-CS-006); Rector is capped at 2 parallel processes; `package-lock.json` removed — pnpm is the only JS package manager (REQ-ASSETS-001).
- `make test-coverage` prints the PHPUnit text summary, publishes `coverage-php.txt` and fails under 99% (`coverage-check` is an alias); `release-check` starts with `ensure-up` and builds assets before the QA steps (REQ-MAKE-002, REQ-TEST-008); last docblock `@dataProvider` converted to `#[DataProvider]` (REQ-TEST-010); new `Demo smoke` workflow and the demo smoke requires a final HTTP 200 (REQ-TEST-011); README/badge coverage refreshed (REQ-TEST-003); the co-author check accepts git worktrees.

## [2.10.0] - 2026-10-21

Configurable intro on the menus list page (web_ui.index.intro), rendered in the UiKit page header; hosts drop their index template copy. See [UPGRADING](UPGRADING.md#to-2100).

### Added

- **Menus list intro (2.10):** new options `web_ui.index.intro` (translation key or text, default `null` = no intro) and
  `web_ui.index.intro_domain` (default `NowoDashboardMenuBundle`). The intro is the `PageHeader` intro of the index
  `ListPage`, so it renders through the UiKit page header (theme slot `page_intro`) — no template override needed. New
  bundle translation `dashboard.menus_intro` (31 locales). Hosts that overrode `web_ui.templates.index` only to add an
  intro paragraph can delete that template (see UPGRADING).

## [2.9.3] - 2026-10-20

Dependency refresh (bundle and demos), php-cs-fixer ParallelConfig(2). See [UPGRADING](UPGRADING.md#to-293).

### Changed

- Dependencies refreshed (Composer and pnpm/npm lock files of the bundle and its demos, campaign 2026-10-19); shipped assets rebuilt.
- `.php-cs-fixer.dist.php`: `new ParallelConfig(2)` (REQ-CS-001).

## [2.9.2] - 2026-10-20

Documentation: restore the spec-driven development layer introduction. See [UPGRADING](UPGRADING.md#to-292).

### Documentation

- Documentation: restore the three-layer introduction of `docs/SPEC-DRIVEN-DEVELOPMENT.md` dropped by the 2.9.1 TOC regeneration.

## [2.9.1] - 2026-10-20

Documentation: wave-1 REQ compliance (README, CONTRIBUTING, issue templates, Spec Kit inventory). See [UPGRADING](UPGRADING.md#to-291).

### Documentation

- Documentation: wave-1 REQ compliance — README documentation list order, CONTRIBUTING Cursor Agent queue settings and post-commit co-author check, canonical issue templates, TOCs for long docs, demo README links DEMO-FRANKENPHP, per-variable comments in the demo `.env.example`, Spec Kit baseline inventory refresh (155/155) with new FR-CACHE/FR-MENU-008/FR-SEC-002/FR-WEBUI/FR-UI-004/FR-TEST requirements.

## [2.9.0] - 2026-10-19

Item labels as FormKit locale tabs (page, dialog, Live component) and row-gap layout for the item form. See [UPGRADING](UPGRADING.md#to-290).

### Changed

- **Item labels as locale tabs**: the `label_<locale>` rows of the item form (page, dialog and Live component) render
  as one tab per locale through the FormKit `locale_tabs` include (`fields` mode) and the UiKit `locale_tabs` partial:
  the default locale (`nowo_dashboard_menu.default_locale`) listed first and marked, the first tab with errors opened,
  keyboard navigation, stacked fieldsets without JavaScript. In the Live component the inputs keep their `data-model`
  binding (new `MenuItemBasicType` / `MenuItemType` option `live_model`, set by the component) and the open tab
  survives re-renders. Translations of locales that are not configured are kept on save.
- **Form spacing** (Beacon audit): the item form container (`nowo-dashboard-menu-form`), its sections
  (`nowo-dashboard-menu-fieldset`) and the new field wrappers (`nowo-dashboard-menu-rows`, also on the Live component
  root) stack their rows with the UiKit row gap token `--nowo-ui-form-row-gap` (rows were glued together inside
  `div.nowo-dashboard-menu-form`, out of reach of the UiKit form gap). `dashboard.js` no longer forces
  `display: block` on the toggled field blocks (it clears the inline value).
- Requires `nowo-tech/form-kit-bundle` **^2.13** (was ^2.0) and `nowo-tech/ui-kit-bundle` **^2.5.1** (was ^2.2).

### Added

- Translation key `form.menu_item_type.labels_by_locale` (label of the tab list) in every shipped locale.

- Demo: `/demo/live-item-form/{menuId}/{itemId}` renders the whole item form as the Live component (label tabs inside
  Live); README screenshot of the item dialog re-captured with the label tabs.

### Removed

- CSS class `nowo-dashboard-menu-locales` (the grid of label rows).

## [2.8.1] - 2026-10-18

Locale lists accept %parameters% and env vars (no compile error with a parameter). See [UPGRADING](UPGRADING.md#to-281).

### Fixed

- `locales` given as a container parameter or env var (`'%app.locales%'`, `'%kernel.enabled_locales%'`,
  `'%env(json:APP_LOCALES)%'`) no longer breaks the container build ("Expected array, but got string"): `prepend()`
  processed the whole raw host config, where the parameter is still a string (and `kernel.enabled_locales` is not
  defined yet), and the node only accepted a literal list. `prepend()` now processes only the `dashboard` node,
  `locales` accepts a list or a parameter / env placeholder, and an env var is read at runtime by the locale resolver,
  the item form locale tabs, the dashboard and the profiler panel. See
  [CONFIGURATION](CONFIGURATION.md#locales-and-default_locale).

## [2.8.0] - 2026-10-18

Requires UiKit ^2.2 (body-only form page, table partial); placeholders, labels and choices translated once by the form theme — form types no longer take a translator. See [UPGRADING](UPGRADING.md#to-280).

### Changed

- Requires `nowo-tech/ui-kit-bundle` **^2.2** (default-theme polish: table header hierarchy, striped rows, row actions
  on one line, search filter as a grid row, subtle badges, muted help text). See [UPGRADING](UPGRADING.md#unreleased).
- Full item page, configuration section (Live component): UiKit 2.2 body-only form page (`FormPage::$form` null)
  instead of a field-less "shell" `FormView` wrapping the component in embedded mode. The component renders its own
  form (Live `save` action, then redirect to the menu, as in the dialog) and a Cancel link (new LiveProp
  `cancelHref`). `DashboardPages::itemFormPage()` accepts a null form.
- Demo: the host layout prints the UiKit runtimes through the UiKit `scripts` partial.

### Deprecated

- `ItemFormLiveComponent::$embedded` is no longer used by the bundle pages (kept for host templates that embed the
  component inside their own form).

### Fixed

- **Missing / double translations (profiler):** the form types translated placeholders, help texts, labels and choice
  labels with `$t()` and the form theme looked the translated text up again in `NowoDashboardMenuBundle` ("e.g.
  sidebar", "Search by code or name…", "Use menu default", "Skip (do not import)"…). They are now catalogue keys
  translated once by the theme (`CopyMenuType`, `MenuDefinitionType`, `MenuConfigType`, `MenuItemConfigType`,
  `MenuItemIconType`, `SearchQueryType`, `ImportMenuType`); the list search no longer sets a `FilterField`
  placeholder (UiKit translated it before the theme did). Literal choices are not looked up
  (`choice_translation_domain: false`): permission checker service ids, app route labels, parent item labels.
  `CopyMenuType`, `MenuDefinitionType`, `MenuConfigType` and `MenuItemIconType` no longer take a `$translator`
  constructor argument (service definitions updated). A contract test renders every dashboard page with a
  `DataCollectorTranslator` and asserts no missing message.

## [2.7.0] - 2026-10-18

Dashboard pages on the UiKit 2.1 standard page contract (REQ-UI-003): list, show and form scaffolds, UiKit dialogs with no-JS fallbacks (Live item form kept), confirm dialogs; deprecated `dashboard.*` / `dashboard.ui.*` keys mapped or bridged into `nowo_ui_kit.theme.bundles`. See [UPGRADING](UPGRADING.md#to-270).

### Added

- **UiKit page contract (REQ-UI-003)**: the dashboard pages extend the UiKit 2.1 scaffolds — menus list → `page/list`, menu detail → `page/show` (items table in `nowo_ui_show_after`), menu / item / copy / import forms → `page/form`; the drag reorder page is a declared unique page. View models come from `Nowo\DashboardMenuBundle\View\DashboardPages`; `View\DashboardWebUi` resolves templates and the layout. See [docs/TEMPLATES.md](TEMPLATES.md).
- Canonical configuration `nowo_dashboard_menu.web_ui.{enabled, path_prefix, layout_template, templates}` (layout null = `nowo_ui_kit.layouts.admin`).
- Forms open in UiKit native dialogs (`nowo_ui_partial('dialog')`): openers are links to the form pages (no-JS fallback) loaded with `?_modal=1`; every form also exists as a full page.
- Live item form (configuration section) in embedded mode inside the form scaffold (`embedded` Live prop); the scaffold form posts natively.
- `css/dashboard.css` (bundle semantic classes painted from the UiKit tokens), contract test `tests/Integration/PageContractTest.php`.

### Changed

- Delete confirmations use the UiKit confirm contract (`<dialog>`, CSRF `FormView`), move up / down, re-index and cycle check are UiKit POST actions; row and header actions are `View\Action`s.
- Form types no longer hard-code Bootstrap classes (`mb-1`, `form-check`, `form-check-label`, `font-monospace`): the seeded FormKit `dashboard_menu` profile follows the UiKit CSS stack (Bootstrap classes only for Bootstrap / Tabler) with `convention_requires_translation`.
- Form pages answer HTTP 422 when a submitted form is invalid; dialog fragments only for `GET …?_modal=1`.
- The search field shows the "Search" label (UiKit filter row).
- Requires `nowo-tech/ui-kit-bundle` `^2.1`.

### Deprecated

- `dashboard.enabled`, `dashboard.layout_template`, `dashboard.path_prefix` → `web_ui.*`; `dashboard.css_framework` / `icon_set` → `nowo_ui_kit.css_framework` / `icon_set`; the whole `dashboard.ui` node (classes bridged into `nowo_ui_kit.theme.bundles.NowoDashboardMenuBundle`, templates mapped to `web_ui.templates`); `DashboardUiConfig`, the `nowo_dashboard_menu_ui` / `nowo_dashboard_layout_template` Twig globals and `dashboard_menu_ui_class()`. A 1.x layout rendering `nowo_dashboard_menu_content` is wrapped in a bridge (deprecation at runtime). Removal in 3.0.

### Removed

- Local chrome: `dashboard/layout.html.twig` (CSS frameworks from CDNs), `dashboard/base.html.twig`, `_pagination`, `_row_action_inner`, `_delete_confirm_body`, `_modal`, `_menu_dashboard_modals`, `_menu_properties`, `_icons`, the hard-coded flash loop and the Bootstrap-modal code of `dashboard.js`.

## [2.6.0] - 2026-10-13

### Added

- **Nested menu collapse without Bootstrap JS** (`js/menu-collapse.js`, opt-in; spec [`003-menu-collapse-without-bootstrap`](../specs/003-menu-collapse-without-bootstrap/spec.md)): a dependency-free script (≈1.6 kB gzip) that makes the menu's `data-bs-toggle="collapse"` markup work on hosts that do not load Bootstrap's JavaScript. One delegated click listener per `[data-dashboard-menu-collapse]` root (CSP-safe: external script, no inline handlers); `aria-expanded` / `aria-controls` kept in sync, closed panels `inert` + `aria-hidden`, `<li>` `is-expanded` / `is-collapsed`; open / closed state remembered per menu code in `localStorage`; ancestors of the current item always open; connects on `DOMContentLoaded` / `turbo:load` / `turbo:frame-load`; event `dashboard-menu:collapse-toggle`; `window.NowoDashboardMenuCollapse.init()`. ES module (`src/Resources/assets/src/menu-collapse.ts`) for bundler hosts.
- **No double toggle next to Bootstrap JS:** mode `auto` (default) never toggles while `window.bootstrap.Collapse` / `jQuery.fn.collapse` is loaded and only mirrors `show|shown|hidden.bs.collapse` into ARIA / `inert` / storage; mode `always` takes the toggles over (removes their `data-bs-toggle`).
- **Config `menu_collapse`**: `enabled` (default `false`), `mode` (`auto` | `always`), `storage_key` (default `nowo.dashboardMenu.navCollapse`, `""` = no persistence). Parameter `%nowo_dashboard_menu.menu_collapse%`, Twig global `nowo_dashboard_menu_collapse`.
- `menu.html.twig`: when enabled, the menu root gets `data-dashboard-menu-collapse="<code>"`, `-mode`, `-storage-key`, `-branch-class` (from `class_branch_expanded`); include variables `menuCollapse`, `menuCollapseMode`, `menuCollapseStorageKey` override the config.
- Partial `@NowoDashboardMenuBundle/_menu_collapse_script.html.twig` (external `defer` script with the request `csp_nonce`).
- Vite entry `menu-collapse` (`pnpm run build` / `build:menu-collapse`); Vitest suite at 100% coverage.

### Changed

- `menu.html.twig` no longer calls `dashboard_menu_config()` when `menuConfig` is passed (Twig `|default()` evaluated its argument eagerly). Output unchanged.
- Dev: Rector `LocallyCalledStaticMethodToNonStaticRector` applied to `TranslationKeyParityTest` (behaviour-neutral).

### Dependencies

- Development lock: `nowo-tech/form-kit-bundle` 2.12.0, `nowo-tech/ui-kit-bundle` 1.14.0, `doctrine/persistence` 4.2.1, `nowo-tech/phpstan-frankenphp` 1.3.0. Demo `config/reference.php` regenerated (`menu_collapse`).

Default output is unchanged: without `menu_collapse.enabled` / `menuCollapse` no attribute is emitted and nothing has to be included.

## [2.5.1] - 2026-10-13

### Fixed

- `api.path_prefix` is validated as a string at config load: `~`/non-string values used to pass the config tree and crash `MenuApiRouteLoader` (typed `string`) when the routes were loaded.
- The container no longer fails to compile in `dev` when the profiler is disabled (`framework.profiler.enabled: false`, or no profiler configured): `DashboardMenuDataCollector` required the `profiler` service unconditionally. A compiler pass (`DataCollectorProfilerPass`) now removes the collector when `profiler` is unavailable and the Twig extension takes it as an optional dependency; with the profiler enabled the toolbar/panel collector is registered as before.

## [2.5.0] - 2026-10-13

### Fixed

- `api.enabled` and `api.path_prefix` were ignored (`routes.yaml` hard-coded `GET /api/menu/{code}`). The bundle `routes.yaml` now delegates to `MenuApiRouteLoader` (type `nowo_dashboard_menu_api`): no `nowo_dashboard_menu_api` route when `api.enabled: false`, otherwise `GET {api.path_prefix}/{code}` (default unchanged: `/api/menu/{code}`).
- Translations: 24 locales (ar, ca, cs, da, el, fi, he, hu, id, ja, ko, nb, pl, pt_BR, ro, ru, sk, sv, th, tr, uk, vi, zh_CN, zh_TW) were missing 64 admin keys and shipped the remaining strings in English; every catalogue is now fully translated. A new key/placeholder parity test covers all locales.

### Changed

- Docs: `menu_link_resolver_choices`, the `api` route loader and every `dashboard.css_class_options` key (including `section_*`, `section` and `divider`, which also provide rendering defaults) are documented in `docs/CONFIGURATION.md`.
- Dev: vitest and `@vitest/coverage-v8` upgraded to 4.1, happy-dom to 20 and vite to 8 (vitest 4 peer requirement).

## [2.4.1] - 2026-10-13

### Added

- **`dashboard.ui.header_action_variants`** (map, default `{}`): per-action button variant for the page header actions (block `dashboard_header_actions`), so a host can paint e.g. "Edit menu" as a secondary / ghost button while "Add item" stays primary, without string-replacing the rendered HTML. Keys: `export_all`, `import`, `new_menu` (index) and `export`, `copy`, `edit_menu`, `edit_config`, `reindex_positions`, `check_parent_cycles`, `add_item` (show / reorder). Values: `primary` | `secondary` | `ghost` | `danger` | `link`; a variant resolves to class-map key `button_<variant>`, else UiKit `ui.btn(variant)`. Unknown keys / variants are rejected at config load. Exposed in the `nowo_dashboard_menu_ui` Twig global (`header_action_variants`).
- **`dashboard.ui.classes.button_ghost`** class-map key (default `null` = `ui.btn('ghost')`), used by `header_action_variants` entries set to `ghost`.

Default output is byte-identical: unset actions keep their bundle variant (`button_primary` for New menu / Edit menu / Add item, `button_secondary` for the rest).

## [2.4.0] - 2026-10-13

### Security

- **Menu item external URLs:** the dashboard form now validates `externalUrl` with `Assert\Url` (`http` / `https` only). Rendered hrefs and JSON imports enforce a scheme allowlist (`http`, `https`, `mailto`, `tel`, or relative URLs): `javascript:`, `data:`, `vbscript:` … are rendered as `#` and dropped on import.
- **Dashboard access fails closed:** `DashboardAccessSubscriber` is now always registered. With `dashboard.enabled: false`, dashboard routes answer 404 even if `routes_dashboard.yaml` is imported; `security.access_roles: []` without a custom `security.access_checker` now denies access (it used to leave the dashboard open).

## [2.3.2] - 2026-10-13

### Fixed

- **dashboard.js no longer overrides the host's UX Autocomplete:** when the host Stimulus app has already registered `symfony--ux-autocomplete--autocomplete`, the script skips its esm.sh registration and does not inject the Tom Select CDN stylesheet (`tom-select.bootstrap5.css`), which painted Bootstrap styles over Tailwind / custom hosts and needed third-party CSP origins.

### Added

- **`dashboard.autocomplete_bootstrap`** (bool, default `true`): set `false` to never load UX Autocomplete or the Tom Select stylesheet from a CDN (exposed as `autocompleteBootstrap` in the `#nowo-dashboard-menu-config` island and the `nowo_dashboard_menu_autocomplete_bootstrap` Twig global).

## [2.3.1] - 2026-10-13

### Changed

- Repository: `.twig-cs-fixer.cache` is now git-ignored.

### Dependencies

- `nowo-tech/ui-kit-bundle` 1.9.1 → 1.11.0 (development lock; #84).
- `nowo-tech/form-kit-bundle` 2.6.0 → 2.7.1 (development lock; #85).
- `doctrine/orm` 3.7.4 → 3.7.5 (development lock; #86).

## [2.3.0] - 2026-10-13

### Added

- **Admin chrome hooks** (`nowo_dashboard_menu.dashboard.ui`, spec [`002-admin-chrome-hooks`](../specs/002-admin-chrome-hooks/spec.md)): hosts can theme the dashboard with config and blocks instead of copying page templates into `templates/bundles/`. All opt-in; the default markup is unchanged.
  - CSS class map `ui.classes.*` (37 keys: buttons, toolbar / search, tables and row actions, badges, menu properties panel, empty state, reorder panel, modal bodies). Unset keys keep the UiKit macro for `css_framework`. Twig function `dashboard_menu_ui_class(key, default)` and global `nowo_dashboard_menu_ui`.
  - Partial paths: `ui.partials.pagination` (UiKit `_pagination` compatible variables), `ui.partials.row_action_inner` (UiKit `_action_inner` contract), `ui.partials.modal` (shell used with `{% embed %}` by every dashboard modal; new default `dashboard/_modal.html.twig`).
  - Template map `ui.templates.*` (`index`, `show`, `show_items_reorder`, `menu_form_partial`, `item_form_partial`, `copy_menu_partial`, `import_partial`, `modals`): the controller renders the configured template, which can extend the bundle one and override blocks.
  - Switches: `include_ui_kit_css` (skip the `nowo-ui.css` append in `base.html.twig`), `header_actions_in_layout` (pages expose `nowo_dashboard_menu_header_actions` to the layout instead of rendering header / toolbar), `index_view: table`, `actions_column: last`, `row_action_display` (`icon` / `text` / `icon_text`), `region_attribute` (e.g. `data-testid` on the menus table, items table and sortable panel), `form_themes`.
  - Blocks in `index`, `show`, `show_items_reorder` and `_menu_dashboard_modals` (page header, header links / actions, search, toolbar, lists and tables, row actions, item cells, empty states, pagination, menu properties, sortable panel, each modal). New partials `_menu_properties.html.twig`, `_delete_confirm_body.html.twig`, `_pagination.html.twig`, `_row_action_inner.html.twig`; `_icons.html.twig` gains `by_name()`.
  - Modal bodies (menu / item / copy / import partials and the Live item form) honour `modal_form`, `modal_content`, `modal_section` and `modal_actions`; with `modal_actions` set they render Cancel + Submit in that footer.
- Translations (31 locales): `dashboard.table_code`, `table_name`, `table_items`, `table_context`, `no_permission_keys`, `unanimous`, `non_unanimous`, `position_short`.
- Render tests with a real Twig environment (`DashboardChromeHooksTest`), config / value-object tests (`DashboardUiConfigTest`), translation presence test (`ChromeTranslationsTest`), compile check of every dashboard template.

### Fixed

- Show page: the "Unanimous" / "Non-unanimous" badges, "No permission keys" and the "Pos" prefix were hard-coded English; they are now translated (English output unchanged).

### Changed

- Rector 2.7 code-quality fixes applied to existing sources (`??=`, nullsafe operator, `__DIR__` path); `tests/Kernel/NoOpPostGenerateSchemaListener.php` is skipped by Rector (Doctrine calls its method).
- The legacy `window.__nowoDashboardMenuConfig` fallback in `dashboard.js` stays for the 2.x line (removal announced for 2.3.0 moved to 3.0, to keep this release BC).

## [2.2.4] - 2026-10-10

### Performance

- `MenuUrlResolver` no longer calls `RouterInterface::getRouteCollection()` to find the path variables of each menu route. It reads them from the generator's compiled table (`url_generating_routes.php`), so the routing resources (attribute scanning included) are not reloaded on every request: ~200–500 ms per page with the sidebar under PHP-FPM on an app with ~3k routes. Routers without a compiled cache keep the previous fallback.
- `dashboard_menu_config()` reuses the menu rows already loaded by `dashboard_menu_tree()` (new `MenuTreeLoader::loadMenu()`), instead of an extra ORM query and entity hydration per request.
- Raw menu rows are memoized on the main request attributes (worker-safe), so the tree and its config share one cache / DB read per request.

### Fixed

- Empty branches are pruned again, as documented in USAGE: sections and links whose database children are all hidden by the permission checker are removed. `had_children` was computed on a by-value copy (never set) and after permission filtering.
- The raw menu query and hydration now include `class_section_label`, `class_section` and `class_divider` (tree cache key bumped to `nowo_dashboard_menu.tree.v2.`).

## [2.2.3] - 2026-10-09

### Fixed

- Admin dashboard translations: `dashboard.yes` (menu properties on the show / reorder pages) and the listing pagination text (`dashboard.showing_from_to_of_total`) were translated outside the `NowoDashboardMenuBundle` domain and printed raw; the item table header was a hard-coded English `Label (xx)` (now `form.menu_item_type.label_locale`); the menu form title / submit used English strings as keys (`Edit menu`, `Update`…) instead of `dashboard.edit_menu` / `dashboard.update`…
- The menu icon on the dashboard list, show and reorder pages renders like item icons (`ux_icon` for `lib:name`, data-icon fallback) instead of a bare 🔣.
- Regression test `AdminTemplatesTranslationDomainTest`: bundle keys must use the bundle domain unless the template declares `trans_default_domain`.

## [2.2.2] - 2026-10-09

### Changed

- CSP: inline `<script>` / `<style>` in `dashboard/layout.html.twig` (`dashboard_head`, i18n script), `dashboard/show.html.twig`, `dashboard/show_items_reorder.html.twig` and the profiler panel `Collector/dashboard_menu.html.twig` now carry `nonce="…"` (request attribute `csp_nonce`; the profiler panel prefers Symfony's `csp_script_nonce`). `dashboard.js` copies the nonce onto the icon-selector `<script>` it injects (new `resolveCspNonce()` helper in `config.ts`, with tests); its own `<script src>` tag in `base.html.twig` carries the nonce too. Added a template scan test (inline blocks must declare the nonce; no inline event handlers).

## [2.2.1] - 2026-10-09

### Dependencies

- Bundle lockfile: `doctrine/orm` 3.7.4, `doctrine/dbal` 4.5.0, `nowo-tech/form-kit-bundle` 2.6.0, `nowo-tech/ui-kit-bundle` 1.9.1, Symfony 7.4.20; dev `phpstan/phpstan` 2.3.1, `phpstan/phpstan-symfony` 2.1.0, `rector/rector` 2.7.0, `igor-php/igor-php` 0.10.1.
- Demo (`demo/symfony8`): Symfony 8.1.8, `doctrine/orm` 3.7.4, `symfony/ux-twig-component` 3.5.1, `twig/twig` 3.30.0; regenerated `config/reference.php`.

## [2.2.0] - 2026-10-07

### Added

- **CSP-safe config island:** dashboard templates now emit a single `<script type="application/json" id="nowo-dashboard-menu-config">` JSON island (from `dashboard/base.html.twig`, block `nowo_dashboard_menu_config_island`) instead of inline `window.__nowoDashboardMenuConfig = Object.assign(...)` scripts. Page templates (`index`, `show`, `show_items_reorder`, `item_form`) provide their data through the top-level Twig variable `nowo_dashboard_menu_page_config`, merged with `cssFramework` into the island. JSON is encoded with `JSON_HEX_TAG|AMP|APOS|QUOT`.
- `config.ts` (`readConfigIsland`, `readDashboardMenuConfig`) with Vitest tests (100% coverage) and a PHPUnit guard test (`CspSafeConfigIslandTest`).

### Changed

- `dashboard.js` / `dashboard.ts` read config from `#nowo-dashboard-menu-config`; island values win over the legacy global.
- `cssFramework` is now also emitted when the host sets `layout_template` to its own layout (it is rendered from `base.html.twig`, not `layout.html.twig`).

### Deprecated

- Reading `window.__nowoDashboardMenuConfig` is kept as a fallback for one minor (removed in 2.3.0). Hosts that rewrote the inline script (e.g. `KitInlineConfigScriptSubscriber`) can drop that workaround for dashboard-menu.

[2.2.0]: https://github.com/nowo-tech/DashboardMenuBundle/releases/tag/v2.2.0

## [2.1.14] - 2026-09-27

### Added

- **REQ-CS-008:** `igor-php/igor-php` (require-dev only), root `igor.json`, Composer/`Makefile` `igor` target, and `release-check` wiring for FrankenPHP worker-state audit.

### Changed

- **Worker safety (Igor):** justified `// @igor-ignore` annotations and/or `ResetInterface` / request-scoped fixes so `make igor` passes on package `src/`.

[2.1.14]: https://github.com/nowo-tech/DashboardMenuBundle/releases/tag/v2.1.14

## [2.1.13] - 2026-09-24

### Added

- **`DashboardMenuWorkerStateSubscriber`:** at the start of every main request, clears `MenuRepository`, `MenuTreeCacheInvalidator`, and `MenuUrlResolver` memos (and optional dev `DashboardMenuDataCollector` / `MenuQueryCounter`), and resets the menu entity manager when a previous request closed it. Bundle-owned state stays correct in FrankenPHP worker mode even with `reset_kernel: false` / without `services_resetter`. Cache versions are read once per request from the shared PSR-6 pool, so bumps from other workers are seen on the next request.
- **Docs:** [`docs/FRANKENPHP-WORKER-AUDIT.md`](FRANKENPHP-WORKER-AUDIT.md) — full worker-mode audit (scenarios A/B) and remediation notes.

### Fixed

- **`MenuUrlResolver`:** the href memo is keyed by the current `Request` object (`WeakMap`), so hrefs computed from one request's locale, route params, host or service resolver can no longer leak into the next request when no reset runs. Items without id (dynamic links) and calls without a request are no longer memoized (removes the `spl_object_id()` collision risk).
- **QA:** fixed PHPStan findings (0 errors at level 8); `src/Form` is analysed again (no longer excluded).

### Notes

- Hosts that disable Symfony's service resetter under worker mode must still clear the **Doctrine identity map** between requests (application responsibility). Use a **shared** cache pool (e.g. Redis) across workers so tree-cache version bumps propagate.

[2.1.13]: https://github.com/nowo-tech/DashboardMenuBundle/releases/tag/v2.1.13

## [2.1.12] - 2026-09-21

### Fixed

- **Auto-tag compiler passes:** `AutoTagPermissionCheckersPass` and `AutoTagMenuLinkResolversPass` skip **deprecated** service definitions (same as abstract and synthetic) without autoloading the class. A retired checker or link resolver marked `setDeprecated()` no longer enters the dashboard dropdown or the tagged locator.

### Notes

- **No API or configuration changes.** Explicit tags on a non-deprecated service still work. Clear the Symfony cache after upgrade so the container is rebuilt.

[2.1.12]: https://github.com/nowo-tech/DashboardMenuBundle/releases/tag/v2.1.12

## [2.1.11] - 2026-09-17

### Fixed

- **Menu links during controller forwards:** `MenuUrlResolver` and `MenuExtension` use the **main** (browser) request for `_route_params` / permission context instead of the current sub-request. Forwards that replace attributes and drop `_route_params` no longer produce `href="#"` and broken sidebars. Loose path attributes on the sub-request are still used as a fallback.
- **Doctrine ORM 3.7:** use `\SortDirection` in `#[ORM\OrderBy]` and QueryBuilder instead of `"ASC"` strings (`Menu::items`, `MenuItem::children`, repositories). Removes the deprecation from doctrine/orm (`ClassMetadata` / issue 11313).

### Changed

- **Composer:** `doctrine/orm` is now **`^3.7`** (drops ORM 2.x and 3.0–3.6). Required to pass `SortDirection` into mapping and `QueryBuilder::orderBy()`.

### Notes

- Hosts on Doctrine ORM below 3.7 must upgrade ORM together with this bundle (see [UPGRADING.md](UPGRADING.md)).

[2.1.11]: https://github.com/nowo-tech/DashboardMenuBundle/releases/tag/v2.1.11

## [2.1.10] - 2026-08-25

### Fixed

- **`SearchQueryType`:** tag the dashboard list search form as `form.type` so FormKit `FormOptionsMerger` is injected. Without the tag, Symfony instantiates the type without the merger and `/admin/menus/` returns HTTP 500. Hosts that registered this class themselves can drop the override.
- **PHPStan:** place `getAppRoutes()` PHPDoc on the correct method; ignore `chdir()` in the migration command PHPUnit test (not a FrankenPHP worker).
- **Tests:** TestKernel no-ops Symfony Doctrine schema listeners so `SchemaTool` works with ORM 3.6.8 + DBAL 4.4 (`Schema::edit()` is DBAL 4.5-dev).

### Changed

- **QA:** `.dockerignore` excludes demo MySQL data and caches from the PHP image build context.

### Notes

- **No API or configuration changes** for integrators unless noted above.

[2.1.10]: https://github.com/nowo-tech/DashboardMenuBundle/releases/tag/v2.1.10

## [2.1.9] - 2026-08-24

### Changed

- **Demos:** MySQL env policy in FrankenPHP stack (REQ-DEMO-011).
- **QA:** add `phpstan-frankenphp` extension (REQ-CS-005).
- **Docs:** PHP-FIG PSR evaluation (REQ-CS-007).
- **Style:** PHP CS Fixer alignment.

### Notes

- **No API or configuration changes** for integrators unless noted above.

[2.1.9]: https://github.com/nowo-tech/DashboardMenuBundle/releases/tag/v2.1.9

## [2.1.8] - 2026-08-20

### Documentation

- **UPGRADING.md:** `AllowAllMenuPermissionChecker` stays the item-level default (changing it would be breaking). Production hosts must assign `PermissionKeyAwareMenuPermissionChecker` (or a custom checker) **per menu** in the dashboard; the Flex recipe cannot switch stored menus.

## [2.1.7] - 2026-08-20

### Security

- **Flex recipe:** `when@prod` keeps `ROLE_ADMIN` / `allow_unauthenticated: false`; document **must-wire** `PermissionKeyAwareMenuPermissionChecker` for sensitive menu items. REQ-SEC-004 **Pass (good)**.

## [2.1.6] - 2026-08-19

### Security

- **Flex recipe:** ship `security_nowo_dashboard_menu.yaml` access rules (REQ-SEC-004). Prefer **`^2.1.6`** over `v2.1.5` for recipe install.

## [2.1.5] - 2026-08-19

### Security

- **Flex recipe:** `security.access_control` for dashboard menu routes (REQ-SEC-004).

## [2.1.4] - 2026-08-19

### Security

- **CI:** run `composer audit --locked` after dependency install (REQ-SEC / P3).

[2.1.4]: https://github.com/nowo-tech/DashboardMenuBundle/releases/tag/v2.1.4

## [2.1.2] - 2026-08-18

### Changed

- **Demos:** pin `nowo-tech/hot-reload-bundle` to `^1.4` with FrankenPHP Mercure/`hot_reload` (`dev`/`test` only).

[2.1.2]: https://github.com/nowo-tech/DashboardMenuBundle/releases/tag/v2.1.2

## [2.1.1] - 2026-08-10

### Changed
- **`MenuRepository::findOneByCodeAndContext`**: request-scoped memoization (including negative/`null` hits) so setup detectors + Twig `dashboard_menu_config` do not re-query the same `dashboard_menu` row many times per HTML request.
- **`MenuRepository`** implements Symfony **`ResetInterface`** (`kernel.reset`) for FrankenPHP / long-lived workers.
- **`MenuCacheInvalidationSubscriber`**: clears the repository memo after menu/item persist, update, or remove so lookups cannot stay stale within the same request after a write.

### Documentation
- USAGE / UPGRADING: request memo + FrankenPHP notes; RELEASE target **2.1.1**.

## [2.1.0] - 2026-08-10

### Added
- **`MenuCurrentMatcherInterface`** (tag `nowo_dashboard_menu.current_matcher`, autoconfigure): host services OR'd with the default path+query current match in `CurrentRouteTreeDecorator`.
- **`AbstractRoutePrefixMenuCurrentMatcher`**: map menu item route name → request `_route` prefixes (index → `*_section`, kit families).
- USAGE: [Current item matchers](USAGE.md#current-item-matchers).

## [2.0.1] - 2026-08-04

### Added
- **REQ-TWIG-004:** require `twig/extra-bundle` + `twig/string-extra`; `make check-twig-extra` in `release-check`; demos register `TwigExtraBundle`.
- **Twig-CS-Fixer:** `vincentlanglet/twig-cs-fixer`, `.twig-cs-fixer.php`, `composer twig:lint` / `twig:fix`.
- Unit coverage for `DashboardMenuExtension::prependFormKitDefaults` (css_framework mapping + `dashboard_menu` profile seed).

### Fixed
- **CI:** matrix aligned with **REQ-SF-001** minimum floor — PHP **8.2+**, Symfony **7.4** / **8.0** / **8.1** (no Symfony 6.x; FormKit requires `^7.4 || ^8.0`). Coverage gate uses PHP 8.2 + Symfony 7.4.

### Documentation
- README / INSTALLATION / UPGRADING: PHP 8.2+ and Symfony 7.4+ floor; Twig Extra host notes.

## [2.0.0] - 2026-08-04

### Added

- **FormKitBundle:** depend on [`nowo-tech/form-kit-bundle`](https://github.com/nowo-tech/FormKitBundle) `^2.0`. Dashboard form types use `FormOptionsTrait` + profile `dashboard_menu` (`#[FormKitConfig]`). Extension prepends that profile (and maps `dashboard.css_framework` → FormKit `css_framework`) without changing the host `default_profile`. Form types are tagged `form.type` so `FormOptionsMerger` is injected.
- Flex recipe registers **UiKit** + **FormKit** and ships optional `nowo_form_kit.yaml` stub. The Symfony 8 demo registers both kits.

### Changed

- **REQ-UI-001-kit:** Dashboard Twig now composes **[UiKitBundle](https://github.com/nowo-tech/UiKitBundle)** (`nowo-tech/ui-kit-bundle` `^1.4`) instead of a local `_ui_macros.html.twig` / vendored `nowo-ui.css`.
- Twig import: `{% import '@NowoUiKitBundle/macros/ui.html.twig' as ui %}`.
- Stylesheet package: `asset('css/nowo-ui.css', 'nowo_ui_kit')` (dashboard JS stays on `nowo_dashboard_menu`).
- When UiKit is installed and the host has not set `nowo_ui_kit` explicitly, `DashboardMenuExtension` prepends `nowo_ui_kit.css_framework` / `icon_set` from `dashboard.css_framework` / `icon_set` so kit macros keep working without editing every call site.
- Dashboard form field chrome comes from FormKit (no hardcoded `form-control` / `form-select` on widgets); UiKit remains for buttons, toolbars, modals, and layout.
- Symfony package constraints raised to **`^7.4 || ^8.0`** (aligned with FormKitBundle); PHP `>=8.2 <8.6` (Symfony 6.x no longer supported).
- **Dashboard Twig (aligned with BreadcrumbKit):** `base.html.twig` no longer redefines nested `nowo_ui_styles` / `nowo_ui_scripts` / `nowo_ui_content` (avoids replacing layout CDN / dropping modals). `dashboard.js` loads once from `base`; layout adds UiKit modal/input CSS guards. Form partials use class `dm-dashboard-form`.

### Removed

- `src/Resources/views/dashboard/_ui_macros.html.twig`
- `src/Resources/public/css/nowo-ui.css`
- **Demo Symfony 7:** removed `demo/symfony7/`; in-repo Docker demo is **`demo/symfony8` only**.

### Documentation

- [UPGRADING.md](UPGRADING.md): From 1.0.x to 2.0.0 (FormKit + UiKit migration).
- [INSTALLATION.md](INSTALLATION.md), [RELEASE.md](RELEASE.md), README: Symfony `^7.4 || ^8.0`, Composer `^2.0`, single demo.

## [1.0.5] - 2026-08-01

### Added

- **`nowo-ui.css`**: real modal overlay for `css_framework: custom` stacks — fixed backdrop, centered dialog, `body.nowo-modal-open { overflow: hidden }`, and minimal `.btn-close` styling. Scoped to `.nowo-ui-modal-open` so Bootstrap stacks are unaffected.
- **`dashboard.ts` `initNowoModals()`**: target id now resolved from `data-nowo-modal-open` (if non-empty) or `data-nowo-modal-target` (leading `#` stripped), matching macro output. After opening, dispatches a synthetic `show.bs.modal` Event with `relatedTarget` set to the opener button (via `Object.defineProperty`) so existing form-loading listeners work without Bootstrap being present.
- **`docs/INSTALLATION.md`**: new section "Using css_framework: custom (Bootstrap-free hosts)" covering `assets:install`, CSS token remapping, and modal JS behaviour.

## [1.0.4] - 2026-07-30

### Changed

- **`nowo-ui.css`**: colours use `--nowo-ui-*` custom properties (defaults unchanged: slate/blue). Hosts remapped under `.kit-admin` without forking templates.

### Documentation

- [USAGE.md](USAGE.md) — theming via `--nowo-ui-*` tokens
- [UPGRADING.md](UPGRADING.md) — From 1.0.3 to 1.0.4

## [1.0.3] - 2026-07-30

### Changed

- Dashboard menus index: list filter row matches admin list UX (search input + Filter + always-visible Clear filters), separate from Export/Import/New toolbar.
- Added `dashboard.filter` and `dashboard.clear_filters` translation keys (kept `dashboard.search` / `dashboard.clear` for BC).
- Semantic CSS: `.nowo-ui-search` / `.nowo-ui-search__input`; Twig macros `search_form()` / `search_input()`.

## [1.0.2] - 2026-07-29

### Added

- **REQ-DOCS-017:** FrankenPHP Friendly Worker Mode banner in the root README (`docs/images/frankenphp-friendly.png`).
- **REQ-MAKE-003:** Aggregate `demo/Makefile` with canonical `up` / `down` / `update-bundle` (and per-demo / `DEMO=` helpers), plus `demo-smoke`.

### Changed

- **Demos (REQ-MAKE-010 / REQ-DEMO-005):** Symfony 7/8 demo Makefiles prefer Compose V2 at the top, include `update-deps` in `.PHONY`, and print Waiting/Installing messages during `up`.

### Documentation

- [UPGRADING.md](UPGRADING.md): 1.0.1 → 1.0.2.
- [RELEASE.md](RELEASE.md): release target **1.0.2**.

## [1.0.1] - 2026-07-29

### Added

- **REQ-UI-001:** `dashboard.css_framework` (default `bootstrap5`) and `dashboard.icon_set` (default `bootstrap-icons`); Twig globals `nowo_dashboard_menu_css_framework` / `nowo_dashboard_menu_icon_set`.
- **REQ-ASSETS-004:** named Symfony asset package `nowo_dashboard_menu` (`PrependExtensionInterface`); new require `symfony/asset`.
- Twig `_ui_macros.html.twig` / `_icons.html.twig`, `dashboard/base.html.twig`, and semantic `nowo-ui.css` for framework-agnostic dashboard markup.
- Dashboard pages extend `base.html.twig` and use `ui` / `icons` macros (Bootstrap classes remain for the default stack).
- `dashboard.js`: `cssFramework` on `window.__nowoDashboardMenuConfig`; generic modal handler for non-Bootstrap stacks (`data-nowo-modal-open` / `data-nowo-modal-close`).
- **REQ-TEST-009:** Vitest + `make test-ts` + `.scripts/ts-coverage-percent.sh` (logger.ts 100%).
- **REQ-MAKE-007:** `make down-dev`.

### Changed

- Demo/fallback `layout.html.twig` loads CDN assets by `css_framework` and serves bundle CSS/JS via the named package.

### Documentation

- [CONFIGURATION.md](CONFIGURATION.md), [USAGE.md](USAGE.md), [UPGRADING.md](UPGRADING.md): CSS stack, named package, and host-layout integration (`parent()`).

## [1.0.0] - 2026-07-29

### Added

- **Stable 1.0 API:** First major release. Public configuration, Twig helpers (`dashboard_menu_tree`, `dashboard_menu_href`, `dashboard_menu_config`), JSON API, dashboard CRUD, and documented extension points follow [Semantic Versioning](https://semver.org/); breaking changes will require a new major version.

### Changed

- **Packaging:** Consumers should require `nowo-tech/dashboard-menu-bundle: ^1.0`. Runtime behaviour matches the mature **0.3.50** line (no intentional BC break from 0.3.50).
- **Deprecation metadata:** `dashboard.required_role` deprecation version bumped to `1.0` (prefer `security.access_roles`).

### Documentation

- [UPGRADING.md](UPGRADING.md): 0.3.x → 1.0.0.
- [RELEASE.md](RELEASE.md), [INSTALLATION.md](INSTALLATION.md): 1.0 release target and Composer constraint.

## [0.3.50] - 2026-07-29

### Changed

- **Makefiles (REQ-MAKE-010):** prefer Docker Compose V2 (`docker compose`) with fallback to `docker-compose` V1 in the root and Symfony 7/8 demo Makefiles; demo targets consistently use `$(COMPOSE)`.

### Fixed

- **Demos:** PHP CS Fixer alignment in `config/reference.php` stubs (Symfony 7/8).

### Documentation

- [UPGRADING.md](UPGRADING.md): 0.3.49 → 0.3.50 (no API or schema changes).

## [0.3.49] - 2026-07-29

### Fixed

- **Makefiles (REQ-MAKE-009):** soft-include (`-include`) monorepo `update-deps` helpers so standalone GitHub Actions checkouts do not fail when `../.scripts/` is absent.
- **Security DI:** `DashboardMenuSecurityPass` registers `DashboardAccessSubscriber` with an explicit class name (Symfony definition class), with unit coverage for the tag/class.

### Documentation

- [UPGRADING.md](UPGRADING.md): 0.3.48 → 0.3.49 (no API or schema changes).

## [0.3.48] - 2026-07-29

### Added

- **Security (REQ-UI-002):** canonical `security.access_roles` (default `ROLE_ADMIN`), optional `access_checker`, `allow_unauthenticated` (demo/dev only); `DashboardMenuAccessCheckerInterface` + Configurable/AllowAll checkers; `DashboardMenuSecurityPass`.
- **Docs (REQ-DOCS-005 / REQ-TEST-003):** TOC on long docs; [`COVERAGE.md`](COVERAGE.md) for the PHPUnit coverage gate.
- **Tooling (REQ-REL-003 / REQ-MAKE-002 / REQ-TEST-003 / REQ-TEST-011):** `check-open-prs`, `coverage-check` (fail-under 99%), `demo-smoke` in `release-check`.

### Changed

- **Config BC:** `dashboard.required_role` maps to `security.access_roles` (deprecated config node). Default access is no longer open when `required_role` was unset.
- **DI (REQ-DI-001 / REQ-OBS-001):** `ImportExportRateLimiter` uses `Psr\Clock\ClockInterface` and optional `LoggerInterface`.
- **CI / PHPUnit (REQ-SF-005):** `SYMFONY_DEPRECATIONS_HELPER=max[direct]=0`.
- **Demos (REQ-DEMO-010):** Symfony 8 FrankenPHP image `1-php8.5-alpine`; demos set `security.allow_unauthenticated: true`.
- **Dependencies:** Dependabot bumps (PHPStan, PHP CS Fixer, Rector, `actions/cache` v6).
- **Demos / QA:** `demo/Makefile` `release-check` runs update + HTTP verify (no nested path-repo PHPUnit coverage); drop redundant `demo` exclude from `phpunit.xml.dist` that broke coverage walks via Composer path symlinks.

### Documentation

- [UPGRADING.md](UPGRADING.md): 0.3.47 → 0.3.48 (security config migration).
- [CONFIGURATION.md](CONFIGURATION.md), [SECURITY.md](SECURITY.md), [GITHUB_CI.md](GITHUB_CI.md): security + coverage gate notes.

## [0.3.47] - 2026-07-24

### Fixed

- **PHPStan:** cleared `phpstan-baseline.neon` and resolved previously ignored findings across `src/` and `tests/` (redundant type guards, iterable PHPDoc, Twig path parameter casting, cycle detector null parent handling, and unit-test mock typing).

### Changed

- **Dev tooling:** require `nowo-tech/phpstan-frankenphp` and include its classic/worker rulesets from `phpstan.neon.dist`; keep an empty committed `phpstan-baseline.neon` for future ignores.
- **Dependencies:** bumped root and demo `composer.lock` (e.g. Doctrine Bundle, PHP CS Fixer).

### Documentation

- [UPGRADING.md](UPGRADING.md): 0.3.46 → 0.3.47 (no API or schema changes).
- [DEVELOPMENT.md](DEVELOPMENT.md): note PHPStan FrankenPHP rulesets and baseline file.

## [0.3.46] - 2026-07-22

### Changed

- **Demos (Symfony 7/8):** FrankenPHP classic vs worker is selected with **`FRANKENPHP_MODE`** (`.env` / Compose; default `worker`), independent of `APP_ENV`. Entrypoint extracted to `docker/entrypoint.sh` (no longer an inline Dockerfile script).

### Documentation

- [DEMO-FRANKENPHP.md](DEMO-FRANKENPHP.md), [DEMO.md](DEMO.md), and README: document `FRANKENPHP_MODE` and align overview / troubleshooting with the entrypoint.
- [UPGRADING.md](UPGRADING.md): 0.3.45 → 0.3.46 (no API or schema changes).

## [0.3.45] - 2026-07-20

### Fixed

- **CI (Symfony 8 matrix):** set Composer `platform.php` to **8.4.1** (not `8.4`) so Symfony **8.1** packages that require `php >=8.4.1` resolve on PHP 8.4/8.5 runners.

### Changed

- **CI / Actions:** bumped `actions/checkout` to v6, `codecov/codecov-action` to v6, and `softprops/action-gh-release` to v3 (workflows `ci.yml`, `release.yml`, `sync-releases.yml`).
- **Dependencies:** bumped root and Symfony 7 demo `composer.lock` (e.g. PHP CS Fixer).

## [0.3.44] - 2026-07-20

### Added

- **REQ-GIT-001 (no Cursor co-author):** `.scripts/check-no-cursor-coauthor.sh`, `.scripts/strip-cursor-coauthor-from-history.sh`, `.githooks/commit-msg`, Cursor rule `.cursor/rules/01-git-commits.mdc`, and docs [`GITHUB_CI.md`](GITHUB_CI.md).
- **CI:** `git-hygiene` job in `.github/workflows/ci.yml` runs the co-author check on full history.
- **Makefile:** `setup-hooks`, `check-no-cursor-coauthor`, `strip-cursor-coauthor-from-history`; `release-check` depends on `check-no-cursor-coauthor`.
- **Code of Conduct:** Contributor Covenant at repository root (`CODE_OF_CONDUCT.md`).

### Changed

- **PHPUnit coverage (`phpunit.xml.dist`):** exclude dashboard HTTP UI, selected compiler passes / heavy services, and Google Translate CLI from the aggregate Clover gate (manual/integration-only surfaces).
- **Docs:** README links to `GITHUB_CI.md` and Code of Conduct; CONTRIBUTING documents hooks and REQ-GIT-001; RELEASE reminds to re-run the co-author check before push.

### Fixed

- **Demos:** PHP CS Fixer alignment in `config/reference.php` stubs after the 0.3.43 release (Symfony 7/8).

## [0.3.43] - 2026-07-14

### Added

- **Menu tree cache invalidation:** `MenuTreeCacheInvalidator` bumps a per-`menu.code` version counter in the configured PSR-6 pool; `MenuCacheInvalidationSubscriber` invalidates on Doctrine `postPersist` / `postUpdate` / `postRemove` for `Menu` and `MenuItem` (including menu `code` renames).

### Changed

- **Frontend menu performance:** `CurrentRouteTreeDecorator` precomputes `href` on link/service nodes; Twig uses `node.href` (fallback `dashboard_menu_href(item)` for custom trees). `MenuUrlResolver` memoizes hrefs per request and implements **`ResetInterface`** (FrankenPHP worker-safe).
- **Cache reads:** `MenuTreeCacheInvalidator` memoizes version lookups per request (also **`ResetInterface`**) so repeated `loadTree()` calls for the same menu code avoid extra pool reads. Tree cache keys include the version suffix (`.v{N}`).

### Fixed

- **Stale menu cache:** edits in the dashboard, import, or Live Component now invalidate cached trees immediately instead of waiting for TTL.

### Changed (demos / tooling)

- **Demos:** bumped dev dependencies in Symfony 7/8 `composer.lock` (e.g. PHP CS Fixer, Rector); `reference.php` stub alignment.
- **Repository:** `.gitignore` excludes `.cursor/sandbox.json`.

## [0.3.42] - 2026-07-09

### Changed

- **Demos (Symfony 7/8):** `Makefile` sets default **`SERVICE_PHP`** and **`COMPOSE`** variables before including the shared `update-deps` script (`REQ-MAKE-008`).
- **Demos (Symfony 8):** bumped Symfony components to **8.1.1** in `composer.lock`; regenerated `config/reference.php` (`_instanceof` array typing).

### Fixed

- **Demos:** PHP CS Fixer alignment in `config/reference.php` stubs (Symfony 7/8).

## [0.3.41] - 2026-07-09

### Added

- **Spec-driven development:** GitHub Spec Kit baseline (`specs/001-baseline/`), Cursor Agent skills (`.cursor/skills/speckit-*`), and docs [`SPEC-DRIVEN-DEVELOPMENT.md`](SPEC-DRIVEN-DEVELOPMENT.md) / [`SPEC-KIT.md`](SPEC-KIT.md).
- **CI:** CodeRabbit review workflow (`.github/workflows/coderabbit.yml`) and repository config (`.coderabbit.yaml`).
- **Makefile:** `update-deps` target via shared include (`REQ-MAKE-008`).

### Changed

- **CI:** test matrix now includes Symfony **7.4** and **8.1** (PHP 8.4+ required for Symfony 8.x; PHP 8.2/8.3 excluded from 8.0/8.1 jobs).
- **Composer:** corrected `homepage` / `support` URLs in `composer.json` to `nowo-tech/DashboardMenuBundle` casing.
- **Translations:** refreshed **de**, **fr**, **it**, **nl**, and **pt** message catalogues (alignment with en/es keys).
- **Dependencies:** bumped Symfony, Doctrine ORM, and dev tooling in root and demo `composer.lock` files.

### Documentation

- **README:** Symfony compatibility badges (6.0+, 7.4+, 8.0, 8.1+); links to spec-driven development docs; corrected IconSelectorBundle URL casing.

## [0.3.40] - 2026-04-15

### Changed

- **Demos (Symfony 7/8):** `docker-compose.yml` sets explicit **`dns`** (`8.8.8.8`, `8.8.4.4`) on the PHP service to reduce **Docker/WSL** failures resolving `repo.packagist.org` during `composer` operations inside the container.

### Fixed

- **Doctrine ORM:** `Menu` entity mapping declares the `(code, attributes_key)` unique constraint with the **`#[ORM\UniqueConstraint]`** class attribute instead of **`uniqueConstraints`** on **`#[ORM\Table]`**, removing the ORM 3.x deprecation and aligning with ORM 4.0 expectations (no schema change).

## [0.3.39] - 2026-04-13

### Added

- **CI:** workflow to validate semantic PR titles (`pr-lint.yml`); scheduled stale issues/PRs (`stale.yml`).
- **Dependabot:** grouped version updates for `symfony/*` and `phpstan/*`.
- **GitHub Copilot:** repository instructions in `.github/copilot-instructions.md`.

### Changed

- **Composer:** allow **Symfony UX 3.x** alongside 2.x for `symfony/ux-autocomplete` (`^2.33 || ^3.0`) and `symfony/ux-live-component` (`^2.32 || ^3.0`).

### Fixed

- **Twig (REQ-TWIG-001):** `TwigPathsPass` now **`prependPath()`** the app directory **`templates/bundles/NowoDashboardMenuBundle/`** when it exists, then **`addPath()`** the bundle views, and resolves **`twig.loader.native`** through **chained aliases** so method calls always target the real filesystem loader definition.

### Documentation

- **USAGE:** clarify override registration (`prependPath` / `addPath`) and REQ-TWIG-001 alignment.

## [0.3.38] - 2026-04-07

### Changed

- **Frontend menu (`menu.html.twig`):** when a **section** has **“Hijos de la sección colapsables: no”** (`sectionCollapsible === false`), child items are rendered as **sibling** `<li>` elements (same parent `<ul>` as the section header), not inside a nested `<ul>` under the section.
- **Collapsible sections with children:** markup matches **link rows with children** — `<a class="… menu-section-label-link">` for the heading (non-navigating; `tabindex="-1"`) plus the same chevron `button` as link items; optional `item_span_active` wrapper unchanged. **Sections without a collapse row** (always expanded / no children) still use a plain `<span>` for the label.
- **Menu macro:** additional Twig comments documenting depth limits, class resolution, and collapsible behaviour.

### Fixed

- **Dashboard import modal:** initial **GET** load now requests `?_modal=1` and `MenuDashboardController::import()` treats `_modal` in the **query** or **request** body as modal mode, so the response is `_import_partial.html.twig` instead of the full `import.html.twig` page (fixes broken layout inside the modal).

### Documentation

- **Demos (Symfony 7/8):** `base.html.twig` documents and styles `a.menu-section-label-link` (cursor, hover, `pointer-events`) so section headings do not look like normal menu links when global `a` rules apply.

## [0.3.37] - 2026-04-06

### Added

- **Menu link resolvers (`service` items):** `MenuLinkResolverInterface` for dynamic hrefs and optional virtual child links; compiler passes (`MenuLinkResolverPass`, `AutoTagMenuLinkResolversPass`); config `menu_link_resolver_choices`; optional `#[MenuLinkResolverLabel]` (or `DASHBOARD_LABEL` on the service class) for dashboard dropdown labels; persisted `MenuItem.link_resolver`; dashboard item form, import/export, `MenuTreeLoader` and `MenuUrlResolver` integration (resolver output merges with persisted children by `position`).
- **Menu CSS (dashboard config):** extra optional classes on `Menu` for section label, section block, section children wrapper, child items, child links, and dividers; exposed in `MenuConfigType` and frontend Twig via `MenuConfigResolver`.
- **Section items:** optional `section_collapsible` on `MenuItem` (inherit / yes / no), dashboard form field, and rendering support.
- **`DashboardRoutes`:** central route name constants plus `all()` map for Twig `dashboard_routes`. **`DashboardControllerTrait`:** shared referer-safe redirect and Bootstrap modal class resolution.

### Changed

- **Dashboard:** single `MenuDashboardController`; internal redirects and `generateUrl` use `DashboardRoutes`; modal sizes via `DashboardControllerTrait::resolveModalClasses`. **`MenuDashboardController::ROUTE_*`** remain as aliases of `DashboardRoutes::ROUTE_*` for backward compatibility.
- **Item form (`inherit_data` + Live Component):** `MenuItemType` passes `menu_item` into `MenuItemConfigType` so `buildForm()` sees the entity; `MenuItemBasicType` copies locale labels from the **root** form on submit (avoids `FormBuilder::getParent()`).
- **`MenuItemBasicType` service definition:** removed unused `TranslatorInterface` constructor argument (see UPGRADING if you override this service in the app).

### Fixed

- **Live item modal:** no more `Call to undefined method FormBuilder::getParent()` during template render when the Live Component auto-submits the form.

### Removed

- **Internal dead code:** unfinished `MenuCrudController` and `MenuItemController` (never listed in `routes_dashboard.yaml`; duplicated logic and omitted export/import routes).

## [0.3.36] - 2026-04-01

### Fixed

- **Dashboard sortable tree:** removed unnecessary margin on nested rows in `_sortable_tree_macro.html.twig` so the reorder list aligns more tightly.

### Changed

- **Code style / static analysis:** use imported `InvalidArgumentException` in dashboard controller and `MenuItemRepository`; `static` closures where safe (sortable tree builder, parent `EntityType` query builder); explicit `use function` imports in `ParentRelationCycleDetector`; remove unused `is_array` import in `MenuItemBasicType`; align form option arrays in menu/item types; `GoogleSyncTranslationsCommand` uses explicit `ENT_*` / `JSON_THROW_ON_ERROR` imports; `MenuImporter` phpdoc key order (`array<int|string, mixed>`).
- **Demos:** regenerated `demo/symfony7` and `demo/symfony8` `config/reference.php` stubs include `declare(strict_types=1);` at the top.

## [0.3.35] - 2026-04-01

### Added

- **Dashboard tree reorder (SortableJS):** dedicated page `GET .../{id}/items/reorder` (route `show_items_reorder`); `POST .../{id}/items/reorder-tree` (`items_reorder_tree`, CSRF) applies parent/position from a nested list payload. Menu detail **table** remains on `GET .../{id}` with a link to the reorder view. `MenuItemRepository::applyTreeLayout()` persists the tree; root `package.json` includes `sortablejs` (run `npm run build` when rebuilding bundle `dashboard.js` from source).
- **`dashboard_routes.show_items_reorder`** exposed via `MenuDashboardController::getDashboardRoutes()` for apps overriding dashboard Twig.
- **Twig partials:** `dashboard/show_items_reorder.html.twig`, `dashboard/_sortable_tree_macro.html.twig`, `dashboard/_menu_dashboard_modals.html.twig`, `dashboard/_dashboard_item_icon.html.twig` (optional UX Icons next to item labels in dashboard lists).
- **Bundle logger:** `announce()` for always-on console lines; Sortable move diagnostics when dashboard debug is enabled (`__nowoDashboardMenuConfig.debug`).
- **Sections at root only:** `MenuItemRepository::TREE_LAYOUT_SECTION_MUST_BE_ROOT`; tree apply, Sortable guards, and item forms keep `section` items at root; user-facing flash when a reorder is rejected (`dashboard.reorder_tree_section_not_root`).
- **Dashboard (menu detail):** action **Check parent cycles** next to re-index positions — POST with CSRF — reports via flash whether the persisted parent chain forms a loop (item ids shown).
- **Translations tooling:** new command `nowo_dashboard_menu:translations:google-sync` audits missing keys per locale using a base locale and can auto-translate missing strings with Google Translate API (`--translate-missing`, optional `--write`).
- **Import:** JSON import accepts a **root-level array** of menu blocks `[{ "menu": {...}, "items": [...] }, ...]`, equivalent to `{ "menus": [ ... ] }`. `MenuImporter::normalizeImportPayload()` performs the normalization; dashboard validation messages for invalid root arrays are translated (`dashboard.import_format_*`).

### Changed

- **Divider items:** optional label/translations are allowed (null or empty); persistence normalizes whitespace and no longer clears user-provided names. Dashboard forms show the label fields for dividers with a hint that a name is recommended but optional.
- **Dashboard menu detail (links column):** no longer resolves each item’s route URL via `dashboard_menu_href` in the table. The column shows `routeName` and `routeParams` only, avoiding Symfony router failures that added one flash error per row when mandatory parameters were missing.
- **Parent selector (item config):** disabled Symfony UX Autocomplete / Tom Select on the `parent` `EntityType` so choices always come from `query_builder` (excludes self and subtree). Remote autocomplete rebuilt the form without the editing item and could list the item as its own parent. Validation `validateParentNoCircular` now treats same parent/item by numeric id as well as strict `===`.

### Fixed

- **Sortable init vs. show-page guard:** `initMenuSortablePanel()` runs before the `__dmDashboardMenuShowBound` short-circuit so drag-and-drop reorder still works after in-app navigation (e.g. Turbo) from the table view to the reorder page.

## [0.3.34] - 2026-03-31

### Added

- **Repository governance files:** added `.github/CODEOWNERS`, `.github/PULL_REQUEST_TEMPLATE.md`, `.github/SECURITY.md`, and `.github/workflows/sync-releases.yml` to align with bundle standards and release operations.
- **Translation validation tooling:** added `.scripts/validate-translations.php` and root Makefile target `validate-translations` to validate bundle translation YAML files during QA/release checks.
- **Demo env policy files:** committed `demo/symfony7/.env.test` and `demo/symfony8/.env.test`, and expanded demo `.env.example` with `DEFAULT_URI` and documented `DATABASE_URL` guidance.

### Changed

- **Documentation structure:** normalized README `## Documentation` ordering and moved demo-related links under `### Additional documentation` (canonical format).
- **README tests section:** `## Tests and coverage` now explicitly reports PHP and non-applicable language coverage (`TS/JS N/A`, `Python N/A`).
- **Demo release flow:** demo aggregate `release-check` now runs `update-bundle` for all demos before coverage/verify steps.
- **Issue templates:** bug report template now references the correct package (`nowo-tech/dashboard-menu-bundle`).
- **Assets metadata:** added `packageManager` to root `package.json` (`pnpm@9.15.0`) to document/lock the expected package manager.

### Fixed

- **Database container exposure:** mysql services in root and demo compose files no longer expose host ports; access stays on Docker network only.
- **Coverage post-processing:** `make test-coverage` now executes the coverage parser safely and `.scripts/php-coverage-percent.sh` robustly parses ANSI-colored PHPUnit output.
- **Form reverse transform:** `MenuItemIconType` normalizes `position` empty input as string (`'0'`) in form submission, preventing `IntegerType` reverse-transform errors while preserving entity `int` mapping.
- **Demo gitignore policy:** demo `.gitignore` files are now categorized/commented and include archive patterns and local env exclusions required by standards.

### Documentation

- **README** & **docs/DEMO.md** — Demos: default **`APP_ENV=dev`** uses **Caddyfile.dev** (no PHP worker); worker mode documented as production-style. Default ports **8010** (symfony7) / **8011** (symfony8). Clarified that only **symfony7** and **symfony8** demos exist in-repo; Symfony **6.4** remains supported via Composer.
- **docs/DEMO-FRANKENPHP.md** — Example `bundles.php` aligned with **demo/symfony8** (Security, Doctrine, Migrations, Fixtures, Vite, Stimulus, Twig Inspector, UX Icons, Icon Selector, Autocomplete, Twig/Live Component).

## [0.3.33] - 2026-03-24

### Changed
- **Export payload completeness:** menu/item export now keeps schema keys present and exports `null` for empty values (instead of omitting keys), improving downstream parser stability.
- **Export key ordering:** exported associative objects are now emitted with stable alphabetical key order (including nested item objects) for deterministic snapshots and diffs.

### Fixed
- **Permission payload canonicalization:** item export no longer emits legacy `permissionKey`; only `permissionKeys` and `isUnanimous` are exported.
- **Exporter tests:** service tests now validate null-preserving exports and deterministic key ordering.

## [0.3.32] - 2026-03-24

### Added
- **Menu section/divider classes:** menu configuration now supports dedicated class selectors for item types `section` and `divider` (`classSection`, `classDivider`) with YAML-defined options (including `navigation-header` example for sections).
- **Dashboard form support:** menu configuration form now exposes editable fields for section and divider classes, aligned with existing class options UX.
- **Translations:** added bundle translation keys for the new menu config fields (`class section` / `class divider`) across all shipped locales.

### Changed
- **Resolved menu config/classes:** resolved menu classes now merge entity overrides for `section` and `divider`, including defaults from `dashboard.css_class_options`.
- **Menu rendering template:** `menu.html.twig` now applies configured `section` and `divider` classes at render time instead of relying only on hardcoded fallback classes.
- **Demo/recipe defaults:** Symfony 7 demo, Symfony 8 demo and Flex recipe now include/document `dashboard.css_class_options.section` and `dashboard.css_class_options.divider`.

### Fixed
- **Import/export parity:** menu import/export payloads now include `classSection` and `classDivider`, preventing class loss during round-trips.
- **Export permission payload:** item exports no longer emit legacy `permissionKey`; exports now include only `permissionKeys` (plus `isUnanimous`) as the canonical permission model.
- **Migration update flow:** `nowo_dashboard_menu:generate-migration --update` now adds missing DB columns `class_section` and `class_divider` when needed.
- **QA stability:** test suite no longer reports risky tests for dashboard/import/compiler/access scenarios after adding missing assertions.

## [0.3.31] - 2026-03-24

### Fixed
- **Dashboard import UX/performance:** import modal now submits with a normal POST (no AJAX flow), keeps submit-button double-click protection, and reports import format/errors through page flash alerts after redirect.
- **Import payload format guard:** dashboard import validates top-level JSON format before running importer logic; unsupported root arrays or malformed structures are rejected with explicit user-facing errors.
- **Create/import navigation flow:** after creating a menu (and on import redirects), dashboard returns to referer/index instead of forcing navigation to the new menu detail page.
- **Dashboard item list visibility:** menu item table "Route / URL" column now shows `permissionKeys` and unanimity state (`Unanimous` / `Non-unanimous`) to match the runtime permission model.
- **Static analysis/tests reliability:** phpstan errors across `src/` and `tests/` were resolved and coverage run no longer fails on `AutoTagPermissionCheckersPassTest` expectation drift.

## [0.3.30] - 2026-03-24

### Fixed
- **Import duplicate menus:** `menus` payloads that repeated the same `code` + context block are deduplicated (single import). Dashboard `dashboard.js` guards against registering modal listeners twice when the script is loaded more than once, avoiding a double POST on one submit.
- **Base menu protection:** base menus can no longer be deleted from the dashboard. Editing is restricted: when a menu is marked as base, its persisted fields are treated as immutable and only unsetting the `base` flag is allowed.
- **Dashboard actions for base menus:** dashboard menu list and menu detail views hide destructive/configuration actions for base menus (`delete`, `edit config`) to match backend protection rules.

## [0.3.29] - 2026-03-23

### Added
- **Item permissions model:** dashboard item configuration now uses `permissionKeys` (multiselect array) and `isUnanimous` (AND/OR mode) as the primary permissions model.
- **Bundle dashboard JS bootstrap:** `dashboard.js` now auto-registers Symfony UX Autocomplete (`symfony--ux-autocomplete--autocomplete`) on the detected `StimulusAppLike` and auto-loads Tom Select Bootstrap 5 CSS when needed.
- **Autocomplete diagnostics:** dashboard script now emits explicit debug traces for Stimulus app detection, autocomplete controller registration, and Tom Select CSS loading.

### Changed
- **Docs:** USAGE and CONFIGURATION now document multi-key permissions (`permissionKeys`) and aggregation mode (`isUnanimous`) including checker examples and import/export payload notes.
- **Item permission editor:** `permissionKeys` is now consistently configured as a multi-select autocomplete/tag field (`multiple` + Tom Select options), removing conflicting `expanded` behavior.
- **Demos (Symfony 7/8):** dashboard assets now explicitly register UX Autocomplete controller and include Tom Select CSS in app entrypoints.

### Fixed
- **Demo Symfony 8 dashboard layout:** added bundle dashboard layout override with `vite_entry_*('app')` so demo dashboard pages load the demo entrypoint consistently.
- **Integration test stability:** migration command `--dump` test no longer relies on fragile note line wrapping for `nowo_dashboard_menu.doctrine.connection`.

## [0.3.28] - 2026-03-23

### Changed
- **Menu permission checker form:** `MenuConfigType` now persists checker values as service ids/FQCN (ChoiceType `label => value` mapping), preventing human labels from being stored in `dashboard_menu.permission_checker`.
- **Permission checker resolution:** `MenuTreeLoader` now normalizes legacy checker labels to service ids using configured checker choices before resolving services, reducing fallback-to-allow-all in existing installations.
- **Web Profiler (Permission checks tab):** checker column now focuses on the resolved runtime checker (with fallback badge) and removes redundant selected-label text.
- **Web Profiler tabs:** collector panel tabs now update and restore URL hash fragments (`#nowo-dm-tab-*`) for direct links and refresh persistence.

### Fixed
- **Export/import consistency:** exports no longer propagate mislabeled checker values created via dashboard form submissions; newly saved menu configs keep canonical checker ids.
- **Tests:** updated form and extension tests for checker choice mapping and richer config snapshot expectations; full test and coverage suites remain green.

## [0.3.27] - 2026-03-23

### Added
- **Web Profiler (Configuration tab):** expanded with an explicit "effective config snapshot" table plus a full raw merged config JSON block, so the selected bundle configuration is unambiguous.
- **Web Profiler (Permission checks tab):** table now supports client-side sorting by key columns and shows combined checker details (`Selected / Resolved checker`) in one column.

### Changed
- **Permission checker resolution:** `MenuTreeLoader` now resolves checkers through a tagged service locator (`nowo_dashboard_menu.permission_checker`) instead of the full service container, improving reliability with private/autoconfigured services.
- **Demo fixtures (Symfony 7/8):** demos now exercise both checkers in different menus (`CustomDemoPermissionChecker` and `DemoMenuPermissionChecker`) to make behaviour and fallback diagnosis clearer.

### Fixed
- **Profiler diagnostics:** permission check records now expose clearer fallback/resolution context for selected checker vs resolved runtime checker.
- **Tests:** extension tests updated for the richer stored config snapshot; full test and coverage suites remain green.

## [0.3.26] - 2026-03-23

### Added
- **Demo permission checker:** support for permission expressions with `|` (OR), `&` (AND), and parentheses in demo checkers (Symfony 7/8), with inline usage examples in code comments.
- **Demo fixtures:** new menu items demonstrating expression-based permission keys (OR/AND + grouped expressions) in Symfony 7 and Symfony 8 demos.
- **Docs:** USAGE now documents demo expression syntax, supported tokens, precedence, and examples.

### Fixed
- **Import replace strategy:** replacing an existing menu now removes the full current item tree via repository lookup before re-import, avoiding duplicated links/items when importing the same menu JSON repeatedly.
- **Export payload stability:** `permissionChecker` (menu) and `permissionKey` (item) are now always present in exported JSON (including `null` values), so downstream tools/import flows do not lose those keys.
- **Tests:** importer/exporter unit tests aligned with the updated replace/export behaviour.

## [0.3.25] - 2026-03-20

### Fixed
- **Dashboard import modal:** AJAX import submit now follows redirects reliably and navigates back to the dashboard index after successful imports, avoiding a stuck modal state on `302` responses.
- **Dashboard item list:** item rows are rendered in deterministic tree order (parent/children traversal with sibling sort by `position`, then `id`) so visual ordering matches stored positions.
- **Dashboard table UX:** item `position` is displayed under the parent label to make ordering/debugging easier.
- **Tests:** migration command integration assertion for `--dump` output is now robust to Symfony console note line-wrapping.

### Changed
- **Performance (N+1 reduction):**
  - menu copy now clones items from a preloaded flat list in two passes (no recursive `getChildren()` lazy traversal),
  - descendant id resolution for item edit uses preloaded menu items + in-memory BFS,
  - import post-processing clears link fields for parents with children using an in-memory `hasChildren` map (no per-item lazy `children->count()`),
  - export-all loads items for all menus in a single repository query and groups in memory.

## [0.3.24] - 2026-03-20

### Fixed
- **Dashboard UI:** menu item labels are rendered using locale-resolved `MenuItem::getLabelForLocale()` (avoids empty base `label` when the user stores the text in per-locale translations).
- **Dashboard item forms:** “Add child” modal hides `type`, `icon` and `position` inputs and shows only `label` + per-locale translations (item type is fixed to Link in the form).
- **Dashboard item forms:** the icon section is rendered with a normal Symfony form (not LiveComponent) so the icon-selector widget refreshes reliably when the modal content changes.
- **Dashboard item forms:** label validation accepts either a non-empty base label or at least one non-empty translation; empty `position` values are normalized to `0` to prevent `null` mapping issues.

### Changed
- **Docs/UX:** item form rendering and documentation were aligned for section-based partial submissions (`section`/`_section`, `section_focus`).

## [0.3.23] - 2026-03-20

### Fixed

- **LiveComponent:** prevent Symfony “submitted form data” exceptions when saving items, and stabilize hydration of per-locale `label_{locale}` fields in the item modal.
- **Dashboard UI:** item modal icon field prefill is normalized; when the optional icon-selector bundle is installed it uses `IconSelectorType`, otherwise it falls back to a plain text input (icon is stored as a string).

### Changed

- **Demos:** run dashboard asset builds (`make assets` / `make ts-assets`) inside the demo Docker container to avoid host `pnpm`/permission issues.

## [0.3.22] - 2026-03-20

### Added

- **Config:** `dashboard.icon_size` — CSS size used to render menu item icons (SVG width/height and legacy icon font-size).

### Fixed

- **Twig/UI:** menu item labels are rendered using the locale-resolved `MenuItem.label` (already resolved by `MenuTreeLoader`), avoiding an extra translation pass in Twig.

## [0.3.21] - 2026-03-20

### Added

- **Config/UI:** wrapper `<span>` for non-section menu items controlled by `dashboard.item_span_active`, with wrapper class configurable via `dashboard.css_class_options.span`.

## [0.3.20] - 2026-03-20

### Added

- **Config:** `dashboard.id_options` — list of HTML id values for the root `<ul>` of each rendered menu. Drives the dashboard field `ulId` (dropdown vs plain text).
- **Menu entity:** new nullable property `Menu.ulId` (DB column `ul_id`).
- **Dashboard UI:** menu configuration includes `ulId`, and the frontend template sets `id="..."` on the root `<ul>` when configured.
- **Import/export:** menu export/import now includes `ulId`.
- **Migration generator:** `nowo_dashboard_menu:generate-migration --update` can add the missing `ul_id` column.

## [0.3.19] - 2026-03-20

### Changed

- **Demo Symfony 7:** update dependencies and configuration to keep the demo aligned.

## [0.3.18] - 2026-03-20

### Changed

- **Dashboard UI spacing:** default CSS class options updated for dashboard menu components (`gap-2` → `gap-1`) to keep spacing consistent across menu templates and forms.

## [0.3.17] - 2026-03-19

### Added

- **UX Autocomplete detection:** new Twig global `nowo_dashboard_ux_autocomplete_available` computed from the presence of `Symfony\UX\Autocomplete\AutocompleteBundle`. Dashboard item form templates apply the autocomplete form theme only when it is available.
- **CSRF consistency:** dashboard menu item forms set `csrf_token_id` to `submit` (controller + LiveComponent) to keep CSRF behaviour aligned across Symfony versions.

### Changed

- **MenuDashboardController:** when creating a child item, uses `_query` to include `parent` id in the generated URL.
- **Templates:** wrap `{% form_theme '@SymfonyUXAutocomplete/autocomplete_form_theme.html.twig' %}` in the new availability guard in:
  - `dashboard/_item_form_partial.html.twig`
  - `dashboard/item_form.html.twig`
  - `components/ItemFormLiveComponent.html.twig`

### Fixed

- Avoid warnings/errors when the Symfony UX Autocomplete bundle is not installed.
- Demo Symfony 7: enable sessions and CSRF support (`framework.csrf_protection.enabled`, `framework.session: true`) and enable `framework.property_info` for older Symfony configs.

## [0.3.16] - 2026-03-20

### Added

- **Config:** `dashboard.permission_key_choices` — optional list of permission keys (strings) for the menu item form. When set, the permission key field becomes a select with autocomplete instead of a plain text input; keys can be translated via `form.menu_item_type.permission_key.choice.{key}` (e.g. `path__` for `path:/`).
- **Dashboard item form:** Route name selector and (when configured) permission key selector use Symfony UX Autocomplete form theme for searchable dropdowns. Item form templates include `@SymfonyUXAutocomplete/autocomplete_form_theme.html.twig`.
- **Dashboard:** "Add child" passes parent ID in the form action URL so the new item is correctly associated; "Add child" button is disabled for items of type section or divider (only link-type items can have children). Translation `dashboard.add_child_disabled`.
- **Permission checkers:** Bundle services `AllowAllMenuPermissionChecker` and `PermissionKeyAwareMenuPermissionChecker` are explicitly tagged with `nowo_dashboard_menu.permission_checker` so they always appear in the dashboard menu form dropdown. Demos tag `DemoMenuPermissionChecker` in `services.yaml`.
- **MenuItem:** Property `itemType` is now **nullable** (database column nullable). Getter returns default `link` when null; setter accepts `?string`.
- **Demo Symfony 7:** TypeScript migration aligned with Symfony 8 demo: `ts-assets-template/` (app.ts, bootstrap.ts, controllers in .ts), single `vite.config.ts` (entry `app.ts`), `make ts-assets` copies to `assets/` and removes old .js. README and Makefile document `sudo chown -R $(whoami) assets && make ts-assets` when `assets/` is root-owned.
- **Docs:** USAGE clarifies that template overrides are never blocked and that using the autocomplete form theme does not lock overrides; CONFIGURATION documents `permission_key_choices`.

### Changed

- **MenuItemBasicType:** Translated label fields (`label_{locale}`) are added in `buildForm()` when `availableLocales` is set, so they render correctly with multiple locales (fix for demos). `MenuConfigType` permission checker field uses `choice_translation_domain` for bundle translation keys.
- **Demo Symfony 7:** Removed `vite.config.js`; build uses only `vite.config.ts`. Controllers in `assets/controllers/` are TypeScript (hello_controller.ts, csrf_protection_controller.ts).

## [0.3.15] - 2026-03-16

### Added

- **Dashboard menu form:** Split into **definition** (code, base, name, context, icon) and **configuration** (permission checker, depth, collapsible, CSS classes). `MenuType` composes `MenuDefinitionType` and `MenuConfigType`. New menu and “edit definition” (pencil) show only definition; “edit configuration” (gear) shows only configuration. Option `section` (`basic` | `config` | `null`) on `MenuType`.
- **Dashboard item form:** Same split. `MenuItemType` accepts option `section`; “add item” and “edit identity” (pencil) show only definition (type, icon, labels); “edit configuration” (gear) shows only configuration (position, parent, link, permission). Partial and Live component support `section_focus`; form only includes the requested section when opened from the corresponding modal.
- **Redirect to referer:** After successful form submission (create/update menu or item, delete, copy, import, move up/down), the controller redirects to the request **Referer** when it is a same-origin URL; otherwise redirects to the usual route. Preserves fragment for move actions (e.g. `#item-123`).
- **Import in modal:** Import form is loaded and submitted via AJAX in a modal; on success the page redirects to referer (or index).
- **Dashboard UI:** Two actions per menu row (pencil = edit definition, gear = edit configuration) and per item row (pencil = edit identity, gear = edit configuration). Modal title and scroll target follow the opened section.
- **Translations:** `dashboard.edit_identity`, `dashboard.edit_config`, `form.menu_type.section_definition`, `form.menu_type.section_config` (en, es, fr).
- **Dockerfile:** Added Node.js, npm and pnpm for building dashboard assets inside the container.

### Changed

- **MenuItem:** Property `label` is now **nullable** (for divider items). Getter `getLabel()` returns `''` when null; setter accepts `?string`. Database column `label` is nullable.
- **Twig:** `_menu_form_partial` and `_item_form_partial` no longer use `field.vars.rendered` (removed in Symfony 6.3+); they iterate and render each field once. Menu and item partials render only the section that matches `section_focus` (and only that block is present in the form when `section` is set).
- **Full-page forms:** `menu_form.html.twig` and `item_form.html.twig` show the config section only when `form.config` is defined (new menu / new item use `section => basic`, so config is omitted).

## [0.3.13] - 2026-03-18

### Added

- **Menu option:** `nestedCollapsibleSections` — when disabled, section-type items do not show a collapse toggle and their children are always visible even if `nested_collapsible` is enabled. Configurable per menu in the dashboard form and in import JSON.
- **Dependency:** `symfony/mime` (required) for the `File` validator used in the import form.

### Changed

- **Export/import:** Menu export and import now include `classSectionLabel` and `nestedCollapsibleSections`. Sample `docs/samples/operator-menu-import.json` updated with full label translations (en, es, fr), `heroicons-outline:*` icon format, and `nestedCollapsibleSections`.
- **Import form:** `ImportMenuType` constraints (`NotBlank`, `File`) use named arguments for Symfony 7/8 compatibility.
- **Docs:** UPGRADING sections reordered from newest to oldest.

### Deprecated

- **Config:** `dashboard.path_prefix` is deprecated. Set the dashboard URL prefix in your app routing when importing `@NowoDashboardMenuBundle/Resources/config/routes_dashboard.yaml` (e.g. in `config/routes.yaml` or the recipe’s `config/routes_nowo_dashboard_menu.yaml`). The Flex recipe now adds `config/routes_nowo_dashboard_menu.yaml`; import it from `config/routes.yaml` to enable the dashboard under `/admin/menus`.

## [0.3.12] - 2026-03-18

### Added

- **Command:** `nowo_dashboard_menu:generate-migration` supports `--update` to generate an ALTER migration for existing installations (adds missing columns such as `class_section_label`).

### Changed

- **Demos:** Both demos are configured to use Doctrine Migrations (instead of `doctrine:schema:update`) and ship a single “create tables” migration that matches the current schema (including `class_section_label`).
- **Demos:** Fixtures use sidebar-compatible CSS classes (`nav-item`, `has-sub`, `d-flex align-items-center`, `menu-title text-truncate`).

## [0.3.11] - 2026-03-18

### Added

- **Dependency:** Added `symfony/ux-autocomplete` as a required dependency.
- **Dashboard:** Menu list now shows the number of items per menu (no N+1: counts are fetched in one query).

### Changed

- **Dashboard UI:** Menu items table is more responsive: actions moved to the left and move up/down controls are stacked vertically to reduce required width.

## [0.3.10] - 2026-03-18

### Fixed

- **Tests:** Updated Twig compiler pass unit tests after replacing `RegisterTwigNamespacePass` with `TwigPathsPass`.

## [0.3.9] - 2026-03-19

### Changed

- **Internal:** Twig view path registration uses compiler pass `TwigPathsPass` (replacing `RegisterTwigNamespacePass`). The bundle’s views path is added at the end of the native loader so that application overrides in `templates/bundles/NowoDashboardMenuBundle/` are always consulted first; no behaviour change for users.
- **Internal:** `TwigPathsPass` resolves the loader via `twig.loader.native` when present, then falls back to `twig.loader.native_filesystem`. Extension docblock clarifies that no Twig paths are prepended.

## [0.3.8] - 2026-03-18

### Changed

- **Dashboard:** Export links (“Export” on menu show, “Export all” on index) now open in a new tab (`target="_blank"` with `rel="noopener noreferrer"`).

## [0.3.7] - 2026-03-18

### Added

- **Security:** CSRF validation in `deleteMenu()` and `deleteItem()`; invalid or missing token returns 403.
- **Security:** Move up/down actions now use **POST** (no longer GET) with CSRF tokens; dashboard forms updated accordingly.
- **Security:** Import size limit: config `dashboard.import_max_bytes` (default 2 MiB); controller rejects larger uploads before reading. Clearer JSON errors via `JSON_THROW_ON_ERROR` and `dashboard.import_json_error` / `dashboard.import_file_too_large` messages.
- **Security (sensitive environments):** Optional `dashboard.required_role` (e.g. `ROLE_ADMIN`) so all dashboard routes require that role (requires SecurityBundle). Optional `dashboard.import_export_rate_limit` with `limit` and `interval` to rate-limit import/export per user or IP (returns 429 when exceeded). See [SECURITY](SECURITY.md) and [CONFIGURATION](CONFIGURATION.md#dashboard).
- **Event subscriber:** `DashboardAccessSubscriber` enforces `required_role` when set.
- **Service:** `ImportExportRateLimiter` (cache-based, fixed window) for import/export actions.
- **Translations:** `dashboard.import_json_error`, `dashboard.import_file_too_large` (en, es).

### Changed

- **Dashboard:** Move up/down buttons in `show.html.twig` are now POST forms with hidden `_token` instead of links.
- **Docs:** [CONFIGURATION](CONFIGURATION.md) documents `import_max_bytes`, `required_role`, `import_export_rate_limit`. [SECURITY](SECURITY.md) explains dashboard hardening for production.

## [0.3.6] - 2026-03-18

### Fixed

- **Twig:** Registered the `@NowoDashboardMenuBundle` namespace via a compiler pass so templates render correctly even when Twig does not auto-register bundle paths.
- **Template overrides:** Bundle Twig paths are added after application paths, so overrides in `templates/bundles/NowoDashboardMenuBundle/` take precedence (standard Symfony behaviour).

### Changed

- **Internal:** Replaced Twig path registration via extension prepend with a compiler pass (`RegisterTwigNamespacePass`) to avoid blocking application template overrides.

## [0.3.5] - 2026-03-18

### Added

- **Translation domain:** Bundle uses domain **NowoDashboardMenuBundle** for all UI strings (dashboard, form labels, validation). Constant `NowoDashboardMenuBundle::TRANSLATION_DOMAIN` for use in code; form types and controller use it.
- **Docs:** [USAGE](USAGE.md#overriding-templates-and-translations) documents overriding templates (`templates/bundles/NowoDashboardMenuBundle/`) and translations (`translations/NowoDashboardMenuBundle.{locale}.yaml` with same key structure).

### Changed

- **Translations (breaking for overrides):** Bundle translation files are now `NowoDashboardMenuBundle.{locale}.yaml` (replacing `messages.*` and `validators.*`). To override strings in your app, create `translations/NowoDashboardMenuBundle.{locale}.yaml` with the same keys (e.g. `dashboard.title`, `form.copy_menu_type.code.regex_message`). See [UPGRADING](UPGRADING.md#from-034-to-035).
- **Extension:** `DashboardMenuExtension` no longer prepends Twig or translator paths; Symfony’s default behaviour applies so your app’s `templates/bundles/NowoDashboardMenuBundle/` and translation files take precedence over the bundle’s.
- **Dashboard layout:** `{% trans_default_domain 'NowoDashboardMenuBundle' %}` set in the bundle’s dashboard layout so all dashboard views use the bundle domain.

### Fixed

- **Tests:** Additional coverage for PermissionCheckerPass (config/order/labels not array), AutoTagPermissionCheckersPass (empty or non-string constant), MenuImporter and MenuRepository edge cases.

## [0.3.4] - 2026-03-18

### Added

- **Dashboard export/import:** Export one menu or all menus as JSON (config + item tree, no internal IDs). Import from JSON with strategy **Skip existing** or **Replace**. See [USAGE](USAGE.md#dashboard-export-and-import) and [CONFIGURATION](CONFIGURATION.md#dashboard) (dashboard routes).
- **Config:** `dashboard.layout_template` — Twig template that dashboard views extend (default: `@NowoDashboardMenuBundle/dashboard/layout.html.twig`). Must define block `content`. Override to use your app base layout. Recipe and demos document the option.
- **MenuUrlResolver:** Fills missing path parameters from the current request’s route params when generating item URLs (e.g. same `id` or `_locale`). On URL generation failure, adds an error message to the session flash bag.
- **Twig global:** `nowo_dashboard_layout_template` — value of `dashboard.layout_template` for use in templates (e.g. `{% extends nowo_dashboard_layout_template %}`).

### Changed

- **Dashboard views:** Main content block renamed from `dashboard_body` to `content` for consistency. Override `templates/bundles/NowoDashboardMenuBundle/dashboard/layout.html.twig` if you extend the bundle layout and use custom blocks.
- **Docs:** CONFIGURATION documents `layout_template`; USAGE documents export/import and URL resolution from current request.

### Fixed

- **MenuExporter:** `exportAll()` no longer passes a locale argument to `exportMenu()` (signature has no locale parameter).
- **Compiler pass:** `AutoTagPermissionCheckersPass` skips service definitions whose class cannot be loaded (e.g. when PhpParser or other optional deps trigger autoload errors during container compile).

## [0.3.3] - 2026-03-17

### Added

- **Auto-tag permission checkers:** Any service whose class implements `MenuPermissionCheckerInterface` is automatically tagged with `nowo_dashboard_menu.permission_checker` (no need to add the tag in `services.yaml`). Label is taken from the class constant `DASHBOARD_LABEL`, the attribute `#[PermissionCheckerLabel('...')]`, or the service id. See [USAGE](USAGE.md#permissions) and [CONFIGURATION](CONFIGURATION.md#permission_checker_choices).
- **Attribute:** `Nowo\DashboardMenuBundle\Attribute\PermissionCheckerLabel` — use on the checker class to set the dashboard dropdown label without a constant.
- **Tests:** `AutoTagPermissionCheckersPassTest` — auto-tag, label from constant/attribute, no override of existing tag, integration with `PermissionCheckerPass`.

### Changed

- **Bundle checkers:** `AllowAllMenuPermissionChecker` and `PermissionKeyAwareMenuPermissionChecker` now use the `DASHBOARD_LABEL` constant; the tag is no longer defined in the bundle `services.yaml` (added by `AutoTagPermissionCheckersPass`).
- **Demos:** `DemoMenuPermissionChecker` uses `DASHBOARD_LABEL` and is discovered via `App\Service\` resource (no explicit service definition). Both demos document auto-tag and service discovery in `services.yaml`.

## [0.3.2] - 2026-03-17

### Added

- **Config:** `permission_checker_choices` now accepts a **list** of service IDs (to order and filter the dropdown) in addition to the existing map (service id => label). List format uses labels from the service tag; map overrides labels. See [CONFIGURATION](CONFIGURATION.md#permission_checker_choices).
- **Bundle:** `PermissionKeyAwareMenuPermissionChecker` — permission checker that hides items with a non-empty `permission_key` (structure/example for extending or replacing with your own logic). Tagged and available in the dashboard dropdown.
- **Demos:** Both symfony7 and symfony8 demos use the list format for `permission_checker_choices` (AllowAll, PermissionKeyAware, Demo) and are aligned in structure and formatting.

### Changed

- **Docs:** CONFIGURATION.md documents list and map formats for `permission_checker_choices` and mentions `PermissionKeyAwareMenuPermissionChecker`. USAGE.md updated to reference list or map.

## [0.3.1] - 2026-03-17

### Added

- **Config:** `permission_checker_choices` — optional map (service id => label) in `nowo_dashboard_menu.yaml` to add or override labels in the dashboard menu form “Permission checker” dropdown. Merged with services tagged `nowo_dashboard_menu.permission_checker`. See [CONFIGURATION](CONFIGURATION.md#permission_checker_choices).
- **Demos:** Symfony 7 demo now includes `DemoMenuPermissionChecker` (class, service registration with tag, and `permission_checker_choices` in config). Both demos have fixture items demonstrating the three permission key types: `path:/`, `authenticated`, and `admin` (“Admin only” item added under Configuration).

### Changed

- **Docs:** CONFIGURATION.md documents `permission_checker_choices`; USAGE.md references it for permission checker labels. Demo permission checker classes document that the bundle passes the current Request as context when rendering from Twig.

### Fixed

- **Tests:** PHPUnit 10+ compatibility — removed `expectDeprecation()` from `ConfigurationTest` and `DashboardMenuExtensionTest` (deprecation API was removed in PHPUnit 10). Config merge tests no longer use the deprecated `dashboard.path_prefix` option.

## [0.3.0] - 2026-03-17

### Added

- **Symfony 6.4 LTS:** Bundle supports Symfony ^6.4 || ^7.0 || ^8.0 again; CI tests PHP 8.2–8.5 × Symfony 6.4, 7.0 and 8.0 (Symfony 8 job overrides platform to PHP 8.4).

### Changed

- **nowo-tech/icon-selector-bundle** is now **optional** (moved from `require` to `suggest`). The dashboard item form uses `IconSelectorType` when the bundle is installed (Symfony ^7.0 || ^8.0); otherwise the icon field is a plain text input. This allows using the bundle on Symfony 6.4 without that dependency.
- **Composer:** `config.platform.php` set to `8.2` so the lock file is resolvable on the minimum supported PHP; CI overrides to 8.4 for the Symfony 8.0 job.
- **Docs:** INSTALLATION notes that the bundle does not require icon-selector-bundle; README and requirements reflect Symfony 6.4 | 7 | 8.

### Fixed

- **CI:** Symfony 6.4 and 7.0 jobs no longer fail on dependency resolution (icon-selector-bundle was requiring ^7.0||^8.0 and blocking 6.4).

## [0.2.0] - 2026-03-18

### Changed (breaking)

- **PHP:** Minimum version is now **8.4** (8.2 and 8.3 no longer supported).
- **Symfony:** Bundle requires **Symfony ^8.0** only; Symfony 7 support has been dropped.
- **Doctrine:** `doctrine/doctrine-bundle` **^3.0** and `doctrine/orm` **^3.0** only (2.x no longer supported).

### Fixed

- **Doctrine config:** Removed deprecated `auto_generate_proxy_classes` from test and demo configs for compatibility with Doctrine Bundle 2.16+ (PHP 8.4+ native lazy objects).

### Changed

- **CI:** Test matrix is PHP 8.4–8.5 × Symfony 8.0; code-style and coverage jobs use PHP 8.4.
- **Docker:** Root Dockerfile uses `php:8.4-cli-alpine` for dev and tests.
- **Docs:** README, INSTALLATION, and UPGRADING updated for PHP 8.4+ and Symfony 8.

## [0.1.0] - 2026-03-17

### Added

- **Cache**: Configurable tree cache (`cache.ttl` min 60s, `cache.pool`) to avoid N+1 and repeated DB hits; cache key includes menu code, locale and context sets.
- **Icon prefix map**: `icon_library_prefix_map` (e.g. `bootstrap-icons: bi`) so icon identifiers are converted before rendering (e.g. for Symfony UX Icons); resolver accepts normalized config keys (hyphen/underscore).
- **Menu loading**: Two-query SQL path (menu + items) in `MenuRepository::findMenuAndItemsRaw()`; optional cache; legacy path when raw returns null.
- **Web Profiler**: "Dashboard menus" panel with two tabs: "Menus" (summary of menus on page, query count, items tree) and "Configuration" (connection, table prefix, cache, locales, icon map, permission checker services).
- **Doctrine**: Table name quoting uses `Platform::quoteSingleIdentifier()` (avoids deprecated `Connection::quoteIdentifier()`).
- **Demos**: Twig Inspector (`nowo-tech/twig-inspector-bundle`) in symfony7 and symfony8 demos for development.

## [0.0.1] - 2026-03-10

### Added

- **Entities:** `Menu` and `MenuItem` with Doctrine ORM (no Gedmo/Stof). Tree via parent + position; labels with optional JSON translations per locale (`translations` field).
- **Config:** `project`, `locales`, `default_locale`, `defaults` (connection, table_prefix, permission_checker, cache, classes, depth_limit, icons, collapsible options), `menus.{code}` overrides, `menu_code_resolver`, `api` (enabled, path_prefix). Dashboard: enabled, path_prefix, route_name_exclude_patterns, pagination, modals (Bootstrap 5 sizes).
- **MenuTreeLoader:** Single-query load; labels resolved by request locale from JSON translations; tree built in PHP; optional permission filter via `MenuPermissionCheckerInterface`.
- **Twig:** `dashboard_menu_tree(code, permissionContext?, contextSets?)`, `dashboard_menu_href(item)`, `dashboard_menu_config(code, contextSets?)`; include `@NowoDashboardMenuBundle/menu.html.twig` (Bootstrap 5–friendly, collapsible support).
- **JSON API:** `GET /api/menu/{code}` with optional `_locale` and `_context_sets` query params.
- **Dashboard:** CRUD at configurable path (default `/admin/menus`): list menus, create/edit/copy menu, manage items (add, edit, reorder, delete); route selector for item links; modal sizes configurable (normal/lg/xl).
- **Context resolution:** Menus with same `code` can have different JSON `context`; pass an ordered list of context sets to resolve the variant (e.g. partnerId/operatorId); empty context = fallback.
- **Base menu:** Option to mark a menu as "base" so its code cannot be changed after creation.
- **Translations:** Bundle messages for dashboard and forms in English, Spanish and French (`messages.en.yaml`, `messages.es.yaml`, `messages.fr.yaml`); validators in en, es, fr.
- **Demos:** Symfony 7 and Symfony 8 with FrankenPHP + Caddy (worker mode), MySQL; locales en (default), es, fr; fixtures for sidebar, aside, footer, dropdown, locale switcher and context-resolution examples.
- **CI:** GitHub Actions workflow (tests PHP 8.2–8.5 × Symfony 7.0/8.0, code style, coverage; release workflow on tag `v*`).
- **Recipe:** Symfony Flex recipe for config and routes.
- **Docs:** INSTALLATION, CONFIGURATION, USAGE, CONTRIBUTING, CHANGELOG, UPGRADING, RELEASE, SECURITY, ENGRAM, DEMO, DEVELOPMENT.

[Unreleased]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v2.32.1...HEAD
[2.2.4]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v2.2.3...v2.2.4
[2.2.3]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v2.2.2...v2.2.3
[2.2.2]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v2.2.1...v2.2.2
[2.2.1]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v2.2.0...v2.2.1
[2.1.13]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v2.1.12...v2.1.13
[2.1.12]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v2.1.11...v2.1.12
[2.1.11]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v2.1.10...v2.1.11
[2.1.1]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v2.1.0...v2.1.1
[2.1.0]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v2.0.1...v2.1.0
[2.0.1]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v2.0.0...v2.0.1
[2.0.0]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v1.0.5...v2.0.0
[1.0.5]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v1.0.4...v1.0.5
[1.0.4]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v1.0.3...v1.0.4
[1.0.3]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v1.0.2...v1.0.3
[1.0.2]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v1.0.1...v1.0.2
[1.0.1]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v1.0.0...v1.0.1
[1.0.0]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v0.3.50...v1.0.0
[0.3.50]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v0.3.49...v0.3.50
[0.3.49]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v0.3.48...v0.3.49
[0.3.48]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v0.3.47...v0.3.48
[0.3.47]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v0.3.46...v0.3.47
[0.3.46]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v0.3.45...v0.3.46
[0.3.45]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v0.3.44...v0.3.45
[0.3.44]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v0.3.43...v0.3.44
[0.3.43]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v0.3.42...v0.3.43
[0.3.42]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v0.3.41...v0.3.42
[0.3.41]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v0.3.40...v0.3.41
[0.3.40]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v0.3.39...v0.3.40
[0.3.39]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v0.3.38...v0.3.39
[0.3.38]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v0.3.37...v0.3.38
[0.3.37]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v0.3.36...v0.3.37
[0.3.36]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v0.3.35...v0.3.36
[0.3.35]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v0.3.34...v0.3.35
[0.3.34]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v0.3.33...v0.3.34
[0.3.33]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v0.3.32...v0.3.33
[0.3.32]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v0.3.31...v0.3.32
[0.3.31]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v0.3.30...v0.3.31
[0.3.30]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v0.3.29...v0.3.30
[0.3.29]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v0.3.28...v0.3.29
[0.3.28]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v0.3.27...v0.3.28
[0.3.27]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v0.3.26...v0.3.27
[0.3.26]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v0.3.25...v0.3.26
[0.3.25]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v0.3.24...v0.3.25
[0.3.24]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v0.3.23...v0.3.24
[0.3.23]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v0.3.22...v0.3.23
[0.3.22]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v0.3.21...v0.3.22
[0.3.21]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v0.3.20...v0.3.21
[0.3.20]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v0.3.19...v0.3.20
[0.3.19]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v0.3.18...v0.3.19
[0.3.18]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v0.3.17...v0.3.18
[0.3.17]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v0.3.16...v0.3.17
[0.3.16]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v0.3.15...v0.3.16
[0.3.15]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v0.3.14...v0.3.15
[0.3.14]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v0.3.13...v0.3.14
[0.3.13]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v0.3.12...v0.3.13
[0.3.12]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v0.3.11...v0.3.12
[0.3.11]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v0.3.10...v0.3.11
[0.3.10]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v0.3.9...v0.3.10
[0.3.9]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v0.3.8...v0.3.9
[0.3.8]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v0.3.7...v0.3.8
[0.3.7]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v0.3.6...v0.3.7
[0.3.6]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v0.3.5...v0.3.6
[0.3.5]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v0.3.4...v0.3.5
[0.3.4]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v0.3.3...v0.3.4
[0.3.3]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v0.3.2...v0.3.3
[0.3.2]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v0.3.1...v0.3.2
[0.3.1]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v0.3.0...v0.3.1
[0.3.0]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v0.2.0...v0.3.0
[0.2.0]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v0.1.0...v0.2.0
[0.1.0]: https://github.com/nowo-tech/DashboardMenuBundle/compare/v0.0.1...v0.1.0
[0.0.1]: https://github.com/nowo-tech/DashboardMenuBundle/releases/tag/v0.0.1
