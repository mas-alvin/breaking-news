<?php
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/fungsi.php';

session_mulai();
$_SESSION = [];
session_destroy();

header('Location: ' . url('login.php'));
exit;
