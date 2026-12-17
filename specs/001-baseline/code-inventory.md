# Code inventory — 100% traceability

**Baseline spec**: [`spec.md`](spec.md)  
**Package**: `nowo-tech/dashboard-menu-bundle`  
**Last audited**: 2026-12-17 (2.32.0: 256/256 against `git ls-files src`, runtime settings sources added; REQ sweeps: 2.17–2.22 additions mapped 2026-11-16; 2.23–2.28 additions 2026-11-22; 2.29–2.31 additions 2026-11-25)

Paths are relative to `src/`. This file proves that **every file tracked under `src/`** (`git ls-files src`, 256 files) is referenced by the baseline specification. Test-only files under `tests/` and demo trees are out of Packagist scope unless promoted in the spec.

## Bundle & DI

| Source file | Spec section | Requirement IDs |
| --- | --- | --- |
| `NowoDashboardMenuBundle.php` | Bundle entry, compiler passes | FR-BUNDLE-001 |
| `DependencyInjection/Configuration.php` | Config tree | FR-CFG-001 |
| `DependencyInjection/DashboardMenuExtension.php` | DI extension, parameters | FR-CFG-002 |
| `DependencyInjection/Compiler/TwigPathsPass.php` | Twig namespace & overrides | FR-TWIG-001 |
| `DependencyInjection/Compiler/AutoTagPermissionCheckersPass.php` | Permission checker autotag | FR-PLUG-001 |
| `DependencyInjection/Compiler/AutoTagMenuLinkResolversPass.php` | Link resolver autotag | FR-PLUG-001 |
| `DependencyInjection/Compiler/PermissionCheckerPass.php` | Checker locator wiring | FR-PLUG-001 |
| `DependencyInjection/Compiler/MenuLinkResolverPass.php` | Link resolver locator wiring | FR-PLUG-001 |
| `DependencyInjection/Compiler/DashboardMenuSecurityPass.php` | Compile-time security gate for dashboard | FR-SEC-001 |
| `DependencyInjection/Compiler/DataCollectorProfilerPass.php` | Drops the dev data collector when the profiler is disabled | FR-PROF-001, FR-DI-001 |
| `DependencyInjection/LegacyThemeBridge.php` | Bridges deprecated 1.x chrome hooks into the UiKit per-bundle theme (removed in 3.0) | FR-WEBUI-002 |

## Attributes

| Source file | Spec section | Requirement IDs |
| --- | --- | --- |
| `Attribute/PermissionCheckerLabel.php` | Dashboard dropdown labels | FR-ATTR-001 |
| `Attribute/MenuLinkResolverLabel.php` | Link resolver dropdown labels | FR-ATTR-001 |

## CLI

| Source file | Spec section | Requirement IDs |
| --- | --- | --- |
| `Command/GenerateDashboardMenuMigrationCommand.php` | Schema migration generator | FR-CLI-001 |
| `Command/GoogleSyncTranslationsCommand.php` | Translation sync via Google API | FR-CLI-002 |

## API controller

| Source file | Spec section | Requirement IDs |
| --- | --- | --- |
| `Controller/Api/MenuApiController.php` | JSON menu tree API | FR-API-001 |

## Dashboard controllers

| Source file | Spec section | Requirement IDs |
| --- | --- | --- |
| `Controller/Dashboard/MenuDashboardController.php` | Admin CRUD, import/export, reorder | FR-DASH-001 |
| `Controller/Dashboard/DashboardControllerTrait.php` | Shared dashboard helpers | FR-DASH-001 |
| `Controller/Dashboard/DashboardRoutes.php` | Stable route name constants | FR-DASH-002 |

## DataCollector & query profiling

| Source file | Spec section | Requirement IDs |
| --- | --- | --- |
| `DataCollector/DashboardMenuDataCollector.php` | Web Profiler panel | FR-PROF-001 |
| `DataCollector/MenuQueryCounter.php` | Menu SQL query counter | FR-PROF-002 |
| `DataCollector/MenuQueryCountMiddleware.php` | DBAL middleware registration | FR-PROF-002 |
| `DataCollector/ChainedSqlLogger.php` | SQL logger chain (dev) | FR-PROF-002 |
| `DataCollector/Dbal/MenuQueryCountConnection.php` | Connection wrapper | FR-PROF-002 |
| `DataCollector/Dbal/MenuQueryCountDriver.php` | Driver wrapper | FR-PROF-002 |
| `DataCollector/Dbal/MenuQueryCountStatement.php` | Statement wrapper | FR-PROF-002 |

## Entities & persistence

