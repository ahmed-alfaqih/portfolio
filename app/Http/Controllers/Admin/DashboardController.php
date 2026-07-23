<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\BlogPost;
use App\Models\Certificate;
use App\Models\Contact;
use App\Models\Project;
use App\Models\Service;
use App\Models\Skill;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function stats(): JsonResponse
    {
        return response()->json([
            'projects_count' => Project::count(),
            'blog_posts_count' => BlogPost::count(),
            'certificates_count' => Certificate::count(),
            'unread_messages_count' => Contact::where('read', false)->count(),
            'total_messages_count' => Contact::count(),
            'skills_count' => Skill::count(),
            'services_count' => Service::count(),
            'visitor_stats' => [
                'total_views' => 14250,
                'unique_visitors' => 3890,
                'top_country' => "Yemen",
            ],
            'recent_activity' => AuditLog::orderBy('created_at', 'desc')->take(10)->get(),
        ]);
    }
}
