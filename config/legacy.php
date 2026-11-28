<?php

declare(strict_types=1);

return [
    /*
     * Set LEGACY_API_KEY to require a shared secret on the compatibility endpoints.
     * When empty, the legacy read-only endpoints remain public like the old scripts.
     */
    'api_key' => env('LEGACY_API_KEY'),
];
