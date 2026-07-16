<?php

declare(strict_types=1);

namespace FireflyIII\Services;

use PostHog\PostHog;

class PostHogService
{
    private static bool $initialized = false;

    public function __construct()
    {
        if (self::$initialized || config('posthog.disabled')) {
            return;
        }

        $apiKey = config('posthog.api_key');
        if (!is_string($apiKey) || '' === $apiKey) {
            return;
        }

        PostHog::init($apiKey, [
            'host' => config('posthog.host'),
        ]);

        self::$initialized = true;
    }

    public function identify(string $distinctId, array $properties = []): void
    {
        if (config('posthog.disabled') || !self::$initialized) {
            return;
        }

        PostHog::identify([
            'distinctId' => $distinctId,
            'properties' => $properties,
        ]);
    }

    public function capture(string $distinctId, string $event, array $properties = []): void
    {
        if (config('posthog.disabled') || !self::$initialized) {
            return;
        }

        PostHog::capture([
            'distinctId' => $distinctId,
            'event'      => $event,
            'properties' => $properties,
        ]);
    }

    public function captureException(\Throwable $exception, string $distinctId): void
    {
        if (config('posthog.disabled') || !self::$initialized) {
            return;
        }

        PostHog::captureException($exception, $distinctId);
    }
}
