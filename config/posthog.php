<?php

/**
 * posthog.php
 *
 * PostHog analytics configuration.
 */

declare(strict_types=1);

return [
    'api_key'  => env('POSTHOG_PROJECT_TOKEN'),
    'host'     => env('POSTHOG_HOST'),
    'disabled' => env('POSTHOG_DISABLED', false),
];
