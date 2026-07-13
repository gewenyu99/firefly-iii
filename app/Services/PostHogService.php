<?php

declare(strict_types=1);

namespace FireflyIII\Services;

use PostHog\PostHog;

final class PostHogService
{
    private static bool $initialized = false;

    public function __construct()
    {
        if (!config('services.posthog.disabled') && !self::$initialized && config('services.posthog.api_key')) {
            PostHog::init(config('services.posthog.api_key'), [
                'host' => config('services.posthog.host'),
            ]);
            self::$initialized = true;
        }
    }

    public function identify(string $distinctId, array $properties = []): void
    {
        if ($this->disabled()) {
            return;
        }

        PostHog::identify([
            'distinctId' => $distinctId,
            'properties' => $properties,
        ]);
    }

    public function capture(string $distinctId, string $event, array $properties = []): void
    {
        if ($this->disabled()) {
            return;
        }

        PostHog::capture([
            'distinctId' => $distinctId,
            'event' => $event,
            'properties' => $properties,
        ]);
    }

    private function disabled(): bool
    {
        return (bool) config('services.posthog.disabled') || !config('services.posthog.api_key');
    }
}
