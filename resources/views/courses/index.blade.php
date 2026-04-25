@extends('layouts.app')

@section('title', 'Kurslar')
@section('page-title', 'Kurslar')
@section('breadcrumb', '// courses / list')

@push('styles')
<style>
    :root{
        --bg:#080c10;--bg-card:#0d1117;--bg-2:#111820;--bg-3:#1a2233;
        --line:rgba(0,212,170,.18);--line-2:rgba(0,212,170,.35);
        --accent:#00d4aa;--accent-d:#00916e;--accent-glow:rgba(0,212,170,.12);
        --red:#f87171;--text:#e2e8f0;--text-2:#64748b;--text-3:#334155;
        --mono:'JetBrains Mono',monospace;--sans:'Inter',sans-serif;--r:8px;
    }
    @import url('https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500&family=Inter:wght@400;500;600;700&display=swap');

    .page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:24px}
    .page-h{font-family:var(--sans);font-size:20px;font-weight:700;color:var(--text)}
    .page-h span{color:var(--accent)}
    .page-sub{font-size:11px;color:var(--text-2);font-family:var(--mono);margin-top:2px}

    .btn{display:inline-flex;align-items:center;gap:6px;padding:8px 16px;border-radius:var(--r);font-size:12.5px;font-weight:600;cursor:pointer;transition:all .15s;text-decoration:none;border:none;font-family:var(--sans)}
    .btn-primary{background:var(--accent);color:#000;box-shadow:0 0 16px rgba(0,212,170,.25)}
    .btn-primary:hover{background:#00f0c0;transform:translateY(-1px)}
    .btn-sm{padding:5px 11px;font-size:11px}
    .btn-outline{background:transparent;color:var(--text-2);border:1px solid var(--line)}
    .btn-outline:hover{border-color:var(--line-2);color:var(--text)}
    .btn-danger{background:transparent;color:var(--red);border:1px solid rgba(248,113,113,.3)}
    .btn-danger:hover{background:rgba(248,113,113,.08)}

    .courses-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:16px}
    .course-card{
        background:var(--bg-card);border:1px solid var(--line);border-radius:10px;
        padding:20px;transition:border-color .2s,box-shadow .2s;position:relative;overflow:hidden;
    }
    .course-card::before{content:'';position:absolute;top:0;left:0;right:0;height:2px;background:linear-gradient(90deg,var(--accent),transparent);opacity:0;transition:opacity .2s}
    .course-card:hover{border-color:var(--line-2);box-shadow:0 0 20px var(--accent-glow)}
    .course-card:hover::before{opacity:1}

    .course-num{font-size:9px;letter-spacing:.15em;text-transform:uppercase;color:var(--text-3);font-family:var(--mono);margin-bottom:10px}
    .course-title{font-size:15px;font-weight:600;color:var(--text);margin-bottom:6px;line-height:1.3}
    .course-desc{font-size:12px;color:var(--text-2);line-height:1.6;margin-bottom:14px;min-height:38px}

    .course-meta{display:flex;align-items:center;gap:8px;margin-bottom:14px;flex-wrap:wrap}
    .badge{display:inline-flex;align-items:center;gap:4px;padding:3px 9px;border-radius:4px;font-size:9.5px;font-weight:500;font-family:var(--mono)}
    .badge-green{background:rgba(0,212,170,.1);color:var(--accent);border:1px solid rgba(0,212,170,.2)}
    .badge-gray{background:var(--bg-2);color:var(--text-3);border:1px solid var(--line)}
    .badge-dot{width:5px;height:5px;border-radius:50%;background:currentColor}

    .course-teacher{font-size:10.5px;color:var(--text-3);font-family:var(--mono);display:flex;align-items:center;gap:5px}
    .course-teacher svg{width:11px;height:11px;flex-shrink:0}

    .course-actions{display:flex;gap:6px;padding-top:14px;border-top:1px solid var(--line)}

    .empty-state{
        background:var(--bg-card);border:1px dashed var(--line);border-radius:10px;
        padding:48px 24px;text-align:center;
    }
    .empty-icon{width:48px;height:48px;border-radius:50%;background:var(--bg-2);border:1px solid var(--line);display:flex;align-items:center;justify-content:center;margin:0 auto 16px}
    .empty-title{font-size:15px;font-weight:600;color:var(--text);margin-bottom:6px}
    .empty-sub{font-size:12px;color:var(--text-2);margin-bottom:20px}

    .filter-bar{display:flex;align-items:center;gap:8px;margin-bottom:20px;flex-wrap:wrap}
    .search-wrap{position:relative;flex:1;max-width:280px}
    .search-wrap input{
        width:100%;height:36px;padding:0 10px 0 34px;
        border:1px solid var(--line);border-radius:var(--r);
        background:var(--bg-2);color:var(--text);font-family:var(--mono);font-size:12px;outline:none;
        transition:border-color .2s;
    }
    .search-wrap input:focus{border-color:var(--accent)}
    .search-wrap input::placeholder{color:var(--text-3)}
    .search-icon{position:absolute;left:10px;top:50%;transform:translateY(-50%);color:var(--text-3);pointer-events:none}

    .count-badge{font-size:10px;color:var(--text-3);font-family:var(--mono);margin-left:auto}

    .pagination-wrap{margin-top:24px;display:flex;justify-content:center}
</style>
@endpush

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-h">Kurs<span>lar</span></h1>
        <p class="page-sub">// jami {{ $courses->total() }} ta kurs</p>
    </div>
    @can('create', App\Models\Course::class)
        <a href="{{ route('courses.create') }}" class="btn btn-primary">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Yangi kurs
        </a>
    @endcan
</div>

@if(session('status'))
    <div style="display:flex;align-items:center;gap:8px;padding:10px 14px;background:rgba(0,212,170,.08);border:1px solid rgba(0,212,170,.25);border-radius:var(--r);font-size:11.5px;color:var(--accent);margin-bottom:16px;font-family:var(--mono)">
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
        {{ session('status') }}
    </div>
@endif

@if($courses->isEmpty())
    <div class="empty-state">
        <div class="empty-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="var(--text-3)" stroke-width="1.5"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
        </div>
        <div class="empty-title">Hech qanday kurs topilmadi</div>
        <div class="empty-sub">Yangi kurs qo'shish uchun tugmani bosing</div>
        @can('create', App\Models\Course::class)
            <a href="{{ route('courses.create') }}" class="btn btn-primary">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Birinchi kursni qo'shing
            </a>
        @endcan
    </div>
@else
    <div class="courses-grid">
        @foreach($courses as $index => $course)
            <div class="course-card">
                <div class="course-num">// COURSE_{{ str_pad($index + 1, 3, '0', STR_PAD_LEFT) }}</div>
                <h3 class="course-title">{{ $course->title }}</h3>
                <p class="course-desc">{{ Str::limit($course->description ?? 'Tavsif kiritilmagan', 80) }}</p>

                <div class="course-meta">
                    <span class="badge {{ $course->is_active ? 'badge-green' : 'badge-gray' }}">
                        <span class="badge-dot"></span>
                        {{ $course->is_active ? 'Aktiv' : 'Nofaol' }}
                    </span>
                    <span class="badge badge-gray">{{ $course->created_at->format('d.m.Y') }}</span>
                </div>

                <div class="course-teacher">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    {{ $course->teacher?->name ?? 'Noma\'lum' }}
                </div>

                @canany(['update', 'delete'], $course)
                    <div class="course-actions">
                        @can('update', $course)
                            <a href="{{ route('courses.edit', $course) }}" class="btn btn-sm btn-outline">
                                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                Tahrirlash
                            </a>
                        @endcan
                        @can('delete', $course)
                            <form method="POST" action="{{ route('courses.destroy', $course) }}" onsubmit="return confirm('Kursni o\'chirishni tasdiqlaysizmi?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6M14 11v6"/></svg>
                                    O'chirish
                                </button>
                            </form>
                        @endcan
                    </div>
                @endcanany
            </div>
        @endforeach
    </div>

    @if($courses->hasPages())
        <div class="pagination-wrap">
            {{ $courses->links() }}
        </div>
    @endif
@endif
@endsection
