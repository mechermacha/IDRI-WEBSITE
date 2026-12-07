<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\ContactMessage;
use App\Models\Project;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'liveAnnouncements' => Announcement::live()->count(),
            'draftAnnouncements' => Announcement::where('status', 'draft')->count(),
            'newMessages' => ContactMessage::where('status', 'new')->count(),
            'projects' => Project::count(),
        ]);
    }
}
