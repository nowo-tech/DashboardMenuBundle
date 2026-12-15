<?php

declare(strict_types=1);

namespace Nowo\DashboardMenuBundle\Settings;

/**
 * Declared settings of the bundle (REQ-RUNTIME-004 rule 5), the same list as the table in docs/CONFIGURATION.md: every
 * leaf of the `nowo_dashboard_menu` configuration tree (a test keeps the two in step).
 *
 * - `source: port`: runtime settings served by {@see DashboardMenuConfigProviderInterface}; they may come from the database
 *   (`env_only` false). `key` is the Instance Settings field name (section {@see self::SECTION}); `config` is the
 *   configuration path whose value applies when no override is stored.
 * - `source: config`: env-only settings (`env_only` true), read from the bundle configuration when the container is
 *   built and never from the database. `why` is the REQ-RUNTIME-004 rule 6 class of the exclusion.
 *
 * `config` is the `nowo_dashboard_menu` configuration path (`*` is a prototype key; list and map nodes are one setting). The bundle
 * owns no secret a database could hold, so no setting is flagged secret.
 */
final class DashboardMenuSettings
{
    /** Instance Settings section name of the runtime settings (key prefix `dashboard_menu.`). */
    public const SECTION = 'dashboard_menu';

    public const PER_PAGE = 'per_page';

    /** {@see self::SETTINGS} `source` of the settings served by {@see DashboardMenuConfigProviderInterface}. */
    public const SOURCE_PORT = 'port';

    /** {@see self::SETTINGS} `source` of the env-only settings. */
    public const SOURCE_CONFIG = 'config';

    /** Plain display or business value: DB-capable. */
    public const WHY_DISPLAY = 'display';

    /** Compile-time wiring: whether a service, listener, route, mapping or class exists, or which one. */
    public const WHY_WIRING = 'wiring';

    /** Security control (access, tenancy, encryption, data integrity or deletion). */
    public const WHY_SECURITY = 'security';

    /** Resource limit, timeout, rate limit or batch size. */
    public const WHY_LIMIT = 'limit';

    /** UI value (labels, classes, templates, icons, locales) kept env-only for now (owner question). */
    public const WHY_UI = 'ui';

