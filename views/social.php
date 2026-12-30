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
<title><?= h($client['name']) ?> · Social media</title>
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
.filt button,.chips button{font:600 14px Onest,sans-serif;min-height:40px;padding:0 14px;border-radius:99px;border:1px solid rgba(255,255,255,.28);background:transparent;color:#fff;cursor:pointer}
.filt button[aria-pressed=true]{background:var(--gold);color:var(--prim);border-color:var(--gold)}
.filt button:focus-visible,.chips button:focus-visible,.pcard:focus-visible{outline:3px solid var(--gold);outline-offset:2px}
.dates{display:none;gap:8px;align-items:center;color:rgba(255,255,255,.85);font-size:14px;flex-wrap:wrap}.dates.on{display:flex}
.dates input{font:500 14px Onest,sans-serif;min-height:40px;padding:0 10px;border-radius:10px;border:1px solid rgba(255,255,255,.28);background:rgba(255,255,255,.08);color:#fff;color-scheme:dark}
.per{font-size:14px;color:rgba(255,255,255,.78);margin:6px 0 0}
.k .d{font-size:12px;font-weight:600;margin-top:2px}.k .d.up{color:#86e3a6}.k .d.dn{color:#ffa3a3}.k .d.eq{color:rgba(255,255,255,.6)}
.k.hl .d.up{color:#0b6b33}.k.hl .d.dn{color:#a3121c}.k.hl .d.eq{color:rgba(0,0,0,.55)}
.kpis4{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px;margin-top:22px}
@media(max-width:900px){.kpis4{grid-template-columns:repeat(2,minmax(0,1fr))}}
.prof{display:flex;gap:16px;align-items:center;margin-bottom:6px}.prof img,.prof .ph{width:64px;height:64px;border-radius:50%;object-fit:cover;border:2px solid var(--gold);background:rgba(255,255,255,.1);flex:none}
.prof b{display:block;font:700 18px Outfit,sans-serif;color:#fff}.prof span{color:rgba(255,255,255,.75);font-size:14px}
.pstats{display:flex;gap:18px;flex-wrap:wrap;font-size:14px;color:rgba(255,255,255,.8);margin-top:4px}.pstats b{color:#fff;font:700 16px Outfit,sans-serif;display:inline;margin-right:4px}
.bar2{display:flex;gap:10px;flex-wrap:wrap;align-items:center;margin:0 0 16px}
.bar2 .chips{display:flex;gap:6px;flex-wrap:wrap}
.bar2 .chips button{border-color:var(--line);color:var(--ink);background:var(--bg)}
.bar2 .chips button[aria-pressed=true]{background:var(--ink);color:var(--bg);border-color:var(--ink)}
.bar2 select{font:600 14px Onest,sans-serif;min-height:40px;padding:0 12px;border-radius:99px;border:1px solid var(--line);background:var(--bg);color:var(--ink)}
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:16px}
.pcard{background:var(--bg);border:1px solid var(--line);border-radius:14px;overflow:hidden;display:flex;flex-direction:column;cursor:pointer;text-align:left;padding:0;font:inherit;color:inherit}
.pcard:hover{box-shadow:0 6px 24px rgba(18,23,51,.12)}
.thumb{position:relative;aspect-ratio:4/5;background:var(--soft) center/cover no-repeat;display:block}
.thumb .badge{position:absolute;top:8px;left:8px;background:rgba(0,0,0,.66);color:#fff;font-size:12px;font-weight:600;padding:2px 8px;border-radius:99px}
.thumb .hook{position:absolute;top:8px;right:8px;font-size:12px;font-weight:700;padding:2px 8px;border-radius:99px;color:#fff}
.thumb .nothumb{position:absolute;inset:0;display:grid;place-items:center;color:var(--mut);font-size:13px}
.h-good{background:#0b7a3b}.h-mid{background:#b26b00}.h-bad{background:#c0202b}
.pcard .body{padding:10px 12px 12px;display:flex;flex-direction:column;gap:6px}
.pcard .cap{font-size:13px;color:var(--mut);display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;min-height:2.6em}
.pcard .dt{font-size:12px;color:var(--mut)}
.pm{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:4px 8px}
.pm div{font-size:11px;color:var(--mut)}.pm b{display:block;font:700 15px Outfit,sans-serif;color:var(--ink)}
.tthumb{width:52px;height:65px;border-radius:6px;object-fit:cover;background:var(--soft);display:block}
td.tc{white-space:normal;min-width:240px}.tcw{display:flex;gap:10px;align-items:center}.tcw span{font-size:13px;color:var(--mut);display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.pill{font-size:12px;font-weight:700;padding:2px 8px;border-radius:99px;color:#fff;white-space:nowrap}
.hi{display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:14px}
.hi .pcard .lbl{font-size:12px;font-weight:700;color:var(--acc);text-transform:uppercase;letter-spacing:.03em}
.hi .pcard .big{font:800 22px Outfit,sans-serif}
dialog{position:fixed;overflow:auto;max-height:92vh;border:0;border-radius:16px;padding:0;max-width:min(760px,94vw);width:100%;box-shadow:0 20px 60px #0007}
dialog .thumb .hook{display:none}
dialog::backdrop{background:rgba(10,12,30,.6)}
.dlg{display:grid;grid-template-columns:280px minmax(0,1fr);gap:0;overflow:hidden;border-radius:16px}
.dlg .thumb{aspect-ratio:auto;width:100%;height:100%;min-height:350px;background-size:cover;background-position:center}
.dlg .in{padding:18px 20px 20px}.dlg h3{margin:0 0 4px}.dlg .cap2{font-size:13px;color:var(--mut);max-height:7.5em;overflow:auto;white-space:pre-line;margin:8px 0 12px}
.dlg .mg{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:8px}
.dlg .mg div{background:var(--soft);border-radius:8px;padding:8px 10px;font-size:12px;color:var(--mut)}.dlg .mg b{display:block;font:700 17px Outfit,sans-serif;color:var(--ink)}
dialog .x{position:absolute;z-index:2;top:10px;right:10px;width:40px;height:40px;border-radius:50%;border:0;background:rgba(0,0,0,.6);color:#fff;font-size:20px;cursor:pointer}
@media(max-width:640px){.dlg{grid-template-columns:minmax(0,1fr)}.dlg .thumb{min-height:0;height:auto;aspect-ratio:4/3}.dlg .mg{grid-template-columns:repeat(2,minmax(0,1fr))}}
.best3{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px;margin-top:14px}
@media(max-width:640px){.best3{grid-template-columns:minmax(0,1fr)}}
.bcard{background:var(--bg);border:1px solid var(--line);border-radius:12px;padding:12px 14px}.bcard.first{border-color:var(--gold);box-shadow:inset 0 0 0 1px var(--gold)}
.bcard .l{font-size:13px;color:var(--mut)}.bcard .num{font:800 24px Outfit,sans-serif}.bcard .s{font-size:13px;color:var(--mut)}
.hbars{display:grid;grid-template-columns:repeat(24,minmax(0,1fr));gap:4px;align-items:end;height:220px;margin-top:10px;padding-bottom:22px;position:relative}
.hc{display:flex;flex-direction:column;justify-content:flex-end;align-items:center;height:100%;position:relative}
.hb2{width:100%;border-radius:4px 4px 0 0;background:color-mix(in srgb,var(--acc) 45%,#fff)}.hc.top .hb2{background:var(--gold)}
.hv{font-size:11px;font-weight:700;margin-bottom:3px;white-space:nowrap}.hl2{position:absolute;bottom:-20px;font-size:11px;color:var(--mut);white-space:nowrap}
.hc.top .hl2{color:var(--ink);font-weight:700}
@media(max-width:640px){.hbars{gap:2px;height:180px}.hv{display:none}.hl2{font-size:10px}.hl2:not(.m3){display:none}}
.heat{display:grid;grid-template-columns:3.2em repeat(24,minmax(0,1fr));gap:2px;font-size:11px;color:var(--mut);margin-top:10px}
.heat div{aspect-ratio:1;border-radius:3px}.heat .hl{aspect-ratio:auto;display:flex;align-items:center}
.heat .hh{aspect-ratio:auto;text-align:center}
@media(max-width:640px){.heat{grid-template-columns:2.6em repeat(24,minmax(0,1fr));font-size:9px}}
.trio .pair{grid-template-columns:4.5em minmax(0,1fr) 3.6em}.pair .c{background:#9aa3c7}
.note2{font-size:13px;color:var(--mut);margin-top:10px}
.fmtt td:first-child{font-weight:600}
.gl{font-size:12px;font-weight:700;padding:2px 8px;border-radius:99px;white-space:nowrap}.gl.ok{background:#e3f5ea;color:#0b6b33}.gl.no{background:#fde7e8;color:#a3121c}.gl.na{background:var(--soft);color:var(--mut)}
.goals{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:10px}
.goal{background:var(--bg);border:1px solid var(--line);border-radius:12px;padding:12px 14px;display:flex;flex-direction:column;gap:4px}
.goal .l{font-size:13px;color:var(--mut)}.goal .num{font:800 24px Outfit,sans-serif}.goal .s{font-size:12px;color:var(--mut)}
.pf{display:grid;gap:10px;margin-top:6px}
.pf .fstep{display:grid;grid-template-columns:10em minmax(0,1fr) 12em;gap:12px;align-items:center}
.pf .bar{height:38px;border-radius:8px;background:var(--acc);display:flex;align-items:center;padding:0 12px;color:#fff;font:700 15px Outfit,sans-serif;white-space:nowrap;min-width:fit-content}
.pf .fstep:nth-child(2) .bar{background:color-mix(in srgb,var(--acc) 70%,var(--gold))}.pf .fstep:nth-child(3) .bar{background:var(--gold);color:#111}.pf .fstep:nth-child(4) .bar{background:var(--acc2)}
.pf .rate{font-size:13px;color:var(--mut);text-align:right}.pf .rate b{display:block;color:var(--ink);font-size:15px}
@media(max-width:640px){.pf .fstep{grid-template-columns:minmax(0,1fr) 7em}.pf .lbl{grid-column:1/-1;margin-bottom:-6px;font-weight:600}}
.flag{font-size:12px;font-weight:600;color:#a35a00;background:#fff3df;border-radius:99px;padding:2px 8px;white-space:nowrap}
.seq{font-variant-numeric:tabular-nums;white-space:normal}.ins{font-size:14px;background:var(--soft);border-left:3px solid var(--gold);padding:10px 14px;border-radius:0 8px 8px 0;margin:12px 0 0}
.alt .ins,.alt .goal{background:var(--bg)}
.base{font-size:12px;font-weight:600;color:var(--acc)}
</style>
</head>
<body>
<nav class="nav" aria-label="Seções do relatório"><div class="wrap" id="navw"><span class="brand"><?= h($client['name']) ?></span></div></nav>
<main id="view"><div class="band hero"><div class="wrap"><p>Carregando o relatório…</p></div></div></main>
<dialog id="dlg" aria-label="Detalhes do post"></dialog>
<footer class="band alt"><div class="wrap small" id="foot"></div><div class="wrap bus"><span class="blogo" aria-hidden="true">B</span><span>Relatório preparado pela <b><?= h($agency ?: "Bus Digital") ?></b> · <a href="https://busdigital.com.br" target="_blank" rel="noopener">busdigital.com.br</a></span></div></footer>
<script id="data" type="application/json"><?= $json ?></script>
<script>
{
const P=JSON.parse(document.getElementById('data').textContent),D=P.R,C=P.C,KEYS=D.KEYS,LAST=D.LAST,TODAY=D.TODAY||D.LAST,PR=D.PROFILE,MON=D.MON,PER=D.PER,POSTS=D.POSTS,STO=D.STORIES,AUD=D.AUD;
const MNAME=['janeiro','fevereiro','março','abril','maio','junho','julho','agosto','setembro','outubro','novembro','dezembro'],WD=['Dom','Seg','Ter','Qua','Qui','Sex','Sáb'],WDL=['domingo','segunda','terça','quarta','quinta','sexta','sábado'];
const mi=k=>+k.slice(5,7)-1,MN=k=>MNAME[mi(k)],MC=k=>MN(k)[0].toUpperCase()+MN(k).slice(1),MS=k=>MC(k).slice(0,3);
const nf=new Intl.NumberFormat('pt-BR'),n=v=>v==null?'—':nf.format(Math.round(v));
const pc=v=>v==null||!isFinite(v)?'—':(v*100).toLocaleString('pt-BR',{maximumFractionDigits:1})+'%',pc2=v=>v==null||!isFinite(v)?'—':(v*100).toLocaleString('pt-BR',{minimumFractionDigits:2,maximumFractionDigits:2})+'%';
const esc=s=>String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c])),safe=u=>/^https:\/\//.test(u||'')||/^\/[^/]/.test(u||'')?esc(u):'#';
const kil=v=>v==null?'—':v>=1e6?(v/1e6).toLocaleString('pt-BR',{maximumFractionDigits:2})+' mi':v>=1e4?(v/1e3).toLocaleString('pt-BR',{maximumFractionDigits:1})+' mil':n(v);
const sg=v=>(v>0?'+':v<0?'−':'')+n(Math.abs(v));
const P2=x=>String(x).padStart(2,'0'),dmy=s=>s.slice(8,10)+'/'+s.slice(5,7)+'/'+s.slice(0,4),dm=s=>s.slice(8,10)+'/'+s.slice(5,7);
const toD=s=>new Date(Date.UTC(+s.slice(0,4),+s.slice(5,7)-1,+s.slice(8,10))),iso=d=>d.getUTCFullYear()+'-'+P2(d.getUTCMonth()+1)+'-'+P2(d.getUTCDate());
const add=(s,k)=>{const d=toD(s);d.setUTCDate(d.getUTCDate()+k);return iso(d)},monthEnd=s=>{const d=toD(s.slice(0,7)+'-01');d.setUTCMonth(d.getUTCMonth()+1);d.setUTCDate(0);return iso(d)};
const tm=s=>{if(s==null)return '—';s=Math.round(s);const m=Math.floor(s/60);return m?m+'min '+P2(s%60)+'s':s+'s'},hrs=ms=>{if(!ms)return '—';const s=ms/1000;if(s<60)return Math.round(s)+'s';const h=Math.floor(s/3600),m=Math.round(s%3600/60);return h?h+'h '+m+'min':m+'min'};
const view=document.getElementById('view'),dlg=document.getElementById('dlg');let ros=[];
const css=getComputedStyle(document.documentElement),GOLD=css.getPropertyValue('--gold').trim()||'#f6bd2a',dark={grid:'rgba(255,255,255,.14)',c1:GOLD,c2:'#9ec5ff',tx:'rgba(255,255,255,.78)'};
const FMT={reels:'Reels',carrossel:'Carrossel',imagem:'Imagem',video:'Vídeo',story:'Story'};
const er=p=>p.reach?p.inter/p.reach:null,hook=p=>p.f!=='reels'||p.skip==null?null:Math.max(0,100-p.skip)/100;
const hcls=h=>h==null?'':h>=.7?'h-good':h>=.5?'h-mid':'h-bad',hlab=h=>h==null?'':h>=.7?'bom':h>=.5?'médio':'fraco';
const firstLine=s=>(String(s||'').split('\n').find(x=>x.trim())||'(sem legenda)').trim();
const kbx=a=>a.map(k=>`<div class="k${k[3]?' hl':''}"><div class="l">${k[0]}</div><div class="num">${k[1]}</div><div class="s">${k[2]||''}</div>${k[4]||''}</div>`).join('');
const delta=(c,p,inv)=>{if(p==null||c==null)return '';if(!p)return '';const x=c/p-1;if(Math.abs(x)<.005)return '<div class="d eq">= período anterior</div>';const g=inv?x<0:x>0;return `<div class="d ${g?'up':'dn'}">${x>0?'▲':'▼'} ${pc(Math.abs(x))} vs período anterior</div>`};
const avg=(a,f)=>{const v=a.map(f).filter(x=>x!=null&&isFinite(x));return v.length?v.reduce((s,x)=>s+x,0)/v.length:null};
const sum=(a,f)=>a.reduce((s,x)=>s+(f(x)||0),0),days=(a,b)=>Math.round((toD(b)-toD(a))/864e5)+1;
const base=()=>PR.followers||0,ofBase=p=>base()?p.reach/base():null;
const pctf=v=>(v*100).toLocaleString('pt-BR',{maximumFractionDigits:0})+'%';
// metas de referência (ajustáveis)
const GOALS={hook:.5,reachBase:1,saves:1,shares:1,conv:.05,perWeek:3,perDay:3};
const ok=(v,g,inv)=>v==null?'<span class="gl na">sem dado</span>':(inv?v<=g:v>=g)?'<span class="gl ok">✓ bateu</span>':'<span class="gl no">✗ abaixo</span>';
// legenda "útil": sem menções, hashtags e pontuação
const capText=c=>String(c||'').replace(/[@#][\p{L}\p{N}_.]+/gu,'').replace(/[^\p{L}\p{N} ]+/gu,' ').replace(/\s+/g,' ').trim().toLowerCase();

/* ---------- gráficos ---------- */
function barsLine(box,labels,bars,line,opt){const svg=box.querySelector('svg'),tip=box.querySelector('.tip'),f1=opt.f1||kil,f2=opt.f2||kil;
 const draw=()=>{const W=box.clientWidth,H=box.clientHeight;if(W<120||H<80)return;const m={l:58,r:52,t:12,b:26},w=W-m.l-m.r,h=H-m.t-m.b,N=labels.length,bw=w/Math.max(N,1);
  const lv=line.filter(v=>v!=null),mb=Math.max(...bars,1)*1.1,ml=(opt.lmax||Math.max(...lv,opt.lmin||1)*1.1),y1=v=>m.t+h-v/mb*h,y2=v=>m.t+h-v/ml*h,x=i=>m.l+i*bw+bw/2;let s='';
  const every=Math.max(1,Math.ceil(N/(W/46)));
  for(let g=0;g<=4;g++){const yy=m.t+h-g/4*h;s+=`<line x1="${m.l}" x2="${W-m.r}" y1="${yy}" y2="${yy}" stroke="${opt.grid}"/><text x="${m.l-6}" y="${yy+4}" fill="${opt.c1}" font-size="11" text-anchor="end">${f1(mb*g/4)}</text><text x="${W-m.r+6}" y="${yy+4}" fill="${opt.c2}" font-size="11">${f2(ml*g/4)}</text>`}
  bars.forEach((v,i)=>{s+=`<rect x="${x(i)-bw*.34}" y="${y1(v)}" width="${bw*.68}" height="${m.t+h-y1(v)}" rx="2" fill="${opt.c1}"/>`;if(i%every==0)s+=`<text x="${x(i)}" y="${H-7}" fill="${opt.tx}" font-size="11" text-anchor="middle">${labels[i]}</text>`});
  let seg=[];const segs=[];line.forEach((v,i)=>{if(v==null){if(seg.length)segs.push(seg);seg=[]}else seg.push(x(i)+','+y2(v))});if(seg.length)segs.push(seg);
  segs.forEach(q=>s+=`<polyline fill="none" stroke="${opt.c2}" stroke-width="2.5" points="${q.join(' ')}"/>`);line.forEach((v,i)=>{if(v!=null)s+=`<circle cx="${x(i)}" cy="${y2(v)}" r="${N>30?2.5:4}" fill="${opt.c2}"/>`});
  labels.forEach((l,i)=>s+=`<rect data-i="${i}" x="${m.l+i*bw}" y="${m.t}" width="${bw}" height="${h}" fill="transparent"/>`);svg.innerHTML=s};
 const ro=new ResizeObserver(draw);ro.observe(box);ros.push(ro);
 svg.addEventListener('pointermove',e=>{const i=e.target.dataset?.i;if(i==null){tip.style.display='none';return}const bx=box.getBoundingClientRect();tip.innerHTML=opt.tip(+i);tip.style.display='block';tip.style.left=Math.max(4,Math.min(e.clientX-bx.left+10,bx.width-tip.offsetWidth-4))+'px';tip.style.top=Math.max(0,e.clientY-bx.top-56)+'px'});
 svg.addEventListener('pointerleave',()=>tip.style.display='none')}
function folChart(box,K){const svg=box.querySelector('svg'),tip=box.querySelector('.tip');
 const draw=()=>{const W=box.clientWidth,H=box.clientHeight;if(W<120||H<80||!K.length)return;const m={l:46,r:14,t:18,b:30},w=W-m.l-m.r,h=H-m.t-m.b,gw=w/K.length;
  const mx=Math.max(...K.map(k=>MON[k].follows),1)*1.15,mn=-Math.max(Math.max(...K.map(k=>MON[k].unfollows))*1.15,mx*.2),y=v=>m.t+(mx-v)/(mx-mn)*h;let s='';
  [mn,0,mx].forEach(v=>{s+=`<line x1="${m.l}" x2="${W-m.r}" y1="${y(v)}" y2="${y(v)}" stroke="rgba(255,255,255,${v==0?.4:.14})"/><text x="${m.l-6}" y="${y(v)+4}" fill="rgba(255,255,255,.78)" font-size="11" text-anchor="end">${sg(Math.round(v))}</text>`});
  K.forEach((k,i)=>{const c=m.l+i*gw+gw/2,bw=Math.min(gw*.26,40),M=MON[k];
   s+=`<rect x="${c-bw-3}" y="${y(M.follows)}" width="${bw}" height="${y(0)-y(M.follows)}" rx="3" fill="${GOLD}"/><rect x="${c+3}" y="${y(0)}" width="${bw}" height="${y(-M.unfollows)-y(0)}" rx="3" fill="rgba(255,255,255,.4)"/>`;
   s+=`<text x="${c}" y="${H-8}" fill="#fff" font-size="12" font-weight="600" text-anchor="middle">${MS(k)}${k==LAST.slice(0,7)?'*':''}</text><rect data-i="${i}" x="${m.l+i*gw}" y="${m.t}" width="${gw}" height="${h}" fill="transparent"/>`});
  s+=`<polyline fill="none" stroke="#9ec5ff" stroke-width="3" points="${K.map((k,i)=>(m.l+i*gw+gw/2)+','+y(MON[k].follows-MON[k].unfollows)).join(' ')}" pointer-events="none"/>`;
  K.forEach((k,i)=>{const cx=m.l+i*gw+gw/2,v=MON[k].follows-MON[k].unfollows,cy=y(v);s+=`<circle cx="${cx}" cy="${cy}" r="5" fill="#9ec5ff" pointer-events="none"/><text x="${cx}" y="${cy-10}" fill="#9ec5ff" font-size="12" font-weight="700" text-anchor="middle" pointer-events="none">${sg(v)}</text>`});svg.innerHTML=s};
 const ro=new ResizeObserver(draw);ro.observe(box);ros.push(ro);
 svg.addEventListener('pointermove',e=>{const i=e.target.dataset?.i;if(i==null){tip.style.display='none';return}const k=K[i],M=MON[k],bx=box.getBoundingClientRect();tip.innerHTML=`<b>${MC(k)}</b><br>Novos: ${n(M.follows)} · Saíram: ${n(M.unfollows)}<br>Saldo: ${sg(M.follows-M.unfollows)}`;tip.style.display='block';tip.style.left=Math.max(4,Math.min(e.clientX-bx.left+10,bx.width-tip.offsetWidth-4))+'px';tip.style.top=Math.max(0,e.clientY-bx.top-60)+'px'});
 svg.addEventListener('pointerleave',()=>tip.style.display='none')}

/* ---------- período ---------- */
const MK=KEYS.filter(k=>MON[k]);
const PERIODS=(PER.last30?[['30','Últimos 30 dias',PER.last30.since,PER.last30.until]]:[]).concat(MK.slice().reverse().map(k=>[k,MC(k)+(k==LAST.slice(0,7)?' (até '+LAST.slice(8)+')':''),k+'-01',k==LAST.slice(0,7)?LAST:monthEnd(k+'-01')]));
let SEL=PERIODS[0]?.[0]||null;
const cur=()=>{if(SEL==='30')return [PER.last30,PER.prev30];const i=MK.indexOf(SEL);return [MON[SEL],i>0?MON[MK[i-1]]:null]};
const perOf=id=>PERIODS.find(p=>p[0]==id);

/* ---------- posts: filtro ---------- */
const PRE=[['30','Últimos 30 dias',()=>[add(TODAY,-29),TODAY]],['90','Últimos 90 dias',()=>[add(TODAY,-89),TODAY]],['mes','Este mês',()=>[TODAY.slice(0,7)+'-01',TODAY]],
 ['ant','Mês passado',()=>{const a=add(TODAY.slice(0,7)+'-01',-1).slice(0,7)+'-01';return [a,monthEnd(a)]}],['tudo','Todos',()=>[KEYS[0]+'-01',TODAY]]];
let PF={p:'90',a:null,b:null,f:'todos',s:'d'};const setP=p=>{const x=PRE.find(q=>q[0]==p);if(x){const[a,b]=x[2]();PF.p=p;PF.a=a;PF.b=b}};setP('90');
const inR=(p,a,b)=>p.d.slice(0,10)>=a&&p.d.slice(0,10)<=b;
const SORTS=[['d','Mais recentes',p=>p.d],['reach','Alcance',p=>p.reach],['views','Visualizações',p=>p.views],['inter','Interações',p=>p.inter],['er','Taxa de engajamento',er],['saves','Salvamentos',p=>p.saves],['shares','Compartilhamentos',p=>p.shares],['follows','Seguidores ganhos',p=>p.follows],['base','Alcance ÷ base',ofBase],['hook','Hook (Reels)',hook],['aw','Tempo médio (Reels)',p=>p.aw]];
const sortBy=(a,key)=>{const f=SORTS.find(s=>s[0]==key)[2];return [...a].sort((x,y)=>{const u=f(x),v=f(y);if(u==null&&v==null)return 0;if(u==null)return 1;if(v==null)return -1;return u<v?1:u>v?-1:0})};
const thumbDiv=(p,extra='')=>`<span class="thumb" style="${p.th?`background-image:url('${safe(p.th)}')`:''}">${p.th?'':'<span class="nothumb">sem miniatura</span>'}<span class="badge">${FMT[p.f]}</span>${p.f=='reels'&&hook(p)!=null?`<span class="hook ${hcls(hook(p))}">hook ${pc(hook(p))}</span>`:''}${extra}</span>`;
const card=p=>`<button class="pcard" data-id="${esc(p.id)}">${thumbDiv(p)}<span class="body"><span class="dt">${dmy(p.d)} · ${p.d.slice(11)}${ofBase(p)!=null?` · <span class="base">${pctf(ofBase(p))} da base</span>`:''}</span><span class="cap">${esc(firstLine(p.cap))}</span>
 <span class="pm"><div><b>${kil(p.reach)}</b>alcance</div><div><b>${kil(p.views)}</b>visualiz.</div><div><b>${pc(er(p))}</b>engaj.</div>
 ${p.f=='reels'?`<div><b>${tm(p.aw)}</b>tempo médio</div><div><b>${n(p.saves)}</b>salv.</div><div><b>${n(p.shares)}</b>compart.</div>`:`<div><b>${n(p.inter)}</b>interações</div><div><b>${n(p.saves)}</b>salv.</div><div><b>${n(p.shares)}</b>compart.</div>`}</span></span></button>`;
function openPost(id){const p=POSTS.concat(STO).find(x=>x.id==id);if(!p)return;const h=hook(p);
 const M=[["Alcance",n(p.reach)],["Alcance ÷ seguidores",ofBase(p)!=null?pctf(ofBase(p)):'—'],["Visualizações",n(p.views)],["Taxa de engajamento",pc2(er(p))],["Curtidas",n(p.likes)],["Comentários",n(p.comments)],["Salvamentos",n(p.saves)],["Compartilhamentos",n(p.shares)],["Reposts",n(p.reposts)],["Interações",n(p.inter)],
  ["Taxa de salvamento",pc2(p.reach?p.saves/p.reach:null)],["Taxa de compartilhamento",pc2(p.reach?p.shares/p.reach:null)],["Seguidores ganhos",n(p.follows)],["Visitas ao perfil",n(p.pv)]]
  .concat(p.f=='reels'?[["Hook (não pularam)",h!=null?pc(h)+' · '+hlab(h):'—'],["Taxa de pulo",p.skip!=null?pc(p.skip/100):'—'],["Tempo médio assistido",tm(p.aw)],["Tempo total assistido",hrs(p.wt)],["Visualizações no Facebook",n(p.cross)]]:[])
  .concat(p.f=='story'?[["Respostas",n(p.replies)],["Cliques no link",n(p.links)]]:[]);
 dlg.innerHTML=`<div class="dlg">${thumbDiv(p)}<div class="in"><span class="tag">${FMT[p.f]} · ${dmy(p.d)} às ${p.d.slice(11)}</span><h3 style="margin-top:8px">${esc(firstLine(p.cap)).slice(0,120)}</h3>
 <div class="cap2">${esc(p.cap)}</div><div class="mg">${M.map(x=>`<div><b>${x[1]}</b>${x[0]}</div>`).join('')}</div>
 <p style="margin:14px 0 0"><a href="${safe(p.url)}" target="_blank" rel="noopener">Abrir no Instagram ↗</a></p></div></div><button class="x" aria-label="Fechar">×</button>`;
 const x=dlg.querySelector('.x');x.onclick=()=>dlg.close();dlg.showModal();x.focus();dlg.scrollTop=0}
dlg.addEventListener('click',e=>{if(e.target===dlg)dlg.close()});
const wireCards=root=>root.querySelectorAll('.pcard').forEach(b=>b.addEventListener('click',()=>openPost(b.dataset.id)));

/* ---------- navegação ---------- */
const TABS=[['geral','Visão geral'],['posts','Posts'],['reels','Reels'],['ritmo','Ritmo e horário']].concat(STO.length?[['stories','Stories']]:[]).concat([['publico','Público']]);
document.getElementById('navw').insertAdjacentHTML('beforeend',TABS.map(t=>`<a href="#${t[0]}">${t[1]}</a>`).join(''));
document.getElementById('foot').innerHTML=`<b>Fonte:</b> Instagram Insights${PR.user?' (@'+esc(PR.user)+')':''}, extraído via Stract, só conteúdo orgânico. Números do perfil até ${dmy(LAST)}; posts e stories até ${dmy(TODAY)} (os de hoje ainda estão crescendo). Alcance e contas engajadas contam pessoas únicas no período; as métricas de cada post são acumuladas desde a publicação. Taxa de engajamento = interações ÷ alcance. Hook = 100% − taxa de pulo do Reels (quem não passou o vídeo nos primeiros segundos); referência: 70% ou mais é bom, de 50% a 70% é médio, abaixo de 50% é fraco. O Instagram não informa visualizações de 3 segundos nem retenção de 25% a 100% para posts orgânicos. Horários em Brasília.`;
const heroTop=()=>`<div class="prof">${PR.pic?`<img src="${safe(PR.pic)}" alt="">`:'<span class="ph"></span>'}<div><b>${esc(PR.name)}</b><span>@${esc(PR.user)}</span><div class="pstats"><span><b>${n(PR.followers)}</b>seguidores</span><span><b>${n(PR.following)}</b>seguindo</span><span><b>${n(PR.media)}</b>posts</span></div></div></div>`;
const filterBar=()=>`<div class="filt" role="group" aria-label="Período dos posts">${PRE.map(x=>`<button data-pre="${x[0]}" aria-pressed="${PF.p==x[0]}">${x[1]}</button>`).join('')}<button data-pre="custom" aria-pressed="${PF.p=='custom'}">Personalizado</button>
 <span class="dates${PF.p=='custom'?' on':''}"><label>De <input type="date" id="da" value="${PF.a}" max="${TODAY}"></label><label>até <input type="date" id="db" value="${PF.b}" max="${TODAY}"></label></span></div>
 <p class="per">Posts publicados de ${dmy(PF.a)} a ${dmy(PF.b)}</p>`;
function wireFilter(){document.querySelectorAll('[data-pre]').forEach(x=>x.addEventListener('click',()=>{if(x.dataset.pre=='custom')PF.p='custom';else setP(x.dataset.pre);route()}));
 const da=document.getElementById('da'),db=document.getElementById('db');[da,db].forEach(el=>el&&el.addEventListener('change',()=>{if(da.value&&db.value){PF.a=da.value<db.value?da.value:db.value;PF.b=da.value<db.value?db.value:da.value;PF.p='custom';route()}}))}

/* ---------- Visão geral ---------- */
function geral(){if(!SEL)return `<header class="band hero"><div class="wrap">${heroTop()}<h1>Ainda sem dados do perfil</h1><p>Clique em Atualizar no painel de clientes para buscar os dados.</p></div></header>`;
 const [X,Y]=cur(),pp=perOf(SEL),a=pp[2],b=pp[3],bp=b===LAST?TODAY:b,posts=POSTS.filter(p=>inR(p,a,bp)),net=X.follows-X.unfollows,base=PR.followers-net;
 const erx=X.reach?X.interactions/X.reach:null,ery=Y&&Y.reach?Y.interactions/Y.reach:null;
 const kp=[["Alcance",kil(X.reach),'contas únicas que viram o conteúdo',1,delta(X.reach,Y?.reach)],["Visualizações",kil(X.views),'vezes que o conteúdo apareceu',0,delta(X.views,Y?.views)],
  ["Interações",n(X.interactions),'curtidas, coment., salv., compart.',0,delta(X.interactions,Y?.interactions)],["Taxa de engajamento",pc2(erx),'interações ÷ alcance',0,delta(erx,ery)],
  ["Contas engajadas",n(X.engaged),'pessoas únicas que interagiram',0,delta(X.engaged,Y?.engaged)],["Visitas ao perfil",n(X.profile_views),'no período',0,delta(X.profile_views,Y?.profile_views)],
  ["Novos seguidores",'+'+n(X.follows),`${n(X.unfollows)} deixaram de seguir`,0,delta(X.follows,Y?.follows)],["Saldo de seguidores",sg(net),base>0?`crescimento de ${pc(net/base)} sobre a base`:'',0,''],
  ["Alcance sobre a base",PR.followers?pc(X.reach/PR.followers):'—','alcance ÷ seguidores',0,''],["Posts publicados",n(posts.length),['reels','carrossel','imagem','video'].map(f=>[f,posts.filter(p=>p.f==f).length]).filter(x=>x[1]).map(x=>x[1]+' '+FMT[x[0]].toLowerCase()).join(' · '),0,''],
  ["Curtidas",n(X.likes),'',0,delta(X.likes,Y?.likes)],["Compartilhamentos",n(X.shares),'',0,delta(X.shares,Y?.shares)]];
 const fm=['reels','carrossel','imagem','video'].map(f=>[f,posts.filter(p=>p.f==f)]).filter(x=>x[1].length);
 const hi=[['Maior alcance',p=>p.reach,p=>kil(p.reach)+' contas'],['Mais interações',p=>p.inter,p=>n(p.inter)+' interações'],['Mais salvamentos',p=>p.saves,p=>n(p.saves)+' salvamentos'],['Mais compartilhamentos',p=>p.shares,p=>n(p.shares)+' compart.'],['Melhor hook',hook,p=>'hook '+pc(hook(p))],['Mais seguidores',p=>p.follows,p=>'+'+n(p.follows)+' seguidores']]
  .map(([l,f,t])=>{const c=posts.filter(p=>f(p)!=null&&f(p)>0).sort((x,y)=>f(y)-f(x))[0];return c?[l,c,t(c)]:null}).filter(Boolean);
 return `<header class="band hero"><div class="wrap">${heroTop()}
  <div class="filt" role="group" aria-label="Período">${PERIODS.map(p=>`<button data-per="${p[0]}" aria-pressed="${p[0]==SEL}">${p[1]}</button>`).join('')}</div>
  <p class="per">${dmy(a)} a ${dmy(b)}${Y?` · comparado com ${SEL=='30'?'os 30 dias anteriores':MN(MK[MK.indexOf(SEL)-1])}`:''}</p>
  <h1>${kil(X.reach)} contas alcançadas e saldo de ${sg(net)} seguidores</h1>
  <div class="kpis4">${kbx(kp)}</div>
 </div></header>
 ${funnelSec(X,Y)}
 ${hi.length?`<section class="band"><div class="wrap"><h2>Destaques do período</h2><p class="lede">Os posts publicados de ${dmy(a)} a ${dmy(bp)} que mais se destacaram em cada critério.</p>
  <div class="hi">${hi.map(([l,p,t])=>`<button class="pcard" data-id="${esc(p.id)}">${thumbDiv(p)}<span class="body"><span class="lbl">${l}</span><span class="big">${t}</span><span class="cap">${esc(firstLine(p.cap))}</span></span></button>`).join('')}</div></div></section>`:''}
 ${fm.length?`<section class="band alt"><div class="wrap"><h2>Desempenho por formato</h2><p class="lede">Média por post de cada formato publicado no período.</p>
  <div class="scroll"><table class="stack fmtt"><thead><tr><th>Formato</th><th>Posts</th><th>Alcance médio</th><th>Visualizações médias</th><th>Interações médias</th><th>Engajamento médio</th><th>Salvamentos médios</th><th>Compart. médios</th><th>Hook médio</th></tr></thead><tbody>
  ${fm.map(([f,a])=>`<tr><td>${FMT[f]}</td><td>${a.length}</td><td>${n(avg(a,p=>p.reach))}</td><td>${n(avg(a,p=>p.views))}</td><td>${n(avg(a,p=>p.inter))}</td><td>${pc2(avg(a,er))}</td><td>${n(avg(a,p=>p.saves))}</td><td>${n(avg(a,p=>p.shares))}</td><td>${f=='reels'?pc(avg(a,hook)):'—'}</td></tr>`).join('')}</tbody></table></div></div></section>`:''}
 <section class="band"><div class="wrap"><h2>Seguidores e alcance mês a mês</h2>
  <div class="duo"><div class="chartbox" style="background:var(--deep)"><div class="lg"><span><i style="background:${GOLD}"></i>Novos</span><span><i style="background:rgba(255,255,255,.4)"></i>Deixaram de seguir</span><span><i style="background:#9ec5ff;border-radius:50%"></i>Saldo</span></div><div class="fig" id="fol"><svg></svg><div class="tip"></div></div></div>
  <div class="chartbox" style="background:var(--deep)"><div class="lg"><span><i style="background:${GOLD}"></i>Contas alcançadas</span><span><i style="background:#9ec5ff;border-radius:50%"></i>Interações</span></div><div class="fig" id="ev"><svg></svg><div class="tip"></div></div></div></div>
  <p class="note2">* mês em andamento.</p>
  ${monthTable()}
 </div></section>`}
function wireGeral(){document.querySelectorAll('[data-per]').forEach(x=>x.addEventListener('click',()=>{SEL=x.dataset.per;route()}));wireCards(view);
 if(document.getElementById('fol'))folChart(document.getElementById('fol'),MK);
 const ev=document.getElementById('ev');if(ev)barsLine(ev,MK.map(k=>MS(k)+(k==LAST.slice(0,7)?'*':'')),MK.map(k=>MON[k].reach),MK.map(k=>MON[k].interactions),{...dark,tip:i=>`<b>${MC(MK[i])}</b><br>${n(MON[MK[i]].reach)} contas alcançadas<br>${n(MON[MK[i]].interactions)} interações<br>${n(MON[MK[i]].views)} visualizações`})}

const BTN={EMAIL:'E-mail',CALL:'Ligar',DIRECTION:'Como chegar',TEXT:'Mensagem (WhatsApp/SMS)',BOOK_NOW:'Agendar',INSTANT_EXPERIENCE:'Experiência instantânea',CALL_TO_ACTION:'Botão de ação'};
function funnelSec(X,Y){if(!X.reach)return '';const v=X.profile_views,f=X.follows,tp=X.taps,r1=v/X.reach,r2=v?f/v:null,y2=Y&&Y.profile_views?Y.follows/Y.profile_views:null,hasT=X.tapsBy!=null||tp>0;
 const st=[['Contas alcançadas',X.reach,null,''],['Visitas ao perfil',v,r1,'dos alcançados visitaram o perfil'],['Novos seguidores',f,r2,'das visitas viraram seguidor']];
 const by=X.tapsBy?Object.entries(X.tapsBy).filter(x=>x[1]>0).sort((a,b)=>b[1]-a[1]):[];
 return `<section class="band"><div class="wrap"><h2>Funil do perfil</h2><p class="lede">Quantos dos que viram o conteúdo foram ao perfil e quantos começaram a seguir.</p>
  <div class="pf">${st.map(x=>`<div class="fstep"><span class="lbl">${x[0]}</span><div><div class="bar" style="width:${Math.max(6,Math.sqrt((x[1]||0)/X.reach)*100)}%">${n(x[1])}</div></div><span class="rate">${x[2]!=null?`<b>${pc2(x[2])}</b>${x[3]}`:''}</span></div>`).join('')}</div>
  ${r2!=null?`<p class="ins">${r2<.05?`Só ${pc(r2)} de quem visita o perfil começa a seguir. O gargalo está no perfil (bio, fixados, destaques), não no alcance.`:`${pc(r2)} de quem visita o perfil começa a seguir.`}${y2!=null?` No período anterior eram ${pc(y2)}.`:''}</p>`:''}
 </div></section>`}
function monthTable(){const K=MK,med=[...K.map(k=>MON[k].reach)].sort((a,b)=>a-b)[Math.floor(K.length/2)]||0;let fol=PR.followers;const baseEnd={};
 [...K].reverse().forEach(k=>{baseEnd[k]=fol;fol-=MON[k].follows-MON[k].unfollows});
 const rows=K.map(k=>{const M=MON[k],ps=POSTS.filter(p=>p.d.slice(0,7)==k),pr=sum(ps,p=>p.reach),paid=M.reach>3*med&&M.reach>1000&&pr<.3*M.reach;
  return `<tr><td>${MC(k)}${k==LAST.slice(0,7)?'*':''}</td><td>${ps.length}</td><td>${n(M.reach)}</td><td>${ps.length?n(pr/ps.length):'—'}</td><td>${baseEnd[k]?pctf(M.reach/baseEnd[k]):'—'}</td><td>${n(M.profile_views)}</td><td>${n(M.follows)}</td><td>${M.profile_views?pc(M.follows/M.profile_views):'—'}</td><td>${sg(M.follows-M.unfollows)}</td><td>${paid?'<span class="flag">⚠ possível anúncio</span>':''}</td></tr>`}).join('');
 return `<h3 style="margin-top:30px">Mês a mês</h3><div class="scroll"><table class="stack"><thead><tr><th>Mês</th><th>Posts</th><th>Alcance da conta</th><th>Alcance médio por post</th><th>Alcance ÷ base</th><th>Visitas ao perfil</th><th>Novos seguidores</th><th>Visita → seguidor</th><th>Saldo</th><th>Sinal</th></tr></thead><tbody>${rows}</tbody></table></div>
  <p class="note2">"Possível anúncio": o alcance da conta passou de 3 vezes o mês típico e os posts publicados no mês explicam menos de 30% dele. Para confirmar, é preciso cruzar com os anúncios. A base de cada mês é estimada a partir dos seguidores de hoje e dos saldos mensais.</p>`}

/* ---------- Ritmo e horário ---------- */
function ritmoTab(){const L=POSTS.filter(p=>inR(p,PF.a,PF.b)),N=days(PF.a,PF.b),byDay={};L.forEach(p=>{(byDay[p.d.slice(0,10)]=byDay[p.d.slice(0,10)]||[]).push(p)});
 const dd=Object.keys(byDay).sort(),gaps=[];const all=POSTS.map(p=>p.d.slice(0,10)).sort();
 for(let i=1;i<dd.length;i++)gaps.push([days(dd[i-1],dd[i])-1,dd[i-1],dd[i]]);const mg=gaps.sort((a,b)=>b[0]-a[0])[0];
 const since=all.length?days(all[all.length-1],TODAY)-1:null,maxDay=Math.max(0,...Object.values(byDay).map(a=>a.length));
 // ordem do dia
 const multi=dd.filter(d=>byDay[d].length>1),pos={};multi.forEach(d=>[...byDay[d]].sort((a,b)=>a.d<b.d?-1:1).forEach((p,i)=>{(pos[i+1]=pos[i+1]||[]).push(p.reach)}));
 const pk=Object.keys(pos).map(Number).sort((a,b)=>a-b),pmx=Math.max(1,...pk.map(k=>avg(pos[k],x=>x)));
 const p1=pos[1]?avg(pos[1],x=>x):null,p4=pk.filter(k=>k>=4).flatMap(k=>pos[k]),p4a=p4.length?avg(p4,x=>x):null;
 // legendas
 const grp={};L.forEach(p=>{const t=capText(p.cap);(grp[t]=grp[t]||[]).push(p)});const dup=Object.entries(grp).filter(([t,a])=>a.length>1).sort((a,b)=>b[1].length-a[1].length);
 const weak=L.filter(p=>capText(p.cap).split(' ').filter(Boolean).length<6),dupN=dup.reduce((s,x)=>s+x[1].length,0);
 // horário
 const on=D.ONLINE,onH=Array.from({length:24},(_,h)=>{const v=on.filter(r=>r[1]==h).map(r=>r[2]);return v.length?avg(v,x=>x):null}),
  ph=Array.from({length:24},(_,h)=>L.filter(p=>+p.d.slice(11,13)==h)),omx=Math.max(1,...onH.filter(v=>v!=null));
 const peak=onH.map((v,h)=>[h,v||0]).sort((a,b)=>b[1]-a[1]).slice(0,6).map(x=>x[0]),inPeak=L.filter(p=>peak.includes(+p.d.slice(11,13))).length;
 return `<header class="band hero"><div class="wrap"><div class="who">${esc(C.name)} · Ritmo e horário</div>${filterBar()}
  <h1>${L.length} posts em ${dd.length} ${dd.length==1?'dia':'dias'}${mg&&mg[0]>0?` · maior intervalo sem postar: ${mg[0]} dias`:''}</h1>
  <div class="kpis4">${kbx([["Posts por semana",L.length?(L.length/(N/7)).toLocaleString('pt-BR',{maximumFractionDigits:1}):'0',`no período de ${N} dias`,1],["Dias com post",n(dd.length),`de ${N} dias (${pc(dd.length/N)})`],["Máximo no mesmo dia",n(maxDay),'posts'],["Último post",since==null?'—':since<=0?'hoje':since==1?'ontem':`há ${since} dias`,all.length?dmy(all[all.length-1]):''],
   ["Maior intervalo",mg?`${mg[0]} dias`:'—',mg?`entre ${dm(mg[1])} e ${dm(mg[2])}`:''],["Posts no horário de pico",L.length?pc(inPeak/L.length):'—',`picos: ${[...peak].sort((a,b)=>a-b).map(h=>h+'h').join(', ')}`],["Legendas repetidas",n(dupN),`${dup.length} legendas usadas mais de uma vez`],["Legendas curtas",n(weak.length),'menos de 6 palavras além de @ e #']])}</div>
 </div></header>
 <section class="band"><div class="wrap"><h2>Posts por dia e alcance</h2><p class="lede">Barras: quantos posts saíram em cada ${N>120?'semana':'dia'}. Linha: alcance médio por post.</p>
  <div class="chartbox" style="background:var(--deep)"><div class="lg"><span><i style="background:${GOLD}"></i>Posts publicados</span><span><i style="background:#9ec5ff;border-radius:50%"></i>Alcance médio por post</span></div><div class="fig" id="rdia"><svg></svg><div class="tip"></div></div></div>
 </div></section>
 <section class="band alt"><div class="wrap"><h2>Ordem do dia</h2>
  ${multi.length?`<p class="lede">Nos ${multi.length} dias com mais de um post, o alcance médio de cada post pela ordem em que saiu.</p>
  ${pk.map(k=>{const v=avg(pos[k],x=>x);return `<div class="hb"><span>${k}º post</span><div class="t"><div style="width:${v/pmx*100}%"></div></div><span class="v"><b>${n(v)}</b> · ${pos[k].length} ${pos[k].length==1?'dia':'dias'}</span></div>`}).join('')}
  ${p1!=null&&p4a!=null?`<p class="ins">O 1º post do dia alcança em média ${n(p1)} contas; do 4º em diante, ${n(p4a)} (${p1?(p4a>=p1?'+':'−')+pc(Math.abs(p4a/p1-1)):''}). ${p4a<p1*.7?'Publicar muitos posts no mesmo dia está dividindo o alcance: espalhar ao longo da semana tende a render mais.':'O alcance se mantém mesmo com vários posts no dia.'}</p>`:''}
  <div class="scroll" style="margin-top:16px"><table class="stack"><thead><tr><th>Dia</th><th>Posts</th><th>Alcance de cada post, na ordem</th><th>Total</th></tr></thead><tbody>
  ${[...multi].reverse().slice(0,12).map(d=>{const a=[...byDay[d]].sort((x,y)=>x.d<y.d?-1:1);return `<tr><td>${dmy(d)}</td><td>${a.length}</td><td class="seq">${a.map(p=>`${p.d.slice(11)} <b>${n(p.reach)}</b>`).join(' → ')}</td><td>${n(sum(a,p=>p.reach))}</td></tr>`}).join('')}</tbody></table></div>`
  :'<p class="lede">Nenhum dia com mais de um post no período.</p>'}
 </div></section>
 <section class="band"><div class="wrap"><h2>Horário de postagem × seguidores online</h2>
  <p class="lede">Barras: média de seguidores online em cada hora. Linha: quantos posts saíram naquela hora no período. Horário de Brasília.</p>
  <div class="chartbox" style="background:var(--deep)"><div class="lg"><span><i style="background:${GOLD}"></i>Seguidores online (média)</span><span><i style="background:#9ec5ff;border-radius:50%"></i>Posts publicados</span></div><div class="fig" id="rhora"><svg></svg><div class="tip"></div></div></div>
  <div class="scroll" style="margin-top:16px"><table class="stack"><thead><tr><th>Hora</th><th>Seguidores online</th><th>Posts publicados</th><th>Alcance médio dos posts</th><th>Engaj. médio</th></tr></thead><tbody>
  ${ph.map((a,h)=>a.length||(onH[h]!=null&&onH[h]>=omx*.85)?`<tr><td>${h}h${peak.includes(h)?' <span class="gl ok">pico</span>':''}</td><td>${onH[h]!=null?n(Math.max(0,onH[h])):'—'}</td><td>${a.length}</td><td>${a.length?n(avg(a,p=>p.reach)):'—'}</td><td>${a.length?pc2(avg(a,er)):'—'}</td></tr>`:'').join('')}</tbody></table></div>
  ${L.length?`<p class="ins">${pc(inPeak/L.length)} dos posts saíram nos horários de pico (${[...peak].sort((a,b)=>a-b).map(h=>h+'h').join(', ')}).</p>`:''}
 </div></section>
 <section class="band alt"><div class="wrap"><h2>Legendas</h2><p class="lede">A legenda ajuda o Instagram a entender o assunto e aparecer na busca. Legendas iguais em vários posts e legendas só com @ e # desperdiçam isso.</p>
  ${dup.length?`<div class="scroll"><table class="stack"><thead><tr><th>Legenda repetida</th><th>Posts</th><th>Alcance médio</th></tr></thead><tbody>${dup.slice(0,10).map(([t,a])=>`<tr><td>${esc(firstLine(a[0].cap)).slice(0,90)}</td><td>${a.length}</td><td>${n(avg(a,p=>p.reach))}</td></tr>`).join('')}</tbody></table></div>`:'<p class="note">Nenhuma legenda repetida no período.</p>'}
  ${weak.length?`<p class="ins">${weak.length} de ${L.length} posts têm legenda com menos de 6 palavras (sem contar @ e #). Alcance médio deles: ${n(avg(weak,p=>p.reach))}; dos demais: ${n(avg(L.filter(p=>!weak.includes(p)),p=>p.reach))}.</p>`:''}
 </div></section>`}
function wireRitmo(){wireFilter();const L=POSTS.filter(p=>inR(p,PF.a,PF.b)),N=days(PF.a,PF.b),wk=N>120,lab=[],bars=[],line=[],tp=[];
 for(let d=PF.a;d<=PF.b;d=add(d,wk?7:1)){const e=wk?(add(d,6)>PF.b?PF.b:add(d,6)):d,a=L.filter(p=>p.d.slice(0,10)>=d&&p.d.slice(0,10)<=e);lab.push(dm(d));bars.push(a.length);line.push(a.length?avg(a,p=>p.reach):null);tp.push([d,e,a])}
 barsLine(document.getElementById('rdia'),lab,bars,line,{...dark,f1:v=>n(v),tip:i=>{const[d,e,a]=tp[i];return `<b>${d==e?dmy(d):dm(d)+' a '+dm(e)}</b><br>${a.length} ${a.length==1?'post':'posts'}${a.length?'<br>alcance médio '+n(avg(a,p=>p.reach)):''}`}});
 const on=D.ONLINE,onH=Array.from({length:24},(_,h)=>{const v=on.filter(r=>r[1]==h).map(r=>r[2]);return v.length?avg(v,x=>x):0}),ph=Array.from({length:24},(_,h)=>L.filter(p=>+p.d.slice(11,13)==h).length);
 barsLine(document.getElementById('rhora'),Array.from({length:24},(_,h)=>h+'h'),onH,ph,{...dark,f1:v=>n(v),f2:v=>n(v),lmin:1,tip:i=>`<b>${i}h</b><br>${n(onH[i])} seguidores online<br>${ph[i]} ${ph[i]==1?'post':'posts'} publicados`})}

/* ---------- Posts ---------- */
function postsTab(){const L=POSTS.filter(p=>inR(p,PF.a,PF.b)&&(PF.f=='todos'||p.f==PF.f));const S=sortBy(L,PF.s);
 const cnt=f=>POSTS.filter(p=>inR(p,PF.a,PF.b)&&(f=='todos'||p.f==f)).length;
 return `<header class="band hero"><div class="wrap"><div class="who">${esc(C.name)} · Posts</div>${filterBar()}<h1>${L.length} ${L.length==1?'post':'posts'} · alcance médio de ${kil(avg(L,p=>p.reach))}${L.length&&base()?` (${pctf(avg(L,ofBase))} da base)`:''}</h1>
  <p>Engajamento médio ${pc2(avg(L,er))} · ${n(L.reduce((s,p)=>s+p.saves,0))} salvamentos · ${n(L.reduce((s,p)=>s+p.shares,0))} compartilhamentos · ${n(L.reduce((s,p)=>s+p.follows,0))} seguidores vindos dos posts</p></div></header>
 <section class="band"><div class="wrap"><div class="bar2"><div class="chips" role="group" aria-label="Formato">${[['todos','Todos'],['reels','Reels'],['carrossel','Carrossel'],['imagem','Imagem'],['video','Vídeo']].filter(x=>x[0]=='todos'||cnt(x[0])).map(x=>`<button data-fmt="${x[0]}" aria-pressed="${PF.f==x[0]}">${x[1]} (${cnt(x[0])})</button>`).join('')}</div>
  <label class="small">Ordenar por <select id="srt">${SORTS.map(s=>`<option value="${s[0]}"${PF.s==s[0]?' selected':''}>${s[1]}</option>`).join('')}</select></label></div>
  ${S.length?`<div class="grid">${S.map(card).join('')}</div>`:'<p class="note">Nenhum post publicado nesse período.</p>'}
  <p class="note2">Clique num post para ver todas as métricas.</p></div></section>`}
function wirePosts(){wireFilter();wireCards(view);document.querySelectorAll('[data-fmt]').forEach(x=>x.addEventListener('click',()=>{PF.f=x.dataset.fmt;route()}));document.getElementById('srt').addEventListener('change',e=>{PF.s=e.target.value;route()})}

/* ---------- Reels ---------- */
let RS='hook';
function reelsTab(){const L=POSTS.filter(p=>p.f=='reels'&&inR(p,PF.a,PF.b)),S=sortBy(L,RS),H=L.filter(p=>hook(p)!=null);
 const good=H.filter(p=>hook(p)>=.7).length,mid=H.filter(p=>hook(p)>=.5&&hook(p)<.7).length,bad=H.filter(p=>hook(p)<.5).length;
 return `<header class="band hero"><div class="wrap"><div class="who">${esc(C.name)} · Reels</div>${filterBar()}<h1>${L.length} Reels · hook médio de ${pc(avg(L,hook))}</h1>
  <div class="kpis4">${kbx([["Hook médio",pc(avg(L,hook)),'quem não pulou nos primeiros segundos',1],["Tempo médio assistido",tm(avg(L,p=>p.aw)),'média dos Reels'],["Visualizações médias",kil(avg(L,p=>p.views)),'por Reels'],["Engajamento médio",pc2(avg(L,er)),'interações ÷ alcance'],
   ["Hook bom (70%+)",n(good),'Reels'],["Hook médio (50–70%)",n(mid),'Reels'],["Hook fraco (abaixo de 50%)",n(bad),'Reels'],["Tempo total assistido",hrs(L.reduce((s,p)=>s+(p.wt||0),0)),'soma dos Reels']])}</div></div></header>
 <section class="band alt"><div class="wrap"><h2>Hook semana a semana</h2><p class="lede">Barras: quantos Reels saíram na semana. Linha: hook médio desses Reels. Meta de referência: ${pctf(GOALS.hook)}.</p>
  <div class="chartbox" style="background:var(--deep)"><div class="lg"><span><i style="background:${GOLD}"></i>Reels publicados</span><span><i style="background:#9ec5ff;border-radius:50%"></i>Hook médio</span></div><div class="fig" id="hookw"><svg></svg><div class="tip"></div></div></div>
 </div></section>
 <section class="band"><div class="wrap"><h2>Reels do período</h2><p class="lede">O hook mostra se o começo do vídeo segurou a pessoa; o tempo médio mostra quanto ela ficou.</p>
  <div class="tabs" role="group" aria-label="Ordenar Reels">${[['hook','Hook'],['aw','Tempo médio'],['views','Visualizações'],['reach','Alcance'],['er','Engajamento'],['shares','Compartilhamentos'],['saves','Salvamentos'],['d','Mais recentes']].map(s=>`<button data-rs="${s[0]}" aria-pressed="${RS==s[0]}">${s[1]}</button>`).join('')}</div>
  ${S.length?`<div class="scroll"><table class="stack"><thead><tr><th>Reels</th><th>Data</th><th>Hook</th><th>Tempo médio</th><th>Visualizações</th><th>Alcance</th><th>Curtidas</th><th>Coment.</th><th>Salv.</th><th>Compart.</th><th>Reposts</th><th>Engaj.</th><th>Tempo total</th></tr></thead><tbody>
  ${S.map(p=>{const h=hook(p);return `<tr data-id="${esc(p.id)}" style="cursor:pointer"><td class="tc"><div class="tcw">${p.th?`<img class="tthumb" src="${safe(p.th)}" alt="" loading="lazy">`:'<span class="tthumb"></span>'}<span>${esc(firstLine(p.cap))}</span></div></td><td>${dm(p.d)}</td><td>${h!=null?`<span class="pill ${hcls(h)}">${pc(h)}</span>`:'—'}</td><td>${tm(p.aw)}</td><td>${n(p.views)}</td><td>${n(p.reach)}</td><td>${n(p.likes)}</td><td>${n(p.comments)}</td><td>${n(p.saves)}</td><td>${n(p.shares)}</td><td>${n(p.reposts)}</td><td>${pc2(er(p))}</td><td>${hrs(p.wt)}</td></tr>`}).join('')}</tbody></table></div>`:'<p class="note">Nenhum Reels publicado nesse período.</p>'}
 </div></section>`}
function wireReels(){wireFilter();
 {const L=POSTS.filter(p=>p.f=='reels'&&inR(p,PF.a,PF.b)),wk={};L.forEach(p=>{const d=toD(p.d.slice(0,10));d.setUTCDate(d.getUTCDate()-((d.getUTCDay()+6)%7));const k=iso(d);(wk[k]=wk[k]||[]).push(p)});
  const K=[];for(let d=(()=>{const x=toD(PF.a);x.setUTCDate(x.getUTCDate()-((x.getUTCDay()+6)%7));return iso(x)})();d<=PF.b;d=add(d,7))K.push(d);
  const el=document.getElementById('hookw');if(el)barsLine(el,K.map(dm),K.map(k=>(wk[k]||[]).length),K.map(k=>wk[k]?avg(wk[k],hook):null),{...dark,f1:v=>n(v),f2:v=>pctf(v),lmax:1,tip:i=>{const a=wk[K[i]]||[];return `<b>semana de ${dmy(K[i])}</b><br>${a.length} Reels${a.length?'<br>hook médio '+pc(avg(a,hook))+'<br>tempo médio '+tm(avg(a,p=>p.aw)):''}`}});}document.querySelectorAll('[data-rs]').forEach(x=>x.addEventListener('click',()=>{RS=x.dataset.rs;route()}));view.querySelectorAll('tr[data-id]').forEach(t=>t.addEventListener('click',()=>openPost(t.dataset.id)))}

/* ---------- Stories ---------- */
function storiesTab(){const L=[...STO].sort((x,y)=>x.d<y.d?1:-1),nv=(p,k)=>p.nav?(p.nav[k]||0):null;
 return `<header class="band hero"><div class="wrap"><div class="who">${esc(C.name)} · Stories</div><h1>${L.length} stories registrados</h1>
  <p>O Instagram só entrega os números dos stories enquanto eles estão no ar (24h). O painel guarda cada story a partir do dia em que a busca diária foi ligada.</p>
  <div class="kpis4">${kbx([["Alcance médio",kil(avg(L,p=>p.reach)),'por story',1],["Visualizações médias",kil(avg(L,p=>p.views)),'por story'],["Respostas",n(L.reduce((s,p)=>s+p.replies,0)),'no total'],["Taxa de saída média",pc(avg(L.filter(p=>p.nav&&p.views),p=>nv(p,'TAP_EXIT')/p.views)),'saíram ÷ visualizações']])}</div></div></header>
 <section class="band"><div class="wrap"><div class="scroll"><table class="stack"><thead><tr><th>Story</th><th>Data</th><th>Alcance</th><th>Visualizações</th><th>Respostas</th><th>Compart.</th><th>Avançaram</th><th>Voltaram</th><th>Saíram</th><th>Próxima conta</th><th>Taxa de saída</th></tr></thead><tbody>
 ${L.map(p=>`<tr data-id="${esc(p.id)}" style="cursor:pointer"><td class="tc"><div class="tcw">${p.th?`<img class="tthumb" src="${safe(p.th)}" alt="" loading="lazy">`:'<span class="tthumb"></span>'}<span>${esc(firstLine(p.cap))}</span></div></td><td>${dm(p.d)} ${p.d.slice(11)}</td><td>${n(p.reach)}</td><td>${n(p.views)}</td><td>${n(p.replies)}</td><td>${n(p.shares)}</td><td>${n(nv(p,'TAP_FORWARD'))}</td><td>${n(nv(p,'TAP_BACK'))}</td><td>${n(nv(p,'TAP_EXIT'))}</td><td>${n(nv(p,'SWIPE_FORWARD'))}</td><td>${p.nav&&p.views?pc(nv(p,'TAP_EXIT')/p.views):'—'}</td></tr>`).join('')}</tbody></table></div></div></section>`}

/* ---------- Público ---------- */
function publico(){const ag=(rows)=>{const o={},g={F:0,M:0,U:0};let t=0;rows.forEach(r=>{o[r[0]]=(o[r[0]]||0)+r[2];g[r[1]]=(g[r[1]]||0)+r[2];t+=r[2]});return {o,g,t:t||1}};
 const F=ag(AUD.followers.age_gender),R=ag(AUD.reached.age_gender),E=ag(AUD.engaged.age_gender);
 const ages=[...new Set([...Object.keys(F.o),...Object.keys(R.o),...Object.keys(E.o)])].sort(),mx=Math.max(...ages.flatMap(k=>[(F.o[k]||0)/F.t,(R.o[k]||0)/R.t,(E.o[k]||0)/E.t]),.01);
 const hasR=AUD.reached.age_gender.length,hasE=AUD.engaged.age_gender.length;
 const gsplit=(G,l)=>{const t=G.F+G.M+G.U||1;return `<h3 style="margin-top:18px">${l}</h3><div class="split"><div style="width:${G.F/t*100}%;background:var(--acc)">${G.F/t>.12?'Mulheres '+pc(G.F/t):''}</div><div style="width:${G.M/t*100}%;background:var(--acc2)">${G.M/t>.12?'Homens '+pc(G.M/t):''}</div><div style="flex:1;background:var(--line)"></div></div>`};
 const bars=(rows,col,tot)=>rows.map(c=>`<div class="hb"><span>${esc(c[0])}</span><div class="t"><div style="width:${c[1]/rows[0][1]*100}%;background:${col}"></div></div><span class="v"><b>${n(c[1])}</b>${tot?' · '+pc(c[1]/tot):''}</span></div>`).join('');
 // seguidores online (dia da semana × hora)
 const ON=D.ONLINE,byH=Array.from({length:24},(_,h)=>avg(ON.filter(r=>r[1]==h),r=>r[2])||0),hmx=Math.max(1,...byH);
 const top3=byH.map((v,h)=>[h,v]).sort((x,y)=>y[1]-x[1]).slice(0,3),top3h=top3.map(x=>x[0]);
 const wdays=[0,1,2,3,4,5,6].map(w=>{const r=ON.filter(x=>x[0]==w);return [w,r.length?avg(r,x=>x[2]):0,r.length]}).filter(x=>x[2]).sort((a,b)=>b[1]-a[1]);
 // desempenho dos posts por dia da semana e faixa de horário
 const PW=Array.from({length:7},(_,w)=>{const a=POSTS.filter(p=>toD(p.d.slice(0,10)).getUTCDay()==w);return [w,a.length,avg(a,p=>p.reach),avg(a,er)]}).filter(x=>x[1]);
 const SL=[['Madrugada (0h–6h)',0,6],['Manhã (6h–12h)',6,12],['Tarde (12h–18h)',12,18],['Noite (18h–24h)',18,24]].map(([l,a,b])=>{const x=POSTS.filter(p=>{const h=+p.d.slice(11,13);return h>=a&&h<b});return [l,x.length,avg(x,p=>p.reach),avg(x,er)]}).filter(x=>x[1]);
 const bw=PW.length?PW.slice().sort((x,y)=>y[2]-x[2])[0]:null;
 return `<header class="band hero"><div class="wrap"><div class="who">${esc(C.name)} · Público</div><h1>Quem segue, quem foi alcançado e quando postar</h1>
  <p>Seguidores: foto do dia. Alcançados e engajados: últimos 30 dias. O Instagram só mostra o público engajado quando passa de 100 pessoas em cada recorte.</p></div></header>
 <section class="band"><div class="wrap"><div class="duo">
  <div class="trio"><h3>Faixa etária</h3><div class="lg2"><span><i style="background:var(--acc)"></i>Seguidores</span>${hasR?'<span><i style="background:var(--acc2)"></i>Alcançados</span>':''}${hasE?'<span><i style="background:#9aa3c7"></i>Engajados</span>':''}</div>
   ${ages.map(k=>`<div class="pair"><span>${k}</span><div class="bars"><div class="a" style="width:${(F.o[k]||0)/F.t/mx*100}%"></div>${hasR?`<div class="b" style="width:${(R.o[k]||0)/R.t/mx*100}%"></div>`:''}${hasE?`<div class="c" style="width:${(E.o[k]||0)/E.t/mx*100}%"></div>`:''}</div><span class="v">${pc((F.o[k]||0)/F.t)}${hasR?'<br>'+pc((R.o[k]||0)/R.t):''}${hasE?'<br>'+pc((E.o[k]||0)/E.t):''}</span></div>`).join('')}
   ${gsplit(F.g,'Gênero dos seguidores')}${hasR?gsplit(R.g,'Gênero de quem foi alcançado'):''}</div>
  <div>${AUD.followers.city.length?`<h3>Cidades dos seguidores</h3>${bars(AUD.followers.city,'var(--acc)',PR.followers)}`:''}
   ${AUD.reached.city.length?`<h3 style="margin-top:20px">Cidades de quem foi alcançado</h3>${bars(AUD.reached.city,'var(--acc2)')}`:''}
   ${AUD.followers.country.length?`<h3 style="margin-top:20px">Países dos seguidores</h3>${bars(AUD.followers.country,'var(--acc)',PR.followers)}`:''}</div>
 </div></div></section>
 <section class="band alt"><div class="wrap"><h2>Melhor horário para postar</h2>
  ${ON.length?`<p class="lede">Média de seguidores online em cada hora, nos dias que o Instagram informou (horário de Brasília).</p>
  <div class="best3">${top3.map((x,i)=>`<div class="bcard${i==0?' first':''}"><div class="l">${i+1}º melhor horário</div><div class="num">${x[0]}h às ${x[0]+1}h</div><div class="s">${n(x[1])} seguidores online em média${PR.followers?' · '+pc(x[1]/PR.followers)+' da base':''}</div></div>`).join('')}</div>
  <h3 style="margin-top:26px">Seguidores online por hora</h3>
  <div class="hbars" role="img" aria-label="Seguidores online por hora">${byH.map((v,h)=>`<div class="hc${top3h.includes(h)?' top':''}" title="${h}h: ${n(v)} online em média"><span class="hv">${top3h.includes(h)?kil(v):''}</span><span class="hb2" style="height:${Math.max(2,v/hmx*100)}%"></span><span class="hl2${h%3==0?' m3':''}">${h%3==0||top3h.includes(h)?h+'h':''}</span></div>`).join('')}</div>
  <h3 style="margin-top:26px">Dias da semana</h3><p class="small" style="margin:-4px 0 10px">Média de seguidores online por hora em cada dia.</p>
  ${wdays.map((x,i)=>`<div class="hb"><span>${WDL[x[0]][0].toUpperCase()+WDL[x[0]].slice(1)}</span><div class="t"><div style="width:${x[1]/wdays[0][1]*100}%;${i==0?'background:var(--gold)':''}"></div></div><span class="v"><b>${n(x[1])}</b>${x[2]<20?` <span class="small">(${x[2]}h com dado)</span>`:''}</span></div>`).join('')}
  <p class="ins">Melhor janela: <b>${top3h.slice().sort((a,b)=>a-b).map(h=>h+'h').join(', ')}</b>${wdays.length?`, com <b>${WDL[wdays[0][0]]}</b> como o dia de mais gente online`:''}. Veja na aba <a href="#ritmo">Ritmo e horário</a> se os posts estão saindo nesses horários.</p>`:'<p class="note">Os horários dos seguidores aparecem depois da primeira atualização.</p>'}
  ${PW.length?`<div class="duo" style="margin-top:28px"><div><h3>Resultado dos posts por dia da semana</h3><div class="scroll"><table><thead><tr><th>Dia</th><th>Posts</th><th>Alcance médio</th><th>Engaj. médio</th></tr></thead><tbody>${PW.map(r=>`<tr><td>${WDL[r[0]]}</td><td>${r[1]}</td><td>${n(r[2])}</td><td>${pc2(r[3])}</td></tr>`).join('')}</tbody></table></div>${bw?`<p class="note2">Os posts de <b>${WDL[bw[0]]}</b> tiveram o maior alcance médio.</p>`:''}</div>
   <div><h3>Resultado dos posts por horário</h3><div class="scroll"><table><thead><tr><th>Horário</th><th>Posts</th><th>Alcance médio</th><th>Engaj. médio</th></tr></thead><tbody>${SL.map(r=>`<tr><td>${r[0]}</td><td>${r[1]}</td><td>${n(r[2])}</td><td>${pc2(r[3])}</td></tr>`).join('')}</tbody></table></div></div></div>`:''}
 </div></section>`}

/* ---------- rotas ---------- */
function route(){if(dlg.open)dlg.close();ros.forEach(r=>r.disconnect());ros=[];const tab=(location.hash||'#geral').slice(1).split('/')[0],t=TABS.some(x=>x[0]==tab)?tab:'geral';
 document.querySelectorAll('.nav a').forEach(x=>x.setAttribute('aria-current',x.getAttribute('href')=='#'+t?'page':'false'));
 if(t=='geral'){view.innerHTML=geral();if(SEL)wireGeral()}
 else if(t=='posts'){view.innerHTML=postsTab();wirePosts()}
 else if(t=='reels'){view.innerHTML=reelsTab();wireReels()}
 else if(t=='ritmo'){view.innerHTML=ritmoTab();wireRitmo()}
 else if(t=='stories'){view.innerHTML=storiesTab();view.querySelectorAll('tr[data-id]').forEach(x=>x.addEventListener('click',()=>openPost(x.dataset.id)))}
 else view.innerHTML=publico()}
let lastTab=null;addEventListener('hashchange',()=>{route();window.scrollTo(0,0)});route();
}
</script>
</body>
</html>
