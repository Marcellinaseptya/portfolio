<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\Profile;
use App\Models\Project;
use App\Models\SiteSetting;
use App\Models\Skill;
use App\Models\SocialLink;

class PortfolioController extends Controller
{
    public function index()
    {
        return view('portfolio.index', [
            'profile' => Profile::first(),
            'skills' => Skill::where('is_visible', true)->orderBy('sort_order')->orderBy('id')->get(),
            'projects' => Project::with('technologies')->where('is_visible', true)->orderBy('sort_order')->orderBy('id')->get(),
            'achievements' => Achievement::where('is_visible', true)->orderBy('sort_order')->orderBy('id')->get(),
            'contacts' => SocialLink::where('is_visible', true)->orderBy('sort_order')->orderBy('id')->get(),
            'settings' => SiteSetting::pluck('value', 'key'),
        ]);
    }
}
