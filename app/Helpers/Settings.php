<?php

// ============================================================
// app/Helpers/Settings.php
// A simple static helper to read settings anywhere in the app
// ============================================================

namespace App\Helpers;

use Illuminate\Support\Facades\Cache;

class Settings
{
    public static function get(string $key, mixed $default = null): mixed
    {
        return Cache::get("setting:{$key}", $default);
    }

    public static function instituteName(): string
    {
        return self::get('institute_name', 'Uganda Institute of Information and Communications Technology (UICT)');
    }

    public static function instituteEmail(): string
    {
        return self::get('institute_email', 'info@uict.ac.ug');
    }

    public static function logoUrl(): ?string
    {
        $path = self::get('logo_path');
        return $path ? asset('storage/' . str_replace('public/', '', $path)) : null;
    }

    public static function defaultThreshold(): int
    {
        return (int) self::get('default_threshold', 75);
    }

    public static function lateCountsAsPresent(): bool
    {
        return self::get('late_counts_as', 'present') === 'present';
    }
}

 