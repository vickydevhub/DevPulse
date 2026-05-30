<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;

class GitHubService
{
    protected string $base = 'https://api.github.com';
    protected string $token;
    protected string $username;

    public function __construct()
    {
        $this->token    = config('services.github.token');
        $this->username = config('services.github.username');
    }

    private function headers(): array
    {
        return [
            'Authorization' => "Bearer {$this->token}",
            'Accept'        => 'application/vnd.github+json',
            'User-Agent'    => 'DevPulse-App',
        ];
    }

    public function profile(): array
    {
        return Http::withHeaders($this->headers())
            ->timeout(10)
            ->get("{$this->base}/user")
            ->json() ?? [];
    }

    public function repos(): array
    {
        return Http::withHeaders($this->headers())
            ->timeout(10)
            ->withoutVerifying() 
            ->get("{$this->base}/user/repos", ['sort' => 'pushed', 'per_page' => 10])
            ->json() ?? [];
    }

    public function recentCommits(string $repo): array
    {
        return Http::withHeaders($this->headers())->get("{$this->base}/repos/{$this->username}/{$repo}/commits", [
            'per_page' => 5
        ])->json();
    }

    public function stats(): array
    {
        $repos = $this->repos();
        return [
            'total_repos'  => count($repos),
            'total_stars'  => collect($repos)->sum('stargazers_count'),
            'total_forks'  => collect($repos)->sum('forks_count'),
            'languages'    => collect($repos)->pluck('language')->filter()->countBy()->sortDesc()->take(5)->toArray(),
        ];
    }
}