    /**
     * Every setting: type, default, secret, env_only, source, configuration path and the class of the setting.
     *
     * @var array<string, array{type: string, default: array<mixed>|bool|int|string|null, secret: bool, env_only: bool, source: string, config: string, why: string}>
     */
    public const SETTINGS = [
        'api.enabled'                                    => ['type' => 'bool', 'default' => true, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'api.enabled', 'why' => self::WHY_SECURITY],
        'api.path_prefix'                                => ['type' => 'string', 'default' => '/api/menu', 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'api.path_prefix', 'why' => self::WHY_WIRING],
        'area_access_checker'                            => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'area_access_checker', 'why' => self::WHY_SECURITY],
        'area_default'                                   => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'area_default', 'why' => self::WHY_WIRING],
        'area_fallback_when_denied'                      => ['type' => 'bool', 'default' => false, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'area_fallback_when_denied', 'why' => self::WHY_SECURITY],
        'area_locale_pattern'                            => ['type' => 'string', 'default' => '/^[a-z]{2}(?:[_-][A-Za-z]{2})?$/D', 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'area_locale_pattern', 'why' => self::WHY_WIRING],
        'areas.*.current_routes.*'                       => ['type' => 'list', 'default' => [], 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'areas.*.current_routes.*', 'why' => self::WHY_WIRING],
        'areas.*.exclude_route_prefixes'                 => ['type' => 'list', 'default' => [], 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'areas.*.exclude_route_prefixes', 'why' => self::WHY_WIRING],
        'areas.*.home_route'                             => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'areas.*.home_route', 'why' => self::WHY_WIRING],
        'areas.*.icon'                                   => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'areas.*.icon', 'why' => self::WHY_UI],
        'areas.*.label'                                  => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'areas.*.label', 'why' => self::WHY_UI],
        'areas.*.menu'                                   => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'areas.*.menu', 'why' => self::WHY_WIRING],
        'areas.*.path_prefixes'                          => ['type' => 'list', 'default' => [], 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'areas.*.path_prefixes', 'why' => self::WHY_WIRING],
        'areas.*.roles'                                  => ['type' => 'list', 'default' => [], 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'areas.*.roles', 'why' => self::WHY_SECURITY],
        'areas.*.route_prefixes'                         => ['type' => 'list', 'default' => [], 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'areas.*.route_prefixes', 'why' => self::WHY_WIRING],
        'cache.pool'                                     => ['type' => 'string', 'default' => 'cache.app', 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'cache.pool', 'why' => self::WHY_WIRING],
        'cache.ttl'                                      => ['type' => 'int', 'default' => 60, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'cache.ttl', 'why' => self::WHY_LIMIT],
        'conflict_response.retry_after'                  => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'conflict_response.retry_after', 'why' => self::WHY_LIMIT],
        'conflict_response.status'                       => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'conflict_response.status', 'why' => self::WHY_SECURITY],
        'current_routes.*'                               => ['type' => 'list', 'default' => [], 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'current_routes.*', 'why' => self::WHY_WIRING],
        'dashboard.autocomplete_bootstrap'               => ['type' => 'bool', 'default' => true, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.autocomplete_bootstrap', 'why' => self::WHY_UI],
        'dashboard.css_class_options.branch_expanded'    => ['type' => 'list', 'default' => ['active-branch', 'active-branch-has-children', ''], 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.css_class_options.branch_expanded', 'why' => self::WHY_UI],
        'dashboard.css_class_options.children'           => ['type' => 'list', 'default' => ['nav flex-column ms-2', 'nav flex-column', 'dropdown-menu'], 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.css_class_options.children', 'why' => self::WHY_UI],
        'dashboard.css_class_options.collapsed'          => ['type' => 'list', 'default' => ['collapsed', ''], 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.css_class_options.collapsed', 'why' => self::WHY_UI],
        'dashboard.css_class_options.current'            => ['type' => 'list', 'default' => ['active', ''], 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.css_class_options.current', 'why' => self::WHY_UI],
        'dashboard.css_class_options.divider'            => ['type' => 'list', 'default' => ['menu-divider', ''], 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.css_class_options.divider', 'why' => self::WHY_UI],
        'dashboard.css_class_options.expanded'           => ['type' => 'list', 'default' => ['expanded', ''], 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.css_class_options.expanded', 'why' => self::WHY_UI],
        'dashboard.css_class_options.has_children'       => ['type' => 'list', 'default' => ['dropdown', 'has-children', ''], 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.css_class_options.has_children', 'why' => self::WHY_UI],
        'dashboard.css_class_options.item'               => ['type' => 'list', 'default' => ['nav-item', 'dropdown-item', ''], 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.css_class_options.item', 'why' => self::WHY_UI],
        'dashboard.css_class_options.link'               => ['type' => 'list', 'default' => ['nav-link', 'dropdown-item', 'nav-link link-secondary'], 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.css_class_options.link', 'why' => self::WHY_UI],
        'dashboard.css_class_options.menu'               => ['type' => 'list', 'default' => ['nav flex-column', 'nav flex-row', 'dropdown-menu dropdown-menu-end', 'nav flex-wrap gap-1'], 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.css_class_options.menu', 'why' => self::WHY_UI],
        'dashboard.css_class_options.section'            => ['type' => 'list', 'default' => ['menu-section', 'navigation-header', ''], 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.css_class_options.section', 'why' => self::WHY_UI],
        'dashboard.css_class_options.section_child_item' => ['type' => 'list', 'default' => ['nav-item ms-0', 'nav-item', ''], 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.css_class_options.section_child_item', 'why' => self::WHY_UI],
        'dashboard.css_class_options.section_child_link' => ['type' => 'list', 'default' => ['nav-link d-flex align-items-center ps-0', 'nav-link py-0 d-flex align-items-center menu-title text-truncate ps-0', 'nav-link', ''], 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.css_class_options.section_child_link', 'why' => self::WHY_UI],
        'dashboard.css_class_options.section_children'   => ['type' => 'list', 'default' => ['nav flex-column list-unstyled ps-0', 'nav flex-column ms-2', 'nav flex-column', ''], 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.css_class_options.section_children', 'why' => self::WHY_UI],
        'dashboard.css_class_options.section_label'      => ['type' => 'list', 'default' => ['menu-section-label', ''], 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.css_class_options.section_label', 'why' => self::WHY_UI],
        'dashboard.css_class_options.span'               => ['type' => 'list', 'default' => ['d-flex align-items-center flex-nowrap', ''], 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.css_class_options.span', 'why' => self::WHY_UI],
        'dashboard.css_framework'                        => ['type' => 'string', 'default' => 'bootstrap5', 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.css_framework', 'why' => self::WHY_UI],
        'dashboard.enabled'                              => ['type' => 'bool', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.enabled', 'why' => self::WHY_SECURITY],
        'dashboard.group_children_marker'                => ['type' => 'enum', 'default' => 'none', 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.group_children_marker', 'why' => self::WHY_UI],
        'dashboard.group_classes.chevron'                => ['type' => 'string', 'default' => 'menu-group-chevron', 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.group_classes.chevron', 'why' => self::WHY_UI],
        'dashboard.group_classes.dot'                    => ['type' => 'string', 'default' => 'menu-group-dot', 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.group_classes.dot', 'why' => self::WHY_UI],
        'dashboard.group_classes.label'                  => ['type' => 'string', 'default' => 'menu-group-label', 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.group_classes.label', 'why' => self::WHY_UI],
        'dashboard.group_classes.toggle'                 => ['type' => 'string', 'default' => 'menu-group-toggle', 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.group_classes.toggle', 'why' => self::WHY_UI],
        'dashboard.icon_selector_script_url'             => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.icon_selector_script_url', 'why' => self::WHY_UI],
        'dashboard.icon_set'                             => ['type' => 'string', 'default' => 'bootstrap-icons', 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.icon_set', 'why' => self::WHY_UI],
        'dashboard.icon_size'                            => ['type' => 'string', 'default' => '1em', 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.icon_size', 'why' => self::WHY_UI],
        'dashboard.id_options'                           => ['type' => 'list', 'default' => [], 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.id_options', 'why' => self::WHY_UI],
        'dashboard.import_export_rate_limit.enabled'     => ['type' => 'bool', 'default' => true, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.import_export_rate_limit.enabled', 'why' => self::WHY_LIMIT],
        'dashboard.import_export_rate_limit.interval'    => ['type' => 'int', 'default' => 60, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.import_export_rate_limit.interval', 'why' => self::WHY_LIMIT],
        'dashboard.import_export_rate_limit.limit'       => ['type' => 'int', 'default' => 10, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.import_export_rate_limit.limit', 'why' => self::WHY_LIMIT],
        'dashboard.import_max_bytes'                     => ['type' => 'int', 'default' => 2097152, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.import_max_bytes', 'why' => self::WHY_LIMIT],
        'dashboard.item_span_active'                     => ['type' => 'bool', 'default' => false, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.item_span_active', 'why' => self::WHY_UI],
        'dashboard.layout_template'                      => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.layout_template', 'why' => self::WHY_UI],
        'dashboard.modals.copy'                          => ['type' => 'string', 'default' => 'normal', 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.modals.copy', 'why' => self::WHY_UI],
        'dashboard.modals.delete'                        => ['type' => 'string', 'default' => 'normal', 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.modals.delete', 'why' => self::WHY_UI],
        'dashboard.modals.item_form'                     => ['type' => 'string', 'default' => 'lg', 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.modals.item_form', 'why' => self::WHY_UI],
        'dashboard.modals.menu_form'                     => ['type' => 'string', 'default' => 'normal', 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.modals.menu_form', 'why' => self::WHY_UI],
        'dashboard.nested_group_display'                 => ['type' => 'enum', 'default' => 'collapsible', 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.nested_group_display', 'why' => self::WHY_UI],
        'dashboard.pagination.enabled'                   => ['type' => 'bool', 'default' => true, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.pagination.enabled', 'why' => self::WHY_LIMIT],
        'per_page'                                       => ['type' => 'int', 'default' => 20, 'secret' => false, 'env_only' => false, 'source' => self::SOURCE_PORT, 'config' => 'dashboard.pagination.per_page', 'why' => self::WHY_DISPLAY],
        'dashboard.path_prefix'                          => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.path_prefix', 'why' => self::WHY_WIRING],
        'dashboard.permission_key_choices'               => ['type' => 'list', 'default' => [], 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.permission_key_choices', 'why' => self::WHY_SECURITY],
        'dashboard.position_step'                        => ['type' => 'int', 'default' => 100, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.position_step', 'why' => self::WHY_LIMIT],
        'dashboard.required_role'                        => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.required_role', 'why' => self::WHY_SECURITY],
        'dashboard.route_name_exclude_patterns'          => ['type' => 'list', 'default' => [], 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.route_name_exclude_patterns', 'why' => self::WHY_UI],
        'dashboard.stimulus_script_url'                  => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.stimulus_script_url', 'why' => self::WHY_UI],
        'dashboard.toggle_icon'                          => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.toggle_icon', 'why' => self::WHY_UI],
        'dashboard.ui.actions_column'                    => ['type' => 'enum', 'default' => 'first', 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.ui.actions_column', 'why' => self::WHY_UI],
        'dashboard.ui.classes.badge'                     => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.ui.classes.badge', 'why' => self::WHY_UI],
        'dashboard.ui.classes.badge_base'                => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.ui.classes.badge_base', 'why' => self::WHY_UI],
        'dashboard.ui.classes.badge_non_unanimous'       => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.ui.classes.badge_non_unanimous', 'why' => self::WHY_UI],
        'dashboard.ui.classes.badge_type'                => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.ui.classes.badge_type', 'why' => self::WHY_UI],
        'dashboard.ui.classes.badge_unanimous'           => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.ui.classes.badge_unanimous', 'why' => self::WHY_UI],
        'dashboard.ui.classes.button_danger'             => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.ui.classes.button_danger', 'why' => self::WHY_UI],
        'dashboard.ui.classes.button_ghost'              => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.ui.classes.button_ghost', 'why' => self::WHY_UI],
        'dashboard.ui.classes.button_link'               => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.ui.classes.button_link', 'why' => self::WHY_UI],
        'dashboard.ui.classes.button_primary'            => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.ui.classes.button_primary', 'why' => self::WHY_UI],
        'dashboard.ui.classes.button_secondary'          => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.ui.classes.button_secondary', 'why' => self::WHY_UI],
        'dashboard.ui.classes.button_small'              => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.ui.classes.button_small', 'why' => self::WHY_UI],
        'dashboard.ui.classes.empty'                     => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.ui.classes.empty', 'why' => self::WHY_UI],
        'dashboard.ui.classes.empty_action'              => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.ui.classes.empty_action', 'why' => self::WHY_UI],
        'dashboard.ui.classes.info_panel'                => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.ui.classes.info_panel', 'why' => self::WHY_UI],
        'dashboard.ui.classes.inline_form'               => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.ui.classes.inline_form', 'why' => self::WHY_UI],
        'dashboard.ui.classes.list'                      => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.ui.classes.list', 'why' => self::WHY_UI],
        'dashboard.ui.classes.list_item'                 => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.ui.classes.list_item', 'why' => self::WHY_UI],
        'dashboard.ui.classes.modal_actions'             => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.ui.classes.modal_actions', 'why' => self::WHY_UI],
        'dashboard.ui.classes.modal_content'             => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.ui.classes.modal_content', 'why' => self::WHY_UI],
        'dashboard.ui.classes.modal_form'                => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.ui.classes.modal_form', 'why' => self::WHY_UI],
        'dashboard.ui.classes.modal_loading'             => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.ui.classes.modal_loading', 'why' => self::WHY_UI],
        'dashboard.ui.classes.modal_message'             => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.ui.classes.modal_message', 'why' => self::WHY_UI],
        'dashboard.ui.classes.modal_section'             => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.ui.classes.modal_section', 'why' => self::WHY_UI],
        'dashboard.ui.classes.muted'                     => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.ui.classes.muted', 'why' => self::WHY_UI],
        'dashboard.ui.classes.page_header'               => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.ui.classes.page_header', 'why' => self::WHY_UI],
        'dashboard.ui.classes.row_action'                => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.ui.classes.row_action', 'why' => self::WHY_UI],
        'dashboard.ui.classes.row_action_danger'         => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.ui.classes.row_action_danger', 'why' => self::WHY_UI],
        'dashboard.ui.classes.row_action_disabled'       => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.ui.classes.row_action_disabled', 'why' => self::WHY_UI],
        'dashboard.ui.classes.row_actions'               => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.ui.classes.row_actions', 'why' => self::WHY_UI],
        'dashboard.ui.classes.search_form'               => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.ui.classes.search_form', 'why' => self::WHY_UI],
        'dashboard.ui.classes.search_input'              => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.ui.classes.search_input', 'why' => self::WHY_UI],
        'dashboard.ui.classes.sortable_body'             => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.ui.classes.sortable_body', 'why' => self::WHY_UI],
        'dashboard.ui.classes.sortable_header'           => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.ui.classes.sortable_header', 'why' => self::WHY_UI],
        'dashboard.ui.classes.sortable_panel'            => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.ui.classes.sortable_panel', 'why' => self::WHY_UI],
        'dashboard.ui.classes.table'                     => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.ui.classes.table', 'why' => self::WHY_UI],
        'dashboard.ui.classes.table_header_row'          => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.ui.classes.table_header_row', 'why' => self::WHY_UI],
        'dashboard.ui.classes.table_row'                 => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.ui.classes.table_row', 'why' => self::WHY_UI],
        'dashboard.ui.classes.table_wrap'                => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.ui.classes.table_wrap', 'why' => self::WHY_UI],
        'dashboard.ui.classes.toolbar'                   => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.ui.classes.toolbar', 'why' => self::WHY_UI],
        'dashboard.ui.form_themes'                       => ['type' => 'list', 'default' => [], 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.ui.form_themes', 'why' => self::WHY_UI],
        'dashboard.ui.header_action_variants'            => ['type' => 'list', 'default' => [], 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.ui.header_action_variants', 'why' => self::WHY_UI],
        'dashboard.ui.header_actions_in_layout'          => ['type' => 'bool', 'default' => false, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.ui.header_actions_in_layout', 'why' => self::WHY_UI],
        'dashboard.ui.include_ui_kit_css'                => ['type' => 'bool', 'default' => true, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.ui.include_ui_kit_css', 'why' => self::WHY_UI],
        'dashboard.ui.index_view'                        => ['type' => 'enum', 'default' => 'list', 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.ui.index_view', 'why' => self::WHY_UI],
        'dashboard.ui.partials.modal'                    => ['type' => 'string', 'default' => '@NowoDashboardMenuBundle/dashboard/_modal.html.twig', 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.ui.partials.modal', 'why' => self::WHY_UI],
        'dashboard.ui.partials.pagination'               => ['type' => 'string', 'default' => '@NowoDashboardMenuBundle/dashboard/_pagination.html.twig', 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.ui.partials.pagination', 'why' => self::WHY_UI],
        'dashboard.ui.partials.row_action_inner'         => ['type' => 'string', 'default' => '@NowoDashboardMenuBundle/dashboard/_row_action_inner.html.twig', 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.ui.partials.row_action_inner', 'why' => self::WHY_UI],
        'dashboard.ui.region_attribute'                  => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.ui.region_attribute', 'why' => self::WHY_UI],
        'dashboard.ui.row_action_display'                => ['type' => 'enum', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.ui.row_action_display', 'why' => self::WHY_UI],
        'dashboard.ui.templates.copy_menu_partial'       => ['type' => 'string', 'default' => '@NowoDashboardMenuBundle/dashboard/_copy_menu_partial.html.twig', 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.ui.templates.copy_menu_partial', 'why' => self::WHY_UI],
        'dashboard.ui.templates.import_partial'          => ['type' => 'string', 'default' => '@NowoDashboardMenuBundle/dashboard/_import_partial.html.twig', 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.ui.templates.import_partial', 'why' => self::WHY_UI],
        'dashboard.ui.templates.index'                   => ['type' => 'string', 'default' => '@NowoDashboardMenuBundle/dashboard/index.html.twig', 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.ui.templates.index', 'why' => self::WHY_UI],
        'dashboard.ui.templates.item_form_partial'       => ['type' => 'string', 'default' => '@NowoDashboardMenuBundle/dashboard/_item_form_partial.html.twig', 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.ui.templates.item_form_partial', 'why' => self::WHY_UI],
        'dashboard.ui.templates.menu_form_partial'       => ['type' => 'string', 'default' => '@NowoDashboardMenuBundle/dashboard/_menu_form_partial.html.twig', 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.ui.templates.menu_form_partial', 'why' => self::WHY_UI],
        'dashboard.ui.templates.modals'                  => ['type' => 'string', 'default' => '@NowoDashboardMenuBundle/dashboard/_menu_dashboard_modals.html.twig', 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.ui.templates.modals', 'why' => self::WHY_UI],
        'dashboard.ui.templates.show'                    => ['type' => 'string', 'default' => '@NowoDashboardMenuBundle/dashboard/show.html.twig', 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.ui.templates.show', 'why' => self::WHY_UI],
        'dashboard.ui.templates.show_items_reorder'      => ['type' => 'string', 'default' => '@NowoDashboardMenuBundle/dashboard/show_items_reorder.html.twig', 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'dashboard.ui.templates.show_items_reorder', 'why' => self::WHY_UI],
        'default_locale'                                 => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'default_locale', 'why' => self::WHY_UI],
        'doctrine.connection'                            => ['type' => 'string', 'default' => 'default', 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'doctrine.connection', 'why' => self::WHY_WIRING],
        'doctrine.entity_manager'                        => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'doctrine.entity_manager', 'why' => self::WHY_WIRING],
        'doctrine.table_prefix'                          => ['type' => 'string', 'default' => '', 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'doctrine.table_prefix', 'why' => self::WHY_WIRING],
        'hub.cards.*.badge'                              => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'hub.cards.*.badge', 'why' => self::WHY_UI],
        'hub.cards.*.intro'                              => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'hub.cards.*.intro', 'why' => self::WHY_UI],
        'hub.cards.*.testid'                             => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'hub.cards.*.testid', 'why' => self::WHY_UI],
        'hub.cards.*.tour'                               => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'hub.cards.*.tour', 'why' => self::WHY_UI],
        'hub.exclude_routes'                             => ['type' => 'list', 'default' => [], 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'hub.exclude_routes', 'why' => self::WHY_UI],
        'hub.testid_prefix'                              => ['type' => 'string', 'default' => 'dashboard-menu-hub-', 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'hub.testid_prefix', 'why' => self::WHY_UI],
        'icon_library_prefix_map'                        => ['type' => 'list', 'default' => ['bootstrap-icons' => 'bi'], 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'icon_library_prefix_map', 'why' => self::WHY_UI],
        'locales'                                        => ['type' => 'string', 'default' => [], 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'locales', 'why' => self::WHY_UI],
        'menu_collapse.enabled'                          => ['type' => 'bool', 'default' => false, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'menu_collapse.enabled', 'why' => self::WHY_UI],
        'menu_collapse.mode'                             => ['type' => 'enum', 'default' => 'auto', 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'menu_collapse.mode', 'why' => self::WHY_UI],
        'menu_collapse.nested_default'                   => ['type' => 'enum', 'default' => 'expanded', 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'menu_collapse.nested_default', 'why' => self::WHY_UI],
        'menu_collapse.storage_key'                      => ['type' => 'string', 'default' => 'nowo.dashboardMenu.navCollapse', 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'menu_collapse.storage_key', 'why' => self::WHY_UI],
        'menu_layout.*.footer.*.id'                      => ['type' => 'int', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'menu_layout.*.footer.*.id', 'why' => self::WHY_UI],
        'menu_layout.*.footer.*.label'                   => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'menu_layout.*.footer.*.label', 'why' => self::WHY_UI],
        'menu_layout.*.footer.*.route'                   => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'menu_layout.*.footer.*.route', 'why' => self::WHY_UI],
        'menu_layout.*.sections.*.collapsed'             => ['type' => 'bool', 'default' => false, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'menu_layout.*.sections.*.collapsed', 'why' => self::WHY_UI],
        'menu_layout.*.sections.*.collapsible'           => ['type' => 'bool', 'default' => true, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'menu_layout.*.sections.*.collapsible', 'why' => self::WHY_UI],
        'menu_layout.*.sections.*.id'                    => ['type' => 'int', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'menu_layout.*.sections.*.id', 'why' => self::WHY_UI],
        'menu_layout.*.sections.*.label'                 => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'menu_layout.*.sections.*.label', 'why' => self::WHY_UI],
        'menu_layout.*.sections.*.route'                 => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'menu_layout.*.sections.*.route', 'why' => self::WHY_UI],
        'menu_layout.*.storage_key'                      => ['type' => 'string', 'default' => 'nowo.dashboardMenu.sectionCollapse', 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'menu_layout.*.storage_key', 'why' => self::WHY_UI],
        'menu_link_resolver_choices'                     => ['type' => 'list', 'default' => [], 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'menu_link_resolver_choices', 'why' => self::WHY_WIRING],
        'permission_checker_choices'                     => ['type' => 'list', 'default' => [], 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'permission_checker_choices', 'why' => self::WHY_SECURITY],
        'project'                                        => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'project', 'why' => self::WHY_WIRING],
        'security.access_checker'                        => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'security.access_checker', 'why' => self::WHY_SECURITY],
        'security.access_roles'                          => ['type' => 'list', 'default' => ['ROLE_ADMIN'], 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'security.access_roles', 'why' => self::WHY_SECURITY],
        'security.allow_unauthenticated'                 => ['type' => 'bool', 'default' => false, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'security.allow_unauthenticated', 'why' => self::WHY_SECURITY],
        'strict_permission_checker'                      => ['type' => 'bool', 'default' => false, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'strict_permission_checker', 'why' => self::WHY_SECURITY],
        'web_ui.enabled'                                 => ['type' => 'bool', 'default' => false, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'web_ui.enabled', 'why' => self::WHY_WIRING],
        'web_ui.header_actions'                          => ['type' => 'enum', 'default' => 'buttons', 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'web_ui.header_actions', 'why' => self::WHY_UI],
        'web_ui.index.intro'                             => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'web_ui.index.intro', 'why' => self::WHY_UI],
        'web_ui.index.intro_domain'                      => ['type' => 'string', 'default' => 'NowoDashboardMenuBundle', 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'web_ui.index.intro_domain', 'why' => self::WHY_UI],
        'web_ui.layout_template'                         => ['type' => 'string', 'default' => null, 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'web_ui.layout_template', 'why' => self::WHY_UI],
        'web_ui.path_prefix'                             => ['type' => 'string', 'default' => '/admin/menus', 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'web_ui.path_prefix', 'why' => self::WHY_WIRING],
        'web_ui.templates'                               => ['type' => 'list', 'default' => [], 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'web_ui.templates', 'why' => self::WHY_UI],
        'runtime_settings.source'                        => ['type' => 'enum', 'default' => 'config', 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'runtime_settings.source', 'why' => self::WHY_WIRING],
    ];

    /**
     * Every declared setting.
     *
     * @return array<string, array{type: string, default: array<mixed>|bool|int|string|null, secret: bool, env_only: bool, source: string, config: string, why: string}>
     */
    public static function settings(): array
    {
        return self::SETTINGS;
    }

    /**
     * Keys (Instance Settings field names) of the settings the port serves.
     *
     * @return list<string>
     */
    public static function runtimeKeys(): array
    {
        $keys = [];
        foreach (self::SETTINGS as $key => $setting) {
            if ($setting['source'] === self::SOURCE_PORT) {
                $keys[] = $key;
            }
        }

        return $keys;
    }
}
