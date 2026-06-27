<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use App\Models\Program;
use App\Models\VolunteerProfile;
use Illuminate\Contracts\View\View;

class PublicPageController extends Controller
{
    public function home(): View
    {
        $statistics = [
            'participants' => Participant::query()
                ->where('status', 'active')
                ->count(),

            'volunteers' => VolunteerProfile::query()->count(),

            'approved_volunteers' => VolunteerProfile::query()
                ->where('application_status', 'approved')
                ->count(),

            'programs' => Program::query()
                ->where('status', 'published')
                ->count(),
        ];

        $featuredPrograms = Program::query()
            ->where('status', 'published')
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->limit(6)
            ->get();

        return view('public.home', compact(
            'statistics',
            'featuredPrograms'
        ));
    }

    public function roadSafety(): View
    {
        $program = Program::query()
            ->where('slug', 'road-safety-awareness')
            ->first();

        return view('public.road-safety', compact('program'));
    }
}