<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION = [];
    session_destroy();
    redirect('auth/login');
}
redirect('artikel/index');
