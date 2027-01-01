<?php
// Dipakai bersama oleh tambah.php dan ubah.php
$model = new Artikel($db);
$data = $id ? $model->find($id) : ['judul' => '', 'kategori' => '', 'isi' => ''];
if (!$data) { notFound(); return; }
$title = $id ? 'Ubah artikel' : 'Tambah artikel';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['judul', 'kategori', 'isi'] as $f) {
        $data[$f] = is_string($_POST[$f] ?? null) ? trim($_POST[$f]) : '';
    }
    if ($data['judul'] === '' || $data['isi'] === '' || !in_array($data['kategori'], Artikel::KATEGORI, true)) {
        $error = 'Judul, kategori, dan isi wajib diisi.';
    } elseif (mb_strlen($data['judul']) > 150) {
        $error = 'Judul maksimal 150 karakter.';
    } else {
        $model->save($data, $id);
        flash($id ? 'Artikel diperbarui.' : 'Artikel ditambahkan.');
        redirect('artikel/index');
    }
}
$form = (new Form('Simpan artikel'))
    ->add('judul', 'Judul', 'text', $data['judul'])
    ->add('kategori', 'Kategori', 'select', $data['kategori'], Artikel::KATEGORI)
    ->add('isi', 'Isi artikel', 'textarea', $data['isi']);
?>
<a href="<?= url('artikel/index') ?>" class="underline">Kembali ke daftar</a>
<div class="mt-4 max-w-2xl rounded-xl bg-white p-5 sm:p-8">
  <h1 class="mb-4 text-2xl font-bold"><?= $title ?></h1>
  <?php if ($error): ?><p role="alert" class="mb-4 rounded-lg bg-red-50 p-3 text-red-800"><?= e($error) ?></p><?php endif ?>
  <?= $form->render() ?>
</div>
