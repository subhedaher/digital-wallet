<?php

use Carbon\Carbon;
use Illuminate\Support\Str;

if (! function_exists('format_date')) {
    function format_date($date, $format = 'Y-m-d')
    {
        return Carbon::parse($date)->format($format);
    }
}

if (! function_exists('format_date_diff')) {
    function format_date_diff($date)
    {
        return Carbon::parse($date)->diffForHumans();
    }
}

if (! function_exists('generate_code')) {
    function generate_code($length = 6)
    {
        return strtoupper(Str::random($length));
    }
}

if (! function_exists('current_user')) {
    function current_user()
    {
        return auth()->user();
    }
}

if (! function_exists('current_user_id')) {
    function current_user_id()
    {
        return auth()->id();
    }
}
