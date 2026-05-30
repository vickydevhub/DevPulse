<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>DevPulse</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<style>
* { margin:0; padding:0; box-sizing:border-box; }
body { font-family:'Segoe UI',sans-serif; background:#0d1117; color:#c9d1d9; display:flex; height:100vh; overflow:hidden; }

/* Sidebar */
.sidebar { width:230px; flex-shrink:0; background:#161b22; border-right:1px solid #30363d; padding:20px 14px; display:flex; flex-direction:column; gap:12px; overflow-y:auto; }
.avatar { width:70px; height:70px; border-radius:50%; border:2px solid #58a6ff; display:block; margin:0 auto; }
.username { font-size:15px; font-weight:700; color:#e6edf3; text-align:center; margin-top:8px; }
.bio { font-size:11px; color:#8b949e; text-align:center; line-height:1.4; }
.stat-box { background:#21262d; border-radius:8px; padding:10px 14px; }
.stat-label { font-size:10px; color:#8b949e; text-transform:uppercase; letter-spacing:1px; }
.stat-value { font-size:24px; font-weight:800; color:#58a6ff; }

/* Buttons */
.btn { display:inline-flex; align-items:center; gap:6px; padding:7px 14px; border-radius:6px; font-size:12px; font-weight:600; cursor:pointer; border:none; transition:.2s; }
.btn-primary { background:#238636; color:#fff; }
.btn-primary:hover { background:#2ea043; }
.btn-secondary { background:#21262d; color:#c9d1d9; border:1px solid #30363d; }
.btn-secondary:hover { border-color:#58a6ff; color:#58a6ff; }
.btn-sm { padding:4px 10px; font-size:11px; }

/* Main */
.main { flex:1; display:flex; flex-direction:column; overflow:hidden; }

/* Topbar */
.topbar { background:#161b22; border-bottom:1px solid #30363d; padding:12px 20px; display:flex; align-items:center; gap:12px; flex-shrink:0; }
.topbar-title { font-size:16px; font-weight:700; color:#e6edf3; flex-shrink:0; }
.search-wrap { flex:1; max-width:360px; position:relative; }
.search-input { width:100%; background:#0d1117; border:1px solid #30363d; border-radius:6px; padding:7px 12px 7px 32px; color:#c9d1d9; font-size:13px; outline:none; transition:.2s; }
.search-input:focus { border-color:#58a6ff; }
.search-icon { position:absolute; left:10px; top:50%; transform:translateY(-50%); color:#8b949e; font-size:13px; }
.filter-wrap { display:flex; gap:6px; }
.filter-btn { background:#21262d; border:1px solid #30363d; color:#8b949e; border-radius:6px; padding:6px 12px; font-size:11px; cursor:pointer; transition:.2s; }
.filter-btn.active, .filter-btn:hover { border-color:#58a6ff; color:#58a6ff; background:#161b22; }
.cache-info { font-size:11px; color:#8b949e; flex-shrink:0; }

/* Content */
.content { flex:1; overflow-y:auto; padding:20px; display:flex; flex-direction:column; gap:20px; }

/* Section */
.section-title { font-size:13px; font-weight:700; color:#8b949e; text-transform:uppercase; letter-spacing:1px; margin-bottom:10px; display:flex; align-items:center; gap:8px; }

/* Language bar */
.lang-bar { display:flex; height:8px; border-radius:4px; overflow:hidden; margin-bottom:8px; }
.lang-seg { height:100%; transition:.3s; }
.lang-tags { display:flex; gap:8px; flex-wrap:wrap; }
.lang-tag { font-size:11px; color:#8b949e; display:flex; align-items:center; gap:4px; }

/* Repo grid */
.repo-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(270px,1fr)); gap:12px; }
.repo-card { background:#161b22; border:1px solid #30363d; border-radius:10px; padding:16px; cursor:pointer; transition:.2s; }
.repo-card:hover { border-color:#58a6ff; transform:translateY(-2px); box-shadow:0 4px 20px rgba(88,166,255,0.1); }
.repo-card.active { border-color:#58a6ff; background:#1c2333; }
.repo-card.hidden { display:none; }
.repo-name { font-size:14px; font-weight:700; color:#58a6ff; margin-bottom:6px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.repo-desc { font-size:12px; color:#8b949e; margin-bottom:10px; min-height:34px; line-height:1.5; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; }
.repo-meta { display:flex; gap:10px; font-size:11px; color:#8b949e; align-items:center; }
.lang-dot { width:10px; height:10px; border-radius:50%; display:inline-block; }
.no-repos { color:#8b949e; font-size:14px; padding:20px 0; }

/* Bottom panel */
.bottom-panel { display:grid; grid-template-columns:1fr 1fr; gap:16px; }
.panel { background:#161b22; border:1px solid #30363d; border-radius:10px; padding:16px; }
.panel-title { font-size:13px; font-weight:700; color:#e6edf3; margin-bottom:12px; display:flex; align-items:center; gap:6px; }
.commit-item { padding:10px 0; border-bottom:1px solid #21262d; }
.commit-item:last-child { border-bottom:none; }
.commit-msg { font-size:12px; color:#e6edf3; font-weight:600; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.commit-meta { font-size:11px; color:#8b949e; margin-top:3px; }
.chart-container { position:relative; height:160px; }
.empty-state { color:#8b949e; font-size:12px; padding:20px 0; text-align:center; }

/* Scrollbar */
::-webkit-scrollbar { width:6px; }
::-webkit-scrollbar-track { background:#0d1117; }
::-webkit-scrollbar-thumb { background:#30363d; border-radius:3px; }
::-webkit-scrollbar-thumb:hover { background:#58a6ff; }

/* Toast */
.toast { position:fixed; bottom:20px; right:20px; background:#238636; color:#fff; padding:10px 18px; border-radius:8px; font-size:13px; font-weight:600; opacity:0; transition:.3s; pointer-events:none; z-index:999; }
.toast.show { opacity:1; }
</style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <img class="avatar" src="{{ $profile['avatar_url'] ?? 'https://github.com/identicons/user.png' }}" alt="avatar">
    <div class="username">{{ $profile['name'] ?? $profile['login'] ?? 'Developer' }}</div>
    <div class="bio">{{ Str::limit($profile['bio'] ?? 'GitHub Developer', 60) }}</div>

    <div class="stat-box">
        <div class="stat-label">Public Repos</div>
        <div class="stat-value">{{ $stats['total_repos'] }}</div>
    </div>
    <div class="stat-box">
        <div class="stat-label">Total Stars</div>
        <div class="stat-value">{{ $stats['total_stars'] }}</div>
    </div>
    <div class="stat-box">
        <div class="stat-label">Total Forks</div>
        <div class="stat-value">{{ $stats['total_forks'] }}</div>
    </div>
    <div class="stat-box">
        <div class="stat-label">Followers</div>
        <div class="stat-value">{{ $profile['followers'] ?? 0 }}</div>
    </div>

    <button class="btn btn-secondary btn-sm" onclick="clearCache()" style="margin-top:auto;">
        🔄 Refresh Data
    </button>
    <div style="font-size:10px;color:#8b949e;text-align:center;">Cached for 5 min</div>
</div>

<!-- Main -->
<div class="main">

    <!-- Topbar -->
    <div class="topbar">
        <div class="topbar-title">DevPulse</div>
        <div class="search-wrap">
            <span class="search-icon">🔍</span>
            <input class="search-input" id="search" type="text" placeholder="Search repositories..." oninput="filterRepos()">
        </div>
        <div class="filter-wrap">
            <button class="filter-btn active" onclick="setFilter('all', this)">All</button>
            <button class="filter-btn" onclick="setFilter('starred', this)">⭐ Starred</button>
            <button class="filter-btn" onclick="setFilter('forked', this)">🍴 Forked</button>
        </div>
    </div>

    <!-- Content -->
    <div class="content">

        <!-- Languages -->
        <div>
            <div class="section-title">🗣️ Top Languages</div>
            @php
                $colors = ['#f1e05a','#3572A5','#b07219','#e34c26','#4F5D95','#563d7c'];
                $i = 0;
                $total = array_sum($stats['languages']);
            @endphp
            <div class="lang-bar">
                @foreach($stats['languages'] as $lang => $count)
                    <div class="lang-seg" style="flex:{{ $count }};background:{{ $colors[$i++ % count($colors)] }};" title="{{ $lang }}: {{ $count }} repos"></div>
                @endforeach
            </div>
            <div class="lang-tags">
                @php $i = 0; @endphp
                @foreach($stats['languages'] as $lang => $count)
                    <span class="lang-tag">
                        <span class="lang-dot" style="background:{{ $colors[$i++ % count($colors)] }}"></span>
                        {{ $lang }} ({{ $count }})
                    </span>
                @endforeach
            </div>
        </div>

        <!-- Repos -->
        <div>
            <div class="section-title">📁 Repositories <span id="repo-count" style="font-weight:400;font-size:11px;">({{ count($repos) }})</span></div>
            <div class="repo-grid" id="repo-grid">
                @php $langColors = ['JavaScript'=>'#f1e05a','TypeScript'=>'#3178c6','PHP'=>'#4F5D95','Python'=>'#3572A5','Java'=>'#b07219','HTML'=>'#e34c26','CSS'=>'#563d7c','Vue'=>'#41b883','Go'=>'#00ADD8','Ruby'=>'#701516']; @endphp
                @foreach($repos as $repo)
                <div class="repo-card"
                     data-name="{{ strtolower($repo['name']) }}"
                     data-stars="{{ $repo['stargazers_count'] }}"
                     data-fork="{{ $repo['fork'] ? 'true' : 'false' }}"
                     onclick="selectRepo('{{ $repo['name'] }}', this)">
                    <div class="repo-name">{{ $repo['name'] }}</div>
                    <div class="repo-desc">{{ $repo['description'] ?? 'No description provided.' }}</div>
                    <div class="repo-meta">
                        @if($repo['language'])
                            <span class="lang-dot" style="background:{{ $langColors[$repo['language']] ?? '#8b949e' }}"></span>
                            <span>{{ $repo['language'] }}</span>
                        @endif
                        <span>⭐ {{ $repo['stargazers_count'] }}</span>
                        <span>🍴 {{ $repo['forks_count'] }}</span>
                        @if($repo['fork'])
                            <span style="color:#8b949e;font-size:10px;">FORK</span>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
            <div class="no-repos" id="no-repos" style="display:none;">No repositories match your search.</div>
        </div>

        <!-- Bottom panel -->
        <div class="bottom-panel">
            <!-- Commits -->
            <div class="panel">
                <div class="panel-title">💬 Recent Commits <span id="commits-repo" style="color:#58a6ff;font-size:11px;"></span></div>
                <div id="commits-list">
                    <div class="empty-state">☝️ Click a repository to view commits</div>
                </div>
            </div>

            <!-- Chart -->
            <div class="panel">
                <div class="panel-title">📊 Commit Activity <span id="chart-repo" style="color:#58a6ff;font-size:11px;"></span></div>
                <div id="chart-empty" class="empty-state">☝️ Click a repository to view chart</div>
                <div class="chart-container" id="chart-wrap" style="display:none;">
                    <canvas id="commitChart"></canvas>
                </div>
            </div>
        </div>

    </div>
</div>

<div class="toast" id="toast"></div>

<script>
let currentFilter = 'all';
let commitChart = null;

// ── Search & Filter ──────────────────────────────────────
function filterRepos() {
    const q = document.getElementById('search').value.toLowerCase();
    const cards = document.querySelectorAll('.repo-card');
    let visible = 0;

    cards.forEach(card => {
        const name = card.dataset.name;
        const isFork = card.dataset.fork === 'true';
        const stars = parseInt(card.dataset.stars);

        const matchSearch = name.includes(q);
        const matchFilter =
            currentFilter === 'all' ? true :
            currentFilter === 'starred' ? stars > 0 :
            currentFilter === 'forked' ? isFork : true;

        if (matchSearch && matchFilter) {
            card.classList.remove('hidden');
            visible++;
        } else {
            card.classList.add('hidden');
        }
    });

    document.getElementById('repo-count').textContent = `(${visible})`;
    document.getElementById('no-repos').style.display = visible === 0 ? 'block' : 'none';
}

function setFilter(filter, btn) {
    currentFilter = filter;
    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    filterRepos();
}

// ── Repo select ──────────────────────────────────────────
async function selectRepo(repo, el) {
    document.querySelectorAll('.repo-card').forEach(c => c.classList.remove('active'));
    el.classList.add('active');

    document.getElementById('commits-repo').textContent = `— ${repo}`;
    document.getElementById('chart-repo').textContent = `— ${repo}`;
    document.getElementById('commits-list').innerHTML = '<div class="empty-state">Loading...</div>';

    await Promise.all([loadCommits(repo), loadChart(repo)]);
}

// ── Commits ──────────────────────────────────────────────
async function loadCommits(repo) {
    const res = await fetch(`/commits/${repo}`);
    const data = await res.json();

    if (!Array.isArray(data) || data.length === 0) {
        document.getElementById('commits-list').innerHTML = '<div class="empty-state">No commits found.</div>';
        return;
    }

    document.getElementById('commits-list').innerHTML = data.slice(0, 6).map(c => `
        <div class="commit-item">
            <div class="commit-msg">${escHtml(c.commit.message.split('\n')[0])}</div>
            <div class="commit-meta">
                🕐 ${new Date(c.commit.author.date).toLocaleDateString('en-GB', {day:'numeric',month:'short',year:'numeric'})}
                &nbsp;·&nbsp; ${escHtml(c.commit.author.name)}
            </div>
        </div>
    `).join('');
}

// ── Commit chart ─────────────────────────────────────────
async function loadChart(repo) {
    document.getElementById('chart-empty').style.display = 'none';
    document.getElementById('chart-wrap').style.display = 'block';

    const res = await fetch(`/commit-activity/${repo}`);
    const data = await res.json();

    if (!Array.isArray(data) || data.length === 0) {
        document.getElementById('chart-empty').textContent = 'No activity data yet.';
        document.getElementById('chart-empty').style.display = 'block';
        document.getElementById('chart-wrap').style.display = 'none';
        return;
    }

    const last12 = data.slice(-12);
    const labels = last12.map((_, i) => `W${i + 1}`);
    const values = last12.map(w => w.total);

    if (commitChart) commitChart.destroy();

    commitChart = new Chart(document.getElementById('commitChart'), {
        type: 'bar',
        data: {
            labels,
            datasets: [{
                label: 'Commits',
                data: values,
                backgroundColor: 'rgba(88,166,255,0.3)',
                borderColor: '#58a6ff',
                borderWidth: 1,
                borderRadius: 4,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { ticks: { color: '#8b949e', font: { size: 10 } }, grid: { color: '#21262d' } },
                y: { ticks: { color: '#8b949e', font: { size: 10 } }, grid: { color: '#21262d' }, beginAtZero: true }
            }
        }
    });
}

// ── Cache ─────────────────────────────────────────────────
async function clearCache() {
    await fetch('/cache/clear', { method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' } });
    showToast('🔄 Cache cleared — reloading...');
    setTimeout(() => location.reload(), 1000);
}

// ── Helpers ───────────────────────────────────────────────
function escHtml(str) {
    return str.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
}

function showToast(msg) {
    const t = document.getElementById('toast');
    t.textContent = msg;
    t.classList.add('show');
    setTimeout(() => t.classList.remove('show'), 2500);
}
</script>
</body>
</html>