<?php

return [
    /*
    |--------------------------------------------------------------------------
    | School Information
    |--------------------------------------------------------------------------
    |
    | This file contains the school/institution information that will be
    | displayed in reports, receipts, and other documents.
    |
    */

    'name' => env('SCHOOL_NAME', 'UNIVERSITAS/SEKOLAH ALUMNI CONNECT'),
    'address' => env('SCHOOL_ADDRESS', 'Jl. Pendidikan No. 123, Kota Anda'),
    'phone' => env('SCHOOL_PHONE', '(021) 1234567'),
    'email' => env('SCHOOL_EMAIL', 'info@alumniconnect.edu'),
    'website' => env('SCHOOL_WEBSITE', 'www.alumniconnect.edu'),

    /*
    |--------------------------------------------------------------------------
    | School Officials
    |--------------------------------------------------------------------------
    |
    | Information about school officials for signatures in documents
    |
    */

    'officials' => [
        'principal' => [
            'name' => env('PRINCIPAL_NAME', 'Dr. Kepala Sekolah/Universitas'),
            'nip' => env('PRINCIPAL_NIP', '-'),
            'title' => 'Kepala Sekolah/Universitas'
        ],
        'treasurer' => [
            'name' => env('TREASURER_NAME', 'Bendahara Sekolah/Universitas'),
            'nip' => env('TREASURER_NIP', '-'),
            'title' => 'Bendahara'
        ]
    ],

    /*
    |--------------------------------------------------------------------------
    | System Information
    |--------------------------------------------------------------------------
    |
    | Information about the system itself
    |
    */

    'system_name' => 'Sistem Informasi Alumni Connect',
    'system_version' => '1.0.0',
];