| Source file | Spec section | Requirement IDs |
| --- | --- | --- |
| `Entity/Menu.php` | Menu aggregate root (`OrderBy` + `SortDirection`) | FR-ENTITY-001 |
| `Entity/MenuItem.php` | Tree item, translations JSON (`OrderBy` + `SortDirection`) | FR-ENTITY-001 |
| `Entity/TranslatableInterface.php` | Translatable label contract | FR-ENTITY-002 |
| `Repository/MenuRepository.php` | Menu persistence queries (`SortDirection`) | FR-REPO-001 |
| `Repository/MenuItemRepository.php` | Item persistence queries (`SortDirection`) | FR-REPO-001 |
| `EventSubscriber/TablePrefixSubscriber.php` | Configurable table prefix | FR-ENTITY-003 |

## Event subscribers

| Source file | Spec section | Requirement IDs |
| --- | --- | --- |
| `EventSubscriber/DashboardAccessSubscriber.php` | Dashboard role gate | FR-SEC-001 |
| `EventSubscriber/DashboardMenuWorkerStateSubscriber.php` | Per-main-request memo reset (FrankenPHP B) | FR-WORKER-001 |
| `EventSubscriber/MenuCacheInvalidationSubscriber.php` | Invalidate menu tree cache on Doctrine updates | FR-CACHE-001 |

## Forms

| Source file | Spec section | Requirement IDs |
| --- | --- | --- |
| `Form/MenuType.php` | Menu create/edit | FR-FORM-001 |
| `Form/MenuConfigType.php` | Per-menu config fields | FR-FORM-001 |
| `Form/MenuDefinitionType.php` | Menu definition subset | FR-FORM-001 |
| `Form/MenuItemType.php` | Item create/edit | FR-FORM-001 |
| `Form/MenuItemBasicType.php` | Item basic fields | FR-FORM-001 |
| `Form/MenuItemConfigType.php` | Item config fields | FR-FORM-001 |
| `Form/MenuItemIconType.php` | Icon selector fields | FR-FORM-001 |
| `Form/CopyMenuType.php` | Copy menu workflow | FR-FORM-001 |
| `Form/ImportMenuType.php` | JSON import upload | FR-FORM-001 |
| `Form/DashboardActionType.php` | Root-level CSRF-only form for dashboard POST actions | FR-FORM-001, FR-DASH-001 |
| `Form/SearchQueryType.php` | GET search form for dashboard filters | FR-FORM-001 |
| `Form/SortableTreeType.php` | Root-level form of the sortable tree reorder panel | FR-FORM-001, FR-DASH-001 |
| `Form/DataTransformer/JsonToArrayTransformer.php` | JSON form transformer | FR-FORM-002 |

## Live Component

| Source file | Spec section | Requirement IDs |
| --- | --- | --- |
| `LiveComponent/ItemFormLiveComponent.php` | Modal item form (UX Live) | FR-LIVE-001 |

## Menu resolution services

| Source file | Spec section | Requirement IDs |
| --- | --- | --- |
| `Service/MenuTreeLoader.php` | Tree load, cache, permissions | FR-MENU-001 |
| `Service/MenuConfigResolver.php` | Per-menu render config | FR-MENU-002 |
| `Service/MenuCodeResolverInterface.php` | Menu code resolution contract | FR-MENU-003 |
| `Service/DefaultMenuCodeResolver.php` | Default code resolver | FR-MENU-003 |
| `Service/MenuLocaleResolver.php` | Locale whitelist & fallback | FR-MENU-004 |
| `Service/MenuUrlResolver.php` | Route/URL href generation (main-request params, WeakMap memo) | FR-MENU-005 |
| `Service/DashboardUiConfig.php` | Admin chrome hooks (`dashboard.ui`: class map, partials, templates) | [002](../002-admin-chrome-hooks/spec.md) |
| `Service/MenuIconNameResolver.php` | Icon library prefix map | FR-MENU-006 |
| `Service/CurrentRouteTreeDecorator.php` | Active branch CSS state | FR-MENU-007 |
| `Service/MenuCurrentMatcherInterface.php` | Host-defined current-item rule (autoconfigured tag) | FR-MENU-008 |
| `Service/AbstractRoutePrefixMenuCurrentMatcher.php` | Base matcher: route prefixes keep a nav item current | FR-MENU-008 |
| `Service/ConfiguredLocales.php` | Normalizes `locales` (literal list, parameter or env var) | FR-MENU-004, FR-CFG-001 |
| `Service/MenuTreeCacheInvalidator.php` | Cache invalidation helper for menu trees | FR-CACHE-001 |

## Permissions & link resolvers

| Source file | Spec section | Requirement IDs |
| --- | --- | --- |
| `Service/MenuPermissionCheckerInterface.php` | Item visibility contract | FR-PERM-001 |
| `Service/AllowAllMenuPermissionChecker.php` | No-op checker (default) | FR-PERM-001 |
| `Service/PermissionKeyAwareMenuPermissionChecker.php` | Permission-key filter | FR-PERM-002 |
| `Service/MenuLinkResolverInterface.php` | Custom link type contract | FR-PLUG-002 |
| `Service/MenuExporter.php` | Menu JSON export | FR-IMPORT-001 |
| `Service/MenuImporter.php` | Menu JSON import | FR-IMPORT-001 |
| `Service/ImportExportRateLimiter.php` | Import/export rate limit | FR-IMPORT-002 |

