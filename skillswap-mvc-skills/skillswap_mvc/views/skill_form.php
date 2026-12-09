<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= $skill ? 'Edit Skill' : 'Add Skill' ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background: #f4f6f9; }
        .card { background: #fff; padding: 25px; border-radius: 8px; max-width: 500px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, select, textarea { width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        button { padding: 10px 16px; background: #007bff; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
        a { margin-left: 10px; color: #555; text-decoration: none; }
    </style>
</head>
<body>
<div class="card">
    <h2><?= $skill ? 'Edit Skill' : 'Add New Skill' ?></h2>
    <form method="POST">
        <div class="form-group">
            <label>Skill Name *</label>
            <input type="text" name="name" required value="<?= htmlspecialchars($skill['name'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Category</label>
            <select name="category_id">
                <option value="">-- Select Category --</option>
                <?php foreach ($categories as $cat): ?>
                    <?php 
                        $cid = $cat['category_id']; 
                        $cname = $cat['name'] ?? $cat['category_name'] ?? "Category #$cid";
                        $selected = ($skill && $skill['category_id'] == $cid) ? 'selected' : '';
                    ?>
                    <option value="<?= $cid ?>" <?= $selected ?>><?= htmlspecialchars($cname) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Level</label>
            <select name="level">
                <?php $currentLevel = $skill['level'] ?? ''; ?>
                <option value="Beginner" <?= $currentLevel === 'Beginner' ? 'selected' : '' ?>>Beginner</option>
                <option value="Intermediate" <?= $currentLevel === 'Intermediate' ? 'selected' : '' ?>>Intermediate</option>
                <option value="Advanced" <?= $currentLevel === 'Advanced' ? 'selected' : '' ?>>Advanced</option>
                <option value="Expert" <?= $currentLevel === 'Expert' ? 'selected' : '' ?>>Expert</option>
            </select>
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="4"><?= htmlspecialchars($skill['Description'] ?? '') ?></textarea>
        </div>

        <button type="submit"><?= $skill ? 'Update Skill' : 'Save Skill' ?></button>
        <a href="<?= BASE_URL ?>/login/myskills">Cancel</a>
    </form>
</div>
</body>
</html>
