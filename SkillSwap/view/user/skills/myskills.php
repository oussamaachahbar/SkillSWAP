<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Skills - SkillSwap</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background: #f4f6f9; }
        .container { background: #fff; padding: 25px; border-radius: 8px; max-width: 900px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); }
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .btn { padding: 8px 14px; text-decoration: none; border-radius: 4px; color: #fff; font-size: 14px; }
        .btn-add { background: #28a745; }
        .btn-back { background: #6c757d; }
        .btn-edit { background: #ffc107; color: #000; }
        .btn-del { background: #dc3545; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background: #f8f9fa; }
    </style>
</head>
<body>
<div class="container">
    <div class="top-bar">
        <h2>My Skills (User ID: <?= htmlspecialchars($_SESSION['user_id']) ?>)</h2>
        <div>
            <a href="<?= BASE_URL ?>/login/add" class="btn btn-add">+ Add New Skill</a>
            <a href="<?= BASE_URL ?>/login" class="btn btn-back">← Switch User (/login)</a>
        </div>
    </div>

    <?php if (empty($skills)): ?>
        <p>No skills found for this user. Click <strong>+ Add New Skill</strong> to create one.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Skill Name</th>
                    <th>Category</th>
                    <th>Level</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($skills as $skill): ?>
                    <tr>
                        <td><?= htmlspecialchars($skill['skill_id']) ?></td>
                        <td><strong><?= htmlspecialchars($skill['name']) ?></strong></td>
                        <td><?= htmlspecialchars($skill['category_name'] ?? 'Uncategorized') ?></td>
                        <td><?= htmlspecialchars($skill['level'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($skill['Description'] ?? '') ?></td>
                        <td>
                            <a href="<?= BASE_URL ?>/login/edit/<?= $skill['skill_id'] ?>" class="btn btn-edit">Edit</a>
                            <a href="<?= BASE_URL ?>/login/delete/<?= $skill['skill_id'] ?>" 
                               class="btn btn-del" 
                               onclick="return confirm('Delete this skill?');">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
</body>
</html>
