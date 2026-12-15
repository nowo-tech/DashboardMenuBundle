<?php

declare(strict_types=1);

namespace Nowo\DashboardMenuBundle\DependencyInjection;

use Nowo\DashboardMenuBundle\Enum\CssFramework;
use Nowo\DashboardMenuBundle\Enum\IconSet;
use Nowo\DashboardMenuBundle\Service\DashboardUiConfig;
use Nowo\DashboardMenuBundle\View\DashboardWebUi;
use Nowo\DashboardMenuBundle\View\HeaderActionsPlacement;
use Nowo\TransactionDoctrine\Symfony\Conflict\ConflictResponsePolicy;
use Symfony\Component\Config\Definition\Builder\ArrayNodeDefinition;
use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

use function array_diff;
use function array_key_exists;
use function array_keys;
use function implode;
use function in_array;
use function is_array;
use function is_int;
use function is_string;
use function preg_match;
use function str_contains;
use function str_ends_with;
use function str_starts_with;
use function strlen;
use function strpos;
use function strrpos;
use function substr;

/**
 * Configuration for Dashboard Menu Bundle.
 *
 * In YAML you can define: project, locales, default_locale, api, dashboard.
 * All menu registration and CSS classes are stored in the database; YAML only
 * provides defaults and selector options (e.g. for CSS classes).
 *
 * @author Héctor Franco Aceituno <hectorfranco@nowo.tech>
 * @copyright 2026 Nowo.tech
 */
final class Configuration implements ConfigurationInterface
{
    public const ALIAS = 'nowo_dashboard_menu';

    private const DEPRECATION_PACKAGE = 'nowo-tech/dashboard-menu-bundle';

    private const DEPRECATION_VERSION = '2.7';

    public function getConfigTreeBuilder(): TreeBuilder
    {
        $treeBuilder = new TreeBuilder(self::ALIAS);
        $root        = $treeBuilder->getRootNode();

        $root
            ->beforeNormalization()
                ->ifArray()
                ->then(static function (array $v): array {
                    $dashboard = is_array($v['dashboard'] ?? null) ? $v['dashboard'] : [];
                    $security  = is_array($v['security'] ?? null) ? $v['security'] : [];

                    if (array_key_exists('required_role', $dashboard) && !array_key_exists('access_roles', $security)) {
                        $role = $dashboard['required_role'];
                        if ($role === null || $role === '') {
                            $security['access_roles'] = [];
                        } elseif (is_string($role)) {
                            $security['access_roles'] = [$role];
                        }
                    }

                    $v['security'] = $security;

                    // REQ-UI-003 canonical keys: dashboard.enabled / path_prefix / layout_template → web_ui.* (the
                    // canonical key wins); dashboard.ui.templates → web_ui.templates (only values a host changed).
                    $webUi = is_array($v['web_ui'] ?? null) ? $v['web_ui'] : [];
                    foreach (['enabled', 'path_prefix', 'layout_template'] as $key) {
                        if (array_key_exists($key, $dashboard) && !array_key_exists($key, $webUi)) {
                            $webUi[$key] = $dashboard[$key];
                        }
                    }
                    // The 1.x default layout (CSS frameworks from CDNs) is gone: that value now means the UiKit layout.
                    if (($webUi['layout_template'] ?? null) === DashboardWebUi::LEGACY_LAYOUT) {
                        $webUi['layout_template'] = null;
                    }
                    $legacyTemplates = is_array($dashboard['ui']['templates'] ?? null) ? $dashboard['ui']['templates'] : [];
                    foreach ($legacyTemplates as $page => $template) {
                        if (
                            is_string($page) && is_string($template) && $template !== ''
                            && isset(DashboardWebUi::TEMPLATES[$page]) && $template !== DashboardWebUi::TEMPLATES[$page]
                            && !isset($webUi['templates'][$page])
                        ) {
                            $webUi['templates'][$page] = $template;
                        }
                    }
                    if ($webUi !== []) {
                        $v['web_ui'] = $webUi;
                    }

                    return $v;
                })
            ->end();
        $this->addProjectToAreaFallbackWhenDeniedSections($root);
        $this->addAreaAccessCheckerToMenuCollapseSections($root);
        $this->addMenuLayoutSection($root);
        $this->addDashboardSection($root);
        $this->addWebUiToSecuritySections($root);
        $root->append($this->runtimeSettingsNode());

        return $treeBuilder;
    }

    /**
     * 2.32 (REQ-RUNTIME-004): where the runtime settings (dashboard.pagination.per_page) come from. Env-only:
     * compile-time wiring.
     */
    private function runtimeSettingsNode(): ArrayNodeDefinition
    {
        $node = (new TreeBuilder('runtime_settings'))->getRootNode();
        $node
            ->info('2.32 (REQ-RUNTIME-004): where the runtime settings (dashboard.pagination.per_page) come from. Env-only: compile-time wiring.')
            ->addDefaultsIfNotSet()
            ->children()
                ->enumNode('source')
                    ->info('config = the bundle configuration and env, the 2.31 behaviour; instance_settings = the "dashboard_menu" section of nowo-tech/instance-settings-bundle over the configuration. A host can also alias DashboardMenuConfigProviderInterface to its own provider.')
                    ->values(['config', 'instance_settings'])
                    ->defaultValue('config')
                ->end()
            ->end();

        return $node;
    }

