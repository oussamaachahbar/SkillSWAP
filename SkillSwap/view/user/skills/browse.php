<?php $pageTitle = "Browse skills"; require "views/layout/header.php"; require "views/layout/user_sidebar.php"; ?>
<div class="content">
<?php require "views/layout/flash.php"; ?>
<div class="page-heading"><h1>Browse skills</h1></div>
<div class="panel">
<form class="search-form" method="get">
    <input type="hidden" name="page" value="user_browse">
    <input name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Search skill or member">
    <select name="category"><option value="0">All categories</option>
        <?php foreach ($categories as $c): ?>
            <option value="<?= $c["id"] ?>" <?= $category==$c["id"]?"selected":"" ?>><?= htmlspecialchars($c["name"]) ?></option>
        <?php endforeach; ?>
    </select>
    <select name="level"><option value="">All levels</option>
        <?php foreach (["Beginner","Intermediate","Advanced","Expert"] as $lv): ?>
            <option value="<?= $lv ?>" <?= $level===$lv?"selected":"" ?>><?= $lv ?></option>
        <?php endforeach; ?>
    </select>
    <button class="btn">Filter</button>
</form>
</div>
<?php if (!count($skills)): ?><p class="muted">No skills found.</p><?php endif; ?>
<div class="cards-grid">
<?php foreach ($skills as $s):
    $avatar = $s["owner_avatar"];
    $letter = strtoupper(substr($s["owner_first"], 0, 1));
    $badge = level_badge($s["level"]);
?>
<div class="card skill-card">
    <div class="skill-head">
        <?php if (!empty($avatar)): ?><img src="<?= htmlspecialchars($avatar) ?>" class="avatar-mini">
        <?php else: ?><div class="avatar-mini avatar-empty"><?= htmlspecialchars($letter) ?></div><?php endif; ?>
        <div><strong><?= htmlspecialchars($s["name"]) ?></strong>
            <div class="muted small"><?= htmlspecialchars($s["owner_first"] . " " . $s["owner_last"]) ?></div></div>
    </div>
    <p class="muted small"><?= htmlspecialchars($s["category_name"] ?? "-") ?></p>
    <span class="level-badge <?= $badge ?>"><?= htmlspecialchars($s["level"]) ?></span>
    <p><?= htmlspecialchars(mb_substr($s["description"] ?? "", 0, 120)) ?></p>
    <button class="btn full" type="button"
        onclick="openRequestModal(this)"
        data-id="<?= (int)$s["id"] ?>"
        data-name="<?= htmlspecialchars($s["name"], ENT_QUOTES) ?>"
        data-owner="<?= htmlspecialchars($s["owner_first"] . " " . $s["owner_last"], ENT_QUOTES) ?>"
        data-description="<?= htmlspecialchars($s["description"] ?? "", ENT_QUOTES) ?>">Send request</button>
</div>
<?php endforeach; ?>
</div>
<?php if ($pages > 1):
    $baseUrl = "index.php?page=user_browse&search=" . urlencode($search) . "&category=$category&level=" . urlencode($level); ?>
<div class="pagination"><?php for ($i = 1; $i <= $pages; $i++): ?>
    <?php if ($i == $page): ?><span class="current"><?= $i ?></span>
    <?php else: ?><a href="<?= $baseUrl ?>&p=<?= $i ?>"><?= $i ?></a><?php endif; ?>
<?php endfor; ?></div>
<?php endif; ?>
</div>

<div class="modal" id="requestModal">
    <div class="modal-content modal-form">
        <button type="button" class="modal-close" onclick="closeRequestModal()">×</button>
        <h2>Send exchange request</h2>
        <p id="requestSkillName" class="modal-subtitle"></p>
        <p id="requestOwner" class="muted small"></p>
        <p id="requestDescription"></p>
        <form method="post" action="index.php?page=user_browse">
            <?= csrf_field() ?>
            <input type="hidden" name="skill_id" id="requestSkillId">
            <label>Message</label>
            <textarea name="message" placeholder="Write a message to the skill owner..."></textarea>
            <div class="modal-actions">
                <button type="button" class="btn secondary" onclick="closeRequestModal()">Cancel</button>
                <button type="submit" class="btn">Send request</button>
            </div>
        </form>
    </div>
</div>

<script>
function openRequestModal(button) {
    document.getElementById("requestSkillId").value = button.dataset.id;
    document.getElementById("requestSkillName").textContent = button.dataset.name;
    document.getElementById("requestOwner").textContent = "Offered by " + button.dataset.owner;
    document.getElementById("requestDescription").textContent = button.dataset.description;
    document.getElementById("requestModal").style.display = "flex";
}
function closeRequestModal() {
    document.getElementById("requestModal").style.display = "none";
}
document.getElementById("requestModal").addEventListener("click", function(event) {
    if (event.target === this) closeRequestModal();
});
</script>
<?php require "views/layout/footer.php"; ?>
