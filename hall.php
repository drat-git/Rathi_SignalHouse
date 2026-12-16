<?php
require 'includes/common.php';
requireLogin();
require 'includes/rooms.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['room'])) {
        $_SESSION['room'] = 1;
        $_SESSION['score'] = 1000;
        $_SESSION['start'] = time();
        $_SESSION['wrong'] = [];
        $_SESSION['hints'] = [];
        unset($_SESSION['result']);
    }
    go('room.php');
}
$title = 'Entry hall';
require 'includes/header.php';
?>
<main class="spread">
    <img class="scene" src="images/lighthouse.png" alt="Steps leading to the lighthouse door">
    <section class="panel">
        <p class="eyebrow">Keeper · <?= escape($_SESSION['user']) ?></p>
        <h1>Entry hall</h1>
        <p>Climb the tower and bring the lamp back to life. Each correct answer opens one door.</p>
        <dl>
            <dt>Starting score</dt><dd>1,000</dd>
            <dt>Wrong answer</dt><dd>−<?= $wrongCost ?></dd>
            <dt>Each hint</dt><dd>−<?= $hintCost ?></dd>
        </dl>
        <p>Earn 10 bonus points per second left in the first three minutes. You can keep playing after that.</p>
        <?php if (isset($_SESSION['room'])) { ?>
            <a class="button" href="room.php">Resume game · Room <?= $_SESSION['room'] ?></a>
            <small>The clock is still running.</small>
        <?php } else { ?>
            <form method="post" action="hall.php">
                <?php tokenField(); ?>
                <button>Start game</button>
            </form>
        <?php } ?>
    </section>
</main>
</body>
</html>