## Twig PHP

| Source file | Spec section | Requirement IDs |
| --- | --- | --- |
| `Twig/MenuExtension.php` | Twig functions & globals (main request) | FR-TWIG-002 |

## Util

| Source file | Spec section | Requirement IDs |
| --- | --- | --- |
| `Util/ParentRelationCycleDetector.php` | Parent cycle validation | FR-ENTITY-004 |
| `Util/ExternalUrlPolicy.php` | Scheme allowlist for external menu URLs (blocks `javascript:`, `data:`, …) | FR-SEC-002, FR-MENU-005 |

## Security

| Source file | Spec section | Requirement IDs |
| --- | --- | --- |
| `Security/DashboardMenuAccessCheckerInterface.php` | Dashboard admin access gate contract | FR-SEC-001 |
| `Security/ConfigurableDashboardMenuAccessChecker.php` | Role-based access checker | FR-SEC-001 |
| `Security/AllowAllDashboardMenuAccessChecker.php` | Demo/dev permissive access checker | FR-SEC-001 |

## Enums

| Source file | Spec section | Requirement IDs |
| --- | --- | --- |
| `Enum/CssFramework.php` | `dashboard.css_framework` values | FR-CFG-001, FR-WEBUI-001 |
| `Enum/IconSet.php` | `dashboard.icon_set` values | FR-CFG-001, FR-WEBUI-001 |

## Routing

| Source file | Spec section | Requirement IDs |
| --- | --- | --- |
| `Routing/MenuApiRouteLoader.php` | Registers the JSON API route from `api.*` config (type `nowo_dashboard_menu_api`) | FR-ROUT-001, FR-API-001 |

## Admin web UI view models

| Source file | Spec section | Requirement IDs |
| --- | --- | --- |
| `View/DashboardPages.php` | UiKit view models of the dashboard pages (list, show, reorder, forms) | FR-WEBUI-001 |
| `View/DashboardWebUi.php` | Per-page templates and layout on the UiKit page contract; 1.x layout bridge selection | FR-WEBUI-001, FR-WEBUI-002 |

## Symfony config

| Source file | Spec section | Requirement IDs |
| --- | --- | --- |
| `Resources/config/services.yaml` | Core service wiring | FR-DI-001 |
| `Resources/config/services_dev.yaml` | Dev profiler wiring | FR-DI-001, FR-PROF-001 |
| `Resources/config/services_live_component.yaml` | Live Component services | FR-DI-001, FR-LIVE-001 |
| `Resources/config/routes.yaml` | JSON API routes | FR-ROUT-001 |
| `Resources/config/routes_dashboard.yaml` | Dashboard CRUD routes | FR-ROUT-002 |

## TypeScript sources

| Source file | Spec section | Requirement IDs |
| --- | --- | --- |
| `Resources/assets/src/dashboard.ts` | Dashboard UX (modals, SortableJS, `X-Nowo-Dialog` fragment fetch) | FR-UI-001, FR-UI-006 |
| `Resources/assets/src/logger.ts` | Namespaced debug logger, `scriptLoaded()` banner, quiet switch | FR-UI-002 |
| `Resources/assets/src/stimulus-live.ts` | Stimulus bootstrap for Live modal | FR-UI-003 |
| `Resources/assets/src/config.ts` | CSP-safe JSON config island reader (legacy global fallback) | FR-UI-004 |
| `Resources/assets/src/menu-collapse.ts`, `Resources/assets/src/menu-collapse-boot.ts` | Nested collapse without Bootstrap JS (`js/menu-collapse.js`) | [003](../003-menu-collapse-without-bootstrap/spec.md) |

## Built JavaScript and published CSS

| Source file | Spec section | Requirement IDs |
| --- | --- | --- |
| `Resources/public/js/dashboard.js` | Compiled dashboard bundle | FR-BUILD-001 |
| `Resources/public/js/stimulus-live.js` | Compiled Stimulus bootstrap | FR-BUILD-001 |
| `Resources/public/js/menu-collapse.js` | Compiled nested-collapse script | FR-BUILD-001, [003](../003-menu-collapse-without-bootstrap/spec.md) |
| `Resources/public/css/dashboard.css` | Dashboard stylesheet (semantic classes painted from UiKit tokens) | FR-DASH-003, FR-WEBUI-001 |

## Translations

