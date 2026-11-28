<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseSubmission;
use App\Models\Enrollment;
use App\Models\Note;
use App\Models\PracticeSheet;
use App\Models\PromotionRequest;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'courses' => Course::count(),
            'published' => Course::published()->count(),
            'enrollments' => Enrollment::count(),
            'new_leads' => Enrollment::where('status', 'new_lead')->count(),
            'submissions' => CourseSubmission::count(),
            'pending' => CourseSubmission::where('status', 'pending_review')->count(),
            'promotions' => PromotionRequest::count(),
            'new_promotions' => PromotionRequest::where('status', 'new_request')->count(),
        ];

        // Enrollment requests per day for the last 14 days (small bar chart)
        $from = now()->subDays(13)->startOfDay();
        $perDay = Enrollment::where('created_at', '>=', $from)
            ->select(DB::raw('DATE(created_at) as d'), DB::raw('COUNT(*) as c'))
            ->groupBy('d')->pluck('c', 'd');
        $chart = collect(range(0, 13))->map(function ($i) use ($from, $perDay) {
            $day = $from->copy()->addDays($i);
            return ['label' => $day->format('d M'), 'count' => (int) ($perDay[$day->toDateString()] ?? 0)];
        });

        return view('admin.dashboard', [
            'stats' => $stats,
            'chart' => $chart,
            'latestEnrollments' => Enrollment::with('course')->latest()->take(6)->get(),
            'pendingSubmissions' => CourseSubmission::with('teacher')->where('status', 'pending_review')->latest()->take(5)->get(),
            'dueFollowUps' => Note::with('notable')->whereNotNull('follow_up_on')
                ->whereDate('follow_up_on', '<=', now()->addDays(2))->orderBy('follow_up_on')->take(5)->get(),
            'topSheets' => PracticeSheet::orderByDesc('practice_count')->take(5)->get(),
        ]);
    }
}
