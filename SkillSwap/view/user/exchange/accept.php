<?php $pageTitle = "Accept request"; require "views/layout/header.php"; require "views/layout/user_sidebar.php"; ?>
<div class="content">
<div class="page-heading"><div><p class="eyebrow">ACCEPT</p><h1>Accept request</h1></div>
    <a class="btn secondary" href="index.php?page=user_inbox">Back</a></div>
<div class="panel" style="max-width:640px">
<?php if ($error !== ""): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<p>Choose one active skill belonging to <strong><?= htmlspecialchars($exchange["sender"] . " " . $exchange["sender_nom"]) ?></strong>. This is the sender's skill that will be exchanged for the skill you originally offered.</p>
<form method="post">
    <?= csrf_field() ?>
    <label>Choose a skill from the sender</label>
    <select name="offered_skill_id" required>
        <option value="">— select one of the sender's skills —</option>
        <?php foreach ($senderSkills as $s): ?>
            <option value="<?= $s["id"] ?>"><?= htmlspecialchars($s["name"]) ?> (<?= htmlspecialchars($s["level"]) ?>)</option>
        <?php endforeach; ?>
    </select>
    <button class="btn full">Accept and start exchange</button>
</form>
</div></div>
<?php require "views/layout/footer.php"; ?>