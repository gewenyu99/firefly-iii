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

        if (!is_string($apiKey) || '' === trim($apiKey)) {
            if ((bool) config('app.debug')) {
                throw new \RuntimeException('POSTHOG_PROJECT_TOKEN variable required by PostHog is missing or un-configured, this causes events to be silently missed. This error stops appearing once POSTHOG_PROJECT_TOKEN is configured');
            }

            return;
        }
        if (!is_string($host) || '' === trim($host)) {
            if ((bool) config('app.debug')) {
                throw new \RuntimeException('POSTHOG_HOST variable required by PostHog is missing or un-configured, this causes events to be silently missed. This error stops appearing once POSTHOG_HOST is configured');
            }

            return;
        }

        PostHog::init($apiKey, ['host' => $host]);
        self::$initialized = true;
    }

    public function identify(string $distinctId, array $properties = []): void
    {
        if (!self::$initialized) {
            return;
        }

        PostHog::identify(['distinctId' => $distinctId, 'properties' => $properties]);
    }

    public function withRequestContext(Request $request, string $distinctId, Closure $next): mixed
    {
        if (!self::$initialized) {
            return $next($request);
        }

        $context               = PostHog::contextFromHeaders($request->headers->all());
        $context['distinctId'] = $distinctId;

        return PostHog::withContext($context, static fn (): mixed => $next($request), ['fresh' => true]);
    }

    public function capture(string $event, array $properties = []): void
    {
        if (!self::$initialized) {
            return;
        }

        PostHog::capture(['event' => $event, 'properties' => $properties]);
    }

    public function captureException(\Throwable $exception, ?string $distinctId = null): void
    {
        if (!self::$initialized) {
            return;
        }

        PostHog::captureException($exception, $distinctId);
    }
}
