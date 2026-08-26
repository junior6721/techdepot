<?php
namespace App\Services;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class ActivityLogService
{
    public static function log(string $action, $subject = null, array $properties = []): ?ActivityLog
    {
        $user = Auth::user();
        if (!$user) return null;
        return ActivityLog::create([
            'user_id' => $user->id,
            'action' => $action,
            'subject_type' => $subject ? get_class($subject) : null,
            'subject_id' => $subject?->id,
            'properties' => $properties,
        ]);
    }

    public static function getRecent(int $limit = 10)
    {
        return ActivityLog::with('user')->latest()->limit($limit)->get();
    }
}
