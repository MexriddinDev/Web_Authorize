<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', config('app.name', 'SecureAuth')) — SecureAuth</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @stack('styles')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500&family=Inter:wght@300;400;500;600;700&display=swap');
        *,*::before,*::after{box-sizing:border-box}
        :root{
            --bg:#080c10;--bg-sidebar:#0a0f18;--bg-card:#0d1117;
            --bg-2:#111820;--bg-3:#1a2233;
            --border:rgba(255,255,255,.06);--border-h:rgba(0,212,170,.28);
            --accent:#00d4aa;--accent-d:#00916e;--accent-glow:rgba(0,212,170,.1);
            --danger:#f87171;--warn:#fb923c;--info:#60a5fa;
            --text:#e2e8f0;--text-2:#64748b;--text-3:#334155;
            --mono:'JetBrains Mono',monospace;--sans:'Inter',system-ui,sans-serif;
            --r:8px;--sidebar-w:220px;
        }
        body{font-family:var(--sans);background:var(--bg);color:var(--text);min-height:100vh;margin:0}
        .dash-layout{display:flex;min-height:100vh}

        /* Sidebar */
        .sidebar{width:var(--sidebar-w);flex-shrink:0;background:var(--bg-sidebar);border-right:1px solid var(--border);display:flex;flex-direction:column;position:fixed;top:0;bottom:0;left:0;z-index:40;overflow-y:auto}
        .sidebar-logo{padding:20px 18px 16px;border-bottom:1px solid var(--border)}
        .sys-tag{font-size:9px;letter-spacing:.18em;text-transform:uppercase;color:var(--accent);font-family:var(--mono);display:flex;align-items:center;gap:5px}
        .sys-tag::before{content:'//';color:var(--text-3)}
        .blink{width:6px;height:10px;background:var(--accent);display:inline-block;animation:blink .8s step-end infinite}
        @keyframes blink{0%,100%{opacity:1}50%{opacity:0}}
        .v-tag{font-size:8.5px;color:var(--text-3);font-family:var(--mono);margin-top:2px}
        .nav-section{padding:12px 0}
        .nav-label{font-size:8px;letter-spacing:.16em;text-transform:uppercase;color:var(--text-3);padding:0 18px 5px;font-family:var(--mono)}
        .nav-item{display:flex;align-items:center;gap:9px;padding:8px 18px;font-size:12px;color:var(--text-2);cursor:pointer;transition:all .15s;border-left:2px solid transparent;text-decoration:none}
        .nav-item:hover{color:var(--text);background:rgba(255,255,255,.03)}
        .nav-item.active{color:var(--accent);border-left-color:var(--accent);background:var(--accent-glow)}
        .nav-item svg{width:14px;height:14px;flex-shrink:0;opacity:.7}
        .nav-item.active svg{opacity:1}
        .sidebar-user{margin-top:auto;padding:14px;border-top:1px solid var(--border)}
        .user-card{display:flex;align-items:center;gap:9px;padding:9px 11px;background:var(--bg-2);border:1px solid var(--border);border-radius:var(--r);text-decoration:none;transition:background .15s}
        .user-card:hover{background:var(--bg-3)}
        .avatar{width:30px;height:30px;border-radius:50%;background:linear-gradient(135deg,var(--accent),#0066ff);display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;color:#fff;flex-shrink:0}
        .user-info .name{font-size:11.5px;font-weight:600;color:var(--text)}
        .user-info .role{font-size:9.5px;color:var(--text-3);font-family:var(--mono)}

        /* Main */
        .main{flex:1;margin-left:var(--sidebar-w);display:flex;flex-direction:column;min-height:100vh}
        .topbar{height:56px;background:var(--bg-card);border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;padding:0 24px;position:sticky;top:0;z-index:30}
        .page-title{font-size:14px;font-weight:600;color:var(--text)}
        .page-breadcrumb{font-size:10px;color:var(--text-3);font-family:var(--mono);margin-top:1px}
        .topbar-actions{display:flex;align-items:center;gap:10px}
        .date-badge{font-size:9.5px;color:var(--text-3);font-family:var(--mono);padding:4px 10px;background:var(--bg-2);border:1px solid var(--border);border-radius:5px}
        .content{padding:24px;flex:1}

        /* Toast */
        .toast{position:fixed;top:16px;right:16px;z-index:100;padding:12px 16px;background:var(--bg-card);border:1px solid rgba(0,212,170,.3);border-radius:var(--r);font-size:11.5px;color:var(--accent);display:flex;align-items:center;gap:8px;box-shadow:0 4px 20px rgba(0,0,0,.3);animation:toastIn .2s ease}
        @keyframes toastIn{from{opacity:0;transform:translateY(-8px)}to{opacity:1;transform:translateY(0)}}

        /* Scrollbar */
        ::-webkit-scrollbar{width:5px;height:5px}
        ::-webkit-scrollbar-track{background:transparent}
        ::-webkit-scrollbar-thumb{background:var(--text-3);border-radius:3px}

        /* Mobile */
        @media(max-width:768px){
            .sidebar{transform:translateX(-100%);transition:transform .3s}
            .sidebar.open{transform:translateX(0)}
            .main{margin-left:0}
            .topbar{padding:0 14px}
            .content{padding:14px}
        }
    </style>
</head>
<body>

@if(session('status'))
    <div class="toast" id="toast">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
        {{ session('status') }}
    </div>
    <script>setTimeout(()=>{const t=document.getElementById('toast');if(t){t.style.opacity='0';t.style.transition='opacity .3s';setTimeout(()=>t.remove(),300)}},3500)</script>
@endif

@if(session('api_token'))
    <div class="toast" id="toast-api" style="top:60px;border-color:rgba(251,146,60,.3);color:var(--warn)">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        API token: {{ session('api_token') }}
    </div>
@endif

<div class="dash-layout">

    <aside class="sidebar" id="sidebar">
        <div class="sidebar-logo">
            <div class="sys-tag">SecureAuth <span class="blink"></span></div>
            <div class="v-tag">v2.4.1 // dashboard</div>
        </div>

        <nav>
            <div class="nav-section">
                <div class="nav-label">Asosiy</div>
                <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                    Boshqaruv paneli
                </a>
                <a href="{{ route('courses.index') }}" class="nav-item {{ request()->routeIs('courses.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                    Kurslar
                </a>
                @if(auth()->check() && auth()->user()->hasRole('admin'))
                    <a href="{{ route('admin.users.index') }}" class="nav-item {{ request()->routeIs('admin.*') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        Foydalanuvchilar
                    </a>
                @endif
            </div>

            <div class="nav-section">
                <div class="nav-label">Xavfsizlik</div>
                <a href="{{ route('security.factors.edit') }}" class="nav-item {{ request()->routeIs('security.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    MFA Sozlash
                </a>
            </div>
        </nav>

        @auth
        <div class="sidebar-user">
            <div class="user-card">
                <div class="avatar">{{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 2)) }}</div>
                <div class="user-info">
                    <div class="name">{{ auth()->user()->name ?? 'Foydalanuvchi' }}</div>
                    <div class="role">{{ auth()->user()->roles->first()?->name ?? 'user' }}</div>
                </div>
            </div>
        </div>
        @endauth
    </aside>

    <div class="main">
        <header class="topbar">
            <div>
                <div class="page-title">@yield('page-title', 'Dashboard')</div>
                <div class="page-breadcrumb">@yield('breadcrumb', '// home')</div>
            </div>
            <div class="topbar-actions">
                <div class="date-badge">{{ now()->format('Y-m-d') }}</div>
                @auth
                    <form method="POST" action="{{ route('logout') }}" style="margin:0">
                        @csrf
                        <button type="submit" style="background:none;border:1px solid var(--border);border-radius:6px;color:var(--text-3);padding:6px 11px;font-size:11px;cursor:pointer;display:flex;align-items:center;gap:5px;transition:all .15s;font-family:var(--mono)">
                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                            Chiqish
                        </button>
                    </form>
                @endauth
            </div>
        </header>

        <main class="content">
            @yield('content')
        </main>
    </div>
</div>

@stack('scripts')
</body>
</html>
