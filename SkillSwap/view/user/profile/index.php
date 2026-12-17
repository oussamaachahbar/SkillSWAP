<?php $pageTitle = "My profile";
require "views/layout/header.php";
require "views/layout/user_sidebar.php"; ?>
<div class="content">
    <?php require "views/layout/flash.php"; ?>
    <div class="page-heading">
        <h1>My profile</h1>
        <button class="btn" type="button" onclick="openProfileModal()">Edit profile</button>
    </div>

    <div class="panel profile-panel">
        <?php if (!empty($profile["avatar"])): ?>
            <img src="<?= htmlspecialchars($profile["avatar"]) ?>" class="avatar-large">
        <?php else: ?>
            <div class="avatar-large avatar-empty"><?= htmlspecialchars(strtoupper(substr($user["first_name"], 0, 1))) ?></div>
        <?php endif; ?>
        <h2><?= htmlspecialchars($user["first_name"] . " " . $user["last_name"]) ?></h2>
        <p class="muted"><?= htmlspecialchars($user["email"]) ?></p>
        <?php if ($profile["location"]): ?><p><strong>Location:</strong> <?= htmlspecialchars($profile["location"]) ?></p><?php endif; ?>
        <?php if ($profile["phone"]): ?><p><strong>Phone:</strong> <?= htmlspecialchars($profile["phone"]) ?></p><?php endif; ?>
        <?php if ($profile["bio"]): ?><p><strong>Bio:</strong> <?= htmlspecialchars($profile["bio"]) ?></p><?php endif; ?>
    </div>
</div>

<div class="modal" id="profileModal">
    <div class="modal-content modal-form">
        <button type="button" class="modal-close" onclick="closeProfileModal()">×</button>
        <h2>Edit profile</h2>
        <?php if (!empty($error)): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <form method="post" action="index.php?page=user_profile" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="two-cols">
                <div>
                    <label>First name</label>
                    <input name="first_name" value="<?= htmlspecialchars($user["first_name"]) ?>" required>
                </div>
                <div>
                    <label>Last name</label>
                    <input name="last_name" value="<?= htmlspecialchars($user["last_name"]) ?>" required>
                </div>
            </div>
            <label>Bio</label>
            <textarea name="bio"><?= htmlspecialchars($profile["bio"]) ?></textarea>
            <label>Location</label>
            <input name="location" value="<?= htmlspecialchars($profile["location"]) ?>">
            <label>Phone</label>
            <input name="phone" value="<?= htmlspecialchars($profile["phone"]) ?>">
            <label>Profile picture</label>
            <input type="file" name="avatar" accept="image/jpeg,image/png,image/gif,image/webp">
            <div class="modal-actions">
                <button type="button" class="btn secondary" onclick="closeProfileModal()">Cancel</button>
                <button type="submit" class="btn">Save changes</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openProfileModal() {
        document.getElementById("profileModal").style.display = "flex";
    }

    function closeProfileModal() {
        document.getElementById("profileModal").style.display = "none";
    }
    document.getElementById("profileModal").addEventListener("click", function(event) {
        if (event.target === this) closeProfileModal();
    });
    <?php if (!empty($error)): ?>
        openProfileModal();
    <?php endif; ?>
</script>
<?php require "views/layout/footer.php"; ?>