<?php

declare(strict_types=1);

namespace FireflyIII\Services;

use FireflyIII\User;
use PostHog\PostHog;

final class PostHogService
{
    public function identify(User $user): void
    {
        if (config('posthog.disabled') || !config('posthog.api_key')) {
            return;
        }

        PostHog::identify([
            'distinctId' => (string) $user->id,
            'properties' => [
                'email' => $user->email,
            ],
        ]);
    }

    public function capture(User $user, string $event, array $properties = []): void
    {
        if (config('posthog.disabled') || !config('posthog.api_key')) {
            return;
        }

        PostHog::capture([
            'distinctId' => (string) $user->id,
            'event'      => $event,
            'properties' => $properties,
        ]);
    }
}
