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
    $path = validName($name) ? accountFile($name) : false;
    if ($path && is_file($path) && strlen($password) <= 72 &&
        strpos($password, "\0") === false && password_verify($password, file_get_contents($path))) {
        session_regenerate_id(true);
        $_SESSION['user'] = $name;
        $_SESSION['scores'] = [];
        go('hall.php');
    }
    $error = 'Check your username and password.';
}
$title = 'Sign in';
require 'includes/header.php';
?>
<main class="spread">
    <img class="scene" src="images/lighthouse.png" alt="A striped lighthouse casts a beam over rough water">
    <section class="panel">
        <p class="eyebrow">The night watch</p>
        <h1>Sign in</h1>
        <p>A ship is nearing the rocks. Open three doors and light the beacon to guide it home.</p>
        <?php if ($error) { ?><p class="error" role="alert"><?= escape($error) ?></p><?php } ?>
        <form method="post" action="index.php">
            <?php tokenField(); ?>
            <label for="username">Username</label>
            <input id="username" name="username" autocomplete="username" maxlength="16"
                   value="<?= escape($name) ?>" required>
            <label for="password">Password</label>
            <input id="password" type="password" name="password" autocomplete="current-password" required>
            <button>Sign in</button>
        </form>
        <p class="alternate">First watch? <a href="register.php">Create account</a></p>
    </section>
</main>
</body>
</html>
