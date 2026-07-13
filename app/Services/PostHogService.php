<?php

declare(strict_types=1);

namespace FireflyIII\Services;

use PostHog\PostHog;

final class PostHogService
{
    private static bool $initialized = false;

    public function __construct()
    {
        if (!config('posthog.disabled') && !self::$initialized) {
            PostHog::init((string) config('posthog.api_key'), [
                'host' => (string) config('posthog.host'),
            ]);
            self::$initialized = true;
        }
    }

    public function capture(string $distinctId, string $event, array $properties = []): void
    {
        if (config('posthog.disabled')) {
            return;
        }

        PostHog::capture([
            'distinctId' => $distinctId,
            'event' => $event,
            'properties' => $properties,
        ]);
    }

    public function identify(string $distinctId, array $properties = []): void
    {
        if (config('posthog.disabled')) {
            return;
        }

        PostHog::identify([
            'distinctId' => $distinctId,
            'properties' => $properties,
        ]);
    }
}
