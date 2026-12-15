<?php
$success = flash("success");
$error   = flash("error");
?>
<?php if ($success !== null): ?>
    <div class="alert success"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>
<?php if ($error !== null): ?>
    <div class="alert error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>