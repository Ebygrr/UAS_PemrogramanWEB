<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    (new Artikel($db))->delete($id);
    flash('Artikel dihapus.');
}
redirect('artikel/index');
