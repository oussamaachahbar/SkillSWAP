<?php $pageTitle = $isEdit ? "Edit skill" : "Add skill"; require "views/layout/header.php"; require "views/layout/user_sidebar.php"; ?>
<div class="content">
<div class="page-heading"><div><p class="eyebrow"><?= $isEdit?"EDIT":"ADD" ?></p>
    <h1><?= $isEdit?"Edit skill":"Add skill" ?></h1></div>
    <a class="btn secondary" href="index.php?page=user_my_skills">Back</a></div>
<div class="panel" style="max-width:640px">
<?php if ($error !== ""): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="post">
<?= csrf_field() ?>
<label>Skill name</label><input name="name" value="<?= htmlspecialchars($skill["name"]) ?>" required>
<label>Description</label><textarea name="description"><?= htmlspecialchars($skill["description"]) ?></textarea>
<label>Category</label>
<select name="category_id">
    <option value="0">— none —</option>
    <?php foreach ($categories as $c): ?>
        <option value="<?= $c["id"] ?>" <?= $skill["category_id"]==$c["id"]?"selected":"" ?>><?= htmlspecialchars($c["name"]) ?></option>
    <?php endforeach; ?>
</select>
<label>Level</label>
<select name="level">
    <?php foreach (["Beginner","Intermediate","Advanced","Expert"] as $lv): ?>
        <option value="<?= $lv ?>" <?= $skill["level"]===$lv?"selected":"" ?>><?= $lv ?></option>
    <?php endforeach; ?>
</select>
<button class="btn full">Save</button>
</form>
</div></div>
<?php require "views/layout/footer.php"; ?>