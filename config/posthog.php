<?php

/**
 * posthog.php
 *
 * This file is part of Firefly III (https://github.com/firefly-iii/firefly-iii).
 */
declare(strict_types=1);

return [
    'api_key'  => env('POSTHOG_PROJECT_TOKEN'),
    'host'     => env('POSTHOG_HOST', 'https://us.i.posthog.com'),
    'disabled' => env('POSTHOG_DISABLED', false),
    'debug'    => env('APP_DEBUG', false),
];