    /**
     * Adds the `project` to `area_fallback_when_denied` settings.
     */
    private function addProjectToAreaFallbackWhenDeniedSections(ArrayNodeDefinition $rootNode): void
    {
        $rootNode
            ->children()
                ->scalarNode('project')
                    ->info('Optional project identifier to differentiate menus when multiple apps share the same DB')
                    ->defaultNull()
                ->end()
                ->arrayNode('doctrine')
                    ->info('Doctrine DBAL connection and table prefix for menu entities.')
                    ->addDefaultsIfNotSet()
                    ->children()
                        ->scalarNode('connection')
                            ->info('Name of the Doctrine DBAL connection to use (e.g. default, or a custom connection).')
                            ->defaultValue('default')
                        ->end()
                        ->scalarNode('table_prefix')
                            ->info('Prefix prepended to table names (dashboard_menu, dashboard_menu_item). Empty = no prefix.')
                            ->defaultValue('')
                        ->end()
                        ->scalarNode('entity_manager')
                            ->info('Doctrine entity manager the menu entities are mapped on (2.18), e.g. a dedicated "dashboard_menu" manager of a DDD host: mapped there only (also with auto_mapping on the default one) and every read, write and reset of the bundle uses it. Null (default) = the manager that maps them.')
                            ->defaultNull()
                            ->validate()
                                ->ifTrue(static fn (mixed $value): bool => $value !== null && (!is_string($value) || preg_match('/^[A-Za-z0-9_]+$/', $value) !== 1))
                                ->thenInvalid('nowo_dashboard_menu.doctrine.entity_manager must be the name of a Doctrine entity manager (letters, digits and underscores).')
                            ->end()
                        ->end()
                    ->end()
                ->end()
                ->arrayNode('conflict_response')
                    ->info('2.23 (REQ-RUNTIME-003): answer of a lock conflict (deadlock, lock wait timeout, serialization failure) on the dashboard routes and the Live item form. Unset: nowo-tech/transaction-doctrine\'s conflict_response when that bundle is registered, else 409 with Retry-After 1.')
                    ->addDefaultsIfNotSet()
                    ->children()
                        ->scalarNode('status')
                            ->info('409 (default; CONFLICT_001 / CONFLICT_002 in X-Conflict-Code) or 503. Null: follow transaction-doctrine, else 409.')
                            ->defaultNull()
                            ->validate()
                                ->ifTrue(static fn (mixed $v): bool => $v !== null && !in_array($v, ConflictResponsePolicy::STATUSES, true))
                                ->thenInvalid('nowo_dashboard_menu.conflict_response.status must be 409 or 503, got %s.')
                            ->end()
                        ->end()
                        ->scalarNode('retry_after')
                            ->info('Retry-After seconds of a CONFLICT_001 answer. Null: follow transaction-doctrine, else 1.')
                            ->defaultNull()
                            ->validate()
                                ->ifTrue(static fn (mixed $v): bool => $v !== null && (!is_int($v) || $v < 0))
                                ->thenInvalid('nowo_dashboard_menu.conflict_response.retry_after must be null or an integer >= 0, got %s.')
                            ->end()
                        ->end()
                    ->end()
                ->end()
                ->arrayNode('cache')
                    ->info('Cache for the resolved menu tree (avoids N+1 and repeated DB hits). Uses filesystem when cache_pool is the default.')
                    ->addDefaultsIfNotSet()
                    ->children()
                        ->integerNode('ttl')
                            ->info('Time-to-live in seconds for the menu tree cache. Minimum 0 (0 = immediate expiry for saved items; behaviour depends on the PSR-6 pool).')
                            ->min(0)
                            ->defaultValue(60)
                        ->end()
                        ->scalarNode('pool')
                            ->info('Cache pool name (e.g. cache.app). Set to null or empty to disable tree cache.')
                            ->defaultValue('cache.app')
                        ->end()
                    ->end()
                ->end()
                ->arrayNode('icon_library_prefix_map')
                    ->info('Map full icon library names to short prefixes used when rendering the menu (e.g. bootstrap-icons → bi). Applied before passing the icon to ux_icon().')
                    ->useAttributeAsKey('library')
                    ->scalarPrototype()->end()
                    ->defaultValue(['bootstrap-icons' => 'bi'])
                ->end()
                ->variableNode('locales')
                    ->info('List of enabled locales for menu labels. When set, the request locale is used only if in this list; otherwise default_locale or the first locale is used. A literal list, or a parameter / env var holding one: "%app.locales%", "%kernel.enabled_locales%", "%env(json:APP_LOCALES)%" (resolved at runtime).')
                    ->defaultValue([])
                    ->validate()
                        ->ifTrue(static fn (mixed $v): bool => !is_string($v) && !self::isLocaleList($v))
                        ->thenInvalid('Invalid nowo_dashboard_menu.locales %s: use a list of locale codes or a parameter / env placeholder holding one.')
                    ->end()
                ->end()
                ->scalarNode('default_locale')
                    ->info('Fallback locale when the request locale is not in locales. If null, the first entry in locales is used.')
                    ->defaultNull()
                ->end()
                ->append($this->areasNode())
                ->scalarNode('area_default')
                    ->info('Area of the requests no area rule matches (and of requests without a route); null = no area (2.22).')
                    ->defaultNull()
                ->end()
                ->scalarNode('area_locale_pattern')
                    ->info('Regex of a leading locale path segment ignored when matching areas.path_prefixes (/es/developer is /developer); null = paths have no locale segment (2.22). It must carry the D modifier and be anchored at both ends (^…$, no top-level alternation) (2.22.1).')
                    ->defaultValue('/^[a-z]{2}(?:[_-][A-Za-z]{2})?$/D')
                    ->validate()
                        ->ifTrue(static fn (mixed $v): bool => is_string($v) && $v !== '' && !self::isAnchoredRegex($v))
                        ->thenInvalid('Invalid nowo_dashboard_menu.area_locale_pattern %s: it must be a valid regular expression with the D modifier, anchored at both ends (^ or \\A first, $ or \\z last, no top-level |), so it matches a whole path segment (e.g. "/^[a-z]{2}$/D").')
                    ->end()
                ->end()
                ->booleanNode('area_fallback_when_denied')
                    ->info('When true, dashboard_menu_area() never returns an area the user is not granted: it falls back to the default area (when granted), else the first granted area, else null. False (default) keeps resolving by path / route only. Areas are navigation, not authorization: protect the routes with access_control or voters either way (2.22).')
                    ->defaultFalse()
                ->end()
            ->end();
    }

    /**
     * Adds the `menu_layout` section (2.26.0): per menu code, a footer slot and per-section collapse.
     */
    private function addMenuLayoutSection(ArrayNodeDefinition $rootNode): void
    {
        $menu = $rootNode
            ->children()
                ->arrayNode('menu_layout')
                    ->info('Layout options per menu code (2.26.0), all opt-in: "footer" pins top-level items at the bottom of the sidebar, outside the scrolling sections (rendered by menu_footer.html.twig, removed from menu.html.twig); "sections" makes sections collapsible with a default state, remembered per person in localStorage. Default: empty, markup unchanged. See docs/USAGE.md "Footer slot and collapsible sections".')
                    ->useAttributeAsKey('code')
                    ->normalizeKeys(false)
                    ->arrayPrototype()
                        ->children()
                            ->scalarNode('storage_key')
                                ->info('localStorage key holding { "<menu code>:<section id>": collapsed }. Empty string disables persistence (the config default always applies).')
                                ->defaultValue('nowo.dashboardMenu.sectionCollapse')
                                ->validate()
                                    ->ifTrue(static fn (mixed $v): bool => !is_string($v))
                                    ->thenInvalid('menu_layout.<code>.storage_key must be a string (use "" to disable persistence), got %s.')
                                ->end()
                            ->end();
        $this->addLayoutSelectors($menu->arrayNode('footer')->info('Top-level items (links, or whole sections with their children) pinned in the footer slot.'), false);
        $this->addLayoutSelectors($menu->arrayNode('sections')->info('Sections that get a collapse toggle.'), true);
    }

