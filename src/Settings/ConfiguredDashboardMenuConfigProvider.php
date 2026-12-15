<?php

declare(strict_types=1);

namespace Nowo\DashboardMenuBundle\Settings;

/**
 * {@see DashboardMenuConfigProviderInterface} that overrides nothing: every setting comes from the bundle configuration (and the
 * `%env()%` values in it), the previous behaviour. The default unless the host opts in to
 * `runtime_settings.source: instance_settings` or aliases the port to its own provider.
 *
 * Immutable and stateless: worker-safe.
 */
final readonly class ConfiguredDashboardMenuConfigProvider implements DashboardMenuConfigProviderInterface
{
    private DashboardMenuConfig $config;

    public function __construct()
    {
        $this->config = new DashboardMenuConfig();
    }

    /**
     * No override.
     */
    public function current(): DashboardMenuConfig
    {
        return $this->config;
    }
}
