<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#021a12">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<link rel="manifest" href="/manifest.json">
<link rel="apple-touch-icon" href="/icons/icon-192x192.png">
<title>Algrow Capital — Sign In</title>
<meta name="claude:search" content="Halaman login investasi saham dengan latar 3D: barisan candlestick hijau dan merah yang bergerak di atas lantai grid, garis tren naik, dan koin melayang. Kartu login kaca yang miring mengikuti kursor, logo kubus 3D berputar, dan pita ticker saham berjalan di bawah. Tema hijau gelap.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
<style>
:root{--bg:#021a12;--panel:rgba(8,48,34,.76);--line:#1d5a42;--text:#eaf6f0;--mute:#8db3a4;--acc:#2fd3a0;--down:#e07a6a;color-scheme:dark;box-sizing:border-box}
:root[data-theme="dark"]{--bg:#021a12;--panel:rgba(8,48,34,.76);--line:#1d5a42;--text:#eaf6f0;--mute:#8db3a4;--acc:#2fd3a0}
*{box-sizing:border-box;margin:0}
html,body{min-height:100%}
body{background:var(--bg);color:var(--text);font-family:"Plus Jakarta Sans",system-ui,sans-serif;min-height:100dvh;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:calc(env(safe-area-inset-top,0px) + 64px) 16px calc(env(safe-area-inset-bottom,0px) + 74px);overflow-x:hidden;perspective:1200px}
#c{position:fixed;inset:0;width:100%;height:100%;z-index:0;pointer-events:none}

/* Top bar back-to-landing navigation */
.top-nav{position:fixed;top:calc(env(safe-area-inset-top,0px) + 14px);left:16px;right:16px;z-index:20;display:flex;justify-content:space-between;align-items:center;pointer-events:none}
.back-home{pointer-events:auto;display:inline-flex;align-items:center;gap:8px;padding:9px 15px;border-radius:999px;background:rgba(8,48,34,.82);backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);border:1px solid var(--line);color:var(--text);font-size:.84rem;font-weight:700;text-decoration:none;transition:border-color .2s ease,transform .2s ease,color .2s ease}
.back-home:hover{border-color:var(--acc);color:var(--acc);transform:translateY(-1px);text-decoration:none}
.back-home svg{width:16px;height:16px;flex-shrink:0}

.card{position:relative;z-index:10;width:min(380px,100%);background:var(--panel);backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px);border:1px solid var(--line);border-radius:24px;padding:30px 26px;text-align:center;transform-style:preserve-3d;transform:rotateX(var(--rx,0deg)) rotateY(var(--ry,0deg));transition:transform .2s ease-out;box-shadow:0 40px 80px -30px rgba(0,0,0,.6),0 0 0 1px rgba(47,211,160,.08);animation:in 1s cubic-bezier(.2,.8,.2,1) both}
@keyframes in{from{opacity:0;transform:translateZ(-400px) rotateX(40deg)}}
.cube{width:56px;height:56px;margin:0 auto 18px;position:relative;transform-style:preserve-3d;animation:spin 8s linear infinite;transform:translateZ(60px)}
.cube i{position:absolute;inset:0;display:grid;place-items:center;font-style:normal;font-weight:800;font-size:1.5rem;color:#02261b;background:linear-gradient(135deg,#5fe8bb,#14b98a);border:1px solid #0b6b4f;border-radius:10px}
.cube i:nth-child(1){transform:translateZ(28px)}.cube i:nth-child(2){transform:rotateY(90deg) translateZ(28px)}.cube i:nth-child(3){transform:rotateY(180deg) translateZ(28px)}.cube i:nth-child(4){transform:rotateY(-90deg) translateZ(28px)}
@keyframes spin{to{transform:translateZ(60px) rotateY(360deg)}}
h1{font-size:1.5rem;color:var(--acc);transform:translateZ(40px)}
.sub{color:var(--mute);font-size:.88rem;margin:4px 0 20px}

.alert{border-radius:12px;padding:10px 14px;font-size:.82rem;font-weight:600;text-align:left;margin-bottom:14px;line-height:1.45}
.alert-ok{background:rgba(47,211,160,.14);border:1px solid rgba(47,211,160,.35);color:#6ee7b7}
.alert-err{background:rgba(224,122,106,.14);border:1px solid rgba(224,122,106,.38);color:#fca5a5}

.f{position:relative;margin-bottom:14px;transform:translateZ(25px)}
.f input{width:100%;background:rgba(0,0,0,.22);border:1px solid var(--line);border-radius:12px;padding:14px 56px 14px 16px;color:var(--text);font:inherit;font-size:.94rem}
.f input::placeholder{color:var(--mute)}
.f input:focus{outline:none;border-color:var(--acc);box-shadow:0 0 0 3px rgba(47,211,160,.2)}
.eye{position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:0;color:var(--mute);cursor:pointer;font:inherit;font-size:.78rem;font-weight:600;padding:4px 6px}
.eye:hover{color:var(--acc)}
.opt{display:flex;justify-content:space-between;align-items:center;gap:8px;font-size:.82rem;color:var(--mute);margin:4px 0 18px;flex-wrap:wrap}
.opt label{display:inline-flex;align-items:center;gap:7px;cursor:pointer;user-select:none}
.opt input[type="checkbox"]{accent-color:var(--acc);width:15px;height:15px;cursor:pointer}
a{color:var(--acc);text-decoration:none;font-weight:600}a:hover{text-decoration:underline}
.go{width:100%;border:0;border-radius:12px;padding:14px;font:inherit;font-weight:800;font-size:.96rem;color:#02261b;background:linear-gradient(90deg,#3fe0a8,#14b98a);cursor:pointer;transform:translateZ(35px);box-shadow:0 12px 30px -10px rgba(47,211,160,.6);transition:transform .15s ease,opacity .15s ease}
.go:hover{opacity:.95}
.go:active{transform:translateZ(35px) scale(.985)}
.go:focus-visible{outline:2px solid var(--text);outline-offset:3px}
.or{display:flex;align-items:center;gap:12px;color:var(--mute);font-size:.72rem;margin:18px 0}.or::before,.or::after{content:"";flex:1;height:1px;background:var(--line)}
.new{font-size:.85rem;color:var(--mute)}

.foot-copy{position:relative;z-index:10;margin-top:16px;color:var(--mute);font-size:.74rem;text-align:center}
.tape{position:fixed;left:0;right:0;bottom:env(safe-area-inset-bottom,0px);z-index:15;border-top:1px solid var(--line);background:rgba(2,26,18,.86);backdrop-filter:blur(8px);overflow:hidden;white-space:nowrap;font-size:.8rem;padding:8px 0}
.tape div{display:inline-block;animation:run 30s linear infinite}
.tape span{margin:0 18px}.up{color:var(--acc)}.dn{color:var(--down)}
@keyframes run{to{transform:translateX(-50%)}}

@media (max-width:480px){
    .card{padding:26px 20px;border-radius:20px}
    .top-nav{top:calc(env(safe-area-inset-top,0px) + 10px);left:12px;right:12px}
    .back-home{padding:8px 13px;font-size:.8rem}
}
@media (prefers-reduced-motion:reduce){.cube,.tape div,.card{animation:none}}
</style>
</head>
<body>
<canvas id="c" aria-hidden="true"></canvas>

<div class="top-nav">
    <a href="{{ route('landing') }}" class="back-home">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
        </svg>
        <span>Kembali ke Beranda</span>
    </a>
</div>

<form class="card" id="card" action="{{ route('login') }}" method="POST">
    @csrf
    <div class="cube" aria-hidden="true"><i>A</i><i>A</i><i>A</i><i>A</i></div>
    <h1>Algrow Capital</h1>
    <p class="sub">Welcome back. Sign in to your account.</p>

    @if(session('success'))
        <div class="alert alert-ok" role="status">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-err" role="alert">{{ $errors->first() }}</div>
    @endif

    <div class="f">
        <input type="text"
               name="username"
               value="{{ old('username') }}"
               placeholder="Username / Email"
               aria-label="Username atau email"
               autocomplete="username"
               required
               autofocus>
    </div>

    <div class="f">
        <input type="password"
               id="pw"
               name="password"
               placeholder="Password"
               aria-label="Password"
               autocomplete="current-password"
               required>
        <button class="eye" type="button" id="eye">Lihat</button>
    </div>

    <div class="opt">
        <label><input type="checkbox" name="remember"> Remember me</label>
        <a href="{{ route('password.request') }}">Forgot password?</a>
    </div>

    <button class="go" type="submit">Sign In</button>

    <div class="or">OR</div>
    <p class="new">New to Algrow Capital? <a href="{{ route('register') }}">Create account</a></p>
</form>

<footer class="foot-copy">&copy; {{ date('Y') }} Algrow Capital. All rights reserved.</footer>
<div class="tape" aria-hidden="true"><div id="tape"></div></div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
<script>
(function(){
// Ticker tape
const tk=['BBCA','BBRI','TLKM','ASII','BMRI','ANTM','GOTO','UNVR','ICBP','ADRO','INDF','PGAS'];
const h=tk.map(t=>{const v=(Math.random()*6-2).toFixed(2);return '<span>'+t+' <b class="'+(v>=0?'up':'dn')+'">'+(v>=0?'▲ +':'▼ ')+v.replace('.',',')+'%</b></span>'}).join('');
document.getElementById('tape').innerHTML=h+h;

// Password toggle
document.getElementById('eye').onclick=function(){
    const p=document.getElementById('pw'),s=p.type==='password';
    p.type=s?'text':'password';
    this.textContent=s?'Tutup':'Lihat';
};

// 3D Candlestick & Coins Scene
const cv=document.getElementById('c'),r=new THREE.WebGLRenderer({canvas:cv,antialias:true,alpha:true});
r.setPixelRatio(Math.min(devicePixelRatio,2));
const sc=new THREE.Scene();sc.fog=new THREE.Fog(0x021a12,10,38);
const cam=new THREE.PerspectiveCamera(50,1,.1,100);
sc.add(new THREE.AmbientLight(0xffffff,.5));
const dl=new THREE.DirectionalLight(0xffffff,.9);dl.position.set(5,10,6);sc.add(dl);
const grid=new THREE.GridHelper(80,80,0x2fd3a0,0x0f4a35);grid.material.transparent=true;grid.material.opacity=.35;sc.add(grid);

const upM=new THREE.MeshStandardMaterial({color:0x2fd3a0,roughness:.35,metalness:.3,emissive:0x0a4a35}),
      dnM=new THREE.MeshStandardMaterial({color:0xe07a6a,roughness:.35,metalness:.3,emissive:0x3a120c});
const wickG=new THREE.CylinderGeometry(.04,.04,1,6),bodyG=new THREE.BoxGeometry(.5,1,.5);
const rows=[];
for(let row=0;row<3;row++){
    let p=2;const g=new THREE.Group();g.position.set(0,0,-4-row*6);
    for(let i=0;i<44;i++){
        const o=p,c=Math.max(.6,p+(Math.random()-.42)*1),hi=Math.max(o,c)+Math.random()*.6,lo=Math.max(.05,Math.min(o,c)-Math.random()*.6);p=c;
        const m=c>=o?upM:dnM,b=new THREE.Mesh(bodyG,m),w=new THREE.Mesh(wickG,m);
        b.scale.y=Math.max(.08,Math.abs(c-o));b.position.set(i*.9,(o+c)/2,0);
        w.scale.y=hi-lo;w.position.set(i*.9,(hi+lo)/2,0);
        g.add(b,w);
    }
    g.userData.len=44*.9;sc.add(g);rows.push(g);
}

const pts=[];for(let i=0;i<60;i++)pts.push(new THREE.Vector3(-26+i*.9,1+i*.12+Math.sin(i*.5)*.6,-1));
const line=new THREE.Mesh(new THREE.TubeGeometry(new THREE.CatmullRomCurve3(pts),300,.05,8),new THREE.MeshBasicMaterial({color:0xd9b35b}));sc.add(line);

const coins=[];
for(let i=0;i<14;i++){
    const c=new THREE.Mesh(new THREE.CylinderGeometry(.35,.35,.07,32),new THREE.MeshStandardMaterial({color:0xd9b35b,metalness:.85,roughness:.25}));
    c.position.set((Math.random()-.5)*24,1.5+Math.random()*7,-2-Math.random()*10);
    c.rotation.x=Math.PI/2;c.userData.s=Math.random()*6;sc.add(c);coins.push(c);
}

const card=document.getElementById('card');
let mx=0,my=0,camZ=14;
addEventListener('pointermove',e=>{
    mx=e.clientX/innerWidth-.5;
    my=e.clientY/innerHeight-.5;
    if(innerWidth>768){
        card.style.setProperty('--ry',mx*12+'deg');
        card.style.setProperty('--rx',-my*12+'deg');
    }
});

function sz(){
    r.setSize(innerWidth,innerHeight,false);
    cam.aspect=innerWidth/innerHeight;
    camZ=cam.aspect<1?18:14;
    cam.position.z=camZ;
    cam.updateProjectionMatrix();
}
addEventListener('resize',sz);sz();

const red=matchMedia('(prefers-reduced-motion: reduce)').matches,t0=performance.now();
(function loop(n){
    const t=(n-t0)/1000;
    rows.forEach((g,i)=>{const sp=red?0:(.6+i*.25);g.position.x=-((t*sp)%g.userData.len)-8+(i%2)*4});
    coins.forEach(c=>{c.rotation.z=t*1.5+c.userData.s;if(!red)c.position.y+=Math.sin(t+c.userData.s)*.004});
    cam.position.x+=(mx*3-cam.position.x)*.05;
    cam.position.y+=((4-my*2)-cam.position.y)*.05;
    cam.position.z=camZ;
    cam.lookAt(0,2.5,-6);
    r.render(sc,cam);
    requestAnimationFrame(loop);
})(t0);
})();
</script>
</body>
</html>
