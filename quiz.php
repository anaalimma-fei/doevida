<?php
$pageTitle = 'Quiz';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/auth.php';

$perguntas = $pdo->query('SELECT * FROM quiz_perguntas WHERE ativo = 1 ORDER BY id')->fetchAll();
$resultado = null;
$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $perguntas) {
    csrf_check();
    $respostas = $_POST['r'] ?? [];
    if (!is_array($respostas) || count($respostas) < count($perguntas)) {
        $erro = 'Responda todas as perguntas antes de enviar.';
    } else {
        $acertos = 0;
        $revisao = [];
        foreach ($perguntas as $p) {
            $marcada = strtoupper((string)($respostas[$p['id']] ?? ''));
            $certa = $marcada === $p['correta'];
            if ($certa) { $acertos++; }
            $revisao[] = ['p' => $p, 'marcada' => $marcada, 'certa' => $certa];
        }
        $u = usuarioLogado();
        $pdo->prepare('INSERT INTO quiz_resultados (usuario_id, acertos, total) VALUES (?, ?, ?)')
            ->execute([$u['id'] ?? null, $acertos, count($perguntas)]);
        $resultado = ['acertos' => $acertos, 'total' => count($perguntas), 'revisao' => $revisao];
    }
}

require __DIR__ . '/includes/header.php';
?>

<section class="page-header"><div class="container"><div class="eyebrow">Aprenda jogando</div><h1>Quiz sobre doação de sangue</h1><p class="muted">Teste seus conhecimentos. O quiz é educativo e não avalia se você pode ou não doar.</p></div></section>
<section class="section"><div class="container" style="max-width:820px">

<?php if (!$perguntas): ?>
    <div class="card empty">O quiz ainda não possui perguntas cadastradas.</div>

<?php elseif ($resultado): ?>
    <div class="card quiz-score">
        <h2>Você acertou <?= $resultado['acertos'] ?> de <?= $resultado['total'] ?></h2>
        <p class="muted"><?= usuarioLogado() ? 'Seu resultado foi salvo no seu perfil.' : 'Entre na sua conta para que seus resultados fiquem salvos.' ?></p>
        <a class="btn btn-primary" href="quiz.php">Tentar novamente</a>
    </div>
    <?php foreach ($resultado['revisao'] as $n => $r): $p = $r['p']; ?>
    <div class="card quiz-q <?= $r['certa'] ? 'ok' : 'erro' ?>">
        <h3><?= $n + 1 ?>. <?= e($p['pergunta']) ?></h3>
        <p><strong><?= $r['certa'] ? '✔ Correto' : '✘ Incorreto' ?></strong> — resposta certa: <?= e($p['correta']) ?>) <?= e($p['opcao_' . strtolower($p['correta'])]) ?></p>
        <p class="muted"><?= e((string)$p['explicacao']) ?></p>
    </div>
    <?php endforeach; ?>

<?php else: ?>
    <?php if ($erro): ?><div class="alert alert-erro" role="alert"><?= e($erro) ?></div><?php endif; ?>
    <form method="post" action="quiz.php">
        <?= csrf_field() ?>
        <?php foreach ($perguntas as $n => $p): ?>
        <fieldset class="card quiz-q">
            <legend><?= $n + 1 ?>. <?= e($p['pergunta']) ?></legend>
            <?php foreach (['a', 'b', 'c', 'd'] as $op): ?>
            <label class="quiz-opt"><input type="radio" name="r[<?= (int)$p['id'] ?>]" value="<?= $op ?>" required> <?= strtoupper($op) ?>) <?= e($p['opcao_' . $op]) ?></label>
            <?php endforeach; ?>
        </fieldset>
        <?php endforeach; ?>
        <button class="btn btn-primary" type="submit">Ver resultado</button>
    </form>
<?php endif; ?>

</div></section>

<?php require __DIR__ . '/includes/footer.php'; ?>