| Source file | Spec section | Requirement IDs |
| --- | --- | --- |
| `Resources/translations/NowoDashboardMenuBundle.ar.yaml` | Arabic UI strings | FR-I18N-001 |
| `Resources/translations/NowoDashboardMenuBundle.ca.yaml` | Catalan UI strings | FR-I18N-001 |
| `Resources/translations/NowoDashboardMenuBundle.cs.yaml` | Czech UI strings | FR-I18N-001 |
| `Resources/translations/NowoDashboardMenuBundle.da.yaml` | Danish UI strings | FR-I18N-001 |
| `Resources/translations/NowoDashboardMenuBundle.de.yaml` | German UI strings | FR-I18N-001 |
| `Resources/translations/NowoDashboardMenuBundle.el.yaml` | Greek UI strings | FR-I18N-001 |
| `Resources/translations/NowoDashboardMenuBundle.en.yaml` | English UI strings | FR-I18N-001 |
| `Resources/translations/NowoDashboardMenuBundle.es.yaml` | Spanish UI strings | FR-I18N-001 |
| `Resources/translations/NowoDashboardMenuBundle.fi.yaml` | Finnish UI strings | FR-I18N-001 |
| `Resources/translations/NowoDashboardMenuBundle.fr.yaml` | French UI strings | FR-I18N-001 |
| `Resources/translations/NowoDashboardMenuBundle.he.yaml` | Hebrew UI strings | FR-I18N-001 |
| `Resources/translations/NowoDashboardMenuBundle.hu.yaml` | Hungarian UI strings | FR-I18N-001 |
| `Resources/translations/NowoDashboardMenuBundle.id.yaml` | Indonesian UI strings | FR-I18N-001 |
| `Resources/translations/NowoDashboardMenuBundle.it.yaml` | Italian UI strings | FR-I18N-001 |
| `Resources/translations/NowoDashboardMenuBundle.ja.yaml` | Japanese UI strings | FR-I18N-001 |
| `Resources/translations/NowoDashboardMenuBundle.ko.yaml` | Korean UI strings | FR-I18N-001 |
| `Resources/translations/NowoDashboardMenuBundle.nb.yaml` | Norwegian Bokmål UI strings | FR-I18N-001 |
| `Resources/translations/NowoDashboardMenuBundle.nl.yaml` | Dutch UI strings | FR-I18N-001 |
| `Resources/translations/NowoDashboardMenuBundle.pl.yaml` | Polish UI strings | FR-I18N-001 |
| `Resources/translations/NowoDashboardMenuBundle.pt.yaml` | Portuguese UI strings | FR-I18N-001 |
| `Resources/translations/NowoDashboardMenuBundle.pt_BR.yaml` | Brazilian Portuguese UI strings | FR-I18N-001 |
| `Resources/translations/NowoDashboardMenuBundle.ro.yaml` | Romanian UI strings | FR-I18N-001 |
| `Resources/translations/NowoDashboardMenuBundle.ru.yaml` | Russian UI strings | FR-I18N-001 |
| `Resources/translations/NowoDashboardMenuBundle.sk.yaml` | Slovak UI strings | FR-I18N-001 |
| `Resources/translations/NowoDashboardMenuBundle.sv.yaml` | Swedish UI strings | FR-I18N-001 |
| `Resources/translations/NowoDashboardMenuBundle.th.yaml` | Thai UI strings | FR-I18N-001 |
| `Resources/translations/NowoDashboardMenuBundle.tr.yaml` | Turkish UI strings | FR-I18N-001 |
| `Resources/translations/NowoDashboardMenuBundle.uk.yaml` | Ukrainian UI strings | FR-I18N-001 |
| `Resources/translations/NowoDashboardMenuBundle.vi.yaml` | Vietnamese UI strings | FR-I18N-001 |
| `Resources/translations/NowoDashboardMenuBundle.zh_CN.yaml` | Simplified Chinese UI strings | FR-I18N-001 |
| `Resources/translations/NowoDashboardMenuBundle.zh_TW.yaml` | Traditional Chinese UI strings | FR-I18N-001 |

## Frontend menu template

| Source file | Spec section | Requirement IDs |
| --- | --- | --- |
| `Resources/views/menu.html.twig` | Public menu tree renderer | FR-TWIG-003 |
| `Resources/views/_menu_collapse_script.html.twig` | `js/menu-collapse.js` script tag (CSP nonce) | [003](../003-menu-collapse-without-bootstrap/spec.md) |

## Dashboard Twig views

