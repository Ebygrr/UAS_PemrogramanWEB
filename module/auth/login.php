<?php
if (user()) redirect('artikel/index');
$title = 'Masuk';
$error = '';
$username = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $row = $db->query('SELECT * FROM users WHERE username = ?', [$username])->fetch();
    if ($row && password_verify($_POST['password'] ?? '', $row['password'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['nama' => $row['nama'], 'role' => $row['role']];
        flash('Selamat datang, ' . $row['nama']);
        redirect('artikel/index');
    }
    $error = 'Username atau password salah.';
}
?>
<div class="mx-auto mt-6 max-w-sm rounded-2xl border-t-4 border-blue-900 bg-white p-6 shadow sm:mt-16">
  <h1 class="text-2xl font-bold">Masuk</h1>
  <p class="mb-5 text-slate-600">Gunakan akun admin atau user.</p>
  <?php if ($error): ?><p role="alert" class="mb-4 rounded-lg bg-red-50 p-3 text-red-800"><?= e($error) ?></p><?php endif ?>
  <?= (new Form('Masuk'))->add('username', 'Username', 'text', $username)->add('password', 'Password', 'password')->render() ?>
</div>
