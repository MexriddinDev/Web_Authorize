{{-- resources/views/auth/challenges/face.blade.php --}}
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
            .alert-s{background:rgba(0,200,120,.08);color:var(--green);border-color:rgba(0,200,120,.3)}
            .face-box{border:1px dashed var(--line);border-radius:var(--r);background:var(--bg-2);padding:0;text-align:center;margin-bottom:14px;min-height:220px;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:8px;position:relative;overflow:hidden;transition:border-color .3s}
            .face-box.scanning{border-style:solid;border-color:var(--green);box-shadow:0 0 20px var(--green-glow)}
            .face-box.success{border-style:solid;border-color:var(--green);box-shadow:0 0 30px var(--green-glow)}
            .face-box.error{border-style:solid;border-color:var(--red);box-shadow:0 0 20px rgba(255,77,77,.15)}
            .face-box video{width:100%;border-radius:6px;object-fit:cover;display:none;max-height:220px}
            .face-ring{position:absolute;width:120px;height:140px;border:2px solid var(--green);border-radius:50% 50% 45% 45%;opacity:0;pointer-events:none;transition:opacity .4s;animation:facePulse 2s ease-in-out infinite}
            @keyframes facePulse{0%,100%{box-shadow:0 0 0 0 rgba(0,200,120,.4)}50%{box-shadow:0 0 0 12px rgba(0,200,120,0)}}
            .face-box.scanning .face-ring{opacity:1}
            .face-idle{display:flex;flex-direction:column;align-items:center;gap:8px;color:var(--text-3)}
            .face-idle p{font-size:11px;color:var(--text-3);line-height:1.6}
            .face-st{font-size:11px;color:var(--green);font-weight:500;min-height:16px;letter-spacing:.05em;padding:8px;text-align:center}
            .face-st.err{color:var(--red)}
            .btn{width:100%;height:44px;border:none;border-radius:var(--r);font-family:var(--sans);font-size:13px;font-weight:600;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;transition:all .18s ease;text-decoration:none;letter-spacing:.03em}
            .btn-primary{background:var(--green);color:#000;box-shadow:0 0 20px rgba(0,200,120,.3)}
            .btn-primary:hover{background:#00e08a;transform:translateY(-1px)}
            .btn-primary:disabled{background:var(--bg-3);color:var(--text-3);box-shadow:none;cursor:not-allowed}
            .btn-outline{background:transparent;color:var(--text);border:1px solid var(--line);margin-bottom:8px}
            .btn-outline:hover{border-color:var(--line-2);background:var(--bg-2)}
            .btn-ghost{background:transparent;color:var(--text-3);border:1px solid var(--line);margin-top:8px}
            .btn-ghost:hover{color:var(--red);border-color:rgba(255,77,77,.3)}
            .sec-badge{display:flex;align-items:center;justify-content:center;gap:6px;font-size:9px;letter-spacing:.12em;text-transform:uppercase;color:var(--text-3);margin-top:16px}
            .mfa-steps{display:flex;gap:8px;margin-bottom:24px}
            .mfa-step{flex:1;height:3px;border-radius:2px;background:var(--bg-3)}
            .mfa-step.done{background:var(--green-d)}
            .mfa-step.active{background:var(--green);box-shadow:0 0 8px var(--green-glow)}
            .scan-progress{height:2px;background:var(--bg-3);border-radius:1px;margin-top:6px;overflow:hidden;display:none}
            .scan-progress.show{display:block}
            .scan-bar{height:100%;background:var(--green);width:0%;transition:width .3s;border-radius:1px}
        </style>
    @endpush

    <div class="shell">
        <div class="card">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:20px">
                <div>
                    <div class="sys-tag">MFA Challenge <span class="blink">_</span></div>
                    <div style="font-size:10px;color:var(--text-3);font-family:var(--mono)">BIOMETRIC // face_auth</div>
                </div>
                <div style="font-size:10px;color:var(--text-3);font-family:var(--mono);text-align:right;max-width:160px;overflow:hidden;text-overflow:ellipsis">
                    @php $u = App\Models\User::find(session('mfa.user_id')); @endphp
                    {{ $u?->email ?? '---' }}
                </div>
            </div>

            @php $pending = session('mfa.pending',[]); $passed = session('mfa.passed',[]); @endphp
            <div class="mfa-steps">
                @foreach($pending as $f)
                    <div class="mfa-step {{ in_array($f,$passed)?'done':($f==='face'&&!in_array($f,$passed)?'active':'') }}"></div>
                @endforeach
            </div>

            <div class="step-tag">// biometric_verify</div>
            <h2 class="step-title">Yuz <span>tasdiqlash</span></h2>
            <p class="step-sub">Kamerani yoqing va yuzingizni aniq ko'rsating. Tizim sizni tanib oladi.</p>

            @error('descriptor_json')
            <div class="alert alert-e">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                {{ $message }}
            </div>
            @enderror

            <div class="face-box" id="fbox">
                <div class="face-ring" id="fring"></div>
                <video id="fvid" autoplay playsinline muted></video>
                <div class="face-idle" id="fph">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M9 9h.01M15 9h.01M8 13s1 2 4 2 4-2 4-2M3 7V5a2 2 0 0 1 2-2h2M17 3h2a2 2 0 0 1 2 2v2M21 17v2a2 2 0 0 1-2 2h-2M7 21H5a2 2 0 0 1-2-2v-2"/></svg>
                    <p>Kamerani yoqish uchun<br>pastdagi tugmani bosing</p>
                </div>
                <p class="face-st" id="fst"></p>
                <div class="scan-progress" id="scan-progress">
                    <div class="scan-bar" id="scan-bar"></div>
                </div>
            </div>

            <form method="POST" action="{{ route('mfa.face.verify') }}" id="fform">
                @csrf
                <input type="hidden" name="descriptor_json" id="f-desc">

                <button type="button" class="btn btn-outline" id="f-start" onclick="startFace()">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="4"/></svg>
                    Kamerani yoqish
                </button>

                <button type="submit" class="btn btn-primary" id="f-submit" disabled style="display:none">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    Tasdiqlash
                </button>
            </form>

            <form method="POST" action="{{ route('mfa.abort') }}">
                @csrf
                <button type="submit" class="btn btn-ghost" onclick="stopCam()">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg>
                    Bekor qilish
                </button>
            </form>

            <div class="sec-badge">
                <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                256-bit AES &bull; TLS 1.3 &bull; Local Processing
            </div>
        </div>
    </div>

    @push('scripts')
        <script defer src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>
        <script>
            let cam=null;

            async function startFace(){
                const box=document.getElementById('fbox'),vid=document.getElementById('fvid');
                const ph=document.getElementById('fph'),st=document.getElementById('fst');
                const sb=document.getElementById('f-start'),go=document.getElementById('f-submit');
                const prog=document.getElementById('scan-progress'),bar=document.getElementById('scan-bar');

                sb.disabled=true;
                st.className='face-st';
                st.textContent='[ LOADING ] Modellar yuklanmoqda...';
                prog.classList.add('show');

                try{
                    await Promise.all([
                        faceapi.nets.tinyFaceDetector.loadFromUri('/models'),
                        faceapi.nets.faceLandmark68Net.loadFromUri('/models'),
                        faceapi.nets.faceRecognitionNet.loadFromUri('/models'),
                    ]);
                    bar.style.width='40%';

                    cam=await navigator.mediaDevices.getUserMedia({video:{facingMode:'user',width:320,height:240}});
                    vid.srcObject=cam;
                    vid.style.display='block';
                    ph.style.display='none';
                    sb.style.display='none';
                    box.classList.add('scanning');
                    bar.style.width='60%';
                    st.textContent='[ SCANNING ] Yuzingizni kameraga qarating...';

                    let attempts=0;
                    const maxAttempts=30;

                    const scan=async()=>{
                        if(!cam)return;
                        attempts++;
                        bar.style.width=Math.min(60+attempts*1.2,92)+'%';

                        if(attempts>maxAttempts){
                            st.className='face-st err';
                            st.textContent='[ TIMEOUT ] Yuz aniqlanmadi. Qayta urinib ko\'ring.';
                            box.classList.remove('scanning');
                            box.classList.add('error');
                            stopCam();
                            sb.style.display='flex';
                            sb.disabled=false;
                            prog.classList.remove('show');
                            return;
                        }

                        const r=await faceapi
                            .detectSingleFace(vid,new faceapi.TinyFaceDetectorOptions({inputSize:224,scoreThreshold:.5}))
                            .withFaceLandmarks()
                            .withFaceDescriptor();

                        if(r){
                            document.getElementById('f-desc').value=JSON.stringify(Array.from(r.descriptor));
                            bar.style.width='100%';
                            box.classList.remove('scanning');
                            box.classList.add('success');
                            st.className='face-st';
                            st.textContent='[ OK ] Yuz aniqlandi. Tasdiqlash tugmasini bosing.';
                            go.style.display='flex';
                            go.disabled=false;
                            prog.classList.remove('show');
                        } else {
                            setTimeout(scan,600);
                        }
                    };

                    setTimeout(scan,800);
                }catch(e){
                    st.className='face-st err';
                    st.textContent='[ ERR ] '+e.message;
                    box.classList.remove('scanning');
                    sb.disabled=false;
                    prog.classList.remove('show');
                }
            }

            function stopCam(){
                if(cam){cam.getTracks().forEach(t=>t.stop());cam=null}
                const v=document.getElementById('fvid');if(v)v.style.display='none';
                const b=document.getElementById('fbox');if(b){b.classList.remove('scanning','success','error')}
                const ph=document.getElementById('fph');if(ph)ph.style.display='flex';
                const st=document.getElementById('fst');if(st){st.textContent='';st.className='face-st'}
                const go=document.getElementById('f-submit');if(go){go.style.display='none';go.disabled=true}
            }
        </script>
    @endpush
</x-guest-layout>
