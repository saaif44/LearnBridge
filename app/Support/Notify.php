<?php

namespace App\Support;

use App\Models\User;
use App\Notifications\NewLeadReceived;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;

class Notify
{
    public static function admins(string $type, string $title, string $summary, string $link): void
    {
        try {
            Notification::send(User::where('is_active', true)->get(), new NewLeadReceived($type, $title, $summary, $link));
        } catch (\Throwable $e) {
            // A broken SMTP config should never stop a student from submitting a form.
            Log::warning('Admin notification failed: ' . $e->getMessage());
        }
    }
}
