<?php $pageTitle = "Skills";
require "views/layout/header.php";
require "views/layout/sidebar.php"; ?>
<div class="content">
    <?php require "views/layout/flash.php"; ?>
    <div class="page-heading">

        <div class="heading-actions">
            <a class="btn secondary" href="index.php?page=export_skills&format=csv">Export CSV</a>
            <a class="btn secondary" href="index.php?page=export_skills&format=pdf">Export PDF</a>
        </div>
    </div>
    <div class="panel">
        <form class="search-form" method="get">
            <input type="hidden" name="page" value="skills">
            <input name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Search by skill or owner">
            <select name="category">
                <option value="0">All categories</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= $c["id"] ?>" <?= $category == $c["id"] ? "selected" : "" ?>><?= htmlspecialchars($c["name"]) ?></option>
                <?php endforeach; ?>
            </select>
            <select name="level">
                <option value="">All levels</option>
                <?php foreach (["Beginner", "Intermediate", "Advanced", "Expert"] as $lv): ?>
                    <option value="<?= $lv ?>" <?= $level === $lv ? "selected" : "" ?>><?= $lv ?></option>
                <?php endforeach; ?>
            </select>
            <select name="active">
                <option value="all" <?= $active === "all" ? "selected" : "" ?>>All status</option>
                <option value="active" <?= $active === "active" ? "selected" : "" ?>>Active only</option>
                <option value="inactive" <?= $active === "inactive" ? "selected" : "" ?>>Inactive only</option>
            </select>
            <button class="btn">Filter</button>
        </form>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Skill</th>
                    <th>Owner</th>
                    <th>Category</th>
                    <th>Level</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!count($skills)): ?><tr>
                        <td colspan="8">No skills found.</td>
                    </tr><?php endif; ?>
                <?php foreach ($skills as $s):
                    $sid = (int)$s["id"];
                    $name = $s["name"];
                    $owner = $s["owner_first"] . " " . $s["owner_last"];
                    $cat = $s["category_name"] ?? "-";
                    $lvl = $s["level"];
                    $cls = level_badge($lvl);
                    $created = $s["created_at"];
                    $active = (int)$s["is_active"];
                ?>
                    <tr>
                        <td><?= $sid ?></td>
                        <td><strong><?= htmlspecialchars($name) ?></strong></td>
                        <td><?= htmlspecialchars($owner) ?></td>
                        <td><?= htmlspecialchars($cat) ?></td>
                        <td><span class="level-badge <?= $cls ?>"><?= htmlspecialchars($lvl) ?></span></td>
                        <td><?php if ($active): ?><span class="status active">Active</span>
                            <?php else: ?><span class="status blocked">Inactive</span><?php endif; ?></td>
                        <td><?= htmlspecialchars($created) ?></td>
                        <td>
                            <button type="button" class="btn small secondary" onclick="showSkill(<?= $sid ?>)">Details</button>
                            <form method="post" class="inline-form" onsubmit="return confirm('Confirm?');">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="toggle">
                                <input type="hidden" name="id" value="<?= $sid ?>">
                                <?php if ($active): ?>
                                    <input type="hidden" name="active" value="0"><button class="btn small secondary">Deactivate</button>
                                <?php else: ?>
                                    <input type="hidden" name="active" value="1"><button class="btn small">Activate</button>
                                <?php endif; ?>
                            </form>
                            <form method="post" class="inline-form" onsubmit="return confirm('Delete this skill?');">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= $sid ?>">
                                <button class="btn small danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php if ($pages > 1):
            $baseUrl = "index.php?page=skills&search=" . urlencode($search) . "&category=$category&level=" . urlencode($level) . "&active=" . urlencode($active); ?>
            <div class="pagination"><?php for ($i = 1; $i <= $pages; $i++): ?>
                    <?php if ($i == $page): ?><span class="current"><?= $i ?></span>
                    <?php else: ?><a href="<?= $baseUrl ?>&p=<?= $i ?>"><?= $i ?></a><?php endif; ?>
                <?php endfor; ?></div>
        <?php endif; ?>
    </div>
</div>
<div id="skillModal" class="modal">
    <div class="modal-content">
        <span class="modal-close" onclick="closeModal('skillModal')">&times;</span>
        <div id="skillModalBody">Loading...</div>
    </div>
</div>
<script>
    function showSkill(id) {
        const m = document.getElementById("skillModal"),
            b = document.getElementById("skillModalBody");
        m.style.display = "block";
        b.innerHTML = "Loading...";
        fetch("index.php?page=skill_json&id=" + id).then(r => r.json()).then(d => {
            if (d.error) {
                b.innerHTML = "Not found.";
                return;
            }
            const s = d.skill;
            let h = "";
            h += "<h2>" + s.name + "</h2>";
            h += "<p><strong>Owner:</strong> " + s.owner + "</p>";
            h += "<p><strong>Email:</strong> " + s.owner_email + "</p>";
            h += "<p><strong>Category:</strong> " + (s.category_name || "-") + "</p>";
            h += "<p><strong>Level:</strong> " + s.level + "</p>";
            h += "<p><strong>Status:</strong> " + (s.is_active == 1 ? "<span class='status active'>Active</span>" : "<span class='status blocked'>Inactive</span>") + "</p>";
            h += "<p><strong>Created:</strong> " + s.created_at + "</p>";
            h += "<hr style='border:0;border-top:1px solid #eee;margin:16px 0'>";
            h += "<p><strong>Description:</strong><br>" + (s.description || "<em>No description.</em>") + "</p>";
            b.innerHTML = h;
        }).catch(() => b.innerHTML = "Loading error.");
    }

    function closeModal(id) {
        document.getElementById(id).style.display = "none";
    }
</script>
<?php require "views/layout/footer.php"; ?>