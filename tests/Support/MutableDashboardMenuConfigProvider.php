<?php

declare(strict_types=1);

namespace Nowo\DashboardMenuBundle\Tests\Support;

use Nowo\DashboardMenuBundle\Settings\DashboardMenuConfig;
use Nowo\DashboardMenuBundle\Settings\DashboardMenuConfigProviderInterface;

/**
 * Host-style provider whose value changes while the container stays alive (REQ-RUNTIME-004 worker tests).
 */
final class MutableDashboardMenuConfigProvider implements DashboardMenuConfigProviderInterface
{
    public function __construct(
        public DashboardMenuConfig $config = new DashboardMenuConfig(),
    ) {
    }

    public function current(): DashboardMenuConfig
    {
        return $this->config;
    }
}
