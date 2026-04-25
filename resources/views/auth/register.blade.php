{{--
    resources/views/auth/register.blade.php
    6 ta usul: Email/Parol | SMS | Google OAuth | Yuz | Rasmli parol | Kalit so'z
    Parol qoidasi: 2 katta + 2 kichik + 1 belgi + 1 raqam + min 10 ta
--}}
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
            .card>*{position:relative;z-index:1}
            .sys-tag{font-size:10px;letter-spacing:.15em;text-transform:uppercase;color:var(--green);margin-bottom:4px;display:flex;align-items:center;gap:6px}
            .sys-tag::before{content:'//';color:var(--text-3)}
            .blink{animation:blink .8s step-end infinite}
            @keyframes blink{0%,100%{opacity:1}50%{opacity:0}}
            .progress{display:flex;gap:4px;justify-content:flex-end;margin-bottom:28px;align-items:center}
            .dot{width:4px;height:4px;border-radius:50%;background:var(--text-3);transition:all .3s ease}
            .dot.active{background:var(--green);width:20px;border-radius:2px;box-shadow:0 0 8px var(--green)}
            .dot.done{background:var(--green-d)}
            .step{display:none}
            .step.visible{display:block;animation:stepIn .25s ease both}
            @keyframes stepIn{from{opacity:0;transform:translateY(8px)}to{opacity:1;transform:translateY(0)}}
            .step-tag{font-size:9px;letter-spacing:.18em;text-transform:uppercase;color:var(--text-3);margin-bottom:8px}
            .step-title{font-family:var(--sans);font-size:22px;font-weight:700;color:var(--text);margin-bottom:4px;line-height:1.2}
            .step-title span{color:var(--green)}
            .step-sub{font-size:12px;color:var(--text-2);line-height:1.7;margin-bottom:24px}
            .methods{display:flex;flex-direction:column;gap:6px;margin-bottom:4px}
            .method{display:flex;align-items:center;gap:12px;padding:12px 14px;width:100%;border:1px solid var(--line);border-radius:var(--r);background:var(--bg-2);cursor:pointer;text-align:left;font-family:var(--mono);transition:all .18s ease;position:relative;overflow:hidden}
            .method::after{content:'';position:absolute;inset:0;background:linear-gradient(90deg,var(--green-glow),transparent);opacity:0;transition:opacity .2s}
            .method:hover{border-color:var(--line-2);background:var(--bg-3)}
            .method:hover::after{opacity:1}
            .method:active{transform:scale(.99)}
            .m-icon{width:32px;height:32px;border-radius:6px;flex-shrink:0;background:var(--bg-3);border:1px solid var(--line);display:grid;place-items:center;font-size:14px;transition:border-color .18s}
            .method:hover .m-icon{border-color:var(--green)}
            .m-text strong{display:block;font-size:12.5px;font-weight:500;color:var(--text);font-family:var(--sans)}
            .m-text span{font-size:10.5px;color:var(--text-2)}
            .m-code{margin-left:auto;flex-shrink:0;font-size:9px;color:var(--text-3);letter-spacing:.05em}
            .method:hover .m-code{color:var(--green)}
            .back{display:inline-flex;align-items:center;gap:5px;background:none;border:none;cursor:pointer;font-family:var(--mono);font-size:10px;letter-spacing:.08em;text-transform:uppercase;color:var(--text-3);padding:0;margin-bottom:20px;transition:color .15s}
            .back:hover{color:var(--green)}
            .back svg{transition:transform .15s}
            .back:hover svg{transform:translateX(-2px)}
            .field{margin-bottom:14px}
            .field label{display:flex;justify-content:space-between;align-items:center;font-size:10px;letter-spacing:.1em;text-transform:uppercase;color:var(--text-3);margin-bottom:6px}
            .field label a{text-transform:none;letter-spacing:0;font-size:11px;color:var(--green);text-decoration:none}
            .field input[type=email],.field input[type=password],.field input[type=text],.field input[type=tel]{width:100%;height:42px;padding:0 12px;border:1px solid var(--line);border-radius:var(--r);background:var(--bg-2);font-family:var(--mono);font-size:13px;color:var(--text);outline:none;transition:border-color .2s,box-shadow .2s}
            .field input:focus{border-color:var(--green);box-shadow:0 0 0 3px var(--green-glow)}
            .field input.err{border-color:var(--red)}
            .err-msg{display:block;font-size:10.5px;color:var(--red);margin-top:4px}
            .field select{width:100%;height:42px;padding:0 12px;border:1px solid var(--line);border-radius:var(--r);background:var(--bg-2);font-family:var(--mono);font-size:12px;color:var(--text);outline:none;transition:border-color .2s;appearance:none;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='7' viewBox='0 0 10 7'%3E%3Cpath d='M1 1l4 4 4-4' stroke='%233d5068' stroke-width='1.5' fill='none'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 12px center;padding-right:36px}
            .field select:focus{border-color:var(--green);box-shadow:0 0 0 3px var(--green-glow)}
            .pw-wrap{position:relative}
            .pw-wrap input{padding-right:42px}
            .eye{position:absolute;right:11px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--text-3);padding:0;line-height:0;transition:color .15s}
            .eye:hover{color:var(--green)}

            /* Strength bar */
            .strength-bar{display:flex;gap:3px;margin-top:6px;height:3px}
            .strength-bar span{flex:1;border-radius:2px;background:var(--bg-3);transition:background .3s}
            .strength-bar[data-level="1"] span:nth-child(1){background:var(--red)}
            .strength-bar[data-level="2"] span:nth-child(-n+2){background:#f97316}
            .strength-bar[data-level="3"] span:nth-child(-n+3){background:#facc15}
            .strength-bar[data-level="4"] span{background:var(--green)}

            /* Requirements */
            .pw-reqs{background:var(--bg-3);border:1px solid var(--line);border-radius:var(--r);padding:10px 12px;margin-top:8px;display:none}
            .pw-reqs.show{display:block}
            .req{display:flex;align-items:center;gap:6px;font-size:10.5px;color:var(--text-3);margin-bottom:4px}
            .req:last-child{margin-bottom:0}
            .req .dot-r{width:5px;height:5px;border-radius:50%;background:var(--text-3);flex-shrink:0;transition:background .2s}
            .req.met{color:var(--green)}
            .req.met .dot-r{background:var(--green)}

            .sep{display:flex;align-items:center;gap:10px;margin:16px 0;font-size:9px;letter-spacing:.15em;text-transform:uppercase;color:var(--text-3)}
            .sep::before,.sep::after{content:'';flex:1;height:1px;background:var(--line)}
            .btn{width:100%;height:44px;border:none;border-radius:var(--r);font-family:var(--sans);font-size:13px;font-weight:600;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;transition:all .18s ease;text-decoration:none;letter-spacing:.03em;position:relative;overflow:hidden}
            .btn::after{content:'';position:absolute;inset:0;background:linear-gradient(135deg,rgba(255,255,255,.05),transparent);pointer-events:none}
            .btn-primary{background:var(--green);color:#000;box-shadow:0 0 20px rgba(0,200,120,.3)}
            .btn-primary:hover{background:#00e08a;box-shadow:0 0 30px rgba(0,200,120,.4);transform:translateY(-1px)}
            .btn-primary:active{transform:scale(.98) translateY(0)}
            .btn-primary:disabled{background:var(--bg-3);color:var(--text-3);box-shadow:none;cursor:not-allowed}
            .btn-outline{background:transparent;color:var(--text);border:1px solid var(--line)}
            .btn-outline:hover{border-color:var(--line-2);background:var(--bg-2)}
            .btn-google{background:var(--bg-2);color:var(--text);border:1px solid var(--line)}
            .btn-google:hover{border-color:rgba(66,133,244,.5);background:var(--bg-3)}
            .chk{display:flex;align-items:center;gap:8px;font-size:11px;color:var(--text-2);cursor:pointer;margin-bottom:16px}
            .chk input{width:14px;height:14px;accent-color:var(--green);cursor:pointer}
            .alert{padding:10px 12px;border-radius:var(--r);font-size:11.5px;margin-bottom:14px;display:flex;gap:8px;align-items:flex-start;border:1px solid}
            .alert-e{background:rgba(255,77,77,.08);color:#ff8080;border-color:rgba(255,77,77,.3)}
            .alert-s{background:rgba(0,200,120,.08);color:var(--green);border-color:rgba(0,200,120,.3)}
            .face-box{border:1px dashed var(--line);border-radius:var(--r);background:var(--bg-2);padding:16px;text-align:center;margin-bottom:14px;min-height:140px;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:8px;position:relative;overflow:hidden;transition:border-color .3s}
            .face-box.scanning{border-style:solid;border-color:var(--green);box-shadow:0 0 20px var(--green-glow)}
            .face-box video{width:100%;border-radius:6px;object-fit:cover;display:none;max-height:160px}
            .face-ring{position:absolute;width:90px;height:110px;border:2px solid var(--green);border-radius:50% 50% 45% 45%;opacity:0;pointer-events:none;transition:opacity .4s;animation:facePulse 2s ease-in-out infinite}
            @keyframes facePulse{0%,100%{box-shadow:0 0 0 0 rgba(0,200,120,.4)}50%{box-shadow:0 0 0 12px rgba(0,200,120,0)}}
            .face-box.scanning .face-ring{opacity:1}
            .face-idle{color:var(--text-3)}
            .face-idle p{font-size:11px;margin-top:6px;color:var(--text-3);line-height:1.6}
            .face-st{font-size:11px;color:var(--green);font-weight:500;min-height:16px;letter-spacing:.05em}
            .graph-box{position:relative;border:1px solid var(--line);border-radius:var(--r);overflow:hidden;background:var(--bg-2);margin-bottom:12px}
            .graph-box img{display:block;width:100%;height:auto;cursor:crosshair;user-select:none}
            .graph-box canvas{position:absolute;inset:0;width:100%;height:100%;pointer-events:none}
            .graph-meta{font-size:10px;color:var(--text-3);line-height:1.6;text-align:center;margin-bottom:12px}
            .foot{text-align:center;font-size:11px;color:var(--text-3);margin-top:20px}
            .foot a{color:var(--green);text-decoration:none}
            .foot a:hover{text-decoration:underline}
            .sec-badge{display:flex;align-items:center;justify-content:center;gap:6px;font-size:9px;letter-spacing:.12em;text-transform:uppercase;color:var(--text-3);margin-top:16px}
            .sec-badge svg{color:var(--green-d)}
            @media(max-width:440px){.card{padding:24px 16px 20px;border-radius:10px}}
        </style>
    @endpush

    <div class="shell">
        <div class="card">

            <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:28px">
                <div>
                    <div class="sys-tag">SecureAuth <span class="blink">_</span></div>
                    <div style="font-size:10px;color:var(--text-3);font-family:var(--mono)">v2.4.1 // register</div>
                </div>
                <div class="progress">
                    <div class="dot active" id="d0"></div>
                    <div class="dot" id="d1"></div>
                    <div class="dot" id="d2"></div>
                </div>
            </div>

            {{-- ═══ STEP 0: Usul tanlash ═══ --}}
            <div class="step visible" id="s0">
                <div class="step-tag">// register_method</div>
                <h1 class="step-title">Hisob <span>yaratish</span></h1>
                <p class="step-sub">Ro'yxatdan o'tish usulini tanlang</p>

                <div class="methods">
                    <button class="method" onclick="go('std')">
        <span class="m-icon">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
        </span>
                        <span class="m-text">
          <strong>Email va parol</strong>
          <span>Standart ro'yxatdan o'tish</span>
        </span>
                        <span class="m-code">PWD_REG</span>
                    </button>

                    <button class="method" onclick="go('google')">
        <span class="m-icon">
          <svg width="14" height="14" viewBox="0 0 24 24"><path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/><path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/><path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/><path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/></svg>
        </span>
                        <span class="m-text">
          <strong>Google OAuth</strong>
          <span>Bir bosish bilan</span>
        </span>
                        <span class="m-code">OAUTH2</span>
                    </button>

                    <button class="method" onclick="go('sms-reg')">
        <span class="m-icon">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.4A2 2 0 0 1 3.6 1h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L7.91 8.6a16 16 0 0 0 5.49 5.49l.94-.94a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 21 16.92z"/></svg>
        </span>
                        <span class="m-text">
          <strong>SMS omili</strong>
          <span>Telefon raqam bilan himoya</span>
        </span>
                        <span class="m-code">SMS_2FA</span>
                    </button>

                    <button class="method" onclick="go('face-reg')">
        <span class="m-icon">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 9h.01M15 9h.01M8 13s1 2 4 2 4-2 4-2M3 7V5a2 2 0 0 1 2-2h2M17 3h2a2 2 0 0 1 2 2v2M21 17v2a2 2 0 0 1-2 2h-2M7 21H5a2 2 0 0 1-2-2v-2"/></svg>
        </span>
                        <span class="m-text">
          <strong>Parol + Yuz omili</strong>
          <span>Ro'yxat + biometrik darhol</span>
        </span>
                        <span class="m-code">BIOMETRIC</span>
                    </button>

                    <button class="method" onclick="go('gr')">
        <span class="m-icon">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><circle cx="15.5" cy="8.5" r="1.5"/><circle cx="15.5" cy="15.5" r="1.5"/></svg>
        </span>
                        <span class="m-text">
          <strong>Rasmli parol</strong>
          <span>Vizual maydon bilan kirish</span>
        </span>
                        <span class="m-code">GRAPHICAL</span>
                    </button>

                    <button class="method" onclick="go('secret')">
        <span class="m-icon">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
        </span>
                        <span class="m-text">
          <strong>Parol + Kalit so'z</strong>
          <span>Maxfiy savol bilan</span>
        </span>
                        <span class="m-code">SECRET_Q</span>
                    </button>
                </div>

                <div class="foot">Hisobingiz bormi? <a href="{{ route('signin') }}">Tizimga kirish</a></div>
            </div>

            {{-- ═══ Standart ═══ --}}
            <div class="step" id="s-std">
                <button class="back" onclick="back()"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg> ORQAGA</button>
                <div class="step-tag">// pwd_register</div>
                <h2 class="step-title">Hisob <span>yaratish</span></h2>
                <p class="step-sub">Ma'lumotlaringizni kiriting. Parol kuchli bo'lishi shart.</p>

                @if($errors->any() && old('_src')==='std')
                    <div class="alert alert-e"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <input type="hidden" name="_src" value="std">
                    <div class="field">
                        <label for="st-n">Ism familiya</label>
                        <input id="st-n" type="text" name="name" value="{{ old('name') }}" required autofocus placeholder="Asilbek Yusupov" class="{{ $errors->has('name')?'err':'' }}">
                        @error('name') <span class="err-msg">{{ $message }}</span> @enderror
                    </div>
                    <div class="field">
                        <label for="st-e">Email</label>
                        <input id="st-e" type="email" name="email" value="{{ old('email') }}" required placeholder="operator@domain.uz" class="{{ $errors->has('email')?'err':'' }}">
                        @error('email') <span class="err-msg">{{ $message }}</span> @enderror
                    </div>
                    <div class="field">
                        <label for="st-p">Parol</label>
                        <div class="pw-wrap">
                            <input id="st-p" type="password" name="password" required placeholder="Min 10 ta belgi"
                                   oninput="checkStrength(this,'st-reqs','st-bar')"
                                   onfocus="document.getElementById('st-reqs').classList.add('show')"
                                   class="{{ $errors->has('password')?'err':'' }}">
                            <button type="button" class="eye" onclick="eye('st-p')"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/></svg></button>
                        </div>
                        <div class="strength-bar" id="st-bar" data-level="0">
                            <span></span><span></span><span></span><span></span>
                        </div>
                        <div class="pw-reqs" id="st-reqs">
                            <div class="req" id="st-r1"><span class="dot-r"></span>Kamida 10 ta belgi</div>
                            <div class="req" id="st-r2"><span class="dot-r"></span>2 ta katta harf (A-Z)</div>
                            <div class="req" id="st-r3"><span class="dot-r"></span>2 ta kichik harf (a-z)</div>
                            <div class="req" id="st-r4"><span class="dot-r"></span>Kamida 1 ta raqam (0-9)</div>
                            <div class="req" id="st-r5"><span class="dot-r"></span>Kamida 1 ta maxsus belgi (!@#$%...)</div>
                        </div>
                        @error('password') <span class="err-msg">{{ $message }}</span> @enderror
                    </div>
                    <div class="field">
                        <label for="st-pc">Parolni tasdiqlash</label>
                        <input id="st-pc" type="password" name="password_confirmation" required placeholder="Qayta kiriting">
                    </div>
                    <button type="submit" class="btn btn-primary" id="st-submit">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/></svg>
                        Hisob yaratish
                    </button>
                </form>
            </div>

            {{-- ═══ Google ═══ --}}
            <div class="step" id="s-google">
                <button class="back" onclick="back()"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg> ORQAGA</button>
                <div class="step-tag">// oauth2_register</div>
                <h2 class="step-title">Google <span>OAuth</span></h2>
                <p class="step-sub">Google hisobingiz orqali ro'yxatdan o'ting. Hisob yo'q bo'lsa avtomatik yaratiladi.</p>
                <a href="{{ route('social.redirect', 'google') }}" class="btn btn-google">
                    <svg width="16" height="16" viewBox="0 0 24 24"><path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/><path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/><path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/><path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/></svg>
                    Google bilan davom etish
                </a>
                <div style="font-size:10px;color:var(--text-3);text-align:center;margin-top:12px;line-height:1.6">// Avtomatik student roli beriladi · Email tasdiqlangan hisoblanadi</div>
            </div>

            {{-- ═══ SMS 2FA bilan ro'yxat ═══ --}}
            <div class="step" id="s-sms-reg">
                <button class="back" onclick="back()"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg> ORQAGA</button>
                <div class="step-tag">// register + sms_2fa</div>
                <h2 class="step-title">Parol + <span>SMS</span></h2>
                <p class="step-sub">Ro'yxatdan o'tib SMS omilini darhol yoqing. Telefon raqam sozlamalardan ham qo'shiladi.</p>

                @if($errors->any() && old('_src')==='sms-reg')
                    <div class="alert alert-e"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <input type="hidden" name="_src" value="sms-reg">
                    <div class="field">
                        <label for="sr-n">Ism familiya</label>
                        <input id="sr-n" type="text" name="name" value="{{ old('name') }}" required autofocus placeholder="Asilbek Yusupov">
                    </div>
                    <div class="field">
                        <label for="sr-e">Email</label>
                        <input id="sr-e" type="email" name="email" value="{{ old('email') }}" required placeholder="operator@domain.uz">
                    </div>
                    <div class="field">
                        <label for="sr-p">Parol</label>
                        <div class="pw-wrap">
                            <input id="sr-p" type="password" name="password" required placeholder="Min 10 ta belgi"
                                   oninput="checkStrength(this,'sr-reqs','sr-bar')"
                                   onfocus="document.getElementById('sr-reqs').classList.add('show')">
                            <button type="button" class="eye" onclick="eye('sr-p')"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/></svg></button>
                        </div>
                        <div class="strength-bar" id="sr-bar" data-level="0"><span></span><span></span><span></span><span></span></div>
                        <div class="pw-reqs" id="sr-reqs">
                            <div class="req" id="sr-r1"><span class="dot-r"></span>Kamida 10 ta belgi</div>
                            <div class="req" id="sr-r2"><span class="dot-r"></span>2 ta katta harf (A-Z)</div>
                            <div class="req" id="sr-r3"><span class="dot-r"></span>2 ta kichik harf (a-z)</div>
                            <div class="req" id="sr-r4"><span class="dot-r"></span>Kamida 1 ta raqam (0-9)</div>
                            <div class="req" id="sr-r5"><span class="dot-r"></span>Kamida 1 ta maxsus belgi</div>
                        </div>
                    </div>
                    <div class="field">
                        <label for="sr-pc">Tasdiqlash</label>
                        <input id="sr-pc" type="password" name="password_confirmation" required placeholder="Qayta kiriting">
                    </div>
                    <div class="sep">sms omili (ixtiyoriy)</div>
                    <div class="field">
                        <label for="sr-ph">Telefon raqam</label>
                        <input id="sr-ph" type="tel" name="sms_phone" placeholder="+998901234567" value="{{ old('sms_phone') }}">
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/></svg>
                        Hisob yaratish
                    </button>
                </form>
            </div>

            {{-- ═══ Yuz omili bilan ro'yxat ═══ --}}
            <div class="step" id="s-face-reg">
                <button class="back" onclick="back();stopCam()"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg> ORQAGA</button>
                <div class="step-tag">// register + biometric</div>
                <h2 class="step-title">Parol + <span>yuz</span></h2>
                <p class="step-sub">Ro'yxatdan o'tib yuz omilini darhol qo'shing</p>

                @if($errors->any() && old('_src')==='face-reg')
                    <div class="alert alert-e"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('register') }}" id="freg-form">
                    @csrf
                    <input type="hidden" name="_src" value="face-reg">
                    <input type="hidden" name="face_descriptor_json" id="freg-desc">
                    <div class="field">
                        <label for="fr-n">Ism familiya</label>
                        <input id="fr-n" type="text" name="name" value="{{ old('name') }}" required autofocus placeholder="Asilbek Yusupov">
                    </div>
                    <div class="field">
                        <label for="fr-e">Email</label>
                        <input id="fr-e" type="email" name="email" value="{{ old('email') }}" required placeholder="operator@domain.uz">
                    </div>
                    <div class="field">
                        <label for="fr-p">Parol</label>
                        <div class="pw-wrap">
                            <input id="fr-p" type="password" name="password" required placeholder="Min 10 ta belgi"
                                   oninput="checkStrength(this,'fr-reqs','fr-bar')"
                                   onfocus="document.getElementById('fr-reqs').classList.add('show')">
                            <button type="button" class="eye" onclick="eye('fr-p')"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/></svg></button>
                        </div>
                        <div class="strength-bar" id="fr-bar" data-level="0"><span></span><span></span><span></span><span></span></div>
                        <div class="pw-reqs" id="fr-reqs">
                            <div class="req" id="fr-r1"><span class="dot-r"></span>Kamida 10 ta belgi</div>
                            <div class="req" id="fr-r2"><span class="dot-r"></span>2 ta katta harf (A-Z)</div>
                            <div class="req" id="fr-r3"><span class="dot-r"></span>2 ta kichik harf (a-z)</div>
                            <div class="req" id="fr-r4"><span class="dot-r"></span>Kamida 1 ta raqam (0-9)</div>
                            <div class="req" id="fr-r5"><span class="dot-r"></span>Kamida 1 ta maxsus belgi</div>
                        </div>
                    </div>
                    <div class="field">
                        <label for="fr-pc">Tasdiqlash</label>
                        <input id="fr-pc" type="password" name="password_confirmation" required placeholder="Qayta kiriting">
                    </div>
                    <div class="sep">yuz omili (ixtiyoriy)</div>
                    <div class="face-box" id="fbox-r">
                        <div class="face-ring"></div>
                        <video id="fvid-r" autoplay playsinline muted></video>
                        <div class="face-idle" id="fph-r">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M9 9h.01M15 9h.01M8 13s1 2 4 2 4-2 4-2M3 7V5a2 2 0 0 1 2-2h2M17 3h2a2 2 0 0 1 2 2v2M21 17v2a2 2 0 0 1-2 2h-2M7 21H5a2 2 0 0 1-2-2v-2"/></svg>
                            <p>Kamerani yoqing (ixtiyoriy)</p>
                        </div>
                        <p class="face-st" id="fst-r"></p>
                    </div>
                    <button type="button" class="btn btn-outline" id="fstart-r" onclick="startFaceReg()" style="margin-bottom:8px">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="4"/></svg>
                        Yuzni skanlamoq
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/></svg>
                        Hisob yaratish
                    </button>
                </form>
            </div>

            {{-- ═══ Rasmli parol ═══ --}}
            <div class="step" id="s-gr">
                <button class="back" onclick="back()"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg> ORQAGA</button>
                <div class="step-tag">// register + graphical</div>
                <h2 class="step-title">Parol + <span>rasmli</span></h2>
                <p class="step-sub">Hisob yaratishda himoya maydonini belgilang. Keyin login paytida shu vizual hudud bilan tasdiqlaysiz.</p>

                @if($errors->any() && old('_src')==='gr')
                    <div class="alert alert-e"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('register') }}" id="graphical-form">
                    @csrf
                    <input type="hidden" name="_src" value="gr">
                    <input type="hidden" name="graphical_area_json" id="graphical-area-json" value="{{ old('graphical_area_json') }}">

                    <div class="field">
                        <label for="gr-n">Ism familiya</label>
                        <input id="gr-n" type="text" name="name" value="{{ old('name') }}" required autofocus placeholder="Asilbek Yusupov">
                    </div>
                    <div class="field">
                        <label for="gr-e">Email</label>
                        <input id="gr-e" type="email" name="email" value="{{ old('email') }}" required placeholder="operator@domain.uz">
                    </div>
                    <div class="field">
                        <label for="gr-p">Parol</label>
                        <div class="pw-wrap">
                            <input id="gr-p" type="password" name="password" required placeholder="Min 10 ta belgi"
                                   oninput="checkStrength(this,'gr-reqs','gr-bar')"
                                   onfocus="document.getElementById('gr-reqs').classList.add('show')">
                            <button type="button" class="eye" onclick="eye('gr-p')"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/></svg></button>
                        </div>
                        <div class="strength-bar" id="gr-bar" data-level="0"><span></span><span></span><span></span><span></span></div>
                        <div class="pw-reqs" id="gr-reqs">
                            <div class="req" id="gr-r1"><span class="dot-r"></span>Kamida 10 ta belgi</div>
                            <div class="req" id="gr-r2"><span class="dot-r"></span>2 ta katta harf (A-Z)</div>
                            <div class="req" id="gr-r3"><span class="dot-r"></span>2 ta kichik harf (a-z)</div>
                            <div class="req" id="gr-r4"><span class="dot-r"></span>Kamida 1 ta raqam (0-9)</div>
                            <div class="req" id="gr-r5"><span class="dot-r"></span>Kamida 1 ta maxsus belgi</div>
                        </div>
                    </div>
                    <div class="field">
                        <label for="gr-pc">Tasdiqlash</label>
                        <input id="gr-pc" type="password" name="password_confirmation" required placeholder="Qayta kiriting">
                    </div>

                    <div class="sep">himoya maydoni</div>
                    <div class="graph-box">
                        <img src="{{ asset('security/challenge-1.jpg') }}" alt="Rasmli parol" id="graphical-image">
                        <canvas id="graphical-canvas"></canvas>
                    </div>
                    <div class="graph-meta">
                        Rasm ustida sichqoncha bilan maydon chizing. Shu tanlangan hudud keyin login vaqtida tekshiriladi.
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/></svg>
                        Hisob yaratish
                    </button>
                </form>
            </div>

            {{-- ═══ Kalit so'z ═══ --}}
            <div class="step" id="s-secret">
                <button class="back" onclick="back()"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg> ORQAGA</button>
                <div class="step-tag">// register + secret_question</div>
                <h2 class="step-title">Parol + <span>kalit so'z</span></h2>
                <p class="step-sub">Maxfiy savol-javob parol tiklashda qo'shimcha tekshiruv sifatida ishlatiladi</p>

                @if($errors->any() && old('_src')==='secret')
                    <div class="alert alert-e"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <input type="hidden" name="_src" value="secret">
                    <div class="field">
                        <label for="sc-n">Ism familiya</label>
                        <input id="sc-n" type="text" name="name" value="{{ old('name') }}" required autofocus placeholder="Asilbek Yusupov">
                    </div>
                    <div class="field">
                        <label for="sc-e">Email</label>
                        <input id="sc-e" type="email" name="email" value="{{ old('email') }}" required placeholder="operator@domain.uz">
                    </div>
                    <div class="field">
                        <label for="sc-p">Parol</label>
                        <div class="pw-wrap">
                            <input id="sc-p" type="password" name="password" required placeholder="Min 10 ta belgi"
                                   oninput="checkStrength(this,'sc-reqs','sc-bar')"
                                   onfocus="document.getElementById('sc-reqs').classList.add('show')">
                            <button type="button" class="eye" onclick="eye('sc-p')"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/></svg></button>
                        </div>
                        <div class="strength-bar" id="sc-bar" data-level="0"><span></span><span></span><span></span><span></span></div>
                        <div class="pw-reqs" id="sc-reqs">
                            <div class="req" id="sc-r1"><span class="dot-r"></span>Kamida 10 ta belgi</div>
                            <div class="req" id="sc-r2"><span class="dot-r"></span>2 ta katta harf (A-Z)</div>
                            <div class="req" id="sc-r3"><span class="dot-r"></span>2 ta kichik harf (a-z)</div>
                            <div class="req" id="sc-r4"><span class="dot-r"></span>Kamida 1 ta raqam (0-9)</div>
                            <div class="req" id="sc-r5"><span class="dot-r"></span>Kamida 1 ta maxsus belgi</div>
                        </div>
                    </div>
                    <div class="field">
                        <label for="sc-pc">Tasdiqlash</label>
                        <input id="sc-pc" type="password" name="password_confirmation" required placeholder="Qayta kiriting">
                    </div>
                    <div class="sep">maxfiy savol (ixtiyoriy)</div>
                    <div class="field">
                        <label for="sc-q">Savol</label>
                        <select id="sc-q" name="secret_question" onchange="toggleCustomQ(this.value)">
                            <option value="">Savol tanlang...</option>
                            <option value="pet">Birinchi uy hayvoniningiz nomi?</option>
                            <option value="school">Birinchi maktabingiz nomi?</option>
                            <option value="city">Tug'ilgan shahringiz?</option>
                            <option value="mother">Onangizning qiz familiyasi?</option>
                            <option value="teacher">Sevimli o'qituvchingiz ismi?</option>
                            <option value="custom">O'z savolim...</option>
                        </select>
                    </div>
                    <div class="field" id="custom-q" style="display:none">
                        <label for="sc-cq">O'z savolingiz</label>
                        <input id="sc-cq" type="text" name="secret_question_custom" placeholder="Savolingizni yozing...">
                    </div>
                    <div class="field">
                        <label for="sc-a">Javob</label>
                        <input id="sc-a" type="text" name="secret_answer" placeholder="Javobingiz (katta-kichik farqsiz)">
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/></svg>
                        Hisob yaratish
                    </button>
                </form>
            </div>

            <div class="sec-badge">
                <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                256-bit AES · TLS 1.3 · CSRF Protected
            </div>

        </div>
    </div>

    @push('scripts')
        <script defer src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>
        <script>
            let hist=[], cur='0', cam=null;
            const stepMap={'0':'s0',std:'s-std',google:'s-google','sms-reg':'s-sms-reg','face-reg':'s-face-reg',gr:'s-gr',secret:'s-secret'};
            function dots(n){[0,1,2].forEach(i=>{const d=document.getElementById('d'+i);d.className='dot'+(i===n?' active':i<n?' done':'');})}
            function show(id){document.querySelectorAll('.step').forEach(s=>s.classList.remove('visible'));const el=document.getElementById(stepMap[id]||id);if(el)el.classList.add('visible')}
            function go(id){hist.push(cur);cur=id;dots(1);show(id)}
            function back(){stopCam();cur=hist.pop()||'0';dots(cur==='0'?0:1);show(cur)}
            document.addEventListener('DOMContentLoaded',()=>{
                @if($errors->any()&&old('_src'))
                const src='{{ old("_src","") }}';
                if(src){hist=['0'];cur=src;dots(1);show(src)}
                @endif
                toggleCustomQ(document.getElementById('sc-q')?.value || '');
                initGraphicalSelection();
            });
            function eye(id){const i=document.getElementById(id);if(i)i.type=i.type==='password'?'text':'password'}
            function toggleCustomQ(v){document.getElementById('custom-q').style.display=v==='custom'?'block':'none'}

            /* ── Password strength checker ── */
            function checkStrength(input, reqsId, barId){
                const v=input.value;
                const r1=v.length>=10;
                const r2=(v.match(/[A-Z]/g)||[]).length>=2;
                const r3=(v.match(/[a-z]/g)||[]).length>=2;
                const r4=/[0-9]/.test(v);
                const r5=/[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?`~]/.test(v);
                const pfx=reqsId.split('-')[0]+'-'+reqsId.split('-')[1]+'-';
                const base=reqsId.replace('-reqs','');
                [r1,r2,r3,r4,r5].forEach((ok,i)=>{
                    const el=document.getElementById(base+'-r'+(i+1));
                    if(el) el.classList.toggle('met',ok);
                });
                const level=[r1,r2,r3,r4,r5].filter(Boolean).length;
                const bar=document.getElementById(barId);
                if(bar) bar.dataset.level=level<2?1:level<4?2:level<5?3:4;
            }

            /* ── Face reg ── */
            async function startFaceReg(){
                const box=document.getElementById('fbox-r'),vid=document.getElementById('fvid-r');
                const ph=document.getElementById('fph-r'),st=document.getElementById('fst-r');
                const sb=document.getElementById('fstart-r');
                st.textContent='[ LOADING ] Modellar yuklanmoqda...';
                try{
                    await Promise.all([
                        faceapi.nets.tinyFaceDetector.loadFromUri('/models'),
                        faceapi.nets.faceLandmark68Net.loadFromUri('/models'),
                        faceapi.nets.faceRecognitionNet.loadFromUri('/models'),
                    ]);
                    cam=await navigator.mediaDevices.getUserMedia({video:{facingMode:'user',width:320,height:240}});
                    vid.srcObject=cam;vid.style.display='block';
                    ph.style.display='none';sb.style.display='none';
                    box.classList.add('scanning');
                    st.textContent='[ SCANNING ] Yuzingizni kameraga qarating...';
                    let done=false;
                    const scan=async()=>{
                        if(done||!cam)return;
                        const r=await faceapi.detectSingleFace(vid,new faceapi.TinyFaceDetectorOptions({inputSize:224,scoreThreshold:.5})).withFaceLandmarks().withFaceDescriptor();
                        if(r){
                            done=true;
                            document.getElementById('freg-desc').value=JSON.stringify(Array.from(r.descriptor));
                            box.classList.remove('scanning');
                            st.textContent='[ OK ] Yuz saqlandi — Ro\'yxat tugmasini bosing';
                        } else {setTimeout(scan,600)}
                    };
                    setTimeout(scan,800);
                }catch(e){st.textContent='[ ERR ] '+e.message;box.classList.remove('scanning')}
            }
            function stopCam(){
                if(cam){cam.getTracks().forEach(t=>t.stop());cam=null}
                const v=document.getElementById('fvid-r');if(v)v.style.display='none';
                const b=document.getElementById('fbox-r');if(b)b.classList.remove('scanning');
                const ph=document.getElementById('fph-r');if(ph)ph.style.display='flex';
                const sb=document.getElementById('fstart-r');if(sb)sb.style.display='flex';
                const st=document.getElementById('fst-r');if(st)st.textContent='';
            }

            function initGraphicalSelection(){
                const img=document.getElementById('graphical-image');
                const canvas=document.getElementById('graphical-canvas');
                const input=document.getElementById('graphical-area-json');
                if(!img || !canvas || !input) return;

                const ctx=canvas.getContext('2d');
                let start=null;
                let current=null;
                let drawing=false;

                function syncCanvas(){
                    canvas.width=img.clientWidth;
                    canvas.height=img.clientHeight;
                    redraw();
                }

                function normalizeRect(rect){
                    const width=Math.abs(rect.x2-rect.x1);
                    const height=Math.abs(rect.y2-rect.y1);
                    return {
                        x:Math.min(rect.x1, rect.x2),
                        y:Math.min(rect.y1, rect.y2),
                        width,
                        height,
                    };
                }

                function redraw(){
                    ctx.clearRect(0,0,canvas.width,canvas.height);
                    if(!current) return;
                    const rect=normalizeRect(current);
                    ctx.fillStyle='rgba(0,200,120,.18)';
                    ctx.strokeStyle='#00c878';
                    ctx.lineWidth=2;
                    ctx.fillRect(rect.x,rect.y,rect.width,rect.height);
                    ctx.strokeRect(rect.x,rect.y,rect.width,rect.height);
                }

                function saveRect(){
                    if(!current) return;
                    const rect=normalizeRect(current);
                    if(rect.width < 24 || rect.height < 24){
                        input.value='';
                        return;
                    }
                    input.value=JSON.stringify({
                        x:+(rect.x / canvas.width).toFixed(4),
                        y:+(rect.y / canvas.height).toFixed(4),
                        width:+(rect.width / canvas.width).toFixed(4),
                        height:+(rect.height / canvas.height).toFixed(4),
                    });
                }

                function eventPoint(e){
                    const box=canvas.getBoundingClientRect();
                    const point='touches' in e ? e.touches[0] : e;
                    return {
                        x:Math.max(0, Math.min(canvas.width, point.clientX - box.left)),
                        y:Math.max(0, Math.min(canvas.height, point.clientY - box.top)),
                    };
                }

                function restoreSaved(){
                    if(!input.value) return;
                    try{
                        const area=JSON.parse(input.value);
                        current={
                            x1:area.x * canvas.width,
                            y1:area.y * canvas.height,
                            x2:(area.x + area.width) * canvas.width,
                            y2:(area.y + area.height) * canvas.height,
                        };
                        redraw();
                    }catch(e){}
                }

                ['mousedown','touchstart'].forEach(type=>canvas.addEventListener(type,e=>{
                    drawing=true;
                    start=eventPoint(e);
                    current={x1:start.x,y1:start.y,x2:start.x,y2:start.y};
                    redraw();
                    e.preventDefault();
                }));

                ['mousemove','touchmove'].forEach(type=>canvas.addEventListener(type,e=>{
                    if(!drawing || !start) return;
                    const point=eventPoint(e);
                    current={x1:start.x,y1:start.y,x2:point.x,y2:point.y};
                    redraw();
                    e.preventDefault();
                }));

                ['mouseup','mouseleave','touchend'].forEach(type=>canvas.addEventListener(type,()=>{
                    if(!drawing) return;
                    drawing=false;
                    saveRect();
                }));

                window.addEventListener('resize', syncCanvas);
                if(img.complete) syncCanvas(); else img.addEventListener('load', syncCanvas, {once:true});
                setTimeout(()=>{
                    syncCanvas();
                    restoreSaved();
                }, 0);
            }
        </script>
    @endpush
</x-guest-layout>
