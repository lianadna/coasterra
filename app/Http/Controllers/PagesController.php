<?php

namespace App\Http\Controllers;

use App\Models\Camping;
use App\Models\Event;
use App\Models\Project;
use App\Models\Publication;
use App\Models\Service;
use App\Models\Volunteer;
use App\Models\Donation;

class PagesController extends Controller
{
    public function beVolunteer()
    {
        return view('pages.beVolunteer',['events' => Event::with(['camping', 'organizer'])
                ->orderByRaw('schedule IS NULL, schedule ASC')->get(),]);
    }

    public function camping()
    {
        return view('pages.camping', [
            'campings' => Camping::latest()->paginate(9),
            'events' => Event::with(['camping', 'organizer'])
                ->orderByRaw('schedule IS NULL, schedule ASC')->get(),
        ]);
    }

    public function campingDetails(?Camping $camping = null)
    {
        $camping ??= Camping::latest()->first();

        return view('pages.campingDetails', [
            'camping' => $camping,
            'events' => $camping ? $camping->events()->with('organizer')->orderBy('schedule')->get() : collect(),
            'otherCampings' => Camping::where('id', '!=', $camping?->id)->latest()->take(3)->get(),
        ]);
    }
    
    // public function campingDetails(?Event $event = null)
    // {
    //     $event ??= Event::latest()->first();

    //     return view('pages.campingDetails', [
    //         'event' => $event,
    //         'campings' => $event ? $event->campings()->with('organizer')->orderBy('schedule')->get() : collect(),
    //         'otherEvent' => Event::where('id', '!=', $event?->id)->latest()->take(3)->get(),
    //     ]);
    // }

    public function campingDonation(?Camping $camping = null)
    {
        $camping ??= Camping::latest()->first();

        return view('pages.campingDonation', [
            'camping' => $camping,
            'donorCount' => $camping
                ? Donation::where('camping_id', $camping->id)
                    ->where('status', 'success')
                    ->count()
                : 0,
            'otherCampings' => Camping::where('id', '!=', $camping?->id)
                ->latest()
                ->take(3)
                ->get(),
            'events' => Event::with(['camping', 'organizer'])
                ->orderByRaw('schedule IS NULL, schedule ASC')
                ->get(),
        ]);
    }
    
    public function donations()
    {
        return view('pages.donations', [
            'campings' => Camping::latest()->paginate(9),
            'events' => Event::with(['camping', 'organizer'])
                ->orderByRaw('schedule IS NULL, schedule ASC')->get(),
        ]);
    }

    public function project()
    {
        return view('pages.project', [
            'projects' => Project::with('category')->latest()->paginate(9),
            'events' => Event::with(['camping', 'organizer'])
                ->orderByRaw('schedule IS NULL, schedule ASC')->get(),
        ]);
    }

    public function publications(\Illuminate\Http\Request $request)
    {
        $type = $request->query('type');

        return view('pages.publications', [
            'publications' => Publication::query()
                ->when($type && isset(Publication::TYPES[$type]), fn ($q) => $q->where('type', $type))
                ->ordered()
                ->paginate(12)
                ->withQueryString(),
            'activeType' => $type,
            'events' => Event::with(['camping', 'organizer'])
                ->orderByRaw('schedule IS NULL, schedule ASC')->get(),
        ]);
    }

    public function projectDetails(?Project $project = null)
    {
        $project ??= Project::with(['category', 'client'])->latest()->first();

        return view('pages.projectDetails', [
            'project' => $project,
            'otherProjects' => Project::where('id', '!=', $project?->id)->latest()->take(3)->get(),
            'events' => Event::with(['camping', 'organizer'])
                ->orderByRaw('schedule IS NULL, schedule ASC')->get(),
        ]);
    }

    public function servicesDetails(?Service $service = null)
    {
        $service ??= Service::active()->latest()->first();

        return view('pages.servicesDetails', [
            'service' => $service,
            'services' => Service::active()->latest()->get(),
            'events' => Event::with(['camping', 'organizer'])
                ->orderByRaw('schedule IS NULL, schedule ASC')->get(),
        ]);
    }

    public function volunteer()
    {
        return view('pages.volunteer', [
            'volunteers' => Volunteer::oldest()->paginate(12),
            'events' => Event::with(['camping', 'organizer'])
                ->orderByRaw('schedule IS NULL, schedule ASC')->get(),
        ]);
    }

    public function volunteerDetails(?Volunteer $volunteer = null)
    {
        $volunteer ??= Volunteer::latest()->first();

        return view('pages.volunteerDetails', [
            'volunteer' => $volunteer,
            'otherVolunteers' => Volunteer::where('id', '!=', $volunteer?->id)->oldest()->take(4)->get(),
            'events' => Event::with(['camping', 'organizer'])
                ->orderByRaw('schedule IS NULL, schedule ASC')->get(),
        ]);
    }
}
