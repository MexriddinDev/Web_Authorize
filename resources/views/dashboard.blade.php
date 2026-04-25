<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Syne:wght@500;600;700&family=JetBrains+Mono:wght@400;500&display=swap');

        :root{
            --bg:#f4efe6;
            --surface:#fffaf2;
            --surface-2:#f0e5d4;
            --panel:#1f3a32;
            --panel-2:#27483f;
            --accent:#d7772d;
            --accent-soft:rgba(215,119,45,.12);
            --ok:#2f855a;
            --line:rgba(31,58,50,.12);
            --text:#18231f;
            --muted:#66756d;
            --white:#fffdf9;
            --radius:24px;
            --shadow:0 28px 60px rgba(24,35,31,.08);
        }

        *{box-sizing:border-box}
        body{
            margin:0;
            font-family:'Syne',sans-serif;
            color:var(--text);
            background:
                radial-gradient(circle at top left, rgba(215,119,45,.16), transparent 30%),
                linear-gradient(180deg, #f7f2ea 0%, #f2ebdf 100%);
        }
        a{text-decoration:none;color:inherit}
        .wrap{max-width:1280px;margin:0 auto;padding:28px 20px 40px}
        .hero{
            background:linear-gradient(135deg, var(--panel) 0%, var(--panel-2) 100%);
            color:var(--white);
            border-radius:32px;
            padding:28px;
            box-shadow:var(--shadow);
            position:relative;
            overflow:hidden;
        }
        .hero::after{
            content:"";
            position:absolute;
            inset:auto -60px -60px auto;
            width:220px;
            height:220px;
            background:radial-gradient(circle, rgba(215,119,45,.45), transparent 70%);
        }
        .topbar,.hero-grid,.stats,.grid{display:grid;gap:18px}
        .topbar{grid-template-columns:1fr auto;align-items:center;margin-bottom:26px}
        .brand small,.mono{font-family:'JetBrains Mono',monospace}
        .brand small{display:block;color:rgba(255,253,249,.72);letter-spacing:.14em;text-transform:uppercase;font-size:11px}
        .brand h1{margin:8px 0 0;font-size:clamp(30px,5vw,54px);line-height:1.02}
        .top-actions{display:flex;align-items:center;gap:10px;flex-wrap:wrap;justify-content:flex-end}
        .pill,.link-btn,button{
            border:none;
            border-radius:999px;
            font:inherit;
        }
        .pill{
            background:rgba(255,253,249,.12);
            border:1px solid rgba(255,253,249,.14);
            padding:10px 14px;
            font-size:12px;
            color:rgba(255,253,249,.88);
        }
        .link-btn, .logout-btn{
            display:inline-flex;
            align-items:center;
            justify-content:center;
            gap:8px;
            padding:12px 16px;
            background:var(--white);
            color:var(--panel);
            font-weight:600;
            cursor:pointer;
        }
        .logout-btn{background:rgba(255,253,249,.08);color:var(--white);border:1px solid rgba(255,253,249,.16)}
        .hero-grid{grid-template-columns:1.25fr .85fr;align-items:start}
        .hero-copy p{max-width:620px;color:rgba(255,253,249,.74);font-size:15px;line-height:1.75}
        .hero-cards{display:grid;gap:14px}
        .glass{
            background:rgba(255,253,249,.08);
            border:1px solid rgba(255,253,249,.12);
            border-radius:22px;
            padding:18px;
            backdrop-filter:blur(10px);
        }
        .glass h3,.card h3{margin:0 0 8px;font-size:18px}
        .glass p{margin:0;color:rgba(255,253,249,.7);font-size:14px;line-height:1.6}
        .stats{grid-template-columns:repeat(4, minmax(0,1fr));margin:22px 0}
        .stat,.card{
            background:var(--surface);
            border:1px solid var(--line);
            border-radius:var(--radius);
            box-shadow:var(--shadow);
        }
        .stat{padding:22px}
        .stat .mono{font-size:11px;letter-spacing:.1em;text-transform:uppercase;color:var(--muted)}
        .stat strong{display:block;font-size:36px;margin:16px 0 6px}
        .stat span{color:var(--muted);font-size:14px}
        .grid{grid-template-columns:1.15fr .85fr}
        .stack{display:grid;gap:18px}
        .card{padding:22px}
        .section-head{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:18px}
        .section-head p{margin:4px 0 0;color:var(--muted);font-size:14px}
        .badge{
            display:inline-flex;
            align-items:center;
            gap:8px;
            background:var(--accent-soft);
            color:var(--accent);
            padding:8px 12px;
            border-radius:999px;
            font-size:12px;
            font-family:'JetBrains Mono',monospace;
        }
        .course-list,.factor-list,.session-list{display:grid;gap:12px}
        .course-item,.factor-item,.session-item{
            border:1px solid var(--line);
            border-radius:20px;
            padding:16px;
            background:linear-gradient(180deg, rgba(255,255,255,.6), rgba(240,229,212,.45));
        }
        .course-item h4,.factor-item h4,.session-item h4{margin:0 0 8px;font-size:18px}
        .course-item p,.factor-item p,.session-item p{margin:0;color:var(--muted);font-size:14px;line-height:1.6}
        .meta{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-top:14px;flex-wrap:wrap}
        .status{
            display:inline-flex;
            align-items:center;
            gap:8px;
            padding:7px 12px;
            border-radius:999px;
            font-size:12px;
            font-family:'JetBrains Mono',monospace;
        }
        .status.on{background:rgba(47,133,90,.12);color:var(--ok)}
        .status.off{background:rgba(102,117,109,.12);color:var(--muted)}
        .empty{
            padding:24px;
            border:1px dashed var(--line);
            border-radius:20px;
            color:var(--muted);
            background:rgba(255,255,255,.45);
            text-align:center;
        }
        .flash{
            margin:0 0 18px;
            padding:14px 16px;
            border-radius:18px;
            background:#ebfff3;
            color:#19653d;
            border:1px solid rgba(25,101,61,.12);
        }
        @media (max-width: 980px){
            .hero-grid,.grid,.stats{grid-template-columns:1fr 1fr}
            .hero-grid{grid-template-columns:1fr}
        }
        @media (max-width: 680px){
            .topbar,.stats,.grid{grid-template-columns:1fr}
            .wrap{padding:16px 14px 28px}
            .hero,.card,.stat{border-radius:24px}
        }
    </style>
</head>
<body>
@php($user = auth()->user())
<div class="wrap">
    @if (session('status'))
        <div class="flash">{{ session('status') }}</div>
    @endif

    <section class="hero">
        <div class="topbar">
            <div class="brand">
                <small>Secure Workspace</small>
                <h1>{{ $user->name }}, boshqaruv paneliga xush kelibsiz.</h1>
            </div>

            <div class="top-actions">
                <span class="pill">{{ ucfirst($user->getRoleNames()->first() ?? 'foydalanuvchi') }}</span>
                <a href="{{ route('courses.index') }}" class="link-btn">Kurslar</a>
                <a href="{{ route('settings.security') }}" class="link-btn">Xavfsizlik</a>
                <form method="POST" action="{{ url('/logout') }}">
                    @csrf
                    <button type="submit" class="logout-btn">Chiqish</button>
                </form>
            </div>
        </div>

        <div class="hero-grid">
            <div class="hero-copy">
                <p>
                    Hozirgi profilingiz uchun asosiy ko‘rsatkichlar, faol kurslar va yaqindagi sessiyalar shu yerda jamlangan.
                    Auth usullari bir xil oqimga keltirildi: email/parol, SMS OTP, Google, yuz, rasmli parol va kalit so‘z.
                </p>
            </div>

            <div class="hero-cards">
                <div class="glass">
                    <h3>Xavfsizlik darajasi</h3>
                    <p>{{ $stats['security_score'] }}% omil faolligi. Qo‘shimcha faktorlar xavfsizlik sahifasidan boshqariladi.</p>
                </div>
                <div class="glass">
                    <h3>Bugungi faollik</h3>
                    <p>{{ $stats['active_today'] }} ta faol sessiya oxirgi 24 soatda tizimda qayd etilgan.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="stats">
        <article class="stat">
            <div class="mono">Ko‘rinayotgan kurslar</div>
            <strong>{{ $stats['courses_total'] }}</strong>
            <span>Rolingizga mos kurslar soni</span>
        </article>
        <article class="stat">
            <div class="mono">Foydalanuvchilar</div>
            <strong>{{ $stats['users_total'] }}</strong>
            <span>Tizimdagi jami foydalanuvchilar</span>
        </article>
        <article class="stat">
            <div class="mono">Faol omillar</div>
            <strong>{{ $enabledFactors->where('enabled', true)->count() }}/{{ $enabledFactors->count() }}</strong>
            <span>Yoqilgan autentifikatsiya omillari</span>
        </article>
        <article class="stat">
            <div class="mono">Profil emaili</div>
            <strong style="font-size:22px">{{ $user->email }}</strong>
            <span>{{ $user->hasVerifiedEmail() ? 'Tasdiqlangan' : 'Tasdiqlanmagan' }}</span>
        </article>
    </section>

    <section class="grid">
        <div class="stack">
            <article class="card">
                <div class="section-head">
                    <div>
                        <h3>So‘nggi kurslar</h3>
                        <p>Dashboardda qisqa ko‘rinish. To‘liq ro‘yxat kurslar bo‘limida.</p>
                    </div>
                    <a href="{{ route('courses.index') }}" class="badge">ochish</a>
                </div>

                <div class="course-list">
                    @forelse($courses as $course)
                        <div class="course-item">
                            <h4>{{ $course->title }}</h4>
                            <p>{{ \Illuminate\Support\Str::limit($course->description ?: 'Tavsif kiritilmagan.', 140) }}</p>
                            <div class="meta">
                                <span class="status {{ $course->is_active ? 'on' : 'off' }}">
                                    {{ $course->is_active ? 'Faol' : 'Nofaol' }}
                                </span>
                                <span class="mono">{{ $course->teacher?->name ?? 'O‘qituvchi biriktirilmagan' }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="empty">Hozircha ko‘rsatish uchun kurs yo‘q.</div>
                    @endforelse
                </div>
            </article>

            <article class="card">
                <div class="section-head">
                    <div>
                        <h3>Yaqindagi sessiyalar</h3>
                        <p>Sizning so‘nggi kirishlaringiz sessions jadvalidan olinadi.</p>
                    </div>
                </div>

                <div class="session-list">
                    @forelse($recentSessions as $session)
                        <div class="session-item">
                            <h4>{{ $session['ip'] }}</h4>
                            <p>{{ $session['agent'] }}</p>
                            <div class="meta">
                                <span class="mono">{{ $session['last_seen'] }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="empty">Sessiya ma’lumotlari hozircha mavjud emas.</div>
                    @endforelse
                </div>
            </article>
        </div>

        <div class="stack">
            <article class="card">
                <div class="section-head">
                    <div>
                        <h3>Autentifikatsiya omillari</h3>
                        <p>Har bir kirish usuli konfiguratsiyasi shu profil uchun tekshirildi.</p>
                    </div>
                    <a href="{{ route('settings.security') }}" class="badge">sozlash</a>
                </div>

                <div class="factor-list">
                    @foreach($enabledFactors as $factor)
                        <div class="factor-item">
                            <h4>{{ $factor['label'] }}</h4>
                            <p>{{ $factor['meta'] }}</p>
                            <div class="meta">
                                <span class="status {{ $factor['enabled'] ? 'on' : 'off' }}">
                                    {{ $factor['enabled'] ? 'Yoqilgan' : 'O‘chiq' }}
                                </span>
                                <span class="mono">{{ strtoupper($factor['key']) }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </article>

            <article class="card">
                <div class="section-head">
                    <div>
                        <h3>Tezkor amallar</h3>
                        <p>Kundalik boshqaruv uchun asosiy havolalar.</p>
                    </div>
                </div>

                <div class="factor-list">
                    <a href="{{ route('courses.index') }}" class="factor-item">
                        <h4>Kurslarni boshqarish</h4>
                        <p>Mavjud kurslarni ko‘rish, tahrirlash va yangisini qo‘shish.</p>
                    </a>
                    <a href="{{ route('settings.security') }}" class="factor-item">
                        <h4>Xavfsizlik sozlamalari</h4>
                        <p>SMS, yuz, rasmli parol va kalit so‘z omillarini yangilash.</p>
                    </a>
                    @if($user->hasRole('admin'))
                        <a href="{{ route('admin.users.index') }}" class="factor-item">
                            <h4>Foydalanuvchilar paneli</h4>
                            <p>Rol va statuslarni boshqarish uchun admin sahifasi.</p>
                        </a>
                    @endif
                </div>
            </article>
        </div>
    </section>
</div>
</body>
</html>
