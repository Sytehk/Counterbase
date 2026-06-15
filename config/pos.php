<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Application version
    |--------------------------------------------------------------------------
    |
    | The app version. Read by the backup manifest, the sidebar and System
    | Health. Format: semver (MAJOR.MINOR.PATCH).
    |
    */

    'version' => '1.1.4',

    /*
    |--------------------------------------------------------------------------
    | Product name
    |--------------------------------------------------------------------------
    |
    | Fallback display name used where no company name is available yet (for
    | example the PWA manifest). The running app shows the company name
    | instead, via ApplyCompanySettings.
    |
    */

    'name' => 'Counterbase',

    /*
    |--------------------------------------------------------------------------
    | First admin account
    |--------------------------------------------------------------------------
    |
    | Read by AdminUserSeeder to create the first super-admin on
    | `php artisan migrate --seed`. Read through config (not env() in the
    | seeder) so it still works when the config is cached.
    |
    */

    'admin' => [
        'name'     => env('ADMIN_NAME', 'Admin'),
        'email'    => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Developer / maintenance routes
    |--------------------------------------------------------------------------
    |
    | The web equivalents of the artisan commands — /migrate, /seed,
    | /clear-cache, /phpinfo.
    |
    | They are DANGEROUS by nature (/migrate?fresh=1 drops every table), so
    | `routes/dev.php` is only loaded into the router when `enabled` is true.
    | Otherwise the routes do not exist at all — not even as a 404-guarded
    | closure. Never set POS_DEV_ROUTES=true on the live site.
    |
    | The destructive subset (fresh migrate, seed) needs a second factor on top
    | of the flag: either `?token=` matching POS_DEV_TOKEN, or a signed-in
    | super admin. The token path exists because the very first migrate runs
    | against an empty database where no user can exist yet.
    |
    */

    'dev' => [

        // Master switch. Loads routes/dev.php when true. Leave unset (false)
        // on the live site.
        'routes_enabled' => env('POS_DEV_ROUTES', false),

        // Shared secret for the destructive routes, passed as ?token=. Leave
        // empty to require a signed-in super admin instead (which is not an
        // option on a freshly-migrated, userless database).
        'token' => env('POS_DEV_TOKEN', ''),

    ],

    /*
    |--------------------------------------------------------------------------
    | Remote image fetching
    |--------------------------------------------------------------------------
    |
    | Bulk product images can arrive two ways: the customer drops a folder of
    | files, or they give us URLs (from an import's `Image` column, or pasted on
    | the bulk-images screen) and the SERVER downloads them.
    |
    | That download is the only place in the app where a URL a customer typed
    | becomes an outbound request from their server, so it is a trust boundary:
    | App\Services\Images\RemoteImageFetcher refuses anything that isn't HTTPS to
    | a public address (SafeRemoteUrl), re-checks every redirect hop, caps the
    | response size, and identifies the file by its magic bytes rather than its
    | URL or Content-Type.
    |
    | The limits below are deliberately tight — a shared host gives us one PHP
    | request to work in, and the browser drives the run one small batch at a
    | time, so a single slow URL must never eat the whole request.
    |
    */

    'images' => [

        // Largest image we will pull down, in KB. Mirrors the 4 MB cap on the
        // file-upload path so both routes to an image behave the same.
        'max_kb' => (int) env('POS_IMAGE_FETCH_MAX_KB', 4096),

        // Seconds allowed for one image, and for the connection alone. Kept
        // short on purpose: a batch of 5 must finish well inside a typical
        // 30-second max_execution_time even if every URL is dead.
        'timeout' => (int) env('POS_IMAGE_FETCH_TIMEOUT', 10),
        'connect_timeout' => (int) env('POS_IMAGE_FETCH_CONNECT_TIMEOUT', 5),

        // Redirect hops to follow. Guzzle's own redirect handling is turned OFF
        // and each hop is re-checked against SafeRemoteUrl instead — otherwise a
        // public URL could bounce the fetch to 127.0.0.1 and walk straight past
        // the check we made on the URL we were given.
        'max_redirects' => (int) env('POS_IMAGE_FETCH_MAX_REDIRECTS', 3),

        // Some CDNs and shop platforms refuse an empty or unknown User-Agent.
        'user_agent' => env('POS_IMAGE_FETCH_UA', 'Mozilla/5.0 (compatible; POS-ImageFetcher/1.0)'),

    ],

];
