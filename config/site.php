<?php

return [
    // Leave off everywhere except the public production site.
    'indexable' => (bool) env('SITE_INDEXABLE', false),

    // Gets the first admin account; the password is then set with "forgot password".
    // PROBE_MAIL_TO is the name an early server .env used for the same address.
    'admin_email' => env('ADMIN_EMAIL', env('PROBE_MAIL_TO')),
];
