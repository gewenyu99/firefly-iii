<?php

declare(strict_types=1);

namespace FireflyIII\Services;

use Closure;
use Illuminate\Http\Request;
use PostHog\PostHog;

class PostHogService
{
    private static bool $initialized = false;

    public function __construct()
    {
        if (self::$initialized || (bool) config('posthog.disabled')) {
            return;
        }

        $apiKey = config('posthog.api_key');
        $host = config('posthog.host');
        if (!is_string($apiKey) || '' === $apiKey || !is_string($host) || '' === $host) {
            return;
        }

        PostHog::init($apiKey, ['host' => $host]);
        self::$initialized = true;
    }

    public function capture(?string $distinctId, string $event, array $properties = []): void
    {
        if (!self::$initialized) {
            return;
        }

        $payload = [
            'event' => $event,
            'properties' => $properties,
        ];
        if (null !== $distinctId) {
            $payload['distinctId'] = $distinctId;
        }

        PostHog::capture($payload);
    }

    public function identify(string $distinctId, array $properties = []): void
    {
        if (!self::$initialized) {
            return;
        }

        PostHog::identify([
            'distinctId' => $distinctId,
            'properties' => $properties,
        ]);
    }

    public function captureException(\Throwable $exception, ?string $distinctId = null): void
    {
        if (!self::$initialized) {
            return;
        }

        PostHog::captureException($exception, $distinctId);
    }

    public function withRequestContext(Request $request, Closure $callback): mixed
    {
        if (!self::$initialized) {
            return $callback();
        }

        $context = PostHog::contextFromHeaders($request->headers->all());
        $distinctId = auth()->id();
        if (null !== $distinctId) {
            $context['distinctId'] = (string) $distinctId;
        }

        return PostHog::withContext($context, $callback, ['fresh' => true]);
    }
}
