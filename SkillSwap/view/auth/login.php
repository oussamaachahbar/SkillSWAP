<?php $pageTitle = "Login";
require "views/layout/header.php"; ?>
<div class="auth-wrap">
    <div class="auth-card">
        <div class="brand auth-brand">Skill<span>Swap</span></div>
        <p class="eyebrow">WELCOME</p>
        <h1>Login</h1>
        <p class="muted">Sign in to your SkillSwap space.</p>
        <?php if ($error !== ""): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <form method="post">
            <label>Email address</label>
            <input type="email" name="email" required placeholder="example@email.com">
            <label>Password</label>
            <input type="password" name="password" required placeholder="Your password">
            <button class="btn full">Sign in</button>
        </form>
        <p class="form-foot">No account yet? <a href="index.php?page=register">Create one</a></p>
    </div>
</div>
</body>

</html>