<?php
if (!isset($counters)) $counters = ["inbox" => 0, "unread" => 0];
$userName    = $_SESSION["user_name"] ?? "User";
$firstLetter = strtoupper(substr($userName, 0, 1));
?>
<div class="layout">
    <aside class="sidebar">
        <div class="brand">Skill<span>Swap</span></div>
        <p class="side-label">MEMBER SPACE</p>
        <a href="index.php?page=user_browse">Browse skills</a>
        <a href="index.php?page=user_profile">My profile</a>
        <a href="index.php?page=user_my_skills">My skills</a>
        <a href="index.php?page=user_exchanges">Exchange requests
            <?php if (!empty($counters["inbox"])): ?><span class="badge"><?= (int)$counters["inbox"] ?></span><?php endif; ?>
        </a>
        <a href="index.php?page=user_conversations">Messages
            <?php if (!empty($counters["unread"])): ?><span class="badge"><?= $counters["unread"] ?></span><?php endif; ?>
        </a>

        <a class="logout" href="index.php?page=logout">Logout</a>
    </aside>
    <main class="main">
        <header class="topbar">
            <div><small>Member space</small>
                <h2>Hello, <?= htmlspecialchars($userName) ?></h2>
            </div>
            <div class="avatar"><?= htmlspecialchars($firstLetter) ?></div>
        </header>