    /**
     * Adds the item selector prototype shared by `menu_layout.<code>.footer` and `.sections`.
     */
    private function addLayoutSelectors(ArrayNodeDefinition $list, bool $withState): void
    {
        $item     = $list->arrayPrototype();
        $children = $item
            ->validate()
                ->ifTrue(static fn (array $v): bool => $v['id'] === null && $v['route'] === null && $v['label'] === null)
                ->thenInvalid('Each selector needs at least one of "id", "route" or "label".')
            ->end()
            ->children()
                ->integerNode('id')->info('Item id (database id of the menu item).')->defaultNull()->end()
                ->scalarNode('route')->info('Route name of the item (links only).')->defaultNull()->end()
                ->scalarNode('label')->info('Label of the item: the default label or any of its translations.')->defaultNull()->end();
        if ($withState) {
            $children
                ->booleanNode('collapsible')->info('Render the section with a collapse toggle button.')->defaultTrue()->end()
                ->booleanNode('collapsed')->info('Initial state when the person has no remembered choice. A section that holds the current item always opens.')->defaultFalse()->end();
        }
    }

    /**
     * Adds the `area_access_checker` to `menu_collapse` settings.
     */
    private function addAreaAccessCheckerToMenuCollapseSections(ArrayNodeDefinition $rootNode): void
    {
        $rootNode
            ->children()
                ->scalarNode('area_access_checker')
                    ->info('Service id of a MenuAreaAccessCheckerInterface that decides which areas a user may see; null = RoleMenuAreaAccessChecker (any of the area roles granted) (2.22).')
                    ->defaultNull()
                ->end()
                ->append($this->routePrefixMapNode('current_routes', 'Current-item rules for every menu: menu item route => request route prefixes that keep that link current (and its branch open) on nested pages (2.22). ORed with the built-in path match.'))
                ->append($this->hubNode())
                ->booleanNode('strict_permission_checker')
                    ->info('Throw a LogicException when a menu names a permission checker that cannot be resolved. Off by default: the menu then hides its keyed items, keeps keyless ones, logs an error and shows the fallback in the profiler (so a typo never locks you out of the dashboard).')
                    ->defaultFalse()
                ->end()
                ->arrayNode('permission_checker_choices')
                    ->info('Ordered list of permission checker service IDs (FQCN) for the dashboard dropdown. Each must implement MenuItemContextPermissionCheckerInterface (or a deprecated MenuPermissionCheckerInterface / MenuItemViewPermissionCheckerInterface). Tagged services are merged automatically; this list adds or orders them. The visible label is the service id unless the tag defines label= (or class metadata). Legacy YAML with only `order:` (and ignored `labels:`) is normalized to this list.')
                    ->beforeNormalization()
                        ->ifArray()
                        ->then(static function (array $v): array {
                            if (isset($v['order']) && is_array($v['order'])) {
                                return array_values(array_filter($v['order'], is_string(...)));
                            }
                            if (array_is_list($v)) {
                                return array_values(array_filter($v, is_string(...)));
                            }

                            return array_values(array_filter(array_keys($v), is_string(...)));
                        })
                    ->end()
                    ->scalarPrototype()->end()
                    ->defaultValue([])
                ->end()
                ->arrayNode('menu_link_resolver_choices')
                    ->info('Ordered list of link resolver service IDs (MenuItemContextLinkResolverInterface, or the deprecated MenuLinkResolverInterface / MenuItemViewLinkResolverInterface) for the "Link resolver" dropdown (item type service). Tagged resolvers are merged; this list adds or orders them. The visible label is the service id unless the tag defines label=. Legacy YAML with only `order:` is normalized to this list.')
                    ->beforeNormalization()
                        ->ifArray()
                        ->then(static function (array $v): array {
                            if (isset($v['order']) && is_array($v['order'])) {
                                return array_values(array_filter($v['order'], is_string(...)));
                            }
                            if (array_is_list($v)) {
                                return array_values(array_filter($v, is_string(...)));
                            }

                            return array_values(array_filter(array_keys($v), is_string(...)));
                        })
                    ->end()
                    ->scalarPrototype()->end()
                    ->defaultValue([])
                ->end()
                ->arrayNode('api')
                    ->addDefaultsIfNotSet()
                    ->children()
                        ->booleanNode('enabled')
                            ->info('Register the JSON API route nowo_dashboard_menu_api (requires importing the bundle routes.yaml). When false, the route is not registered.')
                            ->defaultValue(true)
                        ->end()
                        ->scalarNode('path_prefix')
                            ->info('Path prefix of the JSON API route: GET {path_prefix}/{code}.')
                            ->defaultValue('/api/menu')
                            ->validate()
                                ->ifTrue(static fn (mixed $v): bool => !is_string($v))
                                ->thenInvalid('api.path_prefix must be a string (e.g. "/api/menu"), got %s.')
                            ->end()
                        ->end()
                    ->end()
                ->end()
                ->arrayNode('menu_collapse')
                    ->info('Bootstrap-free nested collapse (2.6.0): menu.html.twig marks the menu root with data-dashboard-menu-collapse* attributes for public/js/menu-collapse.js. Opt-in; the script must be included by the host. See docs/USAGE.md "Nested collapse without Bootstrap JS".')
                    ->addDefaultsIfNotSet()
                    ->children()
                        ->booleanNode('enabled')
                            ->info('Emit the data-dashboard-menu-collapse* attributes on the rendered menu root (overridable per include with the menuCollapse variable). Default false: markup unchanged.')
                            ->defaultFalse()
                        ->end()
                        ->enumNode('mode')
                            ->info('"auto" (default): the script stands down while Bootstrap Collapse JS is loaded (no double toggle) and only restores / remembers state. "always": the script takes the toggles over (drops their data-bs-toggle).')
                            ->values(['auto', 'always'])
                            ->defaultValue('auto')
                        ->end()
                        ->scalarNode('storage_key')
                            ->info('localStorage key holding { <menu code>: { <panel id>: open } }. Empty string (or null) disables persistence.')
                            ->defaultValue('nowo.dashboardMenu.navCollapse')
                            ->beforeNormalization()
                                ->ifNull()
                                ->then(static fn (): string => '')
                            ->end()
                            ->validate()
                                ->ifTrue(static fn (mixed $v): bool => !is_string($v))
                                ->thenInvalid('menu_collapse.storage_key must be a string (use "" to disable persistence), got %s.')
                            ->end()
                        ->end()
                        ->enumNode('nested_default')
                            ->info('Initial state of the nested collapsible groups rendered by menu.html.twig (2.16.0). "expanded" (default): every group open (2.15 markup). "collapsed": every group closed. "current": open only the groups whose branch contains the current item. Applies with or without the menu_collapse script; per include: menuCollapseNestedDefault.')
                            ->values(['expanded', 'collapsed', 'current'])
                            ->defaultValue('expanded')
                        ->end()
                    ->end()
                ->end()
            ->end();
    }

