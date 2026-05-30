<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\GitHubService;

class DashboardController extends Controller
{
    public function __construct(protected GitHubService $github) {}

    public function index()
    {
        return view('dashboard', [
            'profile' => $this->github->profile(),
            'repos'   => $this->github->repos(),
            'stats'   => $this->github->stats(),
        ]);
    }

    public function commits(string $repo)
    {
        return response()->json($this->github->recentCommits($repo));
    }

    public function commitActivity(string $repo)
    {
        return response()->json($this->github->commitActivity($repo));
    }

    public function clearCache()
    {
        $this->github->clearCache();
        return response()->json(['message' => 'Cache cleared']);
    }
}
