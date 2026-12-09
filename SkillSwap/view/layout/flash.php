<?php
$success = flash("success");
$error = flash("error");
?>
<?php if ($success != null) { ?>
    <div class="alert success"><?php echo htmlspecialchars($success); ?></div>
<?php } ?>
<?php if ($error != null) { ?>
    <div class="alert error"><?php echo htmlspecialchars($error); ?></div>
<?php } ?>