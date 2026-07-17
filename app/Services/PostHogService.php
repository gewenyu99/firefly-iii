<?php

/**
 * PostHogService.php
 *
 * This file is part of Firefly III (https://github.com/firefly-iii/firefly-iii).
 */

declare(strict_types=1);

namespace FireflyIII\Services;

use PostHog\PostHog;

class PostHogService
{
    private static bool $initialized = false;

    public function __construct()
    {
        if (self::$initialized || !$this->isEnabled()) {
            return;
        }

        PostHog::init(config('posthog.api_key'), [
            'host' => config('posthog.host'),
        ]);

        self::$initialized = true;
    }

    /**
     * @param array<string, mixed> $properties
     */
    public function capture(string $event, array $properties = [], ?string $distinctId = null): void
    {
        if (!$this->isEnabled()) {
            return;
        }

        $distinctId ??= auth()->id() !== null ? (string) auth()->id() : null;
        if (null === $distinctId) {
            return;
        }

        PostHog::capture([
            'distinctId' => $distinctId,
            'event'      => $event,
            'properties' => $properties,
        ]);
    }

    private function isEnabled(): bool
    {
        return !config('posthog.disabled') && '' !== (string) config('posthog.api_key');
    }
}
