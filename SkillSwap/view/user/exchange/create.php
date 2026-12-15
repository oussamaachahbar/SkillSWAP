<?php $pageTitle = "Send request"; require "views/layout/header.php"; require "views/layout/user_sidebar.php"; ?>
<div class="content">
<div class="page-heading"><div><p class="eyebrow">REQUEST</p><h1>Send request</h1></div>
    <a class="btn secondary" href="index.php?page=user_browse">Back</a></div>
<div class="panel" style="max-width:640px">
    <h3><?= htmlspecialchars($skill["name"]) ?></h3>
    <p class="muted">Offered by <?= htmlspecialchars($skill["owner_first"] . " " . $skill["owner_last"]) ?></p>
    <?php if ($skill["description"]): ?><p><?= htmlspecialchars($skill["description"]) ?></p><?php endif; ?>
    <form method="post">
        <?= csrf_field() ?>
        <label>Message to the owner</label>
        <textarea name="message" placeholder="Hi! I'd love to learn..."></textarea>
        <button class="btn full">Send request</button>
    </form>
</div></div>
<?php require "views/layout/footer.php"; ?>