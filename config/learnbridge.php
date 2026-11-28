<?php

return [
    // Send an email to admins for every new lead (needs SMTP details in .env)
    'mail_notifications' => env('LB_MAIL_NOTIFICATIONS', true),

    // Bangladeshi mobile number: 01XXXXXXXXX (11 digits), optional +88 prefix
    'phone_regex' => '/^(\+?88)?01[3-9]\d{8}$/',
];
