<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= escape($title) ?> | SignalHouse</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
    <a class="brand" href="index.php"><span aria-hidden="true">✦</span> SignalHouse</a>
    <?php if (isset($_SESSION['user'])) { ?>
        <nav aria-label="Game">
            <a href="hall.php">Hall</a>
            <a href="leaderboard.php">Leaderboard</a>
            <form action="logout.php" method="post">
                <?php tokenField(); ?>
                <button class="link">Sign out</button>
            </form>
        </nav>
    <?php } else { ?>
        <span class="edition">A lighthouse escape game</span>
    <?php } ?>
</header>
<?php if (isset($_SESSION['notice'])) { ?>
    <p class="notice" role="status"><?= escape($_SESSION['notice']) ?></p>
    <?php unset($_SESSION['notice']); ?>
<?php } ?>
