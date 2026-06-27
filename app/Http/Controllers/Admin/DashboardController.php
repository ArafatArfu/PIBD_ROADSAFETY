<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Participant;
use App\Models\Program;
use App\Models\User;
use App\Models\VolunteerProfile;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    /**
     * Display the administration dashboard.
     */
    public function index(): View
    {
        $statistics = [
            'participants' => Participant::query()
                ->where('status', 'active')
                ->count(),

            'volunteers' => VolunteerProfile::query()
                ->count(),

            'pending_volunteers' => VolunteerProfile::query()
                ->whereIn('application_status', [
                    'submitted',
                    'under_review',
                    'additional_information_required',
                ])
                ->count(),

            'approved_volunteers' => VolunteerProfile::query()
                ->where('application_status', 'approved')
                ->count(),

            'programs' => Program::query()
                ->where('status', 'published')
                ->count(),

            'administrators' => User::query()
                ->whereIn(
                    'account_type',
                    User::ADMIN_ACCOUNT_TYPES
                )
                ->where('status', 'active')
                ->count(),
        ];

        $recentVolunteers = VolunteerProfile::query()
            ->with('user')
            ->latest()
            ->limit(8)
            ->get();

        $recentParticipants = Participant::query()
            ->latest()
            ->limit(5)
            ->get();

        return view(
            'admin.dashboard',
            compact(
                'statistics',
                'recentVolunteers',
                'recentParticipants'
            )
        );
    }
}