    /**
     * Adds the `enabled` to `icon_selector_script_url` settings.
     */
    private function addDashboardEnabledToIconSelectorScriptUrlSections(ArrayNodeDefinition $dashboard): void
    {
        $dashboard
            ->children()
                ->booleanNode('enabled')
                    ->info('Deprecated alias of web_ui.enabled.')
                    ->setDeprecated(self::DEPRECATION_PACKAGE, self::DEPRECATION_VERSION, 'The "%path%.%node%" option is deprecated, use "nowo_dashboard_menu.web_ui.enabled" instead.')
                ->end()
                ->scalarNode('layout_template')
                    ->info('Deprecated alias of web_ui.layout_template (the 1.x default layout is removed: null = UiKit layout).')
                    ->setDeprecated(self::DEPRECATION_PACKAGE, self::DEPRECATION_VERSION, 'The "%path%.%node%" option is deprecated, use "nowo_dashboard_menu.web_ui.layout_template" (null = nowo_ui_kit.layouts.admin) instead.')
                ->end()
                ->scalarNode('css_framework')
                    ->defaultValue(CssFramework::Bootstrap5->value)
                    ->setDeprecated(self::DEPRECATION_PACKAGE, self::DEPRECATION_VERSION, 'The "%path%.%node%" option is deprecated, set "nowo_ui_kit.css_framework" instead.')
                    ->info('Deprecated: the dashboard pages follow nowo_ui_kit.css_framework (seeded from this value when set here and not in nowo_ui_kit).')
                    ->validate()
                        ->ifNotInArray(CssFramework::values())
                        ->thenInvalid('Invalid css_framework "%s".')
                    ->end()
                ->end()
                ->scalarNode('icon_set')
                    ->defaultValue(IconSet::BootstrapIcons->value)
                    ->setDeprecated(self::DEPRECATION_PACKAGE, self::DEPRECATION_VERSION, 'The "%path%.%node%" option is deprecated, set "nowo_ui_kit.icon_set" instead.')
                    ->info('Deprecated: row action icons follow nowo_ui_kit.icon_set (seeded from this value when set here and not in nowo_ui_kit).')
                    ->validate()
                        ->ifNotInArray(IconSet::values())
                        ->thenInvalid('Invalid icon_set "%s".')
                    ->end()
                ->end()
                ->scalarNode('path_prefix')
                    ->info('Deprecated alias of web_ui.path_prefix (the URL prefix itself is set when importing routes_dashboard.yaml).')
                    ->setDeprecated(self::DEPRECATION_PACKAGE, '2.0', 'The option "%path%" is deprecated. Use "nowo_dashboard_menu.web_ui.path_prefix" and configure the same prefix in your app routing (e.g. config/routes.yaml) when importing @NowoDashboardMenuBundle/Resources/config/routes_dashboard.yaml.')
                ->end()
                ->arrayNode('route_name_exclude_patterns')
                    ->info('Regex patterns to exclude route names from the route selector (e.g. "^_" to hide internal routes, "^(web_profiler|_)" for profiler).')
                    ->scalarPrototype()->end()
                    ->defaultValue([])
                ->end()
                ->arrayNode('pagination')
                    ->info('Pagination for the menus list in the dashboard.')
                    ->addDefaultsIfNotSet()
                    ->children()
                        ->booleanNode('enabled')
                            ->info('When true, the menus list is paginated.')
                            ->defaultValue(true)
                        ->end()
                        ->integerNode('per_page')
                            ->info('Number of menus per page when pagination is enabled.')
                            ->min(1)
                            ->max(500)
                            ->defaultValue(20)
                        ->end()
                    ->end()
                ->end()
                ->arrayNode('modals')
                    ->info('Modal dialog size per type: normal (default), lg, or xl (Bootstrap 5).')
                    ->addDefaultsIfNotSet()
                    ->children()
                        ->scalarNode('menu_form')
                            ->info('New menu and edit menu modals.')
                            ->defaultValue('normal')
                            ->validate()
                                ->ifNotInArray(['normal', 'lg', 'xl'])
                                ->thenInvalid('Must be normal, lg, or xl.')
                            ->end()
                        ->end()
                        ->scalarNode('copy')
                            ->info('Copy menu modal.')
                            ->defaultValue('normal')
                            ->validate()
                                ->ifNotInArray(['normal', 'lg', 'xl'])
                                ->thenInvalid('Must be normal, lg, or xl.')
                            ->end()
                        ->end()
                        ->scalarNode('item_form')
                            ->info('Add/edit item modal.')
                            ->defaultValue('lg')
                            ->validate()
                                ->ifNotInArray(['normal', 'lg', 'xl'])
                                ->thenInvalid('Must be normal, lg, or xl.')
                            ->end()
                        ->end()
                        ->scalarNode('delete')
                            ->info('Delete confirmation modals.')
                            ->defaultValue('normal')
                            ->validate()
                                ->ifNotInArray(['normal', 'lg', 'xl'])
                                ->thenInvalid('Must be normal, lg, or xl.')
                            ->end()
                        ->end()
                    ->end()
                ->end()
                ->append($this->dashboardUiNode())
                ->scalarNode('icon_selector_script_url')
                    ->info('Optional URL of the icon-selector Stimulus/script asset. When set, the dashboard layout sets window.dashboardMenuIconSelectorScriptUrl so the item form modal can init the icon selector. Use with nowo-tech/icon-selector-bundle and Symfony UX (Stimulus).')
                    ->defaultNull()
                ->end()
            ->end();
    }

