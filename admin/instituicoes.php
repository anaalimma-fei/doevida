<?php
require __DIR__ . '/_layout.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $acao = $_POST['acao'] ?? '';
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?: 0;
    if ($acao === 'salvar') {
        $nome = trim((string)($_POST['nome'] ?? ''));
        $site = trim((string)($_POST['site_oficial'] ?? ''));
        $tel  = trim((string)($_POST['telefone'] ?? ''));
        if ($nome === '' || mb_strlen($nome) > 160) {
            flash('erro', 'Informe o nome da instituição.');
        } elseif ($site !== '' && !preg_match('#^https?://#i', $site)) {
            flash('erro', 'O site oficial deve começar com http:// ou https://');
        } else {
            if ($id) {
                $pdo->prepare('UPDATE instituicoes SET nome = ?, site_oficial = ?, telefone = ? WHERE id = ?')->execute([$nome, $site ?: null, $tel ?: null, $id]);
            } else {
                $pdo->prepare('INSERT INTO instituicoes (nome, site_oficial, telefone) VALUES (?, ?, ?)')->execute([$nome, $site ?: null, $tel ?: null]);
            }
            flash('ok', 'Instituição salva.');
        }
    } elseif ($acao === 'excluir' && $id) {
        try {
            $pdo->prepare('DELETE FROM instituicoes WHERE id = ?')->execute([$id]);
            flash('ok', 'Instituição excluída.');
        } catch (PDOException $ex) {
            flash('erro', 'Não é possível excluir: há locais ou campanhas vinculados a esta instituição.');
        }
    }
    voltar('instituicoes.php');
}

$edit = null;
if ($eid = filter_input(INPUT_GET, 'editar', FILTER_VALIDATE_INT)) {
    $s = $pdo->prepare('SELECT * FROM instituicoes WHERE id = ?');
    $s->execute([$eid]);
    $edit = $s->fetch() ?: null;
}
$lista = $pdo->query('SELECT * FROM instituicoes ORDER BY nome')->fetchAll();

adminTop('Instituições');
?>
<div class="card">
    <h2><?= $edit ? 'Editar instituição' : 'Nova instituição' ?></h2>
    <form method="post" class="form-grid">
        <?= csrf_field() ?><input type="hidden" name="acao" value="salvar"><input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
        <div class="field"><label for="nome">Nome *</label><input id="nome" name="nome" required maxlength="160" value="<?= e($edit['nome'] ?? '') ?>"></div>
        <div class="field"><label for="site">Site oficial</label><input id="site" name="site_oficial" type="url" maxlength="255" placeholder="https://" value="<?= e($edit['site_oficial'] ?? '') ?>"></div>
        <div class="field"><label for="tel">Telefone</label><input id="tel" name="telefone" maxlength="30" value="<?= e($edit['telefone'] ?? '') ?>"></div>
        <div class="field filters-actions"><button class="btn btn-primary" type="submit">Salvar</button><?php if ($edit): ?><a class="btn btn-secondary" href="instituicoes.php">Cancelar</a><?php endif; ?></div>
    </form>
</div>
<h2 style="margin-top:30px">Cadastradas</h2>
<?php if ($lista): ?>
<div class="table-wrap"><table><tr><th>Nome</th><th>Site</th><th>Telefone</th><th></th></tr>
<?php foreach ($lista as $r): ?>
<tr><td><?= e($r['nome']) ?></td><td><?= e((string)$r['site_oficial']) ?: '—' ?></td><td><?= e((string)$r['telefone']) ?: '—' ?></td>
<td class="acoes"><a class="link" href="instituicoes.php?editar=<?= (int)$r['id'] ?>">Editar</a>
<form method="post" onsubmit="return confirm('Excluir esta instituição?');"><?= csrf_field() ?><input type="hidden" name="acao" value="excluir"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="link-btn" type="submit">Excluir</button></form></td></tr>
<?php endforeach; ?>
</table></div>
<?php else: ?><div class="card empty">Nenhuma instituição cadastrada. Cadastre a primeira acima.</div><?php endif; ?>
<?php adminBottom(); ?>
