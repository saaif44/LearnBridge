<?php

use App\Models\Setting;

if (! function_exists('setting')) {
    /** Read an editable site value (managed from Admin > Website Content). */
    function setting(string $key, $default = null)
    {
        try {
            return Setting::get($key, $default) ?? $default;
        } catch (\Throwable $e) {
            return $default; // e.g. before migrations have run
        }
    }
}

if (! function_exists('status_class')) {
    /** Colour for a status badge in the dashboard. */
    function status_class(string $status): string
    {
        return match ($status) {
            'new_lead', 'new_request', 'pending_review' => 'b-new',
            'contacted', 'interested', 'under_discussion', 'in_discussion' => 'b-progress',
            'confirmed', 'approved', 'planned', 'active' => 'b-good',
            'enrolled', 'published', 'completed' => 'b-done',
            'cancelled', 'rejected', 'unpublished' => 'b-bad',
            'draft' => 'b-muted',
            default => 'b-muted',
        };
    }
}
