<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SkillSwap - Select User</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background: #f4f6f9; }
        .card { background: #fff; padding: 25px; border-radius: 8px; max-width: 500px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); }
        ul { list-style: none; padding: 0; }
        li { margin: 10px 0; }
        a.user-link { display: block; padding: 12px 15px; background: #007bff; color: #fff; text-decoration: none; border-radius: 5px; }
        a.user-link:hover { background: #0056b3; }
    </style>
</head>
<body>
<div class="card">
    <h2>Select a User (Simulated Login)</h2>
    <p>Click a user below to manage their skills:</p>
    <?php if (empty($users)): ?>
        <p style="color: #dc3545;">No users found in the <code>user</code> table. Add a user in phpMyAdmin first.</p>
    <?php else: ?>
        <ul>
         <?php foreach ($users as $u): ?>
             <?php
                 $uid = $u['User_id'] ?? $u['user_id'] ?? $u['id'];
                 $uname = $u['email'] ?? "User #$uid";
             ?>
             <li>
                 <a class="user-link" href="<?= BASE_URL ?>/login/select/<?= htmlspecialchars($uid) ?>">
                     Login as <?= htmlspecialchars($uname) ?> (ID: <?= htmlspecialchars($uid) ?>)
                 </a>
             </li>
         <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>
</body>
</html>
