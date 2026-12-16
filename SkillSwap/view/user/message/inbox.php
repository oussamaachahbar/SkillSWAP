<?php $pageTitle = "Messages"; require "views/layout/header.php"; require "views/layout/user_sidebar.php"; ?>
<div class="content">
<div class="page-heading"><h1>Messages</h1></div>
<div class="panel">
<div class="wa-list-static">
<?php foreach ($conversations as $c):
    $letter = strtoupper(substr($c["other_first"], 0, 1));
    $preview = $c["last_message"] ?? "No messages yet";
    $unread = (int)$c["unread"];
?>
    <a class="wa-item" href="index.php?page=user_messages&id=<?= $c["exchange_id"] ?>">
        <div class="wa-avatar"><?= htmlspecialchars($letter) ?></div>
        <div class="wa-info">
            <div class="wa-name"><?= htmlspecialchars($c["other_first"] . " " . $c["other_last"]) ?></div>
            <div class="wa-preview"><?= htmlspecialchars(mb_substr($preview, 0, 60)) ?></div>
        </div>
        <div class="wa-meta">
            <div class="wa-time"><?= $c["last_message_at"] ? time_ago($c["last_message_at"]) : "" ?></div>
            <?php if ($unread > 0): ?><div class="wa-badge"><?= $unread ?></div><?php endif; ?>
        </div>
    </a>
<?php endforeach; ?>
</div>
</div>
</div>
<?php require "views/layout/footer.php"; ?>
