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
</style>
<script>new MutationObserver(()=>{for(const c of document.querySelectorAll('.stack td:not([data-l])')){let i=0,p=c;while(p=p.previousElementSibling)i+=p.colSpan;c.dataset.l=c.closest('table').rows[0].cells[i]?.textContent||''}}).observe(document,{childList:true,subtree:true})</script>
</head>
<body>
<nav class="nav" aria-label="Seções do relatório"><div class="wrap" id="navw"><span class="brand"><?= h($client['name']) ?></span></div></nav>
<main id="view"><div class="band hero"><div class="wrap"><p>Carregando o relatório…</p></div></div></main>
<footer class="band alt"><div class="wrap small" id="foot"></div><div class="wrap bus"><span class="blogo" aria-hidden="true">B</span><span>Relatório preparado pela <b><?= h($agency ?: "Bus Digital") ?></b> · <a href="https://busdigital.com.br" target="_blank" rel="noopener">busdigital.com.br</a></span></div></footer>
<script id="data" type="application/json"><?= $json ?></script>
<script>
{
const P=JSON.parse(document.getElementById('data').textContent),D=P.R,C=P.C,KEYS=D.KEYS,S=D.S,IG=D.IG;
const MNAME=['janeiro','fevereiro','março','abril','maio','junho','julho','agosto','setembro','outubro','novembro','dezembro'];
const mi=k=>+k.slice(5,7)-1,MN=k=>MNAME[mi(k)],MC=k=>MN(k)[0].toUpperCase()+MN(k).slice(1),MS=k=>MC(k).slice(0,3);
const dim=k=>new Date(+k.slice(0,4),mi(k)+1,0).getDate(),partial=k=>D.M[k].ndays<dim(k);
const MCx=k=>MC(k)+(partial(k)?' (até '+D.M[k].ndays+')':'');
const FULL=KEYS.filter(k=>!partial(k)),VA=FULL[FULL.length-2],VB=FULL[FULL.length-1];
const nf=new Intl.NumberFormat('pt-BR'),n=v=>nf.format(Math.round(v));
const SYM={BRL:'R$ ',EUR:'€ ',USD:'US$ '}[C.cur]||(C.cur+' ');
const money=v=>SYM+v.toLocaleString('pt-BR',{minimumFractionDigits:2,maximumFractionDigits:2}),money3=v=>SYM+v.toLocaleString('pt-BR',{minimumFractionDigits:3,maximumFractionDigits:3});
const d1=v=>v.toLocaleString('pt-BR',{minimumFractionDigits:2,maximumFractionDigits:2}),pc=v=>(v*100).toLocaleString('pt-BR',{maximumFractionDigits:1})+'%';
const esc=s=>String(s).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c])),safe=u=>/^https:\/\//.test(u)?esc(u):'#';
const kil=v=>v>=1e6?(v/1e6).toLocaleString('pt-BR',{maximumFractionDigits:2})+' mi':v>=1e4?(v/1e3).toLocaleString('pt-BR',{maximumFractionDigits:1})+' mil':n(v);
const sg=v=>(v>0?'+':v<0?'−':'')+n(Math.abs(v)),fmt=t=>t=='REELS'?'Reels':t=='CARROSSEL'?'Carrossel':'Imagem';
const sum=f=>KEYS.reduce((s,k)=>s+(S[k][f]||0),0),hasConv=sum('conv')>0;
const view=document.getElementById('view');let ros=[];
const kbox=a=>a.map(k=>`<div class="k${k[3]?' hl':''}"><div class="l">${k[0]}</div><div class="num">${k[1]}</div><div class="s">${k[2]}</div></div>`).join('');
const mbox=a=>a.map(x=>`<div class="m"><div class="l">${x[0]}</div><div class="num">${x[1]}</div></div>`).join('');
const adName=a=>a[1].replace(/^Post do Instagram:\s*/,''),adSub=a=>a[1]===a[0]?'Post impulsionado':a[0];
const css=getComputedStyle(document.documentElement),GOLD=css.getPropertyValue('--gold').trim()||'#f6bd2a';
const dark={grid:'rgba(255,255,255,.14)',c1:GOLD,c2:'#9ec5ff',tx:'rgba(255,255,255,.78)'};
document.getElementById('navw').insertAdjacentHTML('beforeend',`<a href="#capa">Capa · comparativo</a>`+KEYS.map(k=>`<a href="#${k}">${MC(k)}</a>`).join(''));
document.getElementById('foot').innerHTML=`<b>Fontes:</b> Meta Ads${IG?` e Instagram Insights${C.ig?' (@'+esc(C.ig)+')':''}`:''}, extraídos via Stract. Período de ${MN(KEYS[0])} até ${D.LAST.split('-').reverse().join('/')}. Engajamento é a métrica do Meta e inclui reproduções de vídeo de 3s. Interações = reações + comentários + salvamentos + compartilhamentos.${hasConv?' Conversas = conversas iniciadas pelo WhatsApp; o custo por conversa considera só o investimento das campanhas de WhatsApp.':''}${IG?' O alcance e as contas engajadas do Instagram são contas únicas no mês. As métricas de cada post são acumuladas desde a publicação.':''}`;

