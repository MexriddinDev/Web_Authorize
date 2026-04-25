{{-- resources/views/auth/challenges/secret.blade.php
     Kalit so'z MFA qadami - foydalanuvchining maxfiy savoliga javob tekshiriladi --}}
<x-guest-layout>
    @push('styles')
        <style>
            @import url('https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@300;400;500;600&family=Syne:wght@400;500;600;700&display=swap');
            *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
            :root{
                --bg:#080c10;--bg-card:#0d1117;--bg-2:#111820;--bg-3:#1a2233;
                --line:rgba(0,200,120,.18);--line-2:rgba(0,200,120,.35);
                --green:#00c878;--green-d:#008c52;--green-glow:rgba(0,200,120,.15);
                --red:#ff4d4d;--text:#e8edf2;--text-2:#7a8fa6;--text-3:#3d5068;
                --mono:'JetBrains Mono',monospace;--sans:'Syne',sans-serif;--r:8px;
            }
            body{font-family:var(--mono);background:var(--bg);color:var(--text);min-height:100vh}
            .shell{min-height:100vh;display:grid;place-items:center;padding:20px;position:relative;overflow:hidden}
            .shell::before{content:'';position:fixed;inset:0;z-index:0;background-image:linear-gradient(rgba(0,200,120,.04) 1px,transparent 1px),linear-gradient(90deg,rgba(0,200,120,.04) 1px,transparent 1px);background-size:40px 40px;animation:gridScroll 20s linear infinite}
            @keyframes gridScroll{to{background-position:40px 40px}}
            .shell::after{content:'';position:fixed;inset:0;z-index:0;background:radial-gradient(ellipse 60% 50% at 50% 0%,rgba(0,200,120,.07) 0%,transparent 70%)}
            .card{position:relative;z-index:1;width:100%;max-width:420px;background:var(--bg-card);border:1px solid var(--line);border-radius:12px;padding:36px 32px 28px;box-shadow:0 0 60px rgba(0,200,120,.06)}
            .card::before{content:'';position:absolute;top:0;left:0;right:0;height:2px;background:linear-gradient(90deg,transparent,var(--green),transparent);border-radius:12px 12px 0 0;animation:scan 3s ease-in-out infinite}
            @keyframes scan{0%,100%{opacity:.4}50%{opacity:1}}
            .sys-tag{font-size:10px;letter-spacing:.15em;text-transform:uppercase;color:var(--green);margin-bottom:4px;display:flex;align-items:center;gap:6px}
            .sys-tag::before{content:'//';color:var(--text-3)}
            .blink{animation:blink .8s step-end infinite}
            @keyframes blink{0%,100%{opacity:1}50%{opacity:0}}
            .step-tag{font-size:9px;letter-spacing:.18em;text-transform:uppercase;color:var(--text-3);margin-bottom:8px}
            .step-title{font-family:var(--sans);font-size:22px;font-weight:700;color:var(--text);margin-bottom:4px;line-height:1.2}
            .step-title span{color:var(--green)}
            .step-sub{font-size:12px;color:var(--text-2);line-height:1.7;margin-bottom:24px}
            .alert{padding:10px 12px;border-radius:var(--r);font-size:11.5px;margin-bottom:14px;display:flex;gap:8px;align-items:flex-start;border:1px solid;font-family:var(--mono)}
            .alert-e{background:rgba(255,77,77,.08);color:#ff8080;border-color:rgba(255,77,77,.3)}
            .question-box{background:var(--bg-2);border:1px solid var(--line);border-radius:var(--r);padding:14px 16px;margin-bottom:20px}
            .question-label{font-size:9px;letter-spacing:.15em;text-transform:uppercase;color:var(--text-3);margin-bottom:6px}
            .question-text{font-size:13px;color:var(--text);font-family:var(--sans);font-weight:500;line-height:1.5}
            .field{margin-bottom:14px}
            .field label{font-size:10px;letter-spacing:.1em;text-transform:uppercase;color:var(--text-3);margin-bottom:6px;display:block}
            .pw-wrap{position:relative}
            .pw-wrap input{padding-right:42px!important}
            .field input[type=text],.field input[type=password]{width:100%;height:42px;padding:0 12px;border:1px solid var(--line);border-radius:var(--r);background:var(--bg-2);font-family:var(--mono);font-size:13px;color:var(--text);outline:none;transition:border-color .2s,box-shadow .2s}
            .field input:focus{border-color:var(--green);box-shadow:0 0 0 3px var(--green-glow)}
            .field input.err{border-color:var(--red)}
            .err-msg{display:block;font-size:10.5px;color:var(--red);margin-top:4px}
            .eye{position:absolute;right:11px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--text-3);padding:0;line-height:0;transition:color .15s}
            .eye:hover{color:var(--green)}
            .btn{width:100%;height:44px;border:none;border-radius:var(--r);font-family:var(--sans);font-size:13px;font-weight:600;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;transition:all .18s ease;letter-spacing:.03em}
            .btn-primary{background:var(--green);color:#000;box-shadow:0 0 20px rgba(0,200,120,.3)}
            .btn-primary:hover{background:#00e08a;transform:translateY(-1px)}
            .btn-ghost{background:transparent;color:var(--text-3);border:1px solid var(--line);margin-top:8px}
            .btn-ghost:hover{color:var(--red);border-color:rgba(255,77,77,.3)}
            .sec-badge{display:flex;align-items:center;justify-content:center;gap:6px;font-size:9px;letter-spacing:.12em;text-transform:uppercase;color:var(--text-3);margin-top:16px}
            .mfa-steps{display:flex;gap:8px;margin-bottom:24px}
            .mfa-step{flex:1;height:3px;border-radius:2px;background:var(--bg-3)}
            .mfa-step.done{background:var(--green-d)}
            .mfa-step.active{background:var(--green);box-shadow:0 0 8px var(--green-glow)}
        </style>
    @endpush

    <div class="shell">
        <div class="card">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:20px">
                <div>
                    <div class="sys-tag">MFA Challenge <span class="blink">_</span></div>
                    <div style="font-size:10px;color:var(--text-3);font-family:var(--mono)">SECRET_Q // kalit_soz</div>
                </div>
            </div>

            @php
                $pending = session('mfa.pending',[]);
                $passed = session('mfa.passed',[]);
                $user = App\Models\User::find(session('mfa.user_id'));
                $factor = $user?->securityFactor;
                $questionMap = [
                    'pet'     => 'Birinchi uy hayvoniningiz nomi?',
                    'school'  => 'Birinchi maktabingiz nomi?',
                    'city'    => 'Tug\'ilgan shahringiz?',
                    'mother'  => 'Onangizning qiz familiyasi?',
                    'teacher' => 'Sevimli o\'qituvchingiz ismi?',
                    'custom'  => $factor?->secret_question_custom ?? 'Maxfiy savol',
                ];
                $questionText = $questionMap[$factor?->secret_question ?? ''] ?? ($factor?->secret_question ?? 'Maxfiy savol');
            @endphp

            <div class="mfa-steps">
                @foreach($pending as $f)
                    <div class="mfa-step {{ in_array($f,$passed)?'done':($f==='secret'&&!in_array($f,$passed)?'active':'') }}"></div>
                @endforeach
            </div>

            <div class="step-tag">// secret_question_verify</div>
            <h2 class="step-title">Kalit <span>so'z</span></h2>
            <p class="step-sub">Ro'yxatdan o'tishda belgilagan savolingizga javob bering</p>

            @error('secret_answer')
            <div class="alert alert-e">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                {{ $message }}
            </div>
            @enderror

            <div class="question-box">
                <div class="question-label">// savol</div>
                <div class="question-text">{{ $questionText }}</div>
            </div>

            <form method="POST" action="{{ route('mfa.secret.verify') }}">
                @csrf
                <div class="field">
                    <label for="sec-ans">Javobingiz</label>
                    <div class="pw-wrap">
                        <input id="sec-ans" type="password" name="secret_answer"
                               required autofocus placeholder="Javobingizni kiriting..."
                               autocomplete="off"
                               class="{{ $errors->has('secret_answer') ? 'err' : '' }}">
                        <button type="button" class="eye" onclick="toggle()">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                    <div style="font-size:10px;color:var(--text-3);margin-top:4px">// katta-kichik harf farqlanmaydi</div>
                </div>

                <button type="submit" class="btn btn-primary">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                    Tasdiqlash
                </button>
            </form>

            <form method="POST" action="{{ route('mfa.abort') }}">
                @csrf
                <button type="submit" class="btn btn-ghost">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg>
                    Bekor qilish
                </button>
            </form>

            <div class="sec-badge">
                <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                256-bit AES &bull; TLS 1.3 &bull; CSRF Protected
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function toggle(){const i=document.getElementById('sec-ans');if(i)i.type=i.type==='password'?'text':'password'}
        </script>
    @endpush
</x-guest-layout>
