<?php
// Keep this game's session separate from other sites on the same server.
session_name('SignalHouse');
session_set_cookie_params([
    'path' => rtrim(dirname($_SERVER['SCRIPT_NAME']), '/') . '/',
    'secure' => !empty($_SERVER['HTTPS']),
    'httponly' => true,
    'samesite' => 'Lax'
]);
session_start();

function go($page) {
    header("Location: $page", true, 303);
    exit;
}

function escape($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function field($name) {
    $input = filter_input(INPUT_POST, $name);
    return is_string($input) ? $input : '';
}

function requireLogin() {
    if (!isset($_SESSION['user'])) {
        $_SESSION['notice'] = 'Sign in to enter the lighthouse.';
        go('index.php');
    }
}

// A submitted form can change the score only once.
if (!isset($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(16));
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (field('token') !== $_SESSION['token']) {
        $_SESSION['notice'] = 'That form expired. Please try again.';
        go(isset($_SESSION['user']) ? 'hall.php' : 'index.php');
    }
    $_SESSION['token'] = bin2hex(random_bytes(16));
}

function tokenField() {
    echo '<input type="hidden" name="token" value="' . $_SESSION['token'] . '">';
}

function validName($name) {
    return preg_match('/^[a-zA-Z0-9_]{3,16}$/D', $name);
}

function accountFile($name) {
    $file = strtolower($name) . '.txt';
    $legacy = sys_get_temp_dir() . '/signalhouse-' . md5(__DIR__) . '/' . $file;
    $webFolder = dirname(__DIR__, 2);
    $folder = getenv('SIGNALHOUSE_ACCOUNT_DIR');
    if (!$folder && basename($webFolder) === 'public_html') {
        $folder = dirname($webFolder) . '/signalhouse-accounts';
    } elseif (!$folder && PHP_SAPI === 'cli-server' && getenv('HOME')) {
        $folder = getenv('HOME') . '/.signalhouse-accounts';
    }
    if ($folder && !is_dir($folder)) @mkdir($folder, 0700);
    $private = $folder ? realpath($folder) : false;
    if ($private && !is_link($folder)) {
        $roots = [realpath(dirname(__DIR__))];
        if (!empty($_SERVER['DOCUMENT_ROOT'])) $roots[] = realpath($_SERVER['DOCUMENT_ROOT']);
        if (basename($webFolder) === 'public_html') $roots[] = realpath($webFolder);
        foreach ($roots as $root) {
            if ($root && strpos($private . '/', rtrim($root, '/') . '/') === 0) return false;
        }
        $path = $private . '/' . $file;
        if (is_link($path)) return false;
        if (is_file($path)) return $path;
    }
    // Older accounts still sign in and their names stay reserved during migration.
    if (!is_link(dirname($legacy)) && is_file($legacy) && !is_link($legacy)) return $legacy;
    return $private && !is_link($folder) && is_writable($private) ? $private . '/' . $file : false;
}

function clockTime($seconds) {
    return sprintf('%02d:%02d', intdiv($seconds, 60), $seconds % 60);
}
