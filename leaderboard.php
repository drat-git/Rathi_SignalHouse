<?php
require 'includes/common.php';
requireLogin();
$scores = $_SESSION['scores'];
function rankRuns($a, $b) {
    if ($a['points'] === $b['points']) {
        return $a['time'] - $b['time'];
    }
    return $b['points'] - $a['points'];
}
usort($scores, 'rankRuns');
$title = 'Leaderboard';
require 'includes/header.php';
?>
<main class="board">
    <p class="eyebrow">Current session</p>
    <h1>Leaderboard</h1>
    <?php if (!$scores) { ?>
        <p>Finish the three rooms to record a score.</p>
    <?php } else { ?>
        <table>
            <thead><tr><th>Rank</th><th>Keeper</th><th>Time</th><th>Points</th></tr></thead>
            <tbody>
                <?php foreach ($scores as $index => $run) { ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= escape($run['user']) ?></td>
                        <td><?= clockTime($run['time']) ?></td>
                        <td><?= $run['points'] ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
        <p>Higher scores rank first. The faster escape wins a tie. Signing out clears these runs.</p>
    <?php } ?>
    <?php if (isset($_SESSION['room'])) { ?>
        <a class="button" href="room.php">Resume game</a>
    <?php } else { ?>
        <a class="button" href="hall.php">Back to hall</a>
    <?php } ?>
</main>
</body>
</html>
