{{-- resources/views/auth/challenges/graphical.blade.php --}}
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
            .card{position:relative;z-index:1;width:100%;max-width:460px;background:var(--bg-card);border:1px solid var(--line);border-radius:12px;padding:36px 32px 28px;box-shadow:0 0 60px rgba(0,200,120,.06)}
            .card::before{content:'';position:absolute;top:0;left:0;right:0;height:2px;background:linear-gradient(90deg,transparent,var(--green),transparent);border-radius:12px 12px 0 0;animation:scan 3s ease-in-out infinite}
            @keyframes scan{0%,100%{opacity:.4}50%{opacity:1}}
            .sys-tag{font-size:10px;letter-spacing:.15em;text-transform:uppercase;color:var(--green);margin-bottom:4px;display:flex;align-items:center;gap:6px}
            .sys-tag::before{content:'//';color:var(--text-3)}
            .blink{animation:blink .8s step-end infinite}
            @keyframes blink{0%,100%{opacity:1}50%{opacity:0}}
            .step-tag{font-size:9px;letter-spacing:.18em;text-transform:uppercase;color:var(--text-3);margin-bottom:8px}
            .step-title{font-family:var(--sans);font-size:22px;font-weight:700;color:var(--text);margin-bottom:4px;line-height:1.2}
            .step-title span{color:var(--green)}
            .step-sub{font-size:12px;color:var(--text-2);line-height:1.7;margin-bottom:20px}
            .alert{padding:10px 12px;border-radius:var(--r);font-size:11.5px;margin-bottom:14px;display:flex;gap:8px;align-items:flex-start;border:1px solid;font-family:var(--mono)}
            .alert-e{background:rgba(255,77,77,.08);color:#ff8080;border-color:rgba(255,77,77,.3)}
            .img-wrap{position:relative;border-radius:var(--r);overflow:hidden;margin-bottom:12px;cursor:crosshair;border:1px solid var(--line);user-select:none}
            .img-wrap img{width:100%;display:block;max-height:240px;object-fit:cover}
            #selection-overlay{position:absolute;inset:0}
            .sel-rect{position:absolute;border:2px solid var(--green);background:rgba(0,200,120,.12);pointer-events:none}
            .btn{width:100%;height:44px;border:none;border-radius:var(--r);font-family:var(--sans);font-size:13px;font-weight:600;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;transition:all .18s ease;letter-spacing:.03em}
            .btn-primary{background:var(--green);color:#000;box-shadow:0 0 20px rgba(0,200,120,.3)}
            .btn-primary:hover{background:#00e08a;transform:translateY(-1px)}
            .btn-primary:disabled{background:var(--bg-3);color:var(--text-3);box-shadow:none;cursor:not-allowed}
            .btn-secondary{background:var(--bg-2);color:var(--text-2);border:1px solid var(--line);margin-bottom:8px}
            .btn-secondary:hover{border-color:var(--line-2);background:var(--bg-3)}
            .btn-ghost{background:transparent;color:var(--text-3);border:1px solid var(--line);margin-top:8px}
            .btn-ghost:hover{color:var(--red);border-color:rgba(255,77,77,.3)}
            .hint{font-size:10px;color:var(--text-3);text-align:center;margin-bottom:12px;font-family:var(--mono)}
            .mfa-steps{display:flex;gap:8px;margin-bottom:24px}
            .mfa-step{flex:1;height:3px;border-radius:2px;background:var(--bg-3)}
            .mfa-step.done{background:var(--green-d)}
            .mfa-step.active{background:var(--green);box-shadow:0 0 8px var(--green-glow)}
            .sec-badge{display:flex;align-items:center;justify-content:center;gap:6px;font-size:9px;letter-spacing:.12em;text-transform:uppercase;color:var(--text-3);margin-top:16px}
            .sel-status{font-size:10.5px;color:var(--text-3);text-align:center;min-height:16px;margin-bottom:10px;font-family:var(--mono)}
            .sel-status.ok{color:var(--green)}
        </style>
    @endpush

    <div class="shell">
        <div class="card">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:20px">
                <div>
                    <div class="sys-tag">MFA Challenge <span class="blink">_</span></div>
                    <div style="font-size:10px;color:var(--text-3);font-family:var(--mono)">GRAPHICAL // rasmli_parol</div>
                </div>
            </div>

            @php $pending = session('mfa.pending',[]); $passed = session('mfa.passed',[]); @endphp
            <div class="mfa-steps">
                @foreach($pending as $f)
                    <div class="mfa-step {{ in_array($f,$passed)?'done':($f==='graphical'&&!in_array($f,$passed)?'active':'') }}"></div>
                @endforeach
            </div>

            <div class="step-tag">// graphical_verify</div>
            <h2 class="step-title">Rasmli <span>parol</span></h2>
            <p class="step-sub">Rasm ustida oldindan belgilagan maydoningizni tanlang</p>

            @if($errors->has('selection_json') || $errors->has('points_json'))
                <div class="alert alert-e">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    {{ $errors->first('selection_json') ?: $errors->first('points_json') }}
                </div>
            @endif

            <div class="hint">Bosing va tortib maydon ajrating</div>

            <div class="img-wrap" id="img-wrap">
                <img src="{{ asset('security/'.$image) }}" id="gr-img" draggable="false" alt="graphical password image">
                <canvas id="selection-overlay"></canvas>
                <div class="sel-rect" id="sel-rect" style="display:none"></div>
            </div>

            <div class="sel-status" id="sel-status">// maydon tanlanmagan</div>

            <form method="POST" action="{{ route('mfa.graphical.verify') }}" id="gr-form">
                @csrf
                <input type="hidden" name="selection_json" id="gr-data">

                <button type="button" class="btn btn-secondary" onclick="clearSel()">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 12a9 9 0 1 0 18 0 9 9 0 0 0-18 0M9 9l6 6M15 9l-6 6"/></svg>
                    Tozalash
                </button>

                <button type="submit" class="btn btn-primary" id="gr-submit" disabled>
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
                const wrap=document.getElementById('img-wrap');
                const rect=document.getElementById('sel-rect');
                const inp=document.getElementById('gr-data');
                const sub=document.getElementById('gr-submit');
                const status=document.getElementById('sel-status');
                let sx,sy,drawing=false,sel=null;

                function rel(e){
                    const b=wrap.getBoundingClientRect();
                    const clientX=e.touches?e.touches[0].clientX:e.clientX;
                    const clientY=e.touches?e.touches[0].clientY:e.clientY;
                    return{x:(clientX-b.left)/b.width,y:(clientY-b.top)/b.height};
                }

                wrap.addEventListener('mousedown',e=>{
                    if(e.button!==0)return;
                    const p=rel(e);
                    sx=p.x;sy=p.y;
                    drawing=true;
                    rect.style.display='block';
                    rect.style.left=(sx*100)+'%';
                    rect.style.top=(sy*100)+'%';
                    rect.style.width='0';
                    rect.style.height='0';
                });

                wrap.addEventListener('touchstart',e=>{
                    e.preventDefault();
                    const p=rel(e);
                    sx=p.x;sy=p.y;
                    drawing=true;
                    rect.style.display='block';
                    rect.style.left=(sx*100)+'%';
                    rect.style.top=(sy*100)+'%';
                    rect.style.width='0';
                    rect.style.height='0';
                },{passive:false});

                function move(e){
                    if(!drawing)return;
                    e.preventDefault();
                    const p=rel(e);
                    const x=Math.min(sx,p.x),y=Math.min(sy,p.y);
                    const w=Math.abs(p.x-sx),h=Math.abs(p.y-sy);
                    rect.style.left=(x*100)+'%';
                    rect.style.top=(y*100)+'%';
                    rect.style.width=(w*100)+'%';
                    rect.style.height=(h*100)+'%';
                    sel={x,y,width:w,height:h};
                }

                wrap.addEventListener('mousemove',move);
                wrap.addEventListener('touchmove',move,{passive:false});

                function end(){
                    if(!drawing)return;
                    drawing=false;
                    if(sel&&sel.width>0.03&&sel.height>0.03){
                        inp.value=JSON.stringify(sel);
                        sub.disabled=false;
                        status.className='sel-status ok';
                        status.textContent='// maydon tanlandi: '+
                            Math.round(sel.x*100)+'%,'+Math.round(sel.y*100)+'% '+
                            Math.round(sel.width*100)+'x'+Math.round(sel.height*100)+'%';
                    } else {
                        clearSel();
                    }
                }

                wrap.addEventListener('mouseup',end);
                wrap.addEventListener('touchend',end);

                window.clearSel=function(){
                    sel=null;
                    drawing=false;
                    rect.style.display='none';
                    inp.value='';
                    sub.disabled=true;
                    status.className='sel-status';
                    status.textContent='// maydon tanlanmagan';
                };
            })();
        </script>
    @endpush
</x-guest-layout>