| Source file | Spec section | Requirement IDs |
| --- | --- | --- |
| `Resources/views/dashboard/index.html.twig` | Menu list | FR-DASH-003 |
| `Resources/views/dashboard/show.html.twig` | Menu detail & items table | FR-DASH-003 |
| `Resources/views/dashboard/show_items_reorder.html.twig` | Drag-and-drop reorder page | FR-DASH-003 |
| `Resources/views/dashboard/menu_form.html.twig` | Menu form page | FR-DASH-003 |
| `Resources/views/dashboard/item_form.html.twig` | Item form page | FR-DASH-003 |
| `Resources/views/dashboard/copy_menu.html.twig` | Copy menu page | FR-DASH-003 |
| `Resources/views/dashboard/import.html.twig` | Import page | FR-DASH-003 |
| `Resources/views/dashboard/_menu_form_partial.html.twig` | Menu form modal partial | FR-DASH-003 |
| `Resources/views/dashboard/_item_form_partial.html.twig` | Item form modal partial | FR-DASH-003 |
| `Resources/views/dashboard/_item_form_live_partial.html.twig` | Live item form partial | FR-DASH-003, FR-LIVE-002 |
| `Resources/views/dashboard/_copy_menu_partial.html.twig` | Copy menu modal partial | FR-DASH-003 |
| `Resources/views/dashboard/_import_partial.html.twig` | Import modal partial | FR-DASH-003 |
| `Resources/views/dashboard/_sortable_tree_macro.html.twig` | Reorder tree macro | FR-DASH-003 |
| `Resources/views/dashboard/_dashboard_item_icon.html.twig` | Dashboard item icon partial | FR-DASH-003 |
| `Resources/views/dashboard/_dialogs.html.twig` | UiKit `dialog`s the form openers load into | FR-DASH-003, FR-WEBUI-001 |
| `Resources/views/dashboard/_dialog_form_actions.html.twig` | Dialog form actions through the UiKit `form_actions` partial (Cancel first, then the primary) | FR-DASH-003, FR-WEBUI-001, FR-UI-008 |
| `Resources/views/dashboard/_menu_form_fields.html.twig` | Menu form fields (page body and dialog fragment) | FR-DASH-003, FR-FORM-001 |
| `Resources/views/dashboard/_item_form_fields.html.twig` | Item form fields with locale tabs (page body and dialog fragment) | FR-DASH-003, FR-FORM-001 |
| `Resources/views/dashboard/_page_scripts.html.twig` | CSP-safe JSON config island + dashboard scripts | FR-DASH-003, FR-TWIG-004, FR-UI-004 |
| `Resources/views/dashboard/_page_styles.html.twig` | Dashboard stylesheet link | FR-DASH-003, FR-WEBUI-001 |
| `Resources/views/dashboard/_legacy_layout.html.twig` | BC bridge for 1.x layouts (deprecated since 2.7, removed in 3.0) | FR-WEBUI-002 |

## Live Component template

| Source file | Spec section | Requirement IDs |
| --- | --- | --- |
| `Resources/views/components/ItemFormLiveComponent.html.twig` | Live Component item form | FR-LIVE-002 |

## Web Profiler views

| Source file | Spec section | Requirement IDs |
| --- | --- | --- |
| `Resources/views/Collector/dashboard_menu.html.twig` | Profiler panel UI | FR-PROF-003 |
| `Resources/views/Collector/icon.svg` | Toolbar icon glyph | FR-PROF-003 |

## Co-located Vitest sources (`FR-TEST-*`)

Vitest specs live next to the TypeScript sources under `src/`; they are not loaded at runtime but are tracked under `src/`, so they are inventoried here.

| Source file | Spec section | Requirement IDs |
| --- | --- | --- |
| `Resources/assets/src/config.test.ts` | Vitest: config island reader | FR-TEST-001, FR-UI-004 |
| `Resources/assets/src/logger.test.ts` | Vitest: debug logger | FR-TEST-001, FR-UI-002 |
| `Resources/assets/src/menu-collapse.test.ts` | Vitest: nested collapse | FR-TEST-001 |


## Additions 2.17–2.22 (VO ports, dedicated entity manager, areas and hub pages)

