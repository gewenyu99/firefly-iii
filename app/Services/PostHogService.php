<?php

/**
 * PostHogService.php
 *
 * This file is part of Firefly III (https://github.com/firefly-iii/firefly-iii).
 */
declare(strict_types=1);

namespace FireflyIII\Services;

use FireflyIII\User;
use PostHog\PostHog;

/**
 * Initializes the PostHog SDK for application analytics.
 */
class PostHogService
{
    private static bool $initialized = false;

    public function __construct()
    {
        if (self::$initialized || config('posthog.disabled')) {
            return;
        }

        PostHog::init(config('posthog.api_key'), [
            'host'  => config('posthog.host'),
            'debug' => config('posthog.debug'),
        ]);

        self::$initialized = true;
    }

    /**
     * Associate analytics with a stable application user identifier.
     */
    public function identify(User $user): void
    {
        if (config('posthog.disabled')) {
            return;
        }

        PostHog::identify([
            'distinctId' => (string) $user->id,
            'properties' => [
                '$set' => [
                    'email' => $user->email,
                ],
            ],
        ]);
    }
}
