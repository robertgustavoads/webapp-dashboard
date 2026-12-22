<?php /** @var string $mode @var array $clients @var ?array $edit @var ?string $msg */ ?><!DOCTYPE html>
<html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex">
<title>Painel de clientes · cadastro</title>
<style>
:root{--prim:#0a1464;--gold:#f6bd2a;--ink:#121733;--mut:#5b6185;--line:#e3e6f0;--soft:#f5f6fa}
*{box-sizing:border-box}body{margin:0;font:16px/1.5 Inter,system-ui,sans-serif;color:var(--ink);background:var(--soft)}
header{background:var(--prim);color:#fff;padding:16px max(5vw,16px);display:flex;justify-content:space-between;align-items:center;gap:12px}
header b{color:var(--gold)}header a{color:#fff}
main{max-width:1100px;margin:0 auto;padding:28px max(5vw,16px)}
h1{font-size:26px;margin:0 0 16px}h2{font-size:19px;margin:28px 0 12px}
table{width:100%;border-collapse:collapse;background:#fff;border-radius:12px;overflow:hidden;font-size:14px}th,td{padding:10px 12px;border-bottom:1px solid var(--line);text-align:left;vertical-align:top}th{color:var(--mut);font-weight:600;font-size:13px}
form.card{background:#fff;border-radius:12px;padding:20px;display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px 18px}
@media(max-width:700px){form.card{grid-template-columns:1fr}.hide-sm{display:none}}
label{display:grid;gap:4px;font-size:14px;font-weight:600}label small{font-weight:400;color:var(--mut)}
input,select{font:16px Inter,system-ui,sans-serif;padding:10px 12px;border:1px solid var(--line);border-radius:8px;min-height:44px;width:100%}
input[type=color]{padding:4px;height:44px}
button,.btn{font:600 15px Inter,system-ui,sans-serif;min-height:44px;padding:0 18px;border-radius:99px;border:0;background:var(--prim);color:#fff;cursor:pointer;text-decoration:none;display:inline-flex;align-items:center}
.btn.sec{background:#fff;color:var(--prim);border:1px solid var(--line)}
.msg{background:#e3f5ea;color:#0b5a2e;padding:10px 14px;border-radius:8px;margin-bottom:16px}
.err{background:#fde8e8;color:#8a1c1c}
code{background:var(--soft);padding:1px 5px;border-radius:4px;font-size:13px;overflow-wrap:anywhere}
.full{grid-column:1/-1}.row{display:flex;gap:10px;flex-wrap:wrap;align-items:center}
</style></head><body>
<header><span><b>Painel de clientes</b> · cadastro</span><?php if ($mode === 'list'): ?><a href="<?= h(base_url('admin?logout=1')) ?>">Sair</a><?php endif; ?></header>
<main>
<?php if ($msg): ?><div class="msg<?= str_starts_with($msg, '!') ? ' err' : '' ?>"><?= h(ltrim($msg, '!')) ?></div><?php endif; ?>

<?php if ($mode === 'setup'): ?>
 <h1>Primeiro acesso: crie a senha do admin</h1>
 <form class="card" method="post" style="max-width:480px;grid-template-columns:1fr">
  <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
  <p style="margin:0">O usuário de login é <b><?= h(cfg()['admin_user'] ?? 'admin') ?></b>.</p>
  <label>Nova senha <small>mínimo de 8 caracteres</small><input name="pass" type="password" autocomplete="new-password" required></label>
  <label>Repita a senha<input name="pass2" type="password" autocomplete="new-password" required></label>
  <div><button name="action" value="setup">Salvar e entrar</button></div>
 </form>

<?php elseif ($mode === 'login'): ?>
 <h1>Entrar</h1>
 <form class="card" method="post" style="max-width:480px;grid-template-columns:1fr">
  <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
  <label>Usuário<input name="user" autocomplete="username" required></label>
  <label>Senha<input name="pass" type="password" autocomplete="current-password" required></label>
  <div><button name="action" value="login">Entrar</button></div>
 </form>

<?php else: ?>
 <h1>Clientes</h1>
 <table><thead><tr><th>Cliente</th><th>Link do painel</th><th class="hide-sm">Conta de anúncios</th><th class="hide-sm">Instagram</th><th></th></tr></thead><tbody>
 <?php foreach ($clients as $c): $url = base_url($c['slug']); ?>
  <tr><td><b><?= h($c['name']) ?></b><?= $c['active'] ? '' : ' <small>(inativo)</small>' ?></td>
   <td><a href="<?= h($url) ?>" target="_blank" rel="noopener"><?= h($url) ?></a></td>
   <td class="hide-sm"><code><?= h($c['fb_account_id']) ?></code></td>
   <td class="hide-sm"><?= $c['ig_account_id'] ? '<code>' . h($c['ig_account_id']) . '</code>' : '—' ?></td>
   <td><a class="btn sec" href="<?= h(base_url('admin?edit=' . $c['id'])) ?>">Editar</a></td></tr>
 <?php endforeach; if (!$clients): ?><tr><td colspan="5">Nenhum cliente cadastrado ainda.</td></tr><?php endif; ?>
 </tbody></table>

 <h2><?= $edit ? 'Editar ' . h($edit['name']) : 'Cadastrar cliente' ?></h2>
 <form class="card" method="post">
  <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
  <input type="hidden" name="id" value="<?= h($edit['id'] ?? '') ?>">
  <label>Nome do cliente<input name="name" required value="<?= h($edit['name'] ?? '') ?>" placeholder="Arrendamento Portugal"></label>
  <label>Endereço do link <small>vazio = gerado pelo nome</small><input name="slug" value="<?= h($edit['slug'] ?? '') ?>" placeholder="arrendamento-portugal"></label>
  <label>ID da conta de anúncios <small>como aparece no Stract, ex.: act_1532762430813454</small><input name="fb_account_id" required value="<?= h($edit['fb_account_id'] ?? '') ?>"></label>
  <label>Moeda da conta<select name="currency"><?php foreach (['BRL' => 'Real (R$)', 'EUR' => 'Euro (€)', 'USD' => 'Dólar (US$)'] as $k => $v): ?><option value="<?= $k ?>"<?= ($edit['currency'] ?? 'BRL') === $k ? ' selected' : '' ?>><?= $v ?></option><?php endforeach; ?></select></label>
  <label>ID do Instagram <small>opcional, ex.: 17841455139882297</small><input name="ig_account_id" value="<?= h($edit['ig_account_id'] ?? '') ?>"></label>
  <label>@ do Instagram <small>opcional, sem o @</small><input name="ig_username" value="<?= h($edit['ig_username'] ?? '') ?>"></label>
  <label>Cor principal<input type="color" name="color_primary" value="<?= h($edit['color_primary'] ?? '#0a1464') ?>"></label>
  <label>Cor de destaque<input type="color" name="color_accent" value="<?= h($edit['color_accent'] ?? '#f6bd2a') ?>"></label>
  <label>Primeiro mês do painel <small>vazio = últimos 5 meses</small><input type="month" name="start_month" value="<?= h($edit['start_month'] ?? '') ?>"></label>
  <label>Situação<select name="active"><option value="1"<?= ($edit['active'] ?? 1) ? ' selected' : '' ?>>Ativo</option><option value="0"<?= isset($edit['active']) && !$edit['active'] ? ' selected' : '' ?>>Inativo (link desligado)</option></select></label>
  <div class="full row"><button name="action" value="save"><?= $edit ? 'Salvar alterações' : 'Cadastrar e gerar link' ?></button><?php if ($edit): ?><a class="btn sec" href="<?= h(base_url('admin')) ?>">Cancelar</a><?php endif; ?></div>
 </form>
<?php endif; ?>
</main></body></html>