function barsLine(box,labels,bars,line,opt){const svg=box.querySelector('svg'),tip=box.querySelector('.tip');
 const draw=()=>{const W=box.clientWidth,H=box.clientHeight;if(W<120||H<80)return;const m={l:62,r:50,t:12,b:26},w=W-m.l-m.r,h=H-m.t-m.b,N=labels.length,bw=w/N;
  const mb=Math.max(...bars,1)*1.1,ml=Math.max(...line,1)*1.1,y1=v=>m.t+h-v/mb*h,y2=v=>m.t+h-v/ml*h,x=i=>m.l+i*bw+bw/2;let s='';
  for(let g=0;g<=4;g++){const yy=m.t+h-g/4*h;s+=`<line x1="${m.l}" x2="${W-m.r}" y1="${yy}" y2="${yy}" stroke="${opt.grid}"/><text x="${m.l-6}" y="${yy+4}" fill="${opt.c1}" font-size="11" text-anchor="end">${kil(mb*g/4)}</text><text x="${W-m.r+6}" y="${yy+4}" fill="${opt.c2}" font-size="11">${kil(ml*g/4)}</text>`}
  const every=N>12?(W>520?3:7):1;
  bars.forEach((v,i)=>{s+=`<rect x="${x(i)-bw*.36}" y="${y1(v)}" width="${bw*.72}" height="${m.t+h-y1(v)}" rx="2" fill="${opt.c1}" opacity=".92"/>`;if(i%every==0)s+=`<text x="${x(i)}" y="${H-7}" fill="${opt.tx}" font-size="11" text-anchor="middle">${labels[i]}</text>`});
  s+=`<polyline fill="none" stroke="${opt.c2}" stroke-width="2.5" points="${line.map((v,i)=>x(i)+','+y2(v)).join(' ')}"/>`;
  line.forEach((v,i)=>s+=`<circle cx="${x(i)}" cy="${y2(v)}" r="${N>12?2.5:4}" fill="${opt.c2}"/>`);
  labels.forEach((l,i)=>s+=`<rect data-i="${i}" x="${m.l+i*bw}" y="${m.t}" width="${bw}" height="${h}" fill="transparent"/>`);svg.innerHTML=s};
 const ro=new ResizeObserver(draw);ro.observe(box);ros.push(ro);
 svg.addEventListener('pointermove',e=>{const i=e.target.dataset?.i;if(i==null){tip.style.display='none';return}const bx=box.getBoundingClientRect();tip.innerHTML=opt.tip(+i);tip.style.display='block';tip.style.left=Math.max(4,Math.min(e.clientX-bx.left+10,bx.width-tip.offsetWidth-4))+'px';tip.style.top=Math.max(0,e.clientY-bx.top-48)+'px'});
 svg.addEventListener('pointerleave',()=>tip.style.display='none')}

