<?php
if ($isEdit) { $pageTitle="Edit user"; $eyebrow="EDIT"; $heading="Edit user"; $btn="Save"; }
else         { $pageTitle="Add user";  $eyebrow="ADD";  $heading="Add user";  $btn="Create user"; }
require "views/layout/header.php"; require "views/layout/sidebar.php";
?>
<div class="content">
<div class="page-heading"><div><p class="eyebrow"><?= $eyebrow ?></p><h1><?= $heading ?></h1></div>
    <a class="btn secondary" href="index.php?page=users">Back</a></div>
<div class="panel" style="max-width:640px">
<?php if ($error !== ""): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="post" enctype="multipart/form-data">
<?= csrf_field() ?>
<div class="field-section"><h3>Account information</h3>
    <div class="two-cols">
        <div><label>First name</label><input name="first_name" value="<?= htmlspecialchars($user["first_name"]) ?>" required></div>
        <div><label>Last name</label><input name="last_name" value="<?= htmlspecialchars($user["last_name"]) ?>" required></div>
    </div>
    <label>Email address</label><input type="email" name="email" value="<?= htmlspecialchars($user["email"]) ?>" required>
    <?php if ($isEdit): ?>
        <label>Password (leave blank to keep current)</label><input type="password" name="password">
    <?php else: ?>
        <label>Password</label><input type="password" name="password" minlength="6" required>
    <?php endif; ?>
</div>
<div class="field-section"><h3>Profile</h3>
    <label>Avatar</label><input type="file" name="avatar" accept="image/*" onchange="previewAvatar(this)">
    <small class="muted">JPG, PNG, GIF, WEBP — max 2 MB</small>
    <div id="avatarPreview" class="avatar-preview-wrap">
        <?php if (!empty($profile["avatar"])): ?>
            <img src="<?= htmlspecialchars($profile["avatar"]) ?>" class="avatar-preview">
        <?php else: ?>
            <div class="avatar-preview avatar-empty">No avatar</div>
        <?php endif; ?>
    </div>
    <label style="margin-top:22px">Bio</label><textarea name="bio"><?= htmlspecialchars($profile["bio"]) ?></textarea>
    <label>Location</label><input name="location" value="<?= htmlspecialchars($profile["location"]) ?>">
    <label>Phone</label><input name="phone" value="<?= htmlspecialchars($profile["phone"]) ?>">
</div>
<button class="btn full"><?= $btn ?></button>
</form>
</div></div>
<script>
function previewAvatar(input){
    const w = document.getElementById("avatarPreview");
    if (input.files && input.files[0]) {
        const f = input.files[0];
        if (f.size > 2097152) { alert("Image too large (max 2 MB)"); input.value=""; return; }
        const r = new FileReader();
        r.onload = e => w.innerHTML = "<img src='"+e.target.result+"' class='avatar-preview'>";
        r.readAsDataURL(f);
    }
}
</script>
<?php require "views/layout/footer.php"; ?>