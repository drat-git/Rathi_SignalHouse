<?php
require 'includes/common.php';
requireLogin();
if (!isset($_SESSION['result'])) {
    go('hall.php');
}
$result = $_SESSION['result'];
$unlocked = isset($_SESSION['unlocked']);
unset($_SESSION['unlocked']);
$title = 'Beacon restored';
require 'includes/header.php';
?>
<main class="spread">
    <div class="finish <?= $unlocked ? 'unlocked' : '' ?>">
        <img class="scene" src="images/lighthouse.png" alt="The lighthouse beacon shining over the sea">
    </div>
    <section class="panel">
        <p class="eyebrow">All three doors unlocked</p>
        <h1>Beacon restored</h1>
        <p>The ship has cleared the rocks. Your watch is over, <?= escape($result['user']) ?>.</p>
        <dl>
            <dt>Escape time</dt><dd><?= clockTime($result['time']) ?></dd>
            <dt>After penalties</dt><dd><?= $_SESSION['score'] ?></dd>
            <dt>Time bonus</dt><dd>+<?= $result['bonus'] ?></dd>
            <dt>Final score</dt><dd><?= $result['points'] ?></dd>
        </dl>
        <a class="button" href="leaderboard.php">Leaderboard</a>
        <a class="button secondary" href="hall.php">Play again</a>
    </section>
</main>
</body>
</html>
