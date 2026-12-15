<?php
if (!isset($counters)) $counters = ["comments" => 0, "skills" => 0];
$userName    = $_SESSION["user_name"] ?? "Admin";
$firstLetter = strtoupper(substr($userName, 0, 1));
?>
<div class="layout">
    <aside class="sidebar">
        <div class="brand">Skill<span>Swap</span></div>
        <p class="side-label">ADMINISTRATION</p>
        <a href="index.php?page=dashboard">Dashboard</a>
        <a href="index.php?page=users">Users</a>
        <a href="index.php?page=skills">Skills
            <?php if ($counters["skills"] > 0): ?><span class="badge"><?= $counters["skills"] ?></span><?php endif; ?>
        </a>
        <a href="index.php?page=comments">Comments
            <?php if ($counters["comments"] > 0): ?><span class="badge"><?= $counters["comments"] ?></span><?php endif; ?>
        </a>
        <a href="index.php?page=exchanges">Exchange history</a>
        <a class="logout" href="index.php?page=logout">Logout</a>
    </aside>
    <main class="main">
        <header class="topbar">
            <div><small>Admin panel</small>
                <h2>Hello, <?= htmlspecialchars($userName) ?></h2>
            </div>
            <div class="avatar"><?= htmlspecialchars($firstLetter) ?></div>
        </header>