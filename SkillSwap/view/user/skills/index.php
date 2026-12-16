<?php $pageTitle = "My skills"; require "views/layout/header.php"; require "views/layout/user_sidebar.php"; ?>
<div class="content">
<?php require "views/layout/flash.php"; ?>
<div class="page-heading">
    <h1>My skills</h1>
    <button class="btn" type="button" onclick="openSkillModal()">+ Add skill</button>
</div>

<div class="panel">
<table>
<thead><tr>
    <th>Skill</th><th>Category</th><th>Level</th><th>Status</th><th>Actions</th>
</tr></thead>
<tbody>
<?php if (!count($skills)): ?><tr><td colspan="5">No skills yet.</td></tr><?php endif; ?>
<?php foreach ($skills as $s):
    $badge = level_badge($s["level"]);
    $sid = (int)$s["id"];
?>
<tr>
    <td><strong><?= htmlspecialchars($s["name"]) ?></strong></td>
    <td><?= htmlspecialchars($s["category_name"] ?? "-") ?></td>
    <td><span class="level-badge <?= $badge ?>"><?= htmlspecialchars($s["level"]) ?></span></td>
    <td>
        <?php if ((int)$s["is_active"]): ?>
            <span class="status active">Active</span>
        <?php else: ?>
            <span class="status blocked">Inactive</span>
        <?php endif; ?>
    </td>
    <td>
        <button class="btn small secondary" type="button"
            onclick="editSkill(this)"
            data-id="<?= $sid ?>"
            data-name="<?= htmlspecialchars($s["name"], ENT_QUOTES) ?>"
            data-description="<?= htmlspecialchars($s["description"] ?? "", ENT_QUOTES) ?>"
            data-category="<?= (int)($s["category_id"] ?? 0) ?>"
            data-level="<?= htmlspecialchars($s["level"], ENT_QUOTES) ?>">Edit</button>
        <a class="btn small danger" onclick="return confirm('Delete this skill?')"
           href="index.php?page=user_skill_delete&id=<?= $sid ?>">Delete</a>
    </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
</div>

<div class="modal" id="skillModal">
    <div class="modal-content modal-form">
        <button type="button" class="modal-close" onclick="closeSkillModal()">×</button>
        <h2 id="skillModalTitle">Add skill</h2>
        <form method="post" action="index.php?page=user_my_skills">
            <?= csrf_field() ?>
            <input type="hidden" name="skill_id" id="skillId" value="0">
            <label>Skill name</label>
            <input name="name" id="skillName" required>
            <label>Description</label>
            <textarea name="description" id="skillDescription"></textarea>
            <label>Category</label>
            <select name="category_id" id="skillCategory">
                <option value="0">— none —</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= (int)$c["id"] ?>"><?= htmlspecialchars($c["name"]) ?></option>
                <?php endforeach; ?>
            </select>
            <label>Level</label>
            <select name="level" id="skillLevel">
                <?php foreach (["Beginner","Intermediate","Advanced","Expert"] as $lv): ?>
                    <option value="<?= $lv ?>"><?= $lv ?></option>
                <?php endforeach; ?>
            </select>
            <div class="modal-actions">
                <button type="button" class="btn secondary" onclick="closeSkillModal()">Cancel</button>
                <button type="submit" class="btn">Save skill</button>
            </div>
        </form>
    </div>
</div>

<script>
function openSkillModal() {
    document.getElementById("skillModalTitle").textContent = "Add skill";
    document.getElementById("skillId").value = "0";
    document.getElementById("skillName").value = "";
    document.getElementById("skillDescription").value = "";
    document.getElementById("skillCategory").value = "0";
    document.getElementById("skillLevel").value = "Intermediate";
    document.getElementById("skillModal").style.display = "flex";
}
function editSkill(button) {
    document.getElementById("skillModalTitle").textContent = "Edit skill";
    document.getElementById("skillId").value = button.dataset.id;
    document.getElementById("skillName").value = button.dataset.name;
    document.getElementById("skillDescription").value = button.dataset.description;
    document.getElementById("skillCategory").value = button.dataset.category;
    document.getElementById("skillLevel").value = button.dataset.level;
    document.getElementById("skillModal").style.display = "flex";
}
function closeSkillModal() {
    document.getElementById("skillModal").style.display = "none";
}
document.getElementById("skillModal").addEventListener("click", function(event) {
    if (event.target === this) closeSkillModal();
});
</script>
<?php require "views/layout/footer.php"; ?>
