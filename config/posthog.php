<?php

/**
 * posthog.php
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

return [
    'api_key'  => env('POSTHOG_PROJECT_TOKEN'),
    'host'     => env('POSTHOG_HOST'),
    'disabled' => env('POSTHOG_DISABLED', false),
];