function folChart(box){const svg=box.querySelector('svg'),tip=box.querySelector('.tip'),K=KEYS.filter(k=>S[k].fol!=null);
 const draw=()=>{const W=box.clientWidth,H=box.clientHeight;if(W<120||H<80||!K.length)return;const m={l:46,r:14,t:16,b:30},w=W-m.l-m.r,h=H-m.t-m.b,gw=w/K.length;
  const mx=Math.max(...K.map(k=>Math.max(S[k].fol,S[k].unf)),1)*1.15,mn=-mx*0.42,y=v=>m.t+(mx-v)/(mx-mn)*h;let s='';
  [mn,0,mx/2,mx].forEach(v=>{s+=`<line x1="${m.l}" x2="${W-m.r}" y1="${y(v)}" y2="${y(v)}" stroke="rgba(255,255,255,${v==0?.4:.14})"/><text x="${m.l-6}" y="${y(v)+4}" fill="rgba(255,255,255,.78)" font-size="11" text-anchor="end">${sg(Math.round(v/100)*100)}</text>`});
  K.forEach((k,i)=>{const x0=m.l+i*gw,bw=Math.min(gw*.26,44),c=x0+gw/2;
   s+=`<rect x="${c-bw-3}" y="${y(S[k].fol)}" width="${bw}" height="${y(0)-y(S[k].fol)}" rx="3" fill="${GOLD}"/><rect x="${c+3}" y="${y(0)}" width="${bw}" height="${y(-S[k].unf)-y(0)}" rx="3" fill="rgba(255,255,255,.4)"/>`;
   s+=`<text x="${c}" y="${H-8}" fill="#fff" font-size="12" font-weight="600" text-anchor="middle">${MS(k)}${partial(k)?'*':''}</text><rect data-i="${i}" x="${x0}" y="${m.t}" width="${gw}" height="${h}" fill="transparent"/>`});
  s+=`<polyline fill="none" stroke="#9ec5ff" stroke-width="3" points="${K.map((k,i)=>(m.l+i*gw+gw/2)+','+y(S[k].net)).join(' ')}" pointer-events="none"/>`;
  K.forEach((k,i)=>{const cx=m.l+i*gw+gw/2,cy=y(S[k].net);s+=`<circle cx="${cx}" cy="${cy}" r="6" fill="#9ec5ff" pointer-events="none"/><text x="${cx}" y="${cy-12}" fill="#9ec5ff" font-size="13" font-weight="700" text-anchor="middle" pointer-events="none">${sg(S[k].net)}</text>`});svg.innerHTML=s};
 const ro=new ResizeObserver(draw);ro.observe(box);ros.push(ro);
 svg.addEventListener('pointermove',e=>{const i=e.target.dataset?.i;if(i==null){tip.style.display='none';return}const k=K[i],bx=box.getBoundingClientRect();tip.innerHTML=`<b>${MCx(k)}</b><br>Novos: ${n(S[k].fol)} · Saíram: ${n(S[k].unf)}<br>Saldo: ${sg(S[k].net)}`;tip.style.display='block';tip.style.left=Math.max(4,Math.min(e.clientX-bx.left+10,bx.width-tip.offsetWidth-4))+'px';tip.style.top=Math.max(0,e.clientY-bx.top-60)+'px'});
 svg.addEventListener('pointerleave',()=>tip.style.display='none')}

