<?php

declare(strict_types=1);

namespace Nowo\DashboardMenuBundle\Settings;

use Nowo\DashboardMenuBundle\NowoDashboardMenuBundle;
use Nowo\InstanceSettingsBundle\Section\AbstractSettingsSection;
use Nowo\InstanceSettingsBundle\Section\SettingField;
use Symfony\Component\Validator\Constraints\Range;

/**
 * The `dashboard_menu` Instance Settings section (REQ-RUNTIME-004): the runtime settings of {@see DashboardMenuSettings} that may come
 * from the database. Registered only with `runtime_settings.source: instance_settings`. A field left empty keeps the
 * configured value ({@see InstanceSettingsDashboardMenuConfigProvider}). The constraints match the clamp of {@see DashboardMenuConfig}.
 */
final class DashboardMenuRuntimeSettingsSection extends AbstractSettingsSection
{
    /**
     * `dashboard_menu`.
     */
    public function getName(): string
    {
        return DashboardMenuSettings::SECTION;
    }

    /**
     * Title key.
     */
    public function getLabel(): string
    {
        return 'settings.dashboard_menu.label';
    }

    /**
     * Translation domain of the bundle.
     */
    public function getTranslationDomain(): string
    {
        return NowoDashboardMenuBundle::TRANSLATION_DOMAIN;
    }

    /**
     * Intro key.
     */
    public function getIntro(): string
    {
        return 'settings.dashboard_menu.intro';
    }

    /**
     * UiKit icon.
     */
    public function getIcon(): string
    {
        return 'tabler:menu-2';
    }

    /**
     * Fields in form order.
     *
     * @return iterable<SettingField>
     */
    public function getFields(): iterable
    {
        yield SettingField::int(DashboardMenuSettings::PER_PAGE, null, 'settings.dashboard_menu.per_page', constraints: [new Range(min: DashboardMenuConfig::MIN_PER_PAGE, max: DashboardMenuConfig::MAX_PER_PAGE)]);
    }
}