| Source file | Spec section | Requirement IDs |
| --- | --- | --- |
| `DependencyInjection/Compiler/CsrfProtectionPass.php` | Additions 2.17–2.22 | FR-SEC-003 |
| `DependencyInjection/Compiler/DashboardMenuEntityManagerPass.php` | Additions 2.17–2.22 | FR-ORM-003 |
| `DependencyInjection/Compiler/MenuCodeResolverPass.php` | Additions 2.17–2.22 | FR-PORT-001 |
| `DependencyInjection/Compiler/MultiVariantPortsPass.php` | Additions 2.17–2.22 | FR-PORT-001 |
| `Doctrine/DashboardMenuEntityManagerResolver.php` | Additions 2.17–2.22 | FR-ORM-003 |
| `Doctrine/ExcludedEntityNamespaceDriver.php` | Additions 2.17–2.22 | FR-ORM-003 |
| `Event/MenuTreeBuiltEvent.php` | Additions 2.17–2.22 | FR-PORT-002 |
| `Model/MenuArea.php` | Additions 2.17–2.22 | FR-AREA-001 |
| `Model/MenuHubBlock.php` | Additions 2.17–2.22 | FR-HUB-001 |
| `Model/MenuHubCard.php` | Additions 2.17–2.22 | FR-HUB-001 |
| `Model/MenuHubCardExtras.php` | Additions 2.17–2.22 | FR-HUB-001 |
| `Model/MenuHubSection.php` | Additions 2.17–2.22 | FR-HUB-001 |
| `Model/MenuItemView.php` | Additions 2.17–2.22 | FR-PORT-001 |
| `Model/MenuNodeView.php` | Additions 2.17–2.22 | FR-PORT-002 |
| `Model/MenuPermissionContext.php` | Additions 2.17–2.22 | FR-PORT-001 |
| `Model/MenuRequestContext.php` | Additions 2.17–2.22 | FR-PORT-001 |
| `Model/MenuView.php` | Additions 2.17–2.22 | FR-PORT-002 |
| `Resources/views/_hub_card.html.twig` | Additions 2.17–2.22 | FR-HUB-001 |
| `Resources/views/hub.html.twig` | Additions 2.17–2.22 | FR-HUB-001 |
| `Service/ConfiguredRouteMenuCurrentMatcher.php` | Additions 2.17–2.22 | FR-MENU-009 |
| `Service/MenuAreaAccessCheckerInterface.php` | Additions 2.17–2.22 | FR-AREA-001 |
| `Service/MenuAreaResolver.php` | Additions 2.17–2.22 | FR-AREA-001 |
| `Service/MenuCodeContextResolverInterface.php` | Additions 2.17–2.22 | FR-PORT-001 |
| `Service/MenuHubBadgeProviderInterface.php` | Additions 2.17–2.22 | FR-HUB-001 |
| `Service/MenuHubBuilder.php` | Additions 2.17–2.22 | FR-HUB-001 |
| `Service/MenuHubCardExtrasProviderInterface.php` | Additions 2.17–2.22 | FR-HUB-001 |
| `Service/MenuItemContextCurrentMatcherInterface.php` | Additions 2.17–2.22 | FR-PORT-001 |
| `Service/MenuItemContextLinkResolverInterface.php` | Additions 2.17–2.22 | FR-PORT-001 |
| `Service/MenuItemContextPermissionCheckerInterface.php` | Additions 2.17–2.22 | FR-PORT-001 |
| `Service/MenuItemViewAdapters.php` | Additions 2.17–2.22 | FR-PORT-001 |
| `Service/MenuItemViewCurrentMatcherInterface.php` | Additions 2.17–2.22 | FR-PORT-001 |
| `Service/MenuItemViewLinkResolverInterface.php` | Additions 2.17–2.22 | FR-PORT-001 |
| `Service/MenuItemViewPermissionCheckerInterface.php` | Additions 2.17–2.22 | FR-PORT-001 |
| `Service/MenuRequestContextFactory.php` | Additions 2.17–2.22 | FR-PORT-001 |
| `Service/RoleMenuAreaAccessChecker.php` | Additions 2.17–2.22 | FR-AREA-001 |
| `Twig/MenuAreaExtension.php` | Additions 2.17–2.22 | FR-AREA-001, FR-HUB-001 |
| `Worker/DashboardMenuOwnEntityManagerSubscriber.php` | Additions 2.17–2.22 | FR-WORKER-001, FR-ORM-003 |
| `Worker/UnitOfWorkBoundaries.php` | Additions 2.17–2.22 | FR-WORKER-001 |

## Sources added 2.23–2.28 (sweep 2026-11-22)

