<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Jobs\FetchProfileJob;

class ProfileController extends Controller
{
    public function index(Request $request)
    {
        $query = Profile::query();

        // Search
        if ($request->q) {
            $query->where('username', 'like', "%{$request->q}%");
        }

        // Filter
        if ($request->status) {
            $query->where('status', $request->status);
        }

        $profiles = $query
            ->orderByDesc('last_refreshed_at')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Watchlist/Index', [
            'profiles' => $profiles,
            'filters' => $request->only('q', 'status'),
        ]);
    }

    public function create()
    {
        return Inertia::render('Watchlist/Create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|string|unique:profiles,username',
        ]);

        $username = strtolower(trim(str_replace('@', '', $request->username)));

        $profile = Profile::create([
            'username' => $username,
            'normalized_username' => $username,
            'status' => 'pending',
        ]);

        FetchProfileJob::dispatch($profile->id);

        return redirect('/watchlist');
    }

    public function show(Profile $profile)
    {
        $profile->load(['snapshots' => function ($q) {
            $q->latest()->limit(50);
        }]);

        return Inertia::render('Watchlist/Show', [
            'profile' => $profile,
        ]);
    }

    public function refetch(Profile $profile)
    {
        FetchProfileJob::dispatch($profile->id);

        return back();
    }
}
