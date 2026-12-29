<?php /** @var string $mode @var array $clients @var ?array $edit @var ?string $msg */ ?><!DOCTYPE html>
<html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex">
<title>Bus Digital · Painel de clientes</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Onest:wght@400;500;600&display=swap" rel="stylesheet">
<style>
/* Identidade Bus Digital: preto, âmbar #E59601 com brilho, marrom #1E1300; Outfit nos títulos, Onest no texto */
:root{color-scheme:dark;--bg:#050505;--card:#111;--line:#262626;--ink:#f5f5f5;--mut:#a3a3a3;--amber:#E59601;--amber2:#F5A623;--brown:#1E1300}
*{box-sizing:border-box}body{margin:0;font:16px/1.55 Onest,system-ui,sans-serif;color:var(--ink);background:var(--bg) radial-gradient(900px 420px at 50% -120px,rgba(229,150,1,.16),transparent 70%) no-repeat;min-height:100vh}
h1,h2,.brand{font-family:Outfit,Onest,sans-serif;letter-spacing:-.01em}
header{border-bottom:1px solid var(--line);padding:14px max(5vw,16px);display:flex;justify-content:space-between;align-items:center;gap:12px;background:rgba(5,5,5,.85);position:sticky;top:0;backdrop-filter:blur(6px);z-index:5}
.brand{display:flex;align-items:center;gap:10px;font-weight:700;font-size:17px}.brand small{font:500 13px Onest,sans-serif;color:var(--mut)}
.logo{width:34px;height:34px;border-radius:9px;background:linear-gradient(180deg,var(--amber2),var(--amber));color:#000;display:grid;place-items:center;font:800 21px Outfit,sans-serif;box-shadow:0 0 18px rgba(229,150,1,.35)}
header a{color:var(--mut);text-decoration:none;font-weight:500}header a:hover{color:var(--amber)}
main{max-width:1100px;margin:0 auto;padding:36px max(5vw,16px) 60px}
h1{font-size:clamp(28px,4vw,40px);margin:0 0 6px;line-height:1.1}h1 span{color:var(--amber);text-shadow:0 0 24px rgba(229,150,1,.35)}
.sub{color:var(--mut);margin:0 0 24px}
h2{font-size:21px;margin:36px 0 12px}
table{width:100%;border-collapse:collapse;background:var(--card);border:1px solid var(--line);border-radius:14px;overflow:hidden;font-size:14px}th,td{padding:12px 14px;border-bottom:1px solid var(--line);text-align:left;vertical-align:middle}tr:last-child td{border-bottom:0}th{color:var(--mut);font-weight:500;font-size:13px}
td a{color:var(--amber);overflow-wrap:anywhere}
form.card{background:var(--card);border:1px solid var(--line);border-radius:16px;padding:22px;display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px 20px;align-items:end}
@media(max-width:700px){form.card{grid-template-columns:1fr}.hide-sm{display:none}}
label{display:grid;gap:6px;font-size:14px;font-weight:600}label small{font-weight:400;color:var(--mut)}
input,select{font:16px Onest,system-ui,sans-serif;padding:10px 12px;border:1px solid var(--line);border-radius:10px;min-height:46px;width:100%;background:#0a0a0a;color:var(--ink)}
input:focus,select:focus{outline:none;border-color:var(--amber);box-shadow:0 0 0 3px rgba(229,150,1,.2)}
input[type=color]{padding:4px;height:46px}
button,.btn{font:600 15px Outfit,Onest,sans-serif;min-height:46px;padding:0 22px;border-radius:99px;border:0;background:linear-gradient(180deg,var(--amber2),var(--amber));color:#000;cursor:pointer;text-decoration:none;display:inline-flex;align-items:center;box-shadow:0 0 18px rgba(229,150,1,.35)}
button:focus-visible,.btn:focus-visible{outline:3px solid #fff;outline-offset:2px}
.btn.sec{background:transparent;color:var(--ink);border:1px solid var(--amber);box-shadow:none}
.msg{background:rgba(229,150,1,.1);border:1px solid rgba(229,150,1,.4);color:#ffd48a;padding:10px 14px;border-radius:10px;margin-bottom:18px}
.err{background:rgba(220,60,60,.1);border-color:rgba(220,60,60,.5);color:#ffb4b4}
code{background:#1a1a1a;border:1px solid var(--line);padding:1px 6px;border-radius:5px;font-size:13px;overflow-wrap:anywhere}
.full{grid-column:1/-1}.row{display:flex;gap:10px;flex-wrap:wrap;align-items:center}
.narrow{max-width:460px;grid-template-columns:1fr!important}
.acts{white-space:nowrap}.acts .inl{display:inline;margin:0 6px 0 0}.acts .upd{display:block;margin-top:6px;opacity:.6;font-size:12px}button.sec{background:transparent;color:var(--ink);border:1px solid var(--amber);box-shadow:none}.api{font-size:14px;margin:-6px 0 18px}.api.on{color:#9fd99f}.api.off{color:#ffb4a0}.prog{margin-bottom:22px}.prog .bar{height:8px;background:rgba(255,255,255,.08);border-radius:99px;margin:12px 0 8px;overflow:hidden}.prog #pbar{height:100%;width:0;background:linear-gradient(90deg,var(--amber),var(--amber2));transition:width .4s}.prog small{opacity:.75}#perr{margin-top:8px;color:#ffb4a0}.full-hist{margin-top:14px;display:flex;gap:12px;align-items:center;flex-wrap:wrap}.full-hist small{opacity:.6}@media(max-width:640px){.acts{white-space:normal}.acts .inl{display:block;margin:0 0 8px}.acts button,.acts .btn{min-height:38px;padding:0 14px;font-size:14px}}</style></head><body>
<header><span class="brand"><span class="logo" aria-hidden="true">B</span>Bus Digital <small>Painel de clientes</small></span><?php if ($mode === 'list'): ?><a href="<?= h(base_url('admin?logout=1')) ?>">Sair</a><?php endif; ?></header>
<main>
<?php if ($msg): ?><div class="msg<?= str_starts_with($msg, '!') ? ' err' : '' ?>"><?= h(ltrim($msg, '!')) ?></div><?php endif; ?>

<?php if ($mode === 'setup'): ?>
 <h1>Primeiro acesso: <span>crie a senha</span></h1>
 <p class="sub">Defina a senha de acesso à área de cadastro.</p>
 <form class="card narrow" method="post">
  <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
  <p style="margin:0">O usuário de login é <b><?= h(cfg()['admin_user'] ?? 'admin') ?></b>.</p>
  <label>Nova senha <small>mínimo de 8 caracteres</small><input name="pass" type="password" autocomplete="new-password" required></label>
  <label>Repita a senha<input name="pass2" type="password" autocomplete="new-password" required></label>
  <div><button name="action" value="setup">Salvar e entrar</button></div>
 </form>

<?php elseif ($mode === 'login'): ?>
 <h1>Painel de <span>clientes</span></h1>
 <p class="sub">Entre para cadastrar clientes e gerar os links dos painéis.</p>
 <form class="card narrow" method="post">
  <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
  <label>Usuário<input name="user" autocomplete="username" required></label>
  <label>Senha<input name="pass" type="password" autocomplete="current-password" required></label>
  <div><button name="action" value="login">Entrar</button></div>
 </form>

<?php else: ?>
 <h1>Seus <span>clientes</span></h1>
 <p class="sub">Cada cliente tem um link fixo com o painel de mídia, atualizado todos os dias pelo Stract.</p>
 <?php if (!$stract): ?><p class="api off">Stract: falta a chave no config.php (<code>stract_api_key</code>).</p>
 <?php elseif ($stract[2]): ?><p class="api off">Stract: <?= h($stract[2]) ?></p>
 <?php else: $me = $stract[1]; $who = $me['email'] ?? $me['username'] ?? $me['user'] ?? $me['name'] ?? ''; $sc = $me['scopes'] ?? $me['scope'] ?? null; ?>
 <p class="api on">Stract conectado<?= $who ? ' como ' . h($who) : '' ?><?= $sc ? ' · permissão: ' . h(is_array($sc) ? implode(', ', $sc) : $sc) : '' ?></p>
 <?php endif; ?>
 <?php if ($run): ?>
 <div class="card prog" id="prog" data-id="<?= (int)$run['id'] ?>" data-csrf="<?= h(csrf_token()) ?>" data-url="<?= h(base_url('admin/step')) ?>">
  <b>Buscando dados de <?= h($run['name']) ?></b>
  <div class="bar"><div id="pbar"></div></div>
  <small id="plabel">Começando…</small>
  <div id="perr"></div>
 </div>
 <script>
 (function(){const b=document.getElementById('prog');const fd=()=>{const f=new FormData();f.append('csrf',b.dataset.csrf);f.append('id',b.dataset.id);return f};
 const bar=document.getElementById('pbar'),lab=document.getElementById('plabel'),er=document.getElementById('perr');let fails=0;
 async function step(){try{const r=await fetch(b.dataset.url,{method:'POST',body:fd(),credentials:'same-origin'});const j=await r.json();fails=0;
  const pct=j.total?Math.round(j.i/j.total*100):100;bar.style.width=pct+'%';
  if(j.errors&&j.errors.length){er.innerHTML='<small>'+j.errors.map(e=>'⚠ '+e.replace(/[<>&]/g,'')).join('<br>')+'</small>'}
  if(j.done){lab.textContent=(j.errors&&j.errors.length?'Concluído com avisos.':'Pronto! Dados atualizados.');setTimeout(()=>{location.href=location.pathname},j.errors&&j.errors.length?8000:1500);return}
  if(j.wait){lab.textContent='Aguardando o limite do Stract ('+j.wait+'s)… '+(j.label||'');setTimeout(step,j.wait*1000);return}
  lab.textContent=(j.i+1)+' de '+j.total+' · '+(j.label||'');step()}
 catch(e){fails++;if(fails>3){lab.textContent='A conexão caiu. Recarregue a página para continuar de onde parou.';return}setTimeout(step,4000)}}
 step()})();
 </script>
 <?php endif; ?>
 <table><thead><tr><th>Cliente</th><th>Link do painel</th><th class="hide-sm">Conta de anúncios</th><th class="hide-sm">Instagram</th><th></th></tr></thead><tbody>
 <?php foreach ($clients as $c): $url = base_url($c['slug']); ?>
  <tr><td><b><?= h($c['name']) ?></b><?= $c['active'] ? '' : ' <small>(inativo)</small>' ?></td>
   <td><a href="<?= h($url) ?>" target="_blank" rel="noopener"><?= h($url) ?></a></td>
   <td class="hide-sm"><code><?= h($c['fb_account_id']) ?></code></td>
   <td class="hide-sm"><?= $c['ig_account_id'] ? '<code>' . h($c['ig_account_id']) . '</code>' : '—' ?></td>
   <td class="acts"><form method="post" class="inl"><input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$c['id'] ?>"><button name="action" value="sync" class="sec" title="Busca no Stract os dados do mês anterior e do atual">Atualizar</button></form><a class="btn sec" href="<?= h(base_url('admin?edit=' . $c['id'])) ?>">Editar</a>
    <small class="upd"><?= !empty($synced[$c['id']]) ? 'Atualizado em ' . h((new DateTime('@' . $synced[$c['id']]))->setTimezone(new DateTimeZone('America/Sao_Paulo'))->format('d/m H:i')) : 'Ainda não atualizado' ?></small></td></tr>
 <?php endforeach; if (!$clients): ?><tr><td colspan="5">Nenhum cliente cadastrado ainda.</td></tr><?php endif; ?>
 </tbody></table>

 <h2><?= $edit ? 'Editar ' . h($edit['name']) : 'Cadastrar cliente' ?></h2>
 <form class="card" method="post">
  <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
  <input type="hidden" name="id" value="<?= h($edit['id'] ?? '') ?>">
  <label>Nome do cliente<input name="name" required value="<?= h($edit['name'] ?? '') ?>" placeholder="Arrendamento Portugal"></label>
  <label>Endereço do link <small>vazio = gerado pelo nome</small><input name="slug" value="<?= h($edit['slug'] ?? '') ?>" placeholder="arrendamento-portugal"></label>
  <label>Conta de anúncios <small>nome no Stract ou ID (act_…); opcional no painel de social media</small><input name="fb_account_id" list="fbl" value="<?= h($edit['fb_account_id'] ?? '') ?>" placeholder="CA - LUCIANA NEVES"></label>
  <label>Moeda da conta<select name="currency"><?php foreach (['BRL' => 'Real (R$)', 'EUR' => 'Euro (€)', 'USD' => 'Dólar (US$)'] as $k => $v): ?><option value="<?= $k ?>"<?= ($edit['currency'] ?? 'BRL') === $k ? ' selected' : '' ?>><?= $v ?></option><?php endforeach; ?></select></label>
  <label>@ do Instagram <small>opcional; o ID é buscado sozinho na lista do Stract</small><input name="ig_username" list="igl" value="<?= h($edit['ig_username'] ?? '') ?>" placeholder="arrendamentoportugaloficial"></label>
  <label>ID do Instagram <small>preenchido sozinho; só digite se o @ não for encontrado</small><input name="ig_account_id" value="<?= h($edit['ig_account_id'] ?? '') ?>"></label>
  <label>Cor principal<input type="color" name="color_primary" value="<?= h($edit['color_primary'] ?? '#0b0b0b') ?>"></label>
  <label>Cor de destaque<input type="color" name="color_accent" value="<?= h($edit['color_accent'] ?? '#e59601') ?>"></label>
  <label>Primeiro mês do painel <small>vazio = últimos 5 meses</small><input type="month" name="start_month" value="<?= h($edit['start_month'] ?? '') ?>"></label>
  <label>Tipo de painel<select name="panel"><option value="midia"<?= ($edit['panel'] ?? '') !== 'social' ? ' selected' : '' ?>>Mídia (anúncios + Instagram)</option><option value="social"<?= ($edit['panel'] ?? '') === 'social' ? ' selected' : '' ?>>Social media (Instagram orgânico)</option></select></label>
  <label>Foco do painel <small>vazio = automático pelas campanhas</small><select name="focus"><?php foreach (['' => 'Automático', 'whatsapp' => 'Conversas no WhatsApp', 'instagram' => 'Instagram e seguidores', 'balanced' => 'Equilibrado'] as $k => $v): ?><option value="<?= $k ?>"<?= ($edit['focus'] ?? '') === $k ? ' selected' : '' ?>><?= $v ?></option><?php endforeach; ?></select></label>
  <label>Situação<select name="active"><option value="1"<?= ($edit['active'] ?? 1) ? ' selected' : '' ?>>Ativo</option><option value="0"<?= isset($edit['active']) && !$edit['active'] ? ' selected' : '' ?>>Inativo (link desligado)</option></select></label>
  <div class="full row"><button name="action" value="save"><?= $edit ? 'Salvar alterações' : 'Cadastrar e gerar link' ?></button><?php if ($edit): ?><a class="btn sec" href="<?= h(base_url('admin')) ?>">Cancelar</a><?php endif; ?></div>
 </form>
 <?php if ($edit): ?><form method="post" class="full-hist"><input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$edit['id'] ?>"><input type="hidden" name="full" value="1"><button name="action" value="sync" class="sec">Buscar todo o histórico de novo</button> <small>Refaz todos os meses do painel (1 a 3 minutos). Use se mudar o primeiro mês ou a conta.</small></form><?php endif; ?>
 <datalist id="fbl"><?php foreach ($fbList ?? [] as $a): ?><option value="<?= h($a['account_id']) ?>"><?= h($a['name']) ?></option><?php endforeach; ?></datalist>
 <datalist id="igl"><?php foreach ($igList ?? [] as $a): ?><option value="<?= h($a['username']) ?>"></option><?php endforeach; ?></datalist>
<?php endif; ?>
</main></body></html>