    /**
     * Adds the `stimulus_script_url` to `group_classes` settings.
     */
    private function addDashboardStimulusScriptUrlToGroupClassesSections(ArrayNodeDefinition $dashboard): void
    {
        $dashboard
            ->children()
                ->scalarNode('stimulus_script_url')
                    ->info('Optional URL of a script that loads Stimulus and the Live controller and sets window.Stimulus. When set, the dashboard layout includes this script so the item form Live Component works in the modal. Use the bundle default (null = use bundled script), or your app entry (e.g. Vite) that exposes window.Stimulus.')
                    ->defaultNull()
                ->end()
                ->integerNode('import_max_bytes')
                    ->info('Maximum size in bytes for JSON import file uploads. Default 2 MiB. Prevents DoS from very large uploads.')
                    ->min(1024)
                    ->defaultValue(2097152)
                ->end()
                ->integerNode('position_step')
                    ->info('Gap used when re-indexing item positions from the menu detail dashboard (e.g. 100 → positions 100, 200, 300 per sibling group). Minimum 1.')
                    ->min(1)
                    ->defaultValue(100)
                ->end()
                ->scalarNode('required_role')
                    ->info('DEPRECATED: use security.access_roles. When set (e.g. ROLE_ADMIN), maps to security.access_roles for BC.')
                    ->defaultNull()
                    ->setDeprecated('nowo-tech/dashboard-menu-bundle', '1.0', 'Use "nowo_dashboard_menu.security.access_roles" instead of "dashboard.required_role".')
                ->end()
                ->arrayNode('import_export_rate_limit')
                    ->info('Optional rate limit for import and export actions: limit requests per interval per user/IP. E.g. { limit: 10, interval: 60 } = 10 per minute.')
                    ->canBeDisabled()
                    ->children()
                        ->integerNode('limit')
                            ->min(1)
                            ->defaultValue(10)
                        ->end()
                        ->integerNode('interval')
                            ->info('Time window in seconds.')
                            ->min(1)
                            ->defaultValue(60)
                        ->end()
                    ->end()
                ->end()
                ->arrayNode('permission_key_choices')
                    ->info('List of permission keys shown in the item form "Permission key" selector (e.g. authenticated, admin, path:/). When set, the field becomes a dropdown with autocomplete; when empty, a plain text input is used.')
                    ->scalarPrototype()->end()
                    ->defaultValue([])
                ->end()
                ->arrayNode('id_options')
                    ->info('List of HTML id values for the root <ul> when editing a menu. When set, the "ulId" field becomes a dropdown; when empty, it becomes a plain text input.')
                    ->scalarPrototype()->end()
                    ->defaultValue([])
                ->end()
                ->scalarNode('icon_size')
                    ->info('CSS size used to render menu item icons (applied to SVG via width/height and to legacy icons via `font-size`). Example: `1em`, `16px`, `24px`.')
                    ->defaultValue('1em')
                ->end()
                ->booleanNode('autocomplete_bootstrap')
                    ->info('When true (default), dashboard.js registers Symfony UX Autocomplete (the built-in, bundled js/autocomplete.js, served from the bundle assets: no CDN) and injects the UiKit local Tom Select stylesheets if the host Stimulus app has not registered the controller. Set false when the host app ships UX Autocomplete and its own Tom Select styles. The script never re-registers a controller the host already registered.')
                    ->defaultTrue()
                ->end()
                ->booleanNode('item_span_active')
                    ->info('When true, the item label (non-section items) is wrapped in an extra <span> element. This controls rendering of the wrapper in menu.html.twig.')
                    ->defaultValue(false)
                ->end()
                ->enumNode('nested_group_display')
                    ->info('How menu.html.twig draws a collapsible section nested in another section: "collapsible" (default, a heading link plus the chevron button) or "link_row" (one <button> toggle row in the link style: icon, label, chevron on the right; classes from group_classes). Top-level sections are unchanged.')
                    ->values(['collapsible', 'link_row'])
                    ->defaultValue('collapsible')
                ->end()
                ->enumNode('group_children_marker')
                    ->info('Marker of the links whose parent is a section (rendered as a nested list, not flattened): "none" (default, their icon) or "dot" (an empty <span class="group_classes.dot"> instead of the icon, styled by the host as a list bullet).')
                    ->values(['none', 'dot'])
                    ->defaultValue('none')
                ->end()
                ->scalarNode('toggle_icon')
                    ->info('Symfony UX icon name of the expand / collapse chevrons in menu.html.twig (e.g. "tabler:chevron-down", rendered with ux_icon and class menu-nested-toggle-svg). Null (default) keeps the inline SVG triangle.')
                    ->defaultNull()
                    ->validate()
                        ->ifTrue(static fn (mixed $v): bool => $v !== null && (!is_string($v) || preg_match('/^[a-z0-9-]+:[a-z0-9-]+$/i', $v) !== 1))
                        ->thenInvalid('dashboard.toggle_icon must be null or a UX icon name "prefix:name", got %s.')
                    ->end()
                ->end()
                ->arrayNode('group_classes')
                    ->info('CSS classes of the markup added by nested_group_display "link_row" and group_children_marker "dot".')
                    ->addDefaultsIfNotSet()
                    ->children()
                        ->scalarNode('toggle')->info('Class added to the link-row <button> (after the link classes).')->defaultValue('menu-group-toggle')->end()
                        ->scalarNode('label')->info('Class of the <span> holding the group label.')->defaultValue('menu-group-label')->end()
                        ->scalarNode('chevron')->info('Class of the chevron icon of the link row.')->defaultValue('menu-group-chevron')->end()
                        ->scalarNode('dot')->info('Class of the dot <span> of the group children.')->defaultValue('menu-group-dot')->end()
                    ->end()
                ->end()
            ->end();
    }

    /**
     * Adds the `menu` to `collapsed` settings.
     */
    private function addDashboardCssClassOptionsMenuToCollapsedSections(ArrayNodeDefinition $cssClassOptions): void
    {
        $cssClassOptions
            ->children()
                ->arrayNode('menu')
                    ->info('CSS classes for the root <ul>.')
                    ->scalarPrototype()->end()
                    ->defaultValue(['nav flex-column', 'nav flex-row', 'dropdown-menu dropdown-menu-end', 'nav flex-wrap gap-1'])
                ->end()
                ->arrayNode('item')
                    ->info('CSS classes for each <li>.')
                    ->scalarPrototype()->end()
                    ->defaultValue(['nav-item', 'dropdown-item', ''])
                ->end()
                ->arrayNode('link')
                    ->info('CSS classes for each <a>.')
                    ->scalarPrototype()->end()
                    ->defaultValue(['nav-link', 'dropdown-item', 'nav-link link-secondary'])
                ->end()
                ->arrayNode('children')
                    ->info('CSS classes for nested <ul>.')
                    ->scalarPrototype()->end()
                    ->defaultValue(['nav flex-column ms-2', 'nav flex-column', 'dropdown-menu'])
                ->end()
                ->arrayNode('section_children')
                    ->info('CSS classes for the <ul> directly under itemType "section" (when set on the menu entity).')
                    ->scalarPrototype()->end()
                    ->defaultValue(['nav flex-column list-unstyled ps-0', 'nav flex-column ms-2', 'nav flex-column', ''])
                ->end()
                ->arrayNode('section_child_item')
                    ->info('CSS classes for <li> when the item is a direct child of itemType "section" (when set on the menu entity).')
                    ->scalarPrototype()->end()
                    ->defaultValue(['nav-item ms-0', 'nav-item', ''])
                ->end()
                ->arrayNode('section_child_link')
                    ->info('CSS classes for <a> when the link is a direct child of itemType "section" (when set on the menu entity).')
                    ->scalarPrototype()->end()
                    ->defaultValue(['nav-link d-flex align-items-center ps-0', 'nav-link py-0 d-flex align-items-center menu-title text-truncate ps-0', 'nav-link', ''])
                ->end()
                ->arrayNode('section_label')
                    ->info('CSS classes for the <span> label of section items (itemType "section").')
                    ->scalarPrototype()->end()
                    ->defaultValue(['menu-section-label', ''])
                ->end()
                ->arrayNode('section')
                    ->info('CSS classes applied to <li> when itemType is "section".')
                    ->scalarPrototype()->end()
                    ->defaultValue(['menu-section', 'navigation-header', ''])
                ->end()
                ->arrayNode('divider')
                    ->info('CSS classes applied to <li> when itemType is "divider".')
                    ->scalarPrototype()->end()
                    ->defaultValue(['menu-divider', ''])
                ->end()
                ->arrayNode('span')
                    ->info('CSS classes for the wrapper <span> of item labels (non-section items) when `item_span_active` is enabled.')
                    ->scalarPrototype()->end()
                    ->defaultValue(['d-flex align-items-center flex-nowrap', ''])
                ->end()
                ->arrayNode('current')
                    ->info('CSS classes for the current <a>.')
                    ->scalarPrototype()->end()
                    ->defaultValue(['active', ''])
                ->end()
                ->arrayNode('branch_expanded')
                    ->info('CSS classes for <li> when the current route is in its branch.')
                    ->scalarPrototype()->end()
                    ->defaultValue(['active-branch', 'active-branch-has-children', ''])
                ->end()
                ->arrayNode('has_children')
                    ->info('CSS classes for <li> when the item has children.')
                    ->scalarPrototype()->end()
                    ->defaultValue(['dropdown', 'has-children', ''])
                ->end()
                ->arrayNode('expanded')
                    ->info('CSS classes for <li> when its children block is open.')
                    ->scalarPrototype()->end()
                    ->defaultValue(['expanded', ''])
                ->end()
                ->arrayNode('collapsed')
                    ->info('CSS classes for <li> when its children block is closed.')
                    ->scalarPrototype()->end()
                    ->defaultValue(['collapsed', ''])
                ->end()
            ->end();
    }

