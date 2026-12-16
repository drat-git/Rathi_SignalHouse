<?php
require 'includes/common.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    go('index.php');
}
$_SESSION = [];
$params = session_get_cookie_params();
setcookie(session_name(), '', time() - 42000, $params['path'], '', $params['secure'], true);
session_destroy();
go('index.php');
