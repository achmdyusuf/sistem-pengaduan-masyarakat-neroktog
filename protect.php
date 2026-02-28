<?php
require_once __DIR__ . '/config.php';

function require_login()
{
    if (empty($_SESSION['user'])) {
        header('Location: /skripsi-neroktog/index.php');
        exit;
    }
}

function require_role($roles = [])
{
    require_login();
    if (!in_array($_SESSION['user']['role'], (array)$roles, true)) {
        // tidak berhak, lempar ke dashboard miliknya
        $r = $_SESSION['user']['role'];
        header("Location: /skripsi-neroktog/dashboard/$r/");
        exit;
    }
}
