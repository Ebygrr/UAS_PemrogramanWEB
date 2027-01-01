<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?> | Portal Artikel</title>
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }</style>
</head>
<body class="flex min-h-screen flex-col bg-slate-100 text-slate-900">
<header class="bg-blue-950 text-white">
  <div class="mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-2 px-4 py-4">
    <a href="<?= url('artikel/index') ?>" class="text-lg font-bold">Portal Artikel</a>
    <?php if (user()): ?>
    <div class="flex items-center gap-3 text-sm">
      <span><?= e(user()['nama']) ?> (<?= e(user()['role']) ?>)</span>
      <form method="post" action="<?= url('auth/logout') ?>">
        <?= csrfField() ?><button class="rounded-lg border border-white/40 px-3 py-1.5 hover:bg-white/10">Keluar</button>
      </form>
    </div>
    <?php endif ?>
  </div>
</header>
<main class="mx-auto w-full max-w-5xl flex-1 px-4 py-6">
<?php if (!empty($_SESSION['flash'])): ?>
  <p role="status" class="mb-4 rounded-lg bg-emerald-100 p-3 text-emerald-900"><?= e($_SESSION['flash']) ?></p>
  <?php unset($_SESSION['flash']); ?>
<?php endif ?>
