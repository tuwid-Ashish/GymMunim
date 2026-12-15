<?php

return [
    // Turns on the public product pages, one-click demo login and demo restrictions.
    // Never enable this on a gym's real installation: the nightly reset erases all data.
    'enabled' => (bool) env('DEMO_MODE', false),

    'email' => 'demo@gymmunim.test',

    // Optional WhatsApp number (digits with country code) shown on the product pages.
    'contact_whatsapp' => env('DEMO_CONTACT_WHATSAPP'),

    // "Request a call" submissions are appended here (opens in Excel).
    'leads_path' => storage_path('leads/requests.csv'),

    // Optional address that also receives each request. Needs the MAIL_* settings.
    'lead_email' => env('DEMO_LEAD_EMAIL'),
];
