<?php
if (!isset($counters)) {
    $counters = ["comments" => 0, "skills" => 0];
}
if (!empty($_SESSION["user_name"])) {
    $userName = $_SESSION["user_name"];
} else {
    $userName = "Admin";
}
$firstLetter = strtoupper(substr($userName, 0, 1));
?>
<div class="layout">
<aside class="sidebar">
    <div class="brand">Skill<span>Swap</span></div>
    <p class="side-label">ADMINISTRATION</p>
    <a href="index.php?page=dashboard">Dashboard</a>
    <a href="index.php?page=users">Users</a>
    <a href="index.php?page=skills">
        Skills
        <?php if ($counters["skills"] > 0) { ?>
            <span class="badge"><?php echo $counters["skills"]; ?></span>
        <?php } ?>
    </a>
    <a href="index.php?page=comments">
        Comments
        <?php if ($counters["comments"] > 0) { ?>
            <span class="badge"><?php echo $counters["comments"]; ?></span>
        <?php } ?>
    </a>
    <a href="index.php?page=account">My account</a>
    <a class="logout" href="index.php?page=logout">Logout</a>
</aside>
<main class="main">
<header class="topbar">
    <div>
        <small>Admin panel</small>
        <h2>Hello, <?php echo htmlspecialchars($userName); ?></h2>
    </div>
    <div class="avatar"><?php echo htmlspecialchars($firstLetter); ?></div>
</header>