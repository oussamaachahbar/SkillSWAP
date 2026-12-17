<?php $pageTitle = "Member profile"; require "views/layout/header.php"; require "views/layout/user_sidebar.php"; ?>
<div class="content">
<div class="page-heading">
    <div><p class="eyebrow">MEMBER</p><h1><?= htmlspecialchars($user["first_name"] . " " . $user["last_name"]) ?></h1>
        <p class="muted">Average rating: <strong><?= $avg ?>/5</strong></p></div>
    <a class="btn secondary" href="index.php?page=user_browse">Back</a>
</div>
<div class="panel profile-panel">
    <?php if (!empty($profile["avatar"])): ?><img src="<?= htmlspecialchars($profile["avatar"]) ?>" class="avatar-large">
    <?php else: ?><div class="avatar-large avatar-empty"><?= htmlspecialchars(strtoupper(substr($user["first_name"], 0, 1))) ?></div><?php endif; ?>
    <?php if ($profile["location"]): ?><p><strong>Location:</strong> <?= htmlspecialchars($profile["location"]) ?></p><?php endif; ?>
    <?php if ($profile["bio"]): ?><p><strong>Bio:</strong> <?= htmlspecialchars($profile["bio"]) ?></p><?php endif; ?>
</div>
<h2 style="margin-top:24px">Active skills</h2>
<div class="cards-grid">
<?php foreach ($skills as $s):
    $badge = level_badge($s["level"]); ?>
<div class="card">
    <strong><?= htmlspecialchars($s["name"]) ?></strong>
    <span class="level-badge <?= $badge ?>"><?= htmlspecialchars($s["level"]) ?></span>
    <p><?= htmlspecialchars(mb_substr($s["description"] ?? "", 0, 120)) ?></p>
    <a class="btn full" href="index.php?page=user_send_request&skill_id=<?= $s["id"] ?>">Request exchange</a>
</div>
<?php endforeach; ?>
</div>
<h2 style="margin-top:24px">Reviews</h2>
<?php if (!count($ratings)): ?><p class="muted">No reviews yet.</p><?php endif; ?>
<?php foreach ($ratings as $r): ?>
<div class="panel" style="margin-bottom:10px">
    <strong><?= htmlspecialchars($r["auteur"]) ?></strong> — <?= $r["rating"] ?>/5
    <p><?= htmlspecialchars($r["comment"] ?? "") ?></p>
</div>
<?php endforeach; ?>
</div>
<?php require "views/layout/footer.php"; ?>