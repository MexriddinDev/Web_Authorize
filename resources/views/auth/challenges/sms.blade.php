{{-- resources/views/auth/challenges/sms.blade.php --}}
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
            .shell::before{content:'';position:fixed;inset:0;z-index:0;
                background-image:linear-gradient(rgba(0,200,120,.04) 1px,transparent 1px),linear-gradient(90deg,rgba(0,200,120,.04) 1px,transparent 1px);
                background-size:40px 40px;animation:gridScroll 20s linear infinite}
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
            .alert-s{background:rgba(0,200,120,.08);color:var(--green);border-color:rgba(0,200,120,.3)}
            .test-otp{border:1px solid rgba(0,200,120,.3);border-radius:var(--r);background:rgba(0,200,120,.05);padding:10px 12px;margin-bottom:14px;text-align:center}
            .test-otp .label{font-size:9px;letter-spacing:.15em;text-transform:uppercase;color:var(--text-3);margin-bottom:4px}
            .test-otp .code{font-size:28px;font-weight:600;color:var(--green);letter-spacing:6px}
            .otp-row{display:flex;gap:7px;justify-content:center;margin-bottom:14px}
            .otp-row input{width:44px;height:52px;border-radius:var(--r);border:1px solid var(--line);background:var(--bg-2);font-size:22px;font-weight:600;text-align:center;font-family:var(--mono);color:var(--green);outline:none;padding:0;transition:border-color .2s,box-shadow .2s}
            .otp-row input:focus{border-color:var(--green);box-shadow:0 0 0 3px var(--green-glow)}
            .otp-row input.filled{border-color:var(--green-d);background:var(--bg-3)}
            .otp-meta{text-align:center;font-size:11px;color:var(--text-3);margin-bottom:16px;font-family:var(--mono)}
            .otp-meta button{background:none;border:none;font-family:var(--mono);font-size:11px;color:var(--green);cursor:pointer}
            .otp-meta button:hover{text-decoration:underline}
            .btn{width:100%;height:44px;border:none;border-radius:var(--r);font-family:var(--sans);font-size:13px;font-weight:600;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;transition:all .18s ease;text-decoration:none;letter-spacing:.03em;position:relative;overflow:hidden}
            .btn-primary{background:var(--green);color:#000;box-shadow:0 0 20px rgba(0,200,120,.3)}
            .btn-primary:hover{background:#00e08a;transform:translateY(-1px)}
            .btn-primary:disabled{background:var(--bg-3);color:var(--text-3);box-shadow:none;cursor:not-allowed}
            .btn-ghost{background:transparent;color:var(--text-3);border:1px solid var(--line);margin-top:8px}
            .btn-ghost:hover{color:var(--red);border-color:rgba(255,77,77,.3)}
            .sec-badge{display:flex;align-items:center;justify-content:center;gap:6px;font-size:9px;letter-spacing:.12em;text-transform:uppercase;color:var(--text-3);margin-top:16px}
            .sec-badge svg{color:var(--green-d)}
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
                    <div style="font-size:10px;color:var(--text-3);font-family:var(--mono)">OTP_AUTH // step 1</div>
                </div>
                <div style="font-size:10px;color:var(--text-3);font-family:var(--mono);text-align:right">
                    {{ auth()->user()?->email ?? session('mfa.user_id') }}
                </div>
            </div>

            {{-- MFA progress --}}
            <div class="mfa-steps">
                @php $pending = session('mfa.pending',[]); $passed = session('mfa.passed',[]); @endphp
                @foreach($pending as $f)
                    <div class="mfa-step {{ in_array($f,$passed)?'done':($f==='sms'?'active':'') }}"></div>
                @endforeach
            </div>

            <div class="step-tag">// otp_verify</div>
            <h2 class="step-title">SMS <span>kodi</span></h2>
            <p class="step-sub">Telefon raqamingizga 6 xonali tasdiqlash kodi yuborildi</p>

            @error('code')
            <div class="alert alert-e">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                {{ $message }}
            </div>
            @enderror

            @if(session('status'))
                <div class="alert alert-s">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0"><polyline points="20 6 9 17 4 12"/></svg>
                    {{ session('status') }}
                </div>
            @endif

            @if(config('app.debug') && session('fake_otp'))
                <div class="test-otp">
                    <div class="label">// debug_mode // test kodi</div>
                    <div class="code">{{ session('fake_otp') }}</div>
                </div>
            @endif

            <form method="POST" action="{{ route('mfa.sms.verify') }}" id="otp-form">
                @csrf
                <input type="hidden" name="code" id="otp-val">

                <div class="otp-row">
                    @for($i=0;$i<6;$i++)
                        <input type="text" inputmode="numeric" maxlength="1" pattern="[0-9]" class="oc" autocomplete="one-time-code">
                    @endfor
                </div>

                <div class="otp-meta">
                    TTL: <span id="otc">02:00</span> &nbsp;|&nbsp;
                    <form method="POST" action="{{ route('mfa.sms.resend') }}" style="display:inline">
                        @csrf
                        <button type="submit">Qayta yuborish</button>
                    </form>
                </div>

                <button type="submit" class="btn btn-primary" id="otp-btn" disabled>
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
            (function(){
                const cells=[...document.querySelectorAll('.oc')];
                cells.forEach((c,i)=>{
                    c.addEventListener('input',e=>{
                        const v=e.target.value.replace(/\D/g,'');
                        e.target.value=v.slice(-1);
                        if(v&&i<5)cells[i+1].focus();
                        c.classList.toggle('filled',!!v);
                        sync();
                    });
                    c.addEventListener('keydown',e=>{
                        if(e.key==='Backspace'&&!c.value&&i>0){cells[i-1].focus();cells[i-1].classList.remove('filled')}
                    });
                    c.addEventListener('paste',e=>{
                        e.preventDefault();
                        const p=(e.clipboardData||window.clipboardData).getData('text').replace(/\D/g,'');
                        [...p.slice(0,6)].forEach((ch,j)=>{if(cells[i+j]){cells[i+j].value=ch;cells[i+j].classList.add('filled')}});
                        sync();
                        cells[Math.min(i+p.length,5)].focus();
                    });
                });
                function sync(){
                    const code=cells.map(c=>c.value).join('');
                    document.getElementById('otp-val').value=code;
                    document.getElementById('otp-btn').disabled=code.length<6;
                    if(code.length===6)setTimeout(()=>document.getElementById('otp-form').submit(),150);
                }
                let s=120;
                const el=document.getElementById('otc');
                const t=setInterval(()=>{
                    s--;
                    el.textContent=`${String(Math.floor(s/60)).padStart(2,'0')}:${String(s%60).padStart(2,'0')}`;
                    if(s<=0)clearInterval(t);
                },1000);
            })();
        </script>
    @endpush
</x-guest-layout>
