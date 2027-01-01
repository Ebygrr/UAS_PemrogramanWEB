<?php
$row = (new Artikel($db))->find($id);
if (!$row) { notFound(); return; }
$title = $row['judul'];
?>
<a href="<?= url('artikel/index') ?>" class="underline">Kembali ke daftar</a>
<article class="mt-4 max-w-3xl rounded-xl bg-white p-5 sm:p-8">
  <h1 class="break-words text-2xl font-bold sm:text-3xl"><?= e($row['judul']) ?></h1>
  <p class="mb-5 text-slate-500"><?= e($row['kategori']) ?>, <?= date('d/m/Y', strtotime($row['created_at'])) ?></p>
  <div class="break-words leading-7"><?= nl2br(e($row['isi'])) ?></div>
</article>
