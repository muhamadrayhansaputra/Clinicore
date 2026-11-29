<?php

$filamentAdminEmails = array_merge(
    explode(',', (string) env('FILAMENT_ADMIN_EMAILS', '')),
    [(string) env('FILAMENT_ADMIN_EMAIL', '')],
);

$filamentAdminEmails = array_values(array_unique(array_filter(array_map(
    static fn (string $email): string => strtolower(trim($email)),
    $filamentAdminEmails,
))));

return [
    'filament_admin_email' => env('FILAMENT_ADMIN_EMAIL'),
    'filament_admin_emails' => $filamentAdminEmails,
];
