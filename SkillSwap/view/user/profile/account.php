<?php $pageTitle = "My account"; require "views/layout/header.php"; require "views/layout/user_sidebar.php"; ?>
<div class="content">
<div class="page-heading"><div><p class="eyebrow">SECURITY</p><h1>My account</h1></div></div>
<div class="panel" style="max-width:640px">
<?php if ($error !== ""): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<?php if ($success !== ""): ?><div class="alert success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
<form method="post">
<?= csrf_field() ?>
<label>Current password</label><input type="password" name="old_password" required>
<label>New password</label><input type="password" name="new_password" minlength="6" required>
<label>Confirm new password</label><input type="password" name="confirm_password" minlength="6" required>
<button class="btn full">Change password</button>
</form>
</div></div>
<?php require "views/layout/footer.php"; ?>