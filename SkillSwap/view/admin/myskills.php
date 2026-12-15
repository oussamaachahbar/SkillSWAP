<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Skills - SkillSwap</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background: #f4f6f9; }
        .container { background: #fff; padding: 25px; border-radius: 8px; max-width: 960px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); }
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .btn { display: inline-block; padding: 6px 12px; text-decoration: none; border-radius: 4px; color: #fff; font-size: 13px; white-space: nowrap; }
        .btn-add { background: #28a745; padding: 8px 14px; font-size: 14px; }
        .btn-back { background: #6c757d; padding: 8px 14px; font-size: 14px; }
        .btn-edit { background: #ffc107; color: #000; }
        .btn-del { background: #dc3545; }
        .actions-cell { display: flex; gap: 8px; align-items: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: left; vertical-align: middle; }
        th { background: #f8f9fa; }
        .badge { display: inline-block; padding: 4px 8px; border-radius: 12px; font-size: 12px; font-weight: bold; }
        .badge-active { background: #d4edda; color: #155724; }
        .badge-inactive { background: #f8d7da; color: #721c24; }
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
                    <th>Status</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($skills as $skill): ?>
                    <tr>
                        <td><?= htmlspecialchars($skill['id']) ?></td>
                        <td><strong><?= htmlspecialchars($skill['name']) ?></strong></td>
                        <td><?= htmlspecialchars($skill['category_name'] ?? 'Uncategorized') ?></td>
                        <td><?= htmlspecialchars($skill['level'] ?? '-') ?></td>
                        <td>
                            <?php if (!empty($skill['is_active'])): ?>
                                <span class="badge badge-active">Active</span>
                            <?php else: ?>
                                <span class="badge badge-inactive">Inactive</span>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($skill['description'] ?? '') ?></td>
                        <td>
                            <div class="actions-cell">
                                <a href="<?= BASE_URL ?>/login/edit/<?= $skill['id'] ?>" class="btn btn-edit">Edit</a>
                                <a href="<?= BASE_URL ?>/login/delete/<?= $skill['id'] ?>"
                                   class="btn btn-del"
                                   onclick="return confirm('Delete this skill?');">Delete</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
</body>
</html>