    /**
     * Adds the `css_class_options` section; its large children have their own methods.
     */
    private function addDashboardCssClassOptionsSection(ArrayNodeDefinition $dashboard): void
    {
        $cssClassOptions = $dashboard->children()->arrayNode('css_class_options');
        $cssClassOptions
            ->info('Lists of CSS classes shown as selectors in the dashboard when editing a menu. Override in app config to customize options.')
            ->addDefaultsIfNotSet();
        $this->addDashboardCssClassOptionsMenuToCollapsedSections($cssClassOptions);
    }

    /**
     * Adds the `dashboard` section; its large children have their own methods.
     */
    private function addDashboardSection(ArrayNodeDefinition $rootNode): void
    {
        $dashboard = $rootNode->children()->arrayNode('dashboard');
        $dashboard
            ->info('Admin dashboard to manage menus and items. Import routes with prefix (e.g. /admin/menus).')
            ->addDefaultsIfNotSet();
        $this->addDashboardEnabledToIconSelectorScriptUrlSections($dashboard);
        $this->addDashboardStimulusScriptUrlToGroupClassesSections($dashboard);
        $this->addDashboardCssClassOptionsSection($dashboard);
    }

    /**
     * Adds the `web_ui` to `security` settings.
     */
    private function addWebUiToSecuritySections(ArrayNodeDefinition $rootNode): void
    {
        $rootNode
            ->children()
                ->arrayNode('web_ui')
                    ->info('REQ-UI-003 admin dashboard: pages extend the UiKit scaffolds; theme them once in nowo_ui_kit.theme (per-bundle exception: nowo_ui_kit.theme.bundles.NowoDashboardMenuBundle).')
                    ->addDefaultsIfNotSet()
                    ->children()
                        ->booleanNode('enabled')
                            ->info('Enable the admin dashboard routes (import @NowoDashboardMenuBundle/Resources/config/routes_dashboard.yaml with your prefix).')
                            ->defaultFalse()
                        ->end()
                        ->scalarNode('path_prefix')
                            ->info('URL prefix the host imports routes_dashboard.yaml with (informational: lock it in security.access_control).')
                            ->defaultValue('/admin/menus')
                        ->end()
                        ->scalarNode('layout_template')
                            ->info('Layout the dashboard scaffolds extend instead of nowo_ui_kit.layouts.admin (null = UiKit layout). It must render the UiKit canonical blocks (nowo_ui_content…); a 1.x layout that renders "nowo_dashboard_menu_content" is bridged (deprecated).')
                            ->defaultNull()
                        ->end()
                        ->enumNode('header_actions')
                            ->info('Where the header actions (New menu, Import, Export, Edit, Add item…) go: "buttons" (default) = one button per action in the page header; "page_actions" = UiKit View\\Action items in the square page-actions menu (UiKit split header; the compact header of the host reads the same PageHeader actions). Needs UiKit 2.21+.')
                            ->values(HeaderActionsPlacement::MODES)
                            ->defaultValue(HeaderActionsPlacement::BUTTONS)
                        ->end()
                        ->arrayNode('index')
                            ->info('Menus list page (2.10+).')
                            ->addDefaultsIfNotSet()
                            ->children()
                                ->scalarNode('intro')
                                    ->info('Intro paragraph under the page title (UiKit page header intro / theme slot page_intro): translation key or text of index.intro_domain, e.g. dashboard.menus_intro (bundle copy). Null = no intro.')
                                    ->defaultNull()
                                ->end()
                                ->scalarNode('intro_domain')
                                    ->info('Translation domain of index.intro (default NowoDashboardMenuBundle; e.g. messages for host copy).')
                                    ->defaultValue('NowoDashboardMenuBundle')
                                    ->cannotBeEmpty()
                                ->end()
                            ->end()
                        ->end()
                        ->arrayNode('templates')
                            ->info('Per-page template override (page => template): ' . implode(', ', array_keys(DashboardWebUi::TEMPLATES)) . '. Prefer a thin {% extends \'@!NowoDashboardMenuBundle/…\' %} that overrides a data block.')
                            ->normalizeKeys(false)
                            ->useAttributeAsKey('page')
                            ->scalarPrototype()->cannotBeEmpty()->end()
                            ->validate()
                                ->ifTrue(static fn (array $v): bool => array_diff(array_keys($v), array_keys(DashboardWebUi::TEMPLATES)) !== [])
                                ->thenInvalid('Unknown nowo_dashboard_menu.web_ui.templates page in %s. Allowed: ' . implode(', ', array_keys(DashboardWebUi::TEMPLATES)) . '.')
                            ->end()
                        ->end()
                    ->end()
                ->end()
                ->arrayNode('security')
                    ->info('Dashboard admin access control (REQ-UI-002). Host should also lock dashboard.path_prefix via security.access_control.')
                    ->addDefaultsIfNotSet()
                    ->children()
                        ->scalarNode('access_checker')
                            ->defaultNull()
                            ->info('Optional service id implementing DashboardMenuAccessCheckerInterface. Null uses the built-in role checker.')
                        ->end()
                        ->arrayNode('access_roles')
                            ->scalarPrototype()->end()
                            ->defaultValue(['ROLE_ADMIN'])
                            ->info('User must be granted at least one role. Empty list denies access (fail-closed) unless security.access_checker is set.')
                        ->end()
                        ->booleanNode('allow_unauthenticated')
                            ->defaultFalse()
                            ->info('DEV/DEMO ONLY. When true, dashboard may load without SecurityBundle / without login. Production MUST keep false.')
                        ->end()
                    ->end()
                ->end()
            ->end();
    }

