<?php
function e($v): string { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); }
function url(string $path = ''): string { return BASE . '/' . $path; }
function redirect(string $path): never { header('Location: ' . url($path)); exit; }
function user(): ?array { return $_SESSION['user'] ?? null; }
function isAdmin(): bool { return (user()['role'] ?? '') === 'admin'; }
function flash(string $msg): void { $_SESSION['flash'] = $msg; }
function csrfField(): string
{
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}
function checkCsrf(): void
{
    if (!hash_equals($_SESSION['csrf'] ?? '', (string) ($_POST['csrf'] ?? ''))) {
        http_response_code(419);
        exit('Sesi formulir sudah berakhir. Muat ulang halaman lalu coba lagi.');
    }
}
function notFound(): void
{
    http_response_code(404);
    echo '<p class="py-16 text-center">Halaman atau data tidak ditemukan. <a class="underline" href="' . url('artikel/index') . '">Kembali ke daftar artikel</a></p>';
}
