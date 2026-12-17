<?php $pageTitle = "Request"; require "views/layout/header.php"; require "views/layout/user_sidebar.php";
$isSender = $exchange["sender_user_id"] == $_SESSION["user_id"];
list($lbl, $cls) = status_label($exchange["status"]);
?>
<div class="content">
<div class="page-heading"><div><p class="eyebrow">REQUEST #<?= $exchange["id"] ?></p><h1>Request details</h1></div>
    <a class="btn secondary" href="index.php?page=<?= $isSender ? "user_outbox" : "user_inbox" ?>">Back</a></div>
<div class="panel" style="max-width:760px">
    <p><strong>Status:</strong> <span class="status <?= $cls ?>"><?= $lbl ?></span></p>
    <p><strong>Sender:</strong> <?= htmlspecialchars($exchange["sender"] . " " . $exchange["sender_nom"]) ?></p>
    <p><strong>Receiver:</strong> <?= htmlspecialchars($exchange["receiver"] . " " . $exchange["receiver_nom"]) ?></p>
    <hr style="border:0;border-top:1px solid #eee;margin:16px 0">
    <p><strong>Requested skill:</strong> <?= htmlspecialchars($exchange["skill"]) ?></p>
    <p><?= htmlspecialchars($exchange["skill_desc"]) ?></p>
    <?php if ($exchange["offered_skill"]): ?>
        <p><strong>Sender skill selected for the exchange:</strong> <?= htmlspecialchars($exchange["offered_skill"]) ?></p>
        <p><?= htmlspecialchars($exchange["offered_desc"]) ?></p>
    <?php endif; ?>
    <?php if ($exchange["message"]): ?>
        <p><strong>Message:</strong> <?= htmlspecialchars($exchange["message"]) ?></p>
    <?php endif; ?>
    <hr style="border:0;border-top:1px solid #eee;margin:16px 0">
    <div class="btn-row">
        <?php if ($exchange["status"] === "Pending" && !$isSender): ?>
            <a class="btn" href="index.php?page=user_accept&id=<?= $exchange["id"] ?>">Accept</a>
            <a class="btn danger" href="index.php?page=user_reject&id=<?= $exchange["id"] ?>"
               onclick="return confirm('Reject?')">Reject</a>
        <?php endif; ?>
        <?php if ($exchange["status"] === "Accepted"): ?>
            <a class="btn" href="index.php?page=user_messages&id=<?= $exchange["id"] ?>">Open chat</a>
            <a class="btn secondary" href="index.php?page=user_complete&id=<?= $exchange["id"] ?>"
               onclick="return confirm('Mark as completed?')">Mark completed</a>
        <?php endif; ?>
        <?php if ($exchange["status"] === "Completed"): ?>
            <a class="btn" href="index.php?page=user_messages&id=<?= $exchange["id"] ?>">Open chat</a>
            <a class="btn secondary" href="index.php?page=user_rate&id=<?= $exchange["id"] ?>">Leave a rating</a>
        <?php endif; ?>
    </div>
</div></div>
<?php require "views/layout/footer.php"; ?>