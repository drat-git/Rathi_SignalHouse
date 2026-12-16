<?php
require 'includes/common.php';
requireLogin();
require 'includes/rooms.php';
if (!isset($_SESSION['room'])) {
    go(isset($_SESSION['result']) ? 'escape.php' : 'hall.php');
}

$id = $_SESSION['room'];
$room = $rooms[$id];
$wrong = $_SESSION['wrong'][$id] ?? 0;
$hint = $_SESSION['hints'][$id] ?? 0;
$answer = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = field('action');
    $answer = trim(field('answer'));
    if ($action === 'hint') {
        if ($hint < 3) {
            // Offer the next clue, or skip ahead after repeated misses.
            $hint = min(3, max($hint + 1, $wrong + 1));
            $_SESSION['hints'][$id] = $hint;
            $_SESSION['score'] -= $hintCost;
        }
    } elseif ($action !== 'answer' || $answer === '' || strlen($answer) > 32) {
        $error = 'Enter a short answer before unlocking the door.';
    } elseif (strtolower($answer) === $room['answer']) {
        $_SESSION['unlocked'] = true;
        if ($id < count($rooms)) {
            $_SESSION['room']++;
            go('room.php');
        }

        // Save the run here so reloading the result cannot add it twice.
        $elapsed = time() - $_SESSION['start'];
        $bonus = max(0, 180 - $elapsed) * 10;
        $result = [
            'user' => $_SESSION['user'],
            'time' => $elapsed,
            'bonus' => $bonus,
            'points' => $_SESSION['score'] + $bonus
        ];
        $_SESSION['scores'][] = $result;
        $_SESSION['result'] = $result;
        unset($_SESSION['room']);
        go('escape.php');
    } else {
        $wrong++;
        $_SESSION['wrong'][$id] = $wrong;
        $_SESSION['score'] -= $wrongCost;
        $error = "The door is still locked. Try again. (−$wrongCost points)";
    }
}

$unlocked = isset($_SESSION['unlocked']);
unset($_SESSION['unlocked']);
$title = $room['name'];
require 'includes/header.php';
?>
<main class="spread room<?= $id ?>">
    <div class="instrument <?= $unlocked ? 'unlocked' : '' ?>">
        <p class="eyebrow"><?= $room['label'] ?></p>
        <p class="code"><?= $room['clue'] ?></p>
        <p class="room-number">Room <?= $id ?> of <?= count($rooms) ?></p>
    </div>
    <section class="panel">
        <p class="eyebrow">Score <?= $_SESSION['score'] ?> &nbsp; / &nbsp; Wrong answers <?= $wrong ?></p>
        <h1><?= $room['name'] ?></h1>
        <?php if ($unlocked) { ?><p class="success" role="status">Door <?= $id - 1 ?> unlocked.</p><?php } ?>
        <p><?= $room['question'] ?></p>
        <?php if ($error) { ?><p class="error" role="alert"><?= escape($error) ?></p><?php } ?>
        <form method="post" action="room.php">
            <?php tokenField(); ?>
            <label for="answer">Answer</label>
            <input id="answer" name="answer" maxlength="32" autocomplete="off"
                   value="<?= escape($answer) ?>" required>
            <button name="action" value="answer">Unlock door</button>
            <?php if ($hint < 3) { ?>
                <button class="secondary" name="action" value="hint" formnovalidate>
                    <?= $hint ? 'Next hint' : 'Get hint' ?> (−<?= $hintCost ?>)
                </button>
            <?php } ?>
        </form>
        <?php if ($hint) { ?>
            <aside role="status">
                <strong>Hint <?= $hint ?> of 3</strong>
                <?= $room['hints'][$hint] ?>
            </aside>
        <?php } ?>
    </section>
</main>
</body>
</html>