    /**
     * {@code dashboard.ui}: admin chrome hooks (class map, partial paths, template overrides). All opt-in;
     * defaults keep the bundle markup for the configured css_framework.
     */
    private function dashboardUiNode(): ArrayNodeDefinition
    {
        /** @var ArrayNodeDefinition $node */
        $node = (new TreeBuilder('ui'))->getRootNode();
        $node
            ->info('Deprecated (2.7): 1.x admin chrome hooks. Theme the pages once with nowo_ui_kit.theme (classes are bridged into nowo_ui_kit.theme.bundles.NowoDashboardMenuBundle); templates map to web_ui.templates. See docs/UPGRADING.md.')
            ->setDeprecated(self::DEPRECATION_PACKAGE, self::DEPRECATION_VERSION, 'The "%path%.%node%" option is deprecated: theme the dashboard with "nowo_ui_kit.theme" (classes → nowo_ui_kit.theme.bundles.NowoDashboardMenuBundle.classes, templates → nowo_dashboard_menu.web_ui.templates). See docs/UPGRADING.md.')
            ->addDefaultsIfNotSet()
            ->children()
                ->booleanNode('include_ui_kit_css')
                    ->info('Append UiKit nowo-ui.css after the layout stylesheets (dashboard/base.html.twig). Set false when the host layout already loads it (re-appending reasserts UiKit :root tokens).')
                    ->defaultTrue()
                ->end()
                ->booleanNode('header_actions_in_layout')
                    ->info('When true, pages do not render their header (back link, title, primary actions) / toolbar in the body; the actions HTML is exposed as nowo_dashboard_menu_header_actions for the layout_template to place.')
                    ->defaultFalse()
                ->end()
                ->enumNode('index_view')
                    ->info('Menus list markup: "list" (default) or "table" (code / name / items / context / actions columns).')
                    ->values(DashboardUiConfig::INDEX_VIEWS)
                    ->defaultValue('list')
                ->end()
                ->enumNode('actions_column')
                    ->info('Position of the actions column in the items table (show page): "first" (default) or "last".')
                    ->values(DashboardUiConfig::ACTIONS_COLUMNS)
                    ->defaultValue('first')
                ->end()
                ->enumNode('row_action_display')
                    ->info('Row action content: null (default) = bundle SVG icons only; icon | text | icon_text render partials.row_action_inner (UiKit row_actions_display contract).')
                    ->values([null, ...DashboardUiConfig::ROW_ACTION_DISPLAYS])
                    ->defaultNull()
                ->end()
                ->scalarNode('region_attribute')
                    ->info('Optional attribute name (e.g. data-testid) set on page regions: dashboard-menu-menus-table, dashboard-menu-items-table, dashboard-menu-sortable.')
                    ->defaultNull()
                ->end()
                ->arrayNode('header_action_variants')
                    ->info('Per-action button variant for the page header actions (block dashboard_header_actions), e.g. { edit_menu: secondary }. Keys: ' . implode(', ', DashboardUiConfig::HEADER_ACTIONS) . '. Values: ' . implode('|', DashboardUiConfig::BUTTON_VARIANTS) . ' (class-map key button_<variant>, else UiKit ui.btn(variant)). Unset actions keep the bundle variant.')
                    ->useAttributeAsKey('action')
                    ->enumPrototype()->values(DashboardUiConfig::BUTTON_VARIANTS)->end()
                    ->defaultValue([])
                    ->validate()
                        ->ifTrue(static fn (array $map): bool => array_diff(array_keys($map), DashboardUiConfig::HEADER_ACTIONS) !== [])
                        ->thenInvalid('Unknown dashboard.ui.header_action_variants key in %s. Allowed keys: ' . implode(', ', DashboardUiConfig::HEADER_ACTIONS) . '.')
                    ->end()
                ->end()
                ->arrayNode('form_themes')
                    ->info('Form themes applied to every dashboard form (pages, modal bodies, Live item form).')
                    ->scalarPrototype()->end()
                    ->defaultValue([])
                ->end()
                ->append($this->classesNode())
                ->arrayNode('partials')
                    ->info('Partial templates the pages include (same variables as the bundle partials; see docs/USAGE.md).')
                    ->addDefaultsIfNotSet()
                    ->children()
                        ->scalarNode('pagination')->defaultValue(DashboardUiConfig::DEFAULT_PARTIALS['pagination'])->end()
                        ->scalarNode('row_action_inner')->defaultValue(DashboardUiConfig::DEFAULT_PARTIALS['row_action_inner'])->end()
                        ->scalarNode('modal')->defaultValue(DashboardUiConfig::DEFAULT_PARTIALS['modal'])->end()
                    ->end()
                ->end()
                ->append($this->templatesNode())
            ->end();

        return $node;
    }

    private function classesNode(): ArrayNodeDefinition
    {
        /** @var ArrayNodeDefinition $node */
        $node = (new TreeBuilder('classes'))->getRootNode();
        $node
            ->info('CSS class map. Unset (null) = UiKit macro for css_framework; a string replaces the bundle class ("" drops it).')
            ->addDefaultsIfNotSet();
        $children = $node->children();
        foreach (DashboardUiConfig::CLASS_KEYS as $key) {
            $children->scalarNode($key)->defaultNull()->end();
        }
        $children->end();

        return $node;
    }

    private function templatesNode(): ArrayNodeDefinition
    {
        /** @var ArrayNodeDefinition $node */
        $node = (new TreeBuilder('templates'))->getRootNode();
        $node
            ->info('Page / partial templates rendered by the dashboard. Point to a host template that {% extends %} the bundle one and overrides blocks.')
            ->addDefaultsIfNotSet();
        $children = $node->children();
        foreach (DashboardUiConfig::DEFAULT_TEMPLATES as $key => $default) {
            $children->scalarNode($key)->defaultValue($default)->end();
        }
        $children->end();

        return $node;
    }