/* ---------- capa ---------- */
function capa(){const per=`${MN(KEYS[0])} a ${MN(KEYS[KEYS.length-1])} de ${KEYS[KEYS.length-1].slice(0,4)}`;
 const rows=[];
 if(IG)rows.push(["Seguidores",[["Novos seguidores","fol",n],["Deixaram de seguir","unf",n,1],["Saldo do mês","net",sg]]],["Instagram (conta)",[["Contas alcançadas","ireach",n],["Visualizações","views",n],["Interações","iinter",n],["Contas engajadas","engaged",n],["Curtidas","likes",n],["Comentários","comments",n],["Compartilhamentos","shares",n],["Salvamentos","saves",n],["Posts publicados","posts",n]]]);
 rows.push(["Meta Ads",[["Investimento","spend",money],["Dias com veiculação","days",n],["Alcance pago","areach",n],["Impressões","impr",n],["Engajamentos","eng",n],["Interações pagas","ainter",n],["Visitas ao perfil","prof",n],["Cliques no link","clicks",n]].concat(hasConv?[["Conversas no WhatsApp","conv",n],["Custo por conversa","cpconv",money,1]]:[]).concat([["CPM","cpm",money,1],["Custo por engajamento","cpe",money3,1]])]);
 const var_=(f,inv)=>{if(!VA||!VB)return '<span class="small">—</span>';const b=S[VA][f],c=S[VB][f];if(!b||b<0||c==null)return '<span class="small">—</span>';const x=c/b-1,good=inv?x<=0:x>=0;return `<span class="${good?'up':'dn'}">${x>=0?'▲':'▼'} ${pc(Math.abs(x))}</span>`};
 const tbl=rows.map(([g,rs])=>`<tr class="grp"><td colspan="${KEYS.length+2}">${g}</td></tr>`+rs.map(([l,f,fm,inv])=>`<tr><td>${l}</td>${KEYS.map(k=>`<td>${S[k][f]==null?'—':fm(S[k][f])}</td>`).join('')}<td class="var">${var_(f,inv)}</td></tr>`).join('')).join('');
 const tops=IG?KEYS.map(k=>[k,[...D.M[k].posts].sort((x,y)=>y[9]-x[9])[0]]).filter(x=>x[1]):[];
 const ag={},gs={female:0,male:0,unknown:0};KEYS.forEach(k=>D.M[k].ag.forEach(r=>{if(r[0]=='Unknown')return;ag[r[0]]=(ag[r[0]]||0)+r[3];gs[r[1]]=(gs[r[1]]||0)+r[2]}));
 const art=Object.values(ag).reduce((s,v)=>s+v,0)||1,ft=Object.values(D.F).reduce((s,v)=>s+v[0]+v[1]+v[2],0)||1;
 const ages=[...new Set([...Object.keys(D.F),...Object.keys(ag)])].sort(),pr=ages.map(k=>[k,D.F[k]?(D.F[k][0]+D.F[k][1]+D.F[k][2])/ft:0,ag[k]?ag[k]/art:0]),mxp=Math.max(...pr.flatMap(r=>[r[1],r[2]]),.01);
 const gt=gs.female+gs.male+gs.unknown||1;
 const kp=IG?[["Saldo de seguidores",sg(sum('net')),"ganhos − perdidos no período",1],["Novos seguidores",n(sum('fol')),per]]:[["Investido em anúncios",money(sum('spend')),per,1],["Alcance pago (soma dos meses)",kil(sum('areach')),"pessoas únicas por mês, somadas"]];
 kp.push(hasConv?["Conversas no WhatsApp",n(sum('conv')),(sum('wpp')?money(sum('wpp')/sum('conv'))+' por conversa':'')]:["Engajamentos",kil(sum('eng')),"Meta Ads"],["Visitas ao perfil",kil(sum('prof')),"vindas dos anúncios"]);
 if(IG)kp.push(["Visualizações no Instagram",kil(sum('views')),per],["Investido em anúncios",money(sum('spend')),per]);else kp.push(["Cliques no link",n(sum('clicks')),per],["Impressões",kil(sum('impr')),per]);
 return `
<header class="band hero"><div class="wrap">
 <div class="who">${esc(C.name)} · Relatório de mídia${IG?' e Instagram':''} · ${per}</div>
 <h1>${IG?`Saldo de ${sg(sum('net'))} seguidores e ${money(sum('spend'))} investidos em anúncios`:`${money(sum('spend'))} investidos${hasConv?` e ${n(sum('conv'))} conversas no WhatsApp`:''}`}</h1>
 <p>Período de ${per}${partial(KEYS[KEYS.length-1])?`; ${MN(KEYS[KEYS.length-1])} vai até o dia ${D.M[KEYS[KEYS.length-1]].ndays}`:''}.</p>
 <div class="hgrid">
  <div class="chartbox">${IG?`<div class="lg"><span><i style="background:${GOLD}"></i>Novos seguidores</span><span><i style="background:rgba(255,255,255,.4)"></i>Deixaram de seguir</span><span><i style="background:#9ec5ff;border-radius:50%"></i>Saldo do mês</span></div><div class="fig" id="fol" style="min-height:300px"><svg></svg><div class="tip"></div></div>`
   :`<div class="lg"><span><i style="background:${GOLD}"></i>Investimento</span><span><i style="background:#9ec5ff;border-radius:50%"></i>${hasConv?'Conversas':'Engajamentos'}</span></div><div class="fig" id="cap" style="min-height:300px"><svg></svg><div class="tip"></div></div>`}</div>
  <div class="kpis">${kbox(kp)}</div>
 </div>
</div></header>
<section class="band"><div class="wrap">
 <h2>Comparativo mês a mês</h2>
 <p class="lede">${VA&&VB?`A última coluna mostra a variação de ${MN(VA)} para ${MN(VB)}, os dois últimos meses fechados. Em verde, a variação favorável; nos custos e nas saídas, cair é bom.`:'A variação aparece quando houver dois meses fechados.'}</p>
 <div class="scroll"><table class="cmp"><thead><tr><th>Métrica</th>${KEYS.map(k=>`<th><a href="#${k}">${MCx(k)}</a></th>`).join('')}<th>${VA&&VB?MS(VA)+' → '+MS(VB):'Variação'}</th></tr></thead><tbody>${tbl}</tbody></table></div>
</div></section>
<section class="band alt"><div class="wrap">
 <h2>Evolução mensal</h2>
 <p class="lede">${IG?'À esquerda, o alcance da conta no Instagram e o investimento em anúncios; à direita, as interações no Instagram e ':'À esquerda, o alcance pago e o investimento; à direita, os engajamentos e '}${hasConv?'as conversas no WhatsApp.':'as visitas ao perfil.'}</p>
 <div class="duo">
  <div class="chartbox" style="background:var(--deep)"><div class="lg"><span><i style="background:${GOLD}"></i>${IG?'Contas alcançadas (Instagram)':'Alcance pago'}</span><span><i style="background:#9ec5ff;border-radius:50%"></i>Investimento</span></div><div class="fig" id="cmpA"><svg></svg><div class="tip"></div></div></div>
  <div class="chartbox" style="background:var(--deep)"><div class="lg"><span><i style="background:${GOLD}"></i>${IG?'Interações (Instagram)':'Engajamentos'}</span><span><i style="background:#9ec5ff;border-radius:50%"></i>${hasConv?'Conversas no WhatsApp':'Visitas ao perfil'}</span></div><div class="fig" id="cmpB"><svg></svg><div class="tip"></div></div></div>
 </div>
 ${tops.length?`<h3 style="margin-top:34px">Post com mais interações em cada mês</h3>
 <div class="scroll"><table class="stack"><thead><tr><th>Post</th><th>Mês</th><th>Formato</th><th>Alcance</th><th>Interações</th><th>Salv.</th><th>Compart.</th></tr></thead><tbody>${tops.map(([k,p])=>`<tr><td><a href="${safe(p[10])}" target="_blank" rel="noopener">${esc(p[2])}</a></td><td>${MC(k)}</td><td>${fmt(p[1])}</td><td>${n(p[3])}</td><td><b>${n(p[9])}</b></td><td>${n(p[7])}</td><td>${n(p[8])}</td></tr>`).join('')}</tbody></table></div>`:''}
</div></section>
<section class="band"><div class="wrap">
 <h2>Público</h2>
 <p class="lede">${IG&&Object.keys(D.F).length?'Faixa etária dos seguidores comparada ao alcance pago somado no período, e onde estão os seguidores.':'Distribuição do alcance pago e do investimento no período.'}</p>
 <div class="duo">
  <div><h3>Faixa etária${IG&&Object.keys(D.F).length?': seguidores × alcance pago':' do alcance pago'}</h3>
   ${IG&&Object.keys(D.F).length?`<div class="lg2"><span><i style="background:var(--acc)"></i>% dos seguidores</span><span><i style="background:var(--acc2)"></i>% do alcance pago</span></div>${pr.map(r=>`<div class="pair"><span>${r[0]}</span><div class="bars"><div class="a" style="width:${r[1]/mxp*100}%"></div><div class="b" style="width:${r[2]/mxp*100}%"></div></div><span class="v">${pc(r[1])}<br>${r[2]?pc(r[2]):'—'}</span></div>`).join('')}`
   :Object.entries(ag).sort().map(([a,v])=>`<div class="hb"><span>${a} anos</span><div class="t"><div style="width:${v/Math.max(...Object.values(ag))*100}%"></div></div><span class="v"><b>${pc(v/art)}</b></span></div>`).join('')}</div>
  <div>${D.CO.length?`<h3>Onde estão os seguidores</h3>${D.CO.map(c=>`<div class="hb"><span>${esc(c[0])}</span><div class="t"><div style="width:${c[1]/D.CO[0][1]*100}%;background:var(--acc2)"></div></div><span class="v"><b>${n(c[1])}</b>${D.NOW?' · '+pc(c[1]/D.NOW):''}</span></div>`).join('')}`:''}
   ${D.CT.length?`<h3 style="margin-top:20px">Cidades com mais seguidores</h3>${D.CT.map(c=>`<div class="hb"><span>${esc(c[0])}</span><div class="t"><div style="width:${c[1]/D.CT[0][1]*100}%"></div></div><span class="v"><b>${n(c[1])}</b></span></div>`).join('')}`:''}
   <h3 style="margin-top:20px">Investimento por gênero</h3><div class="split"><div style="width:${gs.female/gt*100}%;background:var(--acc)">${gs.female/gt>.12?'Mulheres '+pc(gs.female/gt):''}</div><div style="width:${gs.male/gt*100}%;background:var(--acc2)">${gs.male/gt>.12?'Homens '+pc(gs.male/gt):''}</div><div style="flex:1;background:var(--line)"></div></div>
   <p class="small">Mulheres ${money(gs.female)} · Homens ${money(gs.male)} · Não informado ${money(gs.unknown)}</p></div>
 </div>
</div></section>`}

