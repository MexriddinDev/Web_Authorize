@extends('layouts.app')

@section('title', 'Yangi kurs')
@section('page-title', 'Yangi kurs')
@section('breadcrumb', '// courses / create')

@push('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500&family=Inter:wght@400;500;600;700&display=swap');
    :root{
        --bg:#080c10;--bg-card:#0d1117;--bg-2:#111820;--bg-3:#1a2233;
        --line:rgba(0,212,170,.18);--line-2:rgba(0,212,170,.35);
        --accent:#00d4aa;--accent-d:#00916e;--accent-glow:rgba(0,212,170,.12);
        --red:#f87171;--text:#e2e8f0;--text-2:#64748b;--text-3:#334155;
        --mono:'JetBrains Mono',monospace;--sans:'Inter',sans-serif;--r:8px;
    }
    .form-wrap{max-width:640px;margin:0 auto}
    .form-header{margin-bottom:28px}
    .form-header h1{font-family:var(--sans);font-size:20px;font-weight:700;color:var(--text)}
    .form-header h1 span{color:var(--accent)}
    .form-header p{font-size:11px;color:var(--text-2);font-family:var(--mono);margin-top:3px}

    .form-card{background:var(--bg-card);border:1px solid var(--line);border-radius:10px;overflow:hidden}
    .form-card-header{padding:14px 20px;border-bottom:1px solid var(--line);display:flex;align-items:center;gap:8px}
    .form-card-title{font-size:11px;letter-spacing:.12em;text-transform:uppercase;color:var(--text-3);font-family:var(--mono)}
    .form-card-title::before{content:'// ';color:var(--text-3)}
    .form-card-body{padding:20px}

    .field{margin-bottom:18px}
    .field:last-child{margin-bottom:0}
    .field label{display:block;font-size:10px;letter-spacing:.1em;text-transform:uppercase;color:var(--text-3);margin-bottom:7px;font-family:var(--mono)}
    .field input[type=text],.field textarea,.field select{
        width:100%;padding:10px 13px;
        border:1px solid var(--line);border-radius:var(--r);
        background:var(--bg-2);color:var(--text);font-family:var(--mono);font-size:13px;
        outline:none;transition:border-color .2s,box-shadow .2s;resize:vertical;
    }
    .field input:focus,.field textarea:focus{border-color:var(--accent);box-shadow:0 0 0 3px var(--accent-glow)}
    .field input.err,.field textarea.err{border-color:var(--red)}
    .field input::placeholder,.field textarea::placeholder{color:var(--text-3)}
    .err-msg{font-size:10.5px;color:var(--red);margin-top:5px;font-family:var(--mono)}

    .toggle-wrap{display:flex;align-items:center;gap:12px;padding:12px 14px;background:var(--bg-2);border:1px solid var(--line);border-radius:var(--r);cursor:pointer;transition:border-color .2s}
    .toggle-wrap:hover{border-color:var(--line-2)}
    .toggle-label{font-size:12.5px;font-weight:500;color:var(--text);font-family:var(--sans);flex:1}
    .toggle-sub{font-size:10px;color:var(--text-2);font-family:var(--mono)}
    .toggle{width:40px;height:22px;border-radius:11px;background:var(--bg-3);border:1px solid var(--line);position:relative;transition:background .2s;flex-shrink:0;cursor:pointer}
    .toggle.on{background:var(--accent);border-color:var(--accent)}
    .toggle-dot{position:absolute;top:2px;left:2px;width:16px;height:16px;border-radius:50%;background:#fff;transition:transform .2s}
    .toggle.on .toggle-dot{transform:translateX(18px)}

    .form-actions{display:flex;align-items:center;gap:10px;margin-top:20px}
    .btn{display:inline-flex;align-items:center;gap:6px;padding:9px 18px;border-radius:var(--r);font-size:13px;font-weight:600;cursor:pointer;transition:all .15s;text-decoration:none;border:none;font-family:var(--sans)}
    .btn-primary{background:var(--accent);color:#000;box-shadow:0 0 16px rgba(0,212,170,.25)}
    .btn-primary:hover{background:#00f0c0;transform:translateY(-1px)}
    .btn-outline{background:transparent;color:var(--text-2);border:1px solid var(--line)}
    .btn-outline:hover{border-color:var(--line-2);color:var(--text)}

    .alert-e{display:flex;gap:8px;align-items:flex-start;padding:10px 12px;background:rgba(248,113,113,.08);border:1px solid rgba(248,113,113,.3);border-radius:var(--r);font-size:11.5px;color:var(--red);font-family:var(--mono);margin-bottom:18px}
    .char-count{font-size:9.5px;color:var(--text-3);font-family:var(--mono);text-align:right;margin-top:4px}
</style>
@endpush

@section('content')
<div class="form-wrap">
    <div class="form-header">
        <h1>Yangi <span>kurs</span></h1>
        <p>// yangi kurs qo'shing va talabalar bilan ulashing</p>
    </div>

    @if($errors->any())
        <div class="alert-e" style="margin-bottom:18px">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            {{ $errors->first() }}
        </div>
    @endif

    <div class="form-card">
        <div class="form-card-header">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--accent)" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
            <span class="form-card-title">kurs_ma'lumotlari</span>
        </div>
        <div class="form-card-body">
            <form method="POST" action="{{ route('courses.store') }}" id="create-form">
                @csrf

                <div class="field">
                    <label for="title">Kurs nomi <span style="color:var(--red)">*</span></label>
                    <input id="title" type="text" name="title"
                           value="{{ old('title') }}"
                           placeholder="Masalan: Python dasturlash asoslari"
                           maxlength="255"
                           oninput="updateCount(this,'title-count',255)"
                           required
                           class="{{ $errors->has('title') ? 'err' : '' }}">
                    <div class="char-count"><span id="title-count">{{ strlen(old('title','')) }}</span>/255</div>
                    @error('title') <div class="err-msg">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label for="description">Tavsif</label>
                    <textarea id="description" name="description"
                              rows="5"
                              placeholder="Kurs haqida qisqacha ma'lumot yozing..."
                              maxlength="2000"
                              oninput="updateCount(this,'desc-count',2000)">{{ old('description') }}</textarea>
                    <div class="char-count"><span id="desc-count">{{ strlen(old('description','')) }}</span>/2000</div>
                    @error('description') <div class="err-msg">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label>Holat</label>
                    <div class="toggle-wrap" onclick="toggleActive()">
                        <div>
                            <div class="toggle-label">Kursni faol qilish</div>
                            <div class="toggle-sub">Talabalar aktiv kurslarni ko'ra oladi</div>
                        </div>
                        <div class="toggle {{ old('is_active', '1') == '1' ? 'on' : '' }}" id="toggle-el">
                            <div class="toggle-dot"></div>
                        </div>
                        <input type="hidden" name="is_active" id="is_active" value="{{ old('is_active', '1') }}">
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                        Saqlash
                    </button>
                    <a href="{{ route('courses.index') }}" class="btn btn-outline">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                        Orqaga
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function updateCount(input, countId, max){
        const el=document.getElementById(countId);
        if(el) el.textContent=input.value.length;
    }

    function toggleActive(){
        const toggle=document.getElementById('toggle-el');
        const input=document.getElementById('is_active');
        const isOn=toggle.classList.toggle('on');
        input.value=isOn?'1':'0';
    }
</script>
@endpush
