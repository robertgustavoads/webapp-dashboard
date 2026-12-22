<?php
/** @var array $client  @var array $R  @var string $agency */
$cur = $client['currency'];
$prim = preg_match('/^#[0-9a-fA-F]{6}$/', $client['color_primary']) ? $client['color_primary'] : '#0a1464';
$acc2 = preg_match('/^#[0-9a-fA-F]{6}$/', $client['color_accent']) ? $client['color_accent'] : '#f6bd2a';
$json = json_encode(['R' => $R, 'C' => ['name' => $client['name'], 'ig' => $client['ig_username'], 'cur' => $cur, 'agency' => $agency]],
  JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
?><!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title><?= h($client['name']) ?> · Relatório de mídia</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700;800&family=Onest:wght@400;500;600&display=swap" rel="stylesheet">
<style>
:root{color-scheme:light;--prim:<?= $prim ?>;--gold:<?= $acc2 ?>;--bg:#fff;--ink:#121733;--mut:#5b6185;--line:#e3e6f0;--soft:#f5f6fa;--tint:color-mix(in srgb,var(--prim) 9%,#fff);--acc:var(--prim);--acc2:color-mix(in srgb,var(--gold) 80%,#000);--deep:var(--prim);--box:color-mix(in srgb,var(--prim) 78%,#fff 0%);--box:color-mix(in srgb,var(--prim),#fff 12%)}
*{box-sizing:border-box;min-width:0}
body{margin:0;background:var(--bg);color:var(--ink);font:16px/1.55 Onest,system-ui,sans-serif;overflow-x:clip}
h1,h2,h3,.num{font-family:Outfit,Onest,sans-serif;letter-spacing:-.01em}
h2{font-size:clamp(24px,3vw,32px);line-height:1.1;margin:0 0 6px;text-wrap:balance}h3{font-size:17px;margin:0 0 10px}
.band{padding:clamp(28px,4vw,56px) max(5vw,16px)}.wrap{max-width:1240px;margin:0 auto}
.lede{color:var(--mut);margin:0 0 24px;max-width:72ch}
.fig{position:relative;min-height:280px}.fig>svg{position:absolute;inset:0;width:100%;height:100%}
.scroll{overflow-x:auto}html{scroll-padding-top:72px}
table{border-collapse:collapse;width:100%;font-size:14px}th,td{padding:9px 10px;border-bottom:1px solid var(--line);text-align:right;white-space:nowrap}
th:first-child,td:first-child{text-align:left;white-space:normal}th{font-weight:600;color:var(--mut);font-size:13px}
a{color:var(--acc)}.small{font-size:13px;color:var(--mut)}
.tag{display:inline-block;font-size:12px;padding:2px 8px;border-radius:99px;background:var(--tint);color:var(--acc);font-weight:600}
@media (prefers-reduced-motion:reduce){*,*::before,*::after{animation:none!important;transition:none!important}}
@media(max-width:600px){table{font-size:13px}.stack thead{display:none}.stack tr{display:grid;padding-block:10px;border-bottom:1px solid var(--line)}.stack td{display:flow-root;border:0;padding:3px 0;padding-inline-start:9em;text-align:start;white-space:normal}.stack td::before{content:attr(data-l);float:inline-start;width:8.5em;margin-inline-start:-9em;color:var(--mut)}.stack td:empty{display:none}}
.nav{position:sticky;top:0;z-index:10;background:var(--deep);border-bottom:1px solid rgba(255,255,255,.12)}
.nav .wrap{display:flex;gap:6px;align-items:center;overflow-x:auto;padding:8px max(5vw,16px)}
.nav .brand{color:var(--gold);font:700 14px Outfit,Onest,sans-serif;margin-right:10px;white-space:nowrap}
.nav a{flex:none;color:#eef0fa;text-decoration:none;font-weight:600;font-size:14px;padding:0 14px;min-height:40px;display:inline-flex;align-items:center;border-radius:99px}
.nav a[aria-current=page]{background:var(--gold);color:var(--prim)}.nav a:focus-visible{outline:3px solid var(--gold);outline-offset:2px}
.hero{background:var(--deep);color:#f4f5fb}
.hero .who{font-weight:600;color:var(--gold);font-size:14px}
.hero h1{font-size:clamp(30px,4.2vw,48px);line-height:1.06;margin:12px 0 10px;max-width:26ch;text-wrap:balance}
.hero p{color:rgba(255,255,255,.78);max-width:66ch;margin:0}
.hgrid{display:grid;grid-template-columns:minmax(0,1.25fr) minmax(0,1fr);gap:clamp(20px,3vw,40px);margin-top:28px;align-items:stretch}
.chartbox{background:rgba(255,255,255,.07);border-radius:14px;padding:16px 16px 8px;display:flex;flex-direction:column}.chartbox .fig{flex:1}
.lg{display:flex;gap:16px;font-size:13px;color:rgba(255,255,255,.78);flex-wrap:wrap}.lg i{display:inline-block;width:10px;height:10px;border-radius:2px;margin-right:6px;vertical-align:-1px}
.tip{position:absolute;pointer-events:none;background:#fff;color:#121733;border-radius:8px;padding:6px 9px;font-size:12px;box-shadow:0 4px 18px #0005;white-space:nowrap;display:none;z-index:3}
.kpis{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px;align-content:start}
.k{background:rgba(255,255,255,.07);border-radius:12px;padding:12px 14px}.k .l{font-size:13px;color:rgba(255,255,255,.78)}
.k .num{font-size:clamp(22px,2.4vw,30px);font-weight:800;color:#fff;line-height:1.15;white-space:nowrap}.k .s{font-size:12px;color:var(--gold)}
.k.hl{background:var(--gold)}.k.hl .l,.k.hl .s{color:rgba(0,0,0,.72)}.k.hl .num{color:var(--prim)}
@media(max-width:860px){.hgrid{grid-template-columns:minmax(0,1fr)}}
.mgrid{display:grid;grid-template-columns:repeat(auto-fit,minmax(130px,1fr));gap:10px;margin:16px 0}
.m{background:var(--soft);border-radius:10px;padding:10px 12px}.m .l{font-size:12px;color:var(--mut)}.m .num{font-size:22px;font-weight:800}
.up{color:#0b7a3b}.dn{color:#c0202b}
.alt{background:var(--soft)}.alt .m{background:var(--bg)}
.note{font-size:14px;color:var(--mut);background:var(--soft);border-left:3px solid var(--acc);padding:10px 14px;border-radius:0 8px 8px 0}
.alt .note{background:var(--bg)}
.duo{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:clamp(18px,3vw,36px)}
@media(max-width:760px){.duo{grid-template-columns:minmax(0,1fr)}}
.cmp td:first-child{font-weight:600}.cmp td.var{font-size:13px}
.cmp tr.grp td{background:var(--soft);font:700 13px Outfit,Onest,sans-serif;color:var(--acc);text-align:left}
.hb{display:grid;grid-template-columns:7.5em minmax(0,1fr) auto;gap:4px 10px;align-items:center;font-size:14px;margin:6px 0}
.hb .t{height:18px;background:var(--line);border-radius:4px;overflow:hidden}.hb .t div{height:100%;background:var(--acc);border-radius:4px}
.hb .v{font-variant-numeric:tabular-nums;white-space:nowrap;color:var(--mut)}.hb .v b{color:var(--ink)}
.pair{display:grid;grid-template-columns:4.5em minmax(0,1fr) 3.4em;gap:3px 10px;align-items:center;font-size:13px;margin:7px 0}
.pair .bars div{height:9px;border-radius:3px;margin:2px 0}.pair .a{background:var(--acc)}.pair .b{background:var(--acc2)}
.pair .v{color:var(--mut);text-align:right;font-variant-numeric:tabular-nums;line-height:1.25}
.lg2{display:flex;gap:16px;font-size:13px;color:var(--mut);flex-wrap:wrap;margin-bottom:6px}.lg2 i{display:inline-block;width:10px;height:10px;border-radius:2px;margin-right:6px}
.obj{font-size:11px;font-weight:600;padding:1px 6px;border-radius:99px;white-space:nowrap;background:var(--tint);color:var(--acc)}.obj.w{background:#e3f5ea;color:#0b7a3b}
.split{display:flex;height:34px;border-radius:8px;overflow:hidden;margin:8px 0 6px}.split div{display:grid;place-items:center;font-weight:700;font-size:13px;white-space:nowrap;overflow:hidden;color:#fff}
.tabs{display:flex;gap:8px;flex-wrap:wrap;margin:0 0 14px}
.tabs button,.lnk{font:600 14px Onest,sans-serif;min-height:44px;padding:0 16px;border-radius:99px;border:1px solid var(--line);background:var(--bg);color:var(--ink);cursor:pointer}
.bus{display:flex;align-items:center;gap:10px;margin-top:18px;padding-top:16px;border-top:1px solid var(--line);font-size:13px;color:var(--mut)}.bus b{color:var(--ink)}.blogo{width:26px;height:26px;border-radius:7px;background:linear-gradient(180deg,#F5A623,#E59601);color:#000;display:grid;place-items:center;font:800 16px Outfit,sans-serif}
.tabs button[aria-pressed=true]{background:var(--ink);color:var(--bg);border-color:var(--ink)}
.filt{display:flex;gap:8px;flex-wrap:wrap;align-items:center;margin:18px 0 4px}
.filt button{font:600 14px Onest,sans-serif;min-height:40px;padding:0 14px;border-radius:99px;border:1px solid rgba(255,255,255,.28);background:transparent;color:#fff;cursor:pointer}
.filt button[aria-pressed=true]{background:var(--gold);color:var(--prim);border-color:var(--gold)}
.filt button:focus-visible,.filt input:focus-visible{outline:3px solid var(--gold);outline-offset:2px}
.dates{display:none;gap:8px;align-items:center;color:rgba(255,255,255,.85);font-size:14px;flex-wrap:wrap}.dates.on{display:flex}
.dates input{font:500 14px Onest,sans-serif;min-height:40px;padding:0 10px;border-radius:10px;border:1px solid rgba(255,255,255,.28);background:rgba(255,255,255,.08);color:#fff;color-scheme:dark}
.per{font-size:14px;color:rgba(255,255,255,.78);margin:6px 0 0}
.k .d{font-size:12px;font-weight:600;margin-top:2px}.k .d.up{color:#86e3a6}.k .d.dn{color:#ffa3a3}.k .d.eq{color:rgba(255,255,255,.6)}
.k.hl .d.up{color:#0b6b33}.k.hl .d.dn{color:#a3121c}.k.hl .d.eq{color:rgba(0,0,0,.55)}
.funnel{display:grid;gap:10px;margin-top:14px}
.fstep{display:grid;grid-template-columns:11em minmax(0,1fr) 13em;gap:12px;align-items:center}
.fstep .bar{height:40px;border-radius:8px;background:var(--acc);display:flex;align-items:center;padding:0 12px;color:#fff;font:700 15px Outfit,sans-serif;white-space:nowrap;min-width:fit-content}
.fstep .rate{font-size:13px;color:var(--mut);text-align:right}.fstep .rate b{display:block;color:var(--ink);font-size:15px}
.fstep:nth-child(2) .bar{background:color-mix(in srgb,var(--acc) 75%,var(--gold))}.fstep:nth-child(3) .bar{background:var(--acc2)}
@media(max-width:640px){.fstep{grid-template-columns:minmax(0,1fr) 6.5em}.fstep .lbl{grid-column:1/-1;margin-bottom:-6px;font-weight:600}}
.mchips{display:flex;gap:8px;flex-wrap:wrap;margin:16px 0 0}
.mchips a{font:600 14px Onest,sans-serif;min-height:40px;padding:0 14px;border-radius:99px;border:1px solid rgba(255,255,255,.28);color:#fff;text-decoration:none;display:inline-flex;align-items:center}
.mchips a[aria-current=true]{background:var(--gold);color:var(--prim);border-color:var(--gold)}
.cmp2 td:first-child{font-weight:600}.var2{font-size:13px;font-weight:600}
@media(max-width:600px){.nav .brand{display:none}}
.flw{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:10px;margin-top:14px}
.flw .m .num small{font-size:13px;font-weight:600;color:var(--mut);margin-left:4px}
</style>
</head>
<body>
<nav class="nav" aria-label="Seções do relatório"><div class="wrap" id="navw"><span class="brand"><?= h($client['name']) ?></span></div></nav>
<main id="view"><div class="band hero"><div class="wrap"><p>Carregando o relatório…</p></div></div></main>
<footer class="band alt"><div class="wrap small" id="foot"></div><div class="wrap bus"><span class="blogo" aria-hidden="true">B</span><span>Relatório preparado pela <b><?= h($agency ?: "Bus Digital") ?></b> · <a href="https://busdigital.com.br" target="_blank" rel="noopener">busdigital.com.br</a></span></div></footer>
<script id="data" type="application/json"><?= $json ?></script>
<script>
{
const P=JSON.parse(document.getElementById('data').textContent),D=P.R,C=P.C,KEYS=D.KEYS,S=D.S,IG=D.IG,FOCUS=D.FOCUS;
const DAY=D.DAY,CAMPS=D.CAMPS,ADS=D.ADS,FIRST=D.FIRST,LAST=D.LAST,LOADED=DAY.length?DAY[0][0]:FIRST;
const MNAME=['janeiro','fevereiro','março','abril','maio','junho','julho','agosto','setembro','outubro','novembro','dezembro'];
const mi=k=>+k.slice(5,7)-1,MN=k=>MNAME[mi(k)],MC=k=>MN(k)[0].toUpperCase()+MN(k).slice(1),MS=k=>MC(k).slice(0,3);
const dim=k=>new Date(+k.slice(0,4),mi(k)+1,0).getDate(),partial=k=>D.M[k].ndays<dim(k);
const MCx=k=>MC(k)+(partial(k)?' (até '+D.M[k].ndays+')':'');
const nf=new Intl.NumberFormat('pt-BR'),n=v=>nf.format(Math.round(v));
const SYM={BRL:'R$ ',EUR:'€ ',USD:'US$ '}[C.cur]||(C.cur+' ');
const money=v=>SYM+v.toLocaleString('pt-BR',{minimumFractionDigits:2,maximumFractionDigits:2}),money3=v=>SYM+v.toLocaleString('pt-BR',{minimumFractionDigits:3,maximumFractionDigits:3});
const pc=v=>(v*100).toLocaleString('pt-BR',{maximumFractionDigits:1})+'%',pc2=v=>(v*100).toLocaleString('pt-BR',{minimumFractionDigits:2,maximumFractionDigits:2})+'%';
const esc=s=>String(s).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c])),safe=u=>/^https:\/\//.test(u)?esc(u):'#';
const kil=v=>v>=1e6?(v/1e6).toLocaleString('pt-BR',{maximumFractionDigits:2})+' mi':v>=1e4?(v/1e3).toLocaleString('pt-BR',{maximumFractionDigits:1})+' mil':n(v);
const sg=v=>(v>0?'+':v<0?'−':'')+n(Math.abs(v)),fmt=t=>t=='REELS'?'Reels':t=='CARROSSEL'?'Carrossel':'Imagem';
const view=document.getElementById('view');let ros=[];
const mbox=a=>a.map(x=>`<div class="m"><div class="l">${x[0]}</div><div class="num">${x[1]}</div></div>`).join('');
const css=getComputedStyle(document.documentElement),GOLD=css.getPropertyValue('--gold').trim()||'#f6bd2a';
const dark={grid:'rgba(255,255,255,.14)',c1:GOLD,c2:'#9ec5ff',tx:'rgba(255,255,255,.78)'};
const hasConv=DAY.some(r=>r[14]>0),W=FOCUS==='whatsapp'&&hasConv;
const cleanAd=s=>String(s).replace(/^Post do Instagram:\s*/,'');
const OB=o=>o=='WPP'?'<span class="obj w">WhatsApp</span>':o=='LINK'?'<span class="obj">Clique / perfil</span>':o=='SITE'?'<span class="obj">Site</span>':'<span class="obj">Engajamento</span>';

/* ---------- datas ---------- */
const P2=x=>String(x).padStart(2,'0');
const toD=s=>new Date(Date.UTC(+s.slice(0,4),+s.slice(5,7)-1,+s.slice(8,10)));
const iso=d=>d.getUTCFullYear()+'-'+P2(d.getUTCMonth()+1)+'-'+P2(d.getUTCDate());
const add=(s,k)=>{const d=toD(s);d.setUTCDate(d.getUTCDate()+k);return iso(d)};
const days=(a,b)=>Math.round((toD(b)-toD(a))/864e5)+1;
const dm=s=>s.slice(8,10)+'/'+s.slice(5,7),dmy=s=>dm(s)+'/'+s.slice(0,4);
const monthEnd=s=>{const d=toD(s.slice(0,7)+'-01');d.setUTCMonth(d.getUTCMonth()+1);d.setUTCDate(0);return iso(d)};
const clampR=(a,b)=>{a=a<FIRST?FIRST:a>LAST?LAST:a;b=b>LAST?LAST:b<FIRST?FIRST:b;return a<=b?[a,b]:[b,a]};
const thisM=LAST.slice(0,7)+'-01',prevM=add(thisM,-1).slice(0,7)+'-01';
const PRE=[['7','Últimos 7 dias',()=>clampR(add(LAST,-6),LAST)],['30','Últimos 30 dias',()=>clampR(add(LAST,-29),LAST)],['mes','Este mês',()=>clampR(thisM,LAST)],
 ['ant','Mês passado',()=>clampR(prevM,monthEnd(prevM))],['tudo','Todo o período',()=>[FIRST,LAST]]];
let RANGE={p:'30',a:null,b:null};
function setPreset(p){const x=PRE.find(q=>q[0]==p);if(x){const[a,b]=x[2]();RANGE={p,a,b}}}
setPreset('30');

/* ---------- soma dos dados diários ---------- */
const F={sp:3,im:4,en:5,re:6,co:7,sa:8,sh:9,vv:10,th:11,cl:12,pr:13,cv:14};
function agg(a,b){const t={sp:0,im:0,en:0,re:0,co:0,sa:0,sh:0,vv:0,th:0,cl:0,pr:0,cv:0,wsp:0,wim:0,wcl:0,wcv:0},byDay={},byC={},byA={};
 for(const r of DAY){if(r[0]<a||r[0]>b)continue;const isW=CAMPS[r[1]][1]==='WPP';
  for(const k in F)t[k]+=r[F[k]];if(isW){t.wsp+=r[3];t.wim+=r[4];t.wcl+=r[12];t.wcv+=r[14]}
  const d=byDay[r[0]]||(byDay[r[0]]={sp:0,cv:0,en:0,wsp:0});d.sp+=r[3];d.cv+=r[14];d.en+=r[5];if(isW)d.wsp+=r[3];
  const c=byC[r[1]]||(byC[r[1]]={sp:0,im:0,cl:0,en:0,pr:0,cv:0,re:0,co:0,sa:0,sh:0});c.sp+=r[3];c.im+=r[4];c.cl+=r[12];c.en+=r[5];c.pr+=r[13];c.cv+=r[14];c.re+=r[6];c.co+=r[7];c.sa+=r[8];c.sh+=r[9];
  const x=byA[r[2]]||(byA[r[2]]={sp:0,im:0,cl:0,en:0,pr:0,cv:0,th:0,vv:0});x.sp+=r[3];x.im+=r[4];x.cl+=r[12];x.en+=r[5];x.pr+=r[13];x.cv+=r[14];x.th+=r[11];x.vv+=r[10]}
 t.cpc=t.cv?(t.wsp||t.sp)/t.cv:null;t.cpm=t.im?t.sp/t.im*1000:null;t.ctr=t.im?t.cl/t.im:null;t.cpe=t.en?t.sp/t.en:null;t.inter=t.re+t.co+t.sa+t.sh;
 return {t,byDay,byC,byA}}

/* ---------- gráficos ---------- */
function barsLine(box,labels,bars,line,opt){const svg=box.querySelector('svg'),tip=box.querySelector('.tip');
 const draw=()=>{const W=box.clientWidth,H=box.clientHeight;if(W<120||H<80)return;const m={l:62,r:56,t:12,b:26},w=W-m.l-m.r,h=H-m.t-m.b,N=labels.length,bw=w/Math.max(N,1);
  const mb=Math.max(...bars,1)*1.1,ml=Math.max(...line,opt.lmin||1)*1.1,y1=v=>m.t+h-v/mb*h,y2=v=>m.t+h-v/ml*h,x=i=>m.l+i*bw+bw/2;let s='';
  for(let g=0;g<=4;g++){const yy=m.t+h-g/4*h;s+=`<line x1="${m.l}" x2="${W-m.r}" y1="${yy}" y2="${yy}" stroke="${opt.grid}"/><text x="${m.l-6}" y="${yy+4}" fill="${opt.c1}" font-size="11" text-anchor="end">${(opt.f1||kil)(mb*g/4)}</text><text x="${W-m.r+6}" y="${yy+4}" fill="${opt.c2}" font-size="11">${(opt.f2||kil)(ml*g/4)}</text>`}
  const every=Math.max(1,Math.ceil(N/(W/52)));
  bars.forEach((v,i)=>{s+=`<rect x="${x(i)-bw*.36}" y="${y1(v)}" width="${bw*.72}" height="${m.t+h-y1(v)}" rx="2" fill="${opt.c1}" opacity=".92"/>`;if(i%every==0)s+=`<text x="${x(i)}" y="${H-7}" fill="${opt.tx}" font-size="11" text-anchor="middle">${labels[i]}</text>`});
  const pts=line.map((v,i)=>v==null?null:x(i)+','+y2(v));let seg=[];const segs=[];pts.forEach(p=>{if(p)seg.push(p);else if(seg.length){segs.push(seg);seg=[]}});if(seg.length)segs.push(seg);
  segs.forEach(sg_=>s+=`<polyline fill="none" stroke="${opt.c2}" stroke-width="2.5" points="${sg_.join(' ')}"/>`);
  line.forEach((v,i)=>{if(v!=null)s+=`<circle cx="${x(i)}" cy="${y2(v)}" r="${N>20?2.5:4}" fill="${opt.c2}"/>`});
  labels.forEach((l,i)=>s+=`<rect data-i="${i}" x="${m.l+i*bw}" y="${m.t}" width="${bw}" height="${h}" fill="transparent"/>`);svg.innerHTML=s};
 const ro=new ResizeObserver(draw);ro.observe(box);ros.push(ro);
 svg.addEventListener('pointermove',e=>{const i=e.target.dataset?.i;if(i==null){tip.style.display='none';return}const bx=box.getBoundingClientRect();tip.innerHTML=opt.tip(+i);tip.style.display='block';tip.style.left=Math.max(4,Math.min(e.clientX-bx.left+10,bx.width-tip.offsetWidth-4))+'px';tip.style.top=Math.max(0,e.clientY-bx.top-56)+'px'});
 svg.addEventListener('pointerleave',()=>tip.style.display='none')}

function folChart(box){const svg=box.querySelector('svg'),tip=box.querySelector('.tip'),K=KEYS.filter(k=>S[k].fol!=null);
 const draw=()=>{const W=box.clientWidth,H=box.clientHeight;if(W<120||H<80||!K.length)return;const m={l:46,r:14,t:16,b:30},w=W-m.l-m.r,h=H-m.t-m.b,gw=w/K.length;
  const mx=Math.max(...K.map(k=>S[k].fol),1)*1.15,mn=-Math.max(Math.max(...K.map(k=>S[k].unf))*1.15,mx*.2),y=v=>m.t+(mx-v)/(mx-mn)*h;let s='';
  [mn,0,mx/2,mx].forEach(v=>{s+=`<line x1="${m.l}" x2="${W-m.r}" y1="${y(v)}" y2="${y(v)}" stroke="rgba(255,255,255,${v==0?.4:.14})"/><text x="${m.l-6}" y="${y(v)+4}" fill="rgba(255,255,255,.78)" font-size="11" text-anchor="end">${sg(Math.round(v/(mx>500?100:10))*(mx>500?100:10))}</text>`});
  K.forEach((k,i)=>{const x0=m.l+i*gw,bw=Math.min(gw*.26,44),c=x0+gw/2;
   s+=`<rect x="${c-bw-3}" y="${y(S[k].fol)}" width="${bw}" height="${y(0)-y(S[k].fol)}" rx="3" fill="${GOLD}"/><rect x="${c+3}" y="${y(0)}" width="${bw}" height="${y(-S[k].unf)-y(0)}" rx="3" fill="rgba(255,255,255,.4)"/>`;
   s+=`<text x="${c}" y="${H-8}" fill="#fff" font-size="12" font-weight="600" text-anchor="middle">${MS(k)}${partial(k)?'*':''}</text><rect data-i="${i}" x="${x0}" y="${m.t}" width="${gw}" height="${h}" fill="transparent"/>`});
  s+=`<polyline fill="none" stroke="#9ec5ff" stroke-width="3" points="${K.map((k,i)=>(m.l+i*gw+gw/2)+','+y(S[k].net)).join(' ')}" pointer-events="none"/>`;
  K.forEach((k,i)=>{const cx=m.l+i*gw+gw/2,cy=y(S[k].net);s+=`<circle cx="${cx}" cy="${cy}" r="6" fill="#9ec5ff" pointer-events="none"/><text x="${cx}" y="${cy-12}" fill="#9ec5ff" font-size="13" font-weight="700" text-anchor="middle" pointer-events="none">${sg(S[k].net)}</text>`});svg.innerHTML=s};
 const ro=new ResizeObserver(draw);ro.observe(box);ros.push(ro);
 svg.addEventListener('pointermove',e=>{const i=e.target.dataset?.i;if(i==null){tip.style.display='none';return}const k=K[i],bx=box.getBoundingClientRect();tip.innerHTML=`<b>${MCx(k)}</b><br>Novos: ${n(S[k].fol)} · Saíram: ${n(S[k].unf)}<br>Saldo: ${sg(S[k].net)}`;tip.style.display='block';tip.style.left=Math.max(4,Math.min(e.clientX-bx.left+10,bx.width-tip.offsetWidth-4))+'px';tip.style.top=Math.max(0,e.clientY-bx.top-60)+'px'});
 svg.addEventListener('pointerleave',()=>tip.style.display='none')}

/* ---------- navegação ---------- */
const TABS=[['anuncios',W?'WhatsApp e anúncios':'Anúncios']].concat(IG?[['instagram','Instagram']]:[]).concat([['publico','Público']]);
if(FOCUS==='instagram'&&IG)TABS.unshift(TABS.splice(1,1)[0]);
document.getElementById('navw').insertAdjacentHTML('beforeend',TABS.map(t=>`<a href="#${t[0]}">${t[1]}</a>`).join(''));
document.getElementById('foot').innerHTML=`<b>Fontes:</b> Meta Ads${IG?` e Instagram Insights${C.ig?' (@'+esc(C.ig)+')':''}`:''}, extraídos via Stract. Dados até ${dmy(LAST)}. O filtro de datas vale para investimento, conversas, cliques, impressões e engajamentos, que podem ser somados dia a dia. Alcance e números do Instagram contam pessoas únicas, por isso aparecem por mês.${hasConv?' Conversas = conversas iniciadas pelo WhatsApp; o custo por conversa considera o investimento das campanhas de WhatsApp.':''} Engajamento é a métrica do Meta e inclui reproduções de vídeo de 3s.`;

/* ---------- aba Anúncios ---------- */
const delta=(c,p,inv,has)=>{if(!has||p==null||c==null)return '';if(!p)return c?'<div class="d eq">sem base no período anterior</div>':'';const x=c/p-1;if(Math.abs(x)<.005)return '<div class="d eq">= período anterior</div>';const good=inv?x<0:x>0;return `<div class="d ${good?'up':'dn'}">${x>0?'▲':'▼'} ${pc(Math.abs(x))} vs período anterior</div>`};
const kbx=a=>a.map(k=>`<div class="k${k[3]?' hl':''}"><div class="l">${k[0]}</div><div class="num">${k[1]}</div><div class="s">${k[2]||''}</div>${k[4]||''}</div>`).join('');
function fullMonth(a,b){const k=a.slice(0,7);if(a!==k+'-01'||b.slice(0,7)!==k)return null;if(b===monthEnd(a)||(b===LAST&&k===LAST.slice(0,7)))return KEYS.includes(k)?k:null;return null}

function anuncios(){const{a,b,p}=RANGE,N=days(a,b),pa=add(a,-N),pb=add(a,-1);
 const A=agg(a,b),B=agg(pa,pb),t=A.t,q=B.t,fm=fullMonth(a,b);
 if(!DAY.length)return `<header class="band hero"><div class="wrap"><div class="who">${esc(C.name)}</div><h1>Sem veiculação de anúncios no período do painel</h1></div></header>`;
 const hp=pa>=D.FROM;
 let kp;
 if(W||(FOCUS==='balanced'&&hasConv))kp=[["Conversas no WhatsApp",n(t.cv),t.wsp?money(t.wsp)+' nas campanhas de WhatsApp':'',1,delta(t.cv,q.cv,0,hp)],
  ["Custo por conversa",t.cpc!=null?money(t.cpc):'—','investimento ÷ conversas',0,delta(t.cpc,q.cpc,1,hp)],
  ["Investimento",money(t.sp),N+' dias',0,delta(t.sp,q.sp,0,hp)],["Cliques no link",n(t.cl),t.ctr!=null?'CTR '+pc2(t.ctr):'',0,delta(t.cl,q.cl,0,hp)],
  ["Impressões",kil(t.im),t.cpm!=null?'CPM '+money(t.cpm):'',0,delta(t.im,q.im,0,hp)],
  fm&&D.MREACH[fm]?["Alcance",kil(D.MREACH[fm]),'pessoas únicas em '+MN(fm)]:["Visitas ao perfil",n(t.pr),'vindas dos anúncios',0,delta(t.pr,q.pr,0,hp)],
  ["Engajamentos",kil(t.en),t.cpe!=null?money3(t.cpe)+' por engajamento':'',0,delta(t.en,q.en,0,hp)],["CPM",t.cpm!=null?money(t.cpm):'—','custo por mil impressões',0,delta(t.cpm,q.cpm,1,hp)]];
 else kp=[["Investimento",money(t.sp),N+' dias',1,delta(t.sp,q.sp,0,hp)],["Engajamentos",kil(t.en),t.cpe!=null?money3(t.cpe)+' por engajamento':'',0,delta(t.en,q.en,0,hp)],
  ["Visitas ao perfil",n(t.pr),'vindas dos anúncios',0,delta(t.pr,q.pr,0,hp)],["Interações",n(t.inter),'reações, coment., salv. e compart.',0,delta(t.inter,q.inter,0,hp)],
  ["Impressões",kil(t.im),t.cpm!=null?'CPM '+money(t.cpm):'',0,delta(t.im,q.im,0,hp)],fm&&D.MREACH[fm]?["Alcance",kil(D.MREACH[fm]),'pessoas únicas em '+MN(fm)]:["ThruPlays",kil(t.th),'vídeos assistidos até o fim ou 15s',0,delta(t.th,q.th,0,hp)]]
  .concat(hasConv?[["Conversas no WhatsApp",n(t.cv),t.cpc!=null?money(t.cpc)+' por conversa':'',0,delta(t.cv,q.cv,0,hp)]]:[]).concat([["Cliques no link",n(t.cl),t.ctr!=null?'CTR '+pc2(t.ctr):'',0,delta(t.cl,q.cl,0,hp)]]);
 const title=(W||(FOCUS==='balanced'&&hasConv))?`${n(t.cv)} conversas no WhatsApp${t.cpc!=null?` a ${money(t.cpc)} cada`:''}`:`${money(t.sp)} investidos e ${kil(t.en)} engajamentos`;
 // funil
 const useW=t.wsp>0,fi=useW?t.wim:t.im,fc=useW?t.wcl:t.cl,fv=useW?t.wcv:t.cv;
 const fun=hasConv&&fi?`<section class="band"><div class="wrap"><h2>Funil ${useW?'das campanhas de WhatsApp':'dos anúncios'}</h2>
  <p class="lede">De quem viu o anúncio até quem chamou no WhatsApp, no período escolhido.</p>
  <div class="funnel">${[['Impressões',fi,null,''],['Cliques no link',fc,fi?fc/fi:null,'dos que viram clicaram (CTR)'],['Conversas iniciadas',fv,fc?fv/fc:null,'dos cliques viraram conversa']].map((s,i)=>{const w=Math.max(8,Math.sqrt(s[1]/(fi||1))*100);return `<div class="fstep"><span class="lbl">${s[0]}</span><div><div class="bar" style="width:${w}%">${n(s[1])}</div></div><span class="rate">${s[2]!=null?`<b>${pc2(s[2])}</b>${s[3]}`:''}</span></div>`}).join('')}</div>
  ${fv?`<p class="small" style="margin-top:12px">Custo por clique: ${fc?money((useW?t.wsp:t.sp)/fc):'—'} · custo por conversa: ${money((useW?t.wsp:t.sp)/fv)}</p>`:''}
 </div></section>`:'';
 // comparação
 const rows=[["Investimento",t.sp,q.sp,money,0]].concat(hasConv?[["Conversas no WhatsApp",t.cv,q.cv,n,0],["Custo por conversa",t.cpc,q.cpc,money,1]]:[]).concat([["Cliques no link",t.cl,q.cl,n,0],["CTR",t.ctr,q.ctr,pc2,0],["Impressões",t.im,q.im,n,0],["CPM",t.cpm,q.cpm,money,1],["Engajamentos",t.en,q.en,n,0],["Visitas ao perfil",t.pr,q.pr,n,0],["ThruPlays",t.th,q.th,n,0]]);
 const vv=(c,p,inv)=>{if(c==null||p==null||!p)return '<span class="small">—</span>';const x=c/p-1,good=inv?x<=0:x>=0;return `<span class="var2 ${good?'up':'dn'}">${x>=0?'▲':'▼'} ${pc(Math.abs(x))}</span>`};
 const cmp=`<section class="band alt"><div class="wrap"><h2>Comparação com o período anterior</h2>
  <p class="lede">${hp?`${dmy(a)} a ${dmy(b)} contra os ${N} dias anteriores (${dmy(pa)} a ${dmy(pb)}). Em verde, a variação favorável; nos custos, cair é bom.`:'Não há dados do período anterior para comparar.'}</p>
  ${hp?`<div class="scroll"><table class="cmp2 stack"><thead><tr><th>Métrica</th><th>${dm(a)} a ${dm(b)}</th><th>${dm(pa)} a ${dm(pb)}</th><th>Variação</th></tr></thead><tbody>${rows.map(r=>`<tr><td>${r[0]}</td><td><b>${r[1]==null?'—':r[3](r[1])}</b></td><td>${r[2]==null?'—':r[3](r[2])}</td><td>${vv(r[1],r[2],r[4])}</td></tr>`).join('')}</tbody></table></div>`:''}
 </div></section>`;
 // seguidores no Instagram (mês a mês)
 const km=KEYS.filter(k=>k+'-01'<=b&&monthEnd(k+'-01')>=a&&S[k].fol!=null);
 const fol=IG&&km.length?`<section class="band"><div class="wrap"><h2>Seguidores no Instagram</h2>
  <p class="lede">O Instagram informa seguidores por mês. Aqui estão os meses que entram no período escolhido; o detalhe completo está na aba <a href="#instagram">Instagram</a>.</p>
  <div class="flw">${km.map(k=>`<div class="m"><div class="l">${MCx(k)}</div><div class="num">${sg(S[k].net)}<small>saldo</small></div><div class="small">+${n(S[k].fol)} novos · −${n(S[k].unf)} saíram</div></div>`).join('')}${D.NOW?`<div class="m"><div class="l">Seguidores hoje</div><div class="num">${n(D.NOW)}</div></div>`:''}</div>
 </div></section>`:'';
 const head=`<header class="band hero"><div class="wrap">
  <div class="who">${esc(C.name)} · ${W?'Resultados no WhatsApp':'Anúncios no Meta'}</div>
  <div class="filt" role="group" aria-label="Período">${PRE.map(x=>`<button data-pre="${x[0]}" aria-pressed="${p==x[0]}">${x[1]}</button>`).join('')}<button data-pre="custom" aria-pressed="${p=='custom'}">Personalizado</button>
   <span class="dates${p=='custom'?' on':''}"><label>De <input type="date" id="da" value="${a}" min="${FIRST}" max="${LAST}"></label><label>até <input type="date" id="db" value="${b}" min="${FIRST}" max="${LAST}"></label></span></div>
  <p class="per">${dmy(a)} a ${dmy(b)} · ${N} ${N>1?'dias':'dia'}${hp?` · comparado com ${dmy(pa)} a ${dmy(pb)}`:''}</p>
  <h1>${title}</h1>
  <div class="hgrid"><div class="chartbox"><div class="lg">${W||(FOCUS==='balanced'&&hasConv)?`<span><i style="background:${GOLD}"></i>Conversas</span><span><i style="background:#9ec5ff;border-radius:50%"></i>Custo por conversa</span>`:`<span><i style="background:${GOLD}"></i>Investimento</span><span><i style="background:#9ec5ff;border-radius:50%"></i>Engajamentos</span>`}</div><div class="fig" id="ch" style="min-height:300px"><svg></svg><div class="tip"></div></div></div>
  <div class="kpis">${kbx(kp)}</div></div>
 </div></header>`;
 return head+fun+`<section class="band alt"><div class="wrap" id="rank"></div></section>`+`<section class="band"><div class="wrap" id="camps"></div></section>`+cmp+fol}

function wireAnuncios(){const{a,b}=RANGE,A=agg(a,b),t=A.t,conv=W||(FOCUS==='balanced'&&hasConv);
 document.querySelectorAll('[data-pre]').forEach(x=>x.addEventListener('click',()=>{const p=x.dataset.pre;if(p==='custom'){RANGE.p='custom';go()}else{setPreset(p);go()}}));
 const da=document.getElementById('da'),db=document.getElementById('db');
 [da,db].forEach(el=>el&&el.addEventListener('change',()=>{if(!da.value||!db.value)return;const[x,y]=clampR(da.value,db.value);RANGE={p:'custom',a:x,b:y};go()}));
 // gráfico diário (semanal quando o período é longo)
 const N=days(a,b),wk=N>62,lab=[],bars=[],line=[],tipd=[];
 for(let d=a;d<=b;d=add(d,wk?7:1)){let sp=0,cv=0,en=0,ws=0;const e=wk?(add(d,6)>b?b:add(d,6)):d;for(let x=d;x<=e;x=add(x,1)){const r=A.byDay[x];if(r){sp+=r.sp;cv+=r.cv;en+=r.en;ws+=r.wsp}}
  lab.push(dm(d));tipd.push([d,e,sp,cv,en,ws]);if(conv){bars.push(cv);line.push(cv?(ws||sp)/cv:null)}else{bars.push(sp);line.push(en)}}
 barsLine(document.getElementById('ch'),lab,bars,line,{...dark,f1:conv?n:v=>SYM.trim()+' '+kil(v),f2:conv?v=>SYM.trim()+' '+v.toLocaleString('pt-BR',{maximumFractionDigits:v<10?2:0}):kil,
  tip:i=>{const[d,e,sp,cv,en,ws]=tipd[i];return `<b>${d===e?dmy(d):dm(d)+' a '+dm(e)}</b><br>${money(sp)} investidos${hasConv?`<br>${n(cv)} conversas${cv?' · '+money((ws||sp)/cv)+' cada':''}`:''}<br>${n(en)} engajamentos`}});
 // ranking de anúncios
 const ads=Object.entries(A.byA).map(([i,x])=>({i:+i,...x})).filter(x=>x.sp>0);
 const SORTS=(conv?[['cpc','Custo por conversa'],['cv','Conversas']]:[]).concat([['sp','Investimento'],['en','Engajamentos'],['cl','Cliques']]);let srt=SORTS[0][0];
 const rk=document.getElementById('rank');
 const drawR=()=>{const L=[...ads].sort((x,y)=>{if(srt==='cpc'){const cx=x.cv?x.sp/x.cv:Infinity,cy=y.cv?y.sp/y.cv:Infinity;return cx-cy||y.sp-x.sp}return y[srt]-x[srt]}).slice(0,15);
  rk.innerHTML=`<h2>Ranking de anúncios</h2><p class="lede">${conv?'Quais anúncios trazem conversas mais baratas no período. Anúncios sem conversa aparecem no fim.':'Anúncios com mais resultado no período.'}</p>
  <div class="tabs" role="group" aria-label="Ordenar anúncios">${SORTS.map(s=>`<button data-s="${s[0]}" aria-pressed="${s[0]==srt}">${s[1]}</button>`).join('')}</div>
  <div class="scroll"><table class="stack"><thead><tr><th>Anúncio</th><th>Investido</th>${hasConv?'<th>Conversas</th><th>Custo/conversa</th>':''}<th>Cliques</th><th>CTR</th><th>Engajamentos</th><th>Visitas ao perfil</th><th>Post</th></tr></thead><tbody>
  ${L.map((x,j)=>{const ad=ADS[x.i];return `<tr><td><b>${j+1}. ${esc(cleanAd(ad[0]))}</b><br><span class="small">${esc(CAMPS[ad[1]][0])}</span></td><td>${money(x.sp)}</td>${hasConv?`<td>${x.cv?n(x.cv):'—'}</td><td>${x.cv?'<b>'+money(x.sp/x.cv)+'</b>':'—'}</td>`:''}<td>${n(x.cl)}</td><td>${x.im?pc2(x.cl/x.im):'—'}</td><td>${n(x.en)}</td><td>${n(x.pr)}</td><td>${ad[2]?`<a href="${safe(ad[2])}" target="_blank" rel="noopener">ver ↗</a>`:'—'}</td></tr>`}).join('')}</tbody></table></div>`;
  rk.querySelectorAll('[data-s]').forEach(x=>x.addEventListener('click',()=>{srt=x.dataset.s;drawR()}))};
 drawR();
 // campanhas
 const cs=Object.entries(A.byC).map(([i,x])=>({i:+i,...x})).filter(x=>x.sp>0).sort((x,y)=>y.sp-x.sp);
 document.getElementById('camps').innerHTML=`<h2>Campanhas</h2><div class="scroll"><table class="stack"><thead><tr><th>Campanha</th><th>Objetivo</th><th>Investido</th><th>Impressões</th><th>Cliques</th><th>Engajamentos</th><th>Visitas ao perfil</th>${hasConv?'<th>Conversas</th><th>Custo/conversa</th>':''}</tr></thead><tbody>
  ${cs.map(x=>`<tr><td>${esc(CAMPS[x.i][0])}</td><td>${OB(CAMPS[x.i][1])}</td><td>${money(x.sp)}</td><td>${n(x.im)}</td><td>${n(x.cl)}</td><td>${n(x.en)}</td><td>${n(x.pr)}</td>${hasConv?`<td>${x.cv?n(x.cv):'—'}</td><td>${x.cv?money(x.sp/x.cv):'—'}</td>`:''}</tr>`).join('')}
  <tr style="font-weight:700"><td>Total</td><td></td><td>${money(t.sp)}</td><td>${n(t.im)}</td><td>${n(t.cl)}</td><td>${n(t.en)}</td><td>${n(t.pr)}</td>${hasConv?`<td>${n(t.cv)}</td><td>${t.cpc!=null?money(t.cpc):'—'}</td>`:''}</tr></tbody></table></div>`}

/* ---------- aba Instagram (por mês) ---------- */
function instagram(k){const I=D.M[k].ig,Pp=D.M[k].posts,tp=[...Pp].sort((x,y)=>y[9]-x[9])[0];
 return `<header class="band hero"><div class="wrap">
  <div class="who">${esc(C.name)} · Instagram${C.ig?' @'+esc(C.ig):''}</div>
  <nav class="mchips" aria-label="Mês">${KEYS.filter(x=>D.M[x].ig).map(x=>`<a href="#instagram/${x}" aria-current="${x==k}">${MCx(x)}</a>`).join('')}</nav>
  <h1 style="margin-top:18px">${I?`Saldo de ${sg(I.follows-I.unfollows)} seguidores em ${MN(k)}`:`Sem dados do Instagram em ${MN(k)}`}</h1>
  <div class="hgrid"><div class="chartbox"><div class="lg"><span><i style="background:${GOLD}"></i>Novos seguidores</span><span><i style="background:rgba(255,255,255,.4)"></i>Deixaram de seguir</span><span><i style="background:#9ec5ff;border-radius:50%"></i>Saldo do mês</span></div><div class="fig" id="fol" style="min-height:300px"><svg></svg><div class="tip"></div></div></div>
  <div class="kpis">${I?kbx([["Novos seguidores",'+'+n(I.follows),MCx(k),1],["Deixaram de seguir",'−'+n(I.unfollows),'no mês'],["Saldo do mês",sg(I.follows-I.unfollows),'novos − saíram'],["Seguidores hoje",D.NOW?n(D.NOW):'—','total da conta'],
   ["Contas alcançadas",kil(I.reach),'pessoas únicas no mês'],["Visualizações",kil(I.views),'orgânico + pago'],["Interações",n(I.interactions),'curtidas, coment., compart., salv.'],["Contas engajadas",n(I.engaged),'pessoas únicas no mês']]):''}</div></div>
 </div></header>
 ${I?`<section class="band alt"><div class="wrap"><h2>Instagram em ${MN(k)}</h2>
  <p class="lede">Números da conta no mês, como o Instagram reporta (orgânico + pago). ${Pp.length} posts: ${Pp.filter(p=>p[1]=='REELS').length} Reels, ${Pp.filter(p=>p[1]=='CARROSSEL').length} carrosséis e ${Pp.filter(p=>p[1]=='IMAGEM').length} imagens.</p>
  <div class="mgrid">${mbox([["Curtidas",n(I.likes)],["Comentários",n(I.comments)],["Compartilhamentos",n(I.shares)],["Salvamentos",n(I.saves)],["Posts publicados",n(Pp.length)]])}</div>
  ${tp?`<h3 style="margin-top:24px">Post com mais interações: <a href="${safe(tp[10])}" target="_blank" rel="noopener">${esc(tp[2])}</a></h3><div class="mgrid">${mbox([["Interações",n(tp[9])],["Alcance",n(tp[3])],["Visualizações",n(tp[4])],["Curtidas",n(tp[5])],["Salvamentos",n(tp[7])],["Compartilhamentos",n(tp[8])]])}</div>`:''}
  ${Pp.length?`<h3 style="margin-top:30px">Posts de ${MN(k)}</h3>
  <div class="tabs" role="group" aria-label="Ordenar posts"><button data-p="9" aria-pressed="true">Interações</button><button data-p="3" aria-pressed="false">Alcance</button><button data-p="4" aria-pressed="false">Visualizações</button><button data-p="7" aria-pressed="false">Salvamentos</button><button data-p="8" aria-pressed="false">Compartilhamentos</button></div>
  <div class="scroll"><table class="stack" id="t-posts"><thead><tr><th>Post</th><th>Data</th><th>Formato</th><th>Alcance</th><th>Visualizações</th><th>Curtidas</th><th>Coment.</th><th>Salv.</th><th>Compart.</th><th>Interações</th></tr></thead><tbody></tbody></table></div>`:''}
 </div></section>`:''}
 <section class="band"><div class="wrap"><h2>Evolução mês a mês</h2><p class="lede">Contas alcançadas e interações da conta em cada mês.</p>
  <div class="chartbox" style="background:var(--deep)"><div class="lg"><span><i style="background:${GOLD}"></i>Contas alcançadas</span><span><i style="background:#9ec5ff;border-radius:50%"></i>Interações</span></div><div class="fig" id="igev"><svg></svg><div class="tip"></div></div></div>
 </div></section>`}
function wirePosts(k){const Pp=D.M[k].posts,tb=document.querySelector('#t-posts tbody');if(!tb)return;let ps=9;
 const r=()=>{tb.innerHTML=[...Pp].sort((a,b)=>b[ps]-a[ps]).map(p=>`<tr><td><a href="${safe(p[10])}" target="_blank" rel="noopener">${esc(p[2])}</a></td><td>${esc(p[0])}</td><td>${fmt(p[1])}</td><td>${n(p[3])}</td><td>${n(p[4])}</td><td>${n(p[5])}</td><td>${n(p[6])}</td><td>${n(p[7])}</td><td>${n(p[8])}</td><td><b>${n(p[9])}</b></td></tr>`).join('')};r();
 document.querySelectorAll('[data-p]').forEach(b=>b.addEventListener('click',()=>{ps=+b.dataset.p;document.querySelectorAll('[data-p]').forEach(x=>x.setAttribute('aria-pressed',x===b));r()}))}

/* ---------- aba Público ---------- */
function publico(){const{a,b}=RANGE,K=KEYS.filter(k=>k+'-01'<=b&&monthEnd(k+'-01')>=a);
 const PN={facebook:'Facebook',instagram:'Instagram',threads:'Threads',whatsapp:'WhatsApp',audience_network:'Audience Network'},PS={feed:'Feed',instagram_reels:'Reels',instagram_stories:'Stories',facebook_reels:'Reels',facebook_stories:'Stories',threads_feed:'Feed',status:'Status',instream_video:'Vídeo in-stream',instagram_explore_grid_home:'Explorar',marketplace:'Marketplace',facebook_profile_feed:'Feed do perfil',search:'Busca',instagram_search:'Busca',facebook_notification:'Notificações',facebook_reels_overlay:'Reels (sobreposição)',an_classic:'Clássico'};
 const ag={},gs={female:0,male:0,unknown:0},pl={};
 K.forEach(k=>{D.M[k].ag.forEach(r=>{gs[r[1]]=(gs[r[1]]||0)+r[2];if(r[0]=='Unknown')return;const o=ag[r[0]]||(ag[r[0]]=[0,0]);o[0]+=r[2];o[1]+=r[5]});
  D.M[k].pl.forEach(r=>{if(!PN[r[0]])return;const key=r[0]+'|'+r[1],o=pl[key]||(pl[key]=[r[0],r[1],0,0,0]);o[2]+=r[2];o[3]+=r[4];o[4]+=r[5]})});
 const ase=Object.values(ag).reduce((s,v)=>s+v[0],0)||1,ft=Object.values(D.F).reduce((s,v)=>s+v[0]+v[1]+v[2],0)||1,hasF=IG&&Object.keys(D.F).length;
 const ages=[...new Set([...Object.keys(D.F),...Object.keys(ag)])].sort(),pr=ages.map(k=>[k,D.F[k]?(D.F[k][0]+D.F[k][1]+D.F[k][2])/ft:0,ag[k]?ag[k][0]/ase:0]),mxp=Math.max(...pr.flatMap(r=>[r[1],r[2]]),.01);
 const gt=gs.female+gs.male+gs.unknown||1,pls=Object.values(pl).filter(r=>r[2]>=1).sort((x,y)=>y[2]-x[2]),pst=pls.reduce((s,r)=>s+r[2],0)||1;
 const per=K.length?(K.length>1?`${MN(K[0])} a ${MN(K[K.length-1])}`:MN(K[0])):'';
 return `<header class="band hero"><div class="wrap"><div class="who">${esc(C.name)} · Público</div><h1>Quem viu os anúncios${hasF?' e quem segue o perfil':''}</h1>
  <p>O Meta informa o público dos anúncios por mês. Aqui estão somados os meses do período escolhido na aba de anúncios: <b>${per||'—'}</b>.</p></div></header>
 <section class="band"><div class="wrap"><div class="duo">
  <div><h3>Faixa etária${hasF?': seguidores × investimento em anúncios':' do investimento em anúncios'}</h3>
   ${hasF?`<div class="lg2"><span><i style="background:var(--acc)"></i>% dos seguidores</span><span><i style="background:var(--acc2)"></i>% do investimento</span></div>${pr.map(r=>`<div class="pair"><span>${r[0]}</span><div class="bars"><div class="a" style="width:${r[1]/mxp*100}%"></div><div class="b" style="width:${r[2]/mxp*100}%"></div></div><span class="v">${pc(r[1])}<br>${r[2]?pc(r[2]):'—'}</span></div>`).join('')}`
   :Object.entries(ag).sort().map(([x,v])=>`<div class="hb"><span>${x} anos</span><div class="t"><div style="width:${v[0]/Math.max(...Object.values(ag).map(y=>y[0]))*100}%"></div></div><span class="v"><b>${pc(v[0]/ase)}</b> · ${money(v[0])}</span></div>`).join('')}</div>
  <div><h3>Investimento por gênero</h3><div class="split"><div style="width:${gs.female/gt*100}%;background:var(--acc)">${gs.female/gt>.12?'Mulheres '+pc(gs.female/gt):''}</div><div style="width:${gs.male/gt*100}%;background:var(--acc2)">${gs.male/gt>.12?'Homens '+pc(gs.male/gt):''}</div><div style="flex:1;background:var(--line)"></div></div>
   <p class="small">Mulheres ${money(gs.female)} · Homens ${money(gs.male)} · Não informado ${money(gs.unknown)}</p>
   ${D.CO.length?`<h3 style="margin-top:22px">Onde estão os seguidores</h3>${D.CO.map(c=>`<div class="hb"><span>${esc(c[0])}</span><div class="t"><div style="width:${c[1]/D.CO[0][1]*100}%;background:var(--acc2)"></div></div><span class="v"><b>${n(c[1])}</b>${D.NOW?' · '+pc(c[1]/D.NOW):''}</span></div>`).join('')}`:''}
   ${D.CT.length?`<h3 style="margin-top:20px">Cidades com mais seguidores</h3>${D.CT.map(c=>`<div class="hb"><span>${esc(c[0])}</span><div class="t"><div style="width:${c[1]/D.CT[0][1]*100}%"></div></div><span class="v"><b>${n(c[1])}</b></span></div>`).join('')}`:''}</div>
 </div>
 ${pls.length?`<h3 style="margin-top:30px">Onde os anúncios apareceram</h3><div class="scroll"><table class="stack"><thead><tr><th>Posicionamento</th><th>Investido</th><th>% verba</th><th>Impressões</th><th>Engajamentos</th><th>CPM</th></tr></thead><tbody>
  ${pls.map(r=>`<tr><td>${PN[r[0]]} · ${PS[r[1]]||esc(r[1])}</td><td>${money(r[2])}</td><td>${pc(r[2]/pst)}</td><td>${n(r[3])}</td><td>${n(r[4])}</td><td>${r[3]?money(r[2]/r[3]*1000):'—'}</td></tr>`).join('')}</tbody></table></div>`:''}
 </div></section>`}

/* ---------- rotas ---------- */
function go(){const h=RANGE.p==='custom'?`#anuncios/${RANGE.a}/${RANGE.b}`:`#anuncios/${RANGE.p}`;if(location.hash!==h)location.hash=h;else route()}
function route(){ros.forEach(r=>r.disconnect());ros=[];
 const parts=(location.hash||'#'+TABS[0][0]).slice(1).split('/'),tab=TABS.some(t=>t[0]==parts[0])?parts[0]:TABS[0][0];
 document.querySelectorAll('.nav a').forEach(x=>x.setAttribute('aria-current',x.getAttribute('href')=='#'+tab?'page':'false'));
 if(tab==='anuncios'){
  if(parts[1]&&/^\d{4}-\d{2}-\d{2}$/.test(parts[1])&&/^\d{4}-\d{2}-\d{2}$/.test(parts[2]||'')){const[x,y]=clampR(parts[1],parts[2]);RANGE={p:'custom',a:x,b:y}}
  else if(parts[1]&&PRE.some(q=>q[0]==parts[1]))setPreset(parts[1]);
  else if(parts[1]==='custom')RANGE.p='custom';
  view.innerHTML=anuncios();if(DAY.length)wireAnuncios()}
 else if(tab==='instagram'){const ks=KEYS.filter(x=>D.M[x].ig),k=ks.includes(parts[1])?parts[1]:(ks.filter(x=>!partial(x)).pop()||ks[ks.length-1]);
  if(!k){view.innerHTML='<section class="band"><div class="wrap"><p class="note">Sem dados do Instagram ainda.</p></div></section>';return}
  view.innerHTML=instagram(k);folChart(document.getElementById('fol'));wirePosts(k);
  const ki=KEYS.filter(x=>S[x].ireach!=null);barsLine(document.getElementById('igev'),ki.map(x=>MS(x)+(partial(x)?'*':'')),ki.map(x=>S[x].ireach||0),ki.map(x=>S[x].iinter||0),{...dark,tip:i=>`<b>${MCx(ki[i])}</b><br>${n(S[ki[i]].ireach||0)} contas alcançadas<br>${n(S[ki[i]].iinter||0)} interações`})}
 else view.innerHTML=publico();
 window.scrollTo(0,0)}
addEventListener('hashchange',route);route();
}
</script>
</body>
</html>