| Source file | Spec section | Requirement IDs |
| --- | --- | --- |
| `Attribute/AsMenuBadgeProvider.php` | Registers a `MenuBadgeProviderInterface` for one or more menu item keys (the route name of the item). | FR-BADGE-001 |
| `Concurrency/DashboardMenuConflictAnswer.php` | The answer of a lock conflict on the bundle's own dashboard routes and Live component (2.23, REQ-RUNTIME-003 rule 6). | FR-CONC-001 |
| `Concurrency/DashboardMenuTransaction.php` | One write unit of the menu entities (2.23, REQ-RUNTIME-003 rule 1): every dashboard action, Live save and import runs its writes here, in ONE transaction on the | FR-CONC-001 |
| `Concurrency/EditVersion.php` | The optimistic check of the dashboard edit forms (2.24, REQ-RUNTIME-003 rule 4). | FR-CONC-001 |
| `Concurrency/StaleEditException.php` | A form was built from an older version of a menu or an item than the one stored now (2.24, REQ-RUNTIME-003 rule 4): another admin saved meanwhile, or the row is | FR-CONC-001 |
| `Resources/assets/src/autocomplete.test.ts` | UX Autocomplete registration (Vitest) | FR-TEST-001, FR-AUTO-001 |
| `Resources/assets/src/autocomplete.ts` | UX Autocomplete registration for the dashboard (TypeScript source) | FR-AUTO-001 |
| `Resources/assets/src/dashboard.test.ts` | dashboard modals and reorder (Vitest) | FR-TEST-001, FR-UI-001 |
| `Resources/assets/src/menu-collapse-boot.test.ts` | collapse state boot (Vitest) | FR-TEST-001, FR-LAYOUT-001 |
| `Resources/assets/src/section-collapse.test.ts` | per-section collapse (Vitest) | FR-TEST-001, FR-LAYOUT-001 |
| `Resources/assets/src/section-collapse.ts` | per-section collapse of the sidebar menu (2.26, `menu_layout`) | FR-LAYOUT-001 |
| `Resources/assets/src/stimulus-live.test.ts` | Stimulus bootstrap for the Live modal (Vitest) | FR-TEST-001, FR-UI-003 |
| `Resources/assets/test-support/autocomplete.ts` | Vitest support: UX Autocomplete stub | FR-TEST-001 |
| `Resources/assets/test-support/live-controller.ts` | Vitest support: Live Component controller stub | FR-TEST-001 |
| `Resources/assets/test-support/sortable.ts` | Vitest support: SortableJS stub | FR-TEST-001 |
| `Resources/assets/test-support/stimulus.ts` | Vitest support: Stimulus stub | FR-TEST-001 |
| `Resources/public/js/autocomplete.js` | built JavaScript of `autocomplete.ts` (published output) | FR-BUILD-001, FR-AUTO-001 |
| `Resources/views/menu_footer.html.twig` | footer slot of the frontend menu (2.26, `menu_layout`) | FR-LAYOUT-001 |
| `Service/MenuBadgeProviderInterface.php` | Resolves the number shown as a badge on a sidebar menu item (2.27). | FR-BADGE-001 |
| `Service/MenuItemBadgeResolver.php` | The badge count of a sidebar menu item (2.27), from the `MenuBadgeProviderInterface` registered for the item's key (its route name). | FR-BADGE-001 |
| `Service/MenuLayout.php` | Menu layout (2.26.0): footer slot and per-section collapse, read from `nowo_dashboard_menu.menu_layout`. | FR-LAYOUT-001 |
| `View/HeaderActionsPlacement.php` | Where the header actions of the dashboard pages (New, Import, Export, Edit, Add item) are placed (`web_ui.header_actions`). | FR-UI-005 |

## Sources added 2.29–2.31 (sweep 2026-11-25)

| Source file | Spec section | Requirement IDs |
| --- | --- | --- |
| `Resources/translations/validators.ar.yaml` | `validators` domain: copy-menu code regex message (ar) | FR-I18N-002 |
| `Resources/translations/validators.ca.yaml` | `validators` domain: copy-menu code regex message (ca) | FR-I18N-002 |
| `Resources/translations/validators.cs.yaml` | `validators` domain: copy-menu code regex message (cs) | FR-I18N-002 |
| `Resources/translations/validators.da.yaml` | `validators` domain: copy-menu code regex message (da) | FR-I18N-002 |
| `Resources/translations/validators.de.yaml` | `validators` domain: copy-menu code regex message (de) | FR-I18N-002 |
| `Resources/translations/validators.el.yaml` | `validators` domain: copy-menu code regex message (el) | FR-I18N-002 |
| `Resources/translations/validators.en.yaml` | `validators` domain: copy-menu code regex message (en) | FR-I18N-002 |
| `Resources/translations/validators.es.yaml` | `validators` domain: copy-menu code regex message (es) | FR-I18N-002 |
| `Resources/translations/validators.fi.yaml` | `validators` domain: copy-menu code regex message (fi) | FR-I18N-002 |
| `Resources/translations/validators.fr.yaml` | `validators` domain: copy-menu code regex message (fr) | FR-I18N-002 |
| `Resources/translations/validators.he.yaml` | `validators` domain: copy-menu code regex message (he) | FR-I18N-002 |
| `Resources/translations/validators.hu.yaml` | `validators` domain: copy-menu code regex message (hu) | FR-I18N-002 |
| `Resources/translations/validators.id.yaml` | `validators` domain: copy-menu code regex message (id) | FR-I18N-002 |
| `Resources/translations/validators.it.yaml` | `validators` domain: copy-menu code regex message (it) | FR-I18N-002 |
| `Resources/translations/validators.ja.yaml` | `validators` domain: copy-menu code regex message (ja) | FR-I18N-002 |
| `Resources/translations/validators.ko.yaml` | `validators` domain: copy-menu code regex message (ko) | FR-I18N-002 |
| `Resources/translations/validators.nb.yaml` | `validators` domain: copy-menu code regex message (nb) | FR-I18N-002 |
| `Resources/translations/validators.nl.yaml` | `validators` domain: copy-menu code regex message (nl) | FR-I18N-002 |
| `Resources/translations/validators.pl.yaml` | `validators` domain: copy-menu code regex message (pl) | FR-I18N-002 |
| `Resources/translations/validators.pt.yaml` | `validators` domain: copy-menu code regex message (pt) | FR-I18N-002 |
| `Resources/translations/validators.pt_BR.yaml` | `validators` domain: copy-menu code regex message (pt_BR) | FR-I18N-002 |
| `Resources/translations/validators.ro.yaml` | `validators` domain: copy-menu code regex message (ro) | FR-I18N-002 |
| `Resources/translations/validators.ru.yaml` | `validators` domain: copy-menu code regex message (ru) | FR-I18N-002 |
| `Resources/translations/validators.sk.yaml` | `validators` domain: copy-menu code regex message (sk) | FR-I18N-002 |
| `Resources/translations/validators.sv.yaml` | `validators` domain: copy-menu code regex message (sv) | FR-I18N-002 |
| `Resources/translations/validators.th.yaml` | `validators` domain: copy-menu code regex message (th) | FR-I18N-002 |
| `Resources/translations/validators.tr.yaml` | `validators` domain: copy-menu code regex message (tr) | FR-I18N-002 |
| `Resources/translations/validators.uk.yaml` | `validators` domain: copy-menu code regex message (uk) | FR-I18N-002 |
| `Resources/translations/validators.vi.yaml` | `validators` domain: copy-menu code regex message (vi) | FR-I18N-002 |
| `Resources/translations/validators.zh_CN.yaml` | `validators` domain: copy-menu code regex message (zh_CN) | FR-I18N-002 |
| `Resources/translations/validators.zh_TW.yaml` | `validators` domain: copy-menu code regex message (zh_TW) | FR-I18N-002 |
| `Resources/views/ui/_table.html.twig` | UiKit `table` partial of the dashboard pages: extends the host / kit partial with `confirm_shared` on (`DashboardWebUi::TABLE_PARTIAL`) | FR-UI-007 |
| `Resources/assets/src/logger-quiet.test.ts` | Vitest: quiet switch of the `scriptLoaded()` line (`data-nowo-console`, `NOWO_CONSOLE`) | FR-TEST-001, FR-UI-002 |
| `Resources/assets/src/script-loaded.test.ts` | Vitest: menu-collapse and autocomplete entries log `script loaded` once, build time injected | FR-TEST-001, FR-UI-002 |

