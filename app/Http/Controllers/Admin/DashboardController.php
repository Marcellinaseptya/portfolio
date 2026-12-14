<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard.index', [
            'projectCount' => Project::count(),
            'skillCount' => Skill::count(),
            'achievementCount' => Achievement::count(),
            'profile' => Profile::first(),
        ]);
    }
}
