<?php
$title = 'Daftar artikel';
$model = new Artikel($db);
$q = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
$kategori = in_array($_GET['kategori'] ?? '', Artikel::KATEGORI, true) ? $_GET['kategori'] : '';
$limit = 5;
$total = $model->count($q, $kategori);
$pages = max(1, (int) ceil($total / $limit));
$current = min($pages, max(1, (int) ($_GET['page'] ?? 1)));
$rows = $model->paginate($q, $kategori, $current, $limit);
$input = 'rounded-lg border border-slate-300 bg-white px-3 py-2.5';
$link = fn(int $p) => url('artikel/index') . '?' . http_build_query(['q' => $q, 'kategori' => $kategori, 'page' => $p]);
?>
<div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
  <div><h1 class="text-2xl font-bold">Daftar artikel</h1><p class="text-slate-600"><?= $total ?> artikel ditemukan</p></div>
  <?php if (isAdmin()): ?><a href="<?= url('artikel/tambah') ?>" class="rounded-lg bg-blue-900 px-4 py-2.5 text-center font-semibold text-white">Tambah artikel</a><?php endif ?>
</div>

<form class="my-5 grid gap-2 sm:grid-cols-[1fr_12rem_auto_auto]">
  <input type="search" name="q" value="<?= e($q) ?>" placeholder="Cari judul atau isi" aria-label="Cari" class="<?= $input ?>">
  <select name="kategori" aria-label="Kategori" class="<?= $input ?>">
    <option value="">Semua kategori</option>
    <?php foreach (Artikel::KATEGORI as $k): ?><option <?= $k === $kategori ? 'selected' : '' ?>><?= $k ?></option><?php endforeach ?>
  </select>
  <button class="rounded-lg bg-slate-800 px-5 py-2.5 text-white">Cari</button>
  <a href="<?= url('artikel/index') ?>" class="px-3 py-2.5 text-center underline">Reset</a>
</form>

<?php if (!$rows): ?>
  <p class="rounded-xl bg-white p-8 text-center">Tidak ada artikel. Coba kata kunci atau kategori lain.</p>
<?php else: ?>
<ul class="divide-y divide-slate-200 overflow-hidden rounded-xl border border-slate-200 bg-white">
  <?php foreach ($rows as $r): ?>
  <li class="flex flex-col gap-3 p-4 md:flex-row md:items-center md:justify-between">
    <div class="min-w-0">
      <a href="<?= url('artikel/detail/' . $r['id']) ?>" class="break-words text-lg font-semibold text-blue-900 hover:underline"><?= e($r['judul']) ?></a>
      <p class="text-sm text-slate-500"><?= e($r['kategori']) ?>, <?= date('d/m/Y', strtotime($r['created_at'])) ?></p>
    </div>
    <?php if (isAdmin()): ?>
    <div class="flex shrink-0 gap-2">
      <a href="<?= url('artikel/ubah/' . $r['id']) ?>" class="rounded-lg border border-slate-300 px-3 py-2">Ubah</a>
      <form method="post" action="<?= url('artikel/hapus/' . $r['id']) ?>" onsubmit="return confirm('Hapus artikel ini?')">
        <?= csrfField() ?><button class="rounded-lg border border-red-300 px-3 py-2 text-red-700">Hapus</button>
      </form>
    </div>
    <?php endif ?>
  </li>
  <?php endforeach ?>
</ul>
<?php endif ?>

<?php if ($pages > 1): ?>
<nav aria-label="Halaman" class="mt-5 flex flex-wrap justify-center gap-2">
  <?php if ($current > 1): ?><a class="<?= $input ?>" href="<?= e($link($current - 1)) ?>">Sebelumnya</a><?php endif ?>
  <?php for ($p = 1; $p <= $pages; $p++): ?>
    <a href="<?= e($link($p)) ?>" class="rounded-lg border px-4 py-2.5 <?= $p === $current ? 'border-blue-900 bg-blue-900 text-white' : 'border-slate-300 bg-white' ?>"><?= $p ?></a>
  <?php endfor ?>
  <?php if ($current < $pages): ?><a class="<?= $input ?>" href="<?= e($link($current + 1)) ?>">Berikutnya</a><?php endif ?>
</nav>
<?php endif ?>
