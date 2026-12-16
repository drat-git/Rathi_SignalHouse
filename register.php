<?php
require 'includes/common.php';
if (isset($_SESSION['user'])) {
    go('hall.php');
}
$name = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim(field('username'));
    $password = field('password');
    if (!validName($name)) {
        $error = 'Use 3 to 16 letters, numbers or underscores for your username.';
    } elseif (strlen($password) > 72 || !preg_match('/^.{8,}$/us', $password) ||
              trim($password) === '' || strpos($password, "\0") !== false) {
        $error = 'Use at least 8 characters, up to 72 bytes. Include a non-space character.';
    } else {
        $path = accountFile($name);
        // Mode x only creates new files, so a duplicate cannot overwrite an account.
        $file = $path ? @fopen($path, 'x') : false;
        if (!$file) {
            $error = $path && file_exists($path) ? 'That username is taken. Try another.'
                : 'Registration is unavailable. Please try again later.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $written = fwrite($file, $hash);
            fclose($file);
            if ($written === strlen($hash)) {
                $_SESSION['notice'] = 'Account created. Sign in to start your watch.';
                go('index.php');
            }
            unlink($path);
            $error = 'Could not save the account. Please try again.';
        }
    }
}
$title = 'Create account';
require 'includes/header.php';
?>
<main class="spread">
    <img class="scene" src="images/lighthouse.png" alt="A lighthouse above a winding cliff path">
    <section class="panel">
        <p class="eyebrow">New keeper</p>
        <h1>Create account</h1>
        <p>Choose a game username and a unique password for this site.</p>
        <?php if ($error) { ?><p class="error" role="alert"><?= escape($error) ?></p><?php } ?>
        <form method="post" action="register.php">
            <?php tokenField(); ?>
            <label for="username">Username</label>
            <input id="username" name="username" autocomplete="username" maxlength="16" required
                   value="<?= escape($name) ?>" aria-describedby="rules">
            <small id="rules">3–16 letters, numbers or underscores</small>
            <label for="password">Password</label>
            <input id="password" type="password" name="password" autocomplete="new-password"
                   minlength="8" maxlength="72" required aria-describedby="length">
            <small id="length">At least 8 characters, up to 72 bytes</small>
            <button>Create account</button>
        </form>
        <p class="alternate">Already registered? <a href="index.php">Sign in</a></p>
    </section>
</main>
</body>
</html>