/* ---------- mês ---------- */
function mes(k){const M=D.M[k],Sk=S[k],A=M.acc,I=M.ig;
 const PN={facebook:'Facebook',instagram:'Instagram',threads:'Threads',whatsapp:'WhatsApp',audience_network:'Audience Network'},PS={feed:'Feed',instagram_reels:'Reels',instagram_stories:'Stories',facebook_reels:'Reels',facebook_stories:'Stories',threads_feed:'Feed',status:'Status',instream_video:'Vídeo in-stream',instagram_explore_grid_home:'Explorar',marketplace:'Marketplace',facebook_profile_feed:'Feed do perfil',search:'Busca',instagram_search:'Busca',facebook_notification:'Notificações',facebook_reels_overlay:'Reels (sobreposição)',an_classic:'Clássico'};
 const ob=o=>o=='WPP'?'<span class="obj w">WhatsApp</span>':o=='LINK'?'<span class="obj">Clique / perfil</span>':o=='SITE'?'<span class="obj">Site</span>':'<span class="obj">Engajamento</span>';
 let ads='';
 if(A){const inter=A.react+A.comm+A.save+A.share,top=M.ads[0];
  const ag={};M.ag.forEach(r=>{if(r[0]=='Unknown')return;const o=ag[r[0]]||(ag[r[0]]=[0,0]);o[0]+=r[2];o[1]+=r[3]});const mxr=Math.max(...Object.values(ag).map(v=>v[1]),1);
  const gs={female:0,male:0,unknown:0};M.ag.forEach(r=>gs[r[1]]=(gs[r[1]]||0)+r[2]);const gt=gs.female+gs.male+gs.unknown||1;
  const pl={};M.pl.forEach(r=>{if(!PN[r[0]])return;pl[r[0]]=(pl[r[0]]||0)+r[2]});const pls=Object.entries(pl).filter(e=>e[1]>0).sort((a,b)=>b[1]-a[1]);
  ads=`
<section class="band alt"><div class="wrap">
 ${top?`<span class="tag">Meta Ads · anúncio com mais engajamento</span><h2 style="margin-top:8px">${esc(adName(top))}</h2><p class="small" style="margin-top:-2px">${esc(adSub(top))}${top[14]?` · <a href="${safe(top[14])}" target="_blank" rel="noopener">ver post ↗</a>`:''}</p>
 <div class="mgrid">${mbox([["Investido",money(top[2])],["Engajamentos",n(top[6])],["Alcance",n(top[3])],["Impressões",n(top[4])],["ThruPlay",n(top[12])],["Reações",n(top[7])],["Compartilhamentos",n(top[10])],["Visitas ao perfil",n(top[13])]].concat(top[16]?[["Conversas",n(top[16])]]:[]))}</div>`:''}
 <h2 style="margin-top:28px">Campanhas</h2>
 <div class="scroll"><table class="stack"><thead><tr><th>Campanha</th><th>Objetivo</th><th>Investido</th><th>Alcance</th><th>Impressões</th><th>Engajamentos</th><th>Interações</th><th>Visitas ao perfil</th>${hasConv?'<th>Conversas</th>':''}</tr></thead><tbody>
 ${[...M.camps].sort((a,b)=>b[2]-a[2]).map(c=>`<tr><td>${esc(c[0])}</td><td>${ob(c[1])}</td><td>${money(c[2])}</td><td>${n(c[3])}</td><td>${n(c[4])}</td><td>${n(c[6])}</td><td>${n(c[7]+c[8]+c[9]+c[10])}</td><td>${n(c[13])}</td>${hasConv?`<td>${c[14]?n(c[14]):'—'}</td>`:''}</tr>`).join('')}
 <tr style="font-weight:700"><td>Total da conta</td><td></td><td>${money(A.spend)}</td><td>${n(A.reach)}</td><td>${n(A.impr)}</td><td>${n(A.eng)}</td><td>${n(inter)}</td><td>${n(A.prof)}</td>${hasConv?`<td>${n(A.conv)}</td>`:''}</tr></tbody></table></div>
 <h3 style="margin-top:30px">Anúncios com mais engajamento</h3>
 <div class="scroll"><table class="stack"><thead><tr><th>Anúncio</th><th>Investido</th><th>Alcance</th><th>Engajamentos</th><th>Vídeo 3s</th><th>Reações</th><th>Compart.</th><th>Visitas ao perfil</th>${hasConv?'<th>Conversas</th>':''}<th>Post</th></tr></thead><tbody>
 ${M.ads.slice(0,10).map(a=>`<tr><td><b>${esc(adName(a))}</b><br><span class="small">${esc(adSub(a))}</span></td><td>${money(a[2])}</td><td>${n(a[3])}</td><td>${n(a[6])}</td><td>${n(a[11])}</td><td>${n(a[7])}</td><td>${n(a[10])}</td><td>${n(a[13])}</td>${hasConv?`<td>${a[16]?n(a[16]):'—'}</td>`:''}<td>${a[14]?`<a href="${safe(a[14])}" target="_blank" rel="noopener">ver ↗</a>`:'—'}</td></tr>`).join('')}</tbody></table></div>
</div></section>
<section class="band"><div class="wrap">
 <h2>Público e plataformas</h2>
 <div class="duo">
  <div><h3>Alcance por faixa etária</h3>${Object.entries(ag).sort().map(([a,v])=>`<div class="hb"><span>${a} anos</span><div class="t"><div style="width:${v[1]/mxr*100}%"></div></div><span class="v"><b>${n(v[1])}</b> · ${money(v[0])}</span></div>`).join('')}</div>
  <div><h3>Investimento por gênero</h3><div class="split"><div style="width:${gs.female/gt*100}%;background:var(--acc)">${gs.female/gt>.12?'Mulheres '+pc(gs.female/gt):''}</div><div style="width:${gs.male/gt*100}%;background:var(--acc2)">${gs.male/gt>.12?'Homens '+pc(gs.male/gt):''}</div><div style="flex:1;background:var(--line)"></div></div>
   <p class="small">Mulheres ${money(gs.female)} · Homens ${money(gs.male)} · Não informado ${money(gs.unknown)}</p>
   <h3 style="margin-top:22px">Plataformas</h3>${pls.map(([p,v])=>`<div class="hb"><span>${PN[p]}</span><div class="t"><div style="width:${v/pls[0][1]*100}%"></div></div><span class="v"><b>${pc(v/A.spend)}</b> · ${money(v)}</span></div>`).join('')}</div>
 </div>
 <h3 style="margin-top:30px">Posicionamentos</h3>
 <div class="scroll"><table class="stack"><thead><tr><th>Posicionamento</th><th>Investido</th><th>% verba</th><th>Alcance</th><th>Impressões</th><th>Engajamentos</th><th>CPM</th></tr></thead><tbody>
 ${M.pl.filter(r=>r[2]>=1&&PN[r[0]]).sort((a,b)=>b[2]-a[2]).map(r=>`<tr><td>${PN[r[0]]} · ${PS[r[1]]||esc(r[1])}</td><td>${money(r[2])}</td><td>${pc(r[2]/A.spend)}</td><td>${n(r[3])}</td><td>${n(r[4])}</td><td>${n(r[5])}</td><td>${money(r[2]/r[4]*1000)}</td></tr>`).join('')}</tbody></table></div>
</div></section>`}
 else ads=`<section class="band"><div class="wrap"><p class="note">Sem veiculação na conta de anúncios em ${MN(k)}.</p></div></section>`;
 const P=M.posts,tp=[...P].sort((a,b)=>b[9]-a[9])[0];
 const igs=IG&&I?`
<section class="band alt"><div class="wrap">
 <span class="tag">Instagram${C.ig?' @'+esc(C.ig):''}</span>
 <h2 style="margin-top:8px">Instagram em ${MN(k)}</h2>
 <p class="lede">Números da conta no mês (orgânico + pago, como o Instagram reporta). ${P.length} posts: ${P.filter(p=>p[1]=='REELS').length} Reels, ${P.filter(p=>p[1]=='CARROSSEL').length} carrosséis e ${P.filter(p=>p[1]=='IMAGEM').length} imagens.</p>
 <div class="mgrid">${mbox([["Contas alcançadas",n(I.reach)],["Visualizações",n(I.views)],["Interações",n(I.interactions)],["Curtidas",n(I.likes)],["Comentários",n(I.comments)],["Compartilhamentos",n(I.shares)],["Salvamentos",n(I.saves)],["Contas engajadas",n(I.engaged)],["Novos seguidores",'+'+n(I.follows)],["Deixaram de seguir",'−'+n(I.unfollows)],["Saldo do mês",sg(I.follows-I.unfollows)]])}</div>
 ${tp?`<h3 style="margin-top:24px">Post com mais interações: <a href="${safe(tp[10])}" target="_blank" rel="noopener">${esc(tp[2])}</a></h3><div class="mgrid">${mbox([["Interações",n(tp[9])],["Alcance",n(tp[3])],["Visualizações",n(tp[4])],["Curtidas",n(tp[5])],["Comentários",n(tp[6])],["Salvamentos",n(tp[7])],["Compartilhamentos",n(tp[8])]])}</div>`:''}
 ${P.length?`<h3 style="margin-top:30px">Posts de ${MN(k)}</h3>
 <div class="tabs" role="group" aria-label="Ordenar posts"><button data-p="9" aria-pressed="true">Interações</button><button data-p="3" aria-pressed="false">Alcance</button><button data-p="4" aria-pressed="false">Visualizações</button><button data-p="7" aria-pressed="false">Salvamentos</button><button data-p="8" aria-pressed="false">Compartilhamentos</button></div>
 <div class="scroll"><table class="stack" id="t-posts"><thead><tr><th>Post</th><th>Data</th><th>Formato</th><th>Alcance</th><th>Visualizações</th><th>Curtidas</th><th>Coment.</th><th>Salv.</th><th>Compart.</th><th>Interações</th></tr></thead><tbody></tbody></table></div>`:''}
</div></section>`:'';
 const kp=A?[["Investimento",money(A.spend),Sk.days+" dias com veiculação",1],["Alcance",n(A.reach),"pessoas únicas"],["Impressões",n(A.impr),"frequência "+d1(A.freq)],["Engajamentos",n(A.eng),money3(A.spend/A.eng)+" por engajamento"]]
  .concat(hasConv?[["Conversas no WhatsApp",n(A.conv),Sk.cpconv?money(Sk.cpconv)+" por conversa":"—"]]:[["Interações",n(A.react+A.comm+A.save+A.share),"reações, comentários, salv. e compart."]])
  .concat([["Visitas ao perfil",n(A.prof),"vindas dos anúncios"],["Cliques no link",n(A.clicks),"todos os destinos"],["CPM",money(A.cpm),"custo por mil impressões"]])
  :[["Investimento",money(0),"sem anúncios no mês",1]].concat(I?[["Contas alcançadas",n(I.reach),"Instagram"],["Interações",n(I.interactions),"Instagram"],["Saldo de seguidores",sg(I.follows-I.unfollows),"novos − saíram"]]:[]);
 const dl=M.daily;
 return `
<header class="band hero"><div class="wrap">
 <div class="who">${esc(C.name)} · ${MC(k)} de ${k.slice(0,4)}${partial(k)?' · até o dia '+M.ndays:''}</div>
 <h1>${MC(k)}: ${A?`${money(A.spend)} investidos${hasConv?`, ${n(A.conv)} conversas`:''}`:'sem anúncios'}${I?` e saldo de ${sg(I.follows-I.unfollows)} seguidores`:''}</h1>
 <div class="hgrid">${A?`<div class="chartbox"><div class="lg"><span><i style="background:${GOLD}"></i>Investimento por dia</span><span><i style="background:#9ec5ff;border-radius:50%"></i>${hasConv?'Conversas':'Engajamentos'} por dia</span></div><div class="fig" id="daily"><svg></svg><div class="tip"></div></div></div>`:`<div class="chartbox" style="display:grid;place-items:center;min-height:240px"><p>Sem veiculação de anúncios neste mês.</p></div>`}<div class="kpis">${kbox(kp)}</div></div>
</div></header>
${ads}${igs}`}

