{{--
    resources/views/auth/sign-in.blade.php
    Kiberxavfsizlik uslubida wizard login sahifasi.
    6 ta usul: Email/Parol | SMS OTP | Google OAuth | Yuz | Rasmli parol | Kalit so'z
    O'zgarishlar:
    - Kalit so'z (SECRET_Q) login usuli qo'shildi
    - Email login → Kalit so'z MFA qadami (agar yoqilgan bo'lsa)
    - Yuz tekshiruvi: faqat email bo'yicha topilgan foydalanuvchining descriptori bilan taqqoslanadi
    - Google OAuth → dashboard ga yo'naltirish (bildirishnoma yuborish)
    - Register bilan bir xil usullar
--}}
<x-guest-layout>
    @push('styles')
        <style>
            @import url('https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@300;400;500;600&family=Syne:wght@400;500;600;700&display=swap');

            *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}

            :root{
                --bg:        #080c10;
                --bg-card:   #0d1117;
                --bg-2:      #111820;
                --bg-3:      #1a2233;
                --line:      rgba(0,200,120,.18);
                --line-2:    rgba(0,200,120,.35);
                --green:     #00c878;
                --green-d:   #008c52;
                --green-glow:rgba(0,200,120,.15);
                --red:       #ff4d4d;
                --text:      #e8edf2;
                --text-2:    #7a8fa6;
                --text-3:    #3d5068;
                --mono:      'JetBrains Mono', monospace;
                --sans:      'Syne', sans-serif;
                --r:         8px;
            }

            body{font-family:var(--mono);background:var(--bg);color:var(--text);min-height:100vh;}

            .shell{
                min-height:100vh;
                display:grid;place-items:center;
                padding:20px;
                position:relative;
                overflow:hidden;
            }
            .shell::before{
                content:'';
                position:fixed;inset:0;z-index:0;
                background-image:
                    linear-gradient(rgba(0,200,120,.04) 1px, transparent 1px),
                    linear-gradient(90deg, rgba(0,200,120,.04) 1px, transparent 1px);
                background-size:40px 40px;
                animation:gridScroll 20s linear infinite;
            }
            @keyframes gridScroll{to{background-position:40px 40px}}
            .shell::after{
                content:'';
                position:fixed;inset:0;z-index:0;
                background:radial-gradient(ellipse 60% 50% at 50% 0%, rgba(0,200,120,.07) 0%, transparent 70%);
            }

            .card{
                position:relative;z-index:1;
                width:100%;max-width:420px;
                background:var(--bg-card);
                border:1px solid var(--line);
                border-radius:12px;
                padding:36px 32px 28px;
                box-shadow:0 0 60px rgba(0,200,120,.06), 0 0 0 1px rgba(0,200,120,.05);
            }
            .card::before{
                content:'';
                position:absolute;top:0;left:0;right:0;height:2px;
                background:linear-gradient(90deg, transparent, var(--green), transparent);
                border-radius:12px 12px 0 0;
                animation:scan 3s ease-in-out infinite;
            }
            @keyframes scan{0%,100%{opacity:.4}50%{opacity:1}}

            .sys-tag{
                font-size:10px;letter-spacing:.15em;text-transform:uppercase;
                color:var(--green);margin-bottom:4px;
                display:flex;align-items:center;gap:6px;
            }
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

            .step-tag{font-size:9px;letter-spacing:.18em;text-transform:uppercase;color:var(--text-3);margin-bottom:8px;font-family:var(--mono);}
            .step-title{font-family:var(--sans);font-size:22px;font-weight:700;color:var(--text);margin-bottom:4px;line-height:1.2;}
            .step-title span{color:var(--green)}
            .step-sub{font-size:12px;color:var(--text-2);line-height:1.7;margin-bottom:24px}

            .methods{display:flex;flex-direction:column;gap:6px;margin-bottom:4px}
            .method{
                display:flex;align-items:center;gap:12px;
                padding:12px 14px;width:100%;
                border:1px solid var(--line);border-radius:var(--r);
                background:var(--bg-2);cursor:pointer;text-align:left;
                font-family:var(--mono);transition:all .18s ease;
                position:relative;overflow:hidden;
            }
            .method::after{content:'';position:absolute;inset:0;background:linear-gradient(90deg,var(--green-glow),transparent);opacity:0;transition:opacity .2s;}
            .method:hover{border-color:var(--line-2);background:var(--bg-3)}
            .method:hover::after{opacity:1}
            .method:active{transform:scale(.99)}
            .m-icon{width:32px;height:32px;border-radius:6px;flex-shrink:0;background:var(--bg-3);border:1px solid var(--line);display:grid;place-items:center;font-size:14px;transition:border-color .18s;}
            .method:hover .m-icon{border-color:var(--green)}
            .m-text strong{display:block;font-size:12.5px;font-weight:500;color:var(--text);font-family:var(--sans)}
            .m-text span{font-size:10.5px;color:var(--text-2)}
            .m-code{margin-left:auto;flex-shrink:0;font-size:9px;color:var(--text-3);letter-spacing:.05em;font-family:var(--mono);}
            .method:hover .m-code{color:var(--green)}

            .back{
                display:inline-flex;align-items:center;gap:5px;
                background:none;border:none;cursor:pointer;
                font-family:var(--mono);font-size:10px;letter-spacing:.08em;text-transform:uppercase;
                color:var(--text-3);padding:0;margin-bottom:20px;transition:color .15s;
            }
            .back:hover{color:var(--green)}
            .back svg{transition:transform .15s}
            .back:hover svg{transform:translateX(-2px)}

            .field{margin-bottom:14px}
            .field label{
                display:flex;justify-content:space-between;align-items:center;
                font-size:10px;letter-spacing:.1em;text-transform:uppercase;
                color:var(--text-3);margin-bottom:6px;font-family:var(--mono);
            }
            .field label a{text-transform:none;letter-spacing:0;font-size:11px;color:var(--green);text-decoration:none}
            .field label a:hover{text-decoration:underline}
            .field input[type=email],
            .field input[type=password],
            .field input[type=text],
            .field input[type=tel]{
                width:100%;height:42px;padding:0 12px;
                border:1px solid var(--line);border-radius:var(--r);
                background:var(--bg-2);font-family:var(--mono);font-size:13px;color:var(--text);
                outline:none;transition:border-color .2s,box-shadow .2s;letter-spacing:.02em;
            }
            .field input:focus{border-color:var(--green);box-shadow:0 0 0 3px var(--green-glow);}
            .field input.err{border-color:var(--red)}
            .err-msg{display:block;font-size:10.5px;color:var(--red);margin-top:4px;font-family:var(--mono)}

            .pw-wrap{position:relative}
            .pw-wrap input{padding-right:42px}
            .eye{
                position:absolute;right:11px;top:50%;transform:translateY(-50%);
                background:none;border:none;cursor:pointer;color:var(--text-3);padding:0;
                line-height:0;transition:color .15s;
            }
            .eye:hover{color:var(--green)}

            .strength-bar{display:flex;gap:3px;margin-top:6px;height:3px;}
            .strength-bar span{flex:1;border-radius:2px;background:var(--bg-3);transition:background .3s;}
            .strength-bar[data-level="1"] span:nth-child(1){background:var(--red)}
            .strength-bar[data-level="2"] span:nth-child(-n+2){background:#f97316}
            .strength-bar[data-level="3"] span:nth-child(-n+3){background:#facc15}
            .strength-bar[data-level="4"] span{background:var(--green)}

            .otp-row{display:flex;gap:7px;justify-content:center;margin-bottom:14px}
            .otp-row input{
                width:44px;height:52px;border-radius:var(--r);
                border:1px solid var(--line);background:var(--bg-2);
                font-size:22px;font-weight:600;text-align:center;
                font-family:var(--mono);color:var(--green);outline:none;padding:0;
                transition:border-color .2s,box-shadow .2s;letter-spacing:0;
            }
            .otp-row input:focus{border-color:var(--green);box-shadow:0 0 0 3px var(--green-glow)}
            .otp-row input.filled{border-color:var(--green-d);background:var(--bg-3)}
            .otp-meta{text-align:center;font-size:11px;color:var(--text-3);margin-bottom:16px;font-family:var(--mono);}
            .otp-meta button{background:none;border:none;font-family:var(--mono);font-size:11px;color:var(--green);cursor:pointer;}

            .test-otp{border:1px solid rgba(0,200,120,.3);border-radius:var(--r);background:rgba(0,200,120,.05);padding:10px 12px;margin-bottom:14px;text-align:center;}
            .test-otp .label{font-size:9px;letter-spacing:.15em;text-transform:uppercase;color:var(--text-3);margin-bottom:4px}
            .test-otp .code{font-size:28px;font-weight:600;color:var(--green);letter-spacing:6px}

            .face-box{
                border:1px dashed var(--line);border-radius:var(--r);
                background:var(--bg-2);padding:16px;
                text-align:center;margin-bottom:14px;
                min-height:160px;display:flex;flex-direction:column;
                align-items:center;justify-content:center;gap:8px;
                position:relative;overflow:hidden;transition:border-color .3s;
            }
            .face-box.scanning{border-style:solid;border-color:var(--green);box-shadow:0 0 20px var(--green-glow);}
            .face-box video{width:100%;border-radius:6px;object-fit:cover;display:none;max-height:180px}
            .face-ring{
                position:absolute;width:110px;height:130px;
                border:2px solid var(--green);border-radius:50% 50% 45% 45%;
                opacity:0;pointer-events:none;transition:opacity .4s;
                box-shadow:0 0 20px var(--green-glow);
                animation:facePulse 2s ease-in-out infinite;
            }
            @keyframes facePulse{0%,100%{box-shadow:0 0 0 0 rgba(0,200,120,.4)}50%{box-shadow:0 0 0 12px rgba(0,200,120,0)}}
            .face-box.scanning .face-ring{opacity:1}
            .face-idle{color:var(--text-3)}
            .face-idle p{font-size:11px;margin-top:6px;line-height:1.6;color:var(--text-3);font-family:var(--mono)}
            .face-st{font-size:11px;color:var(--green);font-weight:500;min-height:16px;font-family:var(--mono);letter-spacing:.05em;}

            /* Kalit so'z savol qutisi */
            .secret-box{
                background:var(--bg-2);
                border:1px solid var(--line);
                border-radius:var(--r);
                padding:14px 16px;
                margin-bottom:16px;
            }
            .secret-box .q-label{font-size:9px;letter-spacing:.15em;text-transform:uppercase;color:var(--text-3);margin-bottom:6px;font-family:var(--mono);}
            .secret-box .q-text{font-size:13px;color:var(--text);font-family:var(--sans);font-weight:500;line-height:1.4;}
            .secret-hint{font-size:10px;color:var(--text-3);margin-top:6px;text-align:center;font-family:var(--mono);}

            .btn{
                width:100%;height:44px;border:none;border-radius:var(--r);
                font-family:var(--sans);font-size:13px;font-weight:600;cursor:pointer;
                display:flex;align-items:center;justify-content:center;gap:8px;
                transition:all .18s ease;text-decoration:none;letter-spacing:.03em;
                position:relative;overflow:hidden;
            }
            .btn::after{content:'';position:absolute;inset:0;background:linear-gradient(135deg,rgba(255,255,255,.05),transparent);pointer-events:none;}
            .btn-primary{background:var(--green);color:#000;box-shadow:0 0 20px rgba(0,200,120,.3);}
            .btn-primary:hover{background:#00e08a;box-shadow:0 0 30px rgba(0,200,120,.4);transform:translateY(-1px)}
            .btn-primary:active{transform:scale(.98) translateY(0)}
            .btn-primary:disabled{background:var(--bg-3);color:var(--text-3);box-shadow:none;cursor:not-allowed}
            .btn-outline{background:transparent;color:var(--text);border:1px solid var(--line);}
            .btn-outline:hover{border-color:var(--line-2);background:var(--bg-2)}
            .btn-google{background:var(--bg-2);color:var(--text);border:1px solid var(--line);}
            .btn-google:hover{border-color:rgba(66,133,244,.5);background:var(--bg-3)}

            .chk{display:flex;align-items:center;gap:8px;font-size:11px;color:var(--text-2);cursor:pointer;margin-bottom:16px;font-family:var(--mono);}
            .chk input{width:14px;height:14px;accent-color:var(--green);cursor:pointer;}

            .alert{padding:10px 12px;border-radius:var(--r);font-size:11.5px;margin-bottom:14px;display:flex;gap:8px;align-items:flex-start;font-family:var(--mono);border:1px solid;}
            .alert-e{background:rgba(255,77,77,.08);color:#ff8080;border-color:rgba(255,77,77,.3)}
            .alert-s{background:rgba(0,200,120,.08);color:var(--green);border-color:rgba(0,200,120,.3)}

            .sep{display:flex;align-items:center;gap:10px;margin:16px 0;font-size:9px;letter-spacing:.15em;text-transform:uppercase;color:var(--text-3);font-family:var(--mono);}
            .sep::before,.sep::after{content:'';flex:1;height:1px;background:var(--line)}

            .foot{text-align:center;font-size:11px;color:var(--text-3);margin-top:20px;font-family:var(--mono);}
            .foot a{color:var(--green);text-decoration:none}
            .foot a:hover{text-decoration:underline}

            .sec-badge{display:flex;align-items:center;justify-content:center;gap:6px;font-size:9px;letter-spacing:.12em;text-transform:uppercase;color:var(--text-3);margin-top:16px;}
            .sec-badge svg{color:var(--green-d)}

            @media(max-width:440px){
                .card{padding:24px 16px 20px;border-radius:10px}
                .otp-row input{width:38px;height:46px}
            }
        </style>
    @endpush

    <div class="shell">
        <div class="card">

            <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:28px">
                <div>
                    <div class="sys-tag">SecureAuth <span class="blink">_</span></div>
                    <div style="font-size:10px;color:var(--text-3);font-family:var(--mono)">v2.4.1 // encrypted</div>
                </div>
                <div class="progress">
                    <div class="dot active" id="d0"></div>
                    <div class="dot" id="d1"></div>
                    <div class="dot" id="d2"></div>
                </div>
            </div>

            {{-- ══════════════════════════════════════════════
                 STEP 0: Usul tanlash
                 Register dagi barcha usullar bu yerda ham bor
            ══════════════════════════════════════════════ --}}
            <div class="step visible" id="s0">
                <div class="step-tag">// access_method</div>
                <h1 class="step-title">Tizimga <span>kirish</span></h1>
                <p class="step-sub">Autentifikatsiya usulini tanlang</p>

                <div class="methods">
                    <button class="method" onclick="go('email')">
                        <span class="m-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg></span>
                        <span class="m-text"><strong>Email va parol</strong><span>Standart kirish usuli</span></span>
                        <span class="m-code">PWD_AUTH</span>
                    </button>

                    <button class="method" onclick="go('sms')">
                        <span class="m-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.4A2 2 0 0 1 3.6 1h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L7.91 8.6a16 16 0 0 0 5.49 5.49l.94-.94a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 21 16.92z"/></svg></span>
                        <span class="m-text"><strong>SMS kodi</strong><span>Parolsiz, OTP orqali</span></span>
                        <span class="m-code">OTP_AUTH</span>
                    </button>

                    <button class="method" onclick="go('google')">
                        <span class="m-icon"><svg width="14" height="14" viewBox="0 0 24 24"><path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/><path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/><path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/><path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/></svg></span>
                        <span class="m-text"><strong>Google</strong><span>OAuth 2.0 orqali</span></span>
                        <span class="m-code">OAUTH2</span>
                    </button>

                    <button class="method" onclick="go('face')">
                        <span class="m-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 9h.01M15 9h.01M8 13s1 2 4 2 4-2 4-2M3 7V5a2 2 0 0 1 2-2h2M17 3h2a2 2 0 0 1 2 2v2M21 17v2a2 2 0 0 1-2 2h-2M7 21H5a2 2 0 0 1-2-2v-2"/></svg></span>
                        <span class="m-text"><strong>Yuz orqali</strong><span>Biometrik + parol</span></span>
                        <span class="m-code">BIOMETRIC</span>
                    </button>

                    <button class="method" onclick="go('gr')">
                        <span class="m-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><circle cx="15.5" cy="8.5" r="1.5"/><circle cx="15.5" cy="15.5" r="1.5"/></svg></span>
                        <span class="m-text"><strong>Rasmli parol</strong><span>Parol + rasmli MFA</span></span>
                        <span class="m-code">GRAPHICAL</span>
                    </button>

                    {{-- Kalit so'z usuli - register dagi kabi --}}
                    <button class="method" onclick="go('secret')">
                        <span class="m-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></span>
                        <span class="m-text"><strong>Kalit so'z</strong><span>Parol + maxfiy savol</span></span>
                        <span class="m-code">SECRET_Q</span>
                    </button>
                </div>

                <div class="foot">
                    Hisob yo'qmi? <a href="{{ route('register') }}">Ro'yxatdan o'tish</a>
                </div>
            </div>

            {{-- ══════════════════════════════════════════════
                 Email / Parol — kirish
                 Muvaffaqiyatli bo'lsa → kalit so'z MFA qadami
            ══════════════════════════════════════════════ --}}
            <div class="step" id="s-email">
                <button class="back" onclick="back()">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                    ORQAGA
                </button>
                <div class="step-tag">// pwd_auth</div>
                <h2 class="step-title">Salom, <span>yana!</span></h2>
                <p class="step-sub">Email va parolingizni kiriting</p>

                @if ($errors->any() && old('_src') === 'email')
                    <div class="alert alert-e">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('signin.store') }}">
                    @csrf
                    <input type="hidden" name="_src" value="email">

                    <div class="field">
                        <label for="e-em">Email</label>
                        <input id="e-em" type="email" name="email" value="{{ old('email') }}"
                               required autofocus placeholder="operator@domain.uz"
                               class="{{ $errors->has('email') ? 'err' : '' }}">
                        @error('email') <span class="err-msg">{{ $message }}</span> @enderror
                    </div>

                    <div class="field">
                        <label for="e-pw">
                            Parol
                            @if(Route::has('password.request'))
                                <a href="{{ route('password.request') }}">Unutdingizmi?</a>
                            @endif
                        </label>
                        <div class="pw-wrap">
                            <input id="e-pw" type="password" name="password" required placeholder="••••••••••"
                                   class="{{ $errors->has('password') ? 'err' : '' }}">
                            <button type="button" class="eye" onclick="eye('e-pw')">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                        @error('password') <span class="err-msg">{{ $message }}</span> @enderror
                    </div>

                    <label class="chk"><input type="checkbox" name="remember"> Sessiyani saqlash</label>
                    <button type="submit" class="btn btn-primary">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        Tizimga kirish
                    </button>
                </form>
            </div>

            {{-- ══════════════════════════════════════════════
                 MFA: Kalit so'z qadami
                 Email/parol muvaffaqiyatli bo'lgandan keyin
                 (agar foydalanuvchida secret_question yoqilgan bo'lsa)
            ══════════════════════════════════════════════ --}}
            <div class="step" id="s-secret-mfa">
                <button class="back" onclick="back()">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                    ORQAGA
                </button>
                <div class="step-tag">// mfa_secret_question</div>
                <h2 class="step-title">Kalit <span>so'z</span></h2>
                <p class="step-sub">Hisobingizni tasdiqlash uchun maxfiy savolingizga javob bering</p>

                @if ($errors->any() && session('mfa_step') === 'secret')
                    <div class="alert alert-e">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('mfa.secret.verify-mfa') }}">
                    @csrf

                    {{-- Savol qutisi --}}
                    <div class="secret-box">
                        <div class="q-label">// maxfiy savol</div>
                        <p class="q-text">
                            @php
                                $sf = auth()->check() ? null : \App\Models\User::find(session('mfa.user_id'))?->securityFactor;
                                $qMap = [
                                    'pet'     => 'Birinchi uy hayvoniningiz nomi?',
                                    'school'  => 'Birinchi maktabingiz nomi?',
                                    'city'    => "Tug'ilgan shahringiz?",
                                    'mother'  => "Onangizning qiz familiyasi?",
                                    'teacher' => 'Sevimli o\'qituvchingiz ismi?',
                                    'custom'  => $sf?->secret_question_custom ?? 'Maxfiy savolingiz',
                                ];
                                $q = $sf?->secret_question ?? 'pet';
                                echo e($qMap[$q] ?? 'Maxfiy savolingiz');
                            @endphp
                        </p>
                    </div>

                    <div class="field">
                        <label for="mfa-sa">Javob</label>
                        <input id="mfa-sa" type="text" name="secret_answer"
                               required autofocus
                               placeholder="Javobingizni kiriting..."
                               autocomplete="off"
                               class="{{ $errors->has('secret_answer') ? 'err' : '' }}">
                        @error('secret_answer') <span class="err-msg">{{ $message }}</span> @enderror
                    </div>
                    <p class="secret-hint">// Katta-kichik harf farqsiz</p>
                    <div style="margin-bottom:14px"></div>

                    <button type="submit" class="btn btn-primary">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        Tasdiqlash
                    </button>
                </form>
            </div>

            {{-- ══════════════════════════════════════════════
                 Kalit so'z usuli (to'g'ridan login)
                 Email + Parol + Maxfiy savol javobini bitta formda
            ══════════════════════════════════════════════ --}}
            <div class="step" id="s-secret">
                <button class="back" onclick="back()">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                    ORQAGA
                </button>
                <div class="step-tag">// secret_auth</div>
                <h2 class="step-title">Parol + <span>kalit so'z</span></h2>
                <p class="step-sub">Email, parol va maxfiy savolingizga javob kiriting</p>

                @if ($errors->any() && old('_src') === 'secret')
                    <div class="alert alert-e">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('signin.store') }}">
                    @csrf
                    <input type="hidden" name="_src" value="secret">

                    <div class="field">
                        <label for="sq-em">Email</label>
                        <input id="sq-em" type="email" name="email"
                               value="{{ old('email') }}" required autofocus
                               placeholder="operator@domain.uz">
                        @error('email') <span class="err-msg">{{ $message }}</span> @enderror
                    </div>

                    <div class="field">
                        <label for="sq-pw">Parol</label>
                        <div class="pw-wrap">
                            <input id="sq-pw" type="password" name="password" required placeholder="••••••••••">
                            <button type="button" class="eye" onclick="eye('sq-pw')">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                        @error('password') <span class="err-msg">{{ $message }}</span> @enderror
                    </div>

                    <div class="sep">maxfiy savol</div>

                    <div class="secret-box">
                        <div class="q-label">// savol ko'rsatiladi</div>
                        <p class="q-text" id="secret-q-display">Email kiritgandan so'ng savol ko'rinadi</p>
                    </div>

                    <div class="field">
                        <label for="sq-sa">Javob</label>
                        <input id="sq-sa" type="text" name="secret_answer"
                               placeholder="Javobingizni kiriting..."
                               autocomplete="off">
                        @error('secret_answer') <span class="err-msg">{{ $message }}</span> @enderror
                    </div>
                    <p class="secret-hint">// Katta-kichik harf farqsiz</p>

                    <label class="chk" style="margin-top:14px"><input type="checkbox" name="remember"> Sessiyani saqlash</label>

                    <button type="submit" class="btn btn-primary">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        Tizimga kirish
                    </button>
                </form>
            </div>

            {{-- ══════════════════════════════════════════════
                 SMS OTP
            ══════════════════════════════════════════════ --}}
            <div class="step" id="s-sms">
                <button class="back" onclick="back()">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                    ORQAGA
                </button>

                @if(session('sms_sent'))
                    <div class="step-tag">// otp_verify</div>
                    <h2 class="step-title">Kodni <span>kiriting</span></h2>
                    <p class="step-sub">{{ session('sms_phone','Raqamingiz') }} ga 6 xonali kod yuborildi</p>

                    @error('code')
                    <div class="alert alert-e">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        {{ $message }}
                    </div>
                    @enderror

                    @if(config('app.debug') && session('fake_otp'))
                        <div class="test-otp">
                            <div class="label">// debug_mode — test kodi</div>
                            <div class="code">{{ session('fake_otp') }}</div>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('sms.login.verify') }}" id="otp-form">
                        @csrf
                        <input type="hidden" name="phone" value="{{ session('sms_phone') }}">
                        <input type="hidden" name="code" id="otp-val">

                        <div class="otp-row">
                            @for($i=0;$i<6;$i++)
                                <input type="text" inputmode="numeric" maxlength="1" pattern="[0-9]" class="oc" autocomplete="one-time-code">
                            @endfor
                        </div>

                        <div class="otp-meta">
                            TTL: <span id="otc">02:00</span> &nbsp;|&nbsp;
                            <button type="submit" form="sms-resend-form">Qayta yuborish</button>
                        </div>

                        <button type="submit" class="btn btn-primary" id="otp-btn" disabled>
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                            Tasdiqlash
                        </button>
                    </form>

                    <form method="POST" action="{{ route('sms.login.send') }}" id="sms-resend-form" style="display:none">
                        @csrf
                        <input type="hidden" name="phone" value="{{ session('sms_phone') }}">
                    </form>

                @else
                    <div class="step-tag">// otp_request</div>
                    <h2 class="step-title">Telefon <span>raqam</span></h2>
                    <p class="step-sub">SMS omili yoqilgan raqamni kiriting. OTP kod yuboriladi.</p>

                    @error('phone')
                    <div class="alert alert-e">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        {{ $message }}
                    </div>
                    @enderror

                    <form method="POST" action="{{ route('sms.login.send') }}">
                        @csrf
                        <div class="field">
                            <label for="sms-ph">Telefon</label>
                            <input id="sms-ph" type="tel" name="phone" required autofocus
                                   placeholder="+998901234567"
                                   value="{{ old('phone') }}"
                                   class="{{ $errors->has('phone') ? 'err' : '' }}">
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.4A2 2 0 0 1 3.6 1h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L7.91 8.6a16 16 0 0 0 5.49 5.49l.94-.94a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 21 16.92z"/></svg>
                            SMS yuborish
                        </button>
                    </form>
                @endif
            </div>

            {{-- ══════════════════════════════════════════════
                 Google OAuth
                 Callback da dashboard ga yo'naltiradi (SocialAuthController)
            ══════════════════════════════════════════════ --}}
            <div class="step" id="s-google">
                <button class="back" onclick="back()">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                    ORQAGA
                </button>
                <div class="step-tag">// oauth2_flow</div>
                <h2 class="step-title">Google <span>OAuth</span></h2>
                <p class="step-sub">Google hisobingiz orqali tizimga kiring. MFA yoqilgan bo'lsa keyin ham so'raladi.</p>

                @if(session('google_error'))
                    <div class="alert alert-e">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        {{ session('google_error') }}
                    </div>
                @endif

                <a href="{{ route('social.redirect', 'google') }}" class="btn btn-google">
                    <svg width="16" height="16" viewBox="0 0 24 24"><path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/><path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/><path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/><path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/></svg>
                    Google bilan davom etish
                </a>

                <div style="font-size:10px;color:var(--text-3);text-align:center;margin-top:12px;font-family:var(--mono);line-height:1.6">
                    // OAuth 2.0 protokoli · SSL/TLS shifrlash · Hisob yo'q bo'lsa avtomatik yaratiladi
                </div>
            </div>

            {{-- ══════════════════════════════════════════════
                 Yuz orqali
                 MUHIM: descriptor foydalanuvchi emaili bo'yicha
                        bazadan olinib, AJAX orqali server taqqoslaydi.
                        Frontend faqat descriptor yuboradi — client-side
                        taqqoslash OLIB TASHLANDI.
            ══════════════════════════════════════════════ --}}
            <div class="step" id="s-face">
                <button class="back" onclick="back();stopCam()">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                    ORQAGA
                </button>
                <div class="step-tag">// biometric_auth</div>
                <h2 class="step-title">Yuz + <span>parol</span></h2>
                <p class="step-sub">Email va parolni kiriting, keyin yuzingiz skanlanadi va server taqqoslaydi</p>

                @if ($errors->any() && old('_src') === 'face')
                    <div class="alert alert-e">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('signin.store') }}" id="fform">
                    @csrf
                    <input type="hidden" name="_src" value="face">
                    <input type="hidden" name="descriptor_json" id="f-desc">

                    <div class="field">
                        <label for="f-em">Email</label>
                        <input id="f-em" type="email" name="email"
                               value="{{ old('email') }}" required
                               placeholder="operator@domain.uz"
                               class="{{ $errors->has('email') ? 'err' : '' }}">
                        @error('email') <span class="err-msg">{{ $message }}</span> @enderror
                    </div>

                    <div class="field">
                        <label for="f-pw">Parol</label>
                        <div class="pw-wrap">
                            <input id="f-pw" type="password" name="password" required placeholder="••••••••••"
                                   class="{{ $errors->has('password') ? 'err' : '' }}">
                            <button type="button" class="eye" onclick="eye('f-pw')">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                        @error('password') <span class="err-msg">{{ $message }}</span> @enderror
                    </div>

                    <div class="sep">biometrik tasdiqlash</div>

                    <div class="face-box" id="fbox">
                        <div class="face-ring" id="fring"></div>
                        <video id="fvid" autoplay playsinline muted></video>
                        <div class="face-idle" id="fph">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M9 9h.01M15 9h.01M8 13s1 2 4 2 4-2 4-2M3 7V5a2 2 0 0 1 2-2h2M17 3h2a2 2 0 0 1 2 2v2M21 17v2a2 2 0 0 1-2 2h-2M7 21H5a2 2 0 0 1-2-2v-2"/></svg>
                            <p>Kamerani yoqish uchun<br>pastdagi tugmani bosing</p>
                        </div>
                        <p class="face-st" id="fst"></p>
                    </div>

                    <p style="font-size:10px;color:var(--text-3);text-align:center;margin-bottom:10px;font-family:var(--mono);line-height:1.5">
                        // Yuz descriptor server tomonida faqat sizning hisobingizga saqlangan<br>
                        descriptor bilan taqqoslanadi (Euclidean distance ≤ 0.38)
                    </p>

                    <button type="button" class="btn btn-outline" id="f-start" onclick="startFace()" style="margin-bottom:8px">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="4"/></svg>
                        Kamerani yoqish
                    </button>

                    <button type="submit" class="btn btn-primary" id="f-go" style="display:none" disabled>
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        Tizimga kirish
                    </button>
                </form>
            </div>

            {{-- ══════════════════════════════════════════════
                 Rasmli parol
            ══════════════════════════════════════════════ --}}
            <div class="step" id="s-gr">
                <button class="back" onclick="back()">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                    ORQAGA
                </button>
                <div class="step-tag">// graphical_auth</div>
                <h2 class="step-title">Parol + <span>rasmli MFA</span></h2>
                <p class="step-sub">Email va parolni kiriting — tizimga kirgandan so'ng rasmli parolingiz MFA qadamida so'raladi</p>

                @if($errors->any() && old('_src') === 'gr')
                    <div class="alert alert-e">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('signin.store') }}">
                    @csrf
                    <input type="hidden" name="_src" value="gr">
                    <div class="field">
                        <label for="gr-em">Email</label>
                        <input id="gr-em" type="email" name="email" value="{{ old('email') }}"
                               required autofocus placeholder="operator@domain.uz">
                        @error('email') <span class="err-msg">{{ $message }}</span> @enderror
                    </div>
                    <div class="field">
                        <label for="gr-pw">Parol</label>
                        <div class="pw-wrap">
                            <input id="gr-pw" type="password" name="password" required placeholder="••••••••••">
                            <button type="button" class="eye" onclick="eye('gr-pw')">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                        @error('password') <span class="err-msg">{{ $message }}</span> @enderror
                    </div>
                    <label class="chk"><input type="checkbox" name="remember"> Sessiyani saqlash</label>
                    <button type="submit" class="btn btn-primary">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        Kirish → MFA
                    </button>
                </form>

                <div style="font-size:10px;color:var(--text-3);text-align:center;margin-top:12px;font-family:var(--mono)">
                    // Rasmli parolni <a href="{{ route('security.factors.edit') }}" style="color:var(--green)">sozlamalar</a>dan yoqing
                </div>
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
            const stepMap={
                '0':       's0',
                email:     's-email',
                'secret-mfa': 's-secret-mfa',
                secret:    's-secret',
                sms:       's-sms',
                google:    's-google',
                face:      's-face',
                gr:        's-gr',
            };

            function dots(n){
                [0,1,2].forEach(i=>{
                    const d=document.getElementById('d'+i);
                    d.className='dot'+(i===n?' active':i<n?' done':'');
                });
            }
            function show(id){
                document.querySelectorAll('.step').forEach(s=>s.classList.remove('visible'));
                const el=document.getElementById(stepMap[id]||id);
                if(el) el.classList.add('visible');
            }
            function go(id){ hist.push(cur); cur=id; dots(id==='0'?0:2); show(id); }
            function back(){ stopCam(); cur=hist.pop()||'0'; dots(cur==='0'?0:1); show(cur); }

            document.addEventListener('DOMContentLoaded',()=>{
                // SMS sent holati
                @if(session('sms_sent'))
                    hist=['0']; cur='sms'; dots(2); show('sms'); otpTimer();
                @endif

                // MFA: kalit so'z qadami - email/parol to'g'ri, secret talab qilinmoqda
                @if(session('mfa_step') === 'secret')
                    hist=['0']; cur='secret-mfa'; dots(2); show('secret-mfa');
                @endif

                // Xato bilan qaytgan holat
                @if($errors->any() && old('_src'))
                const src='{{ old("_src","") }}';
                if(src){ hist=['0']; cur=src; dots(1); show(src); }
                @endif

                otpInit();
                initSecretForm();
            });

            function eye(id){
                const i=document.getElementById(id);
                if(i) i.type=i.type==='password'?'text':'password';
            }

            // ─── OTP ────────────────────────────────────────────────
            function otpInit(){
                const cells=[...document.querySelectorAll('.oc')];
                if(!cells.length) return;
                cells.forEach((c,i)=>{
                    c.addEventListener('input',e=>{
                        const v=e.target.value.replace(/\D/g,'');
                        e.target.value=v.slice(-1);
                        if(v&&i<5) cells[i+1].focus();
                        if(v) c.classList.add('filled'); else c.classList.remove('filled');
                        syncOtp();
                    });
                    c.addEventListener('keydown',e=>{
                        if(e.key==='Backspace'&&!c.value&&i>0){
                            cells[i-1].focus();
                            cells[i-1].classList.remove('filled');
                        }
                    });
                    c.addEventListener('paste',e=>{
                        e.preventDefault();
                        const p=(e.clipboardData||window.clipboardData).getData('text').replace(/\D/g,'');
                        [...p.slice(0,6)].forEach((ch,j)=>{
                            if(cells[i+j]){ cells[i+j].value=ch; cells[i+j].classList.add('filled'); }
                        });
                        syncOtp();
                        cells[Math.min(i+p.length,5)].focus();
                    });
                });
            }
            function syncOtp(){
                const code=[...document.querySelectorAll('.oc')].map(c=>c.value).join('');
                const h=document.getElementById('otp-val');
                const b=document.getElementById('otp-btn');
                if(h) h.value=code;
                if(b) b.disabled=code.length<6;
                if(code.length===6){
                    const f=document.getElementById('otp-form');
                    if(f) setTimeout(()=>f.submit(),150);
                }
            }
            function otpTimer(){
                let s=120;
                const el=document.getElementById('otc');
                if(!el) return;
                const t=setInterval(()=>{
                    s--;
                    const m=String(Math.floor(s/60)).padStart(2,'0');
                    const ss=String(s%60).padStart(2,'0');
                    el.textContent=`${m}:${ss}`;
                    if(s<=0) clearInterval(t);
                },1000);
            }

            // ─── Kalit so'z: email kiritilganda savol yuklash ───────
            function initSecretForm(){
                const emailInput=document.getElementById('sq-em');
                if(!emailInput) return;
                let debounce=null;
                emailInput.addEventListener('blur',()=>{
                    const email=emailInput.value.trim();
                    if(!email) return;
                    clearTimeout(debounce);
                    debounce=setTimeout(()=>fetchSecretQuestion(email),300);
                });
            }
            function fetchSecretQuestion(email){
                const disp=document.getElementById('secret-q-display');
                if(!disp) return;
                disp.textContent='[ LOADING ] Savol yuklanmoqda...';

                fetch('{{ route("signin.secret.question") }}', {
                    method:'POST',
                    headers:{
                        'Content-Type':'application/json',
                        'X-CSRF-TOKEN':'{{ csrf_token() }}',
                    },
                    body:JSON.stringify({email}),
                })
                    .then(r=>r.json())
                    .then(d=>{
                        if(d.question){
                            disp.textContent=d.question;
                        } else {
                            disp.textContent='Bu email uchun maxfiy savol topilmadi';
                        }
                    })
                    .catch(()=>{
                        disp.textContent='Savol yuklanmadi. Qayta urinib ko\'ring.';
                    });
            }

            // ─── Yuz: email/parol tekshirilgandan KEYIN skanlanadi ──
            async function startFace(){
                const box=document.getElementById('fbox');
                const vid=document.getElementById('fvid');
                const ph=document.getElementById('fph');
                const st=document.getElementById('fst');
                const sb=document.getElementById('f-start');
                const gb=document.getElementById('f-go');

                // Email va parol to'ldirilganligini tekshirish
                const email=document.getElementById('f-em').value.trim();
                const pw=document.getElementById('f-pw').value;
                if(!email||!pw){
                    if(st) st.textContent='[ ERR ] Avval email va parol kiriting!';
                    return;
                }

                st.textContent='[ LOADING ] Modellar yuklanmoqda...';
                try{
                    await Promise.all([
                        faceapi.nets.tinyFaceDetector.loadFromUri('/models'),
                        faceapi.nets.faceLandmark68Net.loadFromUri('/models'),
                        faceapi.nets.faceRecognitionNet.loadFromUri('/models'),
                    ]);
                    cam=await navigator.mediaDevices.getUserMedia({
                        video:{facingMode:'user',width:320,height:240}
                    });
                    vid.srcObject=cam;
                    vid.style.display='block';
                    ph.style.display='none';
                    sb.style.display='none';
                    box.classList.add('scanning');
                    st.textContent='[ SCANNING ] Yuzingizni kameraga qarating...';

                    const scan=async()=>{
                        if(!cam) return;
                        const r=await faceapi
                            .detectSingleFace(vid, new faceapi.TinyFaceDetectorOptions({
                                inputSize:224,
                                scoreThreshold:.5
                            }))
                            .withFaceLandmarks()
                            .withFaceDescriptor();

                        if(r){
                            // Descriptor frontend da saqlanadi, server taqqoslaydi
                            // (MultiFactorLoginController::verifyFace — d ≤ 0.38)
                            document.getElementById('f-desc').value=JSON.stringify(Array.from(r.descriptor));
                            box.classList.remove('scanning');
                            st.textContent='[ OK ] Yuz aniqlandi — server taqqoslaydi';
                            gb.style.display='flex';
                            gb.disabled=false;
                        } else {
                            setTimeout(scan,600);
                        }
                    };
                    setTimeout(scan,800);
                } catch(e){
                    st.textContent='[ ERR ] '+e.message;
                    box.classList.remove('scanning');
                }
            }

            function stopCam(){
                if(cam){ cam.getTracks().forEach(t=>t.stop()); cam=null; }
                const v=document.getElementById('fvid'); if(v) v.style.display='none';
                const b=document.getElementById('fbox'); if(b) b.classList.remove('scanning');
                const ph=document.getElementById('fph'); if(ph) ph.style.display='flex';
                const st=document.getElementById('fst'); if(st) st.textContent='';
                const sb=document.getElementById('f-start'); if(sb) sb.style.display='flex';
                const gb=document.getElementById('f-go'); if(gb){ gb.style.display='none'; gb.disabled=true; }
            }
        </script>
    @endpush
</x-guest-layout>