    private function areasNode(): ArrayNodeDefinition
    {
        /** @var ArrayNodeDefinition $node */
        $node = (new TreeBuilder('areas'))->getRootNode();
        $node
            ->info('Application areas (2.22; names are normalised like any config key: my-area becomes my_area), e.g. dashboard, development, organization, preferences: each has its own sidebar menu, home page, visibility roles and the path / route rules that map a request to it. Empty = no areas (nothing changes).')
            ->useAttributeAsKey('name')
            ->arrayPrototype()
                ->children()
                    ->scalarNode('menu')->info('Menu code of the area sidebar (default: the area name).')->defaultNull()->end()
                    ->scalarNode('label')->info('Label or translation key (translated by the host template).')->defaultNull()->end()
                    ->scalarNode('icon')->info('Icon name (e.g. tabler:shield-cog).')->defaultNull()->end()
                    ->scalarNode('home_route')->info('Route of the area home page (its hub); never shown as a hub card.')->defaultNull()->end()
                    ->arrayNode('roles')
                        ->info('isGranted() attributes (roles or voter attributes, subject = the MenuArea); any one grants the area. Empty = every user. NAVIGATION ONLY: roles decide which areas are listed, they never authorize a request nor filter the area menu or hub cards; protect the area routes with access_control or voters.')
                        ->scalarPrototype()->end()
                    ->end()
                    ->arrayNode('path_prefixes')
                        ->info('Path prefixes of the area (/developer), matched on whole segments; the longest match wins and decides before route names.')
                        ->scalarPrototype()->end()
                    ->end()
                    ->arrayNode('route_prefixes')
                        ->info('Route name prefixes of the area pages outside its paths (kit pages); areas are tried in configuration order.')
                        ->scalarPrototype()->end()
                    ->end()
                    ->arrayNode('exclude_route_prefixes')
                        ->info('Route name prefixes that never belong to this area, neither by path_prefixes nor by route_prefixes (2.22.1: vetoed at the path step too, e.g. a kit mounted under the area paths).')
                        ->scalarPrototype()->end()
                    ->end()
                ->end()
                ->append($this->routePrefixMapNode('current_routes', 'Current-item rules for the links of this area menu: menu item route => request route prefixes.'))
            ->end();

        return $node;
    }

    private function routePrefixMapNode(string $name, string $info): ArrayNodeDefinition
    {
        /** @var ArrayNodeDefinition $node */
        $node = (new TreeBuilder($name))->getRootNode();
        $node
            ->info($info)
            ->useAttributeAsKey('route')
            ->normalizeKeys(false)
            ->arrayPrototype()
                ->beforeNormalization()->ifString()->then(static fn (string $v): array => [$v])->end()
                ->scalarPrototype()->end()
            ->end();

        return $node;
    }

    private function hubNode(): ArrayNodeDefinition
    {
        /** @var ArrayNodeDefinition $node */
        $node = (new TreeBuilder('hub'))->getRootNode();
        $node
            ->info('Hub pages built from an area menu tree (dashboard_menu_hub(), @NowoDashboardMenuBundle/hub.html.twig) (2.22).')
            ->addDefaultsIfNotSet()
            ->children()
                ->arrayNode('exclude_routes')
                    ->info('Routes never shown as cards (besides every areas.*.home_route).')
                    ->scalarPrototype()->end()
                ->end()
                ->scalarNode('testid_prefix')
                    ->info('Prefix of the default card data-testid (prefix + route with dashes).')
                    ->defaultValue('dashboard-menu-hub-')
                ->end()
                ->arrayNode('cards')
                    ->info('Hub-only card extras by menu item route: intro (text or translation key), testid, tour (data-tour), badge (key resolved by a MenuHubBadgeProviderInterface).')
                    ->useAttributeAsKey('route')
                    ->normalizeKeys(false)
                    ->arrayPrototype()
                        ->children()
                            ->scalarNode('intro')->defaultNull()->end()
                            ->scalarNode('testid')->defaultNull()->end()
                            ->scalarNode('tour')->defaultNull()->end()
                            ->scalarNode('badge')->defaultNull()->end()
                        ->end()
                    ->end()
                ->end()
            ->end();

        return $node;
    }

    /**
     * Whether the pattern compiles, carries the D modifier and is anchored at both ends: its body starts with `^` or
     * `\A`, ends with an unescaped `$` or `\z`, and has no top-level `|` (`^es|fr$` is not anchored on both
     * branches). An unanchored pattern such as `/[a-z]{2}/D` would strip `developer` as a "locale" (QI-I6).
     */
    private static function isAnchoredRegex(string $pattern): bool
    {
        if (@preg_match($pattern, '') === false) {
            return false;
        }
        if (preg_match('/([a-zA-Z]*)$/', $pattern, $m) !== 1 || !str_contains($m[1], 'D')) {
            return false;
        }

        $open  = $pattern[0];
        $close = ['(' => ')', '{' => '}', '[' => ']', '<' => '>'][$open] ?? $open;
        $end   = strrpos($pattern, $close);
        if ($end === false || $end < 1) {
            return false;
        }
        $body = substr($pattern, 1, $end - 1);

        return (str_starts_with($body, '^') || str_starts_with($body, '\\A'))
            && self::endsWithAnchor($body)
            && !self::hasTopLevelAlternation($body, str_contains($m[1], 'x'));
    }

    private static function endsWithAnchor(string $body): bool
    {
        $length = strlen($body);
        if (str_ends_with($body, '$')) {
            $anchor = $length - 1;
        } elseif (str_ends_with($body, '\\z')) {
            $anchor = $length - 2;
        } else {
            return false;
        }
        // The anchor must not be escaped: an odd number of backslashes before `$` makes it a literal.
        $backslashes = 0;
        for ($i = $anchor - 1; $i >= 0 && $body[$i] === '\\'; --$i) {
            ++$backslashes;
        }

        return $backslashes % 2 === 0;
    }

    private static function hasTopLevelAlternation(string $body, bool $extended): bool
    {
        $depth   = 0;
        $inClass = false;
        $length  = strlen($body);
        for ($i = 0; $i < $length; ++$i) {
            $char = $body[$i];
            if ($char === '\\') {
                ++$i;

                continue;
            }
            if ($inClass) {
                $inClass = $char !== ']';

                continue;
            }
            if ($char === '[') {
                $inClass = true;
                // A `]` right after `[` or `[^` is a literal member of the class.
                if (($body[$i + 1] ?? '') === '^') {
                    ++$i;
                }
                if (($body[$i + 1] ?? '') === ']') {
                    ++$i;
                }
            } elseif ($char === '(') {
                ++$depth;
            } elseif ($char === ')') {
                --$depth;
            } elseif ($extended && $char === '#') {
                // Under the x modifier, `#` starts a comment that runs to the next newline.
                $newline = strpos($body, "\n", $i);
                if ($newline === false) {
                    break;
                }
                $i = $newline;
            } elseif ($char === '|' && $depth === 0) {
                return true;
            }
        }

        return false;
    }

    private static function isLocaleList(mixed $v): bool
    {
        if (!is_array($v)) {
            return false;
        }
        foreach ($v as $locale) {
            if (!is_string($locale)) {
                return false;
            }
        }

        return true;
    }
}
