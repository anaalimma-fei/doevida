<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => !empty($_SERVER['HTTPS']),
    ]);
    session_start();
}

function e(?string $v): string {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

function csrf_token(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string {
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}

function csrf_check(): void {
    $token = (string)($_POST['csrf'] ?? '');
    if (!hash_equals($_SESSION['csrf'] ?? '', $token)) {
        http_response_code(419);
        die('Sessão expirada. Volte à página anterior e tente novamente.');
    }
}

function usuarioLogado(): ?array {
    if (empty($_SESSION['user_id'])) {
        return null;
    }
    return [
        'id'     => (int)$_SESSION['user_id'],
        'nome'   => (string)($_SESSION['user_nome'] ?? ''),
        'email'  => (string)($_SESSION['user_email'] ?? ''),
        'perfil' => (string)($_SESSION['user_perfil'] ?? 'usuario'),
    ];
}

function isAdmin(): bool {
    $u = usuarioLogado();
    return $u !== null && $u['perfil'] === 'admin';
}

function requireLogin(): void {
    if (!usuarioLogado()) {
        header('Location: login.php');
        exit;
    }
}

function requireAdmin(): void {
    if (!isAdmin()) {
        header('Location: ../login.php');
        exit;
    }
}

function flash(string $tipo, string $msg): void {
    $_SESSION['flash'] = ['tipo' => $tipo, 'msg' => $msg];
}

function flashShow(): string {
    if (empty($_SESSION['flash'])) {
        return '';
    }
    $f = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return '<div class="alert alert-' . e($f['tipo']) . '" role="status">' . e($f['msg']) . '</div>';
}

function iniciarSessao(PDO $pdo, array $user, string $evento = 'login'): void {
    session_regenerate_id(true);
    $_SESSION['user_id']     = (int)$user['id'];
    $_SESSION['user_nome']   = $user['nome'];
    $_SESSION['user_email']  = $user['email'];
    $_SESSION['user_perfil'] = $user['perfil'];

    $pdo->prepare('UPDATE usuarios SET ultimo_acesso = NOW() WHERE id = ?')->execute([$user['id']]);
    $pdo->prepare('INSERT INTO acessos (usuario_id, evento, ip, navegador) VALUES (?, ?, ?, ?)')
        ->execute([
            $user['id'],
            $evento,
            substr((string)($_SERVER['REMOTE_ADDR'] ?? ''), 0, 45),
            substr((string)($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 255),
        ]);
}

function tiposSanguineos(): array {
    return ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
}

function dataBR(?string $d): string {
    return $d ? date('d/m/Y', strtotime($d)) : '—';
}

function dataHoraBR(?string $d): string {
    return $d ? date('d/m/Y H:i', strtotime($d)) : '—';
}
