<?php
require __DIR__ . '/_layout.php';

$q = trim($_GET['q'] ?? '');
$sql = "SELECT u.*,
        (SELECT COUNT(*) FROM acessos a WHERE a.usuario_id = u.id) AS total_acessos,
        (SELECT COUNT(*) FROM interessados i WHERE i.usuario_id = u.id) AS total_interesses,
        (SELECT COUNT(*) FROM quiz_resultados r WHERE r.usuario_id = u.id) AS total_quiz
        FROM usuarios u";
$params = [];
if ($q !== '') {
    $sql .= ' WHERE u.nome LIKE ? OR u.email LIKE ? OR u.cidade LIKE ?';
    $like = '%' . $q . '%';
    $params = [$like, $like, $like];
}
$sql .= ' ORDER BY u.criado_em DESC LIMIT 500';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$usuarios = $stmt->fetchAll();

adminTop('Usuários');
?>
<form class="filters filters-admin" method="get">
    <div class="field"><label for="q">Buscar por nome, e-mail ou cidade</label><input id="q" name="q" value="<?= e($q) ?>"></div>
    <div class="field filters-actions"><button class="btn btn-primary" type="submit">Buscar</button><a class="btn btn-secondary" href="usuarios.php">Limpar</a></div>
</form>
<?php if ($usuarios): ?>
<div class="table-wrap"><table>
    <tr><th>Nome</th><th>E-mail</th><th>Telefone</th><th>Cidade</th><th>Tipo</th><th>Perfil</th><th>Cadastro</th><th>Último acesso</th><th>Acessos</th><th>Interesses</th><th>Quiz</th><th></th></tr>
    <?php foreach ($usuarios as $u): ?>
    <tr>
        <td><?= e($u['nome']) ?></td><td><?= e($u['email']) ?></td><td><?= e((string)$u['telefone']) ?: '—' ?></td>
        <td><?= e((string)$u['cidade']) ?: '—' ?></td><td><?= e((string)$u['tipo_sanguineo']) ?: '—' ?></td>
        <td><?= e($u['perfil']) ?></td><td><?= dataHoraBR($u['criado_em']) ?></td><td><?= dataHoraBR($u['ultimo_acesso']) ?></td>
        <td><?= (int)$u['total_acessos'] ?></td><td><?= (int)$u['total_interesses'] ?></td><td><?= (int)$u['total_quiz'] ?></td>
        <td><a class="link" href="usuario.php?id=<?= (int)$u['id'] ?>">Ver tudo</a></td>
    </tr>
    <?php endforeach; ?>
</table></div>
<?php else: ?><div class="card empty">Nenhum usuário encontrado.</div><?php endif; ?>
<?php adminBottom(); ?>
