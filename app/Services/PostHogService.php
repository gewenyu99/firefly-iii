<?php

declare(strict_types=1);

namespace FireflyIII\Services;

use PostHog\PostHog;
use Throwable;

final class PostHogService
{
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

    public function captureException(Throwable $exception, ?string $distinctId = null, array $properties = []): void
    {
        if ($this->disabled()) {
            return;
        }

        PostHog::captureException($exception, $distinctId ?? 'anonymous', $properties);
    }

    private function disabled(): bool
    {
        return (bool) config('posthog.disabled') || '' === (string) config('posthog.api_key');
    }
}
