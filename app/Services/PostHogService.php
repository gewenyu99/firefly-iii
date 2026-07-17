<?php

/**
 * PostHogService.php
 * Copyright (c) 2019 james@firefly-iii.org
 *
 * This file is part of Firefly III (https://github.com/firefly-iii/firefly-iii).
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Affero General Public License as
 * published by the Free Software Foundation, either version 3 of the
 * License, or (at your option) any later version.
 */

declare(strict_types=1);

namespace FireflyIII\Services;

use PostHog\PostHog;

class PostHogService
{
    private static bool $initialized = false;

    public function __construct()
    {
        if (true === config('posthog.disabled') || self::$initialized) {
            return;
        }

        PostHog::init((string) config('posthog.api_key'), [
            'host' => (string) config('posthog.host'),
        ]);

        self::$initialized = true;
    }

    /**
     * Capture a product action within the current PostHog request context.
     *
     * @param array<string, mixed> $properties
     */
    public function capture(string $event, array $properties = [], ?string $distinctId = null): void
    {
        if (true === config('posthog.disabled')) {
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
}
