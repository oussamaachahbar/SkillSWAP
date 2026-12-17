<?php
$pageTitle = "Edit profile";
require "views/layout/header.php";
require "views/layout/user_sidebar.php";
?>

<div class="content">
    <div class="page-heading">
        <div>
            <p class="eyebrow">EDIT</p>
            <h1>Edit profile</h1>
        </div>
        <a class="btn secondary" href="index.php?page=user_profile">Back</a>
    </div>

    <div class="panel" style="max-width:640px">
        <?php if ($error !== ""): ?>
            <div class="alert error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="avatar-edit">
                <?php if (!empty($profile["avatar"])): ?>
                    <img src="<?= htmlspecialchars($profile["avatar"]) ?>" class="avatar-large" alt="Profile avatar">
                <?php else: ?>
                    <div class="avatar-large avatar-empty">
                        <?= htmlspecialchars(strtoupper(substr($user["first_name"], 0, 1))) ?>
                    </div>
                <?php endif; ?>

                <label for="avatar">Change avatar</label>
                <input type="file" id="avatar" name="avatar" accept="image/png,image/jpeg,image/webp">
            </div>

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
            <textarea name="bio"><?= htmlspecialchars($profile["bio"] ?? "") ?></textarea>

            <label>Location</label>
            <input name="location" value="<?= htmlspecialchars($profile["location"] ?? "") ?>">

            <label>Phone</label>
            <input name="phone" value="<?= htmlspecialchars($profile["phone"] ?? "") ?>">

            <button type="submit" class="btn full">Save</button>
        </form>
    </div>
</div>

<?php require "views/layout/footer.php"; ?>