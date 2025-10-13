<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Performance Configuration
    |--------------------------------------------------------------------------
    |
    | This file contains performance-related configurations for the application
    |
    */

    'cache' => [
        // Cache durations in seconds
        'durations' => [
            'dashboard_stats' => 300,      // 5 minutes
            'alumni_stats' => 300,         // 5 minutes
            'verification_stats' => 300,   // 5 minutes
            'recent_alumni' => 300,        // 5 minutes
            'payment_stats' => 300,        // 5 minutes
            'recent_payments' => 120,      // 2 minutes
            'monthly_stats' => 600,        // 10 minutes
            'search_results' => 300,       // 5 minutes
            'static_content' => 3600,      // 1 hour
        ],

        // Cache keys
        'keys' => [
            'dashboard_stats' => 'admin.dashboard.stats',
            'alumni_stats' => 'admin.dashboard.alumni_stats',
            'verification_stats' => 'admin.dashboard.verification_stats',
            'recent_alumni' => 'admin.dashboard.recent_alumni',
            'payment_stats' => 'alumni_payments.dashboard.stats',
            'recent_payments' => 'alumni_payments.dashboard.recent',
            'monthly_stats' => 'alumni_payments.dashboard.monthly_',
        ],
    ],

    'database' => [
        // Query optimization settings
        'chunk_size' => 1000,
        'max_relations' => 5,
        'lazy_loading' => false,
    ],

    'assets' => [
        // Asset optimization
        'minify_css' => true,
        'minify_js' => true,
        'combine_files' => true,
        'version_assets' => true,
    ],

    'pagination' => [
        // Pagination settings
        'default_per_page' => 15,
        'max_per_page' => 100,
    ],
];
