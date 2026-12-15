<?php

use App\Models\Setting;

if (! function_exists('setting')) {
    /**
     * Read a site setting, with an optional fallback default.
     * Usage in Blade:  {{ setting('wa_number') }}
     */
    function setting(string $key, mixed $default = null): mixed
    {
        return Setting::get($key, $default);
    }
}

if (! function_exists('money')) {
    /**
     * Format a MXN amount the same way the JS does: $1,850 MXN (no decimals).
     * Pure PHP (no intl extension required — friendly to shared hosting).
     */
    function money(int|float|string $amount): string
    {
        return '$' . number_format((float) $amount, 0, '.', ',') . ' MXN';
    }
}

if (! function_exists('wa_link')) {
    /**
     * Build a wa.me link from the stored WhatsApp number + a message.
     * Returns '#' when no number is configured yet.
     */
    function wa_link(string $message = ''): string
    {
        $number = preg_replace('/\D+/', '', (string) setting('wa_number', ''));

        if ($number === '') {
            return '#';
        }

        return 'https://wa.me/' . $number . ($message !== '' ? '?text=' . rawurlencode($message) : '');
    }
}
