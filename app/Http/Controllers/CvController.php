<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use App\Models\ProfileSetting;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Training;
use Illuminate\Contracts\View\View;

class CvController extends Controller
{
    /**
     * Render the interactive Modern Editorial Tech CV page synchronized with CMS records.
     */
    public function show(): View
    {
        $profile = ProfileSetting::current();

        $projects = Project::query()
            ->published()
            ->with(['categories', 'technologies'])
            ->orderByDesc('is_featured')
            ->orderBy('sort_order', 'asc')
            ->orderByDesc('published_at')
            ->get();

        $skills = Skill::query()
            ->visible()
            ->get()
            ->groupBy('category');

        $experiences = Experience::query()
            ->visible()
            ->get();

        $trainings = Training::query()
            ->visible()
            ->ordered()
            ->get();

        $certifications = $trainings
            ->where('type', 'certification')
            ->values();

        $otherTrainings = $trainings
            ->where('type', '!=', 'certification')
            ->values();

        return view('cv.show', compact(
            'profile',
            'projects',
            'skills',
            'experiences',
            'certifications',
            'otherTrainings',
        ));
    }
}
