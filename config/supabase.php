<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Supabase Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for Supabase REST API integration used by SupabaseService.
    |
    */

    'url' => env('SUPABASE_URL', 'https://your-supabase-project.supabase.co'),
    'key' => env('SUPABASE_KEY', ''),
    'table' => env('SUPABASE_TABLE', 'sensor_temperature'),
    'timeout' => env('SUPABASE_TIMEOUT', 10),
];
