<?php
session_start();

define('BASE', rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/'));
spl_autoload_register(fn($class) => require __DIR__ . "/class/$class.php");
require __DIR__ . '/class/helpers.php';

// Routing: /modul/halaman/id
$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$path = trim(substr($path, strlen(BASE)), '/');
if ($path === '' || $path === 'index.php') {
    redirect('artikel/index');
}
[$mod, $page, $id] = array_pad(explode('/', $path), 3, null);
$id = (int) $id;

// Daftar route dan role yang diizinkan (null = tanpa login)
$routes = [
    'auth/login'     => null,
    'auth/logout'    => ['admin', 'user'],
    'artikel/index'  => ['admin', 'user'],
    'artikel/detail' => ['admin', 'user'],
    'artikel/tambah' => ['admin'],
    'artikel/ubah'   => ['admin'],
    'artikel/hapus'  => ['admin'],
];
$route = "$mod/" . ($page ?: 'index');
$title = 'Halaman tidak ditemukan';

ob_start();
if (!array_key_exists($route, $routes)) {
    notFound();
} else {
    if ($routes[$route] !== null) {
        if (!user()) {
            redirect('auth/login');
        }
        if (!in_array(user()['role'], $routes[$route], true)) {
            http_response_code(403);
            $title = 'Akses ditolak';
            echo '<p class="py-16 text-center">Akses ditolak. Halaman ini hanya untuk admin.</p>';
            $route = null;
        }
    }
    if ($route) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            checkCsrf();
        }
        $db = new Database(require __DIR__ . '/config.php');
        require __DIR__ . "/module/$route.php";
    }
}
$content = ob_get_clean();

require __DIR__ . '/template/header.php';
echo $content;
require __DIR__ . '/template/footer.php';
