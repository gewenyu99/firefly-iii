<?php

declare(strict_types=1);

namespace FireflyIII\Services;

use PostHog\PostHog;
use Throwable;

class PostHogService
{
    public function isEnabled(): bool
    {
        return (bool) config('services.posthog.api_key') && !config('services.posthog.disabled');
    }

    public function identify(string $distinctId, array $properties = []): void
    {
        if (!$this->isEnabled()) {
            return;
        }

        PostHog::identify([
            'distinctId' => $distinctId,
            'properties' => array_filter($properties, static fn (mixed $value): bool => null !== $value),
        ]);
    }

    public function capture(string $distinctId, string $event, array $properties = []): void
    {
        if (!$this->isEnabled()) {
            return;
        }

        PostHog::capture([
            'distinctId' => $distinctId,
            'event' => $event,
            'properties' => array_filter($properties, static fn (mixed $value): bool => null !== $value),
        ]);
    }

    public function captureException(Throwable $exception, ?string $distinctId = null, array $properties = []): void
    {
        if (!$this->isEnabled()) {
            return;
        }

        PostHog::captureException(
            $exception,
            $distinctId,
            array_filter($properties, static fn (mixed $value): bool => null !== $value)
        );
    }
}
