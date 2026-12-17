<?php $pageTitle = "Rate exchange"; require "views/layout/header.php"; require "views/layout/user_sidebar.php"; ?>
<div class="content">
<div class="page-heading"><div><p class="eyebrow">RATING</p><h1>Rate exchange</h1></div>
    <a class="btn secondary" href="index.php?page=user_request_detail&id=<?= $exchange["id"] ?>">Back</a></div>
<div class="panel" style="max-width:640px">
<?php if ($alreadyRated): ?>
    <p class="muted">You already rated this exchange. Thank you!</p>
<?php else: ?>
    <?php if ($error !== ""): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="post">
        <?= csrf_field() ?>
        <label>Rating (1–5)</label>
        <select name="rating" required>
            <?php for ($i = 1; $i <= 5; $i++): ?>
                <option value="<?= $i ?>"><?= $i ?></option>
            <?php endfor; ?>
        </select>
        <label>Comment (optional)</label>
        <textarea name="comment"></textarea>
        <button class="btn full">Submit rating</button>
    </form>
<?php endif; ?>
</div></div>
<?php require "views/layout/footer.php"; ?>