function wirePosts(k){const P=D.M[k].posts,tb=document.querySelector('#t-posts tbody');if(!tb)return;let ps=9;
 const r=()=>{tb.innerHTML=[...P].sort((a,b)=>b[ps]-a[ps]).map(p=>`<tr><td><a href="${safe(p[10])}" target="_blank" rel="noopener">${esc(p[2])}</a></td><td>${esc(p[0])}</td><td>${fmt(p[1])}</td><td>${n(p[3])}</td><td>${n(p[4])}</td><td>${n(p[5])}</td><td>${n(p[6])}</td><td>${n(p[7])}</td><td>${n(p[8])}</td><td><b>${n(p[9])}</b></td></tr>`).join('')};r();
 document.querySelectorAll('[data-p]').forEach(b=>b.addEventListener('click',()=>{ps=+b.dataset.p;document.querySelectorAll('[data-p]').forEach(x=>x.setAttribute('aria-pressed',x===b));r()}))}

function route(){ros.forEach(r=>r.disconnect());ros=[];const h=(location.hash||'#capa').slice(1),k=KEYS.includes(h)?h:null;
 document.querySelectorAll('.nav a').forEach(a=>a.setAttribute('aria-current',a.getAttribute('href')=='#'+(k||'capa')?'page':'false'));
 const L=KEYS.map(x=>MS(x)+(partial(x)?'*':''));
 if(!k){view.innerHTML=capa();
  if(IG)folChart(document.getElementById('fol'));else barsLine(document.getElementById('cap'),L,KEYS.map(x=>S[x].spend),KEYS.map(x=>hasConv?S[x].conv:S[x].eng),{...dark,tip:i=>`<b>${MCx(KEYS[i])}</b><br>${money(S[KEYS[i]].spend)} · ${n(hasConv?S[KEYS[i]].conv:S[KEYS[i]].eng)} ${hasConv?'conversas':'engajamentos'}`});
  barsLine(document.getElementById('cmpA'),L,KEYS.map(x=>(IG?S[x].ireach:S[x].areach)||0),KEYS.map(x=>S[x].spend),{...dark,tip:i=>`<b>${MCx(KEYS[i])}</b><br>${n((IG?S[KEYS[i]].ireach:S[KEYS[i]].areach)||0)} contas · ${money(S[KEYS[i]].spend)}`});
  barsLine(document.getElementById('cmpB'),L,KEYS.map(x=>(IG?S[x].iinter:S[x].eng)||0),KEYS.map(x=>hasConv?S[x].conv:S[x].prof),{...dark,tip:i=>`<b>${MCx(KEYS[i])}</b><br>${n((IG?S[KEYS[i]].iinter:S[KEYS[i]].eng)||0)} ${IG?'interações':'engajamentos'} · ${n(hasConv?S[KEYS[i]].conv:S[KEYS[i]].prof)} ${hasConv?'conversas':'visitas ao perfil'}`})}
 else{view.innerHTML=mes(k);const dl=D.M[k].daily,f=document.getElementById('daily');
  if(f)barsLine(f,dl.map(r=>r[0]+'/'+k.slice(5)),dl.map(r=>r[1]),dl.map(r=>hasConv?r[4]:r[3]),{...dark,tip:i=>`<b>${dl[i][0]}/${k.slice(5)}</b> · ${money(dl[i][1])}<br>${n(dl[i][3])} engajamentos${hasConv?' · '+n(dl[i][4])+' conversas':''}`});wirePosts(k)}
 if(location.hash&&location.hash!=='#capa')window.scrollTo(0,0)}
addEventListener('hashchange',route);route();
}
</script>
</body>
</html>
