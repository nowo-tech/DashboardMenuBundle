<?php

declare(strict_types=1);

namespace Nowo\DashboardMenuBundle\Settings;

use function is_int;
use function max;
use function min;

/**
 * Effective runtime settings of the bundle (REQ-RUNTIME-004). Immutable; validates every value it gets, so a provider
 * is never trusted.
 *
 * - `perPage`: an override of `dashboard.pagination.per_page`, clamped to {@see self::MIN_PER_PAGE}..{@see self::MAX_PER_PAGE}. Null
 *   (also for a value that is not an integer) means "no override": the configured value applies. A stored value is
 *   never 0, so it can never switch the limit off.
 */
final readonly class DashboardMenuConfig
{
    public const MIN_PER_PAGE = 1;

    public const MAX_PER_PAGE = 500;

    /** Replaces `dashboard.pagination.per_page`; null = no override. */
    public ?int $perPage;

    /**
     * @param mixed $perPage `per_page`
     */
    public function __construct(mixed $perPage = null)
    {
        $this->perPage = is_int($perPage)
            ? max(self::MIN_PER_PAGE, min(self::MAX_PER_PAGE, $perPage))
            : null;
    }
}
