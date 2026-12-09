<?php
$pageTitle = "Registration";
require "view/layout/header.php";
?>
<div class="auth-wrap">
<div class="auth-card">
    <div class="brand auth-brand">Skill<span>Swap</span></div>
    <p class="eyebrow">JOIN US</p>
    <h1>Create an account</h1>
    <p class="muted">Sign up to join SkillSwap.</p>

    <?php if ($error != "") { ?>
        <div class="alert error"><?php echo htmlspecialchars($error); ?></div>
    <?php } ?>

    <?php if ($success != "") { ?>
        <div class="alert success"><?php echo htmlspecialchars($success); ?></div>
    <?php } ?>

    <form method="post">
        <div class="two-cols">
            <div>
                <label>First name</label>
                <input name="first_name" required>
            </div>
            <div>
                <label>Last name</label>
                <input name="last_name" required>
            </div>
        </div>
        <label>Email address</label>
        <input type="email" name="email" required>
        <label>Password</label>
        <input type="password" name="password" minlength="6" required>
        <button class="btn full">Create my account</button>
    </form>

    <p class="form-foot">Already registered? <a href="index.php?page=login">Sign in</a></p>
</div>
</div>
</body></html>