## Sources added 2.32.0 (runtime settings, REQ-RUNTIME-004; sweep 2026-12-17)

| Source file | Spec section | Requirement IDs |
| --- | --- | --- |
| `Settings/DashboardMenuConfigProviderInterface.php` | The port: `current(): DashboardMenuConfig`, a worker-safe snapshot of the runtime settings | FR-RT-001 |
| `Settings/DashboardMenuConfig.php` | Runtime settings value object (`perPage` override clamped to 1..500, null = no override) | FR-RT-001 |
| `Settings/ConfiguredDashboardMenuConfigProvider.php` | Default provider: the bundle configuration (the 2.31 behaviour) | FR-RT-001 |
| `Settings/InstanceSettingsDashboardMenuConfigProvider.php` | Provider of `runtime_settings.source: instance_settings`: the Instance Settings section over the configuration | FR-RT-001 |
| `Settings/DashboardMenuRuntimeSettingsSection.php` | The Instance Settings section of the bundle (fields, ranges, translations) | FR-RT-001 |
| `Settings/DashboardMenuSettings.php` | Catalogue of every configuration key: type, default, secret flag, env-only flag and class | FR-RT-001 |
| `Resources/assets/src/logger-once.test.ts` | Vitest: the "script loaded" line prints once per page (REQ-ASSETS-005) | FR-TEST-001, FR-UI-002 |

## Coverage summary

| Category | Files | Mapped |
| --- | ---: | ---: |
| Bundle & DI | 11 | 11 |
| Attributes | 2 | 2 |
| CLI | 2 | 2 |
| API controller | 1 | 1 |
| Dashboard controllers | 3 | 3 |
| DataCollector & query profiling | 7 | 7 |
| Entities & persistence | 6 | 6 |
| Event subscribers | 3 | 3 |
| Forms | 13 | 13 |
| Live Component | 1 | 1 |
| Menu resolution services | 13 | 13 |
| Permissions & link resolvers | 7 | 7 |
| Twig PHP | 1 | 1 |
| Util | 2 | 2 |
| Security | 3 | 3 |
| Enums | 2 | 2 |
| Routing | 1 | 1 |
| Admin web UI view models | 2 | 2 |
| Symfony config | 5 | 5 |
| TypeScript sources | 6 | 6 |
| Built JavaScript and published CSS | 4 | 4 |
| Translations | 31 | 31 |
| Frontend menu template | 2 | 2 |
| Dashboard Twig views | 21 | 21 |
| Live Component template | 1 | 1 |
| Web Profiler views | 2 | 2 |
| Co-located Vitest sources (`FR-TEST-*`) | 3 | 3 |
| Additions 2.17–2.22 | 38 | 38 |
| Additions 2.23–2.28 (sweep 2026-11-22) | 22 | 22 |
| Additions 2.29–2.31 (sweep 2026-11-25) | 34 | 34 |
| Additions 2.32.0 (sweep 2026-12-17) | 7 | 7 |
| **Total production files (`git ls-files src`)** | **256** | **256** |

Built JavaScript is documented as published output of TypeScript sources; maintainers rebuild when TS changes.
