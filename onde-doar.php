<?php
$pageTitle = 'Onde doar';
require_once __DIR__ . '/config/database.php';
require __DIR__ . '/includes/header.php';

$cidade = trim($_GET['cidade'] ?? '');
$regiao = trim($_GET['regiao'] ?? '');
$tipo   = trim($_GET['tipo'] ?? '');
$q      = trim($_GET['q'] ?? '');

$where = [];
$params = [];
if ($cidade !== '') { $where[] = 'l.cidade = ?'; $params[] = $cidade; }
if ($regiao !== '') { $where[] = 'l.regiao = ?'; $params[] = $regiao; }
if ($tipo !== '')   { $where[] = 'l.tipo_atendimento = ?'; $params[] = $tipo; }
if ($q !== '') {
    $where[] = '(i.nome LIKE ? OR l.cidade LIKE ? OR l.endereco LIKE ?)';
    $like = '%' . $q . '%';
    array_push($params, $like, $like, $like);
}
$sql = 'SELECT l.*, i.nome AS instituicao, COALESCE(l.telefone, i.telefone) AS telefone, i.site_oficial
        FROM locais l JOIN instituicoes i ON i.id = l.instituicao_id'
     . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
     . ' ORDER BY l.cidade, i.nome';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$locais = $stmt->fetchAll();

$cidades  = $pdo->query('SELECT DISTINCT cidade FROM locais ORDER BY cidade')->fetchAll(PDO::FETCH_COLUMN);
$regioes  = $pdo->query("SELECT DISTINCT regiao FROM locais WHERE regiao IS NOT NULL AND regiao <> '' ORDER BY regiao")->fetchAll(PDO::FETCH_COLUMN);
$tipos    = $pdo->query("SELECT DISTINCT tipo_atendimento FROM locais WHERE tipo_atendimento IS NOT NULL AND tipo_atendimento <> '' ORDER BY tipo_atendimento")->fetchAll(PDO::FETCH_COLUMN);
?>

<section class="page-header"><div class="container"><div class="eyebrow">Localização</div><h1>Onde doar</h1><p class="muted">Encontre locais oficiais e confira as informações diretamente com a instituição responsável.</p></div></section>
<section class="section"><div class="container">
<div class="notice"><strong>Confirme antes de ir:</strong> horários, atendimento, necessidade de agendamento e demais condições podem mudar. Consulte o canal oficial da instituição.</div>
<form class="filters" method="get" action="onde-doar.php">
    <div class="field"><label for="cidade">Cidade</label><select id="cidade" name="cidade"><option value="">Todas</option><?php foreach ($cidades as $c): ?><option <?= $cidade === $c ? 'selected' : '' ?>><?= e($c) ?></option><?php endforeach; ?></select></div>
    <div class="field"><label for="regiao">Região</label><select id="regiao" name="regiao"><option value="">Todas</option><?php foreach ($regioes as $r): ?><option <?= $regiao === $r ? 'selected' : '' ?>><?= e($r) ?></option><?php endforeach; ?></select></div>
    <div class="field"><label for="tipo">Atendimento</label><select id="tipo" name="tipo"><option value="">Todos</option><?php foreach ($tipos as $t): ?><option <?= $tipo === $t ? 'selected' : '' ?>><?= e($t) ?></option><?php endforeach; ?></select></div>
    <div class="field"><label for="busca">Pesquisar</label><input id="busca" name="q" value="<?= e($q) ?>" placeholder="Nome, cidade ou endereço"></div>
    <div class="field filters-actions"><button class="btn btn-primary" type="submit">Filtrar</button><a class="btn btn-secondary" href="onde-doar.php">Limpar</a></div>
</form>

<?php if ($locais): ?>
<div class="grid grid-3">
<?php foreach ($locais as $l):
    $mapa = ($l['latitude'] !== null && $l['longitude'] !== null)
        ? 'https://www.google.com/maps/search/?api=1&query=' . urlencode($l['latitude'] . ',' . $l['longitude'])
        : 'https://www.google.com/maps/search/?api=1&query=' . urlencode($l['endereco'] . ', ' . $l['cidade']);
?>
<article class="card">
    <?php if ($l['tipo_atendimento']): ?><span class="badge"><?= e($l['tipo_atendimento']) ?></span><?php endif; ?>
    <h3><?= e($l['instituicao']) ?></h3>
    <ul class="info-list">
        <li>📍 <?= e($l['cidade']) ?><?= $l['regiao'] ? ' • ' . e($l['regiao']) : '' ?></li>
        <li><?= e($l['endereco']) ?></li>
        <?php if ($l['horario']): ?><li>🕒 <?= e($l['horario']) ?></li><?php endif; ?>
        <?php if ($l['telefone']): ?><li>☎ <?= e($l['telefone']) ?></li><?php endif; ?>
    </ul>
    <div class="links-row">
        <a class="btn btn-outline btn-sm" href="<?= e($mapa) ?>" target="_blank" rel="noopener">Ver no mapa</a>
        <?php if ($l['site_oficial'] && preg_match('#^https?://#i', $l['site_oficial'])): ?><a class="btn btn-outline btn-sm" href="<?= e($l['site_oficial']) ?>" target="_blank" rel="noopener">Site oficial</a><?php endif; ?>
    </div>
</article>
<?php endforeach; ?>
</div>
<?php else: ?>
    <div class="card empty">Nenhum local cadastrado para os filtros escolhidos.</div>
<?php endif; ?>
</div></section>

<?php require __DIR__ . '/includes/footer.php